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
 * Strings for component 'tool_musudo', language 'cs'.
 *
 * @package    tool_musudo
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['contextid'] = 'ID kontextu';
$string['error_mfadisabled'] = 'Je vyžadováno MFA, ale plugin MFA je vypnutý, kontaktujte správce.';
$string['error_sudo_start'] = 'Privilegovanou relaci se nepodařilo zahájit.';
$string['event_sudo_ended'] = 'Privilegovaná relace ukončena';
$string['event_sudo_started'] = 'Privilegovaná relace zahájena';
$string['event_sudoer_created'] = 'Privilegovaný uživatel přidán';
$string['event_sudoer_deleted'] = 'Privilegovaný uživatel odebrán';
$string['event_sudoer_updated'] = 'Privilegovaný uživatel upraven';
$string['maxduration'] = 'Maximální délka privilegované relace';
$string['maxduration_desc'] = 'Privilegované relace se po této době automaticky ukončí, změny platí i pro probíhající relace. Nula znamená bez omezení.';
$string['mfarequired'] = 'Vyžadováno MFA';
$string['musudo:view'] = 'Zobrazit privilegované uživatele';
$string['pluginname'] = 'Privilegované relace (neboli sudo)';
$string['privacy:metadata:tool_musudo_sudoer:mfarequired'] = 'Vyžadováno MFA';
$string['privacy:metadata:tool_musudo_sudoer:note'] = 'Poznámka';
$string['privacy:metadata:tool_musudo_sudoer:privilegesjson'] = 'Privilegia v JSON';
$string['privacy:metadata:tool_musudo_sudoer:tableexplanation'] = 'Seznam privilegovaných uživatelů';
$string['privacy:metadata:tool_musudo_sudoer:timecreated'] = 'Datum vytvoření';
$string['privacy:metadata:tool_musudo_sudoer:userid'] = 'Privilegovaný uživatel';
$string['privilege_delete'] = 'Odstranit privilegium {no}';
$string['privilege_details'] = '{$a->role} v kontextu {$a->context}';
$string['privilege_heading'] = 'Privilegium {no}';
$string['privilege_more'] = 'Přidat privilegium';
$string['privileges'] = 'Privilegia';
$string['settings'] = 'Nastavení privilegovaných relací';
$string['sudo_end'] = 'Ukončit privilegovanou relaci';
$string['sudo_end_expiry'] = 'Ukončit privilegovanou relaci (končí v {$a})';
$string['sudo_ended'] = 'Privilegovaná relace byla ukončena.';
$string['sudo_ended_expired'] = 'Privilegovaná relace byla ukončena, protože dosáhla maximální délky, v případě potřeby ji zahajte znovu.';
$string['sudo_ended_mfa'] = 'Privilegovaná relace byla ukončena, protože nyní vyžaduje ověření MFA, v případě potřeby ji spusťte znovu.';
$string['sudo_ended_removed'] = 'Privilegovaná relace byla ukončena, protože vaše oprávnění byla odebrána.';
$string['sudo_ended_switched'] = 'Privilegovaná relace byla ukončena, protože jste v privilegovaném kontextu přepnuli roli.';
$string['sudo_expiry'] = 'Automaticky skončí v {$a}.';
$string['sudo_maxduration'] = 'Privilegovaná relace se automaticky ukončí po {$a}.';
$string['sudo_start'] = 'Zahájit privilegovanou relaci';
$string['sudo_started'] = 'Privilegovaná relace byla zahájena.';
$string['sudoer'] = 'Privilegovaný uživatel';
$string['sudoer_create'] = 'Přidat privilegovaného uživatele';
$string['sudoer_delete'] = 'Odebrat privilegovaného uživatele';
$string['sudoer_note'] = 'Poznámka';
$string['sudoer_update'] = 'Upravit privilegovaného uživatele';
$string['sudoers'] = 'Privilegovaní uživatelé';
$string['tenant'] = 'Klient';
$string['warning_mfadisabled'] = 'Někteří privilegovaní uživatelé vyžadují MFA, ale <a href="{$a}">plugin MFA</a> je vypnutý. Nemohou spustit privilegovanou relaci.';
