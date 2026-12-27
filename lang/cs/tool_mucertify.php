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
 * Strings for component 'tool_mucertify', language 'cs'.
 *
 * @package    tool_mucertify
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();


$string['archived'] = 'Archivováno';
$string['assignment'] = 'Přiřazení';
$string['assignment_archive'] = 'Archivovat přiřazení';
$string['assignment_delete'] = 'Odstranit přiřazení';
$string['assignment_restore'] = 'Obnovit přiřazení';
$string['assignment_update'] = 'Upravit přiřazení';
$string['assignments'] = 'Přiřazení';
$string['assignmentsources'] = 'Zdroje přiřazení';
$string['blockprogramreuse'] = 'Blokovat opakované použití programu';
$string['blockprogramreuse_help'] = 'Když je zapnuto, lze každý program v této certifikaci použít pro každého uživatele jen jednou, a to včetně zrušených období. Období nelze ručně přidat s programem, který už byl použit, a automatická recertifikace se nespustí, dokud nevyberete jiný recertifikační program.

Program před každou recertifikací duplikujte, například pomocí CLI skriptu pro duplikaci programů, a kopii vyberte jako recertifikační program v nastavení certifikace.';
$string['certificates'] = 'Certifikáty';
$string['certification'] = 'Certifikace';
$string['certification_actions'] = 'Akce certifikace';
$string['certification_archive'] = 'Archivovat certifikaci';
$string['certification_archive_info'] = 'Archivace certifikace:

* archivuje související přidělení programů,
* zabrání úpravám certifikace,
* a obecně skryje certifikaci před běžnými uživateli.

Archivace je povinný krok před odstraněním certifikace.';
$string['certification_create'] = 'Přidat certifikaci';
$string['certification_delete'] = 'Odstranit certifikaci';
$string['certification_delete_info'] = 'Při odstraňování certifikace se smažou všechna její data a uživatelům se odebere přidělení programů.';
$string['certification_move'] = 'Přesunout certifikaci';
$string['certification_restore'] = 'Obnovit certifikaci';
$string['certification_restore_info'] = 'Obnovení certifikace vrátí změny provedené při její archivaci.

Přesto doporučujeme poté zkontrolovat všechna nastavení certifikace a přiřazené uživatele.';
$string['certification_update'] = 'Upravit certifikaci';
$string['certificationassignments'] = 'Přiřazení certifikace';
$string['certificationidnumber'] = 'ID certifikace';
$string['certificationimage'] = 'Obrázek certifikace';
$string['certificationinternalid'] = 'Interní ID certifikace';
$string['certificationname'] = 'Název certifikace';
$string['certifications'] = 'Certifikace';
$string['certificationsearch'] = 'Hledat certifikace';
$string['certificationstatus'] = 'Stav certifikace';
$string['certificationstatus_archived'] = 'Archivovaná';
$string['certificationstatus_expired'] = 'Vypršela';
$string['certificationstatus_notcertified'] = 'Necertifikováno';
$string['certificationstatus_temporary'] = 'Dočasně platná';
$string['certificationstatus_valid'] = 'Platná';
$string['certificationurl'] = 'URL certifikace';
$string['certifieddate'] = 'Datum dokončení certifikace';
$string['certifieduntiltemporary'] = 'Dočasná certifikace do';
$string['cohort_usage_source'] = 'Certifikace: {$a}';
$string['customfields'] = 'Vlastní pole certifikací';
$string['customfields_assignment'] = 'Vlastní pole přiřazení certifikací';
$string['customfieldsettings'] = 'Společná nastavení vlastních polí certifikací';
$string['customfieldvisible:assigned'] = 'Uživatelé přiřazení k certifikaci';
$string['customfieldvisible:assignee'] = 'Přiřazený uživatel';
$string['customfieldvisible:everyone'] = 'Všichni, kdo mohou vidět ostatní podrobnosti certifikace';
$string['customfieldvisible:viewcapability'] = 'Uživatelé s pravomocí zobrazit certifikaci';
$string['customfieldvisibleto'] = 'Obsah pole je viditelný pro';
$string['delay'] = 'Zpoždění';
$string['delay_oneunit'] = 'Použijte pouze jednu časovou jednotku.';
$string['delayafter'] = '{$a->delay} po: {$a->after}';
$string['delaybefore'] = '{$a->delay} před: {$a->before}';
$string['error_programreuse'] = 'Tento program už byl použit v jiném období uživatele a opakované použití programu je v nastavení certifikace zablokováno.';
$string['errornomycertifications'] = 'Nebyly nalezeny žádné přiřazené certifikace.';
$string['event_assignment_archived'] = 'Přiřazení uživatele k certifikaci archivováno';
$string['event_assignment_created'] = 'Uživatel přiřazen k certifikaci';
$string['event_assignment_deleted'] = 'Přiřazení uživatele k certifikaci odebráno';
$string['event_assignment_restored'] = 'Přiřazení uživatele k certifikaci obnoveno';
$string['event_assignment_updated'] = 'Přiřazení uživatele k certifikaci upraveno';
$string['event_assignment_viewed'] = 'Přiřazení certifikace zobrazeno';
$string['event_certification_archived'] = 'Certifikace archivována';
$string['event_certification_created'] = 'Certifikace vytvořena';
$string['event_certification_deleted'] = 'Certifikace odstraněna';
$string['event_certification_restored'] = 'Certifikace obnovena';
$string['event_certification_updated'] = 'Certifikace upravena';
$string['event_period_certified'] = 'Uživatel byl certifikován';
$string['event_period_created'] = 'Certifikované období vytvořeno';
$string['event_period_deleted'] = 'Certifikované období odstraněno';
$string['event_period_updated'] = 'Certifikované období upraveno';
$string['evidence_default'] = 'Výchozí doklad';
$string['evidence_default_text'] = 'Nahrání historických certifikovaných období';
$string['evidence_details'] = 'Podrobnosti o dokladu';
$string['evidence_details_help'] = 'Podrobnosti o dokladu slouží jako vysvětlení, proč byla certifikace udělena nebo zrušena.';
$string['expirationafter'] = 'Vyprší po';
$string['formatter_assignmentlink'] = 'Jméno s odkazem na přiřazení';
$string['fromdate'] = 'Platí od';
$string['graceperiod'] = 'Ochranná lhůta';
$string['history_upload'] = 'Nahrát historii';
$string['history_upload_assign'] = 'Vytvořit nová přiřazení';
$string['history_upload_column_ignore'] = 'Nepoužito';
$string['history_upload_column_number'] = 'Sloupec {$a}';
$string['history_upload_column_timecertified'] = 'Datum certifikace';
$string['history_upload_columns'] = 'Význam sloupců';
$string['history_upload_columns_headers'] = 'První řádek obsahuje názvy sloupců';
$string['history_upload_columns_info'] = 'Určete, co obsahuje který sloupec. Počet načtených řádků: {$a}.';
$string['history_upload_counts'] = 'Připraveno k importu: {$a->imported}. Přeskočeno: {$a->skipped}. Problémy: {$a->error}.';
$string['history_upload_done'] = 'Importovaná certifikovaná období: {$a->imported}, přiřazení uživatelé: {$a->assigned}, přeskočeno: {$a->skipped}.';
$string['history_upload_error_ambiguous'] = 'Hodnotě „{$a}“ odpovídá více než jeden uživatel.';
$string['history_upload_error_archived'] = 'Přiřazení uživatele je archivováno.';
$string['history_upload_error_assigned'] = 'Uživatel už je přiřazen.';
$string['history_upload_error_columntwice'] = 'Každý význam sloupce lze použít pouze jednou.';
$string['history_upload_error_columnunknown'] = 'Tento význam sloupce není znám.';
$string['history_upload_error_date'] = 'Neplatné datum „{$a}“.';
$string['history_upload_error_dateorder'] = 'Období musí začínat před vypršením platnosti a platnost musí vypršet po datu certifikace.';
$string['history_upload_error_empty'] = 'Nebyly nalezeny žádné použitelné řádky.';
$string['history_upload_error_existing'] = 'Certifikované období už existuje.';
$string['history_upload_error_future'] = 'Začátek období a datum certifikace nemohou být v budoucnosti.';
$string['history_upload_error_headers'] = 'Určete, zda první řádek obsahuje názvy sloupců.';
$string['history_upload_error_missing'] = 'Hodnotě „{$a}“ neodpovídá žádný uživatel.';
$string['history_upload_error_nodatarows'] = 'Kromě názvů sloupců nejsou k dispozici žádná data.';
$string['history_upload_error_nodate'] = 'Chybí datum.';
$string['history_upload_error_nodatecolumns'] = 'Sloupce musí obsahovat datum začátku období a datum vypršení platnosti.';
$string['history_upload_error_notassigned'] = 'Uživatel není přiřazen.';
$string['history_upload_error_nouser'] = 'Jeden ze sloupců musí identifikovat uživatele.';
$string['history_upload_error_nouservalue'] = 'Řádek neidentifikuje uživatele.';
$string['history_upload_error_rowsize'] = 'Všechny řádky musí mít stejný počet sloupců.';
$string['history_upload_failed'] = 'Nic nebylo importováno. Počet řádků s problémy: {$a->error}.';
$string['history_upload_more_rows'] = 'Počet dalších nezobrazených řádků: {$a}.';
$string['history_upload_options'] = 'Možnosti nahrávání';
$string['history_upload_refresh'] = 'Obnovit náhled';
$string['history_upload_result_error'] = 'Problém';
$string['history_upload_result_imported'] = 'Bude importováno';
$string['history_upload_result_skipped'] = 'Přeskočeno';
$string['history_upload_skip_ambiguous'] = 'Přeskočit řádky, kterým odpovídá více než jeden uživatel';
$string['history_upload_skip_existing'] = 'Přeskočit již existující období';
$string['history_upload_skip_info'] = 'Řádky s problémem nahrávání zastaví, pokud je zde nepřeskočíte. Dokud nejsou data zkontrolována, nic se nezapíše.';
$string['history_upload_skip_invalid'] = 'Přeskočit řádky s chybějícími hodnotami nebo neplatnými daty';
$string['history_upload_skip_missing'] = 'Přeskočit řádky bez odpovídajícího uživatele';
$string['history_upload_skip_notassigned'] = 'Přeskočit uživatele, kteří nejsou přiřazeni';
$string['history_upload_skipassigned'] = 'Přeskočit již přiřazené uživatele';
$string['history_upload_source'] = 'Nahrát';
$string['history_upload_source_info'] = 'Nahrajte soubor CSV nebo vložte data. Uživatele lze identifikovat uživatelským jménem, e-mailovou adresou nebo identifikačním číslem, sloupce musí obsahovat datum začátku období a datum vypršení platnosti, další sloupce mohou obsahovat datum certifikace a podrobnosti o podkladech.';
$string['management'] = 'Správa certifikací';
$string['management_certification_general_actions'] = 'Akce certifikace';
$string['management_certification_users_actions'] = 'Akce uživatelů';
$string['messageprovider:approval_reject_notification'] = 'Oznámení o zamítnutí žádosti o certifikaci';
$string['messageprovider:approval_request_notification'] = 'Oznámení o žádosti o schválení certifikace';
$string['messageprovider:assignment_notification'] = 'Oznámení o přiřazení k certifikaci';
$string['messageprovider:cc_supervisor_notification'] = 'Kopie oznámení o certifikacích podřízených';
$string['messageprovider:renewalblocked_notification'] = 'Oznámení o zablokované recertifikaci';
$string['messageprovider:unassignment_notification'] = 'Oznámení o odebrání přiřazení k certifikaci';
$string['messageprovider:valid_notification'] = 'Oznámení o platnosti certifikace';
$string['mucertify:admin'] = 'Pokročilá správa certifikací';
$string['mucertify:assign'] = 'Přiřadit uživatele k certifikacím';
$string['mucertify:configurecustomfields'] = 'Konfigurovat vlastní pole certifikací';
$string['mucertify:delete'] = 'Odstranit certifikace';
$string['mucertify:edit'] = 'Přidat a upravit certifikace';
$string['mucertify:unassign'] = 'Odebrat přiřazení uživatelů k certifikacím';
$string['mucertify:view'] = 'Zobrazit správu certifikací';
$string['mucertify:viewusercertifications'] = 'Zobrazit certifikace ostatních uživatelů';
$string['mycertifications'] = 'Moje certifikace';
$string['never'] = 'Nikdy';
$string['noexpiration'] = 'Bez vypršení platnosti';
$string['notallocated'] = 'Nepřiděleno';
$string['notification_assignment'] = 'Uživatel přiřazen';
$string['notification_assignment_body'] = 'Dobrý den, {$a->user_fullname},

byli jste přiřazeni k certifikaci „{$a->certification_fullname}“.';
$string['notification_assignment_description'] = 'Oznámení odeslané uživatelům, když jsou přiřazeni k certifikaci.';
$string['notification_assignment_subject'] = 'Oznámení o přiřazení k certifikaci';
$string['notification_cc_supervisor_body'] = 'Dobrý den, {$a->supervisor_fullname},

následujícímu uživateli bylo odesláno oznámení:

* {$a->subordinate_title}: {$a->user_fullname}
* Typ oznámení: {$a->notification_name}
* Související certifikace: {$a->certification_fullname}

';
$string['notification_cc_supervisor_subject'] = '{$a->supervisor_title}: oznámení - {$a->certification_fullname}';
$string['notification_renewalblocked'] = 'Recertifikace zablokována';
$string['notification_renewalblocked_body'] = 'Dobrý den, {$a->user_fullname},

vaši recertifikaci v certifikaci „{$a->certification_fullname}“ nebylo možné zahájit, protože aktuální recertifikační program už byl použit v některém z vašich dřívějších certifikovaných období.

* aktuální certifikace vyprší: {$a->period_untildate}

Obraťte se prosím na správce certifikace.
';
$string['notification_renewalblocked_description'] = 'Oznámení odeslané uživatelům, když se jejich recertifikace nespustí, protože je opakované použití programu zablokováno a recertifikační program už použili.';
$string['notification_renewalblocked_subject'] = 'Recertifikaci nebylo možné zahájit';
$string['notification_unassignment'] = 'Přiřazení uživatele odebráno';
$string['notification_unassignment_body'] = 'Dobrý den, {$a->user_fullname},

vaše přiřazení k certifikaci „{$a->certification_fullname}“ bylo odebráno.';
$string['notification_unassignment_description'] = 'Oznámení odeslané uživatelům, když je jim odebráno přiřazení k certifikaci.';
$string['notification_unassignment_subject'] = 'Oznámení o odebrání přiřazení k certifikaci';
$string['notification_valid'] = 'Platná certifikace';
$string['notification_valid_body'] = 'Dobrý den, {$a->user_fullname},

vaše certifikace „{$a->certification_fullname}“ je nyní platná:

* platí od: {$a->period_fromdate}
* vyprší: {$a->period_untildate}
* recertifikace se otevírá: {$a->period_recertificationdate}
';
$string['notification_valid_description'] = 'Oznámení odeslané uživatelům, když se jejich certifikace stane platnou.';
$string['notification_valid_subject'] = 'Oznámení o platné certifikaci';
$string['notificationdates'] = 'Oznámení';
$string['notifications'] = 'Oznámení certifikací';
$string['notset'] = 'Nenastaveno';
$string['period'] = 'Certifikované období';
$string['period_create'] = 'Přidat období';
$string['period_delete'] = 'Odstranit období';
$string['period_update'] = 'Přepsat data období';
$string['periods'] = 'Certifikovaná období';
$string['periodstatus'] = 'Stav';
$string['periodstatus_archived'] = 'Archivované';
$string['periodstatus_certified'] = 'Certifikováno';
$string['periodstatus_expired'] = 'Vypršelo';
$string['periodstatus_failed'] = 'Neúspěšné';
$string['periodstatus_future'] = 'Budoucí';
$string['periodstatus_overdue'] = 'Po termínu';
$string['periodstatus_pending'] = 'Čekající';
$string['periodstatus_revoked'] = 'Zrušené';
$string['pluginname'] = 'Certifikace';
$string['pluginname_desc'] = 'Nástroj pro certifikaci a recertifikaci';
$string['privacy:metadata:core_customfield'] = 'Hodnoty vlastních polí přiřazení';
$string['privacy:metadata:field:allocationid'] = 'ID přidělení programu';
$string['privacy:metadata:field:archived'] = 'Příznak archivace';
$string['privacy:metadata:field:certificateissueid'] = 'ID vydaného certifikátu';
$string['privacy:metadata:field:certificationid'] = 'ID certifikace';
$string['privacy:metadata:field:datajson'] = 'Data JSON';
$string['privacy:metadata:field:evidencejson'] = 'Informace o dokladech certifikace';
$string['privacy:metadata:field:first'] = 'Příznak první certifikace';
$string['privacy:metadata:field:programid'] = 'ID programu';
$string['privacy:metadata:field:rejectedby'] = 'Kdo zamítl';
$string['privacy:metadata:field:sourcedatajson'] = 'Informace o zdroji přiřazení';
$string['privacy:metadata:field:sourceid'] = 'ID zdroje';
$string['privacy:metadata:field:timecertified'] = 'Datum certifikace';
$string['privacy:metadata:field:timecertifiedfrom'] = 'Datum certifikace od';
$string['privacy:metadata:field:timecertifiedtemp'] = 'Datum konce dočasné certifikace';
$string['privacy:metadata:field:timecertifieduntil'] = 'Datum certifikace do';
$string['privacy:metadata:field:timecreated'] = 'Datum vytvoření';
$string['privacy:metadata:field:timefrom'] = 'Datum začátku certifikace';
$string['privacy:metadata:field:timerejected'] = 'Datum zamítnutí';
$string['privacy:metadata:field:timerequested'] = 'Datum žádosti';
$string['privacy:metadata:field:timerevoked'] = 'Datum zrušení certifikace';
$string['privacy:metadata:field:timeuntil'] = 'Datum konce certifikace';
$string['privacy:metadata:field:timewindowdue'] = 'Termín splnění ve lhůtě pro získání certifikace';
$string['privacy:metadata:field:timewindowend'] = 'Konec lhůty pro získání certifikace';
$string['privacy:metadata:field:timewindowstart'] = 'Začátek lhůty pro získání certifikace';
$string['privacy:metadata:field:userid'] = 'ID uživatele';
$string['privacy:metadata:table:tool_mucertify_assignment'] = 'Tabulka přiřazení uživatelů';
$string['privacy:metadata:table:tool_mucertify_period'] = 'Tabulka certifikovaných období';
$string['privacy:metadata:table:tool_mucertify_request'] = 'Tabulka žádostí o certifikaci';
$string['program1'] = 'Certifikační program';
$string['program2'] = 'Recertifikační program';
$string['recertification'] = 'Recertifikace';
$string['recertifications'] = 'Recertifikace';
$string['recertify'] = 'Automaticky recertifikovat';
$string['recertifybefore'] = 'Recertifikovat před vypršením platnosti';
$string['recertifyifexpired'] = 'Pokud vypršela platnost';
$string['resettype1'] = 'Resetování certifikačního programu';
$string['resettype2'] = 'Resetování recertifikačního programu';
$string['revokeddate'] = 'Datum zrušení';
$string['selectcategory'] = 'Vybrat kategorii';
$string['settings'] = 'Nastavení certifikace';
$string['source'] = 'Zdroj';
$string['source_active_locked'] = 'Zdroj nelze deaktivovat, dokud jsou přes něj přiřazeni uživatelé.';
$string['source_approval'] = 'Žádosti se schválením';
$string['source_approval_active_desc'] = 'Uživatelé žádají o přiřazení a správci certifikací žádosti schvalují nebo zamítají.';
$string['source_approval_allownew'] = 'Povolit schvalování';
$string['source_approval_allownew_desc'] = 'Povolit přidávání nových zdrojů _žádosti se schválením_ do certifikací';
$string['source_approval_allowrequest'] = 'Povolit nové žádosti';
$string['source_approval_confirm'] = 'Potvrďte prosím, že chcete požádat o přiřazení k certifikaci.';
$string['source_approval_daterejected'] = 'Datum zamítnutí';
$string['source_approval_daterequested'] = 'Datum žádosti';
$string['source_approval_inactive_desc'] = 'Uživatelé nemohou žádat o přiřazení, čekající žádosti se odstraní.';
$string['source_approval_makerequest'] = 'Požádat o přístup';
$string['source_approval_notification_approval_reject_body'] = 'Dobrý den, {$a->user_fullname},

vaše žádost o přístup k certifikaci „{$a->certification_fullname}“ byla zamítnuta.

{$a->reason}
';
$string['source_approval_notification_approval_reject_subject'] = 'Oznámení o zamítnutí žádosti o certifikaci';
$string['source_approval_notification_approval_request_body'] = '
Uživatel {$a->user_fullname} požádal o přístup k certifikaci „{$a->certification_fullname}“.
';
$string['source_approval_notification_approval_request_subject'] = 'Oznámení o žádosti o certifikaci';
$string['source_approval_rejectionreason'] = 'Důvod zamítnutí';
$string['source_approval_request'] = 'Žádost';
$string['source_approval_requestallowed'] = 'Žádosti jsou povoleny';
$string['source_approval_requestapprove'] = 'Schválit žádost';
$string['source_approval_requestdelete'] = 'Odstranit žádost';
$string['source_approval_requestnotallowed'] = 'Žádosti nejsou povoleny';
$string['source_approval_requestpending'] = 'Žádost o přístup čeká na vyřízení';
$string['source_approval_requestreject'] = 'Zamítnout žádost';
$string['source_approval_requestrejected'] = 'Žádost o přístup byla zamítnuta';
$string['source_approval_requests'] = 'Žádosti';
$string['source_cohort'] = 'Automatické přiřazení z globální skupiny';
$string['source_cohort_active_desc'] = 'Členové vybraných globálních skupin jsou přiřazováni automaticky.';
$string['source_cohort_allownew'] = 'Povolit přiřazení z globálních skupin';
$string['source_cohort_allownew_desc'] = 'Povolit přidávání nových zdrojů _automatické přiřazení z globálních skupin_ do certifikací';
$string['source_cohort_cohortstoassign'] = 'Přiřadit globální skupiny';
$string['source_cohort_inactive_desc'] = 'Členové globálních skupin nejsou přiřazováni automaticky, výběr globálních skupin se zruší.';
$string['source_manual'] = 'Ruční přiřazení';
$string['source_manual_active_desc'] = 'Správci certifikací přiřazují uživatele jednotlivě nebo je hromadně nahrávají.';
$string['source_manual_assignusers'] = 'Přiřadit uživatele';
$string['source_manual_inactive_desc'] = 'Uživatele nelze přiřazovat ručně.';
$string['source_manual_upload_column_ignore'] = 'Nepoužito';
$string['source_manual_upload_column_number'] = 'Sloupec {$a}';
$string['source_manual_upload_columns'] = 'Význam sloupců';
$string['source_manual_upload_columns_headers'] = 'První řádek obsahuje názvy sloupců';
$string['source_manual_upload_columns_info'] = 'Určete, co obsahuje který sloupec. Počet načtených řádků: {$a}.';
$string['source_manual_upload_counts'] = 'Připraveno k přiřazení: {$a->assigned}. Přeskočeno: {$a->skipped}. Problémy: {$a->error}.';
$string['source_manual_upload_done'] = 'Přiřazení uživatelé: {$a->assigned}, přeskočeno: {$a->skipped}.';
$string['source_manual_upload_error_ambiguous'] = 'Hodnotě „{$a}“ odpovídá více než jeden uživatel.';
$string['source_manual_upload_error_assigned'] = 'Uživatel už je přiřazen.';
$string['source_manual_upload_error_columntwice'] = 'Každý význam sloupce lze použít pouze jednou.';
$string['source_manual_upload_error_columnunknown'] = 'Tento význam sloupce není znám.';
$string['source_manual_upload_error_date'] = 'Neplatné datum „{$a}“.';
$string['source_manual_upload_error_dateinvalid'] = 'Datum „{$a}“ neodpovídá ostatním datům nebo nastavení certifikace.';
$string['source_manual_upload_error_duplicate'] = 'Uživatel je uveden více než jednou.';
$string['source_manual_upload_error_empty'] = 'Nebyly nalezeny žádné použitelné řádky.';
$string['source_manual_upload_error_headers'] = 'Určete, zda první řádek obsahuje názvy sloupců.';
$string['source_manual_upload_error_missing'] = 'Hodnotě „{$a}“ neodpovídá žádný uživatel.';
$string['source_manual_upload_error_nodatarows'] = 'Kromě názvů sloupců nejsou k dispozici žádná data.';
$string['source_manual_upload_error_nouser'] = 'Jeden ze sloupců musí identifikovat uživatele.';
$string['source_manual_upload_error_nouservalue'] = 'Řádek neidentifikuje uživatele.';
$string['source_manual_upload_error_rowsize'] = 'Všechny řádky musí mít stejný počet sloupců.';
$string['source_manual_upload_failed'] = 'Nic nebylo přiřazeno. Počet řádků s problémy: {$a->error}.';
$string['source_manual_upload_more_rows'] = 'Počet dalších nezobrazených řádků: {$a}.';
$string['source_manual_upload_options'] = 'Možnosti nahrávání';
$string['source_manual_upload_refresh'] = 'Obnovit náhled';
$string['source_manual_upload_result_assigned'] = 'Bude přiřazeno';
$string['source_manual_upload_result_error'] = 'Problém';
$string['source_manual_upload_result_skipped'] = 'Přeskočeno';
$string['source_manual_upload_skip_ambiguous'] = 'Přeskočit řádky, kterým odpovídá více než jeden uživatel';
$string['source_manual_upload_skip_assigned'] = 'Přeskočit uživatele, kteří už jsou přiřazeni nebo jsou uvedeni více než jednou';
$string['source_manual_upload_skip_info'] = 'Řádky s problémem nahrávání zastaví, pokud je zde nepřeskočíte. Dokud nejsou data zkontrolována, nic se nezapíše.';
$string['source_manual_upload_skip_invalid'] = 'Přeskočit řádky s chybějícími hodnotami nebo neplatnými daty';
$string['source_manual_upload_skip_missing'] = 'Přeskočit řádky bez odpovídajícího uživatele';
$string['source_manual_upload_source'] = 'Nahrát';
$string['source_manual_upload_source_info'] = 'Nahrajte soubor CSV nebo vložte data. Uživatele lze identifikovat uživatelským jménem, e-mailovou adresou nebo identifikačním číslem, další sloupce mohou obsahovat datum začátku lhůty, termín splnění certifikace, datum konce lhůty, datum vypršení platnosti a datum dočasné certifikace.';
$string['source_manual_uploadusers'] = 'Nahrát přiřazení';
$string['source_selfassignment'] = 'Přiřazení sebe sama';
$string['source_selfassignment_active_desc'] = 'Uživatelé se k certifikaci přiřazují sami, klíč k přihlášení a omezení počtu uživatelů jsou volitelné.';
$string['source_selfassignment_allownew'] = 'Povolit přiřazení sebe sama';
$string['source_selfassignment_allownew_desc'] = 'Povolit přidávání nových zdrojů _přiřazení sebe sama_ do certifikací';
$string['source_selfassignment_allowsignup'] = 'Povolit nová přihlášení';
$string['source_selfassignment_assign'] = 'Přihlásit se';
$string['source_selfassignment_confirm'] = 'Potvrďte prosím, že chcete být přiřazeni k certifikaci.';
$string['source_selfassignment_inactive_desc'] = 'Uživatelé se nemohou přiřadit sami, nastavení přiřazení sebe sama se zruší.';
$string['source_selfassignment_key'] = 'Klíč k přihlášení';
$string['source_selfassignment_keyrequired'] = 'Klíč k přihlášení je povinný';
$string['source_selfassignment_maxusers'] = 'Maximum uživatelů';
$string['source_selfassignment_maxusers_status'] = 'Uživatelé {$a->count}/{$a->max}';
$string['source_selfassignment_maxusersreached'] = 'Už se přiřadil maximální počet uživatelů';
$string['source_selfassignment_signupallowed'] = 'Přihlášení je povoleno';
$string['source_selfassignment_signupnotallowed'] = 'Přihlášení není povoleno';
$string['stoprecertify'] = 'Recertifikace zastavena';
$string['tabassignment'] = 'Nastavení přiřazení';
$string['tabgeneral'] = 'Obecné';
$string['tabsettings'] = 'Nastavení období';
$string['tabusers'] = 'Uživatelé';
$string['tabvisibility'] = 'Viditelnost v katalogu';
$string['tagarea_tool_mucertify_certification'] = 'Certifikace';
$string['taskcron'] = 'Úloha cronu pro certifikace';
$string['untildate'] = 'Vypršení platnosti';
$string['updatecertificatetemplate'] = 'Upravit šablonu certifikátu';
$string['updaterecertification'] = 'Upravit recertifikaci';
$string['updatesource'] = 'Upravit: {$a}';
$string['usercertifications'] = 'Certifikace uživatele';
$string['validfrom'] = 'Platí od';
$string['windowdueafter'] = 'Termín splnění po';
$string['windowduedate'] = 'Termín splnění certifikace';
$string['windowendafter'] = 'Konec lhůty po';
$string['windowenddate'] = 'Konec lhůty';
$string['windowstartdate'] = 'Začátek lhůty';
