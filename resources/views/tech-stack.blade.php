<x-app-layout>
    <x-slot name="title">
        Tools & Technologies | Engineering Higher Standards | SRI UNIC TECHNOLOGIES
    </x-slot>

    <main class="pt-40 pb-24 relative overflow-hidden bg-grid">
        <div class="fixed inset-0 z-0 pointer-events-none bg-dots opacity-20"></div>
        
        <!-- Header -->
        <section class="container mx-auto px-6 lg:px-12 relative z-10">
            <div class="max-w-4xl mx-auto text-center mb-24 reveal-element active">
                <h2 class="section-subtitle justify-center font-bold uppercase tracking-widest">Innovation Hub</h2>
                <h1 class="text-5xl lg:text-8xl font-heading font-black mb-10 text-white tracking-tightest leading-none">Tools & <span class="text-primary italic text-glow">Stack</span></h1>
                <p class="text-xl text-white/50 leading-relaxed font-medium max-w-2xl mx-auto">Precision-engineered solutions powered by the world's most advanced development frameworks and industrial hardware.</p>
            </div>

            <!-- Web & Mobile Section -->
            <div class="mb-32">
                <div class="flex items-center gap-6 mb-12">
                    <h2 class="text-2xl font-black text-white uppercase tracking-widest">Software Development</h2>
                    <div class="h-[1px] flex-grow bg-gradient-to-r from-white/20 to-transparent"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        $devCards = [
                            [
                                'title' => 'Frontend Web',
                                'primary' => 'Next.js / React',
                                'items' => ['Tailwind CSS', 'TypeScript', 'Framer Motion', 'Redux / Zustand'],
                                'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'
                            ],
                            [
                                'title' => 'Backend Systems',
                                'primary' => 'Laravel / PHP 8+',
                                'items' => ['Livewire / Alpine', 'Node.js', 'Python / AI Ready', 'REST & GraphQL'],
                                'icon' => 'M5 12h14M5 12l4-4m-4 4l4 4'
                            ],
                            [
                                'title' => 'Mobile Apps',
                                'primary' => 'Flutter / Native',
                                'items' => ['React Native', 'Swift / Kotlin', 'Firebase Cloud', 'App Performance'],
                                'icon' => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z'
                            ],
                            [
                                'title' => 'Database & Cache',
                                'primary' => 'MySQL / Redis',
                                'items' => ['PostgreSQL', 'MongoDB', 'SQLite Pro', 'Elasticsearch'],
                                'icon' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4'
                            ]
                        ];
                    @endphp

                    @foreach($devCards as $card)
                    <div class="glass-panel p-8 rounded-[2.5rem] border-white/5 hover:border-primary/40 transition-all duration-500 group flex flex-col h-full hover:shadow-[0_20px_60px_rgba(108,59,255,0.15)]">
                        <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"></path></svg>
                        </div>
                        <h4 class="text-xs font-black text-primary uppercase tracking-tighter mb-2">{{ $card['title'] }}</h4>
                        <h3 class="text-xl font-black text-white mb-6">{{ $card['primary'] }}</h3>
                        <ul class="space-y-3 mt-auto">
                            @foreach($card['items'] as $item)
                            <li class="flex items-center gap-3 text-white/40 text-sm font-bold group-hover:text-white/70 transition-colors">
                                <div class="w-1 h-1 rounded-full bg-primary/40"></div>
                                {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Infrastructure & Hardware Section -->
            <div class="mb-32">
                <div class="flex items-center gap-6 mb-12">
                    <h2 class="text-2xl font-black text-white uppercase tracking-widest text-right">Engineering & Infrastructure</h2>
                    <div class="h-[1px] flex-grow bg-gradient-to-l from-white/20 to-transparent"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @php
                        $infraCards = [
                            [
                                'title' => 'Security Systems',
                                'subtitle' => 'Smart CCTV & Surveillance',
                                'brands' => ['Hikvision (Enterprise)', 'Dahua Technology', 'Honeywell Security', 'CP Plus Premium'],
                                'tools' => ['AI Motion Analytics', 'Night Vision Pro', 'Remote Access'],
                                'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04M12 21.48V12.5'
                            ],
                            [
                                'title' => 'Network Architecture',
                                'subtitle' => 'Professional Connectivity',
                                'brands' => ['Ubiquiti UniFi Pro', 'Cisco Meraki', 'TP-Link Omada', 'D-Link Enterprise'],
                                'tools' => ['Seamless Roaming', 'Load Balancing', 'VPN Security'],
                                'icon' => 'M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071a9.5 9.5 0 0114.142 0M2.05 8.536a15.5 15.5 0 0121.9 0'
                            ],
                            [
                                'title' => 'Smart Access',
                                'subtitle' => 'Biometrics & Entry Control',
                                'brands' => ['Essenl Biometrics', 'Yale Smart Locks', 'ZKTeco Access', 'HID Proximity'],
                                'tools' => ['Face Recognition', 'Fingerprint ID', 'RFID Integration'],
                                'icon' => 'M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z'
                            ],
                            [
                                'title' => 'Server & Cloud',
                                'subtitle' => 'Computing Infrastructure',
                                'brands' => ['Dell PowerEdge', 'HP Enterprise', 'Schneider Electric', 'APC Power Pro'],
                                'tools' => ['Proxmox / VMware', 'Docker Hub', 'Cloud Backup'],
                                'icon' => 'M5 12h14M5 12l4-4m-4 4l4 4'
                            ],
                            [
                                'title' => 'Cabling & Power',
                                'subtitle' => 'Structured Management',
                                'brands' => ['Legrand Systems', 'D-Link Structured', 'Luminous UPS', 'Microtek Power'],
                                'tools' => ['Cat6 / Fiber Optics', 'Cable Management', 'Power Redundancy'],
                                'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'
                            ]
                        ];
                    @endphp

                    @foreach($infraCards as $card)
                    <div class="glass-panel p-10 rounded-[3rem] border-white/5 hover:border-primary/30 transition-all duration-500 group flex flex-col h-full bg-gradient-to-br from-white/[0.02] to-transparent">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all duration-300">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-white">{{ $card['title'] }}</h3>
                                <p class="text-[10px] text-primary font-black uppercase tracking-widest">{{ $card['subtitle'] }}</p>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <h4 class="text-[10px] text-white/30 font-black uppercase tracking-widest mb-3">Core Brands</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($card['brands'] as $brand)
                                    <span class="px-3 py-1 rounded-lg bg-white/5 border border-white/5 text-[10px] text-white/70 font-bold">{{ $brand }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <h4 class="text-[10px] text-white/30 font-black uppercase tracking-widest mb-3">Capabilities</h4>
                                <ul class="space-y-2">
                                    @foreach($card['tools'] as $tool)
                                    <li class="flex items-center gap-2 text-white/50 text-xs font-bold italic">
                                        <svg class="w-3 h-3 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                        {{ $tool }}
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Service Lab Section -->
            <div class="mb-32">
                <div class="flex items-center gap-6 mb-12">
                    <h2 class="text-2xl font-black text-white uppercase tracking-widest">Diagnostic & Repair Lab</h2>
                    <div class="h-[1px] flex-grow bg-gradient-to-r from-white/20 to-transparent"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Data Recovery -->
                    <div class="glass-panel p-10 rounded-[3rem] border-white/5 bg-primary/5">
                        <h3 class="text-2xl font-black text-white mb-6 flex items-center gap-3">
                            <span class="w-2 h-8 bg-primary rounded-full"></span>
                            Data Recovery
                        </h3>
                        <p class="text-white/40 text-sm mb-8 font-medium italic">Industry-standard tools for professional logic and physical data extraction.</p>
                        <div class="space-y-4">
                            <div class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/10">
                                <span class="text-primary font-black text-xs uppercase tracking-widest">PC-3000 Tool</span>
                                <span class="text-white/40 text-[10px] font-bold">Hardware Extraction</span>
                            </div>
                            <div class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/10">
                                <span class="text-primary font-black text-xs uppercase tracking-widest">DeepSpar</span>
                                <span class="text-white/40 text-[10px] font-bold">Disk Imaging</span>
                            </div>
                        </div>
                    </div>

                    <!-- Micro-Level Repair -->
                    <div class="glass-panel p-10 rounded-[3rem] border-white/5 bg-white/5">
                        <h3 class="text-2xl font-black text-white mb-6 flex items-center gap-3">
                            <span class="w-2 h-8 bg-gradientEnd rounded-full"></span>
                            Micro-Repair
                        </h3>
                        <p class="text-white/40 text-sm mb-8 font-medium italic">Precision hardware repair at the component (chip) level.</p>
                        <ul class="grid grid-cols-1 gap-3">
                             <li class="px-4 py-3 rounded-2xl bg-dark/40 text-white/70 text-xs font-bold border border-white/5 flex justify-between items-center">
                                BGA Rework Station
                                <span class="text-[8px] px-2 py-0.5 rounded bg-primary/20 text-primary">Advanced</span>
                             </li>
                             <li class="px-4 py-3 rounded-2xl bg-dark/40 text-white/70 text-xs font-bold border border-white/5 flex justify-between items-center">
                                BIOS Programming
                                <span class="text-[8px] px-2 py-0.5 rounded bg-primary/20 text-primary">Micro-Code</span>
                             </li>
                        </ul>
                    </div>

                    <!-- Diagnostics -->
                    <div class="glass-panel p-10 rounded-[3rem] border-white/5 bg-primary/5">
                        <h3 class="text-2xl font-black text-white mb-6 flex items-center gap-3">
                            <span class="w-2 h-8 bg-primary rounded-full"></span>
                            Software Tests
                        </h3>
                        <p class="text-white/40 text-sm mb-8 font-medium italic">Comprehensive stability and performance benchmarking.</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['Hiren\'s Boot', 'MemTest86', 'FurMark Pro', 'CPU-Z Tech', 'CrystalDisk', '3DMark Pro'] as $t)
                            <span class="px-4 py-2 rounded-xl bg-dark border border-white/10 text-[10px] text-white/60 font-black uppercase tracking-tight">{{ $t }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="mt-40 text-center reveal-element">
                <div class="inline-block p-1 rounded-3xl bg-white/5 border border-white/10 mb-8">
                    <div class="px-6 py-2 rounded-2xl bg-primary/10 text-primary font-black uppercase tracking-widest text-[10px]">Ready to innovate?</div>
                </div>
                <h3 class="text-4xl lg:text-6xl font-black text-white mb-8 tracking-tightest">Build the <span class="text-primary italic">Future</span> Today</h3>
                <p class="text-white/40 mb-12 max-w-xl mx-auto text-lg">Partner with experts who understand both the code and the hardware. Get a free consultation on your tech stack.</p>
                <div class="flex flex-wrap justify-center gap-8">
                    <a href="{{ route('contact') }}" class="btn-primary transform hover:scale-105 transition-transform">Get Started Now</a>
                    <a href="{{ route('services') }}" class="px-10 py-5 bg-white/5 hover:bg-white/10 rounded-3xl font-black uppercase tracking-widest text-xs transition-all border border-white/10 hover:shadow-glass">Our Services</a>
                </div>
            </div>
        </section>
    </main>

    <style>
        .text-glow {
            text-shadow: 0 0 30px rgba(108, 59, 255, 0.4);
        }
        .bg-grid {
            background-image: linear-gradient(to right, rgba(255,255,255,0.02) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 50px 50px;
        }
    </style>
</x-app-layout>
