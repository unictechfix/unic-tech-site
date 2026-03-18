@props(['title', 'subtitle', 'ctaText', 'ctaLink', 'className' => ''])

<div class="mt-40 text-center {{ $className }}">
    <div class="glass-panel p-16 rounded-[4rem] border-white/10 max-w-4xl mx-auto reveal-element active leading-tight">
        <h3 class="text-3xl lg:text-4xl font-black text-white mb-8 tracking-tightest">
            {!! $title !!}
        </h3>
        <p class="text-white/40 text-lg lg:text-xl mb-12 max-w-2xl mx-auto leading-relaxed">
            {{ $subtitle }}
        </p>
        <a href="{{ $ctaLink }}" class="btn-primary">
            {{ $ctaText }}
        </a>
    </div>
</div>
