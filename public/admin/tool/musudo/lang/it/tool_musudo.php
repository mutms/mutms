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
 * Strings for component 'tool_musudo', language 'it'.
 *
 * @package    tool_musudo
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['contextid'] = 'ID del contesto';
$string['error_mfadisabled'] = 'È richiesta la MFA ma il plugin MFA è disattivato, contatta l\'amministratore.';
$string['error_sudo_start'] = 'Impossibile avviare la sessione privilegiata.';
$string['event_sudo_ended'] = 'Fine della sessione privilegiata';
$string['event_sudo_started'] = 'Avvio della sessione privilegiata';
$string['event_sudoer_created'] = 'Aggiunta utente privilegiato';
$string['event_sudoer_deleted'] = 'Rimozione utente privilegiato';
$string['event_sudoer_updated'] = 'Aggiornamento utente privilegiato';
$string['maxduration'] = 'Durata massima della sessione privilegiata';
$string['maxduration_desc'] = 'Le sessioni privilegiate terminano automaticamente dopo questo tempo, le modifiche si applicano anche alle sessioni attive. Zero significa nessun limite.';
$string['mfarequired'] = 'MFA obbligatoria';
$string['musudo:view'] = 'Visualizzare gli utenti privilegiati';
$string['pluginname'] = 'Sessioni privilegiate (sudo)';
$string['privacy:metadata:tool_musudo_sudoer:mfarequired'] = 'MFA obbligatoria';
$string['privacy:metadata:tool_musudo_sudoer:note'] = 'Nota';
$string['privacy:metadata:tool_musudo_sudoer:privilegesjson'] = 'Privilegi in JSON';
$string['privacy:metadata:tool_musudo_sudoer:tableexplanation'] = 'Elenco degli utenti privilegiati';
$string['privacy:metadata:tool_musudo_sudoer:timecreated'] = 'Data di creazione';
$string['privacy:metadata:tool_musudo_sudoer:userid'] = 'Utente privilegiato';
$string['privilege_delete'] = 'Elimina privilegio {no}';
$string['privilege_details'] = '{$a->role} nel contesto {$a->context}';
$string['privilege_heading'] = 'Privilegio {no}';
$string['privilege_more'] = 'Aggiungi privilegio';
$string['privileges'] = 'Privilegi';
$string['settings'] = 'Impostazioni delle sessioni privilegiate';
$string['sudo_end'] = 'Termina sessione privilegiata';
$string['sudo_end_expiry'] = 'Termina sessione privilegiata (termina alle {$a})';
$string['sudo_ended'] = 'La sessione privilegiata è terminata.';
$string['sudo_ended_expired'] = 'La sessione privilegiata è terminata perché ha raggiunto la durata massima, avviala di nuovo se necessario.';
$string['sudo_ended_mfa'] = 'La sessione privilegiata è terminata perché ora richiede la verifica MFA, avviala di nuovo se necessario.';
$string['sudo_ended_removed'] = 'La sessione privilegiata è terminata perché i tuoi privilegi sono stati rimossi.';
$string['sudo_ended_switched'] = 'La sessione privilegiata è terminata perché hai cambiato ruolo in un contesto privilegiato.';
$string['sudo_expiry'] = 'Termina automaticamente alle {$a}.';
$string['sudo_maxduration'] = 'La sessione privilegiata termina automaticamente dopo {$a}.';
$string['sudo_start'] = 'Avvia sessione privilegiata';
$string['sudo_started'] = 'La sessione privilegiata è stata avviata.';
$string['sudoer'] = 'Utente privilegiato';
$string['sudoer_create'] = 'Aggiungi utente privilegiato';
$string['sudoer_delete'] = 'Rimuovi utente privilegiato';
$string['sudoer_note'] = 'Nota';
$string['sudoer_update'] = 'Modifica utente privilegiato';
$string['sudoers'] = 'Utenti privilegiati';
$string['tenant'] = 'Tenant';
$string['warning_mfadisabled'] = 'Alcuni utenti privilegiati richiedono la MFA, ma il <a href="{$a}">plugin MFA</a> è disattivato. Non possono avviare sessioni privilegiate.';
