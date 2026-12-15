{{--
    nx-tag — kleiner Tag-/Label-Chip. Trägt optional einen Ton-Punkt aus der
    nx-Tone-Palette (Bedeutung liegt beim Nutzer). Für freie Schlagworte an
    Notizen/Datensätzen; für Status lieber x-nx-badge.

    <x-nx-tag tone="teal">catering</x-nx-tag>
    <x-nx-tag :href="route(...)">kunde</x-nx-tag>

      tone : rose|amber|emerald|teal|sky|indigo|violet|pink|slate | null (ohne Punkt)
      href : rendert <a>
--}}
@props([
    'tone' => null,
    'href' => null,
])

@php
    $tones = ['rose','amber','emerald','teal','sky','indigo','violet','pink','slate'];
    $dot = in_array($tone, $tones, true) ? 'var(--nx-tone-'.$tone.')' : null;
    $tag = $href ? 'a' : 'span';
    $base = [
        'inline-flex items-center gap-1 rounded-full border border-[color:var(--nx-line)] bg-[color:var(--nx-bg)] px-2 py-0.5 text-[10.5px] text-[color:var(--nx-muted)]',
        'transition-colors hover:border-[color:var(--nx-line-strong)] hover:text-[color:var(--nx-text)]' => (bool) $href,
    ];
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" wire:navigate @endif {{ $attributes->class($base) }}>
    @if($dot)<span class="h-[7px] w-[7px] shrink-0 rounded-full" style="background:{{ $dot }}"></span>@endif
    {{ $slot }}
</{{ $tag }}>
