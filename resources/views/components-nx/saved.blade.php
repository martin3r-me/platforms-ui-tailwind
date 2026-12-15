{{--
    nx-saved — dezenter Autosave-Hinweis für die Actionbar/den Seitenfuß.
    Ersetzt das sichtbare „Speichern“-Modell durch einen ruhigen Statuszeiger.

    <x-nx-saved :state="$dirty ? 'saving' : 'saved'" />

      state : saved (default) | saving | idle
      label : Text überschreiben (sonst Standard je state)
--}}
@props([
    'state' => 'saved',
    'label' => null,
])

@php
    [$glyph, $text, $spin] = match ($state) {
        'saving' => ['heroicon-o-arrow-path', $label ?? 'Speichert …', true],
        'idle'   => ['heroicon-o-cloud', $label ?? 'Autosave', false],
        default  => ['heroicon-o-check', $label ?? 'Gespeichert', false],
    };
    $color = $state === 'saved' ? 'var(--nx-success)' : 'var(--nx-faint)';
@endphp

<span {{ $attributes->class('inline-flex items-center gap-1.5 text-xs text-[color:var(--nx-faint)]') }}>
    @svg($glyph, 'h-3.5 w-3.5 '.($spin ? 'animate-spin' : ''), ['style' => 'color:'.$color])
    <span>{{ $text }}</span>
</span>
