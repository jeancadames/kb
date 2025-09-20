<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Inertia;

class DeleteAppointmentController extends Controller
{
    public function index(Request $request)
    {
        $tz = 'America/Santo_Domingo';
        $nowUtc = now($tz)->utc();

        $appointments = Appointment::query()
        ->where('appointment_at', '>=', $nowUtc->toDateTimeString())
        ->with('doctor:id,name,specialty,room')
        ->latest();

        return Inertia::render('Delete', [
            'appointments' => $appointments->paginate(3)->withQueryString(),
        ]);
    }
}
