/*
 * ============================================================
 *  CONFIGURACIÓN DEL REPRODUCTOR — Vida Nueva 101.9 FM
 *  Este es el único archivo que necesitas editar.
 * ============================================================
 */
window.RADIO_CONFIG = {
  nombre: 'Vida Nueva 101.9 FM',
  eslogan: 'La radio de la familia',

  // Logo / imagen por defecto (se muestra cuando no hay carátula)
  logo: 'img/logo.svg',

  // URL del stream de audio (Icecast, Shoutcast, AzuraCast, Zeno, etc.)
  // IMPORTANTE: debe ser https:// para que funcione en un sitio https.
  stream: 'https://TU-SERVIDOR:8000/stream',

  // Zona horaria de la estación (los horarios de abajo se leen en esta zona)
  zonaHoraria: 'America/Mexico_City',

  // ---- Metadatos (nombre de la canción) ----
  // tipo: 'icecast' | 'shoutcast' | 'azuracast' | 'json' | 'ninguno'
  //  icecast   -> url: 'https://TU-SERVIDOR:8000/status-json.xsl', montaje: '/stream'
  //  shoutcast -> url: 'https://TU-SERVIDOR:8000/stats?sid=1&json=1'
  //  azuracast -> url: 'https://TU-AZURACAST/api/nowplaying_static/TU_ESTACION.json'
  //  json      -> url propia + rutaTitulo / rutaArtista (ej. 'data.song.title')
  metadatos: {
    tipo: 'icecast',
    url: 'https://TU-SERVIDOR:8000/status-json.xsl',
    montaje: '/stream',
    intervalo: 15 // segundos entre consultas
  },

  // Buscar automáticamente la carátula del disco (iTunes) cuando suena música
  caratulas: true,

  // ---- Programación ----
  // Mientras un programa esté al aire se muestra su nombre en lugar de la canción.
  // dias: 'todos' o lista: 'lun','mar','mie','jue','vie','sab','dom'
  // inicio/fin en formato 24 h. Si 'fin' es menor que 'inicio' cruza la medianoche.
  // Si dos programas se enciman, gana el que esté primero en la lista.
  programacion: [
    {
      nombre: 'Despertar con Vida',
      locutor: 'Nombre del locutor',
      dias: ['lun', 'mar', 'mie', 'jue', 'vie'],
      inicio: '06:00',
      fin: '09:00',
      imagen: '' // opcional: 'img/programas/despertar.jpg'
    },
    {
      nombre: 'Familia en Sintonía',
      locutor: 'Nombre del locutor',
      dias: ['lun', 'mar', 'mie', 'jue', 'vie'],
      inicio: '13:00',
      fin: '14:00',
      imagen: ''
    },
    {
      nombre: 'Servicio Dominical',
      locutor: '',
      dias: ['dom'],
      inicio: '10:00',
      fin: '12:30',
      imagen: ''
    }
  ]
};
