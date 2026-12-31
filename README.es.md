# Formulario de registro (`local_slxdsignup`)

English: [README.md](README.md)

Plugin local de Moodle que permite **quitar campos estándar opcionales del formulario de registro** (*Crear cuenta*,
`login/signup.php`), **mostrar la información básica sobre protección de datos** (la «primera capa» del art. 13 del
RGPD) antes de los botones y **simplificar el formulario** (correo como nombre de usuario, correo una sola vez, nombres
primero, política de contraseñas bajo la contraseña, sin Cancelar), sin tocar el núcleo. Desarrollado por Studio LXD; es genérico (sin textos ni datos de ninguna
organización).

## Requisitos

- Moodle 4.5 a 5.3 (`requires = 2024100700`, `supported = [405, 503]`) y PHP 8.1 o superior (el mínimo que exija la versión de Moodle).
- Sin dependencias de otros plugins.
- Versión 0.5.0, madurez ALPHA.

## Instalación

1. Copiar la carpeta en `local/slxdsignup` (en Moodle 5.1 o superior, `public/local/slxdsignup`).
2. Ejecutar la actualización: *Administración del sitio > Notificaciones*, o `php admin/cli/upgrade.php`.

## Configuración

*Administración del sitio > Plugins > Plugins locales > Formulario de registro*:

| Ajuste | Nombre | Por defecto | Qué hace |
|---|---|---|---|
| Campos estándar a ocultar en el registro | `local_slxdsignup/hiddenfields` | Ninguno | Multiselección de los campos que no se muestran en el formulario de registro: **Ciudad** (`city`) y **País** (`country`). Se guarda como lista separada por comas (`city,country`). |
| Nombres primero | `local_slxdsignup/namesfirst` | No | Los campos del nombre (nombre y apellidos, en el orden del núcleo) son los primeros del formulario. |
| Correo como nombre de usuario | `local_slxdsignup/emailasusername` | No | Sin el campo *Nombre de usuario*: el de la cuenta nueva es su correo, en minúsculas. Se entra con el correo. El nombre de usuario no cambia si después cambia el correo. |
| Pedir el correo una sola vez | `local_slxdsignup/emailonce` | No | Sin el campo *Correo (de nuevo)*. |
| Política de contraseñas bajo la contraseña | `local_slxdsignup/passwordpolicyafter` | No | El texto de la política de contraseñas va debajo del campo *Contraseña*, que lo enlaza con `aria-describedby`, en vez de encima. |
| Sin el botón Cancelar | `local_slxdsignup/hidecancel` | No | El formulario solo tiene el botón para crear la cuenta. |
| Términos y condiciones | `local_slxdsignup/termsurl` | Vacío | Dirección de los términos: el formulario tiene una casilla obligatoria, sin marcar, «Acepto los Términos y condiciones», que enlaza a ellos. Solo afecta a las cuentas nuevas (la política del sitio del núcleo se la pide también a quien ya tiene cuenta). Vacío, no hay casilla. |
| Información básica sobre protección de datos | `local_slxdsignup/privacynotice` | Vacío | Texto con formato (editor HTML) que se muestra en el formulario de registro antes de los botones. Vacío, no se muestra nada. |

Solo se ofrecen campos **opcionales**: el nombre de usuario, la contraseña, el correo (y su confirmación) y los campos de
nombre obligatorios los comprueba el núcleo al crear la cuenta, así que quitarlos rompería el registro. Cualquier otro valor
guardado en el ajuste se ignora.

El usuario que se registra sin esos campos recibe el **valor por defecto del sitio** (`core_user::create_user()`):
*Ciudad por defecto* (`defaultcity`) y *País por defecto* (`country`), en *Administración del sitio > Ubicación > Ajustes de ubicación*.
Se pueden cambiar después en su perfil.

### Información básica sobre protección de datos

Es la primera capa de la información que el RGPD (art. 13) obliga a dar al recoger los datos: lo habitual es una tabla
breve de dos columnas (*Responsable*, *Finalidad*, *Legitimación*, *Destinatarios*, *Derechos*, *Información adicional*)
con un enlace a la política de privacidad completa. Es solo informativa (no es una casilla obligatoria; para la
aceptación de una política está la política del sitio del núcleo o `tool_policy`).

Se muestra como una región con el encabezado «Información básica sobre protección de datos» (cadena
`privacynotice_heading`) y el texto del ajuste pasado por `format_text()` en el contexto del sistema (HTML limpiado y
filtros del sitio). La presentación está en la plantilla `local_slxdsignup/privacy_notice` (clases de Bootstrap: borde,
esquinas redondeadas, texto pequeño), que un tema puede sobrescribir en `templates/local_slxdsignup/privacy_notice.mustache`;
los enlaces conviene ponerlos absolutos o relativos a la raíz del sitio.

## Cómo funciona

Implementa el callback `local_slxdsignup_extend_signup_form($mform)`, al que llama `core_login_extend_signup_form()`
después de añadir los campos estándar y los campos de perfil del registro (y antes de la aceptación de la política del
sitio y de los botones). Para cada campo elegido comprueba que existe (`elementExists`) y lo quita (`removeElement`); la
validación del núcleo (`signup_validate_data()`) no exige ciudad ni país.

Después, si el ajuste `privacynotice` no está vacío, añade el aviso (`\local_slxdsignup\output\privacy_notice`, un
renderable/templatable) como elemento `static` `local_slxdsignup_privacynotice` y cierra antes de él la sección abierta
(`closeHeaderBefore`), para que no quede dentro de la última categoría de campos de perfil. Queda así después de todos
los campos y justo antes de los botones; si el sitio usa la política del sitio del núcleo (`sitepolicy`), su casilla de
aceptación la añade el núcleo después del callback, así que en ese caso va entre el aviso y los botones.

Las opciones de simplificación (`\local_slxdsignup\signup_options`), también en ese callback:

- **Correo como nombre de usuario** y **correo una sola vez**: el núcleo sigue leyendo `username` y `email2` al validar
  (`signup_validate_data()`) y al crear la cuenta, así que sus campos se cambian por uno que no se dibuja
  (`\local_slxdsignup\form\copy_element`) y cuyo valor es siempre el correo enviado (el nombre de usuario, en
  minúsculas); lo que llegue con su nombre se ignora. Los errores del nombre de usuario, un campo que ya no se ve, se dicen
  en el correo (callback `local_slxdsignup_validate_extend_signup_form()`): ya existe, con el texto del núcleo del correo
  ya registrado, o tiene caracteres que un nombre de usuario no admite (`+`, por ejemplo, si el sitio no permite
  *caracteres extendidos en nombres de usuario*, `extendedusernamechars`).
- **Nombres primero** y **política bajo la contraseña**: mueven los campos (`removeElement` sin quitar sus reglas e
  `insertElementBefore`).
- **Sin Cancelar**: el callback no puede quitar el botón, porque el núcleo añade los botones después de llamarlo; añade
  a la página la clase `local-slxdsignup-nocancel`, con la que `styles.css` lo oculta.

## Privacidad

No guarda datos personales (`null_provider`): solo quita campos de un formulario y muestra un texto que es un ajuste del
sitio.

## Pruebas

- PHPUnit: `tests/signup_options_test.php` (formulario del núcleo sin cambios por defecto, nombres primero, política
  bajo la contraseña, correo como nombre de usuario y una sola vez con un envío simulado, clase sin Cancelar,
  validación), `tests/signup_fields_test.php` (sin cambios por defecto, campos quitados, valores no admitidos ignorados,
  opciones del ajuste y el formulario de registro real del núcleo), `tests/output/privacy_notice_test.php` (ajuste
  vacío, plantilla con encabezado y texto limpiado, posición antes de los botones en el formulario del núcleo) y
  `tests/privacy/provider_test.php`.
- CI: `.github/workflows/ci.yml` (moodle-plugin-ci 4; Moodle 4.5, 5.1, 5.2 y 5.3 (PHP 8.1 a 8.4, PostgreSQL 17 y MariaDB 11.4)).

## Licencia

© 2026 Studio LXD · GNU GPL v3 o posterior.
