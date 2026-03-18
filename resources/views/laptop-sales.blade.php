<x-app-layout>
    <x-slot name="title">
        Laptop Sales | Professional Workstations | SRI UNIC TECHNOLOGIES
    </x-slot>

    <main class="pt-40 pb-24 relative overflow-hidden bg-grid">
        <div class="fixed inset-0 z-0 pointer-events-none bg-dots opacity-20"></div>
        <section class="container mx-auto px-6 lg:px-12">
            <!-- Header -->
            <div class="max-w-4xl mx-auto text-center mb-24 reveal-element active">
                <h2 class="section-subtitle justify-center">Our Laptops</h2>
                <h1 class="text-4xl lg:text-6xl font-heading font-extrabold mb-8 text-white tracking-tighter">Best <span class="text-primary italic">Laptops & Computers</span></h1>
                <p class="text-lg text-white/60 leading-relaxed font-medium">We sell top-quality laptops, computers, and monitors for all your needs. All our products are tested to work perfectly and come with a store warranty.</p>
            </div>

            @php
                $laptops = [
                    [
                        'name' => 'HP ELITEBOOK 840 G8',
                        'processor' => 'i5 11th Gen',
                        'ram' => '8GB DDR4',
                        'storage' => '256GB NVMe',
                        'display' => '14" FHD',
                        'price' => 36750,
                        'img' => 'elitebook840g8.jpg',
                        'condition' => 'Mint',
                        'warranty' => '1 Year',
                        'gifts' => ['Speaker', 'Mouse', 'Keyboard', 'Bag', 'Original Charger'],
                        'os' => 'Win 10/11 Original'
                    ],
                    [
                        'name' => 'DELL LATITUDE 5410',
                        'processor' => 'i7 10th Gen',
                        'ram' => '8GB DDR4',
                        'storage' => '256GB NVMe',
                        'display' => '14" FHD',
                        'price' => 34800,
                        'img' => 'Dell-Latitude-5410-14.png',
                        'condition' => 'Certified',
                        'warranty' => '1 Year',
                        'gifts' => ['Speaker', 'Mouse', 'Keyboard', 'Bag', 'Original Charger'],
                        'os' => 'Win 10/11 Original'
                    ],
                    [
                        'name' => 'HP PROBOOK 440 G8',
                        'processor' => 'i5 11th Gen',
                        'ram' => '8GB DDR4',
                        'storage' => '256GB NVMe',
                        'display' => '13.3" FHD',
                        'price' => 32800,
                        'img' => 'HP PROBOOK 440 G8.png',
                        'condition' => 'Mint',
                        'warranty' => '1 Year',
                        'gifts' => ['Speaker', 'Mouse', 'Keyboard', 'Bag', 'Original Charger'],
                        'os' => 'Win 10/11 Original'
                    ],
                    [
                        'name' => 'DELL LATITUDE 5320',
                        'processor' => 'i7 11th Gen',
                        'ram' => '32GB DDR4',
                        'storage' => '512GB NVMe',
                        'display' => '13.3" FHD Touch',
                        'price' => 37500,
                        'img' => 'DELL LATITUDE 5320.png',
                        'condition' => 'Touchscreen',
                        'warranty' => '6 Month',
                        'gifts' => ['Original Charger', 'Mouse', 'Bag'],
                        'os' => 'Win 10/11 Original'
                    ],
                    [
                        'name' => 'HP ZBOOK FIREFLY 15 G7',
                        'processor' => 'i7 10th Gen',
                        'ram' => '16GB DDR4',
                        'storage' => '512GB NVMe',
                        'display' => '15.6" FHD',
                        'price' => 57500,
                        'img' => 'zbookg7.jpg',
                        'condition' => 'Workstation',
                        'warranty' => '1 Year',
                        'graphics' => 'NVIDIA Quadro P520 4GB',
                        'gifts' => ['Original Charger', 'Bag'],
                        'os' => 'Win 10/11 Original'
                    ],
                    [
                        'name' => 'HP ZBOOK FIREFLY 15 G8',
                        'processor' => 'i7 11th Gen',
                        'ram' => '32GB DDR4',
                        'storage' => '512GB NVMe',
                        'display' => '15.6" FHD',
                        'price' => 65500,
                        'img' => 'HP ZBOOK FIREFLY 15 G8.png',
                        'condition' => 'Workstation',
                        'warranty' => '1 Year',
                        'graphics' => 'NVIDIA Quadro 4GB',
                        'gifts' => ['Extra 2yr Warranty@4500', '6m Service'],
                        'os' => 'Win 10/11 Original'
                    ],
                    [
                        'name' => 'LENOVO THINKPAD L490',
                        'processor' => 'i5 8th Gen',
                        'ram' => '8GB DDR4',
                        'storage' => '256GB SSD',
                        'display' => '14" IPS',
                        'price' => 19400,
                        'img' => 'LENOVO THINKPAD L490.png',
                        'condition' => 'Budget',
                        'warranty' => 'Store',
                        'gifts' => ['Original Charger', 'Mouse'],
                        'os' => 'Win 10'
                    ]
                ];
            @endphp

            <!-- Product Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-40">
                @foreach($laptops as $laptop)
                    <x-product-card :product="$laptop" />
                @endforeach
            </div>

            <!-- Monitors Section -->
            <div id="monitors" class="mt-40">
                <div class="max-w-4xl mx-auto text-center mb-16 reveal-element active">
                    <h2 class="section-subtitle justify-center">Best Displays</h2>
                    <h3 class="text-3xl lg:text-5xl font-black text-white mb-6 tracking-tightest">Professional <span class="text-primary italic">Monitors</span></h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16 items-center">
                    <div class="reveal-left">
                        <div class="glass-panel p-2 rounded-[3.5rem] border-white/10 group overflow-hidden">
                            <img src="{{ asset('images/monitors/samsung-monitor.png') }}" alt="Professional Monitors" class="w-full rounded-[3rem] opacity-60 group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>
                    <div class="reveal-right">
                        <div class="inline-block px-4 py-2 rounded-full bg-primary/10 text-primary font-bold text-xs mb-6 border border-primary/20 tracking-widest uppercase">Limited Stock</div>
                        <h4 class="text-3xl font-bold text-white mb-6">LENOVO / SAMSUNG 27" Frameless</h4>
                        <p class="text-white/40 text-lg mb-8 leading-relaxed">Beautiful 27-inch screens perfect for work and design. They have adjustable stands and plenty of ports to connect all your devices.</p>
                        
                        <div class="grid grid-cols-2 gap-4 mb-10">
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/5">
                                <span class="text-[10px] font-black text-primary uppercase block mb-1">Display</span>
                                <span class="text-white font-medium">27" IPS 60Hz</span>
                            </div>
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/5">
                                <span class="text-[10px] font-black text-primary uppercase block mb-1">Stand</span>
                                <span class="text-white font-medium">180° Rotatable</span>
                            </div>
                        </div>

                        <ul class="space-y-4 text-white/50 mb-10">
                            <li class="flex items-center gap-3 font-medium"><div class="w-2 h-2 rounded-full bg-primary"></div> Type-C, HDMI, DP Ports</li>
                            <li class="flex items-center gap-3 font-medium"><div class="w-2 h-2 rounded-full bg-primary"></div> Integrated LAN & 4x USB Hub</li>
                        </ul>

                        <a href="https://wa.me/919962942889?text=I%20am%20interested%20in%20the%2027%20inch%20Professional%20Monitor" class="btn-primary">Check Availability</a>
                    </div>
                </div>
            </div>

            <x-cta-section 
                title="Get Your New Computer <br/><span class='text-primary italic'>Today.</span>"
                subtitle="Contact us directly on WhatsApp and our sales team will help you choose the perfect machine."
                ctaText="Message on WhatsApp"
                ctaLink="https://wa.me/919962942889?text=Hello%20I%20want%20to%20buy%20a%20laptop"
            />
        </section>
    </main>
</x-app-layout>
