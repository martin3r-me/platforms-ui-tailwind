{{--
    nx-block-add — ruhige Einfüge-Affordanz am Ende eines Dokuments/einer
    Block-Liste: „+ … oder / für Blöcke“. Lädt zum Weiterschreiben ein, statt
    mit einem harten Button zu unterbrechen. wire:click etc. via Attribute.

    <x-nx-block-add wire:click="addBlock" />
    <x-nx-block-add>Weiter schreiben …</x-nx-block-add>

      hint : true (default) zeigt den „/“-Tastaturhinweis
--}}
@props([
    'hint' => true,
])

<button type="button"
    {{ $attributes->class('group mt-5 flex w-full items-center gap-2.5 py-1.5 text-left text-sm text-[color:var(--nx-faint)] transition-colors hover:text-[color:var(--nx-muted)]') }}>
    <span class="grid h-[22px] w-[22px] shrink-0 place-items-center rounded-[6px] border border-[color:var(--nx-line-strong)] text-[color:var(--nx-muted)]">
        @svg('heroicon-o-plus', 'h-3.5 w-3.5')
    </span>
    <span class="min-w-0 truncate">
        @if(trim($slot ?? '') !== '')
            {{ $slot }}
        @else
            Schreiben@if($hint), oder <kbd class="rounded border border-[color:var(--nx-line)] bg-[color:var(--nx-bg)] px-1.5 text-[11px] text-[color:var(--nx-muted)]" style="font-family:var(--nx-font-mono)">/</kbd> für Blöcke@endif
        @endif
    </span>
</button>
