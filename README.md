# Sistema de Registro de Emociones y Salud Mental

**Autor:** [Jolette Carrasco Lorenzana]  
**Contacto:** [joletteloren@gmail.com]  
**Link de la página:** [Ver proyecto en línea](http://tu-pagina.atwebpages.com/index.php)

![Vista previa del sistema](https://via.placeholder.com/800x400.png?text=Captura+de+tu+sistema+aqui)

## ¿Qué hace el sistema?

* **Registro anónimo:** Permite a los usuarios seleccionar cómo se sienten hoy (Tranquilo/a, Feliz, Triste, Ansioso/a) y la intensidad de su emoción sin comprometer su privacidad.
* **Consejos de salud mental:** Ofrece pequeños hábitos y recomendaciones prácticas para el bienestar diario.

## Cómo funciona

1. **Selecciona tu emoción:** El usuario elige su estado de ánimo actual desde un menú desplegable.
2. **Indica la intensidad:** Califica qué tan fuerte siente dicha emoción en una escala del 1 al 5.
3. **Guarda tu registro:** Al hacer clic en el botón de envío, los datos se procesan mediante PHP (`guardar.php`) y se almacenan en la base de datos MySQL.

## Arquitectura del proyecto

| Archivo | Función principal |
| :--- | :--- |
| `index.php` | Vista principal que contiene el formulario de registro y la sección de consejos. |
| `conexion.php` | Establece la conexión segura entre PHP y la base de datos MySQL. |
| `guardar.php` | Procesa los datos enviados por el formulario y los inserta en la base de datos. |
| `salud_mental.sql` | Estructura de la base de datos utilizada para almacenar los registros de emociones. |
| `estilo.css` | Hoja de estilos para darle diseño, colores y adaptabilidad visual al sitio. |
