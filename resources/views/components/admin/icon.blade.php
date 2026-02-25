@props(['name'])

<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    @if($name === 'home')
    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2h-4" />
    @elseif($name === 'shopping-cart')
    <path d="M3 3h2l.4 2M7 13h10l4-8H5.4" />
    @elseif($name === 'cube')
    <path d="M12 2l9 5-9 5-9-5 9-5z" />
    @elseif($name === 'users')
    <path d="M17 21v-2a4 4 0 0 0-4-4H5" />
    @elseif($name === 'chart-bar')
    <path d="M3 3v18h18" />
    @elseif($name === 'cog')
    <path d="M12 15.5a3.5 3.5 0 1 0 0-7" />
    @endif
</svg>