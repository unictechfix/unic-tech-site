@props(['product'])

<div class="group reveal-element active">
    <div class="glass-panel p-4 lg:p-6 rounded-[2rem] lg:rounded-[3rem] border-white/10 hover:border-primary/50 transition-all duration-500 flex flex-col h-full">
        <!-- Image Section -->
        <div class="relative rounded-[1.5rem] lg:rounded-[2.5rem] overflow-hidden aspect-video mb-6 bg-white/5">
            @if(isset($product['warranty']))
                <div class="absolute top-4 left-4 z-20 px-4 py-1.5 bg-primary/90 backdrop-blur-md rounded-full text-[10px] font-black uppercase tracking-widest text-white border border-white/20">
                    {{ $product['warranty'] }}
                </div>
            @endif
            
            @if(isset($product['condition']))
                <div class="absolute top-4 right-4 z-20 px-4 py-1.5 bg-green-500/90 backdrop-blur-md rounded-full text-[10px] font-black uppercase tracking-widest text-white border border-white/20">
                    {{ $product['condition'] }}
                </div>
            @endif

            <img src="{{ asset('images/laptops/' . $product['img']) }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 opacity-80 group-hover:opacity-100">
        </div>

        <!-- Content Section -->
        <div class="px-4 flex-grow">
            <h3 class="text-xl lg:text-2xl font-bold text-white mb-4 tracking-tight group-hover:text-primary transition-colors leading-tight">
                {{ $product['name'] }}
            </h3>
            
            <div class="grid grid-cols-2 gap-y-3 mb-6">
                <div class="flex items-center gap-2 text-white/40 text-[10px] lg:text-xs font-medium">
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 2v20M2 12h20" stroke-width="2" stroke-linecap="round"/></svg>
                    {{ $product['processor'] }}
                </div>
                <div class="flex items-center gap-2 text-white/40 text-[10px] lg:text-xs font-medium">
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 7h16M4 11h16M4 15h16" stroke-width="2" stroke-linecap="round"/></svg>
                    {{ $product['ram'] }} RAM
                </div>
                <div class="flex items-center gap-2 text-white/40 text-[10px] lg:text-xs font-medium">
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 20h16a2 2 0 002-2V8a2 2 0 00-2-2h-7.93a2 2 0 01-1.66-.9l-.82-1.2A2 2 0 007.93 3H4a2 2 0 00-2 2v13a2 2 0 002 2z" stroke-width="2" stroke-linecap="round"/></svg>
                    {{ $product['storage'] }}
                </div>
                <div class="flex items-center gap-2 text-white/40 text-[10px] lg:text-xs font-medium">
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    {{ $product['display'] }}
                </div>
                @if(isset($product['graphics']))
                <div class="flex items-center gap-2 text-white/40 text-[10px] lg:text-xs font-medium col-span-2 mt-2 pt-2 border-t border-white/5">
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18ZM12 8l4 4-4 4M8 12h8"/></svg>
                    <span class="text-primary font-bold">GPU:</span> {{ $product['graphics'] }}
                </div>
                @endif
            </div>

            @if(isset($product['gifts']))
                <div class="mb-6 p-3 rounded-2xl bg-white/5 border border-white/5">
                    <span class="text-[10px] font-black text-primary uppercase tracking-widest block mb-2">Free Gifts Included:</span>
                    <p class="text-[11px] text-white/50 leading-relaxed">{{ implode(', ', $product['gifts']) }}</p>
                </div>
            @endif

            <div class="flex items-end justify-between mt-auto pt-6 border-t border-white/5">
                <div>
                    <span class="text-white/30 text-[10px] uppercase font-bold tracking-widest block mb-1">Starting from</span>
                    <span class="text-xl lg:text-2xl font-black text-white">₹{{ number_format($product['price']) }}</span>
                </div>
                <a href="https://wa.me/919962942889?text=Hello%20I%20am%20interested%20in%20{{ urlencode($product['name']) }}" target="_blank" class="w-12 h-12 bg-primary/10 text-primary rounded-2xl flex items-center justify-center hover:bg-primary hover:text-white transition-all group-hover:scale-110">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12.011 3C17.514 3 22 7.466 22 12.98c0 2.214-0.724 4.26-1.95 5.91L21.46 22l-3.214-1.043A9.92 9.92 0 0112.011 23C6.508 23 2 18.533 2 13.02 2 7.506 6.508 3 12.011 3zM12 4.67c-4.595 0-8.33 3.734-8.33 8.33 0 1.936 0.665 3.716 1.782 5.127L4.57 20.32l2.308-0.748c1.373 1.01 3.064 1.61 4.894 1.61 4.594 0 8.33-3.734 8.33-8.33 0-4.595-3.735-8.331-8.331-8.331zM15.932 14.453c-0.217-0.108-1.284-0.634-1.481-0.706s-0.342-0.108-0.485 0.108c-0.144 0.217-0.556 0.706-0.681 0.851s-0.25 0.163-0.468 0.054c-0.217-0.108-0.916-0.338-1.745-1.076-0.645-0.575-1.079-1.285-1.206-1.503s-0.014-0.335 0.095-0.444c0.1-0.097 0.217-0.25 0.327-0.375s0.144-0.217 0.217-0.362c0.073-0.144 0.036-0.271-0.018-0.38s-0.485-1.171-0.665-1.605c-0.176-0.422-0.35-0.365-0.485-0.372s-0.271-0.007-0.413-0.007c-0.144 0-0.378 0.054-0.575 0.271s-0.758 0.742-0.758 1.808c0 1.066 0.776 2.094 0.884 2.239s1.527 2.332 3.7 3.269c0.517 0.222 0.92 0.355 1.235 0.457 0.518 0.165 0.99 0.142 1.363 0.086 0.417-0.063 1.284-0.525 1.465-1.031s0.181-0.941 0.126-1.031c-0.054-0.09-0.2-0.144-0.417-0.253z"></path></svg>
                </a>
            </div>
        </div>
    </div>
</div>
