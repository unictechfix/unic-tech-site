@props(['project', 'index' => 0])

<div class="group {{ $index % 2 == 0 ? 'reveal-left' : 'reveal-right' }}">
    <div class="relative rounded-[2rem] lg:rounded-[2.5rem] overflow-hidden shadow-glass bg-white/5 border border-white/10 aspect-video mb-8">
        <img src="{{ asset('images/' . $project['img']) }}" alt="{{ $project['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 opacity-60">
        <div class="absolute inset-0 bg-gradient-to-t from-dark/90 via-dark/40 to-transparent flex flex-col justify-end p-8 lg:p-12 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
             <div class="px-3 py-1 bg-primary rounded-full text-[10px] font-bold text-white uppercase tracking-widest inline-block w-fit mb-4">{{ $project['cat'] }}</div>
             <h4 class="text-xl lg:text-2xl font-bold text-white mb-2 tracking-tight">{{ $project['title'] }}</h4>
        </div>
    </div>
    <div class="px-4">
        <div class="text-primary font-bold text-xs uppercase tracking-widest mb-3">{{ $project['cat'] }}</div>
        <h4 class="text-xl lg:text-2xl font-bold text-white mb-4 tracking-tight group-hover:text-primary transition-colors">{{ $project['title'] }}</h4>
        <p class="text-white/40 leading-relaxed font-medium text-sm lg:text-base">{{ $project['desc'] }}</p>
    </div>
</div>
