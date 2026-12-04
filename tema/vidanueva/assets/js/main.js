/*!
 * Vida Nueva 101.9 FM — interacciones del sitio
 * Menú, slider, "al aire ahora", programación por día, videos, formularios
 * y navegación entre páginas sin cortar la radio.
 */
(function () {
  'use strict';

  var RP = window.RadioPlayer;
  var VN = window.VN || {};
  var minutos = function (hm) { var p = String(hm).split(':'); return (+p[0] || 0) * 60 + (+p[1] || 0); };
  var sonando = function () { return RP && RP.motor().deseado; };

  /* ---------- Estado del reproductor en la página ---------- */
  var radioActiva = false;
  function pintarBotones() {
    document.body.classList.toggle('vn-sonando', radioActiva);
    document.querySelectorAll('.vn-envivo__txt').forEach(function (t) {
      t.textContent = radioActiva ? 'Pausar radio' : 'Escuchar en vivo';
    });
    document.querySelectorAll('.vn-envivo__corto').forEach(function (t) {
      t.textContent = radioActiva ? 'Pausar' : 'En vivo';
    });
  }
  if (RP) {
    RP.escuchar(function (info) {
      radioActiva = info.estado === 'reproduciendo' || info.estado === 'cargando';
      pintarBotones();
    });
  }

  /* ---------- Clics (delegados: funcionan aunque cambie el contenido) ---------- */
  document.addEventListener('click', function (e) {
    var t = e.target;

    var btnMenu = t.closest('.vn-menu-btn');
    if (btnMenu) {
      var nav = document.getElementById('vn-nav');
      var abierto = nav.classList.toggle('is-abierto');
      btnMenu.setAttribute('aria-expanded', abierto ? 'true' : 'false');
      btnMenu.setAttribute('aria-label', abierto ? 'Cerrar menú' : 'Abrir menú');
      return;
    }

    var play = t.closest('[data-vn-play]');
    if (play && RP) {
      e.preventDefault();
      var m = RP.motor();
      if (play.classList.contains('vn-envivo') && m.deseado) m.detener();
      else if (!m.deseado) m.reproducir();
      return;
    }

    var video = t.closest('a[data-yt]');
    if (video && !e.ctrlKey && !e.metaKey && !e.shiftKey) {
      e.preventDefault();
      abrirVideo(video.getAttribute('data-yt'), video.getAttribute('data-titulo') || '');
      return;
    }

    var flecha = t.closest('.vn-slider__flecha');
    if (flecha && slider) { slider.mover(+flecha.getAttribute('data-dir'), true); return; }
    var punto = t.closest('.vn-slider__punto');
    if (punto && slider) { slider.ir(+punto.getAttribute('data-ir'), true); return; }

    var tab = t.closest('.vn-tab');
    if (tab) { elegirDia(+tab.getAttribute('data-dia'), true); return; }

    if (t.closest('.vn-modal__cerrar') || t === modal) { cerrarVideo(); return; }

    var enlace = t.closest('a[href]');
    if (enlace && sonando() && navegable(enlace, e)) {
      e.preventDefault();
      cargar(enlace.href, true);
    }
  });

  /* ---------- Slider ---------- */
  var slider = null;
  function crearSlider(el) {
    var slides = el.querySelectorAll('.vn-slide');
    var puntos = el.querySelectorAll('.vn-slider__punto');
    var n = slides.length, i = 0, timer = null, pausado = false, detenido = false;
    function ir(k, usuario) {
      i = (k + n) % n;
      slides.forEach(function (s, j) {
        s.classList.toggle('is-activa', j === i);
        if (j === i) s.removeAttribute('aria-hidden'); else s.setAttribute('aria-hidden', 'true');
      });
      puntos.forEach(function (p, j) { p.classList.toggle('is-activo', j === i); if (j === i) p.setAttribute('aria-current', 'true'); else p.removeAttribute('aria-current'); });
      if (usuario) reiniciar();
    }
    function reiniciar() {
      clearInterval(timer);
      if (n > 1 && !detenido) timer = setInterval(function () { if (!pausado && !document.hidden) ir(i + 1); }, 6000);
    }
    el.addEventListener('mouseenter', function () { pausado = true; });
    el.addEventListener('mouseleave', function () { pausado = false; });
    el.addEventListener('focusin', function () { pausado = true; });
    el.addEventListener('focusout', function () { pausado = false; });
    var x0 = null;
    el.addEventListener('pointerdown', function (e) { x0 = e.clientX; });
    el.addEventListener('pointerup', function (e) {
      if (x0 === null) return;
      var dx = e.clientX - x0; x0 = null;
      if (Math.abs(dx) > 50) ir(i + (dx < 0 ? 1 : -1), true);
    });
    reiniciar();
    return {
      ir: ir,
      mover: function (d, u) { ir(i + d, u); },
      indicePorPrograma: function (id) {
        for (var j = 0; j < n; j++) if (slides[j].getAttribute('data-programa') === String(id)) return j;
        return -1;
      },
      destruir: function () { detenido = true; clearInterval(timer); }
    };
  }

  /* ---------- "Al aire ahora" ---------- */
  function marcarAlAire(inicio) {
    if (!RP) return;
    var reloj = RP.reloj();
    var actual = RP.programaActual();
    document.querySelectorAll('.vn-slide').forEach(function (s) {
      var tag = s.querySelector('.vn-slide__vivo');
      if (tag) tag.hidden = !(actual && s.getAttribute('data-programa') === String(actual.id));
    });
    if (inicio && actual && slider) {
      var k = slider.indicePorPrograma(actual.id);
      if (k > -1) slider.ir(k);
    }
    document.querySelectorAll('.vn-agenda__item').forEach(function (li) {
      var hoy = +li.getAttribute('data-dia') === reloj.dia;
      var ini = minutos(li.getAttribute('data-inicio')), fin = minutos(li.getAttribute('data-fin'));
      var alAire = hoy && reloj.min >= ini && reloj.min < fin;
      li.classList.toggle('is-al-aire', alAire);
      li.classList.toggle('is-pasado', hoy && reloj.min >= fin);
      var tag = li.querySelector('.vn-agenda__vivo');
      if (tag) tag.hidden = !alAire;
    });
  }
  setInterval(function () { marcarAlAire(false); }, 60000);

  /* ---------- Programación: pestañas por día ---------- */
  function elegirDia(dia, enfocar) {
    var tabs = document.querySelector('.vn-tabs');
    if (!tabs) return;
    tabs.classList.add('is-listo');
    tabs.querySelectorAll('.vn-tab').forEach(function (b) {
      var sel = +b.getAttribute('data-dia') === dia;
      b.setAttribute('aria-selected', sel ? 'true' : 'false');
      b.tabIndex = sel ? 0 : -1;
      if (sel && enfocar) b.focus();
    });
    document.querySelectorAll('.vn-dia').forEach(function (p) { p.hidden = +p.getAttribute('data-dia') !== dia; });
  }
  document.addEventListener('keydown', function (e) {
    var tab = e.target.closest && e.target.closest('.vn-tab');
    if (!tab || (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft')) return;
    var todos = Array.prototype.slice.call(document.querySelectorAll('.vn-tab'));
    var k = todos.indexOf(tab) + (e.key === 'ArrowRight' ? 1 : -1);
    var sig = todos[(k + todos.length) % todos.length];
    elegirDia(+sig.getAttribute('data-dia'), true);
  });

  /* ---------- Videos en ventana ---------- */
  var modal = document.getElementById('vn-modal');
  var reanudar = false;
  function abrirVideo(id, titulo) {
    if (!modal || typeof modal.showModal !== 'function') {
      window.open('https://www.youtube.com/watch?v=' + encodeURIComponent(id), '_blank', 'noopener');
      return;
    }
    if (sonando()) { reanudar = true; RP.motor().detener(); }
    var cont = modal.querySelector('.vn-modal__video');
    var ifr = document.createElement('iframe');
    ifr.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0&modestbranding=1';
    ifr.title = titulo || 'Video';
    ifr.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
    ifr.allowFullscreen = true;
    cont.innerHTML = '';
    cont.appendChild(ifr);
    modal.querySelector('.vn-modal__titulo').textContent = titulo;
    modal.showModal();
  }
  function cerrarVideo() { if (modal && modal.open) modal.close(); }
  if (modal) {
    modal.addEventListener('close', function () {
      modal.querySelector('.vn-modal__video').innerHTML = '';
      if (reanudar) { reanudar = false; RP.motor().reproducir(); }
    });
  }

  /* ---------- Formularios de peticiones ---------- */
  document.addEventListener('submit', function (e) {
    var f = e.target;
    if (f.matches('.vn-form') && window.fetch && window.FormData) {
      e.preventDefault();
      var estado = f.querySelector('.vn-form__estado');
      f.classList.add('is-enviando');
      estado.textContent = 'Enviando…';
      fetch(f.getAttribute('action'), { method: 'POST', body: new FormData(f), credentials: 'same-origin', headers: { 'X-Requested-With': 'fetch' } })
        .then(function (r) { return r.json(); })
        .then(function (j) { estado.textContent = j.mensaje; if (j.ok) f.reset(); })
        .catch(function () { estado.textContent = 'No se pudo enviar. Revisa tu conexión e intenta de nuevo.'; })
        .finally(function () { f.classList.remove('is-enviando'); });
      return;
    }
    if (f.matches('[data-vn-filtros]') && sonando()) {
      e.preventDefault();
      var url = new URL(f.getAttribute('action'), location.href);
      new FormData(f).forEach(function (v, k) { if (v) url.searchParams.set(k, v); });
      cargar(url.href, true);
    }
  });

  /* ---------- Navegación sin cortar la radio ---------- */
  // Mientras la radio suena, las páginas del sitio se cargan sin recargar el navegador.
  function navegable(a, e) {
    if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return false;
    if (a.target && a.target !== '_self') return false;
    if (a.hasAttribute('download') || a.hasAttribute('data-no-ajax') || a.closest('#wpadminbar')) return false;
    var u = new URL(a.href, location.href);
    if (u.origin !== location.origin) return false;
    if (u.pathname === location.pathname && u.search === location.search && u.hash) return false;
    if (/\/(wp-admin|wp-login\.php|wp-json|feed)(\/|$)|\.(pdf|jpe?g|png|gif|webp|zip|mp3|docx?|xlsx?)$/i.test(u.pathname)) return false;
    if (/[?&](ical|feed|download)=/i.test(u.search)) return false;
    return true;
  }

  var barra = null;
  function cargar(url, guardar) {
    document.body.classList.add('vn-cargando');
    if (!barra) { barra = document.createElement('div'); barra.className = 'vn-progreso'; document.body.appendChild(barra); }
    barra.style.width = '30%';
    fetch(url, { credentials: 'same-origin', headers: { 'X-VN-Ajax': '1' } })
      .then(function (r) {
        var tipo = r.headers.get('content-type') || '';
        if (!r.ok || tipo.indexOf('text/html') === -1 || new URL(r.url).origin !== location.origin) throw new Error('normal');
        barra.style.width = '70%';
        return r.text().then(function (html) { return { html: html, url: r.url }; });
      })
      .then(function (res) {
        var doc = new DOMParser().parseFromString(res.html, 'text/html');
        var nuevo = doc.getElementById('vn-contenido');
        if (!nuevo) throw new Error('normal');
        ['vn-cabecera', 'vn-contenido', 'vn-pie'].forEach(function (id) {
          var a = document.getElementById(id), b = doc.getElementById(id);
          if (a && b) a.innerHTML = b.innerHTML;
        });
        document.title = doc.title;
        var clases = doc.body.className;
        document.body.className = clases;
        if (guardar) history.pushState({ vn: true }, '', res.url);
        return cargarRecursos(doc);
      })
      .then(function () {
        var u = new URL(location.href);
        var destino = u.hash && document.getElementById(u.hash.slice(1));
        if (destino) destino.scrollIntoView(); else window.scrollTo(0, 0);
        document.getElementById('vn-contenido').focus({ preventScroll: true });
        iniciarPagina();
        document.dispatchEvent(new CustomEvent('vn:pagina'));
      })
      .catch(function () { location.href = url; })
      .finally(function () {
        document.body.classList.remove('vn-cargando');
        if (barra) { barra.style.width = '100%'; setTimeout(function () { barra.style.width = '0'; }, 250); }
      });
  }

  // Agrega estilos y scripts que la nueva página necesita y que aún no están cargados.
  function cargarRecursos(doc) {
    doc.querySelectorAll('link[rel="stylesheet"]').forEach(function (l) {
      if (!document.querySelector('link[rel="stylesheet"][href="' + CSS.escape(l.getAttribute('href')) + '"]')) {
        document.head.appendChild(l.cloneNode());
      }
    });
    doc.querySelectorAll('style[id]').forEach(function (s) {
      if (!document.getElementById(s.id)) document.head.appendChild(s.cloneNode(true));
    });
    var pendientes = [];
    doc.querySelectorAll('script').forEach(function (s) {
      if (s.closest('#vn-contenido') || s.closest('#vn-cabecera') || s.closest('#vn-pie')) { pendientes.push(s); return; }
      var src = s.getAttribute('src');
      if (src ? document.querySelector('script[src="' + CSS.escape(src) + '"]') : (!s.id || document.getElementById(s.id))) return;
      pendientes.push(s);
    });
    return pendientes.reduce(function (cadena, s) {
      return cadena.then(function () {
        return new Promise(function (ok) {
          var n = document.createElement('script');
          Array.prototype.forEach.call(s.attributes, function (a) { n.setAttribute(a.name, a.value); });
          if (s.src) { n.onload = n.onerror = ok; n.async = false; } else { n.textContent = s.textContent; }
          var viejo = s.id && document.getElementById(s.id);
          if (viejo && viejo.tagName === 'SCRIPT') viejo.remove();
          document.body.appendChild(n);
          if (!s.src) ok();
        });
      });
    }, Promise.resolve());
  }

  history.replaceState({ vn: true }, '', location.href);
  window.addEventListener('popstate', function (e) {
    if (e.state && e.state.vn) {
      if (sonando()) cargar(location.href, false); else location.reload();
    }
  });

  /* ---------- Inicio de cada página ---------- */
  function iniciarPagina() {
    if (slider) slider.destruir();
    var el = document.querySelector('.vn-slider');
    slider = el ? crearSlider(el) : null;
    marcarAlAire(true);
    pintarBotones();
    if (document.querySelector('.vn-tabs') && RP) elegirDia(RP.reloj().dia, false);
    var nav = document.getElementById('vn-nav');
    if (nav) nav.classList.remove('is-abierto');
  }
  iniciarPagina();
})();
