{{--
    nx-note-item — eine Zeile der „Notizliste“ (Master-Spalte): Titel · 2-Zeilen-
    Vorschau · Meta mit Status-Punkt · Tags. Für Dokument-/Notiz-/Datensatz-
    Listen, bei denen die Vorschau zählt (reicher als x-nx-list-item).
    Gehört in eine <x-ui-page-list> oder einen Container mit Hairline-Trennern.

    <x-nx-note-item :href="route(...)" :active="$id === $current"
                    title="Angebot Sommerfest" status="draft"
                    preview="Kulinarisches Konzept für 180 Gäste …"
                    meta="Entwurf · vor 2 Std">
        <x-slot name="tags"><x-nx-tag tone="teal">catering</x-nx-tag></x-slot>
    </x-nx-note-item>

      title   : Haupttext (einzeilig, truncatet)
      preview : gedämpfte Vorschau (max. 2 Zeilen)
      meta    : kleine Meta-Zeile (Datum/Status-Text)
      status  : draft | done | archived | null  -> führender Punkt in der Meta-Zeile
      href    : rendert <a> mit wire:navigate
      active  : hebt die Zeile hervor (warmer Grund + Akzentstreifen links)
      tags    : Slot rechts in der Meta-Zeile (x-nx-tag …)
--}}
@props([
    'title' => null,
    'preview' => null,
    'meta' => null,
    'status' => null,
    'href' => null,
    'active' => false,
])

@php
    $tag = $href ? 'a' : 'div';
    $dotColor = match ($status) {
        'draft'    => 'var(--nx-warning)',
        'done'     => 'var(--nx-success)',
        'archived' => 'var(--nx-faint)',
        default    => null,
    };
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" wire:navigate @endif
    {{ $attributes->class([
        'relative block w-full text-left px-4 py-3 border-b border-[color:var(--nx-line)] transition-colors',
        'hover:bg-[color:var(--nx-hover)]' => ! $active,
        'bg-[color:var(--nx-accent-soft)]' => (bool) $active,
    ]) }}>
    @if($active)
        <span class="absolute left-0 top-0 bottom-0 w-[3px]" style="background:var(--nx-warning)"></span>
    @endif

    @if($title)
        <div class="truncate text-sm font-semibold text-[color:var(--nx-text)]">{{ $title }}</div>
    @endif
    @if($preview)
        <div class="mt-0.5 overflow-hidden text-xs leading-[1.45] text-[color:var(--nx-muted)] [display:-webkit-box] [-webkit-line-clamp:2] [-webkit-box-orient:vertical]">{{ $preview }}</div>
    @endif

    @if($meta || isset($tags))
        <div class="mt-2 flex items-center gap-2 text-[11px] text-[color:var(--nx-faint)]">
            @if($dotColor)
                <span class="h-[7px] w-[7px] shrink-0 rounded-full" style="background:{{ $dotColor }}"></span>
            @endif
            @if($meta)<span class="truncate">{{ $meta }}</span>@endif
            @isset($tags)
                <span class="ml-auto flex shrink-0 items-center gap-1">{{ $tags }}</span>
            @endisset
        </div>
    @endif
</{{ $tag }}>
