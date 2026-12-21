{{-- Icône selon le nom de la spécialité (avec ou sans accents) --}}
@php $s = \Illuminate\Support\Str::slug($nom ?? ''); @endphp
<span class="spec-icon" title="{{ $nom }}">
<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
@if(str_contains($s, 'cardio'))
    <path d="M12 20S3.5 15 3.5 9.2A4.4 4.4 0 0112 7a4.400 4.400 0 018.500 2.200C20.500 15 12 20 12 20z"/><path d="M5 12h4l1.500-2.500 2.500 5 1.500-2.500H19"/>
@elseif(str_contains($s, 'dermato'))
    <path d="M12 3.500S6 10 6 14.500a6 6 0 0012 0C18 10 12 3.500 12 3.500z"/><path d="M9.500 15h.01M13 17h.01M13.500 13h.01"/>
@elseif(str_contains($s, 'pediatr'))
    <circle cx="12" cy="13" r="7.500"/><path d="M12 5.500c0-2 1.500-3 3-2.500M9.500 12h.01M14.500 12h.01M9.500 16c1.500 1.300 3.500 1.300 5 0"/>
@elseif(str_contains($s, 'ophtalm'))
    <path d="M3 12s3.500-6 9-6 9 6 9 6-3.500 6-9 6-9-6-9-6z"/><circle cx="12" cy="12" r="2.800"/>
@elseif(str_contains($s, 'dent'))
    <path d="M12 6.500C10.500 5.500 9.500 4 7.500 4S4.500 6 4.500 8.500c0 2 1 3 1.500 5s.5 6.500 2.500 6.500 1.500-5 3.500-5 1.500 5 3.500 5 2-4.500 2.500-6.500 1.500-3 1.500-5C19.500 6 18.500 4 16.500 4s-3 1.500-4.500 2.500z"/>
@elseif(str_contains($s, 'gyneco'))
    <circle cx="12" cy="8.500" r="5"/><path d="M12 13.500V21M9 18h6"/>
@elseif(str_contains($s, 'neuro'))
    <path d="M12 5a3 3 0 00-5.500 1.500A3.500 3.500 0 005 12.500 3.500 3.500 0 008 18a2.500 2.500 0 004 0V5zM12 5a3 3 0 015.500 1.500 3.500 3.500 0 011.500 6 3.500 3.500 0 01-3 5.500 2.500 2.500 0 01-4 0"/>
@elseif(str_contains($s, 'orthop') || str_contains($s, 'rhumato'))
    <path d="M8.500 15.500l7-7a2.500 2.500 0 113-3 2.500 2.500 0 11-3 3M8.500 15.500a2.500 2.500 0 10-3 3 2.500 2.500 0 103-3"/>
@elseif(str_contains($s, 'pneumo'))
    <path d="M12 4v8M12 10l-3 3M12 10l3 3"/><path d="M9 7C6 8 4 13 4 17c0 3 5 3 5 0V7zM15 7c3 1 5 6 5 10 0 3-5 3-5 0V7z"/>
@elseif($s === 'orl' || str_contains($s, 'oto'))
    <path d="M7 9a5 5 0 0110 0c0 3-3 3.500-3 6.500a3.500 3.500 0 01-6.500 1.800"/><path d="M10 9a2 2 0 014 0c0 1.500-2 1.500-2 3"/>
@else
    <path d="M9.500 4h5v5.500H20v5h-5.500V20h-5v-5.500H4v-5h5.500z"/>
@endif
</svg>
</span>
