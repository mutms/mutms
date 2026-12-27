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
 * Strings for component 'tool_musudo', language 'de'.
 *
 * NOTE: This German translation was produced automatically by an AI language
 * model and has not yet been reviewed by a human translator. Corrections are
 * welcome.
 *
 * @package    tool_musudo
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['contextid'] = 'Kontext-ID';
$string['error_mfadisabled'] = 'MFA ist erforderlich, aber das MFA-Plugin ist deaktiviert. Wenden Sie sich an die Administration.';
$string['error_sudo_start'] = 'Die privilegierte Sitzung konnte nicht gestartet werden.';
$string['event_sudo_ended'] = 'Privilegierte Sitzung beendet';
$string['event_sudo_started'] = 'Privilegierte Sitzung gestartet';
$string['event_sudoer_created'] = 'Privilegierte/r Nutzer/in hinzugefügt';
$string['event_sudoer_deleted'] = 'Privilegierte/r Nutzer/in entfernt';
$string['event_sudoer_updated'] = 'Privilegierte/r Nutzer/in aktualisiert';
$string['maxduration'] = 'Maximale Dauer der privilegierten Sitzung';
$string['maxduration_desc'] = 'Privilegierte Sitzungen werden nach dieser Zeit automatisch beendet, Änderungen gelten auch für aktive Sitzungen. Null bedeutet keine Begrenzung.';
$string['mfarequired'] = 'MFA erforderlich';
$string['musudo:view'] = 'Privilegierte Nutzer/innen anzeigen';
$string['pluginname'] = 'Privilegierte Sitzungen (sudo)';
$string['privacy:metadata:tool_musudo_sudoer:mfarequired'] = 'MFA erforderlich';
$string['privacy:metadata:tool_musudo_sudoer:note'] = 'Hinweis';
$string['privacy:metadata:tool_musudo_sudoer:privilegesjson'] = 'Privilegien als JSON';
$string['privacy:metadata:tool_musudo_sudoer:tableexplanation'] = 'Liste der privilegierten Nutzer/innen';
$string['privacy:metadata:tool_musudo_sudoer:timecreated'] = 'Erstellungsdatum';
$string['privacy:metadata:tool_musudo_sudoer:userid'] = 'Privilegierte/r Nutzer/in';
$string['privilege_delete'] = 'Privileg {no} löschen';
$string['privilege_details'] = '{$a->role} in {$a->context}';
$string['privilege_heading'] = 'Privileg {no}';
$string['privilege_more'] = 'Privileg hinzufügen';
$string['privileges'] = 'Privilegien';
$string['settings'] = 'Einstellungen für privilegierte Sitzungen';
$string['sudo_end'] = 'Privilegierte Sitzung beenden';
$string['sudo_end_expiry'] = 'Privilegierte Sitzung beenden (endet um {$a})';
$string['sudo_ended'] = 'Die privilegierte Sitzung wurde beendet.';
$string['sudo_ended_expired'] = 'Die privilegierte Sitzung wurde beendet, weil sie die maximale Dauer erreicht hat. Starten Sie sie bei Bedarf erneut.';
$string['sudo_ended_mfa'] = 'Die privilegierte Sitzung wurde beendet, weil sie jetzt eine MFA-Überprüfung erfordert. Starten Sie sie bei Bedarf erneut.';
$string['sudo_ended_removed'] = 'Die privilegierte Sitzung wurde beendet, weil Ihre Berechtigungen entfernt wurden.';
$string['sudo_ended_switched'] = 'Die privilegierte Sitzung wurde beendet, weil Sie in einem privilegierten Kontext die Rolle gewechselt haben.';
$string['sudo_expiry'] = 'Sie endet automatisch um {$a}.';
$string['sudo_maxduration'] = 'Die privilegierte Sitzung endet automatisch nach {$a}.';
$string['sudo_start'] = 'Privilegierte Sitzung starten';
$string['sudo_started'] = 'Die privilegierte Sitzung wurde gestartet.';
$string['sudoer'] = 'Privilegierte/r Nutzer/in';
$string['sudoer_create'] = 'Privilegierte/n Nutzer/in hinzufügen';
$string['sudoer_delete'] = 'Privilegierte/n Nutzer/in entfernen';
$string['sudoer_note'] = 'Hinweis';
$string['sudoer_update'] = 'Privilegierte/n Nutzer/in bearbeiten';
$string['sudoers'] = 'Privilegierte Nutzer/innen';
$string['tenant'] = 'Mandant';
$string['warning_mfadisabled'] = 'Einige privilegierte Nutzer/innen benötigen MFA, aber das <a href="{$a}">MFA-Plugin</a> ist deaktiviert. Sie können keine privilegierten Sitzungen starten.';
