@extends('layouts.app')

@section('title', 'Appointment Details')

@section('content')
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(-10deg); }
        50% { transform: translateY(-8px) rotate(-5deg); }
    }
    @keyframes fade-in-up {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    @keyframes fade-in-scale {
        0% { opacity: 0; transform: translateY(30px) scale(0.9); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    .animate-float { animation: float 5s ease-in-out infinite; }
    .animate-fade-up { animation: fade-in-up 0.8s cubic-bezier(0.19,1,0.22,1) forwards; }
    .animate-fade-scale { animation: fade-in-scale 1s cubic-bezier(0.19,1,0.22,1) forwards; }
</style>

<div class="max-w-3xl mx-auto px-4 py-10 animate-fade-up">
    <div class="bg-white shadow-2xl rounded-xl p-6 ring-1 ring-gray-100">
        <h2 class="text-4xl font-bold text-blue-600 mb-4">Appointment Details</h2>

        <div class="space-y-2 text-gray-700">
            <p><strong>Patient:</strong> {{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</p>
            <p><strong>Email:</strong> {{ $appointment->patient->email }}</p>
            <p><strong>Doctor:</strong> {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }} ({{ $appointment->doctor->specialty ?? 'N/A' }})</p>
            <p><strong>Service:</strong> {{ $appointment->service->name }}</p>
            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($appointment->date)->format('M d, Y') }}</p>
            <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}</p>
            <p><strong>Status:</strong> <span class="capitalize">{{ $appointment->status }}</span></p>
            <p><strong>Notes:</strong> {{ $appointment->notes ?? 'None' }}</p>
        </div>

        <div class="mt-6 flex space-x-2">
            <a href="{{ route('appointments.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Back</a>
            <a href="{{ route('appointments.edit', $appointment->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Edit</a>
        </div>
    </div>
</div>
@endsection
