<?php

namespace App\Http\Controllers\Admin;

use App\Models\Registration;
use Illuminate\View\View;

class DashboardController
{
    public function __invoke(): View
    {
        Registration::purgeExpired();

        return view('admin.dashboard', [
            'pendingCount' => Registration::query()->where('status', Registration::STATUS_PENDING)->count(),
            'verifiedCount' => Registration::query()->where('status', Registration::STATUS_VERIFIED)->count(),
            'rejectedCount' => Registration::query()->where('status', Registration::STATUS_REJECTED)->count(),
        ]);
    }
}
