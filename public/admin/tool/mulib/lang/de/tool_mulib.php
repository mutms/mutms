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
 * Strings for component 'tool_mulib', language 'de'.
 *
 * NOTE: This German translation was produced automatically by an AI language
 * model and has not yet been reviewed by a human translator. Corrections are
 * welcome.
 *
 * @package    tool_mulib
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['environment_sqlsrv_incompatible'] = 'MS SQL Server ist nicht mit MuTMS-Plugins kompatibel.';
$string['environment_windows_unsupported'] = 'MS Windows wird als Webserver für MuTMS-Plugins nicht unterstützt.';
$string['extdb'] = 'Externe Datenbanken';
$string['extdb_exception'] = 'Fehler bei der Kommunikation mit der externen Datenbank';
$string['extdb_queries'] = 'Abfragen an externe Datenbanken';
$string['extdb_query'] = 'Abfrage an externe Datenbank';
$string['extdb_query_check'] = 'Abfrage prüfen';
$string['extdb_query_create'] = 'Abfrage hinzufügen';
$string['extdb_query_delete'] = 'Abfrage löschen';
$string['extdb_query_sqlquery'] = 'SQL-Abfrage';
$string['extdb_query_status'] = 'Status der Abfrage';
$string['extdb_query_type'] = 'Abfragetyp';
$string['extdb_query_update'] = 'Abfrage bearbeiten';
$string['extdb_server'] = 'Externer Datenbankserver';
$string['extdb_server_check'] = 'Verbindung prüfen';
$string['extdb_server_create'] = 'Server hinzufügen';
$string['extdb_server_dboptions'] = 'PDO-Optionen (JSON)';
$string['extdb_server_dboptions_help'] = 'Optional können Sie zusätzliche Verbindungsoptionen für den PDO-Datenbanktreiber im JSON-Format angeben. Verwenden Sie Zahlen statt PHP-Konstanten.';
$string['extdb_server_dbpass'] = 'Datenbankkennwort';
$string['extdb_server_dbpass_change'] = 'Anderes Kennwort verwenden';
$string['extdb_server_dbuser'] = 'Datenbanknutzer/in';
$string['extdb_server_delete'] = 'Server löschen';
$string['extdb_server_dsn'] = 'PDO DSN';
$string['extdb_server_dsn_help'] = 'Der Data Source Name (DSN) definiert eine Verbindung zum Datenbankserver. Ausführliche Informationen finden Sie in der [Dokumentation der PHP-Erweiterung PDO](https://www.php.net/manual/en/pdo.connections.php).';
$string['extdb_server_extensions'] = 'Verfügbare PDO-Erweiterungen: {$a}';
$string['extdb_server_status'] = 'Verbindungsstatus';
$string['extdb_server_update'] = 'Server bearbeiten';
$string['extdb_servers'] = 'Externe Datenbankserver';
$string['file_zip_invalid'] = 'Die Datei ist kein gültiges ZIP-Archiv.';
$string['file_zip_toolarge'] = 'Das ZIP-Archiv belegt entpackt mehr als {$a}.';
$string['file_zip_toomanyfiles'] = 'Das ZIP-Archiv enthält mehr als {$a} Dateien.';
$string['filterbar_add'] = 'Filter hinzufügen';
$string['filterbar_any'] = 'Alle';
$string['filterbar_remove'] = 'Filter entfernen';
$string['filterbar_resetall'] = 'Filter zurücksetzen';
$string['filterbar_resetdefault'] = 'Auf Standard zurücksetzen';
$string['import_delimiter'] = 'CSV-Trennzeichen';
$string['import_delimiter_auto'] = 'Automatisch erkennen';
$string['import_encoding'] = 'Kodierung';
$string['import_error_empty'] = 'Es wurden keine verwendbaren Zeilen gefunden.';
$string['import_error_parse'] = 'Die Daten können nicht gelesen werden: {$a}';
$string['import_error_source'] = 'Fügen Sie die Daten ein oder laden Sie eine Datei hoch.';
$string['import_file'] = 'Quelldatei';
$string['import_file_or'] = 'Oder eine Datei hochladen';
$string['import_paste'] = 'Daten einfügen';
$string['import_paste_or'] = 'Oder CSV-Daten einfügen';
$string['import_source_locked'] = '{$a} Zeilen wurden gelesen. Verwenden Sie Neu beginnen, um andere Daten zu lesen.';
$string['lang_settings'] = 'MuTMS-Übersetzungen';
$string['lang_string_a'] = '{$a}';
$string['muform_apply'] = 'Anwenden';
$string['muform_back'] = 'Zurück';
$string['muform_clear'] = 'Löschen';
$string['muform_clearselection'] = 'Auswahl löschen';
$string['muform_clearvalue'] = 'Aktuellen Wert löschen';
$string['muform_close'] = 'Dialog schließen';
$string['muform_cohortpicker_overflow'] = 'Mehr als {$a} globale Gruppen gefunden, bitte die Suche eingrenzen.';
$string['muform_cohortpicker_title'] = 'Globale Gruppe auswählen';
$string['muform_cohortpicker_title_multiple'] = 'Globale Gruppen auswählen';
$string['muform_collapsibleerrors'] = 'Enthält Fehler';
$string['muform_continue'] = 'Weiter';
$string['muform_datetimeformat'] = 'd.m.Y H:i';
$string['muform_datetimeinvalid'] = 'Ungültiges Datum und ungültige Uhrzeit';
$string['muform_datetimerangeends'] = '{$a->duration}, endet am {$a->end}';
$string['muform_datetimerangeinvalid'] = 'Ungültiger Datums- und Zeitbereich';
$string['muform_datetimerangetoolong'] = 'Die maximale Dauer beträgt {$a}';
$string['muform_days'] = 'Tage';
$string['muform_duration'] = 'Dauer';
$string['muform_editorformat'] = 'Textformat';
$string['muform_hide'] = 'Verbergen';
$string['muform_hour'] = 'Stunde';
$string['muform_hours'] = 'Stunden';
$string['muform_loading'] = 'Formular wird geladen';
$string['muform_minute'] = 'Minute';
$string['muform_minutes'] = 'Minuten';
$string['muform_monthnext'] = 'Nächster Monat';
$string['muform_monthprev'] = 'Vorheriger Monat';
$string['muform_months'] = 'Monate';
$string['muform_more'] = 'Mehr';
$string['muform_nofiles'] = 'Keine Dateien';
$string['muform_noresults'] = 'Keine Ergebnisse';
$string['muform_nosubdirs'] = 'Unterordner sind nicht erlaubt';
$string['muform_notset'] = 'Nicht festgelegt';
$string['muform_numhour'] = '{$a} Stunde';
$string['muform_numminute'] = '{$a} Minute';
$string['muform_numsecond'] = '{$a} Sekunde';
$string['muform_pickdatetime'] = 'Datum und Uhrzeit auswählen';
$string['muform_pickdatetimerange'] = 'Datum und Zeitraum auswählen';
$string['muform_picker_add'] = 'Hinzufügen';
$string['muform_picker_change'] = 'Ändern';
$string['muform_picker_remove'] = 'Entfernen';
$string['muform_picker_select'] = 'Auswählen';
$string['muform_rangeend'] = 'Ende';
$string['muform_rangestart'] = 'Beginn';
$string['muform_recent'] = 'Zuletzt verwendet';
$string['muform_remove'] = '{$a} entfernen';
$string['muform_savedraft'] = 'Entwurf speichern';
$string['muform_search'] = 'Suchen ...';
$string['muform_searching'] = 'Suche läuft ...';
$string['muform_seconds'] = 'Sekunden';
$string['muform_show'] = 'Anzeigen';
$string['muform_stepprogress'] = 'Schritt {$a->number} von {$a->total}';
$string['muform_steps'] = 'Schritte';
$string['muform_stepskipped'] = 'übersprungen';
$string['muform_tagnotstandard'] = 'Nur Standard-Tags können verwendet werden';
$string['muform_timezone'] = 'Zeitzone: {$a}';
$string['muform_today'] = 'Heute';
$string['muform_toomanyfiles'] = 'Maximale Anzahl der Dateien: {$a}';
$string['muform_toomanyresults'] = 'Zu viele Ergebnisse, tippen Sie weiter';
$string['muform_typenewvalue'] = 'Neuen Wert eingeben ...';
$string['muform_unsafehtml'] = 'Unsicheres HTML erlaubt, der Inhalt wird ohne Bereinigung gespeichert';
$string['muform_userpicker_addselected'] = 'Ausgewählte hinzufügen ({$a})';
$string['muform_userpicker_close'] = 'Schließen';
$string['muform_userpicker_filter_active'] = 'Aktiv';
$string['muform_userpicker_found'] = 'Gefunden: {$a}';
$string['muform_userpicker_name'] = 'Name';
$string['muform_userpicker_next'] = 'Nächste Seite';
$string['muform_userpicker_page'] = 'Seite {$a}';
$string['muform_userpicker_previous'] = 'Vorherige Seite';
$string['muform_userpicker_selectall'] = 'Alle angezeigten Nutzer/innen auswählen';
$string['muform_userpicker_selectrow'] = 'Auswählen';
$string['muform_userpicker_title'] = 'Nutzer/in auswählen';
$string['muform_userpicker_title_multiple'] = 'Nutzer/innen auswählen';
$string['muform_usersuspended'] = 'Gesperrte/r Nutzer/in';
$string['muform_weeks'] = 'Wochen';
$string['muform_wizard_cancelconfirm'] = 'Alle eingegebenen Daten werden verworfen.';
$string['muform_wizard_draftincomplete'] = 'Vervollständigen Sie diesen Schritt, um den Entwurf zu speichern.';
$string['muform_wizard_expired'] = 'Dieser Assistent ist nicht mehr verfügbar, er wurde abgeschlossen oder abgebrochen.';
$string['muform_wizard_reset'] = 'Neu beginnen';
$string['muform_wizard_resetconfirm'] = 'Alle eingegebenen Daten werden verworfen und der Assistent beginnt von vorne.';
$string['muform_wizard_unavailable'] = 'Der Assistent kann jetzt nicht verwendet werden.';
$string['muform_yearnext'] = 'Nächstes Jahr';
$string['muform_yearprev'] = 'Vorheriges Jahr';
$string['muform_years'] = 'Jahre';
$string['mulib:mutaskview'] = 'Warteschlange erweiterter Aufgaben anzeigen';
$string['mulib:useextdb'] = 'Externe Abfragen verwenden';
$string['mutask'] = 'Erweiterte Aufgaben';
$string['mutaskerrorlog'] = 'Aufgabenläufe im PHP-Fehlerprotokoll protokollieren';
$string['mutaskerrorlog_desc'] = 'Hilfe zur Fehlersuche: Beginn und Ende jedes Laufs einer erweiterten Aufgabe werden zusammen mit der Lauf-ID (Claim) im PHP-Fehlerprotokoll protokolliert. So lassen sich schwerwiegende Fehler von Aufgaben ohne Benutzeroberfläche finden, die Lauf-ID eines fehlgeschlagenen Laufs ist in der Aufgabenwarteschlange gespeichert. Nicht für den normalen Betrieb gedacht.';
$string['mutaskmaxtime'] = 'Maximale Abarbeitungszeit';
$string['mutaskmaxtime_desc'] = 'Moodle-Cron-Aufgaben, die erweiterte Aufgaben verarbeiten, starten nach dieser Zeit keine neuen Aufgaben. Das begrenzt, wie lange ein Cron-Prozess belegt ist. Wählen Sie einen kürzeren Wert als das Intervall der geplanten Aufgabe „Warteschlange erweiterter Aufgaben abarbeiten“.';
$string['mutaskretention'] = 'Aufbewahrung ausgeführter Aufgaben';
$string['mutaskretention_desc'] = 'Warteschlangeneinträge ausgeführter Aufgaben werden nach diesem Zeitraum gelöscht. Der letzte erfolgreiche Lauf jedes Aufgabenelements bleibt immer erhalten.';
$string['mutaskskippedretention'] = 'Aufbewahrung übersprungener Aufgaben';
$string['mutaskskippedretention_desc'] = 'Warteschlangeneinträge, die abgebrochen oder von einem anderen Lauf abgedeckt wurden, werden nach diesem Zeitraum gelöscht.';
$string['notification'] = 'Benachrichtigung';
$string['notification_body'] = 'Mitteilung';
$string['notification_cc_supervisor'] = 'Kopie an Vorgesetzte/n senden';
$string['notification_create'] = 'Benachrichtigung hinzufügen';
$string['notification_custom'] = 'Angepasst';
$string['notification_delete'] = 'Benachrichtigung löschen';
$string['notification_delete_confirm'] = 'Wenn eine Benachrichtigung gelöscht und später erneut hinzugefügt wird, können Nutzer/innen wiederholt benachrichtigt werden.';
$string['notification_enabled'] = 'Aktiviert';
$string['notification_extramenu'] = 'Aktionen für Benachrichtigungen';
$string['notification_import'] = 'Benachrichtigungen importieren';
$string['notification_import_from'] = 'Importieren aus';
$string['notification_instance'] = 'Benachrichtigung für';
$string['notification_subject'] = 'Betreff';
$string['notification_type'] = 'Benachrichtigungstyp';
$string['notification_types'] = 'Benachrichtigungstypen';
$string['notification_update'] = 'Benachrichtigung bearbeiten';
$string['notification_view'] = 'Details der Benachrichtigung';
$string['notifications'] = 'Benachrichtigungen';
$string['notset'] = 'Nicht festgelegt';
$string['pluginname'] = 'Bibliothek zusätzlicher Werkzeuge';
$string['privacy:metadata:fieldid'] = 'Profilfeld';
$string['privacy:metadata:jsondata'] = 'Temporäre Daten, die in ein mehrseitiges Formular eingegeben wurden';
$string['privacy:metadata:notificationid'] = 'ID der Benachrichtigung';
$string['privacy:metadata:profilefieldvalue'] = 'Zwischengespeicherter Wert des benutzerdefinierten Profilfelds';
$string['privacy:metadata:timecreated'] = 'Zeitpunkt der Erstellung';
$string['privacy:metadata:timenotified'] = 'Zeitpunkt der Benachrichtigung';
$string['privacy:metadata:tool_mulib_muform_wizard:tableexplanation'] = 'Temporärer Zustand mehrseitiger Formulare, wird nach Abschluss, Abbruch oder nach einem Tag gelöscht';
$string['privacy:metadata:tool_mulib_mutask_queue:tableexplanation'] = 'Warteschlange erweiterter Aufgaben, für jede Aufgabe wird zur Nachverfolgung die anfordernde Person gespeichert';
$string['privacy:metadata:tool_mulib_notification_user:tableexplanation'] = 'Erfasste Benachrichtigungen von Nutzer/innen';
$string['privacy:metadata:tool_mulib_profilefield:tableexplanation'] = 'Cache der Werte benutzerdefinierter Nutzerprofilfelder';
$string['privacy:metadata:usercreated'] = 'Nutzer/in, der/die die Aufgabe angefordert hat';
$string['privacy:metadata:userid'] = 'Nutzer/in';
$string['profilefieldlifetime'] = 'Intervall der vollständigen Aktualisierung';
$string['profilefieldlifetime_desc'] = 'Zwischengespeicherte Werte werden automatisch aktualisiert, wenn sich Nutzer/innen oder Profilfelder ändern. Alle Werte werden zusätzlich regelmäßig aktualisiert, um auch Änderungen ohne Ereignisse zu erfassen, zum Beispiel direkte Datenbankänderungen durch manche Authentifizierungsplugins.';
$string['profilefields'] = 'Zwischengespeicherte Profilfelder';
$string['profilefields_cache'] = 'Feld zwischenspeichern';
$string['profilefields_desc'] = 'Werte nutzerdefinierter Profilfelder werden für schnelles Filtern, Sortieren und Suchen in MuTMS-Plugins zwischengespeichert. Alle unterstützten Felder werden standardmäßig zwischengespeichert, Felder, die von Plugins verwendet oder als Nutzeridentität angezeigt werden, können nicht aus dem Cache entfernt werden.';
$string['profilefields_none'] = 'Es sind keine nutzerdefinierten Profilfelder vorhanden.';
$string['profilefields_status_notcached'] = 'Nicht zwischengespeichert';
$string['profilefields_status_populating'] = 'Wird vorbereitet';
$string['profilefields_status_ready'] = 'Bereit, aktualisiert {$a}';
$string['profilefields_status_unsupported'] = 'Nicht unterstützter Typ';
$string['profilefields_type'] = 'Typ';
$string['profilefields_uncache'] = 'Nicht mehr zwischenspeichern';
$string['profilefields_usage'] = 'Verwendung';
$string['profilefields_usage_identity'] = 'Nutzeridentität';
$string['profilefields_usage_reference'] = '{$a->component} ({$a->area}): {$a->items}';
$string['purgedownloadedlang'] = 'Mit MuTMS ausgelieferte Übersetzungen verwenden';
$string['purgedownloadedlang_desc'] = 'Die mit den MuTMS-Plugins ausgelieferten Übersetzungen werden zusammen mit dem Code geprüft. Wenn diese Option aktiviert ist, werden MuTMS-Texte aus heruntergeladenen Sprachpaketen gelöscht, da sie die ausgelieferten Übersetzungen überschreiben würden. Einzelne Texte können Sie über die Sprachanpassungen ändern.';
$string['task_context_map_cron'] = 'Cron für die Kontextzuordnung';
$string['task_lang_cleanup'] = 'Heruntergeladene Übersetzungen löschen, die mit offiziellen MuTMS-Übersetzungen kollidieren';
$string['task_mutask_cleanup'] = 'Bereinigung der Warteschlange erweiterter Aufgaben';
$string['task_mutask_process_asap'] = 'Warteschlange erweiterter Aufgaben verarbeiten';
$string['task_mutask_sweep'] = 'Warteschlange erweiterter Aufgaben abarbeiten';
$string['task_profilefield_cron'] = 'Wartung des Profilfeld-Caches';
$string['toomanyrecords'] = 'Zu viele Datensätze gefunden';
$string['webuiscope_description'] = 'Endpunkte der MuTMS-Weboberfläche. Sie sind nur im Webbrowser verfügbar und können Zugriffstokens nicht gewährt werden.';
$string['webuiscope_summary'] = 'Endpunkte der Weboberfläche';
