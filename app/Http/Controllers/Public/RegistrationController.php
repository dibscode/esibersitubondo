<?php

namespace App\Http\Controllers\Public;

use App\Models\Registration;
use App\Services\ProofImageGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RegistrationController
{
    public function store(Request $request, ProofImageGenerator $proofImageGenerator): RedirectResponse|JsonResponse
    {
        Registration::purgeExpired();

        $validated = $request->validate([
            'nik' => ['required', 'regex:/^\d{16,20}$/'],
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:2000'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'nomor_plat' => ['required', 'string', 'max:32'],
            'merk_kendaraan' => ['required', 'string', 'max:255'],
            'tahun_kendaraan' => ['required', 'integer', 'min:1970', 'max:'.(int) now()->format('Y')],
            'foto_motor' => ['required', 'image', 'max:4096', 'mimes:jpg,jpeg,png'],
        ], [
            'nik.regex' => 'NIK harus berupa angka (minimal 16 digit).',
        ]);

        $existing = Registration::query()
            ->where('nik', $validated['nik'])
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->latest()
            ->first();

        if ($existing) {
            if ($request->expectsJson()) {
                return response()->json([
                    'already_registered' => true,
                    'message' => 'Anda sudah mendaftar dan data masih aktif.',
                ], 409);
            }

            return back()->with('already_registered', true);
        }

        $motorPhotoPath = $request->file('foto_motor')->store('motor', 'public');

        $registration = Registration::query()->create([
            'registration_code' => Registration::generateCode(),
            'nik' => $validated['nik'],
            'nama' => $validated['nama'],
            'alamat' => $validated['alamat'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'nomor_plat' => $validated['nomor_plat'],
            'merk_kendaraan' => $validated['merk_kendaraan'],
            'tahun_kendaraan' => (int) $validated['tahun_kendaraan'],
            'motor_photo_path' => $motorPhotoPath,
            'status' => Registration::STATUS_PENDING,
            'expires_at' => now()->addDays(7),
        ]);

        $proofRelativePath = 'bukti/'.$registration->registration_code.'.png';
        $proofAbsolutePath = Storage::disk('public')->path($proofRelativePath);

        $motorAbsolutePath = Storage::disk('public')->path($motorPhotoPath);

        if (! is_dir(dirname($proofAbsolutePath))) {
            @mkdir(dirname($proofAbsolutePath), 0777, true);
        }

        $proofImageGenerator->generate($registration->fresh(), $motorAbsolutePath, $proofAbsolutePath);

        $registration->forceFill([
            'proof_image_path' => $proofRelativePath,
        ])->save();

        $downloadUrl = route('registration.proof', $registration->registration_code);

        if ($request->expectsJson()) {
            return response()->json([
                'registration_code' => $registration->registration_code,
                'download_url' => $downloadUrl,
            ]);
        }

        return redirect()->route('landing')->with('registration_success', [
            'code' => $registration->registration_code,
            'download_url' => $downloadUrl,
        ]);
    }

    public function downloadProof(Registration $registration): BinaryFileResponse
    {
        if (! $registration->proof_image_path || ! Storage::disk('public')->exists($registration->proof_image_path)) {
            abort(404);
        }

        return response()->download(
            Storage::disk('public')->path($registration->proof_image_path),
            'bukti-'.$registration->registration_code.'.png'
        );
    }
}
