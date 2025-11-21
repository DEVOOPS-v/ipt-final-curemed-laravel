<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Service;

class AppointmentController extends Controller
{
    public function index() {
        // Fetch all appointments
        $appointments = Appointment::all(); // No need to eager load doctor/patient/service if using text
        return view('appointments.index', compact('appointments'));
    }

    public function create() {
        // Only for autocomplete suggestions if you want
        $doctors = Doctor::all();
        $patients = Patient::all();
        $services = Service::all();
        return view('appointments.create', compact('doctors','patients','services'));
    }

    public function store(Request $request) {
        // Validation for text fields instead of IDs
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'patient_email'=> 'nullable|email|max:255',
            'doctor_name'  => 'required|string|max:255',
            'service_name' => 'required|string|max:255',
            'date'         => 'required|date',
            'time'         => 'required',
            'status'       => 'required|string|max:50',
            'notes'        => 'nullable|string',
        ]);

        Appointment::create([
            'patient_name' => $request->patient_name,
            'patient_email'=> $request->patient_email,
            'doctor_name'  => $request->doctor_name,
            'service_name' => $request->service_name,
            'date'         => $request->date,
            'time'         => $request->time,
            'status'       => $request->status,
            'notes'        => $request->notes,
        ]);

        return redirect()->route('appointments.index')->with('success','Appointment added.');
    }

    public function edit(Appointment $appointment) {
        // Fetch all for autocomplete suggestions
        $doctors = Doctor::all();
        $patients = Patient::all();
        $services = Service::all();
        return view('appointments.edit', compact('appointment','doctors','patients','services'));
    }

    public function update(Request $request, Appointment $appointment) {
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'patient_email'=> 'nullable|email|max:255',
            'doctor_name'  => 'required|string|max:255',
            'service_name' => 'required|string|max:255',
            'date'         => 'required|date',
            'time'         => 'required',
            'status'       => 'required|string|max:50',
            'notes'        => 'nullable|string',
        ]);

        $appointment->update([
            'patient_name' => $request->patient_name,
            'patient_email'=> $request->patient_email,
            'doctor_name'  => $request->doctor_name,
            'service_name' => $request->service_name,
            'date'         => $request->date,
            'time'         => $request->time,
            'status'       => $request->status,
            'notes'        => $request->notes,
        ]);

        return redirect()->route('appointments.index')->with('success','Appointment updated.');
    }

    public function destroy(Appointment $appointment) {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success','Appointment deleted.');
    }
}