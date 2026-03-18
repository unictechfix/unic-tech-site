<x-app-layout>
    <x-slot name="title">
        Hardware Engineering | SRI UNIC TECHNOLOGIES
    </x-slot>

    <main class="pt-40 pb-24 relative overflow-hidden bg-grid">
        <div class="fixed inset-0 z-0 pointer-events-none bg-dots opacity-20"></div>
        <!-- Background Elements -->
        <div class="absolute top-0 right-0 w-[50rem] h-[50rem] bg-primary/5 rounded-full blur-[120px] -z-10 translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[40rem] h-[40rem] bg-gradientEnd/5 rounded-full blur-[100px] -z-10 -translate-x-1/2 translate-y-1/2"></div>

        <section class="container mx-auto px-6 lg:px-12 relative z-10">
            <div class="text-center mb-24 reveal-element active">
                <h2 class="section-subtitle justify-center">Computer Services</h2>
                <h1 class="text-4xl lg:text-6xl font-heading font-extrabold mb-8 tracking-tighter text-white">Expert Laptop & <span class="text-primary italic">Computer Repairs</span></h1>
                <p class="text-lg text-white/60 max-w-4xl mx-auto leading-relaxed font-medium">
                    SRI UNIC TECHNOLOGIES provides the best repair and support services for your laptops and computers. From fixing broken motherboards to setting up new office computers, our experts are here to help.
                </p>
            </div>

            <div class="space-y-32">
                <!-- Sales -->
                <div class="flex flex-col lg:flex-row items-center gap-16 reveal-left">
                    <div class="lg:w-1/2">
                        <div class="inline-block px-4 py-2 rounded-full bg-primary/10 text-primary font-bold text-xs mb-6 border border-primary/20 tracking-widest uppercase">Buy Laptops & Parts</div>
                        <h3 class="text-3xl lg:text-5xl font-bold mb-8 text-white tracking-tightest">Top Quality <span class="text-primary italic">Computers</span></h3>
                        <p class="text-white/40 text-lg mb-8 leading-relaxed">We sell brand-new, high-quality laptops and computer parts perfect for business or personal use, at the best prices.</p>
                        <ul class="space-y-4 text-white/50 mb-10">
                            <li class="flex items-center gap-3 font-medium"><div class="w-2 h-2 rounded-full bg-primary"></div> Best Brand Laptops</li>
                            <li class="flex items-center gap-3 font-medium"><div class="w-2 h-2 rounded-full bg-primary"></div> Long-term Warranty</li>
                        </ul>
                    </div>
                    <div class="lg:w-1/2 w-full">
                        <div class="glass-panel p-2 rounded-[3.5rem] border-white/10 group overflow-hidden animate-glow">
                            <img src="{{ asset('images/hardware-sales.png') }}" alt="Enterprise Sales" class="w-full rounded-[3rem] opacity-60 group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>
                </div>

                <!-- Repair -->
                <div class="flex flex-col lg:flex-row-reverse items-center gap-16 reveal-right">
                    <div class="lg:w-1/2">
                        <div class="inline-block px-4 py-2 rounded-full bg-primary/10 text-primary font-bold text-xs mb-6 border border-primary/20 tracking-widest uppercase">Service & Repair</div>
                        <h3 class="text-3xl lg:text-5xl font-bold mb-8 text-white tracking-tightest">Expert Motherboard <span class="text-primary italic">Repair</span></h3>
                        <p class="text-white/40 text-lg mb-8 leading-relaxed">We fix complex motherboard problems that other repair shops can't. Our expert technicians use the latest tools to repair your computers quickly.</p>
                        <ul class="space-y-4 text-white/50 mb-10">
                            <li class="flex items-center gap-3 font-medium"><div class="w-2 h-2 rounded-full bg-primary"></div> Fix Dead Laptops</li>
                            <li class="flex items-center gap-3 font-medium"><div class="w-2 h-2 rounded-full bg-primary"></div> Replace Broken Parts inside</li>
                        </ul>
                    </div>
                    <div class="lg:w-1/2 w-full">
                        <div class="glass-panel p-2 rounded-[3.5rem] border-white/10 group overflow-hidden">
                            <img src="{{ asset('images/hardware-repair.png') }}" alt="Logic Board Repair" class="w-full rounded-[3rem] opacity-60 group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>
                </div>

                <!-- Infrastructure -->
                <div class="flex flex-col lg:flex-row items-center gap-16 reveal-left">
                    <div class="lg:w-1/2">
                        <div class="inline-block px-4 py-2 rounded-full bg-primary/10 text-primary font-bold text-xs mb-6 border border-primary/20 tracking-widest uppercase">Office IT Setup</div>
                        <h3 class="text-3xl lg:text-5xl font-bold mb-8 text-white tracking-tightest">Complete Office <span class="text-primary italic">Networks</span></h3>
                        <p class="text-white/40 text-lg mb-8 leading-relaxed">We set up all the computers, internet, and servers for your new or growing office, making sure everything runs perfectly from day one.</p>
                        <ul class="space-y-4 text-white/50 mb-10">
                            <li class="flex items-center gap-3 font-medium"><div class="w-2 h-2 rounded-full bg-primary"></div> Complete Computer Setup</li>
                            <li class="flex items-center gap-3 font-medium"><div class="w-2 h-2 rounded-full bg-primary"></div> Fast Office Internet Cabling</li>
                        </ul>
                    </div>
                    <div class="lg:w-1/2 w-full">
                        <div class="glass-panel p-2 rounded-[3.5rem] border-white/10 group overflow-hidden animate-glow">
                            <img src="{{ asset('images/hardware-infra.png') }}" alt="Infrastructure" class="w-full rounded-[3rem] opacity-60 group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>
                </div>

                <!-- Upgrades & Repairs -->
                <div class="mt-40">
                    <div class="max-w-4xl mx-auto text-center mb-16 reveal-element active">
                        <h2 class="section-subtitle justify-center">Computer Upgrades & Fixes</h2>
                        <h3 class="text-3xl lg:text-5xl font-black text-white mb-6 tracking-tightest">Expert <span class="text-primary italic">Care</span></h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        @php
                            $specificServices = [
                                [
                                    'title' => 'Screen Repair',
                                    'desc' => 'We replace broken or cracked laptop and computer screens with high-quality new ones.',
                                    'features' => ['Upgrade to HD Screens', 'Frame Repairs']
                                ],
                                [
                                    'title' => 'Keyboard & Mouse Repair',
                                    'desc' => 'We replace broken keyboards and touchpads for all laptop brands quickly.',
                                    'features' => ['Fix Water Damage', 'New Backlit Keyboards']
                                ],
                                [
                                    'title' => 'Speed Upgrades',
                                    'desc' => 'Make your old laptop run like new by adding more RAM and a faster SSD.',
                                    'features' => ['Keep All Your Files Safe', 'Test for Speed']
                                ],
                                [
                                    'title' => 'Battery & Charging Repair',
                                    'desc' => 'We fix laptops that won\'t charge or hold a battery, using genuine replacement parts.',
                                    'features' => ['Fix Charging Ports', 'Check Battery Health']
                                ],
                                [
                                    'title' => 'Overheating Fixes',
                                    'desc' => 'We fix laptops that get too hot by cleaning inside and changing the cooling fan.',
                                    'features' => ['Replace Noisy Fans', 'Apply Cooling Paste']
                                ],
                                [
                                    'title' => 'Software Fixes',
                                    'desc' => 'We install Windows safely, remove viruses, and make your computer run smoothly again.',
                                    'features' => ['Install Windows', 'Remove Viruses']
                                ]
                            ];
                        @endphp

                        @foreach($specificServices as $service)
                            <div class="glass-panel p-8 rounded-[2.5rem] border-white/10 hover:border-primary/50 transition-all group reveal-element active">
                                <h4 class="text-xl font-bold text-white mb-4 tracking-tight group-hover:text-primary transition-colors">{{ $service['title'] }}</h4>
                                <p class="text-white/40 text-sm mb-6 leading-relaxed">{{ $service['desc'] }}</p>
                                <ul class="space-y-2 text-[11px] text-white/30 uppercase tracking-widest font-black">
                                    @foreach($service['features'] as $f)
                                        <li class="flex items-center gap-2"><div class="w-1 h-1 rounded-full bg-primary/50"></div> {{ $f }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-16 text-center">
                        <a href="https://wa.me/919962942889?text=I%20want%20to%20book%20a%20laptop%20service" class="btn-primary">Book Service via WhatsApp</a>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="mt-40 text-center">
                <div class="glass-panel p-16 rounded-[4rem] border-white/10 max-w-4xl mx-auto reveal-element active">
                    <h3 class="text-4xl font-black text-white mb-8 tracking-tightest">A working computer means a<br/><span class="text-primary italic">successful business.</span></h3>
                    <p class="text-white/40 text-xl mb-12 max-w-2xl mx-auto leading-relaxed">Let us handle your technology so you can focus on your work.</p>
                    <a href="{{ route('home') }}#contact" class="btn-primary">Contact Our Experts</a>
                </div>
            </div>
        </section>
    </main>
</x-app-layout>
