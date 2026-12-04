# Sitio web — Vida Nueva 101.9 FM (XHCSAG)

Tema de WordPress a la medida para **Vida Nueva 101.9 FM · La radio de la familia**.

- **Reproductor en vivo** fijo abajo en todas las páginas. **La radio no se corta al cambiar de página.**
- Muestra el **programa al aire** según el horario y, fuera de programa, **el nombre de la canción**.
- **Slider de programas** en bucle que arranca en el programa que está al aire.
- **Programación** por día y **página de cada programa**.
- **Revive nuestros programas**: los videos de YouTube se importan solos y se filtran por programa.
- **Versículo del día** (cambia solo cada día, con botón para compartir por WhatsApp) y sección **«Escúchanos donde estés»** con WhatsApp de cabina y redes.
- **Página de Eventos** conectada al plugin de eventos.
- **Peticiones y saludos** (canción, saludo, oración) y **formulario de contacto**. Llegan al correo y al menú *Peticiones*.
- **Páginas legales**: aviso de privacidad, términos y condiciones, cookies, defensoría de las audiencias y código de ética.

El tema está en `tema/vidanueva/`. El archivo listo para subir es **`dist/vidanueva.zip`**.

---

## Instalación paso a paso

> **Antes de empezar, haz un respaldo** del sitio actual (con tu hosting o con un plugin como UpdraftPlus).
> Si tu hosting ofrece un sitio de pruebas (*staging*), instálalo primero ahí.

1. Descarga `dist/vidanueva.zip`. En GitHub: abre el archivo y presiona **Download raw file**.
2. En WordPress entra a **Apariencia → Temas → Añadir nuevo tema → Subir tema**, elige el `.zip` e **instálalo**.
3. Presiona **Activar**.

### ¿Qué se crea solo al activar el tema?

Solo subir el tema no basta para tener todo el contenido, así que el tema **lo crea automáticamente la primera vez que lo activas**:

| Se crea | Detalle |
|---|---|
| **14 programas con su horario** | Angelito al Aire, Restauremos Familias, Espíritu de Liderazgo, Escuela para Padres, Mujer a Mujer, Activar tu Fe y Afirmar tu Propósito, Deportes a Tiempo, Restaurados para Restaurar, Directo al Corazón, Pródigos, Vidas de Alto Rendimiento, Corazones Encendidos, Transformación 360 y Youth Worship |
| **Páginas** | Inicio, Programación, Revive nuestros programas, Eventos, Nosotros, Contacto, Reproductor y las 5 páginas legales |
| **Menús** | Menú principal, menú del pie y enlaces legales, ya colocados en su lugar |
| **Portada** | La página de inicio queda como portada |
| **Ajustes** | Teléfono y WhatsApp (999 354 6914), dirección, stream y canal de YouTube |

**No se borra ni se cambia nada de lo que ya tienes.** Si ya existe una página con el mismo nombre de URL (por ejemplo `/contacto/`), se conserva tal cual.
En ese caso, para darle el diseño nuevo, edita esa página y en **Atributos de página → Plantilla** elige *Contacto*.

Si algo falta, en **Vida Nueva → Ajustes** está el botón **«Crear contenido que falte»**. Puedes usarlo las veces que quieras.

---

## Después de activar: solo falta agregar fotos

1. **Logo:** **Vida Nueva → Ajustes → Logo → «Subir logo»**, elige tu logo y presiona **Guardar ajustes**. Se reemplaza en **todo el sitio**: encabezado, pie de página, reproductor y ventana del reproductor. Usa un PNG horizontal con fondo transparente (recomendado 900 × 300 px).
   - **Imagen cuadrada (opcional):** en el mismo lugar. Es el ícono de la pestaña del navegador, del celular y de la pantalla de bloqueo cuando suena la radio. Si no la subes, se usa el logo.
2. **Banners del slider:** menú **Programas** → abre cada programa:
   - **Banner para computadora** (caja de la derecha): **1920 × 800 px**.
   - **Banner para celular** (opcional): **1080 × 1350 px**, vertical.
   - Si tu banner ya trae el nombre y el horario escritos, marca *«Mi banner ya trae el nombre y horario escritos»* para que no se encime el texto.
   - Mientras no haya banner, el programa se muestra con un fondo de color y ondas de radio.
3. **Nosotros:** Páginas → Nosotros. Escribe la historia en el editor, sube la **imagen destacada** y completa **Misión, Visión y Valores** (ya traen un texto sugerido). El **extracto** es el resumen que aparece en la portada.
4. **Locutores:** en cada programa, campo *Locutor(es)*.
5. **Correo y redes sociales:** **Vida Nueva → Ajustes**. Ahí también puedes cambiar el teléfono, la dirección o el stream.

---

## Radio en vivo y nombre de la canción

- Stream configurado: `https://cast5.asurahosting.com/proxy/lavision/stream`
- El tema **detecta solo** cómo leer el nombre de la canción. Prueba, en este orden: Centova Cast, AzuraCast, Icecast, Shoutcast y, si nada responde, los datos que vienen dentro del propio stream.
- Para comprobarlo: **Vida Nueva → Ajustes → «Probar ahora»**. Debe mostrar lo que está sonando.
- **En horario de programa** el reproductor muestra el programa. **Fuera de programa** muestra canción y artista, con la carátula del disco cuando la encuentra.
- **Domingo:** no hay programas, así que todo el día se muestra la canción.
- Los horarios se leen en la hora de Mérida (`America/Merida`).

## Videos de YouTube (Revive nuestros programas)

- Canal: `https://www.youtube.com/@VIDANUEVA101.9FM`
- **Cada hora se importan solos los videos nuevos.** Cada video se asigna a su programa si el título contiene el nombre del programa. Por ejemplo, «Mujer a Mujer – El valor de la amistad» queda en *Mujer a Mujer*.
- Si un video quedó en el programa equivocado: menú **Videos** → editar → campo *Programa*.
- También puedes **agregar un video a mano**: Videos → Añadir video → pega el enlace.
- **Historial completo:** sin clave, YouTube solo entrega los **15 videos más recientes**. Para importar todos los videos anteriores, crea una **clave de API de YouTube** (gratis):
  1. Entra a <https://console.cloud.google.com/> y crea un proyecto.
  2. En «APIs y servicios → Biblioteca» activa **YouTube Data API v3**.
  3. En «Credenciales» crea una **Clave de API**.
  4. Pégala en **Vida Nueva → Ajustes → YouTube** y presiona **«Importar videos ahora»**.

## Eventos

La página *Eventos* muestra los próximos eventos si usas uno de estos plugins:
**The Events Calendar, Events Manager, Modern Events Calendar, Eventin o EventON**.
El **registro sigue funcionando con tu plugin** en la página de cada evento. Si tu plugin es otro, avísanos el nombre exacto para agregarlo.

## Versículo del día

En la portada aparece un versículo que **cambia solo cada día** a la medianoche (hora de Mérida). El tema trae 450 versículos de la Reina-Valera 1960 (la lista completa para revisarlos está en `dist/versiculos-para-revisar.csv`).
Para usar los tuyos: **Vida Nueva → Ajustes → Versículo del día**, uno por renglón: `Texto del versículo | Juan 3:16`. Si dejas el campo vacío se usan los del tema.

## Peticiones y mensajes

Llegan al **correo configurado en Ajustes**; si está vacío, al correo del administrador. También se guardan en el menú **Peticiones**.
El formulario tiene protección contra spam y limita los envíos a uno por minuto por persona.
> Si los correos no llegan, instala un plugin SMTP, por ejemplo *WP Mail SMTP*. Muchos hostings no envían correo sin él.

## Textos legales

Las 5 páginas legales traen un **texto base** con los datos de la estación. **Deben revisarse con su asesor legal** y completarse donde dice `[ENTRE CORCHETES]`: razón social, correo, nombre del defensor de las audiencias y código de ética.
Mientras no las revises, el escritorio muestra un aviso recordatorio.

## Recomendaciones

- Si usas un plugin de caché, **no guardes en caché** `/wp-json/vidanueva/v1/ahora`. Ahí se consulta la canción actual cada 15 segundos.
- Si la URL de un programa da error 404, entra a **Ajustes → Enlaces permanentes** y presiona **Guardar** una vez.

---

## Para desarrolladores

```
tema/vidanueva/
├── style.css, functions.php
├── inc/            programas, videos, youtube, radio (metadatos), peticiones, eventos, instalador, ajustes
├── template-parts/ slider, lista del día, tarjeta de video
├── page-*.php      plantillas: programación, revive, eventos, nosotros, contacto, reproductor
└── assets/         css, js, reproductor (radio-player.js / .css), logo e ícono provisionales
```

Empaquetar:

```bash
cd tema && zip -r ../dist/vidanueva.zip vidanueva -x '*.DS_Store'
```
