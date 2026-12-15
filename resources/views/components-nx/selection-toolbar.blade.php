{{--
    nx-selection-toolbar — schwebende Format-/Aktionsleiste, die erscheint, sobald
    im Editierbereich Text markiert wird (wie Bear/Medium/Notion). Positioniert
    sich über der Auswahl. Rein nx, wiederverwendbar.

    Editierbereich markieren (Standard-Selektor [data-nx-editable]):
        <div data-nx-editable contenteditable class="nx-read"> … </div>
        <x-nx-selection-toolbar />

    Buttons rufen in ihrem Scope cmd()/run() auf:
      cmd('bold'|'italic'|'underline')  -> document.execCommand (contenteditable)
      run('<name>')                     -> $dispatch('nx-format', {action, text})
                                           -> Modul kann per @nx-format.window reagieren
    Eigene Buttons via Default-Slot; sonst Standard-Set (Fett/Kursiv/Link/H2/Zitat/Kommentar).

      for : Selektor des Editierbereichs (Default [data-nx-editable])
--}}
@props([
    'for' => '[data-nx-editable]',
])

<div
    data-for="{{ $for }}"
    x-data="{
        region: null, visible: false, x: 0, y: 0, sel: '',
        init() {
            this.region = document.querySelector(this.$el.dataset.for);
            document.addEventListener('selectionchange', () => this.reposition());
            window.addEventListener('scroll', () => { if (this.visible) this.reposition(); }, true);
            window.addEventListener('resize', () => { if (this.visible) this.reposition(); });
        },
        reposition() {
            const s = window.getSelection();
            if (!this.region || !s || s.rangeCount === 0 || s.isCollapsed) { this.visible = false; return; }
            let el = s.anchorNode; if (el && el.nodeType === 3) el = el.parentNode;
            if (!el || !this.region.contains(el)) { this.visible = false; return; }
            const r = s.getRangeAt(0).getBoundingClientRect();
            if (!r || !r.width) { this.visible = false; return; }
            this.sel = s.toString();
            this.visible = true;
            this.$nextTick(() => {
                const tw = this.$el.offsetWidth, th = this.$el.offsetHeight;
                let x = r.left + r.width / 2 - tw / 2;
                x = Math.max(8, Math.min(x, window.innerWidth - tw - 8));
                let y = r.top - th - 8; if (y < 8) y = r.bottom + 8;
                this.x = x; this.y = y;
            });
        },
        cmd(c) { try { document.execCommand(c, false, null); } catch (e) {} this.reposition(); },
        run(name) { this.$dispatch('nx-format', { action: name, text: this.sel }); }
    }"
    x-show="visible"
    x-cloak
    @mousedown.prevent
    :style="`position:fixed; left:${x}px; top:${y}px; z-index:50`"
    {{ $attributes->class('flex items-center gap-0.5 rounded-[7px] bg-[color:var(--nx-text)] p-1 text-[color:var(--nx-on-accent)] shadow-[var(--nx-shadow-pop)]') }}>

    @if(trim($slot ?? '') !== '')
        {{ $slot }}
    @else
        <button type="button" @click="cmd('bold')"   title="Fett"   class="grid h-7 w-8 place-items-center rounded-[5px] font-semibold hover:bg-white/15">B</button>
        <button type="button" @click="cmd('italic')" title="Kursiv" class="grid h-7 w-8 place-items-center rounded-[5px] italic hover:bg-white/15" style="font-family:var(--nx-font-read)">i</button>
        <button type="button" @click="run('link')"   title="Link"   class="grid h-7 w-8 place-items-center rounded-[5px] hover:bg-white/15">@svg('heroicon-o-link', 'h-4 w-4')</button>
        <span class="mx-1 h-4 w-px bg-white/20"></span>
        <button type="button" @click="run('h2')"    title="Überschrift" class="grid h-7 w-8 place-items-center rounded-[5px] text-xs font-semibold hover:bg-white/15">H2</button>
        <button type="button" @click="run('quote')" title="Zitat"       class="grid h-7 w-8 place-items-center rounded-[5px] hover:bg-white/15">@svg('heroicon-o-chat-bubble-bottom-center-text', 'h-4 w-4')</button>
        <span class="mx-1 h-4 w-px bg-white/20"></span>
        <button type="button" @click="run('comment')" title="Kommentieren" class="grid h-7 w-8 place-items-center rounded-[5px] hover:bg-white/15">@svg('heroicon-o-chat-bubble-left-right', 'h-4 w-4')</button>
    @endif
</div>
