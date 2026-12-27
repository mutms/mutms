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
 * Strings for component 'mod_mubook', language 'de'.
 *
 * NOTE: This German translation was produced automatically by an AI language
 * model and has not yet been reviewed by a human translator. Corrections are
 * welcome.
 *
 * @package    mod_mubook
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['book_actions'] = 'Aktionen für das Buch';
$string['book_print'] = 'Buch drucken';
$string['book_toc'] = 'Inhaltsverzeichnis';
$string['book_viewall'] = 'Alle Kapitel anzeigen';
$string['chapter_actions'] = 'Aktionen für das Kapitel';
$string['chapter_actions_a'] = 'Aktionen für das Kapitel: {$a}';
$string['chapter_create'] = 'Kapitel hinzufügen';
$string['chapter_delete'] = 'Kapitel löschen';
$string['chapter_first_a'] = 'Erstes Kapitel {$a}';
$string['chapter_move'] = 'Kapitel verschieben';
$string['chapter_next_a'] = 'Nächstes Kapitel {$a}';
$string['chapter_position'] = 'Position des Kapitels';
$string['chapter_position_after'] = 'Nach {$a}';
$string['chapter_position_first'] = 'Erstes Kapitel';
$string['chapter_previous_a'] = 'Vorheriges Kapitel {$a}';
$string['chapter_title'] = 'Kapitelüberschrift';
$string['chapter_update'] = 'Kapitel bearbeiten';
$string['chapters_all'] = 'Alle Kapitel';
$string['content_actions_a'] = 'Aktionen für Inhalt {$a}';
$string['content_create'] = 'Inhalt hinzufügen';
$string['content_create_a'] = '{$a} hinzufügen';
$string['content_delete'] = 'Inhalt löschen';
$string['content_files'] = 'Dateien';
$string['content_hidden'] = 'Verborgener Inhalt';
$string['content_sortorder'] = 'Position';
$string['content_text'] = 'Text';
$string['content_type_disclosure'] = 'Schaltfläche „Lösung anzeigen“';
$string['content_type_disclosure_hide'] = 'Lösung verbergen';
$string['content_type_disclosure_hide_custom'] = 'Eigene Beschriftung zum Verbergen';
$string['content_type_disclosure_printed'] = 'Lösung';
$string['content_type_disclosure_printed_custom'] = 'Eigene Beschriftung für den Druck';
$string['content_type_disclosure_show'] = 'Lösung anzeigen';
$string['content_type_disclosure_show_custom'] = 'Eigene Beschriftung zum Anzeigen';
$string['content_type_disclosure_target'] = 'Zielinhalt';
$string['content_type_disclosure_target_info'] = 'Die Lösungsanzeige betrifft den nächsten Inhalt im selben Kapitel.';
$string['content_type_disclosure_target_none'] = 'Es gibt kein nächstes Element, die Lösungsanzeige wird deaktiviert.';
$string['content_type_html'] = 'HTML-Text';
$string['content_type_markdown'] = 'Markdown-Text';
$string['content_type_unknown'] = 'Unbekannter Inhaltstyp';
$string['content_type_unsafehtml'] = 'Unsicheres HTML im Rohformat';
$string['content_unavailable'] = 'Nicht verfügbarer Inhalt';
$string['content_unknowntype'] = 'Der Inhalt kann nicht angezeigt werden (unbekannter Inhaltstyp „{$a}“).';
$string['content_unsafetrusted'] = 'Vertrauenswürdiger unsicherer Inhalt';
$string['content_unsafetrusted_confirmation'] = 'Aktivieren Sie dies nur, wenn Sie der Quelle dieses HTML und aller zugehörigen Dateien vollständig vertrauen';
$string['content_update'] = 'Inhalt bearbeiten';
$string['content_update_a'] = '{$a} bearbeiten';
$string['contentdefault'] = 'Standard-Inhaltstyp';
$string['contentdefault_desc'] = 'Inhaltstyp, der beim Hinzufügen von Kapitelinhalten vorausgewählt ist. Unsichere Typen können nicht Standard sein.';
$string['event_all_chapters_viewed'] = 'Seite mit allen Kapiteln angezeigt';
$string['event_chapter_created'] = 'Kapitel angelegt';
$string['event_chapter_deleted'] = 'Kapitel gelöscht';
$string['event_chapter_moved'] = 'Kapitel verschoben';
$string['event_chapter_updated'] = 'Kapitel aktualisiert';
$string['event_chapter_viewed'] = 'Kapitelseite angezeigt';
$string['event_content_created'] = 'Inhalt angelegt';
$string['event_content_deleted'] = 'Inhalt gelöscht';
$string['event_content_updated'] = 'Inhalt aktualisiert';
$string['markdown_alert_caution'] = 'Vorsicht';
$string['markdown_alert_important'] = 'Wichtig';
$string['markdown_alert_note'] = 'Hinweis';
$string['markdown_alert_tip'] = 'Tipp';
$string['markdown_alert_warning'] = 'Warnung';
$string['markdown_html'] = 'HTML-Verarbeitung in Markdown';
$string['markdown_html_allow'] = 'HTML erlauben';
$string['markdown_html_escape'] = 'HTML maskieren';
$string['markdown_html_setting'] = 'Standard-HTML-Verarbeitung in Markdown';
$string['markdown_html_setting_desc'] = 'Wählen Sie die Standard-HTML-Verarbeitung in Markdown für neue interaktive Bücher.';
$string['markdown_html_strip'] = 'HTML entfernen';
$string['markdown_task_completed'] = 'Aufgabe erledigt';
$string['markdown_task_notcompleted'] = 'Aufgabe nicht erledigt';
$string['modulename'] = 'Interaktives Buch';
$string['modulename_help'] = '#### Hauptfunktionen
* Kapitel und Unterkapitel mit Inhaltsverzeichnis und Navigation zum vorherigen und nächsten Kapitel
* Inhalte in Markdown oder HTML, mit mathematischen Formeln, Code und Hinweisen
* Lösung-anzeigen-Schaltflächen und verborgene Inhalte für Trainer/innen
* Alle Kapitel auf einer Seite, druckfertig

#### Einsatzmöglichkeiten
* Kursunterlagen, Lehrbücher und Handbücher
* Übungen mit Lösungen, die Teilnehmer/innen aufdecken können
* Bücher, die gemeinsam mit Teilnehmer/innen geschrieben werden';
$string['modulename_link'] = 'mod/mubook/view';
$string['modulenameplural'] = 'Interaktive Bücher';
$string['mubook:addinstance'] = 'Neues interaktives Buch hinzufügen';
$string['mubook:editchapter'] = 'Kapitel verwalten';
$string['mubook:editcontent'] = 'Kapitelinhalte bearbeiten';
$string['mubook:usexss'] = 'Unsicheres HTML im Rohformat verwenden';
$string['mubook:view'] = 'Buchinhalte anzeigen';
$string['mubook:viewall'] = 'Buch als eine Seite anzeigen';
$string['mubook:viewhiddencontent'] = 'Verborgene Inhalte anzeigen';
$string['nocontent'] = 'Zu diesem Buch wurden noch keine Inhalte hinzugefügt.';
$string['nocontent_edit'] = 'Schalten Sie den Bearbeitungsmodus ein, um Kapitel anzulegen.';
$string['numbering'] = 'Kapitelgliederung';
$string['numberingdefault'] = 'Standard-Kapitelgliederung';
$string['page-mod-mubook-viewall'] = 'Alle Buchkapitel auf einer Seite';
$string['page-mod-mubook-viewchapter'] = 'Ein Buchkapitel pro Seite';
$string['page-mod-mubook-x'] = 'Jede Seite eines interaktiven Buchs';
$string['pluginadministration'] = 'Administration des interaktiven Buchs';
$string['pluginname'] = 'Interaktives Buch';
$string['privacy:metadata'] = 'Das Modul Interaktives Buch speichert keine personenbezogenen Daten.';
$string['restoreothertrustunsafe'] = 'Unsicheren Inhalten von anderen Websites vertrauen';
$string['restoreothertrustunsafe_desc'] = 'Aus Sicherheitsgründen wird nicht empfohlen, wiederhergestellten unsicheren Buchinhalten von anderen Websites zu vertrauen.

Wenn deaktiviert, muss jeder unsichere Inhalt, der aus Sicherungen von anderen Websites wiederhergestellt wurde, manuell als vertrauenswürdig markiert werden.';
$string['subchapter'] = 'Unterkapitel';
$string['subchapter_actions'] = 'Aktionen für das Unterkapitel';
$string['subchapter_actions_a'] = 'Aktionen für das Unterkapitel: {$a}';
$string['subchapter_create'] = 'Unterkapitel hinzufügen';
$string['subchapter_delete'] = 'Unterkapitel löschen';
$string['subchapter_move'] = 'Unterkapitel verschieben';
$string['subchapter_position'] = 'Position des Unterkapitels';
$string['subchapter_position_after'] = 'Nach {$a}';
$string['subchapter_position_first'] = 'Erstes in {$a}';
$string['subchapter_title'] = 'Überschrift des Unterkapitels';
$string['subchapter_update'] = 'Unterkapitel bearbeiten';
$string['subchapters'] = 'Unterkapitel';
$string['subchapters_delete_a'] = 'Löschen der Unterkapitel bestätigen (Anzahl: {$a})';
$string['subchapters_orphaned'] = 'Verwaiste Unterkapitel';
$string['tagarea_mubook_chapter'] = 'Kapitel interaktiver Bücher';
$string['toc'] = 'Inhaltsverzeichnis';
