# Instalación de RAM LAB en HostGator (cPanel, sin terminal)

Versión 0.20.0 · Exportación SPSS y jamovi

## Requisitos

- PHP 8.3 (funciona desde 8.1) con las extensiones `pdo_mysql`, `mbstring`, `openssl`, `json` y `zip` (esta última para el libro XLSX y el paquete de análisis). En HostGator vienen activas por defecto.
- Una base de datos MySQL vacía.
- Un subdominio, por ejemplo `lab.ramiromunoz.org`.

No necesita SSH, Composer ni Node.js.

## Paso 1. Crear la base de datos

1. cPanel › **Bases de datos MySQL**.
2. Cree una base nueva, por ejemplo `ramlab` (cPanel le pondrá el prefijo de su cuenta: `usuario_ramlab`).
3. Cree un usuario con una contraseña fuerte.
4. En «Agregar usuario a la base de datos», asígnelo con **TODOS LOS PRIVILEGIOS**.
5. Anote el nombre completo de la base, el usuario y la contraseña.

## Paso 2. Subir los archivos

1. cPanel › **Administrador de archivos**.
2. Vaya a su carpeta de inicio (`/home/usuario/`), **fuera** de `public_html`.
3. Suba `ramlab-0.20.0.zip` y use **Extraer**. Debe quedar la carpeta `/home/usuario/ramlab/`.

## Paso 3. Crear el subdominio

1. cPanel › **Dominios** (o **Subdominios**).
2. Cree `lab.ramiromunoz.org`.
3. En «Raíz del documento» escriba: `ramlab/public`.

Así solo la carpeta `public/` queda expuesta a internet; el código, la configuración y los datos permanecen protegidos.

> Si su plan no permite elegir la raíz del documento, apunte el subdominio a `ramlab`: el archivo `.htaccess` de esa carpeta redirige todo a `public/` y bloquea las demás carpetas. Las direcciones mostrarán `/public` en la URL, pero funcionará igual.

4. En cPanel › **SSL/TLS Status**, active el certificado gratuito para el subdominio.

## Paso 4. Ejecutar el instalador

1. Abra `https://lab.ramiromunoz.org/install/`.
2. Verifique que todos los requisitos aparezcan como «Correcto».
3. Complete los datos de la base (servidor: `localhost`) y los de su cuenta de administrador.
4. Pulse **Instalar**.

El instalador crea las 39 tablas, los roles, el catálogo de 85 juegos y su cuenta, y luego se bloquea. Su cuenta tiene los roles de administrador e investigador.

## Paso 5. Tarea programada (opcional)

cPanel › **Trabajos de cron** › cada 15 minutos:

```
/usr/local/bin/php /home/usuario/ramlab/cron/close_stale.php
```

Cierra sesiones abandonadas durante más de 6 horas. El juego no depende de ella: las rondas y los plazos se resuelven cuando los participantes consultan el estado.

## Uso en clase (resumen)

1. **Biblioteca** › elija el juego › **Crear experimento** › configure y guarde.
2. En el experimento, **Abrir sesión nueva**. Aparece un código de 6 caracteres.
3. **Proyectar código**: los estudiantes entran a `lab.ramiromunoz.org/jugar` desde el teléfono.
4. Cuando el monitor muestre a todos confirmados, **Iniciar partida**.
5. Al terminar, **Resultados** para discutir en clase y **Exportar datos** para el análisis: archivo SAV para SPSS y jamovi, paquete ZIP (con `datos.sav` y guiones de SPSS y R), libro XLSX, JSON, CSV o informe imprimible.
6. El manual completo para docentes está en el menú **Ayuda** y en `docs/MANUAL_DOCENTE.md`.

## Uso en investigación (resumen)

1. Cree el experimento con propósito **Investigación** y el texto del consentimiento.
2. En **Tratamientos y asignación**, agregue las condiciones (cada una cambia solo los parámetros del juego que manipula), elija el modo de asignación y registre la aprobación ética.
3. Abra la sesión: la configuración, las condiciones y el modo de asignación quedan congelados con su hash.
4. Explore los datos en **Análisis**: comparación entre condiciones, evolución por ronda, tablas de contingencia y relación entre juego y cuestionarios. Cada vista ofrece el guion de R que la reproduce.
5. Exporte el **Paquete de análisis**. Abra `datos.sav` en SPSS o jamovi, o ejecute `leer_en_spss.sps` o `leer_en_r.R`, que verifican los totales del panel.

## Catálogo de juegos

El archivo `docs/CATALOGO.md` reúne la información de todos los juegos publicados: código, tipo, resumen, ficha técnica completa y referencias en APA 7, además de los ítems del catálogo de referencia que aún están pendientes y su motivo.

## Actualizaciones

Si ya tiene RAM LAB instalado, no use el instalador: siga `docs/ACTUALIZACION.md`. En resumen, extraiga el ZIP nuevo sobre la carpeta `ramlab/` y pulse **Aplicar actualización** en Administración › Sistema.

## Solución de problemas

| Síntoma | Causa probable | Solución |
| --- | --- | --- |
| Error 500 al abrir el sitio | Versión de PHP antigua | cPanel › Seleccionar versión de PHP › 8.3 |
| «No se pudo conectar» en el instalador | Nombre de base o usuario sin el prefijo de cPanel | Use el nombre completo, por ejemplo `usuario_ramlab` |
| No se puede escribir `config/local.php` | Permisos de carpeta | Administrador de archivos › `config` y `storage` con permisos 755 |
| Las páginas internas dan «404» | `.htaccess` no copiado | Active «Mostrar archivos ocultos» y verifique `public/.htaccess` |
| Un error aparece sin detalle | Mensajes ocultos en producción | Revise `storage/logs/app-AAAA-MM.log` |
