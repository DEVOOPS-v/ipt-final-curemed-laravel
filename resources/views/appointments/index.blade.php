@extends('layouts.app')

@section('title', 'All Appointments')

@section('content')
<style>
    @keyframes float {0%,100%{transform:translateY(0px) rotate(-10deg);}50%{transform:translateY(-8px) rotate(-5deg);}}
    @keyframes fade-in-up {0%{opacity:0;transform:translateY(20px);}100%{opacity:1;transform:translateY(0);}}
    @keyframes fade-in-scale {0%{opacity:0;transform:translateY(30px) scale(0.9);}100%{opacity:1;transform:translateY(0) scale(1);}}
    .animate-float{animation:float 5s ease-in-out infinite;}
    .animate-fade-up{animation:fade-in-up 0.8s cubic-bezier(0.19,1,0.22,1) forwards;}
    .animate-fade-scale{animation:fade-in-scale 1s cubic-bezier(0.19,1,0.22,1) forwards;}
</style>

<div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 py-10 animate-fade-up">
    <div class="text-center mb-12 animate-fade-up">
        <h2 class="text-4xl md:text-5xl text-gray-800">Appointments</h2>
    </div>

    <div class="flex flex-col px-10 sm:flex-row justify-between items-start sm:items-center mb-8 border-b border-gray-200 pb-4">
        <h1 class="text-3xl text-blue-600 tracking-tight">Clinic Appointments</h1>
        <a href="{{ route('appointments.create') }}" class="mt-4 sm:mt-0 px-6 py-3 bg-blue-600 text-white font-semibold rounded-full shadow-lg hover:bg-blue-700 hover:scale-105 transform transition duration-300 flex items-center">
            <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Schedule New Appointment
        </a>
    </div>

    <div class="card bg-white shadow-2xl rounded-xl overflow-hidden ring-1 ring-gray-100">
        <div class="table-responsive">
            @if($appointments->count() > 0)
                <table class="table table-hover min-w-full divide-y divide-gray-200">
                    <thead class="bg-blue-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">Patient</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider hidden md:table-cell">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">Doctor</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider hidden lg:table-cell">Specialty</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider">Date & Time</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-blue-800 uppercase tracking-wider hidden sm:table-cell">Service</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-blue-800 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($appointments as $appointment)
                        <tr class="hover:bg-blue-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">{{ $appointment->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 hidden md:table-cell">{{ $appointment->patient->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-700 hidden lg:table-cell">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $appointment->doctor->specialty ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ \Carbon\Carbon::parse($appointment->date)->format('M d, Y') }}
                                <span class="text-xs text-gray-500 block">{{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 hidden sm:table-cell">{{ $appointment->service->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <a href="{{ route('appointments.edit', $appointment->id) }}" class="px-3 py-1 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 hover:scale-105 transform transition duration-300 text-xs">Edit</a>
                                <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600 hover:scale-105 transform transition duration-300 text-xs" onclick="return confirm('Delete this appointment?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="p-12 text-center animate-fade-up bg-gray-50/50">
                    <svg class="mx-auto h-16 w-16 text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-4 text-xl font-semibold text-gray-900">No Appointments Scheduled Yet</h3>
                    <p class="mt-2 text-md text-gray-600">Get started by scheduling your first visit.</p>
                    <a href="{{ route('appointments.create') }}" class="mt-6 inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-lg text-white bg-blue-600 hover:bg-blue-700 hover:scale-105 transform transition duration-300">
                        <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Schedule Appointment
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
