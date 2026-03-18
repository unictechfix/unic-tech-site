<x-app-layout>
    <x-slot name="title">
        Contact Us | Get in Touch | SRI UNIC TECHNOLOGIES
    </x-slot>

    <main class="pt-24 lg:pt-40 pb-24 relative overflow-hidden bg-grid">
    <div class="fixed inset-0 z-0 pointer-events-none bg-dots opacity-20"></div>
    
    <section class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="max-w-4xl mx-auto text-center mb-12 lg:mb-16 reveal-element active">
            <h2 class="section-subtitle justify-center font-bold uppercase tracking-widest">Contact</h2>
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-heading font-black mb-6 lg:mb-8 text-white tracking-tightest leading-tight">Let's <span class="text-primary italic">Connect</span></h1>
                <p class="text-xl text-white/50 leading-relaxed font-medium max-w-2xl mx-auto">Have a question or a project in mind? Fill out the form below or reach out directly via WhatsApp. We're here to help you succeed.</p>
            </div>

            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                    <!-- Contact Info -->
                    <div class="space-y-12 reveal-left">
                        <div class="glass-panel p-10 rounded-[3rem] border-white/5">
                            <h3 class="text-2xl font-bold text-white mb-8 border-b border-white/5 pb-4">Contact Information</h3>
                            <div class="space-y-8">
                                <div class="flex items-start gap-6 group">
                                    <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all shadow-glass">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-[10px] uppercase tracking-widest text-white/30 font-black mb-1">Call Us</p>
                                        <p class="text-xl font-bold text-white">+91 99629 42889</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-6 group">
                                    <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all shadow-glass">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-[10px] uppercase tracking-widest text-white/30 font-black mb-1">Email Us</p>
                                        <p class="text-xl font-bold text-white hover:text-primary transition-colors">
                                            <a href="mailto:unictechfix@gmail.com">unictechfix@gmail.com</a>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-6 group">
                                    <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all shadow-glass">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-[10px] uppercase tracking-widest text-white/30 font-black mb-1">Visit Office</p>
                                        <p class="text-lg font-bold text-white leading-tight">236/201, Jayalakshmi Complex, Omalur Main Road, Swarnapuri (Near Joyalukkas), Salem - 636 004.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- WhatsApp Quick Link -->
                        <div class="glass-panel p-8 rounded-[3rem] border-primary/20 bg-primary/5 group">
                            <h4 class="text-xl font-bold text-white mb-4">Fast Response?</h4>
                            <p class="text-white/50 mb-6 font-medium">Click below to start a WhatsApp chat with our technical team immediately.</p>
                            <a href="https://wa.me/919962942889" target="_blank" class="flex items-center justify-center gap-3 w-full py-4 bg-green-500 hover:bg-green-600 text-white rounded-2xl font-black uppercase tracking-widest text-xs transition-all hover:shadow-[0_0_30px_rgba(34,197,94,0.3)]">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.011 3C17.514 3 22 7.466 22 12.98c0 2.214-0.724 4.26-1.95 5.91L21.46 22l-3.214-1.043A9.92 9.92 0 0112.011 23C6.508 23 2 18.533 2 13.02 2 7.506 6.508 3 12.011 3z"></path></svg>
                                Chat on WhatsApp
                            </a>
                        </div>
                    </div>

                <!-- Contact Form -->
                <div class="reveal-right">
                    <div class="glass-panel p-6 sm:p-8 lg:p-12 rounded-[2.5rem] lg:rounded-[3.5rem] border-white/5">
                            @if(session('success'))
                                <div class="mb-8 p-4 bg-green-500/10 border border-green-500/20 text-green-500 rounded-2xl text-sm font-bold flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="mb-8 p-4 bg-red-500/10 border border-red-500/20 text-red-500 rounded-2xl text-sm font-bold flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ session('error') }}
                                </div>
                            @endif

                            <form id="contactForm" action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label for="name" class="text-[10px] uppercase tracking-widest text-white/30 font-black ml-4">Full Name</label>
                                        <input type="text" id="name" name="name" required class="w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-white/20 focus:border-primary/50 focus:bg-primary/5 transition-all outline-none font-medium" placeholder="Your Full Name">
                                        @error('name') <p class="text-red-500 text-[10px] ml-4 mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="space-y-2">
                                        <label for="email" class="text-[10px] uppercase tracking-widest text-white/30 font-black ml-4">Email Address</label>
                                        <input type="email" id="email" name="email" required class="w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-white/20 focus:border-primary/50 focus:bg-primary/5 transition-all outline-none font-medium" placeholder="yourname@gmail.com">
                                        @error('email') <p class="text-red-500 text-[10px] ml-4 mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label for="phone" class="text-[10px] uppercase tracking-widest text-white/30 font-black ml-4">Phone Number</label>
                                    <input type="tel" id="phone" name="phone" required class="w-full px-6 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-white/20 focus:border-primary/50 focus:bg-primary/5 transition-all outline-none font-medium" placeholder="+91 00000 00000">
                                    @error('phone') <p class="text-red-500 text-[10px] ml-4 mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div class="space-y-2">
                                    <label for="query" class="text-[10px] uppercase tracking-widest text-white/30 font-black ml-4">Message / Query</label>
                                    <textarea id="query" name="query" required rows="5" class="w-full px-6 py-4 bg-white/5 border border-white/10 rounded-[2rem] text-white placeholder-white/20 focus:border-primary/50 focus:bg-primary/5 transition-all outline-none font-medium resize-none" placeholder="I am looking for a desktop for my shop..."></textarea>
                                    @error('query') <p class="text-red-500 text-[10px] ml-4 mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4">
                                    <button type="submit" class="w-full py-4 bg-primary hover:shadow-glass hover:-translate-y-1 text-white rounded-2xl font-black uppercase tracking-widest text-xs transition-all flex items-center justify-center gap-3">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                        Send via Email
                                    </button>
                                    <button type="button" onclick="sendWhatsApp()" class="w-full py-4 bg-white/5 hover:bg-green-500/20 border border-white/10 hover:border-green-500/30 text-white hover:text-green-500 rounded-2xl font-black uppercase tracking-widest text-xs transition-all flex items-center justify-center gap-3">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.011 3C17.514 3 22 7.466 22 12.98c0 2.214-0.724 4.26-1.95 5.91L21.46 22l-3.214-1.043A9.92 9.92 0 0112.011 23C6.508 23 2 18.533 2 13.02 2 7.506 6.508 3 12.011 3z"></path></svg>
                                        WhatsApp This
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        function sendWhatsApp() {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const query = document.getElementById('query').value;

            if(!name || !phone || !query) {
                alert('Please fill in Name, Phone and your Query first.');
                return;
            }

            const message = `*New Inquiry Details*%0A%0A*Name:* ${name}%0A*Email:* ${email}%0A*Phone:* ${phone}%0A*Query:* ${query}`;
            const whatsappUrl = `https://wa.me/919962942889?text=${message}`;
            
            window.open(whatsappUrl, '_blank');
        }
    </script>
</x-app-layout>
