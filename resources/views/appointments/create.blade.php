@extends('layouts.app')

@section('title', 'Create Appointment')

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
        <h2 class="text-4xl font-bold text-blue-600">Schedule New Appointment</h2>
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

    <form action="{{ route('appointments.store') }}" method="POST" class="bg-white shadow-2xl rounded-xl p-6 space-y-6 ring-1 ring-gray-100">
        @csrf

        {{-- Patient Name --}}
        <div class="relative">
            <label class="block font-medium text-gray-700">Patient Name</label>
            <input type="text" id="patient_name" placeholder="Type patient name..." class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" autocomplete="off" value="{{ old('patient_name') }}">
            <input type="hidden" name="patient_id" id="patient_id">
            <ul id="patient_suggestions" class="absolute z-10 bg-white border border-gray-300 rounded-lg w-full mt-1 max-h-40 overflow-auto hidden"></ul>
        </div>

        {{-- Doctor Name --}}
        <div class="relative">
            <label class="block font-medium text-gray-700">Doctor Name</label>
            <input type="text" id="doctor_name" placeholder="Type doctor name..." class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" autocomplete="off" value="{{ old('doctor_name') }}">
            <input type="hidden" name="doctor_id" id="doctor_id">
            <ul id="doctor_suggestions" class="absolute z-10 bg-white border border-gray-300 rounded-lg w-full mt-1 max-h-40 overflow-auto hidden"></ul>
        </div>

        {{-- Service --}}
        <div class="relative">
            <label class="block font-medium text-gray-700">Service</label>
            <input type="text" id="service_name" placeholder="Enter service..." class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" value="{{ old('service_name') }}">
            <input type="hidden" name="service_id" id="service_id">
            <ul id="service_suggestions" class="absolute z-10 bg-white border border-gray-300 rounded-lg w-full mt-1 max-h-40 overflow-auto hidden"></ul>
        </div>

        {{-- Date and Time --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-gray-700">Date</label>
                <input type="date" name="date" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" value="{{ old('date') }}">
            </div>
            <div>
                <label class="block font-medium text-gray-700">Time</label>
                <input type="time" name="time" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" value="{{ old('time') }}">
            </div>
        </div>

        {{-- Status --}}
        <div>
            <label class="block font-medium text-gray-700">Status</label>
            <input type="text" name="status" placeholder="Scheduled, Completed, Cancelled" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" value="{{ old('status', 'Scheduled') }}">
        </div>

        {{-- Notes --}}
        <div>
            <label class="block font-medium text-gray-700">Notes</label>
            <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">{{ old('notes') }}</textarea>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end space-x-2">
            <a href="{{ route('appointments.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 transition">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Schedule</button>
        </div>
    </form>
</div>

<script>
function debounce(func, delay) {
    let timer;
    return function(...args) {
        clearTimeout(timer);
        timer = setTimeout(() => func.apply(this, args), delay);
    };
}

function setupAutocomplete(inputId, suggestionsId, hiddenId, data) {
    const input = document.getElementById(inputId);
    const hidden = document.getElementById(hiddenId);
    const suggestions = document.getElementById(suggestionsId);

    input.addEventListener('input', debounce(() => {
        const value = input.value.toLowerCase();
        suggestions.innerHTML = '';
        hidden.value = '';
        if(!value) return suggestions.classList.add('hidden');
        const filtered = data.filter(item => item.name.toLowerCase().includes(value));
        if(filtered.length === 0) return suggestions.classList.add('hidden');

        filtered.forEach(item => {
            const li = document.createElement('li');
            li.textContent = item.name;
            li.className = 'px-3 py-2 hover:bg-blue-100 cursor-pointer';
            li.addEventListener('click', () => {
                input.value = item.name;
                hidden.value = item.id;
                suggestions.classList.add('hidden');
            });
            suggestions.appendChild(li);
        });
        suggestions.classList.remove('hidden');
    }, 300));
}

// Pass actual IDs with names
const patientData = @json($patients->map(fn($p)=>['id'=>$p->id,'name'=>$p->first_name.' '.$p->last_name]));
const doctorData  = @json($doctors->map(fn($d)=>['id'=>$d->id,'name'=>$d->first_name.' '.$d->last_name]));
const serviceData = @json($services->map(fn($s)=>['id'=>$s->id,'name'=>$s->name]));

setupAutocomplete('patient_name','patient_suggestions','patient_id', patientData);
setupAutocomplete('doctor_name','doctor_suggestions','doctor_id', doctorData);
setupAutocomplete('service_name','service_suggestions','service_id', serviceData);
</script>
@endsection
