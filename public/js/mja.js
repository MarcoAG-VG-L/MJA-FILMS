/*
 * MJA-FILMS · JavaScript del cliente (sin dependencias, no necesita npm).
 * Contenido: objetos propios (Utils, Watchlist), arrays y matrices, manipulación
 * dinámica del DOM, manipulación de ventanas y comunicación con el servidor (fetch).
 */
'use strict';

(function () {
  // ---------- Objeto propio con utilidades ----------
  const Utils = {
    $: (sel, root = document) => root.querySelector(sel),
    $$: (sel, root = document) => Array.from(root.querySelectorAll(sel)),
    debounce(fn, ms) {
      let timer;
      return (...args) => { clearTimeout(timer); timer = setTimeout(() => fn(...args), ms); };
    },
    csrf: () => document.querySelector('meta[name="csrf-token"]').content,
  };
  const { $, $$ } = Utils;

  // ---------- Función para crear elementos del DOM ----------
  function el(tag, attrs = {}, children = []) {
    const node = document.createElement(tag);
    for (const [key, value] of Object.entries(attrs)) {
      if (key === 'class') node.className = value;
      else if (key === 'text') node.textContent = value;
      else if (key.startsWith('on')) node.addEventListener(key.slice(2), value);
      else node.setAttribute(key, value);
    }
    [].concat(children).forEach((child) => { if (child) node.append(child); });
    return node;
  }

  // ---------- Mensajes temporales (añadir y eliminar elementos del DOM) ----------
  function flash(message, type = 'ok') {
    const box = $('#flash');
    if (!box) return;
    const colors = type === 'ok'
      ? 'bg-green-100 border-green-300 text-green-800'
      : 'bg-red-100 border-red-300 text-red-800';
    const note = el('div', { class: `mb-4 rounded border px-4 py-3 ${colors}`, role: 'status', text: message });
    box.prepend(note);
    setTimeout(() => note.remove(), 4000);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  // =====================================================================
  //  LISTA "QUIERO VER": clase con un array de objetos guardado en localStorage
  // =====================================================================
  class Watchlist {
    constructor(key = 'mja_watchlist') { this.key = key; }
    all() {
      try { return JSON.parse(localStorage.getItem(this.key)) || []; } catch (e) { return []; }
    }
    save(items) {
      try { localStorage.setItem(this.key, JSON.stringify(items)); } catch (e) { /* sin almacenamiento */ }
    }
    has(slug) { return this.all().some((m) => m.slug === slug); }
    add(movie) { if (!this.has(movie.slug)) this.save([...this.all(), movie]); }
    remove(slug) { this.save(this.all().filter((m) => m.slug !== slug)); }
    toggle(movie) {
      if (this.has(movie.slug)) this.remove(movie.slug); else this.add(movie);
      return this.has(movie.slug);
    }
    clear() { this.save([]); }
  }
  const watchlist = new Watchlist();

  function syncWatchButtons() {
    $$('.js-watch').forEach((btn) => {
      const on = watchlist.has(btn.dataset.slug);
      btn.textContent = on ? '♥' : '♡';
      btn.classList.toggle('text-red-600', on);
      btn.title = on ? 'Quitar de mi lista' : 'Añadir a mi lista';
    });
  }

  function renderWatchlist() {
    const list = $('#watchlist');
    if (!list) return;
    const items = watchlist.all();
    list.replaceChildren(...items.map((m) => el('li', { class: 'flex items-center justify-between gap-2' }, [
      el('a', { href: m.url, class: 'text-indigo-600 hover:underline', text: `${m.title} (${m.year})` }),
      el('button', {
        type: 'button', class: 'text-red-600 text-sm', title: 'Quitar de la lista', text: '✕',
        onclick: () => { watchlist.remove(m.slug); renderWatchlist(); syncWatchButtons(); },
      }),
    ])));
    $('#watchlist-count').textContent = items.length;
    $('#watchlist-empty').hidden = items.length > 0;
    $('#watchlist-clear').hidden = items.length === 0;
  }

  function bindWatch(btn) {
    btn.addEventListener('click', () => {
      const { slug, title, year, url } = btn.dataset;
      const added = watchlist.toggle({ slug, title, year, url });
      flash(added ? `«${title}» añadida a tu lista.` : `«${title}» quitada de tu lista.`);
      syncWatchButtons();
      renderWatchlist();
    });
  }

  const clearBtn = $('#watchlist-clear');
  if (clearBtn) {
    clearBtn.addEventListener('click', () => {
      if (window.confirm('¿Vaciar toda tu lista «Quiero ver»?')) {   // ventana de confirmación
        watchlist.clear(); renderWatchlist(); syncWatchButtons();
      }
    });
  }

  // =====================================================================
  //  CATÁLOGO: tarjetas dinámicas y BUSCADOR EN VIVO (fetch al servidor)
  // =====================================================================
  function cardNode(m) {
    const poster = m.poster
      ? el('img', { src: m.poster, alt: `Cartel de ${m.title}`, loading: 'lazy', class: 'w-full h-full object-cover',
                    style: 'width:100%;height:100%;object-fit:cover;display:block' })
      : el('div', { class: 'w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-700 to-purple-900 text-white text-5xl font-bold',
                    text: m.title.charAt(0).toUpperCase() });

    const link = el('a', { href: m.url, class: 'flex flex-col' }, [
      el('div', { class: 'aspect-[2/3]', style: 'aspect-ratio:2/3;overflow:hidden' }, poster),
      el('div', { class: 'p-3' }, [
        el('h3', { class: 'font-semibold leading-tight', text: m.title }),
        el('p', { class: 'text-sm text-gray-500', text: `${m.year} · ${m.genres.join(', ')}` }),
        el('p', { class: 'mt-1 text-sm', text: m.count ? `★ ${m.avg.toFixed(1)} (${m.count})` : 'Sin valoraciones' }),
      ]),
    ]);

    const btn = el('button', {
      type: 'button', class: 'js-watch absolute top-2 right-2 bg-white rounded-full w-8 h-8 shadow text-lg leading-none',
      'data-slug': m.slug, 'data-title': m.title, 'data-year': m.year, 'data-url': m.url, text: '♡',
    });
    bindWatch(btn);

    return el('div', { class: 'relative bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden', 'data-slug': m.slug }, [link, btn]);
  }

  const form = $('#search-form');
  if (form) {
    const grid = $('#grid');
    const pagination = $('#pagination');
    const status = $('#search-status');

    const runSearch = async () => {
      const params = new URLSearchParams(new FormData(form));
      [...params.keys()].forEach((k) => { if (!params.get(k)) params.delete(k); });
      try {
        const res = await fetch(`${form.dataset.searchUrl}?${params}`, { headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const { total, data } = await res.json();
        grid.replaceChildren(...data.map(cardNode));          // reemplaza las tarjetas
        if (pagination) pagination.hidden = true;
        status.textContent = total ? `${total} película(s) encontradas` : 'No se han encontrado películas con esos criterios.';
        window.history.replaceState(null, '', `?${params}`);   // actualiza la URL sin recargar
        syncWatchButtons();
      } catch (err) {
        status.textContent = 'No se pudo actualizar la búsqueda. Pulsa «Buscar».';
      }
    };

    const live = Utils.debounce(runSearch, 300);
    $$('input, select', form).forEach((ctrl) => {
      ctrl.addEventListener(ctrl.tagName === 'SELECT' ? 'change' : 'input', live);
    });
  }

  // =====================================================================
  //  FICHA DE PELÍCULA
  // =====================================================================

  // --- Gráfico de distribución de notas, dibujado desde un array ---
  function drawDistribution(values) {
    const box = $('#distribution');
    if (!box) return;
    const total = values.reduce((a, b) => a + b, 0);
    const rows = [];
    for (let i = values.length - 1; i >= 0; i--) {
      const pct = total ? Math.round((values[i] * 100) / total) : 0;
      rows.push(el('div', { class: 'flex items-center gap-2 text-sm' }, [
        el('span', { class: 'w-8', text: `${i + 1}★` }),
        el('div', { class: 'flex-1 rounded', style: 'flex:1;background:#e5e7eb;height:8px;border-radius:4px' }, [
          el('div', { style: `width:${pct}%;background:#fbbf24;height:8px;border-radius:4px` }),
        ]),
        el('span', { class: 'w-10 text-right text-gray-500', text: String(values[i]) }),
      ]));
    }
    box.replaceChildren(...rows);
  }

  function applyStats(data) {
    $('#avg').textContent = data.count ? data.avg.toFixed(1) : '—';
    $('#count').textContent = data.count;
    $('#label').textContent = data.count ? `· ${data.label}` : '';
    drawDistribution(data.distribution);
  }

  // --- Opiniones: crear / sustituir / eliminar nodos ---
  function bindDelete(formEl) {
    formEl.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!window.confirm('¿Eliminar esta valoración?')) return;
      try {
        const res = await fetch(formEl.action, {
          method: 'POST', body: new FormData(formEl),
          headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (!res.ok) throw new Error();
        const data = await res.json();
        formEl.closest('article').remove();                    // elimina el elemento
        if (!$('#ratings-list article')) {
          $('#ratings-list').append(el('p', { id: 'no-ratings', class: 'text-gray-500', text: 'Sé el primero en opinar.' }));
        }
        applyStats(data);
        flash(data.message);
      } catch (err) {
        formEl.submit();                                       // si falla, envío normal
      }
    });
  }

  function ratingNode(r) {
    const article = el('article', { class: 'border-b last:border-0 py-3', 'data-rating-id': r.id }, [
      el('div', { class: 'flex items-center justify-between' }, [
        el('p', {}, [
          el('strong', { text: `${r.user} ` }),
          el('span', { class: 'text-amber-500', text: '★'.repeat(r.score) }),
          el('span', { class: 'text-gray-300', text: '★'.repeat(5 - r.score) }),
        ]),
        el('span', { class: 'text-xs text-gray-400', text: r.date }),
      ]),
      r.comment ? el('p', { class: 'mt-1 text-gray-700', text: r.comment }) : null,
    ]);
    if (r.mine) {
      const del = el('form', { method: 'POST', action: r.delete_url, class: 'js-delete' }, [
        el('input', { type: 'hidden', name: '_token', value: Utils.csrf() }),
        el('input', { type: 'hidden', name: '_method', value: 'DELETE' }),
        el('button', { class: 'text-xs text-red-600 hover:underline mt-1', text: 'Eliminar' }),
      ]);
      bindDelete(del);
      article.append(del);
    }
    return article;
  }

  function upsertRating(r) {
    const list = $('#ratings-list');
    const empty = $('#no-ratings');
    if (empty) empty.remove();
    const old = $(`[data-rating-id="${r.id}"]`, list);
    const fresh = ratingNode(r);
    if (old) old.replaceWith(fresh); else list.prepend(fresh);  // modifica o añade
  }

  $$('form.js-delete').forEach(bindDelete);

  // --- Selector de estrellas interactivo ---
  const picker = $('#star-picker');
  if (picker) {
    const input = $('#score-input');
    const label = $('#star-label');
    const LABELS = [['1', 'Mala'], ['2', 'Floja'], ['3', 'Correcta'], ['4', 'Muy buena'], ['5', 'Excelente']]; // matriz
    let current = parseInt(input.value, 10) || 0;

    const paint = (n) => {
      $$('button', picker).forEach((b, i) => {
        b.textContent = i < n ? '★' : '☆';
        b.classList.toggle('text-amber-500', i < n);
        b.classList.toggle('text-gray-300', i >= n);
      });
      label.textContent = n ? `${n}/5 · ${LABELS[n - 1][1]}` : 'Elige una puntuación';
    };

    LABELS.forEach(([value, text]) => {
      const n = Number(value);
      picker.append(el('button', {
        type: 'button', class: 'text-4xl leading-none', title: text, 'aria-label': `${n} estrellas`,
        onmouseenter: () => paint(n),
        onfocus: () => paint(n),
        onclick: () => { current = n; input.value = n; paint(n); },
      }));
    });
    picker.addEventListener('mouseleave', () => paint(current));
    paint(current);
  }

  // --- Valorar sin recargar la página (fetch POST) ---
  const rform = $('#rating-form');
  if (rform) {
    rform.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!$('#score-input').value) { flash('Elige una puntuación de 1 a 5 estrellas.', 'error'); return; }
      try {
        const res = await fetch(rform.action, {
          method: 'POST', body: new FormData(rform),
          headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const data = await res.json();
        if (!res.ok) {
          flash(Object.values(data.errors || {}).flat().join(' ') || data.message || 'No se pudo guardar.', 'error');
          return;
        }
        applyStats(data);
        upsertRating(data.rating);
        flash(data.message);
      } catch (err) {
        rform.submit();                                        // si falla, envío normal
      }
    });
  }

  // --- Manipulación de ventanas: tráiler en ventana emergente y botón Volver ---
  $$('a[data-popup]').forEach((a) => {
    a.addEventListener('click', (e) => {
      const w = 800; const h = 500;
      const left = Math.round((window.screen.width - w) / 2);
      const top = Math.round((window.screen.height - h) / 2);
      const win = window.open(a.href, 'trailer', `width=${w},height=${h},left=${left},top=${top},resizable=yes,scrollbars=yes`);
      if (win) { e.preventDefault(); win.focus(); }            // si la bloquean, se abre el enlace normal
    });
  });

  const back = $('#btn-back');
  if (back) {
    back.addEventListener('click', () => {
      if (window.history.length > 1) window.history.back();
      else window.location.href = back.dataset.home;
    });
  }

  // ---------- Inicio ----------
  const dist = $('#distribution');
  if (dist) drawDistribution(JSON.parse(dist.dataset.values));
  $$('.js-watch').forEach(bindWatch);
  syncWatchButtons();
  renderWatchlist();
})();
