<x-app-layout>
    <x-slot name="title">
        Portfolio | SRI UNIC TECHNOLOGIES Engineering
    </x-slot>

    <main class="pt-40 pb-24 relative overflow-hidden bg-grid">
        <div class="fixed inset-0 z-0 pointer-events-none bg-dots opacity-20"></div>
        <!-- Background Bloom -->
        <div class="absolute top-[10%] left-[20%] w-[30rem] h-[30rem] bg-primary/10 rounded-full blur-[120px] -z-10"></div>
        <div class="absolute bottom-[20%] right-[10%] w-[40rem] h-[40rem] bg-gradientEnd/5 rounded-full blur-[150px] -z-10"></div>

        <section class="container mx-auto px-6 lg:px-12">
            <div class="max-w-4xl mx-auto text-center mb-24 reveal-element active">
                <h2 class="section-subtitle justify-center">Our Work</h2>
                <h1 class="text-4xl lg:text-5xl font-heading font-extrabold mb-8 text-white tracking-tighter">See What We Have <span class="text-primary italic">Built</span></h1>
                <p class="text-lg text-white/60 leading-relaxed font-medium">Take a look at some of the websites, apps, and computer systems we have successfully created for our happy clients.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
                @php
                    $projects = [
                        ['title' => 'Custom Business Dashboard', 'cat' => 'Software', 'img' => 'service-software.png', 'desc' => 'We built a custom dashboard system to help a business easily track their sales and generate daily reports.'],
                        ['title' => 'Smart Customer Chatbot', 'cat' => 'AI Integration', 'img' => 'service-ai.png', 'desc' => 'An intelligent AI chatbot integrated into a company website to handle customer questions automatically 24/7.'],
                        ['title' => 'Modern Corporate Website', 'cat' => 'Web Solutions', 'img' => 'service-web.png', 'desc' => 'A fast, beautiful, and fully responsive website designed to help a local brand reach more customers online.'],
                        ['title' => 'Corporate Network Setup', 'cat' => 'IT Setup', 'img' => 'hardware-infra.png', 'desc' => 'We securely wired a new office floor, installing fast Wi-Fi and connecting 50+ employee computer stations.'],
                        ['title' => 'Bulk Office Laptops', 'cat' => 'Hardware Sales', 'img' => 'hardware-sales.png', 'desc' => 'Supplied a growing startup with a fleet of high-performance business laptops directly from our hardware catalog.'],
                        ['title' => 'Advanced Logic Board Fix', 'cat' => 'Laptop Service', 'img' => 'hardware-repair.png', 'desc' => 'Recovered a completely dead enterprise laptop by performing micro-soldering on a damaged motherboard.'],
                    ];
                @endphp

                @foreach($projects as $index => $project)
                <div class="group {{ $index % 2 == 0 ? 'reveal-left' : 'reveal-right' }}">
                    <div class="relative rounded-[2.5rem] overflow-hidden shadow-glass bg-white/5 border border-white/10 aspect-video mb-8">
                        <img src="{{ asset('images/' . $project['img']) }}" alt="{{ $project['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 opacity-60">
                        <div class="absolute inset-0 bg-gradient-to-t from-dark/90 via-dark/40 to-transparent flex flex-col justify-end p-12 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                             <div class="px-3 py-1 bg-primary rounded-full text-[10px] font-bold text-white uppercase tracking-widest inline-block w-fit mb-4">{{ $project['cat'] }}</div>
                             <h4 class="text-2xl font-bold text-white mb-2 tracking-tight">{{ $project['title'] }}</h4>
                        </div>
                    </div>
                    <div class="px-4">
                        <div class="text-primary font-bold text-xs uppercase tracking-widest mb-3">{{ $project['cat'] }}</div>
                        <h4 class="text-2xl font-bold text-white mb-4 tracking-tight group-hover:text-primary transition-colors">{{ $project['title'] }}</h4>
                        <p class="text-white/40 leading-relaxed font-medium">{{ $project['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-40 text-center">
                <div class="glass-panel p-16 rounded-[4rem] border-white/10 max-w-4xl mx-auto reveal-element active">
                    <h3 class="text-3xl font-black text-white mb-8 tracking-tightest">Your Business Could Be <br/><span class="text-primary italic">Our Next Success.</span></h3>
                    <p class="text-white/40 text-lg mb-12 max-w-2xl mx-auto leading-relaxed">Call us today to talk about how we can help you build your website or set up your computers.</p>
                    <a href="{{ route('home') }}#contact" class="btn-primary">Initiate Strategy Session</a>
                </div>
            </div>
        </section>
    </main>
</x-app-layout>
