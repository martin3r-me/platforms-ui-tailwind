{{--
    nx-comment-marker — dezenter Inline-Marker pro Block, um zu kommentieren.
    Ohne Kommentare: Geist-Button, erscheint beim Hover der Zeile (Eltern braucht `group`).
    Mit Kommentaren: dauerhaft sichtbar, Warnton + Zähler.

    <div class="group">
        … Block …
        <x-nx-comment-marker :count="$n" wire:click="commentOn('…')" />
    </div>

      count : Anzahl offener Kommentare (0 -> Geist-Zustand)
--}}
@props(['count' => 0])

<button type="button" {{ $attributes->class([
    'inline-flex items-center gap-1 rounded-[6px] px-1.5 py-1 text-xs transition-colors',
    'text-[color:var(--nx-faint)] opacity-0 hover:bg-[color:var(--nx-hover)] hover:text-[color:var(--nx-muted)] focus:opacity-100 group-hover:opacity-100' => ! $count,
    'bg-[rgba(232,89,12,.08)] text-[color:var(--nx-warning)] hover:bg-[rgba(232,89,12,.14)]' => (bool) $count,
]) }} title="Kommentieren">
    @svg('heroicon-o-chat-bubble-left-right', 'w-4 h-4')
    @if($count)<span class="tabular-nums font-medium">{{ $count }}</span>@endif
</button>
