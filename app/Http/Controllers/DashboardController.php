<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tz = 'America/Santo_Domingo';
        $nowUtc = now($tz)->utc();

        $appointments = Appointment::query()
        ->where('appointment_at', '>=', $nowUtc->toDateTimeString())
    ->where('user_id', $request->user()->id)
        ->with('doctor:id,name,specialty,room')
        ->latest();

        return Inertia::render('Dashboard', [
            'appointments' => $appointments->paginate(3)->withQueryString(),
        ]);
    }
}
