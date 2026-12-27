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
 * Strings for component 'tool_musudo', language 'es'.
 *
 * NOTE: This Spanish translation was produced automatically by an AI language
 * model and has not yet been reviewed by a human translator. Corrections are
 * welcome.
 *
 * @package    tool_musudo
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['contextid'] = 'ID del contexto';
$string['error_mfadisabled'] = 'Se requiere MFA, pero el plugin MFA está desactivado; póngase en contacto con el administrador.';
$string['error_sudo_start'] = 'No se ha podido iniciar la sesión privilegiada.';
$string['event_sudo_ended'] = 'Sesión privilegiada finalizada';
$string['event_sudo_started'] = 'Sesión privilegiada iniciada';
$string['event_sudoer_created'] = 'Usuario privilegiado añadido';
$string['event_sudoer_deleted'] = 'Usuario privilegiado quitado';
$string['event_sudoer_updated'] = 'Usuario privilegiado actualizado';
$string['maxduration'] = 'Duración máxima de la sesión privilegiada';
$string['maxduration_desc'] = 'Las sesiones privilegiadas finalizan automáticamente después de este tiempo, los cambios se aplican también a las sesiones activas. Cero significa sin límite.';
$string['mfarequired'] = 'MFA obligatoria';
$string['musudo:view'] = 'Ver usuarios privilegiados';
$string['pluginname'] = 'Sesiones privilegiadas (también conocido como sudo)';
$string['privacy:metadata:tool_musudo_sudoer:mfarequired'] = 'MFA obligatoria';
$string['privacy:metadata:tool_musudo_sudoer:note'] = 'Nota';
$string['privacy:metadata:tool_musudo_sudoer:privilegesjson'] = 'Privilegios en JSON';
$string['privacy:metadata:tool_musudo_sudoer:tableexplanation'] = 'Lista de usuarios privilegiados';
$string['privacy:metadata:tool_musudo_sudoer:timecreated'] = 'Fecha de creación';
$string['privacy:metadata:tool_musudo_sudoer:userid'] = 'Usuario privilegiado';
$string['privilege_delete'] = 'Eliminar privilegio {no}';
$string['privilege_details'] = '{$a->role} en {$a->context}';
$string['privilege_heading'] = 'Privilegio {no}';
$string['privilege_more'] = 'Añadir privilegio';
$string['privileges'] = 'Privilegios';
$string['settings'] = 'Configuración de sesiones privilegiadas';
$string['sudo_end'] = 'Finalizar sesión privilegiada';
$string['sudo_end_expiry'] = 'Finalizar sesión privilegiada (finaliza a las {$a})';
$string['sudo_ended'] = 'La sesión privilegiada ha finalizado.';
$string['sudo_ended_expired'] = 'La sesión privilegiada ha finalizado porque alcanzó la duración máxima, iníciela de nuevo si es necesario.';
$string['sudo_ended_mfa'] = 'La sesión privilegiada ha finalizado porque ahora requiere verificación MFA; iníciela de nuevo si es necesario.';
$string['sudo_ended_removed'] = 'La sesión privilegiada ha finalizado porque se han retirado sus privilegios.';
$string['sudo_ended_switched'] = 'La sesión privilegiada ha finalizado porque ha cambiado de rol en un contexto privilegiado.';
$string['sudo_expiry'] = 'Finaliza automáticamente a las {$a}.';
$string['sudo_maxduration'] = 'La sesión privilegiada finaliza automáticamente después de {$a}.';
$string['sudo_start'] = 'Iniciar sesión privilegiada';
$string['sudo_started'] = 'La sesión privilegiada se ha iniciado.';
$string['sudoer'] = 'Usuario privilegiado';
$string['sudoer_create'] = 'Añadir usuario privilegiado';
$string['sudoer_delete'] = 'Quitar usuario privilegiado';
$string['sudoer_note'] = 'Nota';
$string['sudoer_update'] = 'Editar usuario privilegiado';
$string['sudoers'] = 'Usuarios privilegiados';
$string['tenant'] = 'Inquilino';
$string['warning_mfadisabled'] = 'Algunos usuarios privilegiados requieren MFA, pero el <a href="{$a}">plugin MFA</a> está desactivado. No pueden iniciar sesiones privilegiadas.';
