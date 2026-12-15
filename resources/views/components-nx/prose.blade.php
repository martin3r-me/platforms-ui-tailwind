{{--
    nx-prose — Typografie-Wrapper für Rich-Text/HTML.

    Legt den .nx-prose-Kontext (Styling in ui-styles) um beliebiges HTML —
    z. B. Str::markdown()-Output oder inline_html aus dem Core-ContentParser.
    Für strukturierte Block-Listen stattdessen <x-nx-content> nutzen.

    <x-nx-prose>{!! $html !!}</x-nx-prose>

    read : true -> Lese-/Schreibfläche (.nx-read): Serifen-Schrift, größere
           Lesetypografie für ganze Dokumente (Notizen, Angebote, Artikel).
           Ohne read bleibt es die kompakte Panel-Typografie (.nx-prose).

    <x-nx-prose read>{!! $html !!}</x-nx-prose>
--}}
@props([
    'read' => false,
])

<div {{ $attributes->class([
    'nx-prose text-[color:var(--nx-text)]' => ! $read,
    'nx-read' => (bool) $read,
]) }}>{{ $slot }}</div>
