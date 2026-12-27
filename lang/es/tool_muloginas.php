<?php
// This file is part of MuTMS suite of plugins for Moodle™ LMS.
//
// This program is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// This program is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with this program.  If not, see <https://www.gnu.org/licenses/>.

// phpcs:disable moodle.Files.BoilerplateComment.CommentEndedTooSoon

/**
 * Strings for component 'tool_muloginas', language 'es'.
 *
 * NOTE: This Spanish translation was produced automatically by an AI language
 * model and has not yet been reviewed by a human translator. Corrections are
 * welcome.
 *
 * @package    tool_muloginas
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['creatingtoken'] = 'Preparando el token de "Entrar como"...';
$string['error_incognitoproblem'] = 'Error al iniciar la sesión "Entrar como"; asegúrese de que todas las ventanas de incógnito estén cerradas e inténtelo de nuevo.';
$string['error_invalidrequest'] = 'Se ha detectado una solicitud de "Entrar como" no válida.';
$string['error_linkexpired'] = 'El enlace de "Entrar como" ha caducado; inténtelo de nuevo si es necesario.';
$string['error_notincognito'] = 'El enlace de "Entrar como" no se ha abierto en una nueva ventana de incógnito.';
$string['info_heading'] = '"Entrar como" en {$a}';
$string['loggedinas'] = 'Ha entrado como el usuario "{$a}"; cierre la sesión o esta ventana cuando termine.';
$string['loggedoutprev'] = 'Se ha finalizado la sesión "Entrar como" anterior del usuario "{$a}".';
$string['loginas'] = 'Entrar como (en una nueva ventana de incógnito)';
$string['loginas_a'] = 'Entrar como "{$a}"';
$string['logoutinfo'] = 'La sesión "Entrar como" ha finalizado; cierre esta ventana para continuar.';
$string['messageprovider:loginas_notification'] = 'Notificación cuando alguien entra como usted';
$string['muloginas:loginas'] = 'Entrar como otro usuario en una ventana de incógnito';
$string['notification_body'] = '{$a->realuser} ha entrado como usted en {$a->site} el {$a->time}.';
$string['notification_subject'] = '{$a->realuser} ha entrado como usted';
$string['notifytarget'] = 'Notificar a los usuarios de destino';
$string['notifytarget_desc'] = 'Enviar una notificación a los usuarios cuando alguien entra como ellos en una ventana de incógnito.';
$string['pluginname'] = 'Entrar como en una ventana de incógnito';
$string['popup_link'] = 'Haga clic con el botón derecho en este enlace y seleccione <strong>Abrir enlace en ventana de incógnito</strong> o una opción similar.';
$string['privacy:metadata'] = 'El plugin Entrar como solo almacena tokens de solicitudes de corta duración, que se eliminan automáticamente en pocos días';
$string['privacy:metadata:targetuserid'] = 'ID del usuario de destino';
$string['privacy:metadata:tool_muloginas_request:tableexplanation'] = 'Tokens de solicitudes de "Entrar como"';
$string['privacy:metadata:userid'] = 'ID del usuario';
$string['taskcron'] = 'Tarea de limpieza de tokens de "Entrar como"';
