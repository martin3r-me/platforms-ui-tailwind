{{--
    nx-comment — eine einzelne Äußerung (Thread-Start oder Antwort).
    Avatar + Autor + Zeit, darunter der Text.

    <x-nx-comment author="Martin" src="…" time="vor 2 Std" meta="Version 3">Text …</x-nx-comment>
    <x-nx-comment author="…" time="…" reply>Antworttext</x-nx-comment>   {{-- eingerückt --}}

      author : Anzeigename (Fallback „Unbekannt")
      src    : Avatar-URL (leer -> Initiale)
      time   : relativer/absoluter Zeitstempel
      meta   : optionaler Zusatz (z. B. Version)
      reply  : true -> eingerückt mit linker Hairline
--}}
@props([
    'author' => null,
    'src' => null,
    'time' => null,
    'meta' => null,
    'reply' => false,
])

<div {{ $attributes->class([
    'flex gap-2.5',
    'border-l border-[color:var(--nx-line)] pl-3' => (bool) $reply,
]) }}>
    <x-nx-avatar :name="$author" :src="$src" size="sm" class="mt-0.5 shrink-0" />
    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-baseline gap-x-1.5 text-xs">
            <span class="font-semibold text-[color:var(--nx-text)]">{{ $author ?? 'Unbekannt' }}</span>
            @if($time)<span class="text-[color:var(--nx-faint)]">{{ $time }}</span>@endif
            @if($meta)<span class="text-[color:var(--nx-faint)]">· {{ $meta }}</span>@endif
        </div>
        <div class="mt-0.5 whitespace-pre-line break-words text-sm leading-relaxed text-[color:var(--nx-text)]">{{ $slot }}</div>
    </div>
</div>
