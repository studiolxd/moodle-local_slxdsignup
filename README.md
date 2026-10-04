# Formulario de registro (`local_slxdsignup`)

Plugin local de Moodle que permite **quitar campos estándar opcionales del formulario de registro** (*Crear cuenta*,
`login/signup.php`) sin tocar el núcleo. Desarrollado por Studio LXD; es genérico (sin textos ni datos de ninguna
organización).

## Requisitos

- Moodle 5.3 o superior (`requires = 2026100200`, `supported = [503, 503]`) y PHP 8.3 o superior.
- Sin dependencias de otros plugins.
- Versión 0.1.0, madurez ALPHA.

## Instalación

1. Copiar la carpeta en `public/local/slxdsignup`.
2. Ejecutar la actualización: *Administración del sitio > Notificaciones*, o `php admin/cli/upgrade.php`.

## Configuración

*Administración del sitio > Plugins > Plugins locales > Formulario de registro*:

| Ajuste | Nombre | Por defecto | Qué hace |
|---|---|---|---|
| Campos estándar a ocultar en el registro | `local_slxdsignup/hiddenfields` | Ninguno | Multiselección de los campos que no se muestran en el formulario de registro: **Ciudad** (`city`) y **País** (`country`). Se guarda como lista separada por comas (`city,country`). |

Solo se ofrecen campos **opcionales**: el nombre de usuario, la contraseña, el correo (y su confirmación) y los campos de
nombre obligatorios los comprueba el núcleo al crear la cuenta, así que quitarlos rompería el registro. Cualquier otro valor
guardado en el ajuste se ignora.

El usuario que se registra sin esos campos recibe el **valor por defecto del sitio** (`core_user::create_user()`):
*Ciudad por defecto* (`defaultcity`) y *País por defecto* (`country`), en *Administración del sitio > Ubicación > Ajustes de ubicación*.
Se pueden cambiar después en su perfil.

## Cómo funciona

Implementa el callback `local_slxdsignup_extend_signup_form($mform)`, al que llama `core_login_extend_signup_form()`
después de añadir los campos estándar y los campos de perfil del registro (y antes de la aceptación de la política del
sitio y de los botones). Para cada campo elegido comprueba que existe (`elementExists`) y lo quita (`removeElement`); la
validación del núcleo (`signup_validate_data()`) no exige ciudad ni país.

## Privacidad

No guarda datos personales (`null_provider`): solo quita campos de un formulario.

## Pruebas

- PHPUnit: `tests/signup_fields_test.php` (sin cambios por defecto, campos quitados, valores no admitidos ignorados,
  opciones del ajuste y el formulario de registro real del núcleo) y `tests/privacy/provider_test.php`.
- CI: `.github/workflows/ci.yml` (moodle-plugin-ci 4; `main` × PHP 8.3/8.4 × MariaDB/PostgreSQL 17).

## Licencia

© 2026 Studio LXD · GNU GPL v3 o posterior.
