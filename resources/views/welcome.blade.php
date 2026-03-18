<x-app-layout>
    <x-slot name="title">
        SRI UNIC TECHNOLOGIES | Enterprise Hardware & Infrastructure Engineering
    </x-slot>

    <!-- Background Elements -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[40rem] h-[40rem] rounded-full bg-primary/5 blur-[120px] animate-blob"></div>
        <div class="absolute top-[20%] right-[-10%] w-[30rem] h-[30rem] rounded-full bg-gradientEnd/10 blur-[80px] animate-blob animation-delay-2000"></div>
    </div>

    <main class="relative z-10 w-full overflow-hidden bg-grid">
        <div class="fixed inset-0 z-0 pointer-events-none bg-dots opacity-20"></div>
        <!-- Hero Section -->
        <section id="home" class="min-h-screen flex items-center pt-24 pb-12 lg:pt-32 relative w-full overflow-hidden">
            <!-- Hero Background Elements -->
            <div id="particles-container" class="absolute inset-0 z-0"></div>
            <div class="absolute top-[20%] right-[10%] w-[40rem] h-[40rem] bg-primary/20 rounded-full blur-[120px] animate-pulse"></div>
            <div class="absolute bottom-[20%] left-[5%] w-[30rem] h-[30rem] bg-gradientEnd/15 rounded-full blur-[100px] animate-blob"></div>
            
            <div class="container mx-auto px-6 lg:px-12 relative z-10">
                <div class="flex flex-col lg:flex-row items-center gap-12">
                    <div class="lg:w-1/2 text-center lg:text-left reveal-element active">
                        <div class="inline-flex items-center px-4 py-2 rounded-full bg-primary/10 text-primary font-bold text-xs mb-8 border border-primary/20 tracking-widest uppercase">
                            Best IT & Computer Services
                        </div>
                        <h1 class="text-4xl md:text-6xl lg:text-7xl xl:text-8xl font-heading font-black text-white leading-[0.9] mb-8 tracking-tightest">
                            Smart <br class="hidden lg:block"/>
                            <span class="text-primary italic">IT & Computer</span> <br class="hidden lg:block"/>
                            <span class="text-transparent bg-clip-text bg-primary-gradient">Solutions.</span>
                        </h1>
                        <p class="text-lg md:text-xl text-white/70 mb-10 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-sans font-medium">
                            At SRI UNIC TECHNOLOGIES, we provide the best laptops, computers, and IT services for your business. From buying a new laptop to getting expert chip-level repairs and setting up your office network, we have you covered.
                        </p>
                        <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-6">
                            <a href="#contact" class="btn-primary">Get Consultation</a>
                            <a href="{{ route('services') }}" class="btn-secondary">Explore Services</a>
                        </div>
                    </div>
                    
                    <div class="lg:w-1/2 w-full relative h-[400px] lg:h-[600px] flex items-center justify-center reveal-element active delay-200 mt-12 lg:mt-0">
                        <div class="relative w-full max-w-[500px] aspect-square">
                            <div class="absolute inset-0 bg-primary-gradient rounded-full opacity-10 animate-spin-slow blur-3xl"></div>
                            <!-- Glass Panel Mockup -->
                            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[95%] lg:w-[110%] z-20 tech-float">
                                <div class="glass-panel p-8 rounded-[2rem] border border-white/10 shadow-glass">
                                    <div class="flex items-center justify-between mb-8">
                                        <h3 class="font-bold text-2xl text-white">Always Online</h3>
                                        <div class="flex gap-2">
                                            <div class="w-3 h-3 rounded-full bg-red-500/50"></div>
                                            <div class="w-3 h-3 rounded-full bg-yellow-500/50"></div>
                                            <div class="w-3 h-3 rounded-full bg-green-500/50"></div>
                                        </div>
                                    </div>
                                    <div class="space-y-4">
                                        <div class="h-4 w-full bg-white/5 rounded-full overflow-hidden">
                                            <div class="h-full bg-primary w-3/4 animate-pulse shadow-[0_0_20px_rgba(108,59,255,0.5)]"></div>
                                        </div>
                                        <div class="h-32 w-full rounded-2xl bg-white/5 border border-white/5 flex items-center justify-center overflow-hidden">
                                            <div class="grid grid-cols-4 gap-2 w-full px-4">
                                                <div class="h-16 bg-primary/20 rounded-lg animate-bounce" style="animation-delay: 0.1s"></div>
                                                <div class="h-10 bg-primary/10 rounded-lg animate-bounce" style="animation-delay: 0.3s"></div>
                                                <div class="h-20 bg-primary/30 rounded-lg animate-bounce" style="animation-delay: 0.2s"></div>
                                                <div class="h-12 bg-primary/10 rounded-lg animate-bounce" style="animation-delay: 0.4s"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Floating Element 1 -->
                            <div class="absolute -top-10 -right-10 z-30 tech-float" style="animation-duration: 4s;">
                                <div class="glass-panel p-5 rounded-2xl shadow-glass bg-primary text-white border-0">
                                    <div class="text-xl font-black italic">99.9%</div>
                                    <div class="text-[10px] uppercase font-bold tracking-widest opacity-80">Fast & Secure</div>
                                </div>
                            </div>

                            <!-- Floating Element 2 -->
                            <div class="absolute -bottom-6 -left-12 z-10 tech-float" style="animation-duration: 7s;">
                                <div class="glass-panel p-4 rounded-xl shadow-soft bg-white/5 backdrop-blur-md border border-white/10">
                                    <div class="text-xs font-bold text-white/80 flex items-center gap-3">
                                        <div class="w-2.5 h-2.5 rounded-full bg-primary animate-ping"></div>
                                        Fast Support
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Tech Lines -->
            <div class="tech-line top-1/4 opacity-10"></div>
            <div class="tech-line bottom-1/4 opacity-10" style="width: 50%; right: 0;"></div>
            <div class="tech-line-v left-1/4 opacity-10"></div>

            <!-- Scroll Indicator -->
            <div class="scroll-indicator">
                <span class="text-[10px] uppercase tracking-[0.3em] font-black text-white/30">Scroll to Explore</span>
                <div class="w-px h-12 bg-gradient-to-b from-primary to-transparent"></div>
            </div>
        </section>

        <!-- About Preview -->
        <section id="about" class="pb-32 relative overflow-hidden">
            <div class="container mx-auto px-6 lg:px-12">
                <div class="flex flex-col md:flex-row items-center gap-20">
                    <div class="md:w-1/2 reveal-left relative">
                        <div class="code-decoration -top-20 -left-10 opacity-5">
                            class ReliableService {
                                constructor() {
                                    this.quality = "Best";
                                    this.support = "24/7";
                                }
                            }
                        </div>
                        <h2 class="section-subtitle">Why choose us?</h2>
                        <h3 class="section-title">Expert Service. <br/>Trusted Solutions.</h3>
                        <p class="text-lg text-white/60 leading-relaxed mb-8 font-medium">
                            SRI UNIC TECHNOLOGIES is your trusted partner for all computer and IT needs. We make sure your laptops run smoothly and your business stays online without any problems.
                        </p>
                        <p class="text-lg text-white/40 mb-10 leading-relaxed">
                            Our team of expert engineers and certified technicians use the latest technology to give you fast, reliable, and affordable solutions.
                        </p>
                        <a href="{{ route('about') }}" class="btn-secondary">Learn More</a>
                    </div>
                    <div class="md:w-1/2 grid grid-cols-1 sm:grid-cols-2 gap-6 reveal-element active delay-200 relative">
                        <!-- Decorative Logo -->
                        <div class="absolute -top-12 -right-12 opacity-10 blur-xl pointer-events-none hidden sm:block">
                            <img src="{{ asset('images/logo purple.png') }}" alt="" class="h-64 w-auto">
                        </div>
                        
                        <div class="p-8 glass-panel rounded-[2rem] border-white/5 group hover:border-primary/50 transition-all">
                            <div class="text-4xl font-black text-primary mb-2 tracking-tighter group-hover:scale-110 transition-transform origin-left">150+</div>
                            <div class="text-[9px] uppercase tracking-widest font-extrabold text-white/40">Happy Clients</div>
                        </div>
                        <div class="p-8 glass-panel rounded-[2rem] border-white/5 sm:translate-y-6 group hover:border-primary/50 transition-all">
                            <div class="text-4xl font-black text-white mb-2 tracking-tighter group-hover:scale-110 transition-transform origin-left">98%</div>
                            <div class="text-[9px] uppercase tracking-widest font-extrabold text-white/40">Success Rate</div>
                        </div>
                        <div class="p-8 glass-panel rounded-[2rem] border-white/5 group hover:border-primary/50 transition-all">
                            <div class="text-4xl font-black text-white mb-2 tracking-tighter group-hover:scale-110 transition-transform origin-left">12+</div>
                            <div class="text-[9px] uppercase tracking-widest font-extrabold text-white/40">Service Areas</div>
                        </div>
                        <div class="p-8 glass-panel rounded-[2rem] border-white/5 sm:translate-y-6 group hover:border-primary/50 transition-all">
                            <div class="text-4xl font-black text-primary mb-2 tracking-tighter group-hover:scale-110 transition-transform origin-left">24/7</div>
                            <div class="text-[9px] uppercase tracking-widest font-extrabold text-white/40">Expert Support</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Glimpse -->
        <section id="services" class="py-16 lg:py-32 relative overflow-hidden">
            <div class="container mx-auto px-6 lg:px-12 text-center">
                <h2 class="section-subtitle justify-center">Core Services</h2>
                <h3 class="section-title">What We Do Best</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-12 mb-16 px-4 sm:px-0">
                     <div class="service-card reveal-element active p-0 overflow-hidden group flex flex-col h-full">
                        <div class="h-48 sm:h-56 overflow-hidden relative shrink-0">
                            <img src="{{ asset('images/service-web.png') }}" alt="Web Engineering" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 opacity-60">
                            <div class="absolute inset-0 bg-gradient-to-t from-dark via-transparent to-transparent"></div>
                        </div>
                        <div class="p-6 sm:p-10 text-left flex-grow">
                            <h4 class="service-title">Website Development</h4>
                            <p class="service-desc text-sm sm:text-base">We build beautiful, fast, and easy-to-use websites that help your business grow and attract more customers.</p>
                        </div>
                    </div>
                    <div class="service-card reveal-element active delay-100 p-0 overflow-hidden group flex flex-col h-full">
                        <div class="h-48 sm:h-56 overflow-hidden relative shrink-0">
                            <img src="{{ asset('images/service-software.png') }}" alt="Software Architecture" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 opacity-60">
                            <div class="absolute inset-0 bg-gradient-to-t from-dark via-transparent to-transparent"></div>
                        </div>
                        <div class="p-6 sm:p-10 text-left flex-grow">
                            <h4 class="service-title">Custom Software</h4>
                            <p class="service-desc text-sm sm:text-base">We create custom software that makes managing your business easy, saving you time and money.</p>
                        </div>
                    </div>
                    <div class="service-card reveal-element active delay-200 p-0 overflow-hidden group flex flex-col h-full">
                        <div class="h-48 sm:h-56 overflow-hidden relative shrink-0">
                            <img src="{{ asset('images/service-ai.png') }}" alt="AI R&D" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 opacity-60">
                            <div class="absolute inset-0 bg-gradient-to-t from-dark via-transparent to-transparent"></div>
                        </div>
                        <div class="p-6 sm:p-10 text-left flex-grow">
                            <h4 class="service-title">AI & Chatbots</h4>
                            <p class="service-desc text-sm sm:text-base">We add smart AI tools and chatbots to your business website so you can answer customer questions fast and easily.</p>
                        </div>
                    </div>
                </div>
                <a href="{{ route('services') }}" class="btn-primary">View All Services</a>
            </div>
        </section>

        <!-- Solutions Glimpse -->
        <section id="solutions" class="py-16 lg:py-32 bg-white/5 relative overflow-hidden bg-grid">
            <div class="glow-blob w-[500px] h-[500px] bg-primary/20 -top-48 -left-48"></div>
            <div class="glow-blob w-[400px] h-[400px] bg-gradientEnd/10 -bottom-24 -right-24" style="animation-delay: 2s;"></div>
            <div class="tech-line-v right-[10%] opacity-5"></div>
            <div class="container mx-auto px-6 lg:px-12 relative z-10 text-center">
                <h2 class="section-subtitle justify-center">Reliable IT Systems</h2>
                <h3 class="section-title">Built for Your Business</h3>
                <p class="text-white/40 mb-16 max-w-2xl mx-auto text-lg leading-relaxed">We design and set up strong, secure office networks and server systems that keep your data safe and your team connected without interruptions.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-16">
                    <div class="p-12 glass-panel rounded-[2.5rem] text-left group hover:border-primary/50 transition-all">
                        <div class="w-14 h-14 rounded-2xl bg-primary/20 flex items-center justify-center text-primary mb-8 group-hover:scale-110 transition-transform font-black italic">IT</div>
                        <h4 class="text-2xl font-bold mb-4 text-white">Business Management</h4>
                        <p class="text-white/40 leading-relaxed text-lg">Easy-to-use software and secure servers to manage your sales, customers, and operations all in one place.</p>
                    </div>
                    <div class="p-12 glass-panel rounded-[2.5rem] text-left group hover:border-primary/50 transition-all">
                        <div class="w-14 h-14 rounded-2xl bg-primary/20 flex items-center justify-center text-primary mb-8 group-hover:scale-110 transition-transform font-black italic">PC</div>
                        <h4 class="text-2xl font-bold mb-4 text-white">Smart Setup</h4>
                        <p class="text-white/40 leading-relaxed text-lg">Complete computer and network installations so you can plug in, sit down, and start working immediately.</p>
                    </div>
                </div>
                <a href="{{ route('solutions') }}" class="btn-primary">Explore All Solutions</a>
            </div>
        </section>

        <!-- Portfolio Glimpse -->
        <section id="portfolio" class="py-16 lg:py-32">
            <div class="container mx-auto px-6 lg:px-12 text-center">
                <h2 class="section-subtitle justify-center">Portfolio</h2>
                <h3 class="section-title">Featured Projects</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mt-12 mb-16">
                   <div class="group relative rounded-[2.5rem] overflow-hidden shadow-soft aspect-video border border-white/5">
                       <img src="{{ asset('images/portfolio-logistics.png') }}" alt="Dashboard" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 opacity-60">
                       <div class="absolute inset-0 bg-gradient-to-t from-dark/90 via-dark/20 to-transparent flex flex-col justify-end p-12 text-left">
                           <h4 class="text-2xl font-bold text-white mb-2">Custom Business Dashboard</h4>
                           <p class="text-white/50 text-sm">Track sales and generate daily reports</p>
                       </div>
                   </div>
                   <div class="group relative rounded-[2.5rem] overflow-hidden shadow-soft aspect-video border border-white/5">
                       <img src="{{ asset('images/portfolio-fintech.png') }}" alt="Smart AI" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 opacity-60">
                       <div class="absolute inset-0 bg-gradient-to-t from-dark/90 via-dark/20 to-transparent flex flex-col justify-end p-12 text-left">
                           <h4 class="text-2xl font-bold text-white mb-2">Secure Finance Web App</h4>
                           <p class="text-white/50 text-sm">Lightning-fast payment processing system</p>
                       </div>
                   </div>
                </div>
                <a href="{{ route('portfolio') }}" class="btn-secondary">View Full Portfolio</a>
            </div>
        </section>

        <!-- Featured Laptops -->
        <section id="featured-laptops" class="py-16 lg:py-32 relative overflow-hidden">
            <div class="container mx-auto px-6 lg:px-12 text-center">
                <h2 class="section-subtitle justify-center">Hardware Showcase</h2>
                <h3 class="section-title">Featured <span class="text-primary italic">Laptops</span></h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12 mb-16">
                    @php
                        $featuredLaptops = [
                            [
                                'name' => 'HP ELITEBOOK 840 G8',
                                'processor' => 'i5 11th Gen',
                                'ram' => '8GB',
                                'storage' => '256GB NVMe',
                                'display' => '14" FHD',
                                'price' => 36750,
                                'img' => 'elitebook840g8.jpg',
                                'condition' => 'Mint',
                                'warranty' => '1 Year',
                                'gifts' => ['Speaker', 'Mouse', 'Original Charger']
                            ],
                            [
                                'name' => 'DELL LATITUDE 5410',
                                'processor' => 'i7 10th Gen',
                                'ram' => '8GB',
                                'storage' => '256GB NVMe',
                                'display' => '14" FHD',
                                'price' => 34800,
                                'img' => 'Dell-Latitude-5410-14.png',
                                'condition' => 'Certified',
                                'warranty' => '1 Year',
                                'gifts' => ['Bag', 'Mouse', 'Keyboard']
                            ],
                            [
                                'name' => 'HP PROBOOK 440 G8',
                                'processor' => 'i5 11th Gen',
                                'ram' => '8GB',
                                'storage' => '256GB NVMe',
                                'display' => '13.3" FHD',
                                'price' => 32800,
                                'img' => 'HP PROBOOK 440 G8.png',
                                'condition' => 'Excellent',
                                'warranty' => '1 Year',
                                'gifts' => ['Speaker', 'Mouse', 'Laptop Bag']
                            ]
                        ];
                    @endphp

                    @foreach($featuredLaptops as $laptop)
                        <x-product-card :product="$laptop" />
                    @endforeach
                </div>
                <a href="{{ route('laptop-sales') }}" class="btn-secondary">View All Workstations</a>
            </div>
        </section>

        <!-- Hardware Support -->
        <section class="py-16 lg:py-32 relative overflow-hidden">
            <div class="absolute inset-0 bg-primary/5"></div>
            <div class="container mx-auto px-6 lg:px-12 text-center relative z-10">
                <div class="max-w-4xl mx-auto">
                    <h2 class="section-subtitle justify-center">Hardware Support</h2>
                    <h3 class="section-title">Infrastructure <span class="text-primary italic">Engineering</span></h3>
                    <p class="text-xl text-white/50 mb-12 max-w-2xl mx-auto leading-relaxed font-semibold">Premium workstation procurement, expert motherboard diagnostics, and industrial-scale IT infrastructure solutions.</p>
                    <a href="{{ route('laptop-services') }}" class="btn-primary">Explore Engineering Solutions</a>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section id="contact" class="py-24 lg:py-40 relative overflow-hidden text-center">
            <div class="absolute inset-0 bg-primary-gradient opacity-10 blur-3xl rounded-full scale-150"></div>
            <div class="container mx-auto px-6 lg:px-12 relative z-10">
                <h2 class="text-4xl md:text-7xl lg:text-8xl font-heading font-black mb-10 tracking-tightest leading-tight">Ready to scale <br/> your <span class="text-primary">enterprise?</span></h2>
                <p class="text-xl text-white/50 max-w-2xl mx-auto mb-16 font-medium">Schedule a strategic consultation with our lead engineers today.</p>
                <a href="mailto:unictechfix@gmail.com" class="inline-block bg-primary text-white px-12 py-6 rounded-full font-black text-xl hover:shadow-[0_20px_60px_rgba(108,59,255,0.4)] hover:-translate-y-2 transition-all duration-300 tracking-tight">
                    Get in Touch
                </a>
            </div>
        </section>
    </main>
</x-app-layout>
