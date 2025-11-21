{{-- resources/views/home.blade.php --}}

@extends('layouts.app')

@section('styles')
{{-- AOS CSS --}}
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    /* Keyframe Animations */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    @keyframes pulse-slow {
        0%, 100% { opacity: 0.4; }
        50% { opacity: 0.7; }
    }

    .animate-float { animation: float 4s ease-in-out infinite; }
    .animate-pulse-slow { animation: pulse-slow 3s ease-in-out infinite; }

    /* Hover Effects */
    .hover-lift { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .hover-lift:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1); }

    /* Button Shine Effect */
    .btn-shine { position: relative; overflow: hidden; }
    .btn-shine::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s ease;
    }
    .btn-shine:hover::before { left: 100%; }

    /* Image Zoom */
    .img-zoom { overflow: hidden; }
    .img-zoom img { transition: transform 0.5s ease; }
    .img-zoom:hover img { transform: scale(1.1); }

    html { scroll-behavior: smooth; }
</style>
@endsection

@section('content')
{{-- 💡 Added a wrapper div with data-aos="fade" for an overall page fade-in effect --}}
<div class="bg-white w-full min-h-screen" data-aos="fade" data-aos-duration="1500">

    {{-- Include Navbar Component --}}
    {{-- @include('components.navbar') --}}

    <section class="px-6 md:px-20 py-20">
        <div class="text-center max-w-4xl mx-auto">
            <h1 
                class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight"
                data-aos="fade-down"
                data-aos-duration="800"
            >
                Get high-quality service with <br> <span class="text-blue-600">quality medicine</span>
            </h1>
            <p 
                class="mt-4 text-gray-500 text-lg"
                data-aos="fade-up"
                data-aos-delay="200"
                data-aos-duration="800"
            >
                Take control of your health and experience the benefits of healthcare with our platform.
            </p>

            <div 
                class="mt-8 flex justify-center gap-4"
                data-aos="fade-up"
                data-aos-delay="400"
                data-aos-duration="800"
            >
                <a href="#about" class="px-6 py-3 bg-blue-600 text-white rounded-full font-medium hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/30 hover:-translate-y-1 transition-all duration-300 btn-shine">
                    About Us
                </a>
                <a href="/appointments" class="px-6 py-3 border-2 border-blue-600 text-blue-600 rounded-full font-medium hover:bg-blue-600 hover:text-white hover:-translate-y-1 transition-all duration-300" data-aos="zoom-in" data-aos-delay="600" data-aos-duration="800">
                    Book an Appointment
                </a>
            </div>
        </div>

        <div class="mt-16 grid md:grid-cols-3 gap-6 items-stretch">
            <div 
                class="bg-blue-600 text-white p-8 rounded-2xl flex flex-col justify-between hover-lift group cursor-pointer relative overflow-hidden"
                data-aos="fade-right"
                data-aos-delay="200"
                data-aos-duration="800"
            >
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <p class="text-sm text-blue-200">New client</p>
                    <p class="text-5xl font-bold mt-2 counter" data-target="320">0</p>
                </div>
                <a href="#services" class="relative z-10 mt-6 px-5 py-2.5 border border-white/50 rounded-full text-sm hover:bg-white hover:text-blue-600 transition-all duration-300 inline-block w-fit">
                    Services →
                </a>
            </div>

            <div 
                class="rounded-2xl overflow-hidden shadow-lg hover-lift img-zoom relative group"
                data-aos="zoom-in"
                data-aos-delay="400"
                data-aos-duration="800"
            >
                <img src="{{ asset('images/doctor-consultation.png') }}" alt="Doctor Consultation" class="w-full h-full object-cover min-h-[280px]">
                <div class="absolute inset-0 bg-gradient-to-t from-blue-600/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                    <div class="text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                        <p class="font-semibold text-lg">Expert Care</p>
                        <p class="text-sm text-blue-100">Professional consultations</p>
                    </div>
                </div>
            </div>

            <div 
                class="bg-gray-50 p-8 rounded-2xl flex flex-col justify-between hover-lift group cursor-pointer"
                data-aos="fade-left"
                data-aos-delay="600"
                data-aos-duration="800"
            >
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 group-hover:rotate-6 transition-all duration-300">
                    <svg class="w-6 h-6 text-blue-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-lg text-gray-900 group-hover:text-blue-600 transition-colors duration-300">Virtual consultation</h3>
                    <p class="mt-2 text-gray-500 text-sm">Timely care with virtual consultation typically being scheduled.</p>
                </div>
                <a href="#" class="mt-6 px-5 py-2.5 border-2 border-blue-600 rounded-full text-sm text-blue-600 hover:bg-blue-600 hover:text-white transition-all duration-300 inline-block w-fit">
                    View More →
                </a>
            </div>
        </div>
    </section>

    <section id="services" class="px-6 md:px-20 py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-14">
                <span 
                    class="inline-block px-4 py-1.5 bg-blue-100 text-blue-600 rounded-full text-sm font-medium mb-4"
                    data-aos="fade-down"
                    data-aos-duration="600"
                >Our Services</span>
                <h2 
                    class="text-3xl md:text-4xl font-bold text-gray-900"
                    data-aos="fade-up"
                    data-aos-delay="100"
                    data-aos-duration="800"
                >Healthcare Services We Provide</h2>
                <p 
                    class="text-gray-500 mt-4 max-w-2xl mx-auto"
                    data-aos="fade-up"
                    data-aos-delay="200"
                    data-aos-duration="800"
                >Comprehensive healthcare services designed to meet all your medical needs.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                $services = [
                    ['icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'title' => 'Cardiology', 'desc' => 'Expert heart care with advanced diagnostics'],
                    ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'title' => 'General Checkup', 'desc' => 'Comprehensive health assessments'],
                    ['icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z', 'title' => 'Laboratory', 'desc' => 'State-of-the-art testing facilities'],
                    ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => '24/7 Support', 'desc' => 'Round-the-clock medical assistance'],
                ];
                @endphp
                @foreach($services as $index => $service)
                <div 
                    class="bg-white p-6 rounded-2xl hover-lift group cursor-pointer"
                    data-aos="fade-up"
                    data-aos-delay="{{ 300 + ($index * 100) }}"
                    data-aos-duration="800"
                >
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-blue-600 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $service['icon'] }}"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 group-hover:text-blue-600 transition-colors duration-300">{{ $service['title'] }}</h3>
                    <p class="mt-2 text-gray-500 text-sm">{{ $service['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="about" class="px-6 md:px-20 py-20">
        <div class="max-w-6xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="relative">
                    <div 
                        class="rounded-2xl overflow-hidden shadow-xl img-zoom"
                        data-aos="fade-right"
                        data-aos-duration="1000"
                    >
                        <img src="{{ asset('images/about-medical.jpg') }}" alt="Medical Team" class="w-full">
                    </div>
                    <div 
                        class="absolute -bottom-6 -right-6 bg-blue-600 text-white p-6 rounded-2xl shadow-xl hover-lift animate-float"
                        data-aos="zoom-in"
                        data-aos-delay="400"
                        data-aos-duration="800"
                    >
                        <p class="text-4xl font-bold counter" data-target="15">0</p>
                        <p class="text-sm text-blue-200">Years Experience</p>
                    </div>
                    <div class="absolute top-8 -left-4 w-16 h-16 bg-yellow-400 rounded-full opacity-50 animate-pulse-slow"></div>
                </div>
                <div>
                    <span 
                        class="inline-block px-4 py-1.5 bg-blue-100 text-blue-600 rounded-full text-sm font-medium mb-4"
                        data-aos="fade-left"
                        data-aos-duration="600"
                    >About Us</span>
                    <h2 
                        class="text-3xl md:text-4xl font-bold text-gray-900 mb-6"
                        data-aos="fade-left"
                        data-aos-delay="100"
                        data-aos-duration="800"
                    >Welcome to Our Healthcare Center</h2>
                    <p 
                        class="text-gray-500 leading-relaxed mb-6"
                        data-aos="fade-left"
                        data-aos-delay="200"
                        data-aos-duration="800"
                    >
                        A shining beacon of wellness where we deliver top-notch medical services with a primary focus on prioritizing your health above all else.
                    </p>
                    <div class="space-y-4 mb-8">
                        @foreach(['Licensed and highly skilled professionals', 'User-friendly platform for patients', 'Accessible healthcare for everyone'] as $index => $feature)
                        <div 
                            class="flex items-center gap-3 group cursor-pointer"
                            data-aos="fade-left"
                            data-aos-delay="{{ 300 + ($index * 100) }}"
                            data-aos-duration="600"
                        >
                            <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center group-hover:bg-green-500 transition-all duration-300">
                                <svg class="w-4 h-4 text-green-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <p class="text-gray-600">{{ $feature }}</p>
                        </div>
                        @endforeach
                    </div>
                    <a 
                        href="#contact" 
                        class="inline-flex px-8 py-3 bg-blue-600 text-white rounded-full font-medium hover:bg-blue-700 hover:-translate-y-1 transition-all duration-300 btn-shine"
                        data-aos="fade-up"
                        data-aos-delay="600"
                        data-aos-duration="800"
                    >
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="team" class="px-6 md:px-20 py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-14">
                <span 
                    class="inline-block px-4 py-1.5 bg-blue-100 text-blue-600 rounded-full text-sm font-medium mb-4"
                    data-aos="fade-down"
                    data-aos-duration="600"
                >Our Team</span>
                <h2 
                    class="text-3xl md:text-4xl font-bold text-gray-900"
                    data-aos="fade-up"
                    data-aos-delay="100"
                    data-aos-duration="800"
                >Meet Our Expert Doctors</h2>
                <p 
                    class="text-gray-500 mt-4 max-w-2xl mx-auto"
                    data-aos="fade-up"
                    data-aos-delay="200"
                    data-aos-duration="800"
                >Our exceptional team brings knowledge and experience from various medical fields.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                $doctors = [
                    ['name' => 'Dr. Sarah Johnson', 'specialty' => 'Cardiologist', 'img' => 'doctor-1.jpg'],
                    ['name' => 'Dr. Michael Chen', 'specialty' => 'Neurologist', 'img' => 'doctor-2.jpg'],
                    ['name' => 'Dr. Emily Davis', 'specialty' => 'Pediatrician', 'img' => 'doctor-3.jpg'],
                    ['name' => 'Dr. James Wilson', 'specialty' => 'Orthopedic', 'img' => 'doctor-4.jpg'],
                ];
                @endphp
                @foreach($doctors as $index => $doctor)
                <div 
                    class="bg-white rounded-2xl overflow-hidden group hover-lift"
                    data-aos="flip-up"
                    data-aos-delay="{{ 300 + ($index * 150) }}"
                    data-aos-duration="800"
                >
                    <div class="relative img-zoom">
                        <img src="{{ asset('images/' . $doctor['img']) }}" alt="{{ $doctor['name'] }}" class="w-full h-64 object-cover">
                    </div>
                    <div class="p-5 text-center">
                        <h3 class="font-bold text-lg text-gray-900 group-hover:text-blue-600 transition-colors duration-300">{{ $doctor['name'] }}</h3>
                        <p class="text-blue-600 text-sm">{{ $doctor['specialty'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="px-6 md:px-20 py-20">
        <div 
            class="max-w-4xl mx-auto bg-blue-600 rounded-3xl p-10 md:p-16 text-center relative overflow-hidden"
            data-aos="zoom-in-up"
            data-aos-duration="1000"
        >
            <div class="absolute top-0 left-0 w-40 h-40 bg-blue-500 rounded-full -translate-x-1/2 -translate-y-1/2 animate-pulse-slow"></div>
            <div class="absolute bottom-0 right-0 w-60 h-60 bg-blue-500 rounded-full translate-x-1/3 translate-y-1/3 animate-pulse-slow"></div>
            <div class="relative z-10">
                <h2 
                    class="text-3xl md:text-4xl font-bold text-white mb-4"
                    data-aos="fade-down"
                    data-aos-delay="200"
                    data-aos-duration="800"
                >Start Your Path to Wellness</h2>
                <p 
                    class="text-blue-100 mb-8 max-w-xl mx-auto"
                    data-aos="fade-up"
                    data-aos-delay="300"
                    data-aos-duration="800"
                >Get a FREE consultation with our experienced healthcare professionals.</p>
                <a 
                    href="/appointments" 
                    class="inline-flex px-8 py-4 bg-white text-blue-600 rounded-full font-semibold hover:bg-gray-100 hover:-translate-y-1 hover:shadow-xl transition-all duration-300"
                    data-aos="zoom-in"
                    data-aos-delay="400"
                    data-aos-duration="800"
                >
                    Book Free Consultation
                </a>
            </div>
        </div>
    </section>

    {{-- Include Footer Component --}}
    @include('partials.footer')

</div>
@endsection

@section('scripts')
{{-- AOS JS --}}
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
