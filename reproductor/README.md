# Reproductor HTML5 — Vida Nueva 101.9 FM

Reproductor de la señal en vivo, adaptable a PC, laptop, tableta y celular.

- **En horario de programa**: muestra el nombre del programa, el locutor y el horario.
- **Fuera de programa**: lee los metadatos del servidor y muestra **canción y artista**, con carátula automática.
- Se reconecta solo si se cae la señal. Muestra controles en la pantalla de bloqueo del celular (Media Session).
- Varias vistas en la misma página (ej. barra + tarjeta) comparten **un solo audio**.

## Archivos

| Archivo | Para qué |
|---|---|
| `config.js` | **Lo único que se edita**: URL del stream, metadatos, zona horaria y programación |
| `radio-player.js` / `radio-player.css` | El reproductor (no hace falta tocarlos) |
| `index.html` | Reproductor completo (también sirve como ventana emergente) |
| `ejemplo-barra.html` | Ejemplo con barra fija abajo + versión en línea |
| `img/logo.svg` | Logo **provisional**: reemplazar por el oficial |

## Insertarlo en cualquier página

```html
<link rel="stylesheet" href="radio-player.css">

<div data-radio-player></div>                          <!-- horizontal, se adapta al ancho -->
<div data-radio-player data-rp-layout="barra"></div>   <!-- barra fija abajo -->
<div data-radio-player data-rp-layout="tarjeta"></div> <!-- tarjeta vertical -->

<script src="config.js"></script>
<script src="radio-player.js"></script>
```

## Metadatos según el servidor

| Servidor | `tipo` | `url` |
|---|---|---|
| Icecast | `icecast` | `https://servidor:puerto/status-json.xsl` (+ `montaje: '/stream'`) |
| Shoutcast v2 | `shoutcast` | `https://servidor:puerto/stats?sid=1&json=1` |
| AzuraCast | `azuracast` | `https://servidor/api/nowplaying_static/ESTACION.json` |
| Otro (API JSON) | `json` | URL + `rutaTitulo` / `rutaArtista` (ej. `'data.title'`) |

> **Importante:** el servidor debe permitir CORS (`Access-Control-Allow-Origin`) y usar **https**.
> Icecast 2.4+ y AzuraCast lo traen activado. Si no, se resuelve con un pequeño proxy en WordPress.

## Probar horarios

Agrega `?simular=AAAA-MM-DDTHH:MM` a la URL, por ejemplo
`index.html?simular=2026-12-07T07:30` (lunes 7:30 a. m., hora de la estación).
