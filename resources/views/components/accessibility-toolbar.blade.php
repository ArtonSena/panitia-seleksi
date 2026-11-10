{{-- ============================================================
     ACCESSIBILITY TOOLBAR COMPONENT
     Floating ♿ button + slide-in panel dengan fitur:
     - Perbesar / perkecil teks
     - Navigasi keyboard (perjelas fokus)
     - Reset semua pengaturan
     Navigasi keyboard sepenuhnya tersedia.
     ============================================================ --}}

{{-- ── Skip to Main Content ── --}}
<a href="#main-content"
   class="acc-skip-link"
   id="skip-to-main">
    Lewati ke konten utama
</a>

{{-- ── Floating Toggle Button ── --}}
<button id="acc-toggle-btn"
        class="acc-fab"
        type="button"
        aria-label="Buka panel aksesibilitas"
        aria-expanded="false"
        aria-controls="acc-panel"
        title="Aksesibilitas">
    <img src="/images/Accessibility.png" alt="Aksesibilitas" style="width: 28px; height: 28px; object-fit: contain; filter: brightness(0) invert(1);">
</button>

{{-- ── Accessibility Panel ── --}}
<aside id="acc-panel"
       class="acc-panel"
       role="dialog"
       aria-modal="false"
       aria-label="Panel aksesibilitas"
       hidden>

    <div class="acc-panel-header">
        <span class="acc-panel-title">
            <img src="/images/Accessibility.png" alt="" aria-hidden="true" style="width: 18px; height: 18px; object-fit: contain; filter: brightness(0) invert(1); vertical-align: middle; margin-right: 4px;"> Aksesibilitas
        </span>
        <button id="acc-close-btn"
                class="acc-close-btn"
                type="button"
                aria-label="Tutup panel aksesibilitas">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

    <div class="acc-panel-body">

        {{-- ── Ukuran Teks ── --}}
        <section aria-labelledby="acc-section-text">
            <p class="acc-section-label" id="acc-section-text">Ukuran Teks</p>
            <div class="acc-btn-group" role="group" aria-label="Kontrol ukuran teks">
                <button id="acc-decrease-text"
                        class="acc-btn"
                        type="button"
                        aria-label="Perkecil teks">
                    <span aria-hidden="true">A−</span>
                    <span class="acc-btn-label">Perkecil</span>
                </button>
                <button id="acc-reset-text"
                        class="acc-btn acc-btn-neutral"
                        type="button"
                        aria-label="Reset ukuran teks ke normal">
                    <span aria-hidden="true">A</span>
                    <span class="acc-btn-label">Normal</span>
                </button>
                <button id="acc-increase-text"
                        class="acc-btn"
                        type="button"
                        aria-label="Perbesar teks">
                    <span aria-hidden="true">A+</span>
                    <span class="acc-btn-label">Perbesar</span>
                </button>
            </div>
            <p class="acc-hint" id="acc-text-level-hint" aria-live="polite">
                Ukuran saat ini: <strong id="acc-text-level-display">100%</strong>
            </p>
        </section>

        <hr class="acc-divider" aria-hidden="true">

        <section aria-labelledby="acc-section-keyboard">
            <p class="acc-section-label" id="acc-section-keyboard">Navigasi Keyboard</p>
            <button id="acc-keyboard-nav"
                    class="acc-btn acc-btn-full"
                    type="button"
                    role="switch"
                    aria-checked="false"
                    aria-label="Aktifkan indikator fokus keyboard yang lebih terlihat">
                <span aria-hidden="true">⌨</span>
                <span class="acc-btn-label">Perjelas Fokus</span>
            </button>
            <p class="acc-hint">Tekan <kbd>Tab</kbd> untuk berpindah, <kbd>Enter</kbd>/<kbd>Space</kbd> untuk memilih</p>
        </section>

        <hr class="acc-divider" aria-hidden="true">

        <button id="acc-reset-all"
                class="acc-btn acc-btn-full acc-btn-reset"
                type="button"
                aria-label="Reset semua pengaturan aksesibilitas ke kondisi awal">
            <span aria-hidden="true">↺</span>
            <span class="acc-btn-label">Reset Semua</span>
        </button>

    </div>
</aside>

{{-- ── Overlay (klik di luar untuk tutup, mobile) ── --}}
<div id="acc-overlay" class="acc-overlay" aria-hidden="true" hidden></div>


<style>
:root {
    --acc-green:        #164A8A;
    --acc-green-dark:   #0B1F3A;
    --acc-green-light:  #EAF2FB;
    --acc-fab-size:     52px;
    --acc-panel-w:      280px;
    --acc-radius:       12px;
    --acc-shadow:       0 8px 32px rgba(0,0,0,.18);
    --acc-font:         'Segoe UI', system-ui, sans-serif;
    --acc-z:            1090;
}


.acc-skip-link {
    position: fixed;
    top: -100px;
    left: 16px;
    z-index: calc(var(--acc-z) + 10);
    background: var(--acc-green);
    color: #fff;
    padding: 10px 20px;
    border-radius: 0 0 var(--acc-radius) var(--acc-radius);
    font-family: var(--acc-font);
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    transition: top .2s ease;
    box-shadow: var(--acc-shadow);
}
.acc-skip-link:focus {
    top: 0;
    outline: 3px solid #fff;
    outline-offset: 2px;
}

/* ── Floating Action Button ── */
.acc-fab {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: var(--acc-z);
    width: var(--acc-fab-size);
    height: var(--acc-fab-size);
    border-radius: 50%;
    background: var(--acc-green);
    color: #fff;
    border: 2px solid transparent;
    font-size: 1.4rem;
    line-height: 1;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(22,74,138,.45);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .2s, transform .15s, box-shadow .2s;
    /* Ensure it's above Bootstrap modals but below tooltips */
}
.acc-fab:hover {
    background: var(--acc-green-dark);
    transform: scale(1.08);
    box-shadow: 0 6px 22px rgba(22,74,138,.55);
}
.acc-fab:focus-visible {
    outline: 3px solid var(--acc-green);
    outline-offset: 3px;
    background: var(--acc-green-dark);
}
.acc-fab[aria-expanded="true"] {
    background: var(--acc-green-dark);
    transform: scale(0.96);
}

/* ── Panel ── */
.acc-panel {
    position: fixed;
    bottom: calc(var(--acc-fab-size) + 36px);
    right: 24px;
    z-index: var(--acc-z);
    width: var(--acc-panel-w);
    background: #fff;
    border-radius: var(--acc-radius);
    box-shadow: var(--acc-shadow);
    border: 1px solid rgba(0,0,0,.10);
    font-family: var(--acc-font);
    /* Animation */
    opacity: 0;
    transform: translateY(12px) scale(0.97);
    transition: opacity .22s ease, transform .22s ease;
    pointer-events: none;
}
.acc-panel:not([hidden]) {
    opacity: 1;
    transform: translateY(0) scale(1);
    pointer-events: auto;
}
/* Override the [hidden] display to allow CSS animation */
.acc-panel[hidden] {
    display: block !important;  /* Keep in DOM for animation */
    opacity: 0;
    pointer-events: none;
    transform: translateY(12px) scale(0.97);
}

/* ── Panel Header ── */
.acc-panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 16px 10px;
    border-bottom: 1px solid #e9ecef;
    background: var(--acc-green);
    border-radius: var(--acc-radius) var(--acc-radius) 0 0;
    color: #fff;
}
.acc-panel-title {
    font-weight: 700;
    font-size: 0.95rem;
    letter-spacing: .01em;
}
.acc-close-btn {
    background: none;
    border: none;
    color: #fff;
    font-size: 1.4rem;
    line-height: 1;
    cursor: pointer;
    padding: 0 4px;
    border-radius: 4px;
    transition: background .15s;
}
.acc-close-btn:hover  { background: rgba(255,255,255,.2); }
.acc-close-btn:focus-visible {
    outline: 2px solid #fff;
    outline-offset: 2px;
}

/* ── Panel Body ── */
.acc-panel-body {
    padding: 14px 16px 16px;
}

/* ── Section Labels ── */
.acc-section-label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: #6c757d;
    margin: 0 0 8px;
}

/* ── Buttons ── */
.acc-btn-group {
    display: flex;
    gap: 6px;
}
.acc-btn {
    flex: 1;
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 2px;
    padding: 8px 6px;
    background: #f8f9fa;
    border: 1.5px solid #dee2e6;
    border-radius: 8px;
    color: #212529;
    font-family: var(--acc-font);
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: background .15s, border-color .15s, color .15s, transform .1s;
    line-height: 1.2;
}
.acc-btn:hover {
    background: var(--acc-green-light);
    border-color: var(--acc-green);
    color: var(--acc-green-dark);
    transform: translateY(-1px);
}
.acc-btn:focus-visible {
    outline: 2px solid var(--acc-green);
    outline-offset: 2px;
}
.acc-btn:active {
    transform: translateY(0);
}
.acc-btn[aria-checked="true"] {
    background: var(--acc-green);
    border-color: var(--acc-green-dark);
    color: #fff;
}
.acc-btn[aria-checked="true"]:hover {
    background: var(--acc-green-dark);
}
.acc-btn-neutral {
    background: #fff;
    border-color: #adb5bd;
    color: #495057;
}
.acc-btn-full {
    width: 100%;
    flex-direction: row;
    gap: 8px;
    padding: 10px 14px;
    justify-content: flex-start;
    margin-bottom: 4px;
}
.acc-btn-reset {
    background: #fff3cd;
    border-color: #ffc107;
    color: #664d03;
    margin-top: 2px;
}
.acc-btn-reset:hover {
    background: #ffc107;
    border-color: #ffa500;
    color: #3d2e01;
}
.acc-btn-reset:focus-visible {
    outline-color: #ffc107;
}
.acc-btn-label {
    font-size: 0.78rem;
    font-weight: 600;
}

/* ── Divider ── */
.acc-divider {
    border: none;
    border-top: 1px solid #e9ecef;
    margin: 12px 0;
}

/* ── Hint text ── */
.acc-hint {
    font-size: 0.72rem;
    color: #6c757d;
    margin: 6px 0 0;
}
.acc-hint kbd {
    background: #e9ecef;
    border: 1px solid #adb5bd;
    border-radius: 3px;
    padding: 0 4px;
    font-size: 0.68rem;
    font-family: monospace;
}

/* ── Overlay (mobile) ── */
.acc-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.25);
    z-index: calc(var(--acc-z) - 1);
    backdrop-filter: blur(1px);
}
.acc-overlay[hidden] { display: none !important; }

/* ================================================================
   KEYBOARD NAVIGATION ENHANCED FOCUS
   Hanya aktif ketika class acc-keyboard-focus ada di body
   ================================================================ */
body.acc-keyboard-focus *:focus-visible {
    outline: 3px solid var(--acc-green) !important;
    outline-offset: 3px !important;
    border-radius: 2px;
}
body.acc-keyboard-focus a:focus-visible,
body.acc-keyboard-focus button:focus-visible {
    box-shadow: 0 0 0 4px rgba(22,74,138,.25) !important;
}



/* ── Responsive ── */
@media (max-width: 576px) {
    .acc-panel {
        right: 12px;
        left: 12px;
        width: auto;
        bottom: calc(var(--acc-fab-size) + 28px);
    }
    .acc-fab {
        right: 16px;
        bottom: 16px;
    }
}
</style>


<script>
/**
 * Accessibility Toolbar — JavaScript
 * Tidak ada dependency eksternal; kompatibel dengan Bootstrap 5.
 * State disimpan di localStorage agar persist antar halaman.
 */
(function () {
    'use strict';

    // ── Constants ──────────────────────────────────────────────
    const STORAGE_KEY  = 'acc_settings';
    const TEXT_STEP    = 10;     // persen per klik
    const TEXT_MIN     = 80;
    const TEXT_MAX     = 200;
    const TEXT_DEFAULT = 100;

    // ── State ──────────────────────────────────────────────────
    let settings = {
        textScale:     TEXT_DEFAULT,
        keyboardFocus: false,
    };

    // ── DOM References ─────────────────────────────────────────
    const toggleBtn      = document.getElementById('acc-toggle-btn');
    const panel          = document.getElementById('acc-panel');
    const closeBtn       = document.getElementById('acc-close-btn');
    const overlay        = document.getElementById('acc-overlay');
    const incTextBtn     = document.getElementById('acc-increase-text');
    const decTextBtn     = document.getElementById('acc-decrease-text');
    const resetTextBtn   = document.getElementById('acc-reset-text');
    const keyboardBtn    = document.getElementById('acc-keyboard-nav');
    const resetAllBtn    = document.getElementById('acc-reset-all');
    const textDisplay    = document.getElementById('acc-text-level-display');

    // ── Persist & Load ─────────────────────────────────────────
    function saveSettings() {
        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(settings)); } catch(_) {}
    }
    function loadSettings() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (raw) {
                settings = Object.assign(settings, JSON.parse(raw));
                delete settings.highContrast;
            }
        } catch(_) {}
    }

    // ── Apply all settings to DOM ──────────────────────────────
    function applySettings() {
        // Text scale on <html> for rem-based sizing
        document.documentElement.style.fontSize = (settings.textScale / 100) * 16 + 'px';

        // Clear legacy high-contrast if present
        document.body.classList.remove('acc-high-contrast');

        // Keyboard focus
        document.body.classList.toggle('acc-keyboard-focus', settings.keyboardFocus);
        keyboardBtn.setAttribute('aria-checked', String(settings.keyboardFocus));

        // Display
        if (textDisplay) textDisplay.textContent = settings.textScale + '%';

        // Disable buttons at limits
        if (decTextBtn) decTextBtn.disabled  = settings.textScale <= TEXT_MIN;
        if (incTextBtn) incTextBtn.disabled  = settings.textScale >= TEXT_MAX;
    }

    // ── Panel open / close ─────────────────────────────────────
    let panelOpen = false;

    function openPanel() {
        panelOpen = true;
        panel.hidden = false;
        overlay.hidden = false;
        // Force reflow then animate
        requestAnimationFrame(() => {
            panel.style.opacity   = '1';
            panel.style.transform = 'translateY(0) scale(1)';
            panel.style.pointerEvents = 'auto';
        });
        toggleBtn.setAttribute('aria-expanded', 'true');
        toggleBtn.setAttribute('aria-label', 'Tutup panel aksesibilitas');
        // Focus first interactive element inside panel
        closeBtn.focus();
        // Trap focus announcement
        panel.removeAttribute('hidden');
    }

    function closePanel() {
        panelOpen = false;
        panel.style.opacity       = '0';
        panel.style.transform     = 'translateY(12px) scale(0.97)';
        panel.style.pointerEvents = 'none';
        overlay.hidden = true;
        toggleBtn.setAttribute('aria-expanded', 'false');
        toggleBtn.setAttribute('aria-label', 'Buka panel aksesibilitas');
        // Re-hide after animation
        setTimeout(() => { if (!panelOpen) panel.hidden = true; }, 230);
        toggleBtn.focus();
    }

    function togglePanel() {
        if (panelOpen) closePanel();
        else openPanel();
    }

    // ── Text size ──────────────────────────────────────────────
    function changeTextSize(delta) {
        settings.textScale = Math.min(TEXT_MAX, Math.max(TEXT_MIN, settings.textScale + delta));
        applySettings();
        saveSettings();
        // Live announce
        announceChange('Ukuran teks: ' + settings.textScale + '%');
    }

    // ── Keyboard Focus ─────────────────────────────────────────
    function toggleKeyboardFocus() {
        settings.keyboardFocus = !settings.keyboardFocus;
        applySettings();
        saveSettings();
        announceChange(settings.keyboardFocus ? 'Indikator fokus keyboard diaktifkan' : 'Indikator fokus keyboard dinonaktifkan');
    }

    // ── Reset ──────────────────────────────────────────────────
    function resetAll() {
        settings = { textScale: TEXT_DEFAULT, keyboardFocus: false };
        applySettings();
        saveSettings();
        announceChange('Semua pengaturan aksesibilitas telah direset');
    }

    // ── Live region for screen reader announcements ────────────
    let liveRegion;
    function ensureLiveRegion() {
        if (!liveRegion) {
            liveRegion = document.createElement('div');
            liveRegion.setAttribute('role', 'status');
            liveRegion.setAttribute('aria-live', 'polite');
            liveRegion.setAttribute('aria-atomic', 'true');
            Object.assign(liveRegion.style, {
                position: 'absolute', left: '-9999px', top: '-9999px',
                width: '1px', height: '1px', overflow: 'hidden'
            });
            document.body.appendChild(liveRegion);
        }
    }
    function announceChange(msg) {
        ensureLiveRegion();
        liveRegion.textContent = '';
        requestAnimationFrame(() => { liveRegion.textContent = msg; });
    }

    // ── Keyboard trap inside panel ─────────────────────────────
    function trapFocus(e) {
        if (!panelOpen) return;
        const focusable = panel.querySelectorAll(
            'button:not([disabled]), [href], input, select, [tabindex]:not([tabindex="-1"])'
        );
        const first = focusable[0];
        const last  = focusable[focusable.length - 1];

        if (e.key === 'Tab') {
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault(); last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault(); first.focus();
            }
        }
        if (e.key === 'Escape') {
            closePanel();
        }
    }

    // ── Event Listeners ────────────────────────────────────────
    toggleBtn.addEventListener('click',   togglePanel);
    closeBtn.addEventListener('click',    closePanel);
    overlay.addEventListener('click',     closePanel);

    incTextBtn.addEventListener('click',   () => changeTextSize(+TEXT_STEP));
    decTextBtn.addEventListener('click',   () => changeTextSize(-TEXT_STEP));
    resetTextBtn.addEventListener('click', () => {
        settings.textScale = TEXT_DEFAULT;
        applySettings(); saveSettings();
        announceChange('Ukuran teks direset ke 100%');
    });

    keyboardBtn.addEventListener('click',  toggleKeyboardFocus);
    resetAllBtn.addEventListener('click',  resetAll);

    document.addEventListener('keydown', trapFocus);

    // Close panel when clicking outside (desktop)
    document.addEventListener('click', function(e) {
        if (panelOpen &&
            !panel.contains(e.target) &&
            !toggleBtn.contains(e.target)) {
            closePanel();
        }
    });

    // ── Boot ───────────────────────────────────────────────────
    loadSettings();
    applySettings();
    // Ensure panel starts hidden
    panel.hidden = true;
    panel.style.opacity       = '0';
    panel.style.transform     = 'translateY(12px) scale(0.97)';
    panel.style.pointerEvents = 'none';

})();
</script>
