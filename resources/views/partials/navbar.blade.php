<div>
    <nav 
        x-data="{ 
            scrolled: false, 
            intro: true,
            mobileOpen: false 
        }" 
        x-init="setTimeout(() => { intro = false }, 100)"
        x-on:scroll.window="scrolled = window.scrollY > 80"
        :class="{ 
            'opacity-0 -translate-y-full': intro,
            'translate-y-0 opacity-100 shadow-lg': scrolled && !intro,
            'translate-y-0 opacity-100': !scrolled && !intro
        }"
        class="fixed top-0 left-0 w-full z-50 transition-all duration-500 ease-in-out bg-white/95 backdrop-blur-md px-6 md:px-20 py-4 border-b border-gray-100"
    >
        <div class="flex justify-between items-center w-full">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2 hover:scale-105 transition-transform duration-300">
                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-900">CureMed</span>
            </a>

            {{-- Desktop Menu --}}
            <ul class="hidden md:flex items-center space-x-2">
                <li>
                    <a href="{{ url('/about') }}" 
                       class="px-5 py-2 text-gray-600 hover:text-blue-600 rounded-full border border-transparent 
                              hover:border-blue-600 transition-all duration-300 text-sm font-medium">
                        About Us
                    </a>
                </li>

                <li>
                    <a href="{{ url('/services') }}" 
                       class="px-5 py-2 text-gray-600 hover:text-blue-600 rounded-full border border-transparent 
                              hover:border-blue-600 transition-all duration-300 text-sm font-medium">
                        Services
                    </a>
                </li>

                <li>
                    <a href="{{ url('/patients') }}" 
                       class="px-5 py-2 text-gray-600 hover:text-blue-600 rounded-full border border-transparent 
                              hover:border-blue-600 transition-all duration-300 text-sm font-medium">
                        Patients
                    </a>
                </li>

                <li>
                    <a href="{{ url('/appointments') }}" 
                       class="px-5 py-2 text-gray-600 hover:text-blue-600 rounded-full border border-transparent 
                              hover:border-blue-600 transition-all duration-300 text-sm font-medium">
                        Appointments
                    </a>
                </li>
            </ul>

            {{-- Right Side --}}
            <div class="flex items-center space-x-4">
                <a href="/appointments" 
                   class="hidden md:inline-flex px-6 py-2.5 bg-blue-600 text-white rounded-full text-sm font-medium 
                          hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/30 hover:-translate-y-1 
                          transition-all duration-300 relative overflow-hidden group">
                    <span class="relative z-10">Book Appointment</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent 
                                -translate-x-full group-hover:translate-x-full transition-transform duration-500">
                    </div>
                </a>

                {{-- Mobile Menu Button --}}
                <button 
                    @click="mobileOpen = !mobileOpen"
                    class="md:hidden p-2 hover:bg-gray-100 rounded-lg transition-colors duration-300"
                >
                    <svg 
                        x-show="!mobileOpen" 
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 rotate-90"
                        x-transition:enter-end="opacity-100 rotate-0"
                        class="w-6 h-6" 
                        fill="none" 
                        stroke="currentColor" 
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                    <svg 
                        x-show="mobileOpen" 
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 rotate-90"
                        x-transition:enter-end="opacity-100 rotate-0"
                        class="w-6 h-6" 
                        fill="none" 
                        stroke="currentColor" 
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div 
            x-show="mobileOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-4"
            @click.away="mobileOpen = false"
            class="md:hidden mt-4 py-4 border-t border-gray-100"
        >
            <ul class="space-y-2">

                <li>
                    <a href="/about" 
                       @click="mobileOpen = false"
                       class="block py-3 px-4 text-gray-700 hover:text-blue-600 hover:bg-blue-50 
                              rounded-lg transition-all duration-300">
                        About Us
                    </a>
                </li>

                <li>
                    <a href="/services" 
                       @click="mobileOpen = false"
                       class="block py-3 px-4 text-gray-700 hover:text-blue-600 hover:bg-blue-50 
                              rounded-lg transition-all duration-300">
                        Services
                    </a>
                </li>

                <li>
                    <a href="/patients" 
                       @click="mobileOpen = false"
                       class="block py-3 px-4 text-gray-700 hover:text-blue-600 hover:bg-blue-50 
                              rounded-lg transition-all duration-300">
                        Patients
                    </a>
                </li>

                <li>
                    <a href="/appointments" 
                       @click="mobileOpen = false"
                       class="block py-3 px-4 text-gray-700 hover:text-blue-600 hover:bg-blue-50 
                              rounded-lg transition-all duration-300">
                        Appointments
                    </a>
                </li>

                <li class="pt-2">
                    <a href="/appointments" 
                       class="block py-3 px-6 bg-blue-600 text-white rounded-full text-center font-medium 
                              hover:bg-blue-700 transition-colors duration-300">
                        Book Appointment
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    {{-- Spacer --}}
    <div class="h-20"></div>
</div>
