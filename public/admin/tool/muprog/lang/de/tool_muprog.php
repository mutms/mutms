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
 * Strings for component 'tool_muprog', language 'de'.
 *
 * NOTE: This German translation was produced automatically by an AI language
 * model and has not yet been reviewed by a human translator. Corrections are
 * welcome.
 *
 * @package    tool_muprog
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allocation'] = 'Zuordnung';
$string['allocation_archive'] = 'Zuordnung archivieren';
$string['allocation_reset'] = 'Programmfortschritt zurücksetzen';
$string['allocation_reset_updateallocation'] = 'Zuordnung aktualisieren';
$string['allocation_restore'] = 'Zuordnung wiederherstellen';
$string['allocation_update'] = 'Zuordnung bearbeiten';
$string['allocationdate'] = 'Zuordnungsdatum';
$string['allocationend'] = 'Ende der Zuordnung';
$string['allocationend_help'] = 'Die Bedeutung des Enddatums der Zuordnung hängt von den aktivierten Zuordnungsquellen ab. Wenn es festgelegt ist, sind nach diesem Datum in der Regel keine neuen Zuordnungen möglich.';
$string['allocations'] = 'Zuordnungen';
$string['allocationsources'] = 'Zuordnungsquellen';
$string['allocationstart'] = 'Beginn der Zuordnung';
$string['allocationstart_help'] = 'Die Bedeutung des Startdatums der Zuordnung hängt von den aktivierten Zuordnungsquellen ab. Wenn es festgelegt ist, sind neue Zuordnungen in der Regel erst nach diesem Datum möglich.';
$string['appenditem'] = 'Element anhängen';
$string['archived'] = 'Archiviert';
$string['attendance'] = 'Präsenzteilnahme';
$string['attendance_effective'] = 'Wirksamkeitsdatum';
$string['attendance_status'] = 'Status';
$string['attendance_status_completed'] = 'Abgeschlossen';
$string['attendance_status_failed'] = 'Nicht bestanden';
$string['attendance_status_noshow'] = 'Nicht erschienen';
$string['attendance_take'] = 'Teilnahme erfassen';
$string['calendarprogramdue'] = '{$a} ist fällig';
$string['calendarprogramend'] = '{$a} endet';
$string['calendarprogramstart'] = '{$a} beginnt';
$string['certificatetemplatechoose'] = 'Vorlage auswählen...';
$string['cohort_usage_source'] = 'Programme: {$a}';
$string['completiondate'] = 'Abschlussdatum';
$string['completiondelay'] = 'Abschlussverzögerung';
$string['completionoverride'] = 'Abschluss überschreiben';
$string['creategroups'] = 'Kursgruppen';
$string['creategroups_help'] = 'Wenn diese Option aktiviert ist, wird in jedem dem Programm hinzugefügten Kurs eine Gruppe angelegt, und alle zugeordneten Nutzer/innen werden als Gruppenmitglieder hinzugefügt.';
$string['credits'] = 'Weiterbildungspunkte';
$string['credits_progress'] = 'Aktuelle Weiterbildungspunkte: {$a->current}/{$a->total}';
$string['credits_requiredcredits'] = 'Erforderliche Weiterbildungspunkte: {$a}';
$string['customfields'] = 'Nutzerdefinierte Felder für Programme';
$string['customfields_allocation'] = 'Nutzerdefinierte Felder für Programmzuordnungen';
$string['customfieldsettings'] = 'Gemeinsame Einstellungen für nutzerdefinierte Felder von Programmen';
$string['customfieldvisible:allocated'] = 'Programmen zugeordnete Nutzer/innen';
$string['customfieldvisible:allocatee'] = 'Zugeordnete/r Nutzer/in';
$string['customfieldvisible:everyone'] = 'Alle, die andere Programmdetails sehen können';
$string['customfieldvisible:viewcapability'] = 'Nutzer/innen mit der Fähigkeit, Programme anzuzeigen';
$string['customfieldvisibleto'] = 'Feldinhalt ist sichtbar für';
$string['delay_oneunit'] = 'Verwenden Sie nur eine Zeiteinheit.';
$string['deleteallocation'] = 'Programmzuordnung löschen';
$string['deleteattendance'] = 'Präsenzteilnahme löschen';
$string['deletecourse'] = 'Kurs entfernen';
$string['deletecredits'] = 'Weiterbildungspunkte entfernen';
$string['deleteset'] = 'Kursset löschen';
$string['draft'] = 'Entwurf';
$string['draft_cataloguenotice'] = 'Programmentwürfe können nicht zum Katalog hinzugefügt werden. Geben Sie das Programm zuerst frei.';
$string['draft_help'] = 'Programmentwürfe können genauso konfiguriert werden wie andere Programme, aber Nutzer/innen können ihnen nicht zugeordnet werden, und das Programm kann erst nach der Freigabe im Katalog oder in Zertifizierungen verwendet werden. Ein freigegebenes Programm kann nicht in einen Entwurf zurückversetzt werden.';
$string['duedate'] = 'Fälligkeitsdatum';
$string['enrolrole'] = 'Kursrolle';
$string['enrolrole_desc'] = 'Wählen Sie die Rolle, die Programme für die Einschreibung in Kurse verwenden';
$string['errorcontentproblem'] = 'In der Inhaltsstruktur des Programms wurde ein Problem festgestellt, der Programmabschluss wird nicht korrekt verfolgt!';
$string['errorcoursemissing'] = 'Kurs fehlt';
$string['errorcoursesmissing'] = 'Fehlende Kurse: {$a}';
$string['errordifferenttenant'] = 'Auf ein Programm eines anderen Mandanten kann nicht zugegriffen werden';
$string['errornomyprograms'] = 'Sie sind keinem Programm zugeordnet.';
$string['errorprogramfrozen'] = 'Das Programm kann nicht geändert werden, es ist durch einen nicht abgeschlossenen Vorgang eingefroren.';
$string['event_allocation_archived'] = 'Nutzerzuordnung archiviert';
$string['event_allocation_completed'] = 'Nutzer/in hat Programm abgeschlossen';
$string['event_allocation_created'] = 'Nutzer/in einem Programm zugeordnet';
$string['event_allocation_deleted'] = 'Programmzuordnung von Nutzer/in aufgehoben';
$string['event_allocation_restored'] = 'Nutzerzuordnung wiederhergestellt';
$string['event_allocation_updated'] = 'Programmzuordnung von Nutzer/in aktualisiert';
$string['event_allocation_viewed'] = 'Programmzuordnung angezeigt';
$string['event_program_archived'] = 'Programm archiviert';
$string['event_program_created'] = 'Programm angelegt';
$string['event_program_deleted'] = 'Programm gelöscht';
$string['event_program_released'] = 'Programm freigegeben';
$string['event_program_restored'] = 'Programm wiederhergestellt';
$string['event_program_updated'] = 'Programm aktualisiert';
$string['event_program_viewed'] = 'Programm angezeigt';
$string['evidence'] = 'Sonstiger Nachweis';
$string['evidence_details'] = 'Details';
$string['evidence_detailsdefault'] = 'Standarddetails';
$string['evidencedate'] = 'Abschlussdatum laut Nachweis';
$string['evidenceupdate'] = 'Sonstigen Nachweis bearbeiten';
$string['evidenceupload'] = 'Abschlussnachweise hochladen';
$string['evidenceupload_column_ignore'] = 'Nicht verwendet';
$string['evidenceupload_column_number'] = 'Spalte {$a}';
$string['evidenceupload_columns'] = 'Bedeutung der Spalten';
$string['evidenceupload_columns_headers'] = 'Die erste Zeile enthält die Spaltennamen';
$string['evidenceupload_columns_info'] = 'Geben Sie an, was jede Spalte enthält. Anzahl gelesener Zeilen: {$a}.';
$string['evidenceupload_counts'] = 'Bereit zur Aktualisierung: {$a->updated}. Übersprungen: {$a->skipped}. Probleme: {$a->error}.';
$string['evidenceupload_done'] = 'Abschlussnachweis aktualisiert. Anzahl der Nutzer/innen: {$a->updated}, übersprungen: {$a->skipped}.';
$string['evidenceupload_error_ambiguous'] = 'Mehr als ein/e Nutzer/in entspricht „{$a}“.';
$string['evidenceupload_error_archived'] = 'Die Nutzerzuordnung ist archiviert.';
$string['evidenceupload_error_columntwice'] = 'Jede Spaltenbedeutung kann nur einmal verwendet werden.';
$string['evidenceupload_error_columnunknown'] = 'Diese Spaltenbedeutung ist unbekannt.';
$string['evidenceupload_error_date'] = 'Ungültiges Datum „{$a}“.';
$string['evidenceupload_error_duplicate'] = 'Die Person ist mehr als einmal aufgeführt.';
$string['evidenceupload_error_empty'] = 'Es wurden keine verwendbaren Zeilen gefunden.';
$string['evidenceupload_error_headers'] = 'Geben Sie an, ob die erste Zeile die Spaltennamen enthält.';
$string['evidenceupload_error_missing'] = 'Kein/e Nutzer/in entspricht „{$a}“.';
$string['evidenceupload_error_nocompletion'] = 'Eine Spalte muss das Abschlussdatum enthalten.';
$string['evidenceupload_error_nodatarows'] = 'Außer den Spaltennamen sind keine Daten vorhanden.';
$string['evidenceupload_error_nodate'] = 'Das Abschlussdatum fehlt.';
$string['evidenceupload_error_notallocated'] = 'Die Person ist nicht zugeordnet.';
$string['evidenceupload_error_nouser'] = 'Eine Spalte muss die Person identifizieren.';
$string['evidenceupload_error_nouservalue'] = 'Die Zeile identifiziert keine Person.';
$string['evidenceupload_error_rowsize'] = 'Jede Zeile muss die gleiche Anzahl von Spalten enthalten.';
$string['evidenceupload_failed'] = 'Es wurde nichts aktualisiert. Anzahl der Zeilen mit Problemen: {$a->error}.';
$string['evidenceupload_more_rows'] = 'Anzahl weiterer, nicht angezeigter Zeilen: {$a}.';
$string['evidenceupload_options'] = 'Optionen für das Hochladen';
$string['evidenceupload_refresh'] = 'Vorschau aktualisieren';
$string['evidenceupload_result_error'] = 'Problem';
$string['evidenceupload_result_skipped'] = 'Übersprungen';
$string['evidenceupload_result_updated'] = 'Wird aktualisiert';
$string['evidenceupload_skip_ambiguous'] = 'Zeilen überspringen, die mehr als einer Person entsprechen';
$string['evidenceupload_skip_archived'] = 'Nutzer/innen mit archivierter Zuordnung überspringen';
$string['evidenceupload_skip_info'] = 'Zeilen mit einem Problem stoppen das Hochladen, sofern sie hier nicht übersprungen werden. Es wird nichts gespeichert, bevor die Daten geprüft wurden.';
$string['evidenceupload_skip_invalid'] = 'Zeilen mit fehlender Person, ungültigen Daten oder mehrfach aufgeführten Nutzer/innen überspringen';
$string['evidenceupload_skip_missing'] = 'Zeilen ohne passende/n Nutzer/in überspringen';
$string['evidenceupload_skip_nodate'] = 'Zeilen ohne Abschlussdatum überspringen';
$string['evidenceupload_skip_notallocated'] = 'Nicht zugeordnete Nutzer/innen überspringen';
$string['evidenceupload_source'] = 'Hochladen';
$string['evidenceupload_source_info'] = 'Laden Sie eine CSV-Datei hoch oder fügen Sie die Daten ein. Nutzer/innen können über Anmeldename, E-Mail-Adresse oder ID-Nummer identifiziert werden. Eine Spalte muss das Abschlussdatum enthalten, eine weitere kann Details zum Nachweis enthalten.';
$string['export'] = 'Programme exportieren';
$string['exportfile_programs'] = 'programme';
$string['exportformat'] = 'Dateiformat';
$string['exportformat_csv'] = 'CSV';
$string['exportformat_json'] = 'JSON';
$string['extdb_query_allocation'] = 'Programmzuordnung';
$string['favourite'] = 'Mit Stern markiertes Programm';
$string['fixeddate'] = 'An einem festen Datum';
$string['formatter_allocationlink'] = 'Name mit Link zur Zuordnung';
$string['importallocationend'] = 'Ende der Zuordnung ({$a})';
$string['importallocationstart'] = 'Beginn der Zuordnung ({$a})';
$string['importprogramallocation'] = 'Zuordnungseinstellungen importieren';
$string['importprogramallocationconfirmation'] = 'Sie importieren Zuordnungseinstellungen aus dem Programm __{$a->fullname} / {$a->idnumber} / {$a->category}__.

Wählen Sie alle Einstellungen aus, die Sie importieren möchten.';
$string['importprogramcontent'] = 'Programminhalt importieren';
$string['importprogramcontentconfirmation'] = 'Sie importieren Inhalte aus dem Programm __{$a->fullname} / {$a->idnumber} / {$a->category}__.';
$string['importprogramdue'] = 'Fälligkeitsdatum des Programms ({$a})';
$string['importprogramend'] = 'Programmende ({$a})';
$string['importprogramstart'] = 'Programmbeginn ({$a})';
$string['importselectprogram'] = 'Programm auswählen';
$string['includesubcontexts'] = 'Unterkontexte einbeziehen';
$string['invalidallocationdates'] = 'Ungültige Daten der Programmzuordnung';
$string['invalidcompletiondate'] = 'Ungültiges Abschlussdatum des Programms';
$string['item'] = 'Element';
$string['item_create_attendance'] = 'Präsenzteilnahme hinzufügen';
$string['item_create_course'] = 'Kurse hinzufügen';
$string['item_create_credits'] = 'Weiterbildungspunkte hinzufügen';
$string['item_create_set'] = 'Kursset hinzufügen';
$string['item_type'] = 'Elementtyp';
$string['item_update_attendance'] = 'Präsenzteilnahme bearbeiten';
$string['itemcompletion'] = 'Abschluss des Programmelements';
$string['itempoints'] = 'Punkte';
$string['itemrecalculate'] = 'Abschluss des Elements neu berechnen';
$string['management'] = 'Programmverwaltung';
$string['management_index_actions'] = 'Aktionen für Programme';
$string['management_program_allocation_actions'] = 'Aktionen für Zuordnungseinstellungen';
$string['management_program_general_actions'] = 'Programmaktionen';
$string['management_program_users_actions'] = 'Aktionen für Nutzer/innen';
$string['messageprovider:allocation_notification'] = 'Systemnachricht zur Programmzuordnung';
$string['messageprovider:approval_reject_notification'] = 'Systemnachricht zur Ablehnung einer Programmanfrage';
$string['messageprovider:approval_request_notification'] = 'Systemnachricht zu einer Genehmigungsanfrage für ein Programm';
$string['messageprovider:cc_supervisor_notification'] = 'Kopie der Programmbenachrichtigungen von Mitarbeiter/innen';
$string['messageprovider:completion_notification'] = 'Systemnachricht bei Programmabschluss';
$string['messageprovider:deallocation_notification'] = 'Systemnachricht zur Aufhebung der Programmzuordnung';
$string['messageprovider:due_notification'] = 'Systemnachricht zu überfälligem Programm';
$string['messageprovider:duesoon_notification'] = 'Systemnachricht zum baldigen Fälligkeitsdatum eines Programms';
$string['messageprovider:endcompleted_notification'] = 'Systemnachricht zum Ende eines abgeschlossenen Programms';
$string['messageprovider:endfailed_notification'] = 'Systemnachricht zum Ende eines nicht bestandenen Programms';
$string['messageprovider:endsoon_notification'] = 'Systemnachricht zum baldigen Programmende';
$string['messageprovider:endverysoon_notification'] = 'Systemnachricht zur letzten Warnung vor dem Programmende';
$string['messageprovider:reminder_notification'] = 'Wöchentliche Erinnerung zum Programm';
$string['messageprovider:reset_notification'] = 'Systemnachricht zum Zurücksetzen des Programms';
$string['messageprovider:start_notification'] = 'Systemnachricht zum Programmbeginn';
$string['moveafter'] = '„{$a->item}“ nach „{$a->target}“ verschieben';
$string['movebefore'] = '„{$a->item}“ vor „{$a->target}“ verschieben';
$string['moveinto'] = '„{$a->item}“ in „{$a->target}“ verschieben';
$string['moveitem'] = 'Element verschieben';
$string['moveitemcancel'] = 'Verschieben abbrechen';
$string['muprog:addcourse'] = 'Kurs zu Programmen hinzufügen';
$string['muprog:addtocertifications'] = 'Programm zu Zertifizierungen hinzufügen';
$string['muprog:admin'] = 'Erweiterte Programmverwaltung';
$string['muprog:allocate'] = 'Nutzer/innen Programmen zuordnen';
$string['muprog:clone'] = 'Programminhalte und -einstellungen klonen';
$string['muprog:configurecustomfields'] = 'Nutzerdefinierte Felder für Programme konfigurieren';
$string['muprog:deallocate'] = 'Programmzuordnung von Nutzer/innen aufheben';
$string['muprog:delete'] = 'Programme löschen';
$string['muprog:edit'] = 'Programme hinzufügen und bearbeiten';
$string['muprog:export'] = 'Programme exportieren';
$string['muprog:manageallocation'] = 'Nutzerzuordnungen verwalten';
$string['muprog:manageevidence'] = 'Sonstige Abschlussnachweise verwalten';
$string['muprog:reset'] = 'Programmfortschritt zurücksetzen';
$string['muprog:takeattendance'] = 'Präsenzteilnahme erfassen';
$string['muprog:upload'] = 'Programme hochladen';
$string['muprog:view'] = 'Programmverwaltung anzeigen';
$string['muprog:viewuserprograms'] = 'Programme anderer Nutzer/innen anzeigen';
$string['myprograms'] = 'Meine Programme';
$string['notification_allocation'] = 'Nutzer/in zugeordnet';
$string['notification_allocation_body'] = 'Hallo {$a->user_fullname},

Sie wurden dem Programm „{$a->program_fullname}“ zugeordnet, der Programmbeginn ist am {$a->program_startdate}.
';
$string['notification_allocation_description'] = 'Benachrichtigung, die an Nutzer/innen gesendet wird, wenn sie einem Programm zugeordnet werden.';
$string['notification_allocation_subject'] = 'Benachrichtigung zur Programmzuordnung';
$string['notification_cc_supervisor_body'] = 'Hallo {$a->supervisor_fullname},

an folgende/n Nutzer/in wurde eine Benachrichtigung gesendet:

* {$a->subordinate_title}: {$a->user_fullname}
* Art der Benachrichtigung: {$a->notification_name}
* Betroffenes Programm: {$a->program_fullname}

';
$string['notification_cc_supervisor_subject'] = 'Benachrichtigung für {$a->supervisor_title} - {$a->program_fullname}';
$string['notification_completion'] = 'Programm abgeschlossen';
$string['notification_completion_body'] = 'Hallo {$a->user_fullname},

Sie haben das Programm „{$a->program_fullname}“ abgeschlossen.
';
$string['notification_completion_description'] = 'Benachrichtigung, die an Nutzer/innen gesendet wird, wenn sie ihr Programm abschließen.';
$string['notification_completion_subject'] = 'Programm abgeschlossen';
$string['notification_deallocation'] = 'Zuordnung von Nutzer/in aufgehoben';
$string['notification_deallocation_body'] = 'Hallo {$a->user_fullname},

Ihre Zuordnung zum Programm „{$a->program_fullname}“ wurde aufgehoben.
';
$string['notification_deallocation_description'] = 'Benachrichtigung, die an Nutzer/innen gesendet wird, wenn ihre Programmzuordnung aufgehoben wird.';
$string['notification_deallocation_subject'] = 'Benachrichtigung zur Aufhebung der Programmzuordnung';
$string['notification_due'] = 'Programm überfällig';
$string['notification_due_body'] = 'Hallo {$a->user_fullname},

der Abschluss des Programms „{$a->program_fullname}“ wurde vor dem {$a->program_duedate} erwartet.
';
$string['notification_due_description'] = 'Benachrichtigung, die an Nutzer/innen gesendet wird, wenn der Abschluss ihres Programms überfällig ist.';
$string['notification_due_subject'] = 'Programmabschluss ist überfällig';
$string['notification_duesoon'] = 'Fälligkeitsdatum des Programms steht bevor';
$string['notification_duesoon_body'] = 'Hallo {$a->user_fullname},

der Abschluss des Programms „{$a->program_fullname}“ wird am {$a->program_duedate} erwartet.
';
$string['notification_duesoon_description'] = 'Benachrichtigung, die an Nutzer/innen vor dem Fälligkeitsdatum ihres Programms gesendet wird, sofern das Programm noch nicht abgeschlossen ist. Die Zeit vor dem Fälligkeitsdatum ist einstellbar, der Standardwert beträgt 3 Tage.';
$string['notification_duesoon_interval'] = 'Zeit vor dem Fälligkeitsdatum';
$string['notification_duesoon_subject'] = 'Programmabschluss wird bald erwartet';
$string['notification_endcompleted'] = 'Abgeschlossenes Programm beendet';
$string['notification_endcompleted_body'] = 'Hallo {$a->user_fullname},

das Programm „{$a->program_fullname}“ ist beendet, Sie haben es bereits zuvor abgeschlossen.
';
$string['notification_endcompleted_description'] = 'Benachrichtigung, die an Nutzer/innen gesendet wird, wenn ihr abgeschlossenes Programm endet.';
$string['notification_endcompleted_subject'] = 'Abgeschlossenes Programm beendet';
$string['notification_endfailed'] = 'Nicht bestandenes Programm beendet';
$string['notification_endfailed_body'] = 'Hallo {$a->user_fullname},

das Programm „{$a->program_fullname}“ ist beendet, Sie haben es nicht abgeschlossen.
';
$string['notification_endfailed_description'] = 'Benachrichtigung, die an Nutzer/innen gesendet wird, wenn ein Programm endet, das sie nicht abgeschlossen haben.';
$string['notification_endfailed_subject'] = 'Nicht bestandenes Programm beendet';
$string['notification_endsoon'] = 'Programmende steht bevor';
$string['notification_endsoon_body'] = 'Hallo {$a->user_fullname},

das Programm „{$a->program_fullname}“ endet am {$a->program_enddate}.
';
$string['notification_endsoon_description'] = 'Benachrichtigung, die an Nutzer/innen vor dem Programmende gesendet wird, sofern das Programm noch nicht abgeschlossen ist. Die Zeit vor dem Programmende ist einstellbar, der Standardwert beträgt 3 Tage.';
$string['notification_endsoon_interval'] = 'Zeit vor dem Programmende';
$string['notification_endsoon_subject'] = 'Programm endet bald';
$string['notification_endverysoon'] = 'Letzte Warnung vor dem Programmende';
$string['notification_endverysoon_body'] = 'Hallo {$a->user_fullname},

**dies ist die letzte Warnung**, das Programm „{$a->program_fullname}“ endet am {$a->program_enddate} und Sie haben es noch nicht abgeschlossen.

Schließen Sie das Programm umgehend ab, nach dem Programmende ist dies nicht mehr möglich.
';
$string['notification_endverysoon_description'] = 'Letzte Warnung, die an Nutzer/innen kurz vor dem Programmende gesendet wird, sofern das Programm noch nicht abgeschlossen ist. Die Zeit vor dem Programmende ist einstellbar, der Standardwert beträgt 1 Tag.';
$string['notification_endverysoon_interval'] = 'Zeit vor dem Programmende';
$string['notification_endverysoon_subject'] = 'Dringend: Schließen Sie das Programm vor dem Ende ab';
$string['notification_reminder'] = 'Wöchentliche Erinnerung';
$string['notification_reminder_body'] = 'Hallo {$a->user_fullname},

dies ist eine Erinnerung, dass Sie das Programm „{$a->program_fullname}“ noch nicht abgeschlossen haben.
';
$string['notification_reminder_description'] = 'Wöchentliche Benachrichtigung an Nutzer/innen, die das Programm noch nicht abgeschlossen haben, bis zu 3 Monate nach dem Programmbeginn.';
$string['notification_reminder_subject'] = 'Erinnerung: Programmabschluss ausstehend';
$string['notification_reset'] = 'Fortschritt von Nutzer/in zurückgesetzt';
$string['notification_reset_body'] = 'Hallo {$a->user_fullname},

Ihr Fortschritt im Programm „{$a->program_fullname}“ wurde zurückgesetzt.
';
$string['notification_reset_description'] = 'Benachrichtigung, die an Nutzer/innen gesendet wird, wenn ihr Programmfortschritt zurückgesetzt wird.';
$string['notification_reset_subject'] = 'Benachrichtigung zum Zurücksetzen des Programms';
$string['notification_start'] = 'Programm begonnen';
$string['notification_start_body'] = 'Hallo {$a->user_fullname},

das Programm „{$a->program_fullname}“ hat begonnen.
';
$string['notification_start_description'] = 'Benachrichtigung, die an Nutzer/innen gesendet wird, wenn ihr Programm beginnt.';
$string['notification_start_subject'] = 'Programm begonnen';
$string['notificationdates'] = 'Benachrichtigungsdaten';
$string['notset'] = 'Nicht gesetzt';
$string['operation_aborted'] = 'Der Vorgang wurde abgebrochen, bevor er beendet war.';
$string['operation_courses'] = 'Angelegte Kurse: {$a}';
$string['operation_failed'] = 'Das Duplizieren dieses Programms wurde am {$a->started} gestartet und ist fehlgeschlagen, nachdem {$a->done} von {$a->total} Kursen kopiert waren: {$a->error} Das Programm ist eingefroren. Löschen Sie es entweder zusammen mit den dafür angelegten Kursen und duplizieren Sie das ursprüngliche Programm erneut, oder verwerfen Sie den fehlgeschlagenen Vorgang und korrigieren Sie das Programm manuell.';
$string['operation_running'] = 'Dieses Programm wird seit {$a->started} dupliziert, kopierte Kurse: {$a->done} von {$a->total}. Das Programm kann nicht geändert werden, bis das Duplizieren beendet ist.';
$string['plugindisabled'] = 'Das Plugin für die Programmeinschreibung ist deaktiviert, Programme funktionieren nicht.

[Plugin jetzt aktivieren]({$a->url})';
$string['pluginname'] = 'Programme';
$string['privacy:favourites'] = 'Favorisierte Programme';
$string['privacy:metadata:core_customfield'] = 'Werte der benutzerdefinierten Felder der Zuweisung';
$string['privacy:metadata:core_favourites'] = 'Als Favorit markierte Programme';
$string['privacy:metadata:field:allocationid'] = 'ID der Programmzuordnung';
$string['privacy:metadata:field:archived'] = 'Ist der Datensatz archiviert';
$string['privacy:metadata:field:createdby'] = 'Nachweis angelegt von';
$string['privacy:metadata:field:datajson'] = 'Informationen über die Anfrage';
$string['privacy:metadata:field:evidencejson'] = 'Informationen über den Abschlussnachweis';
$string['privacy:metadata:field:issueid'] = 'Ausstellungs-ID';
$string['privacy:metadata:field:itemid'] = 'Element-ID';
$string['privacy:metadata:field:programid'] = 'Programm-ID';
$string['privacy:metadata:field:rejectedby'] = 'Anfrage abgelehnt von';
$string['privacy:metadata:field:sourcedatajson'] = 'Informationen über die Quelle der Zuordnung';
$string['privacy:metadata:field:sourceid'] = 'Quelle der Zuordnung';
$string['privacy:metadata:field:status'] = 'Status';
$string['privacy:metadata:field:takenby'] = 'Teilnahme erfasst von';
$string['privacy:metadata:field:timeallocated'] = 'Datum der Programmzuordnung';
$string['privacy:metadata:field:timecompleted'] = 'Abschlussdatum';
$string['privacy:metadata:field:timecreated'] = 'Erstellungsdatum';
$string['privacy:metadata:field:timedue'] = 'Fälligkeitsdatum';
$string['privacy:metadata:field:timeeffective'] = 'Wirksamkeitsdatum';
$string['privacy:metadata:field:timeend'] = 'Enddatum';
$string['privacy:metadata:field:timerejected'] = 'Datum der Ablehnung';
$string['privacy:metadata:field:timerequested'] = 'Datum der Anfrage';
$string['privacy:metadata:field:timestart'] = 'Startdatum';
$string['privacy:metadata:field:timestarted'] = 'Datum, an dem der Vorgang gestartet wurde';
$string['privacy:metadata:field:userid'] = 'Nutzer-ID';
$string['privacy:metadata:table:tool_muprog_allocation'] = 'Informationen über Programmzuordnungen';
$string['privacy:metadata:table:tool_muprog_attendance'] = 'Präsenzteilnahme';
$string['privacy:metadata:table:tool_muprog_cert_issue'] = 'Ausgestellte Zertifikate zu Programmzuordnungen';
$string['privacy:metadata:table:tool_muprog_completion'] = 'Abschlüsse von Programmzuordnungen';
$string['privacy:metadata:table:tool_muprog_evidence'] = 'Informationen über sonstige Abschlussnachweise';
$string['privacy:metadata:table:tool_muprog_operation'] = 'Langwierige Programmvorgänge, wie das Duplizieren von Programmen, und die Nutzer/innen, die sie gestartet haben';
$string['privacy:metadata:table:tool_muprog_request'] = 'Informationen über Zuordnungsanfragen';
$string['program'] = 'Programm';
$string['program_actions'] = 'Programmaktionen';
$string['program_allocations_edit'] = 'Zuordnungen bearbeiten';
$string['program_archive'] = 'Programm archivieren';
$string['program_archive_info'] = 'Beim Archivieren eines Programms:

* werden Einschreibungen in Programmkurse gesperrt,
* werden Programmtermine aus dem Kalender gelöscht,
* werden Änderungen am Programm verhindert,
* und das Programm wird im Allgemeinen vor regulären Nutzer/innen verborgen.

Das Archivieren ist ein notwendiger Schritt, bevor ein Programm gelöscht werden kann.';
$string['program_create'] = 'Programm hinzufügen';
$string['program_delete'] = 'Programm löschen';
$string['program_delete_info'] = 'Beim Löschen eines Programms werden alle Programmdaten gelöscht und Nutzer/innen aus den Programmkursen abgemeldet.';
$string['program_draftdefault'] = 'Neue Programme sind Entwürfe';
$string['program_draftdefault_desc'] = 'Standardwert der Einstellung „Entwurf“ beim manuellen Hinzufügen neuer Programme.';
$string['program_move'] = 'Programm verschieben';
$string['program_operation_dismiss'] = 'Fehlgeschlagenen Vorgang verwerfen';
$string['program_operation_dismiss_info'] = 'Der Vorgang wurde nicht beendet, das Programm und seine Kurse sind unvollständig:

* einige Kurse fehlen möglicherweise oder wurden nur teilweise kopiert,
* Programminhalte fehlen möglicherweise.

Nach dem Verwerfen des fehlgeschlagenen Vorgangs kann das Programm wieder geändert werden. Korrigieren Sie alles manuell, bevor Sie das Programm freigeben.';
$string['program_release'] = 'Programm freigeben';
$string['program_release_info'] = 'Die Freigabe eines Programmentwurfs:

* ermöglicht die Zuordnung von Nutzer/innen über die aktivierten Zuordnungsquellen,
* fügt den Programmkursen Einschreibemethoden für Programme hinzu,
* ermöglicht das Hinzufügen des Programms zum Katalog und zu Zertifizierungen.

Ein freigegebenes Programm kann nicht in einen Entwurf zurückversetzt werden.';
$string['program_restore'] = 'Programm wiederherstellen';
$string['program_restore_info'] = 'Das Wiederherstellen eines Programms macht die beim Archivieren vorgenommenen Änderungen rückgängig.

Es wird jedoch empfohlen, anschließend alle Programmeinstellungen und zugeordneten Nutzer/innen zu überprüfen.';
$string['program_update'] = 'Programm bearbeiten';
$string['programallocations'] = 'Programmzuordnungen';
$string['programautofix'] = 'Programm automatisch reparieren';
$string['programcategory'] = 'Kursbereich des Programms';
$string['programcompletion'] = 'Abschlussdatum des Programms';
$string['programcompletionoverride'] = 'Programmabschluss überschreiben';
$string['programdue'] = 'Fälligkeitsdatum des Programms';
$string['programdue_date'] = 'Fälligkeitsdatum';
$string['programdue_delay'] = 'Fällig nach Beginn';
$string['programdue_help'] = 'Das Fälligkeitsdatum des Programms gibt an, bis wann Nutzer/innen das Programm abschließen sollen.';
$string['programend'] = 'Programmende';
$string['programend_date'] = 'Enddatum des Programms';
$string['programend_delay'] = 'Ende nach Beginn';
$string['programend_help'] = 'Nach dem Programmende können Nutzer/innen die Programmkurse nicht mehr betreten.';
$string['programidnumber'] = 'Programm-ID';
$string['programimage'] = 'Programmbild';
$string['programinternalid'] = 'Interne Programm-ID';
$string['programname'] = 'Programmname';
$string['programprogress'] = 'Fortschritt';
$string['programs'] = 'Programme';
$string['programsearch'] = 'Programme suchen';
$string['programstart'] = 'Programmbeginn';
$string['programstart_allocation'] = 'Sofort nach der Zuordnung beginnen';
$string['programstart_date'] = 'Startdatum des Programms';
$string['programstart_delay'] = 'Beginn nach der Zuordnung verzögern';
$string['programstart_help'] = 'Vor dem Programmbeginn können Nutzer/innen die Programmkurse nicht betreten.';
$string['programstatus'] = 'Programmstatus';
$string['programstatus_archived'] = 'Archiviert';
$string['programstatus_archivedcompleted'] = 'Archiviert, abgeschlossen';
$string['programstatus_completed'] = 'Abgeschlossen';
$string['programstatus_failed'] = 'Nicht bestanden';
$string['programstatus_future'] = 'Noch nicht offen';
$string['programstatus_open'] = 'Offen';
$string['programstatus_overdue'] = 'Überfällig';
$string['programurl'] = 'Programm-URL';
$string['resettype'] = 'Art des Zurücksetzens';
$string['resettype_deallocate'] = 'Nur Aufhebung der Programmzuordnung';
$string['resettype_full'] = 'Vollständige Kursbereinigung';
$string['resettype_none'] = 'Keine';
$string['resettype_standard'] = 'Standard-Kursbereinigung';
$string['scheduling'] = 'Zeitplanung';
$string['sequencetype'] = 'Abschlussart';
$string['sequencetype_allinanyorder'] = 'Alle in beliebiger Reihenfolge';
$string['sequencetype_allinorder'] = 'Alle der Reihe nach';
$string['sequencetype_atleast'] = 'Mindestens {$a->min}';
$string['sequencetype_minpoints'] = 'Mindestpunktzahl: {$a->minpoints}';
$string['set'] = 'Kursset';
$string['settings'] = 'Programmeinstellungen';
$string['source'] = 'Quelle';
$string['source_active_locked'] = 'Die Quelle kann nicht deaktiviert werden, solange Nutzer/innen über sie zugeordnet sind.';
$string['source_approval'] = 'Anfragen mit Genehmigung';
$string['source_approval_active_desc'] = 'Nutzer/innen beantragen eine Zuordnung, Programmmanager/innen genehmigen oder lehnen die Anfragen ab.';
$string['source_approval_allownew'] = 'Genehmigungen erlauben';
$string['source_approval_allownew_desc'] = 'Hinzufügen neuer Quellen vom Typ _Anfragen mit Genehmigung_ zu Programmen erlauben';
$string['source_approval_allowrequest'] = 'Neue Anfragen erlauben';
$string['source_approval_confirm'] = 'Bestätigen Sie, dass Sie die Zuordnung zum Programm beantragen möchten.';
$string['source_approval_daterejected'] = 'Datum der Ablehnung';
$string['source_approval_daterequested'] = 'Datum der Anfrage';
$string['source_approval_inactive_desc'] = 'Nutzer/innen können keine Zuordnung beantragen, ausstehende Anfragen werden gelöscht.';
$string['source_approval_makerequest'] = 'Zugang beantragen';
$string['source_approval_notification_approval_reject_body'] = 'Hallo {$a->user_fullname},

Ihre Anfrage auf Zugang zum Programm „{$a->program_fullname}“ wurde abgelehnt.

{$a->reason}
';
$string['source_approval_notification_approval_reject_subject'] = 'Benachrichtigung zur Ablehnung einer Programmanfrage';
$string['source_approval_notification_approval_request_body'] = '
{$a->user_fullname} hat Zugang zum Programm „{$a->program_fullname}“ beantragt.
';
$string['source_approval_notification_approval_request_subject'] = 'Benachrichtigung zu einer Programmanfrage';
$string['source_approval_rejectionreason'] = 'Grund der Ablehnung';
$string['source_approval_request'] = 'Anfrage';
$string['source_approval_requestallowed'] = 'Anfragen sind erlaubt';
$string['source_approval_requestapprove'] = 'Anfrage genehmigen';
$string['source_approval_requestdelete'] = 'Anfrage löschen';
$string['source_approval_requestnotallowed'] = 'Anfragen sind nicht erlaubt';
$string['source_approval_requestpending'] = 'Zugangsanfrage ausstehend';
$string['source_approval_requestreject'] = 'Anfrage ablehnen';
$string['source_approval_requestrejected'] = 'Zugangsanfrage wurde abgelehnt';
$string['source_approval_requests'] = 'Anfragen';
$string['source_cohort'] = 'Automatische Zuordnung globaler Gruppen';
$string['source_cohort_active_desc'] = 'Mitglieder der ausgewählten globalen Gruppen werden automatisch zugeordnet.';
$string['source_cohort_allownew'] = 'Zuordnung globaler Gruppen erlauben';
$string['source_cohort_allownew_desc'] = 'Hinzufügen neuer Quellen vom Typ _automatische Zuordnung globaler Gruppen_ zu Programmen erlauben';
$string['source_cohort_cohortstoallocate'] = 'Globale Gruppen zuordnen';
$string['source_cohort_inactive_desc'] = 'Mitglieder globaler Gruppen werden nicht automatisch zugeordnet, die Auswahl der globalen Gruppen wird verworfen.';
$string['source_extdb'] = 'Zuordnung aus externer Datenbank';
$string['source_extdb_active_desc'] = 'Nutzer/innen, die von der ausgewählten Abfrage der externen Datenbank zurückgegeben werden, werden automatisch zugeordnet.';
$string['source_extdb_allownew'] = 'Synchronisation mit externer Datenbank erlauben';
$string['source_extdb_allownew_desc'] = 'Die Synchronisation mit einer externen Datenbank erfordert die Auswahl einer vordefinierten Abfrage.
Um diese Zuordnungsquelle zu verwenden, müssen Administrator/innen den externen Datenbankserver und die Abfragen unter _Website-Administration / Server / Externe Datenbanken_ konfigurieren.';
$string['source_extdb_archiveremoved'] = 'Fehlende Nutzer/innen archivieren';
$string['source_extdb_inactive_desc'] = 'Nutzer/innen werden nicht aus einer externen Datenbank zugeordnet, die Auswahl der Abfrage wird verworfen.';
$string['source_extdb_lastsync'] = 'Letzte Aktualisierung der Zuordnungen';
$string['source_extdb_pendingsync'] = 'Aktualisierung der Zuordnungen ausstehend';
$string['source_extdb_sync'] = 'Zuordnungen verarbeiten';
$string['source_extdb_sync_notqueued'] = 'Aktualisierung der Zuordnungen kann nicht angefordert werden';
$string['source_extdb_sync_queued'] = 'Aktualisierung der Zuordnungen angefordert';
$string['source_manual'] = 'Manuelle Zuordnung';
$string['source_manual_active_desc'] = 'Programmmanager/innen ordnen Nutzer/innen einzeln zu oder laden sie gesammelt hoch.';
$string['source_manual_allocateusers'] = 'Nutzer/innen zuordnen';
$string['source_manual_inactive_desc'] = 'Nutzer/innen können nicht manuell zugeordnet werden.';
$string['source_manual_upload_column_ignore'] = 'Nicht verwendet';
$string['source_manual_upload_column_number'] = 'Spalte {$a}';
$string['source_manual_upload_columns'] = 'Bedeutung der Spalten';
$string['source_manual_upload_columns_headers'] = 'Die erste Zeile enthält die Spaltennamen';
$string['source_manual_upload_columns_info'] = 'Geben Sie an, was jede Spalte enthält. Anzahl gelesener Zeilen: {$a}.';
$string['source_manual_upload_counts'] = 'Bereit zur Zuordnung: {$a->allocated}. Übersprungen: {$a->skipped}. Probleme: {$a->error}.';
$string['source_manual_upload_done'] = 'Zugeordnete Nutzer/innen: {$a->allocated}, übersprungen: {$a->skipped}.';
$string['source_manual_upload_error_allocated'] = 'Die Person ist bereits zugeordnet.';
$string['source_manual_upload_error_ambiguous'] = 'Mehr als ein/e Nutzer/in entspricht „{$a}“.';
$string['source_manual_upload_error_columntwice'] = 'Jede Spaltenbedeutung kann nur einmal verwendet werden.';
$string['source_manual_upload_error_columnunknown'] = 'Diese Spaltenbedeutung ist unbekannt.';
$string['source_manual_upload_error_date'] = 'Ungültiges Datum „{$a}“.';
$string['source_manual_upload_error_dates'] = 'Die Programmdaten sind ungültig.';
$string['source_manual_upload_error_duplicate'] = 'Die Person ist mehr als einmal aufgeführt.';
$string['source_manual_upload_error_empty'] = 'Es wurden keine verwendbaren Zeilen gefunden.';
$string['source_manual_upload_error_headers'] = 'Geben Sie an, ob die erste Zeile die Spaltennamen enthält.';
$string['source_manual_upload_error_missing'] = 'Kein/e Nutzer/in entspricht „{$a}“.';
$string['source_manual_upload_error_nodatarows'] = 'Außer den Spaltennamen sind keine Daten vorhanden.';
$string['source_manual_upload_error_nouser'] = 'Eine Spalte muss die Person identifizieren.';
$string['source_manual_upload_error_nouservalue'] = 'Die Zeile identifiziert keine Person.';
$string['source_manual_upload_error_rowsize'] = 'Jede Zeile muss die gleiche Anzahl von Spalten enthalten.';
$string['source_manual_upload_failed'] = 'Es wurde niemand zugeordnet. Anzahl der Zeilen mit Problemen: {$a->error}.';
$string['source_manual_upload_more_rows'] = 'Anzahl weiterer, nicht angezeigter Zeilen: {$a}.';
$string['source_manual_upload_options'] = 'Optionen für das Hochladen';
$string['source_manual_upload_refresh'] = 'Vorschau aktualisieren';
$string['source_manual_upload_result_allocated'] = 'Wird zugeordnet';
$string['source_manual_upload_result_error'] = 'Problem';
$string['source_manual_upload_result_skipped'] = 'Übersprungen';
$string['source_manual_upload_skip_allocated'] = 'Bereits zugeordnete oder mehrfach aufgeführte Nutzer/innen überspringen';
$string['source_manual_upload_skip_ambiguous'] = 'Zeilen überspringen, die mehr als einer Person entsprechen';
$string['source_manual_upload_skip_info'] = 'Zeilen mit einem Problem stoppen das Hochladen, sofern sie hier nicht übersprungen werden. Es wird nichts gespeichert, bevor die Daten geprüft wurden.';
$string['source_manual_upload_skip_invalid'] = 'Zeilen mit fehlenden Werten oder ungültigen Daten überspringen';
$string['source_manual_upload_skip_missing'] = 'Zeilen ohne passende/n Nutzer/in überspringen';
$string['source_manual_upload_source'] = 'Hochladen';
$string['source_manual_upload_source_info'] = 'Laden Sie eine CSV-Datei hoch oder fügen Sie die Daten ein. Nutzer/innen können über Anmeldename, E-Mail-Adresse oder ID-Nummer identifiziert werden, weitere Spalten können Programmbeginn, Fälligkeitsdatum und Programmende enthalten.';
$string['source_manual_uploadusers'] = 'Zuordnungen hochladen';
$string['source_manual_userupload_allocated'] = 'Zugeordnet zu „{$a}“';
$string['source_manual_userupload_alreadyallocated'] = 'Bereits zugeordnet zu „{$a}“';
$string['source_manual_userupload_invalidprogram'] = 'Zuordnung zu „{$a}“ nicht möglich';
$string['source_mucertify'] = 'Zertifizierungen';
$string['source_mucertify_active_desc'] = 'Zertifizierungen, die dieses Programm verwenden, ordnen ihre Nutzer/innen automatisch zu.';
$string['source_mucertify_allownew'] = 'Zuordnung durch Zertifizierungen erlauben';
$string['source_mucertify_allownew_desc'] = 'Hinzufügen neuer Quellen vom Typ _Zertifizierung_ zu Programmen erlauben';
$string['source_mucertify_inactive_desc'] = 'Zertifizierungen können diesem Programm keine Nutzer/innen zuordnen.';
$string['source_program'] = 'Abgeschlossenes Programm';
$string['source_program_active_desc'] = 'Nutzer/innen, die das ausgewählte Programm abschließen, werden automatisch zugeordnet.';
$string['source_program_allownew'] = 'Zuordnung nach Programmabschluss erlauben';
$string['source_program_allownew_desc'] = 'Hinzufügen neuer Quellen vom Typ _Programmabschluss_ zu Programmen erlauben';
$string['source_program_completedprogram'] = 'Abzuschließendes Programm';
$string['source_program_inactive_desc'] = 'Nutzer/innen werden nach dem Abschluss eines anderen Programms nicht zugeordnet, die Programmauswahl wird verworfen.';
$string['source_selfallocation'] = 'Selbstzuordnung';
$string['source_selfallocation_active_desc'] = 'Nutzer/innen ordnen sich selbst dem Programm zu, ein Anmeldeschlüssel und eine Begrenzung der Anzahl der Nutzer/innen sind optional.';
$string['source_selfallocation_allocate'] = 'Anmelden';
$string['source_selfallocation_allownew'] = 'Selbstzuordnung erlauben';
$string['source_selfallocation_allownew_desc'] = 'Hinzufügen neuer Quellen vom Typ _Selbstzuordnung_ zu Programmen erlauben';
$string['source_selfallocation_allowsignup'] = 'Neue Anmeldungen erlauben';
$string['source_selfallocation_confirm'] = 'Bestätigen Sie, dass Sie dem Programm zugeordnet werden möchten.';
$string['source_selfallocation_inactive_desc'] = 'Nutzer/innen können sich nicht selbst zuordnen, die Einstellungen der Selbstzuordnung werden verworfen.';
$string['source_selfallocation_key'] = 'Anmeldeschlüssel';
$string['source_selfallocation_keyrequired'] = 'Anmeldeschlüssel ist erforderlich';
$string['source_selfallocation_maxusers'] = 'Maximale Anzahl der Nutzer/innen';
$string['source_selfallocation_maxusers_status'] = 'Nutzer/innen {$a->count}/{$a->max}';
$string['source_selfallocation_maxusersreached'] = 'Die maximale Anzahl selbst zugeordneter Nutzer/innen ist bereits erreicht';
$string['source_selfallocation_signupallowed'] = 'Anmeldungen sind erlaubt';
$string['source_selfallocation_signupnotallowed'] = 'Anmeldungen sind nicht erlaubt';
$string['taballocation'] = 'Zuordnungseinstellungen';
$string['tabcontent'] = 'Inhalt';
$string['tabgeneral'] = 'Allgemein';
$string['tabusers'] = 'Nutzer/innen';
$string['tabvisibility'] = 'Sichtbarkeit im Katalog';
$string['tagarea_tool_muprog_program'] = 'Programme';
$string['task_extdb_cron'] = 'Cron für Programmzuordnung aus externer Datenbank';
$string['taskcertificate'] = 'Cron für die Ausstellung von Programmzertifikaten';
$string['taskcron'] = 'Cron des Plugins Programme';
$string['unlinkeditems'] = 'Nicht verknüpfte Elemente';
$string['updateattendance'] = 'Präsenzteilnahme bearbeiten';
$string['updatecourse'] = 'Kurs bearbeiten';
$string['updatecredits'] = 'Weiterbildungspunkte bearbeiten';
$string['updatescheduling'] = 'Zeitplanung bearbeiten';
$string['updateset'] = 'Kursset bearbeiten';
$string['updatesource'] = '{$a} bearbeiten';
$string['upload'] = 'Programme hochladen';
$string['upload_files'] = 'Dateien';
$string['upload_files_error'] = 'Erwartet werden mehrere CSV-Dateien, eine JSON-Datei oder ein Zip-Archiv';
$string['upload_invalidcount'] = 'Ungültige Datensätze';
$string['upload_preview'] = 'Datenvorschau';
$string['upload_status'] = 'Status';
$string['upload_status_invalid'] = 'Ungültig';
$string['upload_targetcontext'] = 'Programme in Kontext hinzufügen';
$string['upload_uploadcount'] = 'Hochzuladende Programme';
$string['upload_usecategory'] = 'Spalte „Kursbereich“ für Kontexte verwenden';
$string['userprograms'] = 'Programme des Nutzers';
$string['userupload_completion_error'] = 'Programmabschluss kann nicht aktualisiert werden';
$string['userupload_completion_updated'] = 'Programmabschluss wurde aktualisiert';
