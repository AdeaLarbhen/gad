<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Store a newly created appointment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_date' => ['required', 'date'],
            'title' => ['nullable', 'string', 'max:255'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        Appointment::create([
            'appointment_date' => $validated['appointment_date'],
            'title' => $validated['title'] ?? 'MSWD Appointment',
            'client_name' => $validated['client_name'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Appointment saved successfully!');
    }

    /**
     * Display all appointments.
     */
    public function index()
    {
        $appointments = Appointment::orderBy('appointment_date', 'asc')->get();

        return view('appointments.index', compact('appointments'));
    }

    /**
     * Remove the specified appointment.
     */
    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return back()->with('success', 'Appointment deleted successfully!');
    }
}
