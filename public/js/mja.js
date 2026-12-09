/*
 * ============================================================================
 *  MJA-FILMS  ·  public/js/mja.js  ·  JAVASCRIPT DEL CLIENTE (NAVEGADOR)
 * ============================================================================
 *  Este archivo se carga en todas las páginas (ver site-layout.blade.php) y
 *  añade la parte interactiva. No usa librerías ni necesita npm.
 *
 *  ÍNDICE
 *    1. Utilidades ............ objeto Utils y función el() (crear elementos)
 *    2. Mensajes .............. flash()
 *    3. Lista "Quiero ver" .... clase Watchlist + funciones que la dibujan
 *    4. Catálogo .............. cardNode() y buscador en vivo (fetch GET)
 *    5. Ficha de película ..... gráfico, opiniones, estrellas, valorar (fetch POST)
 *    6. Ventanas .............. tráiler emergente y botón Volver
 *    7. Inicio ................ qué se ejecuta al cargar la página
 *
 *  REQUISITOS QUE CUBRE: funciones JS, arrays y matrices, objetos propios y
 *  predefinidos, manipulación del DOM, manipulación de ventanas y
 *  comunicación cliente-servidor (fetch).
 *
 *  Conceptos usados:
 *    - DOM: la representación de la página como un árbol de elementos que JS
 *      puede leer y modificar (document.querySelector, createElement...).
 *    - fetch: pide datos al servidor SIN recargar la página.
 *    - async/await: permite esperar la respuesta del servidor con código
 *      que se lee de arriba abajo.
 * ============================================================================
 */
'use strict';   // modo estricto: JavaScript avisa de errores comunes

// Función que se ejecuta a sí misma: así las variables de este archivo no
// "ensucian" el espacio global del navegador.
(function () {

  // ==========================================================================
  // 1. UTILIDADES
  // ==========================================================================

  /**
   * OBJETO PROPIO (objeto literal) con funciones de ayuda.
   */
  const Utils = {
    // $(selector): devuelve el PRIMER elemento que coincida con el selector CSS.
    // Ej.: $('#grid') -> el elemento con id="grid".  "root" permite buscar
    // dentro de otro elemento (por defecto, en toda la página).
    $: (sel, root = document) => root.querySelector(sel),

    // $$(selector): devuelve un ARRAY con TODOS los elementos que coincidan.
    // querySelectorAll devuelve una lista especial; Array.from la convierte en
    // array para poder usar forEach, map, filter...
    $$: (sel, root = document) => Array.from(root.querySelectorAll(sel)),

    // debounce(función, ms): devuelve una versión "retrasada" de la función.
    // Cada vez que se llama, cancela el temporizador anterior y programa otro:
    // la función solo se ejecuta cuando pasan "ms" milisegundos SIN nuevas
    // llamadas. Lo usamos para no buscar en el servidor con cada tecla.
    debounce(fn, ms) {
      let timer;                                   // guarda el temporizador pendiente
      return (...args) => {
        clearTimeout(timer);                       // cancela el anterior
        timer = setTimeout(() => fn(...args), ms); // programa uno nuevo
      };
    },

    // csrf(): lee el token de seguridad CSRF que Laravel pone en una etiqueta
    // <meta> del <head>. Los formularios que creamos con JS lo necesitan.
    csrf: () => document.querySelector('meta[name="csrf-token"]').content,
  };

  // Desestructuración: sacamos $ y $$ del objeto para escribir $('...') en vez
  // de Utils.$('...').
  const { $, $$ } = Utils;

  /**
   * el(): CREA un elemento del DOM de forma cómoda.
   *
   * @param {string} tag       Etiqueta HTML: 'div', 'button', 'a'...
   * @param {object} attrs     Atributos. Claves especiales:
   *                             class -> clase CSS
   *                             text  -> texto interior (seguro, no interpreta HTML)
   *                             onXXX -> evento (onclick, onmouseenter...)
   *                             resto -> atributo normal (href, src, type...)
   * @param {Node|Node[]} children  Elemento(s) hijo que se añaden dentro.
   * @returns {HTMLElement}    El elemento creado.
   *
   * Ejemplo: el('a', {href: '/x', text: 'Ir'})  ->  <a href="/x">Ir</a>
   */
  function el(tag, attrs = {}, children = []) {
    // createElement crea el elemento en memoria (todavía no está en la página).
    const node = document.createElement(tag);

    // Object.entries convierte {a:1, b:2} en [['a',1], ['b',2]] para recorrerlo.
    for (const [key, value] of Object.entries(attrs)) {
      if (key === 'class') node.className = value;                  // clase CSS
      else if (key === 'text') node.textContent = value;            // texto
      else if (key.startsWith('on')) {
        // 'onclick' -> slice(2) -> 'click': registramos un escuchador de evento.
        node.addEventListener(key.slice(2), value);
      } else node.setAttribute(key, value);                         // atributo normal
    }

    // [].concat(children) acepta un solo hijo o un array de hijos.
    // append() añade cada hijo dentro del elemento. Ignoramos los nulos.
    [].concat(children).forEach((child) => { if (child) node.append(child); });

    return node;
  }

  // ==========================================================================
  // 2. MENSAJES TEMPORALES
  // ==========================================================================

  /**
   * flash(): muestra un aviso arriba de la página que desaparece solo a los 4 s.
   * Demuestra los tres usos del DOM: AÑADE un elemento (prepend), lo configura
   * y lo ELIMINA (remove) pasado un tiempo.
   *
   * @param {string} message  Texto del aviso.
   * @param {string} type     'ok' (verde) o 'error' (rojo).
   */
  function flash(message, type = 'ok') {
    const box = $('#flash');            // contenedor definido en el layout
    if (!box) return;                   // si la página no lo tiene, no hacemos nada

    // Clases de Tailwind según el tipo: verde si todo va bien, rojo si hay error.
    const colors = type === 'ok'
      ? 'bg-green-100 border-green-300 text-green-800'
      : 'bg-red-100 border-red-300 text-red-800';

    const note = el('div', { class: `mb-4 rounded border px-4 py-3 ${colors}`, role: 'status', text: message });

    box.prepend(note);                          // AÑADIR: lo pone el primero
    setTimeout(() => note.remove(), 4000);      // ELIMINAR: a los 4000 ms (4 s)
    window.scrollTo({ top: 0, behavior: 'smooth' });  // sube suavemente para que se vea
  }

  // ==========================================================================
  // 3. LISTA "QUIERO VER"  (se guarda en el navegador con localStorage)
  // ==========================================================================

  /**
   * CLASE (objeto propio). Gestiona una lista de películas guardada en
   * localStorage, que es un pequeño almacén de texto del navegador.
   * La lista es un ARRAY DE OBJETOS: [{slug, title, year, url}, ...]
   */
  class Watchlist {
    // Constructor: se ejecuta con "new Watchlist()". Guarda el nombre de la
    // "clave" bajo la que se almacena la lista.
    constructor(key = 'mja_watchlist') { this.key = key; }

    // all(): devuelve el array con todas las películas guardadas.
    // localStorage solo guarda TEXTO, así que usamos JSON.parse para convertir
    // el texto en array. Si no hay nada guardado, devolvemos [] (lista vacía).
    // El try/catch evita que un fallo (texto corrupto, almacenamiento
    // bloqueado) rompa la página.
    all() {
      try { return JSON.parse(localStorage.getItem(this.key)) || []; } catch (e) { return []; }
    }

    // save(items): guarda el array. JSON.stringify lo convierte en texto.
    save(items) {
      try { localStorage.setItem(this.key, JSON.stringify(items)); } catch (e) { /* sin almacenamiento */ }
    }

    // has(slug): ¿está ya esta película? some() devuelve true si ALGÚN
    // elemento del array cumple la condición.
    has(slug) { return this.all().some((m) => m.slug === slug); }

    // add(película): la añade si no estaba. [...this.all(), movie] crea una
    // COPIA del array con la película nueva al final (operador "spread").
    add(movie) { if (!this.has(movie.slug)) this.save([...this.all(), movie]); }

    // remove(slug): filter() crea un array con todas MENOS la indicada.
    remove(slug) { this.save(this.all().filter((m) => m.slug !== slug)); }

    // toggle(película): si estaba la quita; si no, la añade. Devuelve true si
    // después de la operación está en la lista.
    toggle(movie) {
      if (this.has(movie.slug)) this.remove(movie.slug); else this.add(movie);
      return this.has(movie.slug);
    }

    // clear(): vacía la lista guardando un array vacío.
    clear() { this.save([]); }
  }

  // Creamos UN objeto de la clase para usarlo en todo el archivo.
  const watchlist = new Watchlist();

  /**
   * syncWatchButtons(): pone cada corazón de la página en su estado correcto
   * (♥ rojo si la película está en la lista, ♡ si no). MODIFICA elementos
   * existentes: su texto, su clase CSS y su título.
   */
  function syncWatchButtons() {
    $$('.js-watch').forEach((btn) => {
      const on = watchlist.has(btn.dataset.slug);        // dataset = atributos data-*
      btn.textContent = on ? '♥' : '♡';                  // cambia el texto
      btn.classList.toggle('text-red-600', on);          // añade/quita la clase roja
      btn.title = on ? 'Quitar de mi lista' : 'Añadir a mi lista';
    });
  }

  /**
   * renderWatchlist(): dibuja el panel lateral "Mi lista" a partir del array.
   * Crea un <li> por película (AÑADIR) y se puede quitar cada una (ELIMINAR).
   */
  function renderWatchlist() {
    const list = $('#watchlist');
    if (!list) return;                       // estas piezas solo existen en el catálogo
    const items = watchlist.all();

    // map() transforma cada película del array en un elemento <li>.
    // replaceChildren() sustituye TODO el contenido anterior por los nuevos.
    list.replaceChildren(...items.map((m) => el('li', { class: 'flex items-center justify-between gap-2' }, [
      el('a', { href: m.url, class: 'text-indigo-600 hover:underline', text: `${m.title} (${m.year})` }),
      el('button', {
        type: 'button', class: 'text-red-600 text-sm', title: 'Quitar de la lista', text: '✕',
        // Al pulsar ✕: la quita del array, redibuja el panel y los corazones.
        onclick: () => { watchlist.remove(m.slug); renderWatchlist(); syncWatchButtons(); },
      }),
    ])));

    // Actualiza el contador y muestra/oculta el mensaje de lista vacía y el
    // botón "Vaciar lista" (propiedad hidden).
    $('#watchlist-count').textContent = items.length;
    $('#watchlist-empty').hidden = items.length > 0;
    $('#watchlist-clear').hidden = items.length === 0;
  }

  /**
   * bindWatch(): asocia el clic de un botón corazón con la lista.
   * "Bind" significa "enlazar" el elemento con su comportamiento.
   */
  function bindWatch(btn) {
    btn.addEventListener('click', () => {
      // El botón lleva los datos de la película en atributos data-*.
      // Desestructuramos el objeto dataset en cuatro variables.
      const { slug, title, year, url } = btn.dataset;
      const added = watchlist.toggle({ slug, title, year, url });
      flash(added ? `«${title}» añadida a tu lista.` : `«${title}» quitada de tu lista.`);
      syncWatchButtons();
      renderWatchlist();
    });
  }

  // Botón "Vaciar lista": pide confirmación con window.confirm (ventana del
  // navegador) antes de borrar. confirm() devuelve true si pulsan "Aceptar".
  const clearBtn = $('#watchlist-clear');
  if (clearBtn) {
    clearBtn.addEventListener('click', () => {
      if (window.confirm('¿Vaciar toda tu lista «Quiero ver»?')) {
        watchlist.clear(); renderWatchlist(); syncWatchButtons();
      }
    });
  }

  // ==========================================================================
  // 4. CATÁLOGO: TARJETAS DINÁMICAS Y BUSCADOR EN VIVO
  // ==========================================================================

  /**
   * cardNode(): construye la tarjeta de UNA película como elemento del DOM.
   * Es la versión JavaScript de resources/views/movies/_card.blade.php; se usa
   * cuando el buscador en vivo recibe resultados nuevos.
   *
   * @param {object} m  Película en JSON: {slug, title, year, genres, avg, count, poster, url}
   * @returns {HTMLElement}  El <div> de la tarjeta.
   */
  function cardNode(m) {
    // Cartel: imagen si existe; si no, un recuadro con la inicial del título.
    const poster = m.poster
      ? el('img', { src: m.poster, alt: `Cartel de ${m.title}`, loading: 'lazy', class: 'w-full h-full object-cover',
                    style: 'width:100%;height:100%;object-fit:cover;display:block' })
      : el('div', { class: 'w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-700 to-purple-900 text-white text-5xl font-bold',
                    text: m.title.charAt(0).toUpperCase() });

    // Enlace a la ficha con cartel, título, año/géneros y nota.
    const link = el('a', { href: m.url, class: 'flex flex-col' }, [
      el('div', { class: 'aspect-[2/3]', style: 'aspect-ratio:2/3;overflow:hidden' }, poster),
      el('div', { class: 'p-3' }, [
        el('h3', { class: 'font-semibold leading-tight', text: m.title }),
        el('p', { class: 'text-sm text-gray-500', text: `${m.year} · ${m.genres.join(', ')}` }),
        // toFixed(1): una decimal. Si no hay votos, "Sin valoraciones".
        el('p', { class: 'mt-1 text-sm', text: m.count ? `★ ${m.avg.toFixed(1)} (${m.count})` : 'Sin valoraciones' }),
      ]),
    ]);

    // Botón corazón con los datos de la película en atributos data-*.
    const btn = el('button', {
      type: 'button', class: 'js-watch absolute top-2 right-2 bg-white rounded-full w-8 h-8 shadow text-lg leading-none',
      'data-slug': m.slug, 'data-title': m.title, 'data-year': m.year, 'data-url': m.url, text: '♡',
    });
    bindWatch(btn);   // le damos su comportamiento

    return el('div', { class: 'relative bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden', 'data-slug': m.slug }, [link, btn]);
  }

  // --- BUSCADOR EN VIVO: solo existe en la página del catálogo ---
  const form = $('#search-form');
  if (form) {
    const grid = $('#grid');                 // contenedor de las tarjetas
    const pagination = $('#pagination');     // enlaces de paginación (HTML del servidor)
    const status = $('#search-status');      // línea de texto bajo el buscador

    /**
     * runSearch(): lee el formulario, pide los resultados al servidor y
     * redibuja las tarjetas. Es "async" porque espera respuestas con await.
     */
    const runSearch = async () => {
      // FormData lee todos los campos del formulario; URLSearchParams los
      // convierte en parámetros de URL (q=matrix&year=1999...).
      const params = new URLSearchParams(new FormData(form));
      // Quitamos los parámetros vacíos para no enviar "year=" sin valor.
      [...params.keys()].forEach((k) => { if (!params.get(k)) params.delete(k); });

      try {
        // fetch hace una petición GET a /buscar y "await" espera la respuesta.
        // Accept: application/json le dice a Laravel que queremos JSON.
        const res = await fetch(`${form.dataset.searchUrl}?${params}`, { headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);      // error del servidor

        // res.json() convierte el texto JSON recibido en un objeto JavaScript.
        // Desestructuramos: "total" (número) y "data" (array de películas).
        const { total, data } = await res.json();

        // data.map(cardNode) crea un elemento por película; replaceChildren
        // sustituye las tarjetas anteriores por las nuevas (AÑADE y ELIMINA).
        grid.replaceChildren(...data.map(cardNode));

        if (pagination) pagination.hidden = true;                 // ocultamos la paginación
        status.textContent = total ? `${total} película(s) encontradas` : 'No se han encontrado películas con esos criterios.';

        // Cambia la URL del navegador (?q=...) sin recargar la página.
        window.history.replaceState(null, '', `?${params}`);
        syncWatchButtons();                                       // corazones de las tarjetas nuevas
      } catch (err) {
        // Si algo falla (sin conexión, error...), avisamos; el botón "Buscar"
        // sigue funcionando con la recarga normal.
        status.textContent = 'No se pudo actualizar la búsqueda. Pulsa «Buscar».';
      }
    };

    // Versión con retardo de 300 ms: busca cuando el usuario hace una pausa.
    const live = Utils.debounce(runSearch, 300);

    // A cada campo del formulario le asignamos el evento adecuado:
    //  - desplegables (SELECT) -> 'change' (cuando eligen otra opción)
    //  - cuadros de texto/número -> 'input' (con cada tecla)
    $$('input, select', form).forEach((ctrl) => {
      ctrl.addEventListener(ctrl.tagName === 'SELECT' ? 'change' : 'input', live);
    });
  }

  // ==========================================================================
  // 5. FICHA DE PELÍCULA
  // ==========================================================================

  /**
   * drawDistribution(): dibuja el gráfico de barras de notas (5★ a 1★).
   *
   * @param {number[]} values  Array con cuántas valoraciones hay de 1★, 2★, ... 5★.
   *                           Ej.: [0, 1, 3, 2, 5]
   */
  function drawDistribution(values) {
    const box = $('#distribution');
    if (!box) return;

    // reduce() recorre el array acumulando: aquí suma todos los valores.
    const total = values.reduce((a, b) => a + b, 0);
    const rows = [];

    // Bucle de la última posición a la primera, para mostrar 5★ arriba.
    for (let i = values.length - 1; i >= 0; i--) {
      // Porcentaje de esta nota (Math.round redondea). Evita dividir entre 0.
      const pct = total ? Math.round((values[i] * 100) / total) : 0;

      // Cada fila: "5★" + barra gris con barra amarilla proporcional + cantidad.
      rows.push(el('div', { class: 'flex items-center gap-2 text-sm' }, [
        el('span', { class: 'w-8', text: `${i + 1}★` }),
        el('div', { class: 'flex-1 rounded', style: 'flex:1;background:#e5e7eb;height:8px;border-radius:4px' }, [
          el('div', { style: `width:${pct}%;background:#fbbf24;height:8px;border-radius:4px` }),
        ]),
        el('span', { class: 'w-10 text-right text-gray-500', text: String(values[i]) }),
      ]));
    }

    box.replaceChildren(...rows);   // sustituye el gráfico anterior por el nuevo
  }

  /**
   * applyStats(): actualiza en pantalla nota media, número de votos, etiqueta y
   * gráfico con los datos que devuelve el servidor tras valorar o borrar.
   *
   * @param {object} data  JSON del servidor: {avg, count, label, distribution}
   */
  function applyStats(data) {
    // MODIFICA el texto de elementos existentes.
    $('#avg').textContent = data.count ? data.avg.toFixed(1) : '—';
    $('#count').textContent = data.count;
    $('#label').textContent = data.count ? `· ${data.label}` : '';
    drawDistribution(data.distribution);
  }

  /**
   * bindDelete(): hace que un formulario "Eliminar" borre la valoración con
   * fetch, sin recargar. Si algo falla, lo envía de forma normal.
   *
   * @param {HTMLFormElement} formEl  Formulario con el botón Eliminar.
   */
  function bindDelete(formEl) {
    formEl.addEventListener('submit', async (e) => {
      e.preventDefault();   // cancela el envío normal (que recargaría la página)

      // Ventana de confirmación del navegador.
      if (!window.confirm('¿Eliminar esta valoración?')) return;

      try {
        // El formulario incluye _method=DELETE y el token CSRF; lo enviamos por POST.
        const res = await fetch(formEl.action, {
          method: 'POST', body: new FormData(formEl),
          headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (!res.ok) throw new Error();
        const data = await res.json();

        // ELIMINAR: closest('article') sube hasta el <article> de la opinión
        // y remove() lo quita de la página.
        formEl.closest('article').remove();

        // Si ya no queda ninguna opinión, AÑADE el mensaje "Sé el primero".
        if (!$('#ratings-list article')) {
          $('#ratings-list').append(el('p', { id: 'no-ratings', class: 'text-gray-500', text: 'Sé el primero en opinar.' }));
        }
        applyStats(data);      // recalcula media y gráfico
        flash(data.message);
      } catch (err) {
        formEl.submit();       // plan B: envío normal con recarga
      }
    });
  }

  /**
   * ratingNode(): construye el elemento <article> de UNA opinión.
   *
   * @param {object} r  {id, score, comment, user, date, delete_url, mine}
   */
  function ratingNode(r) {
    const article = el('article', { class: 'border-b last:border-0 py-3', 'data-rating-id': r.id }, [
      el('div', { class: 'flex items-center justify-between' }, [
        el('p', {}, [
          el('strong', { text: `${r.user} ` }),
          // repeat(n) repite el texto n veces: estrellas llenas y vacías.
          el('span', { class: 'text-amber-500', text: '★'.repeat(r.score) }),
          el('span', { class: 'text-gray-300', text: '★'.repeat(5 - r.score) }),
        ]),
        el('span', { class: 'text-xs text-gray-400', text: r.date }),
      ]),
      // Solo se añade el comentario si existe (si es null, el() lo ignora).
      r.comment ? el('p', { class: 'mt-1 text-gray-700', text: r.comment }) : null,
    ]);

    // Si la opinión es del usuario conectado, añadimos su botón Eliminar.
    if (r.mine) {
      const del = el('form', { method: 'POST', action: r.delete_url, class: 'js-delete' }, [
        el('input', { type: 'hidden', name: '_token', value: Utils.csrf() }),     // token de seguridad
        el('input', { type: 'hidden', name: '_method', value: 'DELETE' }),         // simula DELETE
        el('button', { class: 'text-xs text-red-600 hover:underline mt-1', text: 'Eliminar' }),
      ]);
      bindDelete(del);
      article.append(del);
    }
    return article;
  }

  /**
   * upsertRating(): "update or insert". Si la opinión ya estaba en la lista la
   * SUSTITUYE (MODIFICA); si no, la AÑADE al principio.
   */
  function upsertRating(r) {
    const list = $('#ratings-list');
    const empty = $('#no-ratings');
    if (empty) empty.remove();                               // quita "Sé el primero..."

    // Busca una opinión con ese id (atributo data-rating-id).
    const old = $(`[data-rating-id="${r.id}"]`, list);
    const fresh = ratingNode(r);

    // Si existía la reemplaza; si no, la pone la primera.
    if (old) old.replaceWith(fresh); else list.prepend(fresh);
  }

  // Los botones Eliminar que ya vienen en el HTML del servidor también usan fetch.
  $$('form.js-delete').forEach(bindDelete);

  // --- SELECTOR DE ESTRELLAS INTERACTIVO ---
  const picker = $('#star-picker');
  if (picker) {
    const input = $('#score-input');    // campo oculto que enviará la nota al servidor
    const label = $('#star-label');     // texto bajo las estrellas

    // MATRIZ (array de arrays): cada fila es [número, texto].
    const LABELS = [['1', 'Mala'], ['2', 'Floja'], ['3', 'Correcta'], ['4', 'Muy buena'], ['5', 'Excelente']];

    // Nota ya elegida (0 si no hay). parseInt convierte texto en número entero.
    let current = parseInt(input.value, 10) || 0;

    /**
     * paint(n): pinta n estrellas llenas y el resto vacías. MODIFICA texto y
     * clases de los 5 botones, y el texto de la etiqueta (usa la matriz).
     */
    const paint = (n) => {
      $$('button', picker).forEach((b, i) => {      // i = posición del botón (0 a 4)
        b.textContent = i < n ? '★' : '☆';          // llena si su posición es menor que n
        b.classList.toggle('text-amber-500', i < n);   // amarilla si está llena
        b.classList.toggle('text-gray-300', i >= n);   // gris si está vacía
      });
      // LABELS[n - 1][1] = columna 1 (el texto) de la fila n-1 de la matriz.
      label.textContent = n ? `${n}/5 · ${LABELS[n - 1][1]}` : 'Elige una puntuación';
    };

    // Recorremos la matriz y CREAMOS un botón por cada fila. La desestructuración
    // [value, text] separa las dos columnas de la fila.
    LABELS.forEach(([value, text]) => {
      const n = Number(value);                      // texto '3' -> número 3
      picker.append(el('button', {
        type: 'button', class: 'text-4xl leading-none', title: text, 'aria-label': `${n} estrellas`,
        onmouseenter: () => paint(n),               // ratón encima: previsualiza
        onfocus: () => paint(n),                    // teclado (Tab): previsualiza
        // Clic: recuerda la nota (current) y la guarda en el campo oculto.
        onclick: () => { current = n; input.value = n; paint(n); },
      }));
    });

    // Al sacar el ratón, vuelve a mostrar la nota realmente elegida.
    picker.addEventListener('mouseleave', () => paint(current));
    paint(current);   // estado inicial
  }

  // --- VALORAR SIN RECARGAR LA PÁGINA (fetch POST) ---
  const rform = $('#rating-form');
  if (rform) {
    rform.addEventListener('submit', async (e) => {
      e.preventDefault();   // evita el envío normal (recarga)

      // Validación en el CLIENTE: sin nota no hace falta molestar al servidor.
      if (!$('#score-input').value) { flash('Elige una puntuación de 1 a 5 estrellas.', 'error'); return; }

      try {
        // Enviamos el formulario por POST. FormData incluye nota, comentario y
        // el token CSRF. Accept: JSON => el servidor responde con JSON.
        const res = await fetch(rform.action, {
          method: 'POST', body: new FormData(rform),
          headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const data = await res.json();

        // Si el servidor rechaza los datos (error 422), mostramos sus mensajes.
        // Object.values(...).flat().join(' ') junta todos los errores en un texto.
        if (!res.ok) {
          flash(Object.values(data.errors || {}).flat().join(' ') || data.message || 'No se pudo guardar.', 'error');
          return;
        }

        applyStats(data);              // actualiza media, votos y gráfico
        upsertRating(data.rating);     // añade o sustituye la opinión en la lista
        flash(data.message);           // "Tu valoración se ha guardado."
      } catch (err) {
        rform.submit();                // plan B: envío normal si falla fetch
      }
    });
  }

  // ==========================================================================
  // 6. MANIPULACIÓN DE VENTANAS
  // ==========================================================================

  // Tráiler en VENTANA EMERGENTE: para cada enlace con el atributo data-popup...
  $$('a[data-popup]').forEach((a) => {
    a.addEventListener('click', (e) => {
      const w = 800; const h = 500;    // tamaño de la ventana
      // window.screen da el tamaño de la pantalla; con él calculamos la
      // posición para que la ventana quede CENTRADA.
      const left = Math.round((window.screen.width - w) / 2);
      const top = Math.round((window.screen.height - h) / 2);

      // window.open(url, nombre, características) abre una ventana nueva.
      const win = window.open(a.href, 'trailer', `width=${w},height=${h},left=${left},top=${top},resizable=yes,scrollbars=yes`);

      // Si se abrió, cancelamos el comportamiento normal del enlace (abrir una
      // pestaña) y le damos el foco. Si el navegador la bloqueó, win es null y
      // el enlace funciona como siempre.
      if (win) { e.preventDefault(); win.focus(); }
    });
  });

  // Botón "Volver": usa el historial del navegador.
  const back = $('#btn-back');
  if (back) {
    back.addEventListener('click', () => {
      // history.length > 1 => hay una página anterior a la que volver.
      if (window.history.length > 1) window.history.back();
      else window.location.href = back.dataset.home;   // si no, va al catálogo
    });
  }

  // ==========================================================================
  // 7. INICIO: lo que se ejecuta al cargar la página
  // ==========================================================================
  // (el script se carga con "defer": el HTML ya está listo cuando llega aquí)

  // Si hay gráfico de distribución, lo dibuja con los datos que el servidor
  // dejó en el atributo data-values (texto JSON -> array con JSON.parse).
  const dist = $('#distribution');
  if (dist) drawDistribution(JSON.parse(dist.dataset.values));

  // Da comportamiento a los corazones que ya vienen en el HTML del servidor.
  $$('.js-watch').forEach(bindWatch);

  // Pone los corazones en su estado correcto y dibuja el panel de la lista.
  syncWatchButtons();
  renderWatchlist();
})();
