<x-app-layout>
    <x-slot name="title">
        About Us | SRI UNIC TECHNOLOGIES Engineering
    </x-slot>

    <main class="pt-24 lg:pt-40 pb-24 min-h-screen relative overflow-hidden bg-grid">
        <div class="fixed inset-0 z-0 pointer-events-none bg-dots opacity-20"></div>
        <section class="container mx-auto px-6 lg:px-12 relative z-10">
            <div class="max-w-5xl mx-auto text-center reveal-element active">
                <h2 class="section-subtitle justify-center">Our Story</h2>
                <h1 class="text-4xl lg:text-6xl font-heading font-extrabold mb-8 text-white tracking-tighter">Who We <span class="text-primary italic">Are</span></h1>
                <div class="mx-auto text-white/60 mb-20 text-center leading-relaxed font-medium text-lg max-w-4xl">
                    <div class="tech-line opacity-20 my-12"></div>
                    <p class="mb-8">
                        SRI UNIC TECHNOLOGIES was started with one simple goal: to give businesses the best technology tools to succeed. We are more than just an IT company; we are your reliable partner for solving day-to-day business problems with smart and easy solutions.
                    </p>
                    <p>
                        From a small consulting group to a fully trusted technology partner, we always promise high quality. We believe that every service we provide should make your business run better and be built to last for years.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10 text-left mb-20 lg:mb-32">
                    <div class="p-12 glass-panel rounded-[2.5rem] border border-white/10 hover:border-primary/50 transition-all group reveal-left">
                        <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary mb-8 group-hover:scale-110 transition-transform">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </div>
                        <h4 class="text-2xl font-bold text-white mb-6 tracking-tight">Our Goal</h4>
                        <p class="text-white/40 leading-relaxed">To be the most trusted technology partner for growing businesses, making work easier and faster for everyone.</p>
                    </div>
                    <div class="p-12 glass-panel rounded-[2.5rem] border border-white/10 hover:border-primary/50 transition-all group reveal-right">
                        <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary mb-8 group-hover:scale-110 transition-transform">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h4 class="text-2xl font-bold text-white mb-6 tracking-tight">Our Mission</h4>
                        <p class="text-white/40 leading-relaxed">We build simple and fast digital products that remove daily headaches, automate boring tasks, and let you focus on growing your business.</p>
                    </div>
                </div>

                <!-- Team Section -->
                <div class="mb-20 lg:mb-40 reveal-element">
                    <div class="max-w-4xl mx-auto text-center mb-12 lg:mb-16">
                        <h2 class="section-subtitle justify-center">The Professionals</h2>
                        <h1 class="text-3xl md:text-5xl lg:text-6xl font-heading font-extrabold mb-8 lg:mb-10 text-white tracking-tighter">Our Expert <span class="text-primary italic">Team</span></h1>
                    </div>

                    <div class="glass-panel p-8 lg:p-24 rounded-[2rem] lg:rounded-[4rem] border-white/5 relative overflow-hidden text-center max-w-5xl mx-auto">
                        <div class="absolute -top-20 -right-20 w-64 h-64 bg-primary/10 blur-[100px] rounded-full"></div>
                        <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-blue-600/10 blur-[100px] rounded-full"></div>
                        
                        <div class="relative z-10">
                            <p class="text-2xl lg:text-3xl text-white font-bold mb-10 leading-tight tracking-tight">
                                We are a cohesive force of <span class="text-primary">certified engineers</span>, designers, and technical architects united by a single vision: <span class="text-white/80">Engineering Higher Standards.</span>
                            </p>
                            
                            <div class="text-lg text-white/50 leading-relaxed font-medium mb-12 space-y-6 max-w-3xl mx-auto text-left lg:text-center">
                                <p>
                                    Our team is built on a foundation of deep technical mastery and a restless drive for innovation. Instead of working in silos, our specialists collaborate across disciplines—Software, Hardware, and Infrastructure—to deliver integrated solutions that most companies can only solve in parts.
                                </p>
                                <p>
                                    Every member of our team is handpicked for their problem-solving mindset. From senior developers crafting complex enterprise logic to precision technicians performing micro-repairs, we share a culture of extreme attention to detail and a commitment to absolute reliability.
                                </p>
                            </div>

                            <div class="flex flex-wrap justify-center gap-4 lg:gap-8">
                                <div class="px-8 py-4 bg-white/5 rounded-2xl border border-white/10 flex items-center gap-3 group hover:border-primary/50 transition-colors">
                                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                                    <span class="text-sm font-bold text-white uppercase tracking-widest">Innovation Driven</span>
                                </div>
                                <div class="px-8 py-4 bg-white/5 rounded-2xl border border-white/10 flex items-center gap-3 group hover:border-primary/50 transition-colors">
                                    <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                                    <span class="text-sm font-bold text-white uppercase tracking-widest">Problem Solvers</span>
                                </div>
                                <div class="px-8 py-4 bg-white/5 rounded-2xl border border-white/10 flex items-center gap-3 group hover:border-primary/50 transition-colors">
                                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                    <span class="text-sm font-bold text-white uppercase tracking-widest">Certified Experts</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-10 mt-12 bg-white/5 rounded-[2.5rem] lg:rounded-[4rem] p-8 lg:p-24 relative overflow-hidden border border-white/10">
                <div class="absolute inset-0 bg-dark-gradient opacity-90"></div>
                <div class="relative z-10 p-4 reveal-element active">
                    <div class="text-primary font-black text-sm uppercase tracking-[0.3em] mb-6">Values 01</div>
                    <h3 class="text-2xl font-bold mb-6 text-white tracking-tight">Best Quality</h3>
                    <p class="text-white/40 leading-relaxed font-medium">We provide top-notch quality. Every product and service we give you is carefully tested to run fast and stay reliable for a long time.</p>
                </div>
                <div class="relative z-10 p-4 reveal-element active delay-100">
                    <div class="text-primary font-black text-sm uppercase tracking-[0.3em] mb-6">Values 02</div>
                    <h3 class="text-2xl font-bold mb-6 text-white tracking-tight">Honesty First</h3>
                    <p class="text-white/40 leading-relaxed font-medium">We always tell the truth. We give clear advice on costs and what you actually need, so you never waste money on extra things.</p>
                </div>
                <div class="relative z-10 p-4 reveal-element active delay-200">
                    <div class="text-primary font-black text-sm uppercase tracking-[0.3em] mb-6">Values 03</div>
                    <h3 class="text-2xl font-bold mb-6 text-white tracking-tight">Always Improving</h3>
                    <p class="text-white/40 leading-relaxed font-medium">We always look for the newest technology, like smart AI and cloud tools, so you can stay ahead of your competitors easily.</p>
                </div>
            </div>
        </section>
    </main>
</x-app-layout>
