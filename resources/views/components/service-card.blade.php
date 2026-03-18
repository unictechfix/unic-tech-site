@props(['service'])

<div class="glass-panel p-10 rounded-[3rem] border-white/10 hover:border-primary/50 transition-all group reveal-element active">
    <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary mb-8 group-hover:scale-110 transition-transform">
        {!! $service['icon'] !!}
    </div>
    <h3 class="text-2xl lg:text-3xl font-bold mb-6 text-white tracking-tight group-hover:text-primary transition-colors">
        {{ $service['title'] }}
    </h3>
    <p class="text-white/40 text-lg mb-8 leading-relaxed">
        {{ $service['desc'] }}
    </p>
    @if(isset($service['features']))
    <ul class="space-y-4 text-white/50">
        @foreach($service['features'] as $feature)
        <li class="flex items-center gap-3 font-medium">
            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div> 
            {{ $feature }}
        </li>
        @endforeach
    </ul>
    @endif
    
    @if(isset($service['cta']))
    <div class="mt-8 pt-8 border-t border-white/5">
        <a href="{{ $service['link'] ?? '#' }}" class="text-primary font-bold inline-flex items-center gap-2 group/link">
            {{ $service['cta'] }}
            <svg class="w-4 h-4 transform group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
        </a>
    </div>
    @endif
</div>
