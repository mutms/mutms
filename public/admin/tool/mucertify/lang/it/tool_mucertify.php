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
 * Strings for component 'tool_mucertify', language 'it'.
 *
 * @package    tool_mucertify
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();


$string['archived'] = 'Archiviata';
$string['assignment'] = 'Assegnazione';
$string['assignment_archive'] = 'Archivia assegnazione';
$string['assignment_delete'] = 'Elimina assegnazione';
$string['assignment_restore'] = 'Ripristina assegnazione';
$string['assignment_update'] = 'Modifica assegnazione';
$string['assignments'] = 'Assegnazioni';
$string['assignmentsources'] = 'Fonti di assegnazione';
$string['blockprogramreuse'] = 'Blocca il riutilizzo dei programmi';
$string['blockprogramreuse_help'] = 'Se l\'impostazione è abilitata, in questa certificazione ogni programma può essere utilizzato una sola volta per ciascun utente, compresi i periodi revocati. Non è possibile aggiungere manualmente periodi con un programma già utilizzato e il rinnovo automatico non viene avviato finché non viene selezionato un programma di rinnovo diverso.

Duplicare il programma prima di ogni rinnovo, ad esempio con lo script CLI per la duplicazione dei programmi, e selezionare la copia come programma di rinnovo nelle impostazioni della certificazione.';
$string['certificates'] = 'Certificati';
$string['certification'] = 'Certificazione';
$string['certification_actions'] = 'Azioni della certificazione';
$string['certification_archive'] = 'Archivia certificazione';
$string['certification_archive_info'] = 'L\'archiviazione della certificazione:

* archivia le relative allocazioni ai programmi,
* impedisce le modifiche alla certificazione,
* e in generale nasconde la certificazione agli utenti normali.

L\'archiviazione è un passaggio obbligatorio prima di poter eliminare la certificazione.';
$string['certification_create'] = 'Aggiungi certificazione';
$string['certification_delete'] = 'Elimina certificazione';
$string['certification_delete_info'] = 'Con l\'eliminazione della certificazione vengono eliminati tutti i suoi dati e gli utenti vengono deallocati dai programmi.';
$string['certification_move'] = 'Sposta certificazione';
$string['certification_restore'] = 'Ripristina certificazione';
$string['certification_restore_info'] = 'Il ripristino della certificazione annulla le modifiche effettuate durante la sua archiviazione.

Si raccomanda tuttavia di verificare in seguito tutte le impostazioni della certificazione e gli utenti assegnati.';
$string['certification_update'] = 'Modifica certificazione';
$string['certificationassignments'] = 'Assegnazioni della certificazione';
$string['certificationidnumber'] = 'Codice identificativo della certificazione';
$string['certificationimage'] = 'Immagine della certificazione';
$string['certificationinternalid'] = 'ID interno della certificazione';
$string['certificationname'] = 'Nome della certificazione';
$string['certifications'] = 'Certificazioni';
$string['certificationsearch'] = 'Cerca certificazioni';
$string['certificationstatus'] = 'Stato della certificazione';
$string['certificationstatus_archived'] = 'Archiviata';
$string['certificationstatus_expired'] = 'Scaduta';
$string['certificationstatus_notcertified'] = 'Non certificata';
$string['certificationstatus_temporary'] = 'Temporaneamente valida';
$string['certificationstatus_valid'] = 'Valida';
$string['certificationurl'] = 'URL della certificazione';
$string['certifieddate'] = 'Data di completamento della certificazione';
$string['certifieduntiltemporary'] = 'Certificazione temporanea fino al';
$string['cohort_usage_source'] = 'Certificazioni: {$a}';
$string['customfields'] = 'Campi personalizzati delle certificazioni';
$string['customfields_assignment'] = 'Campi personalizzati delle assegnazioni alle certificazioni';
$string['customfieldsettings'] = 'Impostazioni comuni dei campi personalizzati delle certificazioni';
$string['customfieldvisible:assigned'] = 'Utenti assegnati alla certificazione';
$string['customfieldvisible:assignee'] = 'Utente assegnato';
$string['customfieldvisible:everyone'] = 'Chiunque possa vedere gli altri dettagli della certificazione';
$string['customfieldvisible:viewcapability'] = 'Utenti con il privilegio di visualizzare le certificazioni';
$string['customfieldvisibleto'] = 'Il contenuto del campo è visibile a';
$string['delay'] = 'Ritardo';
$string['delay_oneunit'] = 'Utilizzare una sola unità di tempo.';
$string['delayafter'] = '{$a->delay} dopo {$a->after}';
$string['delaybefore'] = '{$a->delay} prima di {$a->before}';
$string['error_programreuse'] = 'Questo programma è già stato utilizzato in un altro periodo dell\'utente e il riutilizzo dei programmi è bloccato nelle impostazioni della certificazione.';
$string['errornomycertifications'] = 'Non sono state trovate certificazioni assegnate.';
$string['event_assignment_archived'] = 'Archiviazione dell\'assegnazione alla certificazione';
$string['event_assignment_created'] = 'Assegnazione di un utente alla certificazione';
$string['event_assignment_deleted'] = 'Rimozione dell\'assegnazione alla certificazione';
$string['event_assignment_restored'] = 'Ripristino dell\'assegnazione alla certificazione';
$string['event_assignment_updated'] = 'Aggiornamento dell\'assegnazione alla certificazione';
$string['event_assignment_viewed'] = 'Visualizzazione dell\'assegnazione alla certificazione';
$string['event_certification_archived'] = 'Archiviazione certificazione';
$string['event_certification_created'] = 'Creazione certificazione';
$string['event_certification_deleted'] = 'Eliminazione certificazione';
$string['event_certification_restored'] = 'Ripristino certificazione';
$string['event_certification_updated'] = 'Aggiornamento certificazione';
$string['event_period_certified'] = 'Certificazione dell\'utente';
$string['event_period_created'] = 'Creazione periodo di certificazione';
$string['event_period_deleted'] = 'Eliminazione periodo di certificazione';
$string['event_period_updated'] = 'Aggiornamento periodo di certificazione';
$string['evidence_default'] = 'Attestazione di default';
$string['evidence_default_text'] = 'Caricamento di periodi di certificazione storici';
$string['evidence_details'] = 'Dettagli dell\'attestazione';
$string['evidence_details_help'] = 'I dettagli dell\'attestazione spiegano perché la certificazione è stata concessa o revocata.';
$string['expirationafter'] = 'Scade dopo';
$string['formatter_assignmentlink'] = 'Nome con link all\'assegnazione';
$string['fromdate'] = 'Valida dal';
$string['graceperiod'] = 'Periodo di tolleranza';
$string['history_upload'] = 'Carica storico';
$string['history_upload_assign'] = 'Crea nuove assegnazioni';
$string['history_upload_column_ignore'] = 'Non utilizzata';
$string['history_upload_column_number'] = 'Colonna {$a}';
$string['history_upload_column_timecertified'] = 'Data di certificazione';
$string['history_upload_columns'] = 'Significato delle colonne';
$string['history_upload_columns_headers'] = 'La prima riga contiene i nomi delle colonne';
$string['history_upload_columns_info'] = 'Indicare il contenuto di ciascuna colonna. Righe lette: {$a}.';
$string['history_upload_counts'] = 'Pronte per l\'importazione: {$a->imported}. Saltate: {$a->skipped}. Problemi: {$a->error}.';
$string['history_upload_done'] = 'Periodi di certificazione importati: {$a->imported}, utenti assegnati: {$a->assigned}, righe saltate: {$a->skipped}.';
$string['history_upload_error_ambiguous'] = 'Più di un utente corrisponde a "{$a}".';
$string['history_upload_error_archived'] = 'L\'assegnazione dell\'utente è archiviata.';
$string['history_upload_error_assigned'] = 'L\'utente è già assegnato.';
$string['history_upload_error_columntwice'] = 'Ogni significato di colonna può essere utilizzato una sola volta.';
$string['history_upload_error_columnunknown'] = 'Questo significato di colonna è sconosciuto.';
$string['history_upload_error_date'] = 'Data non valida "{$a}".';
$string['history_upload_error_dateorder'] = 'Il periodo deve iniziare prima della scadenza e scadere dopo la data di certificazione.';
$string['history_upload_error_empty'] = 'Non sono state trovate righe utilizzabili.';
$string['history_upload_error_existing'] = 'Il periodo di certificazione esiste già.';
$string['history_upload_error_future'] = 'L\'inizio del periodo e la data di certificazione non possono essere nel futuro.';
$string['history_upload_error_headers'] = 'Indicare se la prima riga contiene i nomi delle colonne.';
$string['history_upload_error_missing'] = 'Nessun utente corrisponde a "{$a}".';
$string['history_upload_error_nodatarows'] = 'Oltre ai nomi delle colonne non sono presenti dati.';
$string['history_upload_error_nodate'] = 'Manca una data.';
$string['history_upload_error_nodatecolumns'] = 'Le colonne devono contenere le date di inizio e di scadenza del periodo.';
$string['history_upload_error_notassigned'] = 'L\'utente non è assegnato.';
$string['history_upload_error_nouser'] = 'Una colonna deve identificare l\'utente.';
$string['history_upload_error_nouservalue'] = 'La riga non identifica un utente.';
$string['history_upload_error_rowsize'] = 'Tutte le righe devono contenere lo stesso numero di colonne.';
$string['history_upload_failed'] = 'Non è stato importato nulla, righe con problemi: {$a->error}.';
$string['history_upload_more_rows'] = 'Altre righe non visualizzate: {$a}.';
$string['history_upload_options'] = 'Opzioni di caricamento';
$string['history_upload_refresh'] = 'Aggiorna anteprima';
$string['history_upload_result_error'] = 'Problema';
$string['history_upload_result_imported'] = 'Da importare';
$string['history_upload_result_skipped'] = 'Saltata';
$string['history_upload_skip_ambiguous'] = 'Salta le righe che corrispondono a più di un utente';
$string['history_upload_skip_existing'] = 'Salta i periodi già esistenti';
$string['history_upload_skip_info'] = 'Le righe con un problema bloccano il caricamento, a meno che non vengano saltate qui. Non viene scritto nulla finché i dati non sono stati verificati.';
$string['history_upload_skip_invalid'] = 'Salta le righe con valori mancanti o date non valide';
$string['history_upload_skip_missing'] = 'Salta le righe senza un utente corrispondente';
$string['history_upload_skip_notassigned'] = 'Salta gli utenti non assegnati';
$string['history_upload_skipassigned'] = 'Salta gli utenti già assegnati';
$string['history_upload_source'] = 'Caricamento';
$string['history_upload_source_info'] = 'Caricare un file CSV oppure incollare i dati. Gli utenti possono essere identificati tramite username, indirizzo email o codice identificativo, le colonne devono contenere le date di inizio e di scadenza del periodo, altre colonne possono contenere la data di certificazione e i dettagli dell\'attestazione.';
$string['management'] = 'Gestione delle certificazioni';
$string['management_certification_general_actions'] = 'Azioni della certificazione';
$string['management_certification_users_actions'] = 'Azioni sugli utenti';
$string['messageprovider:approval_reject_notification'] = 'Notifica di rifiuto della richiesta di certificazione';
$string['messageprovider:approval_request_notification'] = 'Notifica di richiesta di approvazione della certificazione';
$string['messageprovider:assignment_notification'] = 'Notifica di assegnazione alla certificazione';
$string['messageprovider:cc_supervisor_notification'] = 'Copia delle notifiche sulle certificazioni dei subordinati';
$string['messageprovider:renewalblocked_notification'] = 'Notifica di rinnovo bloccato';
$string['messageprovider:unassignment_notification'] = 'Notifica di rimozione dell\'assegnazione alla certificazione';
$string['messageprovider:valid_notification'] = 'Notifica di validità della certificazione';
$string['mucertify:admin'] = 'Amministrazione avanzata delle certificazioni';
$string['mucertify:assign'] = 'Assegnare utenti alle certificazioni';
$string['mucertify:configurecustomfields'] = 'Configurare i campi personalizzati delle certificazioni';
$string['mucertify:delete'] = 'Eliminare certificazioni';
$string['mucertify:edit'] = 'Aggiungere e modificare certificazioni';
$string['mucertify:unassign'] = 'Rimuovere l\'assegnazione degli utenti alle certificazioni';
$string['mucertify:view'] = 'Visualizzare la gestione delle certificazioni';
$string['mucertify:viewusercertifications'] = 'Visualizzare le certificazioni di altri utenti';
$string['mycertifications'] = 'Le mie certificazioni';
$string['never'] = 'Mai';
$string['noexpiration'] = 'Nessuna scadenza';
$string['notallocated'] = 'Non allocato';
$string['notification_assignment'] = 'Utente assegnato';
$string['notification_assignment_body'] = 'Gentile {$a->user_fullname},

ti è stata assegnata la certificazione "{$a->certification_fullname}".';
$string['notification_assignment_description'] = 'Notifica inviata agli utenti quando vengono assegnati a una certificazione.';
$string['notification_assignment_subject'] = 'Notifica di assegnazione alla certificazione';
$string['notification_cc_supervisor_body'] = 'Gentile {$a->supervisor_fullname},

è stata inviata una notifica al seguente utente:

* {$a->subordinate_title}: {$a->user_fullname}
* Tipo di notifica: {$a->notification_name}
* Certificazione correlata: {$a->certification_fullname}

';
$string['notification_cc_supervisor_subject'] = 'Notifica ({$a->supervisor_title}) - {$a->certification_fullname}';
$string['notification_renewalblocked'] = 'Rinnovo bloccato';
$string['notification_renewalblocked_body'] = 'Gentile {$a->user_fullname},

non è stato possibile avviare il rinnovo della tua certificazione "{$a->certification_fullname}", perché l\'attuale programma di rinnovo è già stato utilizzato in uno dei tuoi precedenti periodi di certificazione.

* la certificazione attuale scade il: {$a->period_untildate}

Contatta un manager delle certificazioni.
';
$string['notification_renewalblocked_description'] = 'Notifica inviata agli utenti quando il rinnovo della loro certificazione non viene avviato perché il riutilizzo dei programmi è bloccato e hanno già utilizzato il programma di rinnovo.';
$string['notification_renewalblocked_subject'] = 'Impossibile avviare il rinnovo';
$string['notification_unassignment'] = 'Assegnazione dell\'utente rimossa';
$string['notification_unassignment_body'] = 'Gentile {$a->user_fullname},

la tua assegnazione alla certificazione "{$a->certification_fullname}" è stata rimossa.';
$string['notification_unassignment_description'] = 'Notifica inviata agli utenti quando la loro assegnazione a una certificazione viene rimossa.';
$string['notification_unassignment_subject'] = 'Notifica di rimozione dell\'assegnazione alla certificazione';
$string['notification_valid'] = 'Certificazione valida';
$string['notification_valid_body'] = 'Gentile {$a->user_fullname},

la tua certificazione "{$a->certification_fullname}" è ora valida:

* valida dal: {$a->period_fromdate}
* scade il: {$a->period_untildate}
* il rinnovo si apre il: {$a->period_recertificationdate}
';
$string['notification_valid_description'] = 'Notifica inviata agli utenti quando la loro certificazione diventa valida.';
$string['notification_valid_subject'] = 'Notifica di certificazione valida';
$string['notificationdates'] = 'Notifiche';
$string['notifications'] = 'Notifiche della certificazione';
$string['notset'] = 'Non impostato';
$string['period'] = 'Periodo di certificazione';
$string['period_create'] = 'Aggiungi periodo';
$string['period_delete'] = 'Elimina periodo';
$string['period_update'] = 'Sovrascrivi le date del periodo';
$string['periods'] = 'Periodi di certificazione';
$string['periodstatus'] = 'Stato';
$string['periodstatus_archived'] = 'Archiviato';
$string['periodstatus_certified'] = 'Certificato';
$string['periodstatus_expired'] = 'Scaduto';
$string['periodstatus_failed'] = 'Non superato';
$string['periodstatus_future'] = 'Futuro';
$string['periodstatus_overdue'] = 'In ritardo';
$string['periodstatus_pending'] = 'In attesa';
$string['periodstatus_revoked'] = 'Revocato';
$string['pluginname'] = 'Certificazioni';
$string['pluginname_desc'] = 'Strumento per certificazioni e rinnovi';
$string['privacy:metadata:core_customfield'] = 'Valori dei campi personalizzati dell\'assegnazione';
$string['privacy:metadata:field:allocationid'] = 'ID dell\'assegnazione al programma';
$string['privacy:metadata:field:archived'] = 'Flag di archiviazione';
$string['privacy:metadata:field:certificateissueid'] = 'ID del certificato rilasciato';
$string['privacy:metadata:field:certificationid'] = 'ID della certificazione';
$string['privacy:metadata:field:datajson'] = 'Dati JSON';
$string['privacy:metadata:field:evidencejson'] = 'Informazioni sulla prova di certificazione';
$string['privacy:metadata:field:first'] = 'Indicatore di certificazione iniziale';
$string['privacy:metadata:field:programid'] = 'ID del programma';
$string['privacy:metadata:field:rejectedby'] = 'Rifiutata da';
$string['privacy:metadata:field:sourcedatajson'] = 'Informazioni sull\'origine dell\'assegnazione';
$string['privacy:metadata:field:sourceid'] = 'ID della fonte';
$string['privacy:metadata:field:timecertified'] = 'Data di certificazione';
$string['privacy:metadata:field:timecertifiedfrom'] = 'Certificato dal';
$string['privacy:metadata:field:timecertifiedtemp'] = 'Data di fine della certificazione temporanea';
$string['privacy:metadata:field:timecertifieduntil'] = 'Certificato fino al';
$string['privacy:metadata:field:timecreated'] = 'Data di creazione';
$string['privacy:metadata:field:timefrom'] = 'Data di inizio della certificazione';
$string['privacy:metadata:field:timerejected'] = 'Data del rifiuto';
$string['privacy:metadata:field:timerequested'] = 'Data della richiesta';
$string['privacy:metadata:field:timerevoked'] = 'Data di revoca della certificazione';
$string['privacy:metadata:field:timeuntil'] = 'Data di fine della certificazione';
$string['privacy:metadata:field:timewindowdue'] = 'Data limite della finestra';
$string['privacy:metadata:field:timewindowend'] = 'Data di chiusura della finestra';
$string['privacy:metadata:field:timewindowstart'] = 'Data di apertura della finestra';
$string['privacy:metadata:field:userid'] = 'ID dell\'utente';
$string['privacy:metadata:table:tool_mucertify_assignment'] = 'Tabella delle assegnazioni degli utenti';
$string['privacy:metadata:table:tool_mucertify_period'] = 'Tabella dei periodi di certificazione';
$string['privacy:metadata:table:tool_mucertify_request'] = 'Tabella delle richieste di certificazione';
$string['program1'] = 'Programma di certificazione';
$string['program2'] = 'Programma di rinnovo';
$string['recertification'] = 'Rinnovo';
$string['recertifications'] = 'Rinnovi';
$string['recertify'] = 'Rinnova automaticamente';
$string['recertifybefore'] = 'Rinnova prima della scadenza';
$string['recertifyifexpired'] = 'Se scaduta';
$string['resettype1'] = 'Reimpostazione del programma di certificazione';
$string['resettype2'] = 'Reimpostazione del programma di rinnovo';
$string['revokeddate'] = 'Data di revoca';
$string['selectcategory'] = 'Seleziona categoria';
$string['settings'] = 'Impostazioni delle certificazioni';
$string['source'] = 'Fonte';
$string['source_active_locked'] = 'La fonte non può essere disattivata finché ci sono utenti assegnati tramite essa.';
$string['source_approval'] = 'Richieste con approvazione';
$string['source_approval_active_desc'] = 'Gli utenti richiedono l\'assegnazione e i manager delle certificazioni approvano o rifiutano le richieste.';
$string['source_approval_allownew'] = 'Consenti approvazioni';
$string['source_approval_allownew_desc'] = 'Consente di aggiungere nuove fonti _richieste con approvazione_ alle certificazioni';
$string['source_approval_allowrequest'] = 'Consenti nuove richieste';
$string['source_approval_confirm'] = 'Conferma di voler richiedere l\'assegnazione alla certificazione.';
$string['source_approval_daterejected'] = 'Data del rifiuto';
$string['source_approval_daterequested'] = 'Data della richiesta';
$string['source_approval_inactive_desc'] = 'Gli utenti non possono richiedere l\'assegnazione, le richieste in attesa vengono eliminate.';
$string['source_approval_makerequest'] = 'Richiedi accesso';
$string['source_approval_notification_approval_reject_body'] = 'Gentile {$a->user_fullname},

la tua richiesta di accesso alla certificazione "{$a->certification_fullname}" è stata rifiutata.

{$a->reason}
';
$string['source_approval_notification_approval_reject_subject'] = 'Notifica di rifiuto della richiesta di certificazione';
$string['source_approval_notification_approval_request_body'] = '
L\'utente {$a->user_fullname} ha richiesto l\'accesso alla certificazione "{$a->certification_fullname}".
';
$string['source_approval_notification_approval_request_subject'] = 'Notifica di richiesta di certificazione';
$string['source_approval_rejectionreason'] = 'Motivo del rifiuto';
$string['source_approval_request'] = 'Richiesta';
$string['source_approval_requestallowed'] = 'Le richieste sono consentite';
$string['source_approval_requestapprove'] = 'Approva richiesta';
$string['source_approval_requestdelete'] = 'Elimina richiesta';
$string['source_approval_requestnotallowed'] = 'Le richieste non sono consentite';
$string['source_approval_requestpending'] = 'Richiesta di accesso in attesa';
$string['source_approval_requestreject'] = 'Rifiuta richiesta';
$string['source_approval_requestrejected'] = 'La richiesta di accesso è stata rifiutata';
$string['source_approval_requests'] = 'Richieste';
$string['source_cohort'] = 'Assegnazione automatica dei gruppi globali';
$string['source_cohort_active_desc'] = 'I membri dei gruppi globali selezionati vengono assegnati automaticamente.';
$string['source_cohort_allownew'] = 'Consenti l\'assegnazione dei gruppi globali';
$string['source_cohort_allownew_desc'] = 'Consente di aggiungere nuove fonti _assegnazione automatica dei gruppi globali_ alle certificazioni';
$string['source_cohort_cohortstoassign'] = 'Assegna gruppi globali';
$string['source_cohort_inactive_desc'] = 'I membri dei gruppi globali non vengono assegnati automaticamente, la selezione dei gruppi globali viene scartata.';
$string['source_manual'] = 'Assegnazione manuale';
$string['source_manual_active_desc'] = 'I manager delle certificazioni assegnano gli utenti uno alla volta oppure li caricano in blocco.';
$string['source_manual_assignusers'] = 'Assegna utenti';
$string['source_manual_inactive_desc'] = 'Gli utenti non possono essere assegnati manualmente.';
$string['source_manual_upload_column_ignore'] = 'Non utilizzata';
$string['source_manual_upload_column_number'] = 'Colonna {$a}';
$string['source_manual_upload_columns'] = 'Significato delle colonne';
$string['source_manual_upload_columns_headers'] = 'La prima riga contiene i nomi delle colonne';
$string['source_manual_upload_columns_info'] = 'Indicare il contenuto di ciascuna colonna. Righe lette: {$a}.';
$string['source_manual_upload_counts'] = 'Pronte per l\'assegnazione: {$a->assigned}. Saltate: {$a->skipped}. Problemi: {$a->error}.';
$string['source_manual_upload_done'] = 'Utenti assegnati: {$a->assigned}, saltati: {$a->skipped}.';
$string['source_manual_upload_error_ambiguous'] = 'Più di un utente corrisponde a "{$a}".';
$string['source_manual_upload_error_assigned'] = 'L\'utente è già assegnato.';
$string['source_manual_upload_error_columntwice'] = 'Ogni significato di colonna può essere utilizzato una sola volta.';
$string['source_manual_upload_error_columnunknown'] = 'Questo significato di colonna è sconosciuto.';
$string['source_manual_upload_error_date'] = 'Data non valida "{$a}".';
$string['source_manual_upload_error_dateinvalid'] = 'La data "{$a}" non è coerente con le altre date o con le impostazioni della certificazione.';
$string['source_manual_upload_error_duplicate'] = 'L\'utente è elencato più di una volta.';
$string['source_manual_upload_error_empty'] = 'Non sono state trovate righe utilizzabili.';
$string['source_manual_upload_error_headers'] = 'Indicare se la prima riga contiene i nomi delle colonne.';
$string['source_manual_upload_error_missing'] = 'Nessun utente corrisponde a "{$a}".';
$string['source_manual_upload_error_nodatarows'] = 'Oltre ai nomi delle colonne non sono presenti dati.';
$string['source_manual_upload_error_nouser'] = 'Una colonna deve identificare l\'utente.';
$string['source_manual_upload_error_nouservalue'] = 'La riga non identifica un utente.';
$string['source_manual_upload_error_rowsize'] = 'Tutte le righe devono contenere lo stesso numero di colonne.';
$string['source_manual_upload_failed'] = 'Non è stato assegnato nessuno, righe con problemi: {$a->error}.';
$string['source_manual_upload_more_rows'] = 'Altre righe non visualizzate: {$a}.';
$string['source_manual_upload_options'] = 'Opzioni di caricamento';
$string['source_manual_upload_refresh'] = 'Aggiorna anteprima';
$string['source_manual_upload_result_assigned'] = 'Da assegnare';
$string['source_manual_upload_result_error'] = 'Problema';
$string['source_manual_upload_result_skipped'] = 'Saltata';
$string['source_manual_upload_skip_ambiguous'] = 'Salta le righe che corrispondono a più di un utente';
$string['source_manual_upload_skip_assigned'] = 'Salta gli utenti già assegnati o elencati più di una volta';
$string['source_manual_upload_skip_info'] = 'Le righe con un problema bloccano il caricamento, a meno che non vengano saltate qui. Non viene scritto nulla finché i dati non sono stati verificati.';
$string['source_manual_upload_skip_invalid'] = 'Salta le righe con valori mancanti o date non valide';
$string['source_manual_upload_skip_missing'] = 'Salta le righe senza un utente corrispondente';
$string['source_manual_upload_source'] = 'Caricamento';
$string['source_manual_upload_source_info'] = 'Caricare un file CSV oppure incollare i dati. Gli utenti possono essere identificati tramite username, indirizzo email o codice identificativo, altre colonne possono contenere le date di apertura della finestra, la data limite della certificazione, la chiusura della finestra, la scadenza e la certificazione temporanea.';
$string['source_manual_uploadusers'] = 'Carica assegnazioni';
$string['source_selfassignment'] = 'Assegnazione spontanea';
$string['source_selfassignment_active_desc'] = 'Gli utenti si assegnano da soli alla certificazione, la chiave di accesso e il limite al numero di utenti sono facoltativi.';
$string['source_selfassignment_allownew'] = 'Consenti l\'assegnazione spontanea';
$string['source_selfassignment_allownew_desc'] = 'Consente di aggiungere nuove fonti _assegnazione spontanea_ alle certificazioni';
$string['source_selfassignment_allowsignup'] = 'Consenti nuove adesioni';
$string['source_selfassignment_assign'] = 'Aderisci';
$string['source_selfassignment_confirm'] = 'Conferma di voler essere assegnato alla certificazione.';
$string['source_selfassignment_inactive_desc'] = 'Gli utenti non possono assegnarsi da soli, le impostazioni dell\'assegnazione spontanea vengono scartate.';
$string['source_selfassignment_key'] = 'Chiave di accesso';
$string['source_selfassignment_keyrequired'] = 'La chiave di accesso è obbligatoria';
$string['source_selfassignment_maxusers'] = 'Numero massimo di utenti';
$string['source_selfassignment_maxusers_status'] = 'Utenti {$a->count}/{$a->max}';
$string['source_selfassignment_maxusersreached'] = 'È già stato raggiunto il numero massimo di utenti con assegnazione spontanea';
$string['source_selfassignment_signupallowed'] = 'Le adesioni sono consentite';
$string['source_selfassignment_signupnotallowed'] = 'Le adesioni non sono consentite';
$string['stoprecertify'] = 'Rinnovo interrotto';
$string['tabassignment'] = 'Impostazioni di assegnazione';
$string['tabgeneral'] = 'Generale';
$string['tabsettings'] = 'Impostazioni dei periodi';
$string['tabusers'] = 'Utenti';
$string['tabvisibility'] = 'Visibilità nel catalogo';
$string['tagarea_tool_mucertify_certification'] = 'Certificazioni';
$string['taskcron'] = 'Elaborazione cron delle certificazioni';
$string['untildate'] = 'Scadenza';
$string['updatecertificatetemplate'] = 'Modifica modello di certificato';
$string['updaterecertification'] = 'Modifica rinnovo';
$string['updatesource'] = 'Modifica {$a}';
$string['usercertifications'] = 'Certificazioni dell’utente';
$string['validfrom'] = 'Valida dal';
$string['windowdueafter'] = 'Data limite dopo';
$string['windowduedate'] = 'Data limite della certificazione';
$string['windowendafter'] = 'Chiusura della finestra dopo';
$string['windowenddate'] = 'Chiusura della finestra';
$string['windowstartdate'] = 'Apertura della finestra';
