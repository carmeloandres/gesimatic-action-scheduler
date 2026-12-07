# Gesimatic Action Scheduler

- Nombre visible: **Gesimatic Action Scheduler**
- Slug y directorio: `gesimatic-action-scheduler`
- Estado: proveedor implementado. Gesimatic Core ya prescinde de Action Scheduler y Gesimatic Static Forms utiliza este proveedor.

Aplica el [AGENTS.md del repositorio](../../AGENTS.md) y las [instrucciones comunes de Gesimatic](common/). Este documento recoge el alcance y las particularidades del módulo.

## Propósito

Este plugin proporciona [Action Scheduler](https://actionscheduler.org/) como dependencia compartida para los módulos de Gesimatic que programan trabajos en segundo plano. Sacar la librería de Gesimatic Core permite que las instalaciones que prescinden de la cola instalen únicamente los módulos que necesitan.

Action Scheduler gestiona el almacenamiento, la programación y la ejecución de los trabajos. Cada módulo consumidor es responsable de programar sus propias acciones y registrar los callbacks que las ejecutan. El alcance inicial se limita a empaquetar y cargar la librería y facilitar la transición de los consumidores existentes.

## Dependencias y carga

- El plugin requiere WordPress 6.5 y PHP 8.0. Composer gestiona `woocommerce/action-scheduler`. El archivo de bloqueo usa la misma versión que Gesimatic Core al iniciar la migración, 3.9.3.
- El proveedor declara `Requires Plugins: gesimatic` para la integración de actualizaciones con Gesimatic Core. WordPress gestiona esta cabecera a partir de la versión 6.5. La ejecución de la cola es independiente de Core y WooCommerce.
- En `plugins_loaded` con prioridad `-10`, el archivo principal carga Composer y arranca `Gesimatic\ActionScheduler\Core\Core::instance()`. Si el autoloader no es legible, se detiene el arranque. La distribución incluye `vendor/`, que se prepara con `composer install --no-dev`.
- Registra la copia incluida mediante el [mecanismo oficial de carga](https://actionscheduler.org/usage/) para que Action Scheduler seleccione una versión entre las copias registradas, incluida la de WooCommerce cuando esté activo. Una comprobación de `class_exists('ActionScheduler')` durante el arranque puede pasar por alto una versión que otro plugin ya ha registrado.
- Carga la librería al arrancar WordPress en los contextos donde el plugin esté activo, incluido WP‑Cron. Los consumidores deben [usar su API tras la inicialización de Action Scheduler](https://actionscheduler.org/api/). Las peticiones que procesan trabajos deben poder iniciar el motor aunque en ellas no se programe ninguna acción.

## Actualizaciones

La cabecera `Update URI` identifica el plugin como `https://gesimatic.com/wordpress/plugin/gesimatic-action-scheduler`. Gesimatic Core atiende el filtro `update_plugins_gesimatic.com`. Para ofrecer una versión, el servidor debe devolver una entrada con el slug `gesimatic-action-scheduler`, la versión y la URL del paquete.

## API para los módulos

Accede al adaptador mediante `Gesimatic\ActionScheduler\Core\Core::instance()->get_queue()`.

- `scheduleSingle($timestamp, $hook, $args = [])` programa una acción puntual.
- `scheduleRecurring($timestamp, $interval, $hook, $args = [])` programa una acción recurrente con un intervalo en segundos.
- `cancel($hook, $args = [])` cancela la siguiente acción coincidente y `cancelAll($hook, $args = [])` cancela todas las coincidencias dentro del grupo `gesimatic`.

Los métodos de programación devuelven el ID de la acción, `0` si Action Scheduler no pudo programarla o `false` si el motor aún no se ha inicializado. Los métodos de cancelación actúan a partir de `action_scheduler_init`.

## Migración desde Gesimatic Core

Core incluía Action Scheduler e inicializaba la cola en cada arranque. Gesimatic Static Forms declara este plugin como dependencia y usa su adaptador para programar las tareas de limpieza.

- Las instalaciones con Static Forms deben activar este proveedor al actualizar Core y Static Forms. Si aún existen integraciones que llaman a `Gesimatic\Core\Core::instance()->get_queue()`, deben cambiar al acceso descrito en este documento.
- Conserva los hooks y sus argumentos, así como el grupo `gesimatic` de las acciones existentes, para que los callbacks sigan atendiendo los trabajos pendientes.
- Trata el almacenamiento y el evento de WP‑Cron de Action Scheduler como recursos compartidos. Al desactivar o desinstalar este módulo, evita borrar tablas, cancelar eventos comunes o eliminar tareas de otros plugins.

## Comprobaciones para la migración

- Verifica que Core sin consumidores y sin otro proveedor activo pueda arrancar sin cargar Action Scheduler.
- Comprueba con Static Forms que se puedan programar tareas nuevas y ejecutar mediante WP‑Cron las tareas que ya estaban pendientes antes de la migración.
- Comprueba la convivencia con WooCommerce y el comportamiento de los consumidores cuando su dependencia no esté activa.
