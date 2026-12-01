// LayerLokal Marketing-Zentrale – kleine Helfer ohne Abhängigkeiten.
(() => {
  const wurzel = document.documentElement;
  const gespeichert = (() => { try { return localStorage.getItem('ll-thema'); } catch { return null; } })();
  const dunkelBevorzugt = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
  wurzel.dataset.theme = gespeichert || (dunkelBevorzugt ? 'dunkel' : 'hell');

  document.addEventListener('DOMContentLoaded', () => {
    // Hell/Dunkel umschalten
    const wechsel = document.querySelector('[data-thema-wechsel]');
    const beschriften = () => { if (wechsel) wechsel.textContent = wurzel.dataset.theme === 'dunkel' ? 'Helles Design' : 'Dunkles Design'; };
    beschriften();
    wechsel?.addEventListener('click', () => {
      wurzel.dataset.theme = wurzel.dataset.theme === 'dunkel' ? 'hell' : 'dunkel';
      try { localStorage.setItem('ll-thema', wurzel.dataset.theme); } catch { /* egal */ }
      beschriften();
    });

    // Menü auf dem Handy
    const knopf = document.querySelector('.menue-knopf');
    knopf?.addEventListener('click', () => {
      const offen = knopf.getAttribute('aria-expanded') === 'true';
      knopf.setAttribute('aria-expanded', String(!offen));
      document.body.classList.toggle('menue-offen', !offen);
    });

    // Farbfelder und Balken (keine Inline-Styles wegen Content-Security-Policy)
    document.querySelectorAll('[data-farbe]').forEach((el) => { el.style.background = el.dataset.farbe; });
    document.querySelectorAll('[data-anteil]').forEach((el) => { el.style.width = `${el.dataset.anteil}%`; });

    // Textblöcke (Prompts, Stil-Sätze) mit Kopier-Knopf versehen
    document.querySelectorAll('.markdown--kopierbar pre').forEach((pre) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'knopf knopf--klein kopier-knopf';
      b.textContent = 'Kopieren';
      b.dataset.kopieren = pre.textContent.trim();
      pre.appendChild(b);
    });

    // Farbcode kopieren
    document.querySelectorAll('[data-kopieren]').forEach((el) => {
      el.addEventListener('click', async () => {
        try {
          await navigator.clipboard.writeText(el.dataset.kopieren);
          const alt = el.textContent;
          el.textContent = 'kopiert';
          setTimeout(() => { el.textContent = alt; }, 1200);
        } catch { /* Zwischenablage nicht erlaubt */ }
      });
    });
  });
})();
