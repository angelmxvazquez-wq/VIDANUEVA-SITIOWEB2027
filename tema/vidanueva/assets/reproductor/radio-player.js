/*!
 * Reproductor HTML5 — Vida Nueva 101.9 FM
 * Uso: <div data-radio-player></div>  (+ config.js, radio-player.css, radio-player.js)
 * Variantes: data-rp-layout="barra" (fija abajo) | "tarjeta" (vertical) | sin atributo (horizontal adaptable)
 */
(function () {
  'use strict';

  var DIAS = { dom: 0, lun: 1, mar: 2, mie: 3, jue: 4, vie: 5, sab: 6 };
  var ICONOS = {
    play: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86A1 1 0 0 0 8 5.14z"/></svg>',
    pause: '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6.5" y="5" width="4" height="14" rx="1"/><rect x="13.5" y="5" width="4" height="14" rx="1"/></svg>',
    loading: '<svg viewBox="0 0 24 24" class="rp-girar" aria-hidden="true"><path d="M12 3a9 9 0 1 0 9 9" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>',
    vol: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9H4z"/><path d="M16 8.5a5 5 0 0 1 0 7M18.5 6a8.5 8.5 0 0 1 0 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    mute: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9H4z"/><path d="M16.5 9.5l5 5m0-5l-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>'
  };

  /* ---------- Utilidades ---------- */
  function minutos(hm) {
    var p = String(hm || '0:0').split(':');
    return (parseInt(p[0], 10) || 0) * 60 + (parseInt(p[1], 10) || 0);
  }
  function quitarAcentos(s) {
    return String(s).toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
  }
  function normalizarDias(d) {
    if (d == null || d === 'todos' || (Array.isArray(d) && d.indexOf('todos') > -1)) return [0, 1, 2, 3, 4, 5, 6];
    return [].concat(d).map(function (x) {
      return typeof x === 'number' ? x : DIAS[quitarAcentos(x).slice(0, 3)];
    }).filter(function (x) { return x != null; });
  }
  function conAntiCache(url) {
    return url + (url.indexOf('?') > -1 ? '&' : '?') + '_=' + Date.now();
  }
  function obtenerRuta(obj, ruta) {
    if (!ruta) return undefined;
    return String(ruta).split('.').reduce(function (o, k) { return o == null ? o : o[k]; }, obj);
  }
  function separarTitulo(texto) {
    texto = (texto || '').trim();
    if (!texto) return null;
    var i = texto.indexOf(' - ');
    if (i > 0) return { artista: texto.slice(0, i).trim(), titulo: texto.slice(i + 3).trim() };
    return { artista: '', titulo: texto };
  }
  function getJSON(url, antiCache) {
    var ctrl = typeof AbortController !== 'undefined' ? new AbortController() : null;
    var t = setTimeout(function () { if (ctrl) ctrl.abort(); }, 8000);
    return fetch(antiCache === false ? url : conAntiCache(url), { cache: 'no-store', signal: ctrl && ctrl.signal })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .finally(function () { clearTimeout(t); });
  }
  // "06:30" -> "6:30 a. m."
  function hhmm(hm) {
    var m = minutos(hm) % 1440, h = Math.floor(m / 60);
    return ((h % 12) || 12) + ':' + String(m % 60).padStart(2, '0') + (h < 12 ? ' a. m.' : ' p. m.');
  }
  function rango(a, b) {
    var x = hhmm(a), y = hhmm(b);
    return x.slice(-5) === y.slice(-5) ? x.slice(0, -6) + ' a ' + y : x + ' a ' + y;
  }

  /* ---------- Reloj y programación ---------- */
  // Devuelve { dia: 0-6 (0 = domingo), min: minutos desde medianoche } en la zona horaria de la estación.
  // Para probar horarios: añade ?simular=2026-12-07T07:30 a la URL de la página.
  function relojEstacion(zona) {
    var sim = new URLSearchParams(location.search).get('simular');
    var m = sim && sim.match(/^(\d{4})-(\d{2})-(\d{2})[T ](\d{2}):(\d{2})/);
    if (m) {
      return { dia: new Date(Date.UTC(+m[1], +m[2] - 1, +m[3])).getUTCDay(), min: +m[4] * 60 + +m[5] };
    }
    var p = {};
    try {
      new Intl.DateTimeFormat('en-US', { timeZone: zona, weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' })
        .formatToParts(new Date()).forEach(function (x) { p[x.type] = x.value; });
    } catch (e) {
      var d = new Date();
      return { dia: d.getDay(), min: d.getHours() * 60 + d.getMinutes() };
    }
    return {
      dia: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(p.weekday),
      min: (parseInt(p.hour, 10) % 24) * 60 + parseInt(p.minute, 10)
    };
  }

  function programaActual(lista, reloj) {
    var ayer = (reloj.dia + 6) % 7;
    for (var i = 0; i < (lista || []).length; i++) {
      var p = lista[i], ini = minutos(p.inicio), fin = minutos(p.fin), dias = normalizarDias(p.dias);
      if (fin > ini) {
        if (dias.indexOf(reloj.dia) > -1 && reloj.min >= ini && reloj.min < fin) return p;
      } else { // cruza la medianoche
        if ((dias.indexOf(reloj.dia) > -1 && reloj.min >= ini) || (dias.indexOf(ayer) > -1 && reloj.min < fin)) return p;
      }
    }
    return null;
  }

  /* ---------- Lectores de metadatos ---------- */
  var PROVEEDORES = {
    icecast: function (c) {
      return getJSON(c.url).then(function (j) {
        var s = j && j.icestats && j.icestats.source;
        if (!s) return null;
        s = [].concat(s);
        var src = (c.montaje && s.filter(function (x) { return (x.listenurl || '').slice(-c.montaje.length) === c.montaje; })[0]) ||
          s.filter(function (x) { return x.title; })[0] || s[0];
        if (!src) return null;
        if (src.artist && src.title) return { artista: src.artist, titulo: src.title };
        return separarTitulo(src.title || src.yp_currently_playing);
      });
    },
    shoutcast: function (c) {
      return getJSON(c.url).then(function (j) { return separarTitulo(j && j.songtitle); });
    },
    azuracast: function (c) {
      return getJSON(c.url).then(function (j) {
        if (Array.isArray(j)) j = j[0];
        var s = j && j.now_playing && j.now_playing.song;
        if (!s) return null;
        if (!s.title && s.text) return separarTitulo(s.text);
        return { artista: s.artist || '', titulo: s.title || '', caratula: s.art || '' };
      });
    },
    json: function (c) {
      return getJSON(c.url).then(function (j) {
        var t = obtenerRuta(j, c.rutaTitulo), a = obtenerRuta(j, c.rutaArtista), img = obtenerRuta(j, c.rutaCaratula);
        var r = a ? { artista: String(a), titulo: String(t || '') } : separarTitulo(t);
        if (r && img) r.caratula = String(img);
        return r;
      });
    }
  };

  var cacheCaratulas = {};
  function buscarCaratula(artista, titulo) {
    var clave = (artista + '|' + titulo).toLowerCase();
    if (clave in cacheCaratulas) return Promise.resolve(cacheCaratulas[clave]);
    var url = 'https://itunes.apple.com/search?media=music&entity=song&limit=1&term=' + encodeURIComponent((artista + ' ' + titulo).trim());
    return getJSON(url, false).then(function (j) {
      var r = j && j.results && j.results[0];
      return (cacheCaratulas[clave] = r && r.artworkUrl100 ? r.artworkUrl100.replace('100x100bb', '600x600bb') : null);
    }).catch(function () { return (cacheCaratulas[clave] = null); });
  }

  // iOS no permite cambiar el volumen por código: en ese caso ocultamos el control.
  var volumenAjustable = (function () {
    try { var a = document.createElement('audio'); a.volume = 0.5; return a.volume === 0.5; } catch (e) { return false; }
  })();

  /* ============================================================
   *  MOTOR: un solo audio y una sola fuente de datos por página,
   *  compartidos por todas las vistas (barra, tarjeta, etc.)
   * ============================================================ */
  function Motor(cfg) {
    this.cfg = cfg || {};
    this.cfg.metadatos = this.cfg.metadatos || { tipo: 'ninguno' };
    this.vistas = [];
    this.estado = 'detenido';
    this.aviso = '';
    this.deseado = false;
    this.intentos = 0;
    this.programa = null;
    this.cancion = null;

    var self = this, a = this.audio = new Audio();
    a.preload = 'none';
    var vol = parseFloat(localStorage.getItem('rp-volumen'));
    a.volume = isNaN(vol) ? 0.8 : vol;

    a.addEventListener('playing', function () { clearTimeout(self.vigilante); self.intentos = 0; self.ponerEstado('reproduciendo'); });
    a.addEventListener('waiting', function () {
      if (!self.deseado) return;
      self.ponerEstado('cargando');
      clearTimeout(self.vigilante);
      self.vigilante = setTimeout(function () { self.fallo(); }, 15000);
    });
    a.addEventListener('error', function () { self.fallo(); });
    a.addEventListener('ended', function () { self.fallo(); });
    a.addEventListener('pause', function () { if (self.deseado && !self.parando) self.detener(); });
    a.addEventListener('volumechange', function () { self.notificar(); });
    window.addEventListener('online', function () { if (self.deseado) { self.intentos = 0; self.conectar(); } });
    document.addEventListener('visibilitychange', function () { if (!document.hidden) self.actualizar(); });

    if ('mediaSession' in navigator) {
      try {
        navigator.mediaSession.setActionHandler('play', function () { self.reproducir(); });
        navigator.mediaSession.setActionHandler('pause', function () { self.detener(); });
        navigator.mediaSession.setActionHandler('stop', function () { self.detener(); });
      } catch (e) {}
    }

    this.actualizar();
    setInterval(function () { self.actualizar(); }, 30000);
  }

  Motor.prototype.notificar = function () {
    var info = this.info();
    this.vistas.forEach(function (v) { v.pintar(info); });
  };

  /* ---- Audio ---- */
  Motor.prototype.alternar = function () { if (this.deseado) this.detener(); else this.reproducir(); };

  Motor.prototype.reproducir = function () {
    if (!this.cfg.stream) return this.ponerEstado('error');
    this.deseado = true;
    this.intentos = 0;
    this.conectar();
  };

  Motor.prototype.conectar = function () {
    var self = this;
    clearTimeout(this.reintento);
    this.ponerEstado('cargando', this.aviso);
    // URL nueva cada vez: siempre entra al punto "en vivo", nunca a audio viejo en caché
    this.audio.src = conAntiCache(this.cfg.stream);
    var p = this.audio.play();
    if (p && p.catch) {
      p.catch(function (err) {
        if (err && err.name === 'NotAllowedError') { self.deseado = false; self.ponerEstado('detenido'); }
        else if (!err || err.name !== 'AbortError') self.fallo();
      });
    }
  };

  Motor.prototype.detener = function () {
    this.deseado = false;
    clearTimeout(this.reintento);
    clearTimeout(this.vigilante);
    this.parando = true;
    this.audio.pause();
    this.audio.removeAttribute('src'); // corta la descarga del stream
    this.audio.load();
    this.parando = false;
    this.ponerEstado('detenido');
  };

  Motor.prototype.fallo = function () {
    if (!this.deseado) return;
    clearTimeout(this.vigilante);
    var self = this;
    if (this.intentos < 6) {
      this.intentos++;
      this.ponerEstado('cargando', 'Reconectando…');
      this.reintento = setTimeout(function () { self.conectar(); }, Math.min(1500 * this.intentos, 10000));
    } else {
      this.deseado = false;
      this.ponerEstado('error');
    }
  };

  Motor.prototype.ponerEstado = function (estado, aviso) {
    this.estado = estado;
    this.aviso = aviso || '';
    if ('mediaSession' in navigator) {
      try { navigator.mediaSession.playbackState = estado === 'detenido' || estado === 'error' ? 'paused' : 'playing'; } catch (e) {}
    }
    this.notificar();
  };

  Motor.prototype.volumen = function (valor) {
    var a = this.audio;
    a.volume = Math.max(0, Math.min(1, valor));
    a.muted = a.volume === 0;
    try { localStorage.setItem('rp-volumen', a.volume); } catch (e) {}
  };

  Motor.prototype.silenciar = function () {
    var a = this.audio;
    if (a.muted && a.volume === 0) a.volume = 0.5;
    a.muted = !a.muted;
  };

  /* ---- Programación y metadatos ---- */
  Motor.prototype.actualizar = function () {
    this.programa = programaActual(this.cfg.programacion, relojEstacion(this.cfg.zonaHoraria));
    if (this.programa) this.pararMetadatos(); else this.iniciarMetadatos();
    this.notificar();
  };

  Motor.prototype.iniciarMetadatos = function () {
    var m = this.cfg.metadatos;
    if (this.sondeo || !PROVEEDORES[m.tipo] || !m.url) return;
    var self = this;
    this.leerMetadatos();
    this.sondeo = setInterval(function () { self.leerMetadatos(); }, Math.max(5, m.intervalo || 15) * 1000);
  };

  Motor.prototype.pararMetadatos = function () {
    clearInterval(this.sondeo);
    this.sondeo = null;
  };

  Motor.prototype.leerMetadatos = function () {
    if (document.hidden && !this.deseado) return; // ahorra datos con la pestaña oculta
    var self = this, nombre = quitarAcentos(this.cfg.nombre || '');
    PROVEEDORES[this.cfg.metadatos.tipo](this.cfg.metadatos).then(function (s) {
      if (s && (!s.titulo || /^(unknown|desconocido|-|n\/a)$/i.test(s.titulo.trim()))) s = null;
      if (s && !s.artista && quitarAcentos(s.titulo) === nombre) s = null;
      var antes = self.cancion;
      if (antes && s && antes.artista === s.artista && antes.titulo === s.titulo) return;
      self.cancion = s;
      self.notificar();
      if (s && !s.caratula && self.cfg.caratulas !== false && s.artista) {
        buscarCaratula(s.artista, s.titulo).then(function (url) {
          if (url && self.cancion === s) { s.caratula = url; self.notificar(); }
        });
      }
    }).catch(function () { /* servidor caído o sin CORS: se mantiene lo último mostrado */ });
  };

  // Lo que se debe mostrar ahora mismo
  Motor.prototype.info = function () {
    var c = this.cfg, p = this.programa, s = this.cancion, v;
    if (p) {
      var sub = [p.locutor ? 'Con ' + p.locutor : '', rango(p.inicio, p.fin)].filter(Boolean).join(' · ');
      v = { tipo: 'Al aire', titulo: p.nombre, subtitulo: sub, imagen: p.imagen || c.logo, artista: p.locutor || c.nombre };
    } else if (s) {
      v = { tipo: 'Sonando ahora', titulo: s.titulo, subtitulo: s.artista || c.nombre, imagen: s.caratula || c.logo, artista: s.artista || c.nombre };
    } else {
      v = { tipo: '', titulo: c.nombre, subtitulo: c.eslogan || '', imagen: c.logo, artista: c.eslogan || '' };
    }
    if (this.estado === 'error') v.subtitulo = 'No se pudo conectar. Toca ▶ para reintentar.';
    else if (this.aviso) v.subtitulo = this.aviso;
    v.esLogo = !v.imagen || v.imagen === c.logo;
    v.estado = this.estado;
    v.silencio = this.audio.muted || this.audio.volume === 0;
    v.volumen = Math.round((this.audio.muted ? 0 : this.audio.volume) * 100);

    var clave = v.titulo + '|' + v.artista + '|' + v.imagen;
    if (clave !== this.claveSesion) { this.claveSesion = clave; this.sesionMedios(v); }
    return v;
  };

  Motor.prototype.sesionMedios = function (v) {
    if (!('mediaSession' in navigator) || typeof MediaMetadata === 'undefined') return;
    try {
      var img = v.imagen ? new URL(v.imagen, location.href).href : '';
      navigator.mediaSession.metadata = new MediaMetadata({
        title: v.titulo, artist: v.artista, album: this.cfg.nombre,
        artwork: img ? [{ src: img, sizes: '512x512' }] : []
      });
    } catch (e) {}
  };

  /* ============================================================
   *  VISTA: el HTML de cada reproductor en la página
   * ============================================================ */
  function Vista(el, motor) {
    this.el = el;
    this.motor = motor;
    this.mostrado = {};
    this.renderizar();
    motor.vistas.push(this);
    this.pintar(motor.info());
  }

  Vista.prototype.renderizar = function () {
    var el = this.el, motor = this.motor, logo = motor.cfg.logo;
    el.classList.add('rp');
    var layout = el.getAttribute('data-rp-layout');
    if (layout) el.classList.add('rp--' + layout);
    if (!volumenAjustable) el.classList.add('rp--sin-volumen');
    el.innerHTML =
      '<div class="rp__fondo" aria-hidden="true"></div>' +
      '<div class="rp__interior">' +
        '<div class="rp__arte"><img alt="" decoding="async"></div>' +
        '<div class="rp__info" aria-live="polite">' +
          '<div class="rp__etiqueta"><span class="rp__vivo"><i></i><i></i><i></i>EN VIVO</span><span class="rp__tipo"></span></div>' +
          '<div class="rp__titulo"></div>' +
          '<div class="rp__subtitulo"></div>' +
        '</div>' +
        '<div class="rp__controles">' +
          '<button type="button" class="rp__play"></button>' +
          '<div class="rp__volumen">' +
            '<button type="button" class="rp__mute"></button>' +
            '<input type="range" min="0" max="100" step="1" aria-label="Volumen">' +
          '</div>' +
        '</div>' +
      '</div>';
    var $ = this.$ = {
      fondo: el.querySelector('.rp__fondo'),
      img: el.querySelector('.rp__arte img'),
      tipo: el.querySelector('.rp__tipo'),
      titulo: el.querySelector('.rp__titulo'),
      subtitulo: el.querySelector('.rp__subtitulo'),
      play: el.querySelector('.rp__play'),
      mute: el.querySelector('.rp__mute'),
      rango: el.querySelector('.rp__volumen input')
    };
    $.img.onerror = function () { if (logo && this.getAttribute('src') !== logo) this.src = logo; };
    $.play.addEventListener('click', function () { motor.alternar(); });
    $.mute.addEventListener('click', function () { motor.silenciar(); });
    $.rango.addEventListener('input', function () { motor.volumen(this.value / 100); });
  };

  Vista.prototype.pintar = function (v) {
    var m = this.mostrado, $ = this.$;
    if (m.estado !== v.estado) {
      this.el.setAttribute('data-estado', v.estado);
      $.play.innerHTML = v.estado === 'reproduciendo' ? ICONOS.pause : v.estado === 'cargando' ? ICONOS.loading : ICONOS.play;
      $.play.setAttribute('aria-label', v.estado === 'reproduciendo' ? 'Pausar' : v.estado === 'cargando' ? 'Detener' : 'Reproducir');
    }
    if (m.tipo !== v.tipo) $.tipo.textContent = v.tipo;
    if (m.titulo !== v.titulo) { $.titulo.textContent = v.titulo; $.titulo.title = v.titulo; }
    if (m.subtitulo !== v.subtitulo) { $.subtitulo.textContent = v.subtitulo; $.subtitulo.title = v.subtitulo; }
    if (m.imagen !== v.imagen) {
      $.img.src = v.imagen || '';
      $.img.alt = v.titulo;
      this.el.classList.toggle('rp--con-logo', v.esLogo);
      $.fondo.style.backgroundImage = v.imagen ? 'url("' + String(v.imagen).replace(/"/g, '%22') + '")' : '';
    }
    if (m.silencio !== v.silencio) {
      $.mute.innerHTML = v.silencio ? ICONOS.mute : ICONOS.vol;
      $.mute.setAttribute('aria-label', v.silencio ? 'Activar sonido' : 'Silenciar');
    }
    if (m.volumen !== v.volumen) {
      $.rango.value = v.volumen;
      $.rango.style.setProperty('--rp-nivel', v.volumen + '%');
    }
    this.mostrado = v;
  };

  /* ---------- API pública y arranque automático ---------- */
  var motor = null;
  var RadioPlayer = window.RadioPlayer = {
    motor: function () { return motor || (motor = new Motor(window.RADIO_CONFIG)); },
    montar: function (el) { if (!el.radioPlayer) el.radioPlayer = new Vista(el, RadioPlayer.motor()); return el.radioPlayer; },
    // Avisa a fn(info) cada vez que cambia el estado o lo que se muestra
    escuchar: function (fn) { var m = RadioPlayer.motor(); m.vistas.push({ pintar: fn }); fn(m.info()); },
    reloj: function (cfg) { cfg = cfg || window.RADIO_CONFIG; return relojEstacion(cfg.zonaHoraria); },
    programaActual: function (cfg) {
      cfg = cfg || window.RADIO_CONFIG;
      return programaActual(cfg.programacion, relojEstacion(cfg.zonaHoraria));
    }
  };
  function iniciar() {
    document.querySelectorAll('[data-radio-player]').forEach(RadioPlayer.montar);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', iniciar);
  else iniciar();
})();
