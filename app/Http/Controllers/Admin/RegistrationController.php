<?php

namespace App\Http\Controllers\Admin;

use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RegistrationController
{
    public function index(Request $request): View
    {
        Registration::purgeExpired();

        $status = $request->query('status', Registration::STATUS_PENDING);
        if (! in_array($status, [Registration::STATUS_PENDING, Registration::STATUS_VERIFIED, Registration::STATUS_REJECTED, Registration::STATUS_EXPIRED], true)) {
            $status = Registration::STATUS_PENDING;
        }

        $registrations = Registration::query()
            ->where('status', $status)
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'status' => $status,
        ]);
    }

    public function show(Registration $registration): View
    {
        return view('admin.registrations.show', [
            'registration' => $registration,
        ]);
    }

    public function download(Registration $registration): BinaryFileResponse
    {
        if (! $registration->proof_image_path || ! Storage::disk('public')->exists($registration->proof_image_path)) {
            abort(404);
        }

        return response()->download(
            Storage::disk('public')->path($registration->proof_image_path),
            'bukti-'.$registration->registration_code.'.png'
        );
    }

    public function verify(Registration $registration): RedirectResponse
    {
        $registration->forceFill([
            'status' => Registration::STATUS_VERIFIED,
            'verified_at' => now(),
            'rejected_at' => null,
            'rejection_reason' => null,
        ])->save();

        return back()->with('status', 'Pendaftar dipindahkan ke Terverifikasi.');
    }

    public function reject(Request $request, Registration $registration): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        $registration->forceFill([
            'status' => Registration::STATUS_REJECTED,
            'rejected_at' => now(),
            'verified_at' => null,
            'rejection_reason' => trim($validated['rejection_reason']),
        ])->save();

        return back()->with('status', 'Pendaftar dipindahkan ke Tertolak.');
    }

    public function activate(Registration $registration): RedirectResponse
    {
        $registration->forceFill([
            'status' => Registration::STATUS_PENDING,
            'expires_at' => now()->addDays(7),
            'verified_at' => null,
            'rejected_at' => null,
            'rejection_reason' => null,
        ])->save();

        return back()->with('status', 'Pendaftar diaktifkan kembali (Pending).');
    }
}
