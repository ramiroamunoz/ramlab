# Actualizar RAM LAB a la versión 0.20.0

Todo el procedimiento se hace desde cPanel y desde el propio RAM LAB. No necesita SSH ni phpMyAdmin.

Sirve para actualizar desde la versión 0.18.0. Si tiene una versión anterior, el procedimiento es el mismo: RAM LAB aplicará en orden todas las migraciones pendientes.

Tiempo estimado: 10 minutos. Hágalo cuando no haya sesiones en curso, porque durante la actualización los participantes verán una página de mantenimiento.

## Qué cambia en la base de datos

Nada en el esquema. La migración `0022_user_designs.sql` no modifica tablas ni datos: existe para que RAM LAB haga el respaldo previo, registre la nueva versión y sincronice el catálogo. Los dos juegos nuevos se marcan como «Nuevo» en la biblioteca mientras esta sea la versión instalada.

## Paso 1. Respaldo previo

1. Entre a RAM LAB como administrador › **Administración › Sistema** › **Crear respaldo**.
2. Pulse **Descargar** en el respaldo recién creado y guárdelo en su computadora.

## Paso 2. Subir y extraer el ZIP

1. cPanel › **Administrador de archivos** › su carpeta de inicio (`/home/usuario/`), donde está la carpeta `ramlab/`.
2. Suba `ramlab-0.20.0.zip`.
3. Selecciónelo y pulse **Extraer**, con destino `/home/usuario/`. Los archivos nuevos reemplazan a los anteriores dentro de `ramlab/`.
4. Borre `ramlab-0.20.0.zip` de la carpeta de inicio.

El ZIP no contiene `config/local.php` ni `storage/installed.lock`, de modo que se conservan su configuración y el bloqueo del instalador.

## Paso 3. Aplicar la actualización

1. Inicie sesión con su cuenta de administrador. RAM LAB detecta la migración pendiente y lo lleva a **Administración › Sistema**.
2. Pulse **Aplicar actualización** y confirme.

Al terminar aparece el mensaje «Actualización aplicada (0023_export_sav.sql)».

## Paso 4. Comprobación rápida

- **Exportación para SPSS y jamovi (0.20.0)**: abra los resultados de un experimento ya jugado. En *Exportar datos* debe aparecer el botón «SPSS y jamovi (SAV)», y el paquete de análisis (ZIP) debe incluir `datos.sav`. Ábralo en SPSS o jamovi y compare N, suma y media de `payoff` con los *Totales de control* de la página.
- **Manual del docente**: `ramlab/docs/MANUAL_DOCENTE.md` explica el uso completo para docentes e investigadores; también puede verse desde el menú **Ayuda**.
- **Biblioteca**: deben aparecer 85 juegos. Si actualiza desde una versión anterior a la 0.16.0, los dos últimos juegos agregados son Preferencias Declaradas frente a Reveladas (E-98) y Efecto de Arrastre (C-49).
- **Si actualiza desde una versión anterior a la 0.15.0**: los indicadores por condición de once juegos se corrigen solos (vea `docs/FASE7_9.md`).
- **Canal de mensajes**: si actualiza desde una versión anterior a la 0.12.0, se creará la tabla `chat_messages`. En la página de una sesión de un juego con chat aparece el botón «Mensajes (CSV)».
- **Catálogo consolidado**: el archivo `ramlab/docs/CATALOGO.md` contiene la información de todos los juegos; puede abrirlo o descargarlo desde el Administrador de archivos.
- **Experimentos anteriores**: abra uno ya jugado; sus resultados y exportaciones deben verse igual que antes.

## Si algo sale mal

En **Administración › Sistema** está el respaldo automático que RAM LAB hizo antes de aplicar la migración. Puede descargarlo y restaurarlo desde cPanel › **Copias de seguridad** o pedir asistencia al soporte de HostGator.
