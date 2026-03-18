<x-app-layout>
    <x-slot name="title">
        Our Services | SRI UNIC TECHNOLOGIES
    </x-slot>

    <main class="pt-40 pb-24 relative overflow-hidden bg-grid">
        <div class="fixed inset-0 z-0 pointer-events-none bg-dots opacity-20"></div>
        <!-- Background Elements -->
        <div class="absolute top-0 right-0 w-[50rem] h-[50rem] bg-primary/5 rounded-full blur-[120px] -z-10 translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[40rem] h-[40rem] bg-gradientEnd/5 rounded-full blur-[100px] -z-10 -translate-x-1/2 translate-y-1/2"></div>

        <section class="container mx-auto px-6 lg:px-12">
            <div class="max-w-4xl mx-auto text-center mb-20 reveal-element active">
                <h2 class="section-subtitle justify-center font-bold">Solutions Hub</h2>
                <h1 class="text-4xl lg:text-7xl font-heading font-black mb-8 text-white tracking-tightest leading-none">Our <span class="text-primary italic">Expertise</span></h1>
                <p class="text-xl text-white/50 leading-relaxed font-medium max-w-2xl mx-auto">From cutting-edge software development to reliable hardware solutions, we provide everything your business needs to thrive in the digital age.</p>
            </div>

            <!-- Service Hub Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 mb-32">
                @php
                    $hubs = [
                        [
                            'title' => 'IT Solutions',
                            'description' => 'Custom software, high-performance web applications, and smart AI integrations tailored for your business.',
                            'image' => 'images/service-software.png',
                            'link' => route('solutions'),
                            'items' => ['Software Engineering', 'E-commerce Hub', 'AI Chatbots']
                        ],
                        [
                            'title' => 'Laptop Sales',
                            'description' => 'Explore our range of premium certified laptops, workstations, and high-performance monitors for professionals.',
                            'image' => 'images/hardware-sales.png',
                            'link' => route('laptop-sales'),
                            'items' => ['New/Certified Laptops', '27" Monitors', 'Bulk Procurement']
                        ],
                        [
                            'title' => 'Laptop Service',
                            'description' => 'Express repair services, hardware upgrades, and professional maintenance for all major laptop brands.',
                            'image' => 'images/hardware-repair.png',
                            'link' => route('laptop-services'),
                            'items' => ['Hardware Repair', 'Software Support', 'AMC Services']
                        ],
                        [
                            'title' => 'Infrastructure',
                            'description' => 'Smart office setups, enterprise-grade Wi-Fi, CCTV security, and biometric access control systems.',
                            'image' => 'images/hardware-infra.png',
                            'link' => route('infrastructure'),
                            'items' => ['Smart Networking', 'Office Security', 'Server Rooms']
                        ]
                    ];
                @endphp

                @foreach($hubs as $hub)
                <a href="{{ $hub['link'] }}" class="group relative overflow-hidden glass-panel rounded-[3.5rem] border-white/5 p-8 transition-all duration-700 hover:border-primary/40 hover:-translate-y-2 flex flex-col min-h-[450px]">
                    <div class="absolute inset-0 bg-gradient-to-t from-dark via-dark/40 to-transparent opacity-60 z-10"></div>
                    
                    <div class="absolute inset-0 z-0">
                        <img src="{{ asset($hub['image']) }}" alt="{{ $hub['title'] }}" class="w-full h-full object-cover opacity-50 group-hover:scale-110 transition-transform duration-1000">
                    </div>

                    <div class="relative z-20 flex flex-col h-full">
                        <div class="mt-auto">
                            <h3 class="text-3xl lg:text-4xl font-black text-white mb-6 group-hover:text-primary transition-colors">{{ $hub['title'] }}</h3>
                            <p class="text-white/50 text-lg mb-8 max-w-md group-hover:text-white/80 transition-colors">{{ $hub['description'] }}</p>
                            
                            <div class="flex flex-wrap gap-3 mb-10">
                                @foreach($hub['items'] as $item)
                                <span class="px-4 py-1.5 rounded-full bg-white/5 border border-white/10 text-[10px] font-black uppercase tracking-widest text-primary/80">{{ $item }}</span>
                                @endforeach
                            </div>

                            <div class="flex items-center gap-4 text-primary font-black uppercase tracking-widest text-xs group/link">
                                Explore Details 
                                <svg class="w-5 h-5 group-hover/link:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <!-- Accessories Section (Smaller Hub) -->
            <div class="glass-panel p-12 lg:p-20 rounded-[4rem] border-white/10 relative overflow-hidden text-center reveal-element">
                <div class="absolute inset-0 bg-primary/5 -z-10"></div>
                <div class="max-w-2xl mx-auto">
                    <h3 class="text-3xl lg:text-4xl font-black text-white mb-6">Need <span class="text-primary italic">Accessories?</span></h3>
                    <p class="text-white/40 mb-10 text-lg">We stock a wide range of computer peripherals, cables, and components to complement your hardware setup.</p>
                    <a href="{{ route('accessories') }}" class="btn-primary inline-flex">Browse Catalog</a>
                </div>
            </div>
        </section>
    </main>
</x-app-layout>
