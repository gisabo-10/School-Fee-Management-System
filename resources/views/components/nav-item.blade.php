@props(['href', 'active' => false, 'icon', 'label', 'badge' => null])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 ' . ($active ? 'active bg-indigo-500/15 text-indigo-300' : 'text-indigo-200/70 hover:text-white hover:bg-white/5')]) }}>
    <i class="fas {{ $icon }} w-5 text-center text-base {{ $active ? 'text-indigo-300' : '' }}"></i>
    <span x-show="$store.sidebar.isOpen" x-cloak class="whitespace-nowrap transition-opacity duration-200">{{ $label }}</span>
    @if($badge && $badge > 0)
        <span x-show="$store.sidebar.isOpen" x-cloak class="ml-auto px-2 py-0.5 text-[10px] font-bold bg-red-500 text-white rounded-full">{{ $badge }}</span>
    @endif
</a>
