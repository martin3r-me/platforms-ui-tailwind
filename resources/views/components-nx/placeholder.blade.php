{{--
    nx-placeholder — eleganter „offener Platzhalter“ im Dokument: eine ruhige,
    gestrichelte Karte statt einer grellen Box. Markiert eine fehlende Angabe,
    die noch eingesetzt werden muss (Agent- oder Nutzer-Aufgabe).

    <x-nx-placeholder>
        Gästezahl final bestätigen lassen
        <x-slot name="action"><x-nx-button size="sm" wire:click="…">Angabe einsetzen</x-nx-button></x-slot>
    </x-nx-placeholder>

      label : kleine Überzeile (Default „Offener Platzhalter“)
      tone  : amber (default) | sky | violet …  (Ton aus der nx-Tone-Palette)
      action: Slot rechts (Button zum Einsetzen)
--}}
@props([
    'label' => 'Offener Platzhalter',
    'tone' => 'amber',
])

@php
    $tones = ['rose','amber','emerald','teal','sky','indigo','violet','pink','slate'];
    $c = in_array($tone, $tones, true) ? 'var(--nx-tone-'.$tone.')' : 'var(--nx-warning)';
@endphp

<div {{ $attributes->class('flex items-start gap-3 rounded-[8px] border border-dashed border-[color:var(--nx-line-strong)] p-3.5 text-sm') }}
     style="background:color-mix(in srgb, {{ $c }} 5%, transparent)">
    <span class="mt-px grid h-5 w-5 shrink-0 place-items-center rounded-full" style="background:color-mix(in srgb, {{ $c }} 16%, transparent)">
        @svg('heroicon-o-exclamation-circle', 'h-3.5 w-3.5', ['style' => 'color:'.$c])
    </span>
    <div class="min-w-0 flex-1">
        @if($label)
            <div class="text-[11px] font-semibold uppercase tracking-[.06em]" style="color:{{ $c }}">{{ $label }}</div>
        @endif
        <div class="mt-0.5 text-[color:var(--nx-muted)]">{{ $slot }}</div>
    </div>
    @isset($action)
        <div class="shrink-0 self-center">{{ $action }}</div>
    @endisset
</div>
