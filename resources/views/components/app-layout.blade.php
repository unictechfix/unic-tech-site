<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SRI UNIC TECHNOLOGIES | Engineering Higher Standards' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_white.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6C3BFF',
                        accent: '#F3EEFF',
                        dark: '#0A0A12',
                        gradientEnd: '#9F6BFF',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                    },
                    backgroundImage: {
                        'primary-gradient': 'linear-gradient(135deg, #6C3BFF, #9F6BFF)',
                        'dark-gradient': 'linear-gradient(135deg, #0A0A12, #1A1A2E)',
                    },
                    boxShadow: {
                        'glass': '0 8px 32px 0 rgba(108, 59, 255, 0.15)',
                        'soft': '0 10px 40px -10px rgba(0,0,0,0.08)',
                    }
                }
            }
        }
    </script>
    @livewireStyles
</head>
<body class="bg-dark text-white/90 font-sans antialiased overflow-x-hidden selection:bg-primary selection:text-white">
    <div class="mesh-bg opacity-30"></div>

    <!-- Navigation -->
    <nav id="navbar" class="fixed w-full z-50 transition-all duration-300 py-6 top-0 left-0">
        <div class="container mx-auto px-6 lg:px-12 flex justify-between items-center bg-white/5 backdrop-blur-xl rounded-full border border-white/10 shadow-glass py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <img src="{{ asset('images/logo_white.PNG') }}" alt="SRI UNIC TECHNOLOGIES Logo" class="h-10 lg:h-12 w-auto object-contain transition-transform group-hover:scale-110">
            </a>
            
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="nav-link relative font-bold {{ request()->routeIs('home') ? 'text-primary' : 'text-white/70 hover:text-primary' }} transition-colors text-sm group">
                    Home
                    <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-primary transform origin-left transition-transform duration-300 {{ request()->routeIs('home') ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                </a>
                <div class="relative group">
                    <a href="{{ route('services') }}" class="nav-link relative font-bold {{ request()->routeIs('services') || request()->routeIs('solutions') || request()->routeIs('laptop-sales') || request()->routeIs('laptop-services') || request()->routeIs('infrastructure') || request()->routeIs('accessories') ? 'text-primary' : 'text-white/70 hover:text-primary' }} transition-colors text-sm flex items-center gap-1 group">
                        Services
                        <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-primary transform origin-left transition-transform duration-300 {{ request()->routeIs('services') || request()->routeIs('solutions') || request()->routeIs('laptop-sales') || request()->routeIs('laptop-services') || request()->routeIs('infrastructure') || request()->routeIs('accessories') ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                    </a>
                    
                    <div class="absolute top-full left-1/2 -translate-x-1/2 mt-4 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 z-50">
                        <div class="bg-[#0A0A12]/80 backdrop-blur-2xl border border-white/10 rounded-[2rem] p-4 shadow-[0_20px_50px_rgba(0,0,0,0.5)] flex flex-col gap-1">
                            <a href="{{ route('solutions') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-white/70 hover:text-white transition-all">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary/40 group-hover:bg-primary"></span>
                                <span class="font-bold text-xs uppercase tracking-widest">IT Solutions</span>
                            </a>
                            <a href="{{ route('laptop-sales') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-white/70 hover:text-white transition-all">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary/40 group-hover:bg-primary"></span>
                                <span class="font-bold text-xs uppercase tracking-widest">Laptop Sales</span>
                            </a>
                            <a href="{{ route('laptop-services') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-white/70 hover:text-white transition-all">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary/40 group-hover:bg-primary"></span>
                                <span class="font-bold text-xs uppercase tracking-widest">Laptop Service</span>
                            </a>
                            <a href="{{ route('infrastructure') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 text-white/70 hover:text-white transition-all">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary/40 group-hover:bg-primary"></span>
                                <span class="font-bold text-xs uppercase tracking-widest">Infrastructure</span>
                            </a>
                        </div>
                    </div>
                </div>
                {{-- 
                <a href="{{ route('portfolio') }}" class="nav-link relative font-bold {{ request()->routeIs('portfolio') ? 'text-primary' : 'text-white/70 hover:text-primary' }} transition-colors text-sm group">
                    Portfolio
                    <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-primary transform origin-left transition-transform duration-300 {{ request()->routeIs('portfolio') ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                </a>
                --}}
                <a href="{{ route('technologies') }}" class="nav-link relative font-bold {{ request()->routeIs('technologies') ? 'text-primary' : 'text-white/70 hover:text-primary' }} transition-colors text-sm group">
                    Technologies
                    <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-primary transform origin-left transition-transform duration-300 {{ request()->routeIs('technologies') ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                </a>
                <a href="{{ route('about') }}" class="nav-link relative font-bold {{ request()->routeIs('about') ? 'text-primary' : 'text-white/70 hover:text-primary' }} transition-colors text-sm group">
                    About
                    <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-primary transform origin-left transition-transform duration-300 {{ request()->routeIs('about') ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                </a>
                <a href="{{ route('contact') }}" class="nav-link relative font-bold {{ request()->routeIs('contact') ? 'text-primary' : 'text-white/70 hover:text-primary' }} transition-colors text-sm group">
                    Contact
                    <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-primary transform origin-left transition-transform duration-300 {{ request()->routeIs('contact') ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                </a>
            </div>
            
            <div class="hidden md:block">
                <a href="{{ route('home') }}#contact" class="px-6 py-2.5 bg-primary text-white rounded-full font-bold hover:shadow-glass hover:-translate-y-0.5 transition-all text-sm">Get Consultation</a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden text-white">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="fixed inset-0 z-[60] bg-dark translate-x-full transition-transform duration-300 md:hidden">
        <div class="p-6">
            <div class="flex justify-between items-center mb-10 pb-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo_white.PNG') }}" alt="SRI UNIC TECHNOLOGIES Logo" class="h-8 w-auto">
                    <div class="text-xl font-bold text-white tracking-widest hidden">SRI UNIC</div>
                </div>
                <button id="close-menu-btn" class="text-white hover:text-primary transition-colors p-2 bg-white/5 rounded-full hover:bg-white/10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="flex flex-col space-y-6">
                <a href="{{ route('home') }}" class="mobile-nav-link text-2xl font-bold {{ request()->routeIs('home') ? 'text-primary translate-x-2' : 'text-white/70 hover:text-primary hover:translate-x-2' }} transition-all flex items-center gap-3">
                    @if(request()->routeIs('home')) <span class="w-1.5 h-1.5 rounded-full bg-primary"></span> @endif Home
                </a>
                <a href="{{ route('services') }}" class="mobile-nav-link text-2xl font-bold {{ request()->routeIs('services') ? 'text-primary translate-x-2' : 'text-white/70 hover:text-primary hover:translate-x-2' }} transition-all flex items-center gap-3">
                    @if(request()->routeIs('services')) <span class="w-1.5 h-1.5 rounded-full bg-primary"></span> @endif Services
                </a>
                {{-- 
                <a href="{{ route('portfolio') }}" class="mobile-nav-link text-2xl font-bold {{ request()->routeIs('portfolio') ? 'text-primary translate-x-2' : 'text-white/70 hover:text-primary hover:translate-x-2' }} transition-all flex items-center gap-3">
                    @if(request()->routeIs('portfolio')) <span class="w-1.5 h-1.5 rounded-full bg-primary"></span> @endif Portfolio
                </a>
                --}}
                <a href="{{ route('technologies') }}" class="mobile-nav-link text-2xl font-bold {{ request()->routeIs('technologies') ? 'text-primary translate-x-2' : 'text-white/70 hover:text-primary hover:translate-x-2' }} transition-all flex items-center gap-3">
                    @if(request()->routeIs('technologies')) <span class="w-1.5 h-1.5 rounded-full bg-primary"></span> @endif Technologies
                </a>
                <a href="{{ route('about') }}" class="mobile-nav-link text-2xl font-bold {{ request()->routeIs('about') ? 'text-primary translate-x-2' : 'text-white/70 hover:text-primary hover:translate-x-2' }} transition-all flex items-center gap-3">
                    @if(request()->routeIs('about')) <span class="w-1.5 h-1.5 rounded-full bg-primary"></span> @endif About
                </a>
                <a href="{{ route('contact') }}" class="mobile-nav-link text-2xl font-bold {{ request()->routeIs('contact') ? 'text-primary translate-x-2' : 'text-white/70 hover:text-primary hover:translate-x-2' }} transition-all flex items-center gap-3">
                    @if(request()->routeIs('contact')) <span class="w-1.5 h-1.5 rounded-full bg-primary"></span> @endif Contact
                </a>
                <div class="pt-6 mt-6 border-t border-white/10 flex flex-col gap-4">
                    <span class="text-[10px] uppercase tracking-widest text-white/30 font-bold">Our Offerings</span>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('solutions') }}" class="text-xs font-bold text-white/50 hover:text-primary transition-colors">IT Solutions</a>
                        <a href="{{ route('laptop-sales') }}" class="text-xs font-bold text-white/50 hover:text-primary transition-colors">Laptop Sales</a>
                        <a href="{{ route('laptop-services') }}" class="text-xs font-bold text-white/50 hover:text-primary transition-colors">Laptop Service</a>
                        <a href="{{ route('infrastructure') }}" class="text-xs font-bold text-white/50 hover:text-primary transition-colors">Infrastructure</a>
                    </div>
                </div>
                <a href="{{ route('contact') }}" class="mobile-nav-link text-xl font-bold text-white bg-primary py-4 px-6 rounded-3xl text-center hover:shadow-glass transition-all mt-6">Get Consultation</a>
            </div>
        </div>
    </div>

    {{ $slot }}

    <!-- Footer -->
    <footer id="contact" class="bg-[#05050A] text-white/50 pt-20 pb-10 border-t border-white/5 relative overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[1px] bg-gradient-to-r from-transparent via-primary/50 to-transparent"></div>
        <div class="container mx-auto px-6 lg:px-12 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-20">
                <div class="lg:col-span-1">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 mb-8 group">
                        <img src="{{ asset('images/logo_white.PNG') }}" alt="SRI UNIC TECHNOLOGIES Logo" class="h-10 w-auto object-contain transition-transform group-hover:scale-110">
                    </a>
                    <p class="text-sm leading-relaxed mb-8 font-medium">Providing the best laptops, computers, and IT services for your business. From buying new systems to smart AI tools, we help your business succeed.</p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6 font-heading text-lg">Quick Links</h4>
                    <ul class="space-y-4 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-primary transition-colors">About</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-primary transition-colors">Services</a></li>
                        <li><a href="{{ route('technologies') }}" class="hover:text-primary transition-colors">Technologies</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6 font-heading text-lg">Services</h4>
                    <ul class="space-y-4 text-sm">
                        <li><a href="{{ route('solutions') }}" class="hover:text-primary transition-colors">IT Solutions</a></li>
                        <li><a href="{{ route('laptop-sales') }}" class="hover:text-primary transition-colors">Laptop Sales</a></li>
                        <li><a href="{{ route('laptop-services') }}" class="hover:text-primary transition-colors">Laptop Repairs</a></li>
                        <li><a href="{{ route('infrastructure') }}" class="hover:text-primary transition-colors">Infrastructure</a></li>
                        <li><a href="{{ route('accessories') }}" class="hover:text-primary transition-colors">Accessories</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6 font-heading text-lg">Contact Details</h4>
                    <ul class="space-y-6 text-sm">
                        <li class="flex items-start gap-4 group/item">
                            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary group-hover/item:bg-primary group-hover/item:text-white transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase font-black tracking-widest text-white/30 mb-1">Email</span>
                                <a href="mailto:unictechfix@gmail.com" class="text-white font-bold hover:text-primary transition-colors">unictechfix@gmail.com</a>
                            </div>
                        </li>
                        <li class="flex items-start gap-4 group/item">
                            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary group-hover/item:bg-primary group-hover/item:text-white transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase font-black tracking-widest text-white/30 mb-1">Phone</span>
                                <a href="tel:+919962942889" class="text-white font-bold hover:text-primary transition-colors text-lg">+91 99629 42889</a>
                            </div>
                        </li>
                        <li class="flex items-start gap-4 group/item">
                            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary group-hover/item:bg-primary group-hover/item:text-white transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase font-black tracking-widest text-white/30 mb-1">Office</span>
                                <span class="text-white font-medium leading-relaxed">236/201, Jayalakshmi Complex,<br/>Swarnapuri, Salem - 636 004.</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Social Media Section -->
            <div class="flex flex-wrap items-center gap-6 py-10 border-t border-white/5">
                <span class="text-[10px] uppercase tracking-[0.3em] font-black text-white/30">Follow Us</span>
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary transition-all group">
                        <svg class="w-5 h-5 text-white/40 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary transition-all group">
                        <svg class="w-5 h-5 text-white/40 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.84 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary transition-all group">
                        <svg class="w-5 h-5 text-white/40 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0c-3.259 0-3.668.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.947.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.947-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838a6.162 6.162 0 10.001 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                </div>
            </div>

            <div class="border-t border-white/5 pt-10 flex flex-col md:flex-row justify-between items-center text-[10px] uppercase tracking-widest font-black">
                <p>&copy; 2026 SRI UNIC TECHNOLOGIES. All rights reserved.</p>
                <div class="flex space-x-4 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Action Buttons -->
    <div class="fixed bottom-8 right-8 z-[100] flex flex-col gap-4">
        <!-- WhatsApp -->
        <a href="https://wa.me/919962942889" target="_blank" class="w-14 h-14 bg-green-500 text-white rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform animate-bounce group relative">
            <span class="absolute right-full mr-4 px-4 py-2 bg-green-500/90 text-[10px] font-black uppercase tracking-widest rounded-xl opacity-0 group-hover:opacity-100 transition-all pointer-events-none whitespace-nowrap">Chat Now</span>
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12.011 3C17.514 3 22 7.466 22 12.98c0 2.214-0.724 4.26-1.95 5.91L21.46 22l-3.214-1.043A9.92 9.92 0 0112.011 23C6.508 23 2 18.533 2 13.02 2 7.506 6.508 3 12.011 3zM12 4.67c-4.595 0-8.33 3.734-8.33 8.33 0 1.936 0.665 3.716 1.782 5.127L4.57 20.32l2.308-0.748c1.373 1.01 3.064 1.61 4.894 1.61 4.594 0 8.33-3.734 8.33-8.33 0-4.595-3.735-8.331-8.331-8.331zM15.932 14.453c-0.217-0.108-1.284-0.634-1.481-0.706s-0.342-0.108-0.485 0.108c-0.144 0.217-0.556 0.706-0.681 0.851s-0.25 0.163-0.468 0.054c-0.217-0.108-0.916-0.338-1.745-1.076-0.645-0.575-1.079-1.285-1.206-1.503s-0.014-0.335 0.095-0.444c0.1-0.097 0.217-0.25 0.327-0.375s0.144-0.217 0.217-0.362c0.073-0.144 0.036-0.271-0.018-0.38s-0.485-1.171-0.665-1.605c-0.176-0.422-0.35-0.365-0.485-0.372s-0.271-0.007-0.413-0.007c-0.144 0-0.378 0.054-0.575 0.271s-0.758 0.742-0.758 1.808c0 1.066 0.776 2.094 0.884 2.239s1.527 2.332 3.7 3.269c0.517 0.222 0.92 0.355 1.235 0.457 0.518 0.165 0.99 0.142 1.363 0.086 0.417-0.063 1.284-0.525 1.465-1.031s0.181-0.941 0.126-1.031c-0.054-0.09-0.2-0.144-0.417-0.253z"></path></svg>
        </a>
        <!-- Call -->
        <a href="tel:+919962942889" class="w-14 h-14 bg-primary text-white rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform group relative">
            <span class="absolute right-full mr-4 px-4 py-2 bg-primary/90 text-[10px] font-black uppercase tracking-widest rounded-xl opacity-0 group-hover:opacity-100 transition-all pointer-events-none whitespace-nowrap">Call Support</span>
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
        </a>
    </div>

    @livewireScripts
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
