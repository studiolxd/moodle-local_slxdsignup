<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Spanish strings for local_slxdsignup.
 *
 * @package    local_slxdsignup
 * @copyright  2026 Studio LXD
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['emailasusername'] = 'Correo como nombre de usuario';
$string['emailasusername_desc'] = 'El formulario no tiene el campo Nombre de usuario: el nombre de usuario de la cuenta nueva es su correo, en minúsculas. Se entra con el correo. El nombre de usuario no cambia si después cambia el correo.';
$string['emailasusername_invalid'] = 'Este correo tiene caracteres que no puede tener un nombre de usuario.';
$string['emailonce'] = 'Pedir el correo una sola vez';
$string['emailonce_desc'] = 'Sin el campo «Correo (de nuevo)».';
$string['hiddenfields'] = 'Campos estándar a ocultar en el registro';
$string['hiddenfields_desc'] = 'Campos estándar del formulario de registro (Crear cuenta) que no se muestran. Solo se pueden ocultar campos opcionales; el usuario nuevo recibe para ellos el valor por defecto del sitio (Ciudad por defecto y País por defecto, en Ajustes de ubicación). Sin ninguno elegido, el formulario no cambia.';
$string['hidecancel'] = 'Sin el botón Cancelar';
$string['hidecancel_desc'] = 'El formulario solo tiene el botón para crear la cuenta.';
$string['namesfirst'] = 'Nombres primero';
$string['namesfirst_desc'] = 'Los campos del nombre (nombre y apellidos) son los primeros del formulario.';
$string['passwordpolicyafter'] = 'Política de contraseñas bajo la contraseña';
$string['passwordpolicyafter_desc'] = 'El texto de la política de contraseñas va debajo del campo Contraseña, al que describe, en vez de encima.';
$string['pluginname'] = 'Formulario de registro';
$string['privacy:metadata'] = 'El plugin Formulario de registro no guarda datos personales: solo quita campos del formulario de registro y muestra un aviso de protección de datos.';
$string['privacynotice'] = 'Información básica sobre protección de datos';
$string['privacynotice_desc'] = 'Texto que se muestra en el formulario de registro, después de los campos y antes de los botones, con el encabezado «Información básica sobre protección de datos»: la primera capa de la información sobre el tratamiento de los datos personales (responsable, finalidad, legitimación, destinatarios, derechos y un enlace a la política de privacidad completa). Es informativo, no una casilla. Vacío, no se muestra nada.';
$string['privacynotice_heading'] = 'Información básica sobre protección de datos';
$string['terms_accept'] = 'Acepto los <a href="{$a}" target="_blank">Términos y condiciones</a>';
$string['terms_missing'] = 'Acepta los Términos y condiciones para crear tu cuenta.';
$string['termsurl'] = 'Términos y condiciones';
$string['termsurl_desc'] = 'Dirección de los términos que tiene que aceptar quien crea una cuenta: el formulario pide marcar una casilla que enlaza a ellos. Quien ya tiene cuenta no tiene que aceptar nada. Vacío, no hay casilla.';
