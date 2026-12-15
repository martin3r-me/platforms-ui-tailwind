{{--
    nx-comment-box — Composer für neuen Kommentar oder Antwort.
    Durchgereichte Attribute (z. B. wire:model) landen am <textarea>.

    <x-nx-comment-box wire:model="newComment" placeholder="Kommentar …">
        <x-slot name="context">Zum ganzen Dokument</x-slot>
        <x-slot name="actions"><x-nx-button size="sm" wire:click="addComment">Kommentieren</x-nx-button></x-slot>
    </x-nx-comment-box>

      placeholder : Platzhaltertext
      rows        : Zeilen (default 2)
--}}
@props([
    'placeholder' => 'Kommentar …',
    'rows' => 2,
])

<div class="space-y-2">
    @isset($context)
        <div class="text-xs text-[color:var(--nx-faint)]">{{ $context }}</div>
    @endisset
    <textarea
        {{ $attributes->merge(['rows' => $rows, 'placeholder' => $placeholder]) }}
        style="font-family:var(--nx-font)"
        class="w-full resize-none rounded-[6px] border border-[color:var(--nx-line)] bg-[color:var(--nx-bg)] p-2 text-sm leading-relaxed text-[color:var(--nx-text)] placeholder:text-[color:var(--nx-faint)] transition-colors focus:border-[color:var(--nx-accent)] focus:outline-none focus:ring-0"></textarea>
    @isset($actions)
        <div class="flex items-center justify-end gap-2">{{ $actions }}</div>
    @endisset
</div>
