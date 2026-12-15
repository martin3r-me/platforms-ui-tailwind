{{--
    ui-page-list — Master-Spalte für Master-Detail-Seiten (Notizliste links,
    Detail/Editor rechts). Kommt als ERSTES Kind in den Content-Slot von
    <x-ui-page>, gefolgt vom <x-ui-page-container> (Detail). Feste Breite,
    eigener Scroll, Hairline zur Detailseite.

    <x-ui-page>
        <x-slot name="navbar"> … </x-slot>
        <x-slot name="actionbar"> … </x-slot>

        <x-ui-page-list>
            <x-slot name="header"> … Suche / Titel / „Neu“ … </x-slot>
            @foreach($docs as $d) <x-nx-note-item … /> @endforeach
        </x-ui-page-list>

        <x-ui-page-container> … Editor/Detail … </x-ui-page-container>
    </x-ui-page>

      width  : Tailwind-Breite der Spalte (Default w-80 = 320px)
      header : fixer Kopf (Suche/Filter/„Neu“), bleibt beim Scrollen stehen
--}}
@props([
    'width' => 'w-80',
])

<aside class="flex {{ $width }} max-w-[82vw] shrink-0 min-h-0 flex-col border-r border-[color:var(--nx-line)] bg-[color:var(--nx-surface)]">
    @isset($header)
        <div class="shrink-0 border-b border-[color:var(--nx-line)] px-4 py-3">
            {{ $header }}
        </div>
    @endisset
    <div class="flex-1 min-h-0 overflow-y-auto">
        {{ $slot }}
    </div>
</aside>
