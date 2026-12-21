{{-- Icônes générales : @include('partials.icon', ['name' => 'calendar']) --}}
<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
@switch($name)
    @case('user') <circle cx="12" cy="8" r="4"/><path d="M5 20c0-4 3-6 7-6s7 2 7 6"/> @break
    @case('home') <path d="M4 11l8-7 8 7"/><path d="M6 10v10h12V10"/> @break
    @case('calendar') <rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M8 3v4M16 3v4"/> @break
    @case('plus') <path d="M12 5v14M5 12h14"/> @break
    @case('users') <circle cx="9" cy="8" r="3.5"/><path d="M3 20c0-3.5 2.700-5.500 6-5.500s6 2 6 5.500"/><path d="M16 5a3.500 3.500 0 010 6.500M18 15c2 .8 3 2.500 3 5"/> @break
    @case('grid') <rect x="4" y="4" width="7" height="7" rx="1"/><rect x="13" y="4" width="7" height="7" rx="1"/><rect x="4" y="13" width="7" height="7" rx="1"/><rect x="13" y="13" width="7" height="7" rx="1"/> @break
    @case('clock') <circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/> @break
    @case('list') <path d="M9 6h11M9 12h11M9 18h11M4 6h1M4 12h1M4 18h1"/> @break
    @case('phone') <path d="M6 4h3l1.500 4-2 1.500a11 11 0 006 6l1.500-2 4 1.500v3a2 2 0 01-2 2A15 15 0 014 6a2 2 0 012-2z"/> @break
    @case('mail') <rect x="3" y="6" width="18" height="12" rx="2"/><path d="M4 8l8 5 8-5"/> @break
    @case('pin') <path d="M12 21s-6-5.500-6-10.500a6 6 0 0112 0C18 15.500 12 21 12 21z"/><circle cx="12" cy="10.500" r="2"/> @break
    @case('check') <path d="M5 13l4 4L19 7"/> @break
    @case('x') <path d="M6 6l12 12M18 6L6 18"/> @break
    @case('edit') <path d="M5 19h4L19 9l-4-4L5 15v4z"/><path d="M13 7l4 4"/> @break
    @case('trash') <path d="M5 7h14M10 7V4h4v3M7 7l1 13h8l1-13"/> @break
@endswitch
</svg>
