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
 * Strings for component 'tool_muloginas', language 'de'.
 *
 * NOTE: This German translation was produced automatically by an AI language
 * model and has not yet been reviewed by a human translator. Corrections are
 * welcome.
 *
 * @package    tool_muloginas
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['creatingtoken'] = 'Token für „Anmelden als“ wird vorbereitet...';
$string['error_incognitoproblem'] = 'Fehler beim Initialisieren der Sitzung „Anmelden als“. Stellen Sie sicher, dass alle Inkognitofenster geschlossen sind, und versuchen Sie es erneut.';
$string['error_invalidrequest'] = 'Ungültige Anfrage „Anmelden als“ erkannt.';
$string['error_linkexpired'] = 'Der Link „Anmelden als“ ist abgelaufen, versuchen Sie es bei Bedarf erneut.';
$string['error_notincognito'] = 'Der Link „Anmelden als“ wurde nicht in einem neuen Inkognitofenster geöffnet.';
$string['info_heading'] = 'Anmelden als auf {$a}';
$string['loggedinas'] = 'Sie sind jetzt als Nutzer/in „{$a}“ angemeldet. Melden Sie sich ab oder schließen Sie dieses Fenster, wenn Sie fertig sind.';
$string['loggedoutprev'] = 'Die vorherige Sitzung „Anmelden als“ für Nutzer/in „{$a}“ wurde beendet.';
$string['loginas'] = 'Anmelden als (über neues Inkognitofenster)';
$string['loginas_a'] = 'Anmelden als „{$a}“';
$string['logoutinfo'] = 'Die Sitzung „Anmelden als“ wurde beendet. Schließen Sie dieses Fenster, um fortzufahren.';
$string['messageprovider:loginas_notification'] = 'Benachrichtigung, wenn sich jemand als Sie anmeldet';
$string['muloginas:loginas'] = 'Anmelden als über Inkognitofenster';
$string['notification_body'] = '{$a->realuser} hat sich am {$a->time} auf {$a->site} als Sie angemeldet.';
$string['notification_subject'] = '{$a->realuser} hat sich als Sie angemeldet';
$string['notifytarget'] = 'Ziel-Nutzer/innen benachrichtigen';
$string['notifytarget_desc'] = 'Nutzer/innen benachrichtigen, wenn sich jemand über ein Inkognitofenster als sie anmeldet.';
$string['pluginname'] = 'Anmelden als über Inkognitofenster';
$string['popup_link'] = 'Klicken Sie mit der rechten Maustaste auf diesen Link und wählen Sie <strong>Link in Inkognitofenster öffnen</strong> oder eine ähnliche Option.';
$string['privacy:metadata'] = 'Das Plugin „Anmelden als“ speichert nur kurzlebige Anfrage-Token, die innerhalb weniger Tage automatisch gelöscht werden.';
$string['privacy:metadata:targetuserid'] = 'ID der Ziel-Nutzer/in';
$string['privacy:metadata:tool_muloginas_request:tableexplanation'] = 'Anfrage-Token für „Anmelden als“';
$string['privacy:metadata:userid'] = 'Nutzer-ID';
$string['taskcron'] = 'Bereinigung der Token für „Anmelden als“';
