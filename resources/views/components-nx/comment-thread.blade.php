{{--
    nx-comment-thread — Karte für einen Kommentar-Thread: optionales Anker-Zitat,
    Erledigt-Zustand, Aeusserungen (Default-Slot) und ein Fuss (footer-Slot) fuer
    den Antwort-Composer. actions-Slot = Aktionen oben rechts (Erledigt/Oeffnen).
    Aeusserungen werden als nx-comment im Default-Slot komponiert.

      quote    : Anker-Textausschnitt (leer -> dokumentweit, kein Zitat)
      resolved : true -> gestrichelter Rahmen, gedaempft
--}}
@props([
    'quote' => null,
    'resolved' => false,
])

<div {{ $attributes->class([
    'rounded-[8px] border p-3 transition-colors',
    'border-[color:var(--nx-line)] bg-[color:var(--nx-surface)]' => ! $resolved,
    'border-dashed border-[color:var(--nx-line)] bg-transparent' => (bool) $resolved,
]) }}>
    @if($quote || isset($actions) || $resolved)
        <div class="mb-2 flex items-start justify-between gap-2">
            <div class="min-w-0 flex-1">
                @if($quote)
                    <div class="rounded-[4px] border-l-2 border-[color:var(--nx-warning)] bg-[rgba(232,89,12,.06)] px-2 py-1 text-xs italic text-[color:var(--nx-muted)]">
                        „{{ $quote }}"
                    </div>
                @elseif($resolved)
                    <span class="text-[11px] font-medium uppercase tracking-wide text-[color:var(--nx-faint)]">Erledigt</span>
                @endif
            </div>
            @isset($actions)
                <div class="flex shrink-0 items-center gap-1">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    <div class="space-y-3 {{ $resolved ? 'opacity-70' : '' }}">{{ $slot }}</div>

    @isset($footer)
        <div class="mt-3">{{ $footer }}</div>
    @endisset
</div>
