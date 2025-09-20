<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::query()
        ->with('doctor:id,name,specialty,room')
    ->where('user_id', $request->user()->id)
        ->latest();

        return Inertia::render('History', [
            'appointments' => $appointments->paginate(3)->withQueryString(),
        ]);
    }
}
