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

    document.querySelectorAll('[data-zeichnen]').forEach(zeichenflaeche);
    karten();
  });

  // Dateikarten: Typ-Filter, „Rote ausblenden“, Ampel per Klick (ohne Neuladen; nochmal klicken = aufheben).
  function karten() {
    const RANG = { gruen: 0, gelb: 1, offen: 2, rot: 3, weg: 4 };
    document.querySelectorAll('[data-karten]').forEach((liste) => {
      const filter = liste.previousElementSibling?.matches('[data-karten-filter]') ? liste.previousElementSibling : null;
      let typ = '';
      const anwenden = () => {
        const rotWeg = filter?.querySelector('[data-rot-ausblenden]')?.checked;
        liste.querySelectorAll('.datei-karte').forEach((k) => {
          k.hidden = (typ !== '' && k.dataset.typ !== typ) || (rotWeg && k.dataset.ampel === 'rot');
        });
      };
      filter?.querySelectorAll('[data-filter-typ]').forEach((b) => b.addEventListener('click', () => {
        typ = b.dataset.filterTyp;
        filter.querySelectorAll('[data-filter-typ]').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
        anwenden();
      }));
      filter?.querySelector('[data-rot-ausblenden]')?.addEventListener('change', anwenden);
      const sortieren = () => {
        [...liste.children]
          .sort((a, b) => (RANG[a.dataset.ampel] - RANG[b.dataset.ampel]) || (a.dataset.pos - b.dataset.pos))
          .forEach((k) => liste.appendChild(k));
      };
      liste.querySelectorAll('[data-ampel-form]').forEach((form) => {
        form.addEventListener('click', async (e) => {
          const knopf = e.target.closest('button[name="wert"]');
          if (!knopf) return;
          e.preventDefault();
          const karte = form.closest('.datei-karte');
          const wert = knopf.getAttribute('aria-pressed') === 'true' ? 'offen' : knopf.value;
          const daten = new FormData(form);
          daten.set('wert', wert);
          try {
            const antwort = await fetch(form.action, { method: 'POST', body: daten, headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!antwort.ok) throw new Error(String(antwort.status));
          } catch { form.requestSubmit(knopf); return; }
          karte.dataset.ampel = wert;
          karte.className = `datei-karte datei-karte--${wert}`;
          form.querySelectorAll('button[name="wert"]').forEach((b) => b.setAttribute('aria-pressed', String(b.value === wert)));
          sortieren();
          anwenden();
          karte.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        });
      });
    });
  }

  // Zeichenfläche auf der Folgenseite: Stift (mit Druckstärke), Marker, Radierer, Rückgängig, Vorlage.
  function zeichenflaeche(box) {
    const leinwand = box.querySelector('[data-leinwand]');
    const ctx = leinwand.getContext('2d');
    const W = leinwand.width, H = leinwand.height;
    const zustand = { farbe: '#2B211B', werkzeug: 'stift', staerke: 5, geaendert: false };
    const verlauf = [];
    let vorlage = null;      // Hintergrundbild (bleibt beim Radieren erhalten)
    let striche = null;      // eigene Ebene für die Striche

    striche = document.createElement('canvas'); striche.width = W; striche.height = H;
    const sctx = striche.getContext('2d', { willReadFrequently: true });

    const zeichnen = () => {
      ctx.globalCompositeOperation = 'source-over';
      ctx.fillStyle = '#ffffff'; ctx.fillRect(0, 0, W, H);
      if (vorlage) {
        const f = Math.min(W / vorlage.width, H / vorlage.height);
        const w = vorlage.width * f, h = vorlage.height * f;
        ctx.drawImage(vorlage, (W - w) / 2, (H - h) / 2, w, h);
      }
      ctx.drawImage(striche, 0, 0);
    };
    const merken = () => {
      verlauf.push(sctx.getImageData(0, 0, W, H));
      if (verlauf.length > 40) verlauf.shift();
    };
    const vorlageLaden = (url) => {
      const bild = new Image();
      bild.onload = () => { vorlage = bild; zeichnen(); };
      bild.src = url;
    };
    if (box.dataset.vorlage) vorlageLaden(box.dataset.vorlage);
    zeichnen();

    const punkt = (e) => {
      const r = leinwand.getBoundingClientRect();
      return { x: (e.clientX - r.left) * W / r.width, y: (e.clientY - r.top) * H / r.height,
        p: e.pointerType === 'pen' ? Math.max(0.1, e.pressure || 0.5) : 0.6 };
    };
    let letzter = null;
    const strich = (a, b) => {
      sctx.save();
      sctx.lineCap = 'round'; sctx.lineJoin = 'round';
      if (zustand.werkzeug === 'radierer') {
        sctx.globalCompositeOperation = 'destination-out';
        sctx.lineWidth = zustand.staerke * 4;
      } else {
        sctx.strokeStyle = zustand.farbe;
        sctx.globalAlpha = zustand.werkzeug === 'marker' ? 0.35 : 1;
        sctx.lineWidth = zustand.werkzeug === 'marker' ? zustand.staerke * 3.5 : zustand.staerke * (0.4 + b.p * 1.2);
      }
      sctx.beginPath(); sctx.moveTo(a.x, a.y); sctx.lineTo(b.x, b.y); sctx.stroke();
      sctx.restore();
      zeichnen();
    };
    // Marker: ganzer Strich mit gleichmäßiger Deckkraft (sonst überlagern sich Teilstücke)
    let markerPunkte = null, markerBasis = null;
    leinwand.addEventListener('pointerdown', (e) => {
      e.preventDefault();
      leinwand.setPointerCapture(e.pointerId);
      merken();
      letzter = punkt(e);
      zustand.geaendert = true;
      if (zustand.werkzeug === 'marker') {
        markerPunkte = [letzter]; markerBasis = sctx.getImageData(0, 0, W, H);
      } else {
        strich(letzter, letzter);
      }
    });
    leinwand.addEventListener('pointermove', (e) => {
      if (!letzter) return;
      const p = punkt(e);
      if (markerPunkte) {
        markerPunkte.push(p);
        sctx.putImageData(markerBasis, 0, 0);
        sctx.save();
        sctx.globalAlpha = 0.35; sctx.strokeStyle = zustand.farbe; sctx.lineCap = 'round'; sctx.lineJoin = 'round';
        sctx.lineWidth = zustand.staerke * 3.5;
        sctx.beginPath(); sctx.moveTo(markerPunkte[0].x, markerPunkte[0].y);
        markerPunkte.forEach((q) => sctx.lineTo(q.x, q.y));
        sctx.stroke(); sctx.restore(); zeichnen();
      } else {
        strich(letzter, p);
      }
      letzter = p;
    });
    const ende = () => { letzter = null; markerPunkte = null; markerBasis = null; };
    leinwand.addEventListener('pointerup', ende);
    leinwand.addEventListener('pointercancel', ende);

    const druecken = (gruppe, knopf) => {
      box.querySelectorAll(gruppe).forEach((k) => k.setAttribute('aria-pressed', String(k === knopf)));
    };
    box.querySelectorAll('[data-stift-farbe]').forEach((k) => k.addEventListener('click', () => {
      zustand.farbe = k.dataset.stiftFarbe; druecken('[data-stift-farbe]', k);
      if (zustand.werkzeug === 'radierer') { zustand.werkzeug = 'stift'; druecken('[data-werkzeug]', box.querySelector('[data-werkzeug="stift"]')); }
    }));
    box.querySelectorAll('[data-werkzeug]').forEach((k) => k.addEventListener('click', () => {
      zustand.werkzeug = k.dataset.werkzeug; druecken('[data-werkzeug]', k);
    }));
    const staerke = box.querySelector('[data-stift-staerke]');
    staerke?.addEventListener('input', () => { zustand.staerke = Number(staerke.value); });

    const rueckgaengig = () => {
      const alt = verlauf.pop();
      if (alt) { sctx.putImageData(alt, 0, 0); zeichnen(); }
    };
    box.querySelector('[data-aktion="zurueck"]')?.addEventListener('click', rueckgaengig);
    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'z' && !['INPUT', 'TEXTAREA'].includes(document.activeElement?.tagName)) {
        e.preventDefault(); rueckgaengig();
      }
    });
    box.querySelector('[data-aktion="leeren"]')?.addEventListener('click', () => {
      merken(); sctx.clearRect(0, 0, W, H); vorlage = null; zeichnen();
    });
    const raster = box.querySelector('[data-raster]');
    box.querySelector('[data-aktion="raster"]')?.addEventListener('click', (e) => {
      raster.hidden = !raster.hidden; e.currentTarget.setAttribute('aria-pressed', String(!raster.hidden));
    });
    box.querySelector('[data-vorlage-datei]')?.addEventListener('change', (e) => {
      const datei = e.target.files?.[0];
      if (!datei) return;
      const leser = new FileReader();
      leser.onload = () => vorlageLaden(leser.result);
      leser.readAsDataURL(datei);
    });

    const form = box.querySelector('[data-zeichnen-form]');
    form?.addEventListener('submit', (e) => {
      if (!zustand.geaendert && !vorlage) {
        e.preventDefault();
        let h = form.querySelector('[data-leer-hinweis]');
        if (!h) { h = document.createElement('span'); h.className = 'fehler-text'; h.dataset.leerHinweis = ''; h.setAttribute('role', 'status'); form.appendChild(h); }
        h.textContent = 'Erst etwas zeichnen.';
        return;
      }
      zeichnen();
      box.querySelector('[data-bild-feld]').value = leinwand.toDataURL('image/png');
      zustand.geaendert = false;
    });
    window.addEventListener('beforeunload', (e) => { if (zustand.geaendert) { e.preventDefault(); e.returnValue = ''; } });
  }
})();
