<x-app-layout>
    <x-slot name="title">
        Laptop Accessories | Premium Peripherals | SRI UNIC TECHNOLOGIES
    </x-slot>

    <main class="pt-40 pb-24 relative overflow-hidden bg-grid">
        <div class="fixed inset-0 z-0 pointer-events-none bg-dots opacity-20"></div>
        <section class="container mx-auto px-6 lg:px-12">
            <!-- Header -->
            <div class="max-w-4xl mx-auto text-center mb-24 reveal-element active">
                <h2 class="section-subtitle justify-center">Computer Add-ons</h2>
                <h1 class="text-4xl lg:text-6xl font-heading font-extrabold mb-8 text-white tracking-tighter">Essential <span class="text-primary italic">Accessories</span></h1>
                <p class="text-lg text-white/60 leading-relaxed font-medium">High-quality chargers, mice, Keyboards and other accessories for your laptop and computer. We only sell reliable and tested products.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-40">
                @php
                    $accessories = [
                        ['name' => 'Laptop RAM', 'desc' => 'Add more memory to make your laptop run much faster.', 'img' => 'ram.png', 'price' => 3500],
                        ['name' => 'Original Chargers', 'desc' => 'Original and safe chargers for HP, Dell, and Lenovo laptops.', 'img' => 'charger.png', 'price' => 1200],
                        ['name' => 'Wireless Mouse', 'desc' => 'Comfortable, fast, and easy-to-use wireless mice.', 'img' => 'mouse.png', 'price' => 850],
                        ['name' => 'Computer Keyboards', 'desc' => 'Strong and comfortable keyboards for typing all day.', 'img' => 'keyboard.png', 'price' => 1500],
                        ['name' => 'Laptop Bags', 'desc' => 'Safe and water-resistant bags to carry your laptop anywhere.', 'img' => 'bag.png', 'price' => 1800],
                        ['name' => 'Fast Storage Drives', 'desc' => 'Extra storage space to keep all your important files safe.', 'img' => 'ssd.png', 'price' => 4500],
                        ['name' => 'USB & Display Hubs', 'desc' => 'Connect more USB drives, screens, and internet cables to your laptop.', 'img' => 'hub.png', 'price' => 2200],
                        ['name' => 'HD Webcams', 'desc' => 'Clear and bright cameras for video calls and online meetings.', 'img' => 'webcam.png', 'price' => 2800],
                        ['name' => 'Laptop Cooling Pads', 'desc' => 'Keep your laptop cool and prevent it from overheating while working.', 'img' => 'cooling.png', 'price' => 1200],
                    ];
                @endphp

                @foreach($accessories as $acc)
                    <div class="glass-panel p-6 rounded-[2.5rem] border-white/10 hover:border-primary/50 transition-all group reveal-element active flex flex-col h-full">
                        <div class="h-48 rounded-2xl overflow-hidden bg-white/5 mb-6">
                            <!-- Placeholder or local image if exists -->
                            <img src="{{ asset('images/accessories/' . ($acc['img'] ?? 'placeholder.png')) }}" alt="{{ $acc['name'] }}" class="w-full h-full object-cover opacity-50 group-hover:opacity-100 group-hover:scale-110 transition-all duration-700">
                        </div>
                        <h4 class="text-xl font-bold text-white mb-2 tracking-tight group-hover:text-primary transition-colors">{{ $acc['name'] }}</h4>
                        <p class="text-white/40 text-xs mb-6 flex-grow">{{ $acc['desc'] }}</p>
                        <div class="flex items-center justify-between pt-4 border-t border-white/5">
                            <span class="text-lg font-black text-white">₹{{ number_format($acc['price']) }}</span>
                            <a href="https://wa.me/919962942889?text=I%20am%20interested%20in%20the%20{{ urlencode($acc['name']) }}" target="_blank" class="w-10 h-10 bg-primary/10 text-primary rounded-xl flex items-center justify-center hover:bg-primary hover:text-white transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <x-cta-section 
                title="Need Help Finding the Right Accessory?"
                subtitle="Chat with our experts on WhatsApp to find the perfect gear for your setup."
                ctaText="Message on WhatsApp"
                ctaLink="https://wa.me/919962942889?text=Hello%20I%20want%20to%20buy%20laptop%20accessories"
            />
        </section>
    </main>
</x-app-layout>
