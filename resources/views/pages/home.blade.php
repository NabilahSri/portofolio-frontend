@extends('layouts.app')

@section('title', 'Home - Bill')

@section('content')

    {{-- Home --}}
    <section id="home"
        class="min-h-screen relative flex flex-col justify-center items-center text-white overflow-hidden gradient-bg"
        style="padding-top: 70px;">

        <!-- Background Particles -->
        <div class="particles-container" id="particles"></div>

        <!-- Content -->
        <div class="relative z-10 text-center px-6 max-w-3xl">

            <!-- Main Heading -->
            <h1 class="text-5xl md:text-6xl font-extrabold mb-4 fade-in">
                {{ __('home.greeting') }} <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-green-400">Bill</span>
                <span class="wave">👋</span>
            </h1>

            <!-- Subheading -->
            <p class="text-xl md:text-2xl mb-2 text-blue-200 fade-in delay-200">{{ __('home.description') }}</p>

            <!-- Typing effect -->
            <div class="h-12 flex items-center justify-center">
                <p class="text-xl md:text-2xl font-mono h-10 flex items-center" x-data="{
                    words: ['Web Developer', 'Mobile Developer', 'Fullstack Developer'],
                    current: 0,
                    text: '',
                    forward: true,
                    init() {
                        setInterval(() => {
                            if (this.forward) {
                                this.text = this.words[this.current].substring(0, this.text.length + 1)
                                if (this.text === this.words[this.current]) {
                                    setTimeout(() => this.forward = false, 1500)
                                }
                            } else {
                                this.text = this.words[this.current].substring(0, this.text.length - 1)
                                if (this.text === '') {
                                    this.forward = true
                                    this.current = (this.current + 1) % this.words.length
                                }
                            }
                        }, 150)
                    }
                }">
                    <span x-text="text"
                        class="bg-gradient-to-r from-cyan-400 to-green-400 bg-clip-text text-transparent font-bold"></span>
                    <span class="typing-cursor" x-show="forward"></span>
                </p>
            </div>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mt-8">
                <a href="#portfolio"
                    class="group inline-flex items-center px-6 py-3 font-semibold rounded-full bg-gradient-to-r from-blue-500 to-green-500 text-white shadow-lg hover:shadow-xl hover:scale-105 transition opacity-0 fade-in delay-400 relative overflow-hidden">
                    <span class="relative z-10">{{ __('home.portofolio_button') }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 relative z-10" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M16.707 10.293a1 1 0 010 1.414l-6 6a1 1 0 01-1.414 0l-6-6a1 1 0 111.414-1.414L9 14.586V3a1 1 0 012 0v11.586l4.293-4.293a1 1 0 011.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-blue-600 to-green-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                </a>
                <a href="/cv.pdf" target="_blank"
                    class="group inline-flex items-center px-6 py-3 font-semibold rounded-full border-2 border-blue-400 text-white hover:bg-blue-400/10 transition opacity-0 fade-in delay-600 relative overflow-hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 group-hover:scale-110 transition-transform"
                        viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="relative z-10">{{ __('home.download_cv') }}</span>
                    <div
                        class="absolute inset-0 bg-blue-400/5 transform scale-0 group-hover:scale-100 transition-transform duration-300 rounded-full">
                    </div>
                </a>
            </div>

            <!-- Tech Stack -->
            <div class="mt-12 opacity-0 fade-in delay-800">
                <p class="text-sm text-blue-300 mb-4">{{ __('home.technologies') }}</p>
                <div class="flex flex-wrap justify-center gap-6">
                    @for ($i = 0; $i < 6; $i++)
                        <div class="flex flex-col items-center group">
                            <div class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center tech-icon">
                                <i class="fab fa-laravel text-xl text-red-500"></i>
                            </div>
                            <span
                                class="mt-2 text-sm font-medium text-blue-200 group-hover:text-white transition-colors">Laravel</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 opacity-0 fade-in delay-1000 z-10">
            <a href="#about"
                class="animate-bounce flex justify-center items-center w-10 h-10 rounded-full border-2 border-blue-400/50 hover:border-blue-400 transition-colors">
                <svg class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </a>
        </div>

        <!-- Wave Divider -->
        <div class="shape-divider">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"
                    class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gradient-to-b from-slate-900 to-slate-800 flex items-center justify-center">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl md:text-4xl font-bold mb-16 text-center">
                <span class="code-bracket">About Me</span>
            </h2>

            <div class="flex flex-col md:flex-row gap-12">
                <!-- Foto & Experience -->
                <div class="w-full md:w-2/5 flex flex-col items-center">
                    <div class="relative mb-8">
                        <div class="hexagon w-64 h-72 mx-auto bg-gradient-to-br from-blue-500 to-green-400 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                                alt="Bill" class="w-full h-full object-cover hexagon">
                        </div>
                        <div
                            class="absolute -bottom-4 -right-4 w-28 h-28 bg-blue-500/20 rounded-xl backdrop-blur-sm border border-blue-500/30 flex items-center justify-center">
                            <div class="text-center">
                                <span class="text-2xl font-bold text-white">2+</span>
                                <p class="text-xs text-blue-300 mt-1">Years Experience</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi, Skills, Career & Education -->
                <div class="w-full md:w-3/5 space-y-10">
                    <!-- Terminal-style About -->
                    <div class="terminal-window">
                        <div class="terminal-header">
                            <div class="terminal-button bg-red-400"></div>
                            <div class="terminal-button bg-yellow-400"></div>
                            <div class="terminal-button bg-green-400"></div>
                            <span class="text-xs text-blue-300 ml-2">about_bill.txt</span>
                        </div>
                        <div class="terminal-content">
                            <p class="text-green-400">$ bill --description</p>
                            <p class="mt-2">Saya seorang Web & Mobile Developer dengan fokus pada Laravel dan Flutter.
                                Saya senang membangun aplikasi cepat, aman, dan user-friendly.</p>

                            <p class="text-green-400 mt-6">$ bill --skills</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div>
                                    <p class="text-sm text-blue-300">Laravel <span class="float-right">90%</span></p>
                                    <div class="skill-bar">
                                        <div class="skill-progress bg-blue-500" style="width: 90%"></div>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm text-blue-300">Flutter <span class="float-right">85%</span></p>
                                    <div class="skill-bar">
                                        <div class="skill-progress bg-green-500" style="width: 85%"></div>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm text-blue-300">Tailwind <span class="float-right">95%</span></p>
                                    <div class="skill-bar">
                                        <div class="skill-progress bg-purple-500" style="width: 95%"></div>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm text-blue-300">API Design <span class="float-right">80%</span></p>
                                    <div class="skill-bar">
                                        <div class="skill-progress bg-yellow-500" style="width: 80%"></div>
                                    </div>
                                </div>
                            </div>
                            <p class="text-green-400 mt-6">$ <span class="terminal-cursor"></span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Career & Education Timeline -->
            <div class="flex flex-col md:flex-row gap-8 mt-12">
                <!-- Career -->
                <div class="w-full md:w-1/2">
                    <h3 class="text-2xl font-bold mb-6 text-white flex items-center">
                        <svg class="w-6 h-6 text-blue-400 mr-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        Experience
                    </h3>
                    <div class="space-y-8 relative">
                        @for ($i = 0; $i < 2; $i++)
                            <div class="timeline-item pl-8 relative">
                                <div
                                    class="absolute w-4 h-4 bg-blue-500 rounded-full -left-2 top-2 border-4 border-slate-900">
                                </div>
                                <div class="bg-slate-800/50 backdrop-blur-md p-5 rounded-xl border border-slate-700/50">
                                    <span class="text-sm text-blue-300">2023 - Sekarang</span>
                                    <h4 class="text-lg font-semibold text-white mt-1">Freelance Web & Mobile Developer
                                    </h4>
                                    <p class="text-slate-300 mt-2">Mengerjakan project Laravel & Flutter untuk berbagai
                                        klien.</p>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Education -->
                <div class="w-full md:w-1/2">
                    <h3 class="text-2xl font-bold mb-6 text-white flex items-center">
                        <svg class="w-6 h-6 text-green-400 mr-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path
                                d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                        </svg>
                        Education
                    </h3>
                    <div class="space-y-8 relative">
                        @for ($i = 0; $i < 2; $i++)
                            <div class="timeline-item pl-8 relative">
                                <div
                                    class="absolute w-4 h-4 bg-green-500 rounded-full -left-2 top-2 border-4 border-slate-900">
                                </div>
                                <div class="bg-slate-800/50 backdrop-blur-md p-5 rounded-xl border border-slate-700/50">
                                    <span class="text-sm text-green-300">2019 - 2023</span>
                                    <h4 class="text-lg font-semibold text-white mt-1">Sarjana Informatika</h4>
                                    <p class="text-slate-300 mt-2">Universitas XYZ, fokus di pemrograman web & mobile
                                        development.</p>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 container mx-auto px-6">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl md:text-4xl font-bold mb-12 text-center">
                <span class="code-bracket">Services</span>
            </h2>

            <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                @for ($i = 0; $i < 6; $i++)
                    <div class="tech-card bg-slate-800/50 backdrop-blur-md rounded-xl p-6 border border-slate-700/50">
                        <div class="w-14 h-14 rounded-lg bg-blue-500/20 flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">Web Development</h3>
                        <p class="text-slate-300">Membangun website modern dengan Laravel + Tailwind CSS, cepat, aman, dan
                            responsif.</p>
                        <ul class="mt-4 space-y-2">
                            <li class="flex items-center text-sm text-slate-400">
                                <svg class="w-4 h-4 text-green-400 mr-2" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Responsive Design
                            </li>
                            <li class="flex items-center text-sm text-slate-400">
                                <svg class="w-4 h-4 text-green-400 mr-2" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                SEO Friendly
                            </li>
                            <li class="flex items-center text-sm text-slate-400">
                                <svg class="w-4 h-4 text-green-400 mr-2" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Fast Performance
                            </li>
                        </ul>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- Clients Section --}}
    <section id="clients" class="py-20 bg-gradient-to-b from-slate-900 to-slate-800">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl md:text-4xl font-bold mb-12 text-center">
                <span class="code-bracket">Clients</span>
            </h2>

            <div class="max-w-6xl mx-auto">
                <p class="text-center text-slate-300 mb-12 max-w-2xl mx-auto">
                    Saya telah berkesempatan bekerja dengan berbagai klien dari berbagai industri.
                    Berikut adalah beberapa perusahaan yang telah mempercayai jasa pengembangan saya.
                </p>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 items-center">
                    @for ($i = 0; $i < 8; $i++)
                        <div
                            class="client-logo flex items-center justify-center p-6 bg-slate-800/50 rounded-xl border border-slate-700/50 backdrop-blur-md hover:bg-slate-700/50 transition">
                            <img src="https://via.placeholder.com/150x80/334155/ffffff?text=Client+1" alt="Client 1"
                                class="h-10 opacity-80 hover:opacity-100 transition">
                        </div>
                    @endfor
                </div>

                {{-- Testimonials --}}
                <div class="mt-16">
                    <h3 class="text-2xl font-bold text-center text-white mb-8">What Clients Say</h3>

                    <div class="grid md:grid-cols-2 gap-8">
                        @for ($i = 0; $i < 2; $i++)
                            <div class="bg-slate-800/50 p-6 rounded-xl border border-slate-700/50 backdrop-blur-md">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center mr-4">
                                        <span class="text-white font-bold">JD</span>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-semibold">John Doe</h4>
                                        <p class="text-slate-400 text-sm">CEO, Company ABC</p>
                                    </div>
                                </div>
                                <p class="text-slate-300">"Bill membantu kami mengembangkan aplikasi mobile yang sangat
                                    user-friendly. Proyek selesai tepat waktu dan sesuai dengan kebutuhan kami."</p>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Portfolio Section --}}
    <section id="portfolio" class="py-20 container mx-auto px-6">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl
        md:text-4xl font-bold mb-12 text-center">
                <span class="code-bracket">Portfolio</span>
            </h2>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">

                @for ($i = 0; $i < 6; $i++)
                    <div
                        class="portfolio-item group rounded-xl overflow-hidden bg-slate-800/50 border border-slate-700/50 backdrop-blur-md">
                        <div class="relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80"
                                alt="Aplikasi RT/RW Digital"
                                class="w-full h-48 object-cover group-hover:scale-110 transition duration-700">
                            <div
                                class="absolute inset-0 bg-blue-500/30 opacity-0 group-hover:opacity-100 transition duration-500 flex items-center justify-center">
                                <a href="#" class="bg-white text-blue-600 px-4 py-2 rounded-lg font-semibold">View
                                    Details</a>
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="text-xl font-semibold text-white mb-2">Aplikasi RT/RW Digital</h3>
                            <p class="text-slate-300 mb-4">Platform manajemen komunitas dengan fitur lengkap untuk
                                administrasi
                                RT/RW</p>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 bg-blue-500/20 text-blue-300 rounded-full text-xs">Laravel</span>
                                <span class="px-3 py-1 bg-green-500/20 text-green-300 rounded-full text-xs">Tailwind</span>
                                <span
                                    class="px-3 py-1 bg-purple-500/20 text-purple-300 rounded-full text-xs">Livewire</span>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- Contact Section --}}
    <section id="contact" class="py-20 bg-gradient-to-b from-slate-800 to-slate-900">
        <div class="container mx-auto px-4 sm:px-6">
            <h2 class="text-3xl md:text-4xl font-bold mb-12 text-center relative">
                <span class="code-bracket text-white px-2">Get In Touch</span>
            </h2>

            <div class="max-w-5xl mx-auto">
                <div class="grid md:grid-cols-2 gap-10">
                    <!-- Contact Information -->
                    <div class="space-y-8">
                        <div>
                            <h3 class="text-2xl font-bold text-white mb-4">Let's Talk About Your Project</h3>
                            <p class="text-slate-300 leading-relaxed">Saya tertarik untuk mendengar tentang proyek Anda.
                                Mari berdiskusi dan wujudkan ide Anda menjadi kenyataan. Hubungi saya melalui informasi di
                                bawah ini atau isi form yang tersedia.</p>
                        </div>

                        <div class="space-y-6">
                            <div class="contact-card bg-slate-800/50 p-5 rounded-lg backdrop-blur-sm">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 rounded-lg bg-blue-500/20 flex items-center justify-center mr-4">
                                        <i class="fa-solid fa-envelope text-blue-400 text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">Email</p>
                                        <p class="text-slate-300">hello@example
                                    </div>
                                </div>
                            </div>

                            <div class="contact-card bg-slate-800/50 p-5 rounded-lg backdrop-blur-sm">
                                <div class="flex items-center">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-green-500/20 flex items-center justify-center mr-4">
                                        <i class="fa-solid fa-phone text-green-400 text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">Phone</p>
                                        <p class="text-slate-300">+62 812 3456 7890</p>
                                    </div>
                                </div>
                            </div>

                            <div class="contact-card bg-slate-800/50 p-5 rounded-lg backdrop-blur-sm">
                                <div class="flex items-center">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-purple-500/20 flex items-center justify-center mr-4">
                                        <i class="fa-solid fa-location-dot text-purple-400 text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">Location</p>
                                        <p class="text-slate-300">Jakarta, Indonesia</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4">
                            <h4 class="text-white text-lg font-medium mb-4">Follow Me</h4>
                            <div class="flex space-x-4">
                                <a href="#"
                                    class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center hover:bg-blue-500 transition-all">
                                    <i class="fa-brands fa-linkedin-in text-white"></i>
                                </a>
                                <a href="#"
                                    class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center hover:bg-purple-500 transition-all">
                                    <i class="fa-brands fa-instagram text-white"></i>
                                </a>
                                <a href="#"
                                    class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center hover:bg-blue-400 transition-all">
                                    <i class="fa-brands fa-twitter text-white"></i>
                                </a>
                                <a href="#"
                                    class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center hover:bg-black transition-all">
                                    <i class="fa-brands fa-github text-white"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="bg-slate-800/40 p-8 rounded-xl backdrop-blur-sm border border-slate-700/50">
                        <h3 class="text-2xl font-bold text-white mb-6">Send Message</h3>
                        <form action="#" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-white mb-2">Your Name</label>
                                <input type="text" id="name" name="name" placeholder="Enter your name"
                                    class="w-full form-input rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-white mb-2">Your Email</label>
                                <input type="email" id="email" name="email" placeholder="Enter your email"
                                    class="w-full form-input rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                            </div>
                            <div>
                                <label for="message" class="block text-sm font-medium text-white mb-2">Your
                                    Message</label>
                                <textarea id="message" name="message" rows="4" placeholder="Enter your message"
                                    class="w-full form-input rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"></textarea>
                            </div>
                            <button type="submit"
                                class="btn-send text-white font-medium rounded-lg text-sm px-6 py-3.5 text-center w-full flex items-center justify-center space-x-2">
                                <span>Send Message</span>
                                <i class="fa-regular fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
