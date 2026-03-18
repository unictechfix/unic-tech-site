<x-app-layout>
    <x-slot name="title">
        Business Solutions | SRI UNIC TECHNOLOGIES
    </x-slot>

    <main class="pt-40 pb-24 relative overflow-hidden bg-grid">
        <div class="fixed inset-0 z-0 pointer-events-none bg-dots opacity-20"></div>
        <!-- Background Elements -->
        <div class="absolute top-0 right-0 w-[50rem] h-[50rem] bg-primary/5 rounded-full blur-[120px] -z-10 translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[40rem] h-[40rem] bg-gradientEnd/5 rounded-full blur-[100px] -z-10 -translate-x-1/2 translate-y-1/2"></div>

        <section class="container mx-auto px-6 lg:px-12 relative z-10">
            <div class="text-center mb-24 reveal-element active">
                <div class="tech-line opacity-10 mb-8"></div>
                <h2 class="section-subtitle justify-center">Business Solutions</h2>
                <h1 class="text-4xl lg:text-6xl font-heading font-extrabold mb-8 tracking-tighter text-white">Solutions Built for <br/><span class="text-primary italic">Your Business</span></h1>
                <p class="text-lg text-white/60 max-w-4xl mx-auto leading-relaxed font-medium">We provide easy and reliable IT solutions that automate your daily work and help your business grow smoothly.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-12">
                @php
                    $enterpriseSolutions = [
                        [
                            'title' => 'Websites & Web Apps',
                            'desc' => 'We build fast and beautiful websites that help you get more customers and grow online.',
                            'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>',
                            'features' => ['Custom Design', 'Fast Loading', 'Mobile Friendly'],
                            'cta' => 'Start Your Website',
                            'link' => '#contact'
                        ],
                        [
                            'title' => 'Smart AI Chatbots',
                            'desc' => 'Smart chatbots that answer customer questions and help you sell products 24 hours a day, 7 days a week.',
                            'icon' => '<span class="font-black">AI</span>',
                            'features' => ['24/7 Support', 'Smart Answers', 'Easy Integration'],
                            'cta' => 'See Chatbot Demo',
                            'link' => '#contact'
                        ],
                        [
                            'title' => 'Easy Reports',
                            'desc' => 'Simple dashboards and reports that help you easily understand your business data and sales.',
                            'icon' => '<span class="font-black">BI</span>',
                            'features' => ['Live Dashboards', 'Sales Reports', 'Easy to Read'],
                            'cta' => 'View Reports',
                            'link' => '#contact'
                        ],
                        [
                            'title' => 'Software Linking',
                            'desc' => 'We connect all your different software tools together so they work smoothly as one system.',
                            'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>',
                            'features' => ['Smooth Connections', 'Safe & Secure', 'Automatic Sync'],
                            'cta' => 'Link Your Software',
                            'link' => '#contact'
                        ],
                        [
                            'title' => 'Task Automation',
                            'desc' => 'We automate boring, repetitive tasks so your team can save time and focus on important work.',
                            'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>',
                            'features' => ['Save Time', 'Fewer Mistakes', 'Easy Daily Work'],
                            'cta' => 'Automate Tasks',
                            'link' => '#contact'
                        ],
                        [
                            'title' => 'Cloud Servers',
                            'desc' => 'We set up fast and secure cloud servers so your website and apps never go offline.',
                            'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>',
                            'features' => ['Always Online', 'Secure Storage', 'Fast Speeds'],
                            'cta' => 'Get Cloud Hosting',
                            'link' => '#contact'
                        ]
                    ];
                @endphp

                @foreach($enterpriseSolutions as $sol)
                    <x-service-card :service="$sol" />
                @endforeach
            </div>

            <x-cta-section 
                title="Building the future, <br/><span class='text-primary italic'>one simple step at a time.</span>"
                subtitle="Whether you are a small startup or a large company, we give you the tools you need to grow easily."
                ctaText="Get a Free Quote"
                ctaLink="#contact"
            />
        </section>
    </main>
</x-app-layout>
