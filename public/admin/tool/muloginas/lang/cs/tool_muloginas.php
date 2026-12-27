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
 * Strings for component 'tool_muloginas', language 'cs'.
 *
 * @package    tool_muloginas
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['creatingtoken'] = 'Připravuje se token pro „Přihlásit se jako“...';
$string['error_incognitoproblem'] = 'Chyba při inicializaci relace „Přihlásit se jako“. Ujistěte se, že jsou všechna anonymní okna zavřená, a zkuste to znovu.';
$string['error_invalidrequest'] = 'Zjištěn neplatný požadavek „Přihlásit se jako“.';
$string['error_linkexpired'] = 'Platnost odkazu „Přihlásit se jako“ vypršela, v případě potřeby to zkuste znovu.';
$string['error_notincognito'] = 'Odkaz „Přihlásit se jako“ nebyl otevřen v novém anonymním okně.';
$string['info_heading'] = '„Přihlásit se jako“ na stránkách {$a}';
$string['loggedinas'] = 'Nyní jste přihlášeni jako uživatel „{$a}“, po dokončení se odhlaste nebo zavřete toto okno.';
$string['loggedoutprev'] = 'Předchozí relace „Přihlásit se jako“ pro uživatele „{$a}“ byla ukončena.';
$string['loginas'] = 'Přihlásit se jako (přes nové anonymní okno)';
$string['loginas_a'] = 'Přihlásit se jako „{$a}“';
$string['logoutinfo'] = 'Relace „Přihlásit se jako“ byla ukončena, pokračujte zavřením tohoto okna.';
$string['messageprovider:loginas_notification'] = 'Oznámení, když se někdo přihlásí jako vy';
$string['muloginas:loginas'] = 'Přihlásit se jako přes anonymní okno';
$string['notification_body'] = 'Uživatel {$a->realuser} se přihlásil jako vy na stránkách {$a->site} dne {$a->time}.';
$string['notification_subject'] = 'Uživatel {$a->realuser} se přihlásil jako vy';
$string['notifytarget'] = 'Posílat oznámení cílovým uživatelům';
$string['notifytarget_desc'] = 'Odeslat uživatelům oznámení, když se někdo přihlásí jako oni přes anonymní okno.';
$string['pluginname'] = 'Přihlásit se jako přes anonymní okno';
$string['popup_link'] = 'Klikněte na tento odkaz pravým tlačítkem myši a vyberte možnost <strong>Otevřít odkaz v anonymním okně</strong> nebo podobnou.';
$string['privacy:metadata'] = 'Plugin „Přihlásit se jako“ ukládá pouze krátkodobé tokeny požadavků, které jsou automaticky odstraněny během několika dní';
$string['privacy:metadata:targetuserid'] = 'ID cílového uživatele';
$string['privacy:metadata:tool_muloginas_request:tableexplanation'] = 'Tokeny požadavků „Přihlásit se jako“';
$string['privacy:metadata:userid'] = 'ID uživatele';
$string['taskcron'] = 'Úloha odstraňování tokenů „Přihlásit se jako“';
