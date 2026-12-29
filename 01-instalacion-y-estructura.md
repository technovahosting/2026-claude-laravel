# 1. Instalación y estructura

**Tiempo:** 3 horas (45 minutos de lectura, 2 horas 15 minutos de práctica).
**Al terminar tendrás:** un proyecto Laravel 13 funcionando y un agente que conoce ese proyecto.

## Qué es

**Laravel** es un marco de trabajo para hacer aplicaciones web con PHP. Un marco de trabajo te da hechas las
partes que toda aplicación repite: recibir peticiones, hablar con la base de datos, validar formularios,
manejar usuarios.

**Laravel 13** es la versión actual. Datos comprobados en la documentación oficial:

| Dato | Valor |
|---|---|
| Fecha de salida | 17 de marzo de 2026 |
| PHP que necesita | 8.3 como mínimo |
| Correcciones de errores | hasta el tercer trimestre de 2027 |
| Correcciones de seguridad | hasta el 17 de marzo de 2028 |

Sale una versión grande por año. La 13 rompe muy poco respecto a la 12.

**Un agente** (aquí, Claude Code) es un programa de IA que trabaja en tu terminal: lee tus archivos, escribe
código y ejecuta órdenes. Tú le pides en español y apruebas lo que hace.

**Laravel Boost** es un paquete oficial que conecta al agente con tu proyecto. Es un **servidor MCP**: un
programa pequeño al que el agente le hace preguntas. Con Boost el agente puede:

- ver la estructura de tu base de datos y consultarla;
- leer el último error y los registros de la aplicación;
- buscar en la documentación de la **versión exacta** de cada paquete que tienes instalado.

Sin Boost, el agente responde de memoria y a veces usa código de versiones viejas. Con Boost, consulta.

## Qué necesitas instalar

1. **PHP** 8.3 o más nuevo y **Composer** (el instalador de paquetes de PHP).
2. **El instalador de Laravel** (la orden `laravel`).
3. **Node y npm**, para compilar los estilos y el JavaScript.
4. **Claude Code**. Su instalación está en [su documentación](https://code.claude.com/docs).

Si no tienes PHP ni Composer, la documentación de Laravel da una orden que instala los dos.

En Windows (PowerShell como administrador):

```
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

En macOS:

```
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

En Linux:

```
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

Después, el instalador de Laravel. En Windows (PowerShell):

```
powershell -ExecutionPolicy Bypass -c "irm https://laravel.com/install.ps1 | iex"
```

En macOS y Linux:

```
curl -fsSL https://laravel.com/install.sh | sh
```

Cierra la terminal y abre otra. Comprueba:

```
php -v
composer -V
laravel --version
npm -v
```

> Otra opción en Windows y macOS es **Laravel Herd**: un instalador con ventanas que trae PHP, Composer y la orden `laravel`. Está en [herd.laravel.com](https://herd.laravel.com).

> Si ya tienes un PHP viejo (por ejemplo, el de XAMPP), `php -v` puede mostrar ese. Laravel 13 no funciona con PHP 8.2 o anterior. Estas órdenes cambian con el tiempo: si alguna falla, compruébala en [la página de instalación](https://laravel.com/docs/13.x/installation).

### Si una comprobación falla

Las cuatro órdenes de arriba deben responder con un número de versión. Si alguna dice que no se reconoce la
orden, casi siempre es una de estas tres cosas:

- **No cerraste la terminal.** Los instaladores agregan carpetas al camino de búsqueda del sistema, pero solo
  las terminales nuevas lo leen.
- **Hay dos PHP instalados** y el sistema encuentra primero el viejo. En Windows, `where php` muestra todos
  los que encuentra, en orden. En macOS y Linux, `which php` muestra el que se usa.
- **Falta una extensión de PHP.** Composer avisa con un mensaje que nombra la extensión. Cópialo entero y
  búscalo, o pégaselo al agente.

No sigas a la parte siguiente hasta que las cuatro respondan. Casi todos los errores raros de las primeras
horas vienen de una instalación a medias.

<!-- capitulo -->

## Ejemplo mínimo

Crea el proyecto. El instalador hace preguntas: elige **PHP** como lenguaje y, por ahora, **sin kit de inicio**
(los kits se ven en la lección 6). Si las opciones que ves son distintas, compruébalas en la documentación.

```
laravel new tareas
cd tareas
npm install && npm run build
composer run dev
```

`composer run dev` arranca tres cosas a la vez: el servidor web, el trabajador de colas y Vite (el que compila
estilos y JavaScript). Abre `http://localhost:8000`. Para detenerlo: Ctrl + C.

Laravel ya creó una base de datos **SQLite** en `database/database.sqlite`. Es un solo archivo: no hay que
instalar ningún servidor de base de datos para aprender.

### Las carpetas

| Carpeta o archivo | Qué hay |
|---|---|
| `routes/web.php` | Las direcciones de tu aplicación (lección 2) |
| `app/Http/Controllers/` | Los controladores: el código que responde a cada dirección |
| `app/Models/` | Los modelos: una clase por tabla (lección 4) |
| `resources/views/` | Las páginas (lección 3) |
| `database/migrations/` | Los cambios a las tablas, uno por archivo (lección 4) |
| `tests/` | Las pruebas (lección 7) |
| `config/` | La configuración |
| `.env` | Los datos propios de este equipo: claves, base de datos. **Nunca se sube al repositorio** |
| `public/` | Lo único que el servidor web muestra directamente |
| `storage/` | Archivos que genera la aplicación. Los errores quedan en `storage/logs/laravel.log` |
| `vendor/` | Los paquetes instalados. No se toca |
| `bootstrap/app.php` | El arranque de la aplicación |
| `artisan` | La herramienta de órdenes de Laravel |

### El archivo .env

Ábrelo. Cada línea es un nombre y un valor: `APP_NAME`, `APP_DEBUG`, `DB_CONNECTION=sqlite`. Ahí va todo lo
que cambia de un equipo a otro: la base de datos, las claves de los servicios, si se muestran los errores.

`APP_KEY` es la clave con la que Laravel cifra las sesiones y las cookies. El instalador ya la creó. Si
alguna vez falta, se crea con `php artisan key:generate`.

Junto a él está `.env.example`. Ese sí se sube al repositorio: tiene los mismos nombres pero sin valores
secretos. Quien descarga el proyecto lo copia como `.env` y completa sus datos.

Una regla que conviene saber desde el principio: en tu código no se lee `.env` directamente. Los archivos de
`config/` lo leen, y tu código pide el dato con `config('app.name')`. Más adelante verás por qué importa.

**Artisan** es la orden que más vas a usar. Prueba:

```
php artisan --version
php artisan list
php artisan route:list
```

### Conectar el agente: Laravel Boost

Dentro de la carpeta del proyecto:

```
composer require laravel/boost --dev
php artisan boost:install
```

El instalador pregunta qué agente usas. Elige Claude Code. Crea, entre otros, un `CLAUDE.md` con las reglas
de Laravel para el agente y un `.mcp.json` con la conexión. Si Claude Code no ve el servidor, la documentación
indica esta orden:

```
claude mcp add -s local -t stdio laravel-boost php artisan boost:mcp
```

Para actualizar las reglas más adelante: `php artisan boost:update`. Conviene hacerlo después de actualizar
paquetes, para que las reglas que lee el agente sigan la versión que tienes instalada.

Guarda este punto de partida:

```
git add -A
git commit -m "Proyecto nuevo con Laravel Boost"
```

<!-- capitulo -->

## Pídeselo al agente

Abre Claude Code en la carpeta del proyecto (orden `claude`) y pide algo que solo se pueda responder mirando
tu proyecto:

```
Usa las herramientas de Laravel Boost. Dime qué versión de PHP y de Laravel usa este proyecto,
qué base de datos tiene configurada y qué tablas existen. No cambies ningún archivo.
```

Segundo pedido, para conocer el proyecto:

```
Explícame en diez líneas qué pasa desde que escribo http://localhost:8000 en el navegador
hasta que veo la página de bienvenida. Nombra cada archivo que participa.
```

> Para un proyecto que todavía no existe, la documentación de Laravel propone este pedido: «I'm building a new Laravel application. Fetch and follow the instructions from https://laravel.com/for/agents». Aquí lo hiciste a mano para entender cada paso.

### Por qué estos dos pedidos

El primero es una prueba de conexión. Las preguntas tienen una sola respuesta correcta, y está en tu equipo.
Si el agente acierta y muestra que usó Boost, la conexión funciona. Si responde sin usar ninguna herramienta,
está adivinando.

El segundo es para que aprendas tú. La parte de «nombra cada archivo» es la importante: te deja comprobar
cada paso abriendo un archivo, en lugar de creerle.

Y fíjate en «No cambies ningún archivo». Cuando solo quieres una explicación, dilo. Un agente que ve algo
mejorable tiende a mejorarlo sin que se lo pidas.

### Una respuesta correcta, para comparar

En un proyecto nuevo de Laravel 13 el recorrido es más o menos este. El servidor recibe la petición y la
entrega a `public/index.php`. Ese archivo carga `bootstrap/app.php`, que arma la aplicación y le dice dónde
están las rutas. Laravel busca en `routes/web.php` una ruta para la dirección `/`. Esa ruta devuelve la vista
`welcome`, que es el archivo `resources/views/welcome.blade.php`. Laravel convierte la vista en HTML y la
envía al navegador.

Si la respuesta del agente se parece, va bien. Si nombra `app/Http/Kernel.php` o un `RouteServiceProvider`,
está describiendo una versión vieja de Laravel: en un proyecto nuevo esos archivos ya no existen. Es la señal
más clara de que respondió de memoria. Pídele que lo compruebe con Boost.

## Revisa lo que hizo

- ¿La versión que dijo coincide con `php artisan --version`?
- ¿Usó las herramientas de Boost o respondió de memoria? Claude Code muestra cada herramienta que usa.
- ¿Las tablas que nombró existen? Compáralas con los archivos de `database/migrations/`.
- ¿Cambió algún archivo? `git status` debe decir que no hay cambios.
- Abre cada archivo que nombró en la explicación. ¿Existe? ¿Hace lo que dijo?
- Si algo no coincide, no lo corrijas tú en silencio. Díselo al agente con el dato real: «php artisan
  --version dice 13, no 12; vuelve a revisarlo con Boost». Así aprendes a corregirlo con pruebas y no con
  opiniones, y el agente ajusta el resto de su respuesta.

Esta forma de revisar, comparar lo que dice el agente con lo que muestra tu equipo, es la misma en todas las
lecciones. Lo que cambia es qué se compara.

## Listo cuando…

- `http://localhost:8000` muestra la página de bienvenida.
- `php artisan --version` dice Laravel 13.
- El agente respondió con datos reales de tu proyecto.
- Puedes decir, sin mirar, para qué sirven `routes/`, `app/Models/`, `resources/views/`, `database/migrations/` y `.env`.

## Repaso sin mirar

1. ¿Qué versión mínima de PHP pide Laravel 13?
2. ¿Qué tres cosas arranca `composer run dev`?
3. ¿Qué archivo nunca se sube al repositorio y por qué?
4. ¿Qué le da Laravel Boost al agente que no tiene de memoria?
5. ¿Dónde quedan escritos los errores de la aplicación?

Siguiente: [2. Rutas y controladores](02-rutas-y-controladores.md)
