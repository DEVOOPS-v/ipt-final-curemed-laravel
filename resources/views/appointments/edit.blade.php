@extends('layouts.app')

@section('title', 'Edit Appointment')

@section('content')
<style>
    @keyframes float {0%,100%{transform:translateY(0px) rotate(-10deg);}50%{transform:translateY(-8px) rotate(-5deg);}}
    @keyframes fade-in-up {0%{opacity:0;transform:translateY(20px);}100%{opacity:1;transform:translateY(0);}}
    @keyframes fade-in-scale {0%{opacity:0;transform:translateY(30px) scale(0.9);}100%{opacity:1;transform:translateY(0) scale(1);}}
    .animate-float{animation:float 5s ease-in-out infinite;}
    .animate-fade-up{animation:fade-in-up 0.8s cubic-bezier(0.19,1,0.22,1) forwards;}
    .animate-fade-scale{animation:fade-in-scale 1s cubic-bezier(0.19,1,0.22,1) forwards;}
</style>

<div class="max-w-4xl mx-auto px-4 py-10 animate-fade-up">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-blue-600">Edit Appointment</h2>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('appointments.update', $appointment->id) }}" method="POST" class="bg-white shadow-2xl rounded-xl p-6 space-y-4 ring-1 ring-gray-100">
        @csrf
        @method('PUT')

        {{-- Patient Name --}}
        <div>
            <label class="block font-medium text-gray-700">Patient Name</label>
            <input type="text" name="patient_name" placeholder="Enter patient full name" class="w-full border rounded p-2" value="{{ old('patient_name', $appointment->patient->first_name.' '.$appointment->patient->last_name) }}">
        </div>

        {{-- Patient Email --}}
        <div>
            <label class="block font-medium text-gray-700">Patient Email</label>
            <input type="email" name="patient_email" placeholder="Enter patient email" class="w-full border rounded p-2" value="{{ old('patient_email', $appointment->patient->email) }}">
        </div>

        {{-- Doctor Name --}}
        <div>
            <label class="block font-medium text-gray-700">Doctor Name</label>
            <input type="text" name="doctor_name" placeholder="Enter doctor full name" class="w-full border rounded p-2" value="{{ old('doctor_name', $appointment->doctor->first_name.' '.$appointment->doctor->last_name) }}">
        </div>

        {{-- Service Name --}}
        <div>
            <label class="block font-medium text-gray-700">Service</label>
            <input type="text" name="service_name" placeholder="Enter service name" class="w-full border rounded p-2" value="{{ old('service_name', $appointment->service->name) }}">
        </div>

        {{-- Date and Time --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-gray-700">Date</label>
                <input type="date" name="date" value="{{ old('date', $appointment->date) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-medium text-gray-700">Time</label>
                <input type="time" name="time" value="{{ old('time', $appointment->time) }}" class="w-full border rounded p-2">
            </div>
        </div>

        {{-- Status --}}
        <div>
            <label class="block font-medium text-gray-700">Status</label>
            <input type="text" name="status" placeholder="Scheduled, Completed, Cancelled" class="w-full border rounded p-2" value="{{ old('status', ucfirst($appointment->status)) }}">
        </div>

        {{-- Notes --}}
        <div>
            <label class="block font-medium text-gray-700">Notes</label>
            <textarea name="notes" rows="3" class="w-full border rounded p-2">{{ old('notes', $appointment->notes) }}</textarea>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end space-x-2">
            <a href="{{ route('appointments.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>
        </div>
    </form>
</div>
@endsection
