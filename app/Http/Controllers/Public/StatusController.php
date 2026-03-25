<?php

namespace App\Http\Controllers\Public;

use App\Models\Registration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatusController
{
    public function index(Request $request): View|JsonResponse|RedirectResponse
    {
        Registration::purgeExpired();

        if ($request->expectsJson()) {
            $validated = $request->validate([
                'nik' => ['required', 'regex:/^\d{16,20}$/'],
            ], [
                'nik.regex' => 'NIK harus berupa angka (minimal 16 digit).',
            ]);

            $registration = Registration::query()
                ->where('nik', $validated['nik'])
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
                })
                ->latest()
                ->first();

            if (! $registration) {
                return response()->json([
                    'found' => false,
                    'message' => 'NIK belum terdaftar atau data sudah kedaluwarsa (expired).',
                ]);
            }

            $payload = [
                'found' => true,
                'registration_code' => $registration->registration_code,
                'status' => $registration->status,
                'expires_at' => optional($registration->expires_at)?->format('d-m-Y H:i'),
            ];

            if ($registration->status === Registration::STATUS_REJECTED) {
                $payload['rejection_reason'] = $registration->rejection_reason;
            }

            return response()->json($payload);
        }

        // UI status dipindahkan ke modal di landing.
        if ($request->hasAny(['cek', 'nik'])) {
            return redirect()->route('landing', array_filter([
                'cek' => 1,
                'nik' => $request->query('nik'),
            ]));
        }

        $nik = $request->query('nik');
        $registration = null;

        if ($nik) {
            $registration = Registration::query()
                ->where('nik', $nik)
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
                })
                ->latest()
                ->first();
        }

        return view('public.status', [
            'nik' => $nik,
            'registration' => $registration,
        ]);
    }
}
