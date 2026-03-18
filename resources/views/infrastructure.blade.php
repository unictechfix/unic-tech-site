<x-app-layout>
    <x-slot name="title">
        IT Infrastructure | Enterprise Deployment | SRI UNIC TECHNOLOGIES
    </x-slot>

    <main class="pt-40 pb-24 relative overflow-hidden bg-grid">
        <div class="fixed inset-0 z-0 pointer-events-none bg-dots opacity-20"></div>
        <section class="container mx-auto px-6 lg:px-12">
            <!-- Header -->
            <div class="max-w-4xl mx-auto text-center mb-24 reveal-element active">
                <h2 class="section-subtitle justify-center font-bold">Start-up Friendly</h2>
                <h1 class="text-4xl lg:text-7xl font-heading font-black mb-8 text-white tracking-tightest leading-none">Smart <span class="text-primary italic">Office Setup</span></h1>
                <p class="text-xl text-white/50 leading-relaxed font-medium max-w-2xl mx-auto">We provide simple, reliable, and fast IT infrastructure for your startup. From strong Wi-Fi to office security, we handle the tech so you can focus on growth.</p>
            </div>

            <!-- Service Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-40">
                @php
                    $infraServices = [
                        [
                            'title' => 'Strong & Seamless Wi-Fi',
                            'description' => 'Super-fast, high-range internet connectivity that covers every corner of your office with no dead zones.',
                            'image' => 'images/infrastructure/wifi.png',
                            'tags' => ['No-Drop Connection', 'Clean Cabling']
                        ],
                        [
                            'title' => 'CCTV & Security',
                            'description' => 'High-definition 4K cameras with mobile access. Monitor your office safety from anywhere, anytime.',
                            'image' => 'images/infrastructure/cctv.png',
                            'tags' => ['Mobile View', '24/7 Recording']
                        ],
                        [
                            'title' => 'Fingerprint Door Locks',
                            'description' => 'Smart biometric entry for your team. Ditch the keys and manage access easily with fingerprints or ID cards.',
                            'image' => 'images/infrastructure/locks.png',
                            'tags' => ['Keyless Entry', 'User Managed']
                        ],
                        [
                            'title' => 'UPS & Data Backup Hub',
                            'description' => 'Keep your work safe during power outages. We set up reliable backup power and secure central storage.',
                            'image' => 'images/infrastructure/ups.png',
                            'tags' => ['Power Backup', 'Safe Storage']
                        ],
                        [
                            'title' => 'Smart Meeting Rooms',
                            'description' => 'Plug-and-play conference room setups with high-quality audio and crystal-clear display screens.',
                            'image' => 'images/infrastructure/meeting.png',
                            'tags' => ['Video Calls', 'Simple Setup']
                        ],
                        [
                            'title' => 'Laptops & Office PC',
                            'description' => 'We help you choose and procure the best hardware for your team, fully configured and ready to work.',
                            'image' => 'images/infrastructure/hardware.png',
                            'tags' => ['Mac & Windows', 'Configured']
                        ]
                    ];
                @endphp

                @foreach($infraServices as $service)
                <div class="glass-panel group p-8 rounded-[2.5rem] border-white/5 hover:border-primary/30 transition-all duration-500 hover:-translate-y-2 flex flex-col h-full">
                    <div class="aspect-[4/3] rounded-2xl overflow-hidden mb-8 border border-white/5">
                        <img src="{{ asset($service['image']) }}" alt="{{ $service['title'] }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-all duration-700">
                    </div>
                    
                    <h3 class="text-2xl font-bold text-white mb-4 tracking-tight">{{ $service['title'] }}</h3>
                    <p class="text-white/40 mb-8 leading-relaxed flex-grow">{{ $service['description'] }}</p>
                    
                    <div class="flex flex-wrap gap-2 pt-4 border-t border-white/5">
                        @foreach($service['tags'] as $tag)
                        <span class="text-[10px] font-black uppercase tracking-widest text-primary/70 bg-primary/5 px-3 py-1 rounded-full border border-primary/20">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>

            <x-cta-section 
                title="Ready to build your <br/><span class='text-primary italic'>ideal workspace?</span>"
                subtitle="Small team or big office – we design the perfect IT backbone to match your startup's needs."
                ctaText="Get a Setup Quote"
                ctaLink="#contact"
            />
        </section>
    </main>
</x-app-layout>
