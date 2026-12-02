# Sistema de Registro de Emociones y Salud Mental

## Este proyecto nació de la necesidad de contar con un espacio propio y accesible para visibilizar la importancia de la salud mental en el día a día. Muchas veces guardamos lo que sentimos o pasamos por alto nuestras emociones; por ello, la idea principal fue diseñar una herramienta digital sencilla que invite a reflexionar sobre cómo nos sentimos, promoviendo el autocuidado y ofreciendo pequeños hábitos saludables al alcance de un clic.

**Autor:** Jolette Carrasco Lorenzana 
**Contacto:** [joletteloren@gmail.com]
**[Visitar el sistema en línea](http://jolettesaludmental.atwebpages.com/)

![Vista previa del sistema](https://0201.nccdn.net/1_2/000/000/155/de6/02-640x480.jpg)




## Qué hace el sistema
* **Registro anónimo:** Permite a los usuarios seleccionar cómo se sienten hoy (Tranquilo/a, Feliz, Triste, Ansioso/a) y la intensidad de su emoción sin comprometer su privacidad.
* **Consejos de salud mental:** Ofrece pequeños hábitos y prácticas recomendadas para el bienestar diario.

## Cómo funciona

1. **Selecciona tu emoción:** El usuario elige su estado de ánimo actual desde un menú desplegable.
2. **Indica la intensidad:** Califica qué tan fuerte siente dicha emoción en una escala del 1 al 5.
3. **Guarda tu registro:** Al hacer clic en el botón de envío, los datos se procesan mediante PHP (`guardar.php`) y se almacenan en la base de datos MySQL.

## Cómo funciona el desarrollo
El proyecto está construido utilizando un flujo web clásico basado en formularios HTML, procesamiento con PHP y persistencia en una base de datos relacional. El proceso técnico se divide en las siguientes etapas:

1. **Interfaz de usuario (index.php):**
   El usuario ingresa a la plataforma y se encuentra con un formulario amigable. Desde ahí selecciona su estado de ánimo actual mediante un menú desplegable y califica la intensidad en una escala del 1 al 5. Esta vista también incluye la sección estática de consejos de bienestar.

2. **Conexión y seguridad (conexion.php):**
   Una vez que el usuario presiona el botón de envío, el sistema activa un script dedicado exclusivamente a establecer la conexión con el servidor de base de datos MySQL mediante credenciales seguras, asegurando que la comunicación sea estable.

3. **Procesamiento de datos (guardar.php):**
   Este script recibe los datos enviados por el formulario mediante el método correspondiente. Valida la información y construye la sentencia SQL necesaria para insertar el registro del usuario (emoción, intensidad y fecha) dentro de la base de datos de manera automatizada.


## Arquitectura del proyecto

  * **index.php**  Página principal que contiene el formulario de registro y la sección de consejos.
  * **conexion.php**  Establece la conexión segura entre PHP y la base de datos MySQL.
  * **guardar.php** Procesa los datos enviados por el formulario y los inserta en la base de datos.
  * **salud_mental.sql**  Estructura de la base de datos utilizada para almacenar los registros de emociones.
  * **estilo.css**  Hoja de estilos para darle diseño, colores y adaptabilidad visual al sitio.


