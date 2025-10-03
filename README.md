# Moodle Plugin: Multiple Markers on OpenStreetMap

Last week there was a chance to start a Moodle project so I had to undust some old custom plugins I developed a while ago, at the end that chance never happened but it was useful to check Moodle's last version (5.0.2). Some changes but nothing radical, if you develop modern PHP stacks like Laravel/Symfony then you will be shocked by the old feeling that Moodle has -I can add Wordpress to it- but both of them have a niche and they are firmly sit there.

## 📦 What this plugin does
First of all this repo is shared for Moodle developers + admins, if you want to edit it you have to be familiar with Moodle as coder. To install it you have to be familiar with Moodle as admin. This is a Local plugin (`/local/oa_locations`) you can use it when you need to display multiple markers (locations), it has an admin zone where you CRUD the locations I slightly and fastly modified the original admin UI behavior replacing Vue 2 with Alpine JS, besides I added my own UI set for toast & dialogs: https://github.com/oscaralderete/custom-web-elements.

I had to remove the support for Google Maps from the original version because Gmaps has upgraded it's JS libs although Well 'remove' isn't right, actually I commented it so if you need to implement Gmaps you're halfway there.

## 🛠️ Installation
1. Clone or download this repository.
2. Place the `oa_locations` folder inside your Moodle installation at `moodle/local/` or `local/`.
3. Run Moodle's upgrade script via the admin interface or CLI:
   ```bash
   php admin/cli/upgrade.php

4. Also don't forget to clean the cache:
   ```bash
   php admin/cli/purge_caches.php

## ▶️ Features
Check next video, it's self-explanatory: https://www.youtube.com/watch?v=JLpWrFlhKI0

---

# Plugin para Moodle: Múltiple Markers en OpenStreetMap

La semana pasada se presentó la oportunidad de comenzar un proyecto con Moodle así que tuve que desempolvar algunos plugins que hice hace ya unos años, al final no se concretó pero sirvió para darle un vistazo a la última versión de Moodle (5.0.2). Pequeños cambios pero nada radical, si estás acostumbrado a codificar PHP moderno con Laravel/Symfony va a ser chocante y te va a quedar esa sensación a antiguo -que tiene en común con Wordpress- pero bueno, al final ambos tienen sus nichos y por ahora están bien ahí.

## 📦 Qué hace este plugin?
En principio este plugin es para programadores o administradores de Moodle, si quieres modificarlo has de tener experiencia previa, igualmente si quieres instalarlo. este es un Local plugin (`/local/oa_locations`) sirve para mostrar múltiples marcadores (locales) en un mapa, cuenta con una página en el admin dash para hacer un CRUD de todos los locales que la institución cuente. Lo he modificado ligeramente dado que no cuento con mucho tiempo remplacé Vue 2 con Alpine JS, además le puse mi propio UI set para los toast + diálogos: https://github.com/oscaralderete/custom-web-elements.

Tuve que eliminarle el soporte para Google Maps que tenía la version original porque Gmaps actualizó sus librerías aunque 'eliminar' no es correcto, debe ser 'comentar' porque mucho del código original está comentado así que si quieres implementar Gmaps ya tienes hecha la mitad.

## 🛠️ Installation
1. Clona o descarga este repo.
2. Pon la carpeta `oa_locations` en tu instalación de Moodle en `moodle/local/` o `local/`.
3. Ejecuta el script de Moodle para hacer el upgrade usando la terminal/CLI:
   ```bash
   php admin/cli/upgrade.php

4. También deberías limpiar la caché:
   ```bash
   php admin/cli/purge_caches.php

## ▶️ Características
Revisa este video, habla por sí mismo: https://www.youtube.com/watch?v=JLpWrFlhKI0

