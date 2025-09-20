<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        $doctors = Doctor::query()
            ->latest();
        $appointments = Appointment::query()
        ->with('doctor:id,name,specialty,room')
    ->where('user_id', $request->user()->id)
        ->latest();

        return Inertia::render('Appointment', [
            'doctors' => $doctors->get(),
            'appointments' => $appointments->get(),
        ]);
    }

    public function store(StoreAppointmentRequest $request): Response
    {

        $created_appointment = Appointment::create($request->validated());
        $created_appointment->load('doctor:id,name,specialty,room');
        return Inertia::render('Confirmation', [
            'created_appointment' => $created_appointment,
        ]);
    }
    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();
        return redirect()->route('dashboard')->with('message', 'Appointment Removed.');
    }
}
