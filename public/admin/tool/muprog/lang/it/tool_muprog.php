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
 * Strings for component 'tool_muprog', language 'it'.
 *
 * @package    tool_muprog
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allocation'] = 'Allocazione';
$string['allocation_archive'] = 'Archivia allocazione';
$string['allocation_reset'] = 'Reimposta avanzamento nel programma';
$string['allocation_reset_updateallocation'] = 'Modifica allocazione';
$string['allocation_restore'] = 'Ripristina allocazione';
$string['allocation_update'] = 'Modifica allocazione';
$string['allocationdate'] = 'Data di allocazione';
$string['allocationend'] = 'Fine allocazione';
$string['allocationend_help'] = 'Il significato della data di fine allocazione dipende dalle fonti di allocazione abilitate. Di norma, se la data è specificata, dopo di essa non sono possibili nuove allocazioni.';
$string['allocations'] = 'Allocazioni';
$string['allocationsources'] = 'Fonti di allocazione';
$string['allocationstart'] = 'Inizio allocazione';
$string['allocationstart_help'] = 'Il significato della data di inizio allocazione dipende dalle fonti di allocazione abilitate. Di norma, se la data è specificata, le nuove allocazioni sono possibili solo dopo di essa.';
$string['appenditem'] = 'Accoda elemento';
$string['archived'] = 'Archiviato';
$string['attendance'] = 'Presenza offline';
$string['attendance_effective'] = 'Data di decorrenza';
$string['attendance_status'] = 'Stato';
$string['attendance_status_completed'] = 'Completato';
$string['attendance_status_failed'] = 'Non superato';
$string['attendance_status_noshow'] = 'Assenza';
$string['attendance_take'] = 'Rileva presenza';
$string['calendarprogramdue'] = 'Data limite del programma: {$a}';
$string['calendarprogramend'] = 'Fine del programma: {$a}';
$string['calendarprogramstart'] = 'Inizio del programma: {$a}';
$string['certificatetemplatechoose'] = 'Scegli un modello...';
$string['cohort_usage_source'] = 'Programmi: {$a}';
$string['completiondate'] = 'Data di completamento';
$string['completiondelay'] = 'Differimento del completamento';
$string['completionoverride'] = 'Sovrascrivi completamento';
$string['creategroups'] = 'Gruppi nei corsi';
$string['creategroups_help'] = 'Se l\'impostazione è abilitata, in ogni corso aggiunto al programma verrà creato un gruppo e tutti gli utenti allocati ne diventeranno membri.';
$string['credits'] = 'Crediti';
$string['credits_progress'] = 'Crediti attuali: {$a->current}/{$a->total}';
$string['credits_requiredcredits'] = 'Crediti richiesti: {$a}';
$string['customfields'] = 'Campi personalizzati dei programmi';
$string['customfields_allocation'] = 'Campi personalizzati delle allocazioni ai programmi';
$string['customfieldsettings'] = 'Impostazioni comuni dei campi personalizzati dei programmi';
$string['customfieldvisible:allocated'] = 'Utenti allocati ai programmi';
$string['customfieldvisible:allocatee'] = 'Utente allocato';
$string['customfieldvisible:everyone'] = 'Chiunque possa vedere gli altri dettagli del programma';
$string['customfieldvisible:viewcapability'] = 'Utenti con il privilegio di visualizzare i programmi';
$string['customfieldvisibleto'] = 'Il contenuto del campo è visibile a';
$string['delay_oneunit'] = 'Utilizzare una sola unità di tempo.';
$string['deleteallocation'] = 'Elimina allocazione al programma';
$string['deleteattendance'] = 'Elimina presenza offline';
$string['deletecourse'] = 'Rimuovi corso';
$string['deletecredits'] = 'Rimuovi crediti';
$string['deleteset'] = 'Elimina set di corsi';
$string['draft'] = 'Bozza';
$string['draft_cataloguenotice'] = 'I programmi in bozza non possono essere aggiunti al catalogo, è necessario prima pubblicare il programma.';
$string['draft_help'] = 'I programmi in bozza possono essere configurati come gli altri programmi, ma non è possibile allocare utenti né utilizzare il programma nel catalogo o nelle certificazioni finché non viene pubblicato. Un programma pubblicato non può tornare in bozza.';
$string['duedate'] = 'Data limite';
$string['enrolrole'] = 'Ruolo nel corso';
$string['enrolrole_desc'] = 'Selezionare il ruolo che i programmi utilizzeranno per l\'iscrizione ai corsi';
$string['errorcontentproblem'] = 'È stato rilevato un problema nella struttura dei contenuti del programma: il completamento del programma non verrà tracciato correttamente!';
$string['errorcoursemissing'] = 'Corso mancante';
$string['errorcoursesmissing'] = 'Corsi mancanti: {$a}';
$string['errordifferenttenant'] = 'Non è possibile accedere a un programma di un altro tenant';
$string['errornomyprograms'] = 'Non hai programmi allocati.';
$string['errorprogramfrozen'] = 'Il programma non può essere modificato, è bloccato da un\'operazione non terminata.';
$string['event_allocation_archived'] = 'Archiviazione dell\'allocazione dell\'utente';
$string['event_allocation_completed'] = 'Completamento del programma da parte dell\'utente';
$string['event_allocation_created'] = 'Allocazione di un utente al programma';
$string['event_allocation_deleted'] = 'Deallocazione di un utente dal programma';
$string['event_allocation_restored'] = 'Ripristino dell\'allocazione dell\'utente';
$string['event_allocation_updated'] = 'Aggiornamento dell\'allocazione dell\'utente al programma';
$string['event_allocation_viewed'] = 'Visualizzazione dell\'allocazione al programma';
$string['event_program_archived'] = 'Archiviazione programma';
$string['event_program_created'] = 'Creazione programma';
$string['event_program_deleted'] = 'Eliminazione programma';
$string['event_program_released'] = 'Pubblicazione programma';
$string['event_program_restored'] = 'Ripristino programma';
$string['event_program_updated'] = 'Aggiornamento programma';
$string['event_program_viewed'] = 'Visualizzazione programma';
$string['evidence'] = 'Altra attestazione';
$string['evidence_details'] = 'Dettagli';
$string['evidence_detailsdefault'] = 'Dettagli di default';
$string['evidencedate'] = 'Data di completamento secondo l\'attestazione';
$string['evidenceupdate'] = 'Modifica altra attestazione';
$string['evidenceupload'] = 'Carica attestazioni di completamento';
$string['evidenceupload_column_ignore'] = 'Non utilizzata';
$string['evidenceupload_column_number'] = 'Colonna {$a}';
$string['evidenceupload_columns'] = 'Significato delle colonne';
$string['evidenceupload_columns_headers'] = 'La prima riga contiene i nomi delle colonne';
$string['evidenceupload_columns_info'] = 'Indicare il contenuto di ciascuna colonna. Righe lette: {$a}.';
$string['evidenceupload_counts'] = 'Pronte per l\'aggiornamento: {$a->updated}. Saltate: {$a->skipped}. Problemi: {$a->error}.';
$string['evidenceupload_done'] = 'Attestazione di completamento aggiornata, utenti: {$a->updated}, saltati: {$a->skipped}.';
$string['evidenceupload_error_ambiguous'] = 'Più di un utente corrisponde a "{$a}".';
$string['evidenceupload_error_archived'] = 'L\'allocazione dell\'utente è archiviata.';
$string['evidenceupload_error_columntwice'] = 'Ogni significato di colonna può essere utilizzato una sola volta.';
$string['evidenceupload_error_columnunknown'] = 'Questo significato di colonna è sconosciuto.';
$string['evidenceupload_error_date'] = 'Data non valida "{$a}".';
$string['evidenceupload_error_duplicate'] = 'L\'utente è elencato più di una volta.';
$string['evidenceupload_error_empty'] = 'Non sono state trovate righe utilizzabili.';
$string['evidenceupload_error_headers'] = 'Indicare se la prima riga contiene i nomi delle colonne.';
$string['evidenceupload_error_missing'] = 'Nessun utente corrisponde a "{$a}".';
$string['evidenceupload_error_nocompletion'] = 'Una colonna deve contenere la data di completamento.';
$string['evidenceupload_error_nodatarows'] = 'Oltre ai nomi delle colonne non sono presenti dati.';
$string['evidenceupload_error_nodate'] = 'Manca la data di completamento.';
$string['evidenceupload_error_notallocated'] = 'L\'utente non è allocato.';
$string['evidenceupload_error_nouser'] = 'Una colonna deve identificare l\'utente.';
$string['evidenceupload_error_nouservalue'] = 'La riga non identifica un utente.';
$string['evidenceupload_error_rowsize'] = 'Tutte le righe devono contenere lo stesso numero di colonne.';
$string['evidenceupload_failed'] = 'Non è stato aggiornato nulla, righe con problemi: {$a->error}.';
$string['evidenceupload_more_rows'] = 'Altre righe non visualizzate: {$a}.';
$string['evidenceupload_options'] = 'Opzioni di caricamento';
$string['evidenceupload_refresh'] = 'Aggiorna anteprima';
$string['evidenceupload_result_error'] = 'Problema';
$string['evidenceupload_result_skipped'] = 'Saltata';
$string['evidenceupload_result_updated'] = 'Da aggiornare';
$string['evidenceupload_skip_ambiguous'] = 'Salta le righe che corrispondono a più di un utente';
$string['evidenceupload_skip_archived'] = 'Salta gli utenti con allocazione archiviata';
$string['evidenceupload_skip_info'] = 'Le righe con un problema bloccano il caricamento, a meno che non vengano saltate qui. Non viene scritto nulla finché i dati non sono stati verificati.';
$string['evidenceupload_skip_invalid'] = 'Salta le righe con utente mancante, date non valide o utenti elencati più di una volta';
$string['evidenceupload_skip_missing'] = 'Salta le righe senza un utente corrispondente';
$string['evidenceupload_skip_nodate'] = 'Salta le righe senza data di completamento';
$string['evidenceupload_skip_notallocated'] = 'Salta gli utenti non allocati';
$string['evidenceupload_source'] = 'Caricamento';
$string['evidenceupload_source_info'] = 'Caricare un file CSV oppure incollare i dati. Gli utenti possono essere identificati tramite username, indirizzo email o codice identificativo, una colonna deve contenere la data di completamento, un\'altra può contenere i dettagli dell\'attestazione.';
$string['export'] = 'Esporta programmi';
$string['exportfile_programs'] = 'programmi';
$string['exportformat'] = 'Formato file';
$string['exportformat_csv'] = 'CSV';
$string['exportformat_json'] = 'JSON';
$string['extdb_query_allocation'] = 'Allocazione al programma';
$string['favourite'] = 'Programma preferito';
$string['fixeddate'] = 'A una data fissa';
$string['formatter_allocationlink'] = 'Nome con link all\'allocazione';
$string['importallocationend'] = 'Fine allocazione ({$a})';
$string['importallocationstart'] = 'Inizio allocazione ({$a})';
$string['importprogramallocation'] = 'Importa impostazioni di allocazione';
$string['importprogramallocationconfirmation'] = 'Si stanno importando le impostazioni di allocazione dal programma __{$a->fullname} / {$a->idnumber} / {$a->category}__.

Selezionare tutte le impostazioni da importare.';
$string['importprogramcontent'] = 'Importa contenuto del programma';
$string['importprogramcontentconfirmation'] = 'Si sta importando il contenuto dal programma __{$a->fullname} / {$a->idnumber} / {$a->category}__.';
$string['importprogramdue'] = 'Data limite del programma ({$a})';
$string['importprogramend'] = 'Fine del programma ({$a})';
$string['importprogramstart'] = 'Inizio del programma ({$a})';
$string['importselectprogram'] = 'Seleziona programma';
$string['includesubcontexts'] = 'Includi sottocontesti';
$string['invalidallocationdates'] = 'Date di allocazione al programma non valide';
$string['invalidcompletiondate'] = 'Data di completamento del programma non valida';
$string['item'] = 'Elemento';
$string['item_create_attendance'] = 'Aggiungi presenza offline';
$string['item_create_course'] = 'Aggiungi corsi';
$string['item_create_credits'] = 'Aggiungi crediti';
$string['item_create_set'] = 'Aggiungi set di corsi';
$string['item_type'] = 'Tipo di elemento';
$string['item_update_attendance'] = 'Modifica presenza offline';
$string['itemcompletion'] = 'Completamento dell\'elemento del programma';
$string['itempoints'] = 'Punti';
$string['itemrecalculate'] = 'Ricalcola completamento dell\'elemento';
$string['management'] = 'Gestione programmi';
$string['management_index_actions'] = 'Azioni sui programmi';
$string['management_program_allocation_actions'] = 'Azioni sulle impostazioni di allocazione';
$string['management_program_general_actions'] = 'Azioni sul programma';
$string['management_program_users_actions'] = 'Azioni sugli utenti';
$string['messageprovider:allocation_notification'] = 'Notifica di allocazione al programma';
$string['messageprovider:approval_reject_notification'] = 'Notifica di rifiuto della richiesta relativa al programma';
$string['messageprovider:approval_request_notification'] = 'Notifica di richiesta di approvazione per il programma';
$string['messageprovider:cc_supervisor_notification'] = 'Copia delle notifiche dei subordinati relative ai programmi';
$string['messageprovider:completion_notification'] = 'Notifica di programma completato';
$string['messageprovider:deallocation_notification'] = 'Notifica di deallocazione dal programma';
$string['messageprovider:due_notification'] = 'Notifica di programma in ritardo';
$string['messageprovider:duesoon_notification'] = 'Notifica di data limite del programma imminente';
$string['messageprovider:endcompleted_notification'] = 'Notifica di fine del programma completato';
$string['messageprovider:endfailed_notification'] = 'Notifica di programma terminato senza completamento';
$string['messageprovider:endsoon_notification'] = 'Notifica di data di fine del programma imminente';
$string['messageprovider:endverysoon_notification'] = 'Notifica di ultimo avviso prima della fine del programma';
$string['messageprovider:reminder_notification'] = 'Notifica di promemoria settimanale del programma';
$string['messageprovider:reset_notification'] = 'Notifica di reimpostazione del programma';
$string['messageprovider:start_notification'] = 'Notifica di programma iniziato';
$string['moveafter'] = 'Sposta "{$a->item}" dopo "{$a->target}"';
$string['movebefore'] = 'Sposta "{$a->item}" prima di "{$a->target}"';
$string['moveinto'] = 'Sposta "{$a->item}" in "{$a->target}"';
$string['moveitem'] = 'Sposta elemento';
$string['moveitemcancel'] = 'Annulla spostamento';
$string['muprog:addcourse'] = 'Aggiungere corsi ai programmi';
$string['muprog:addtocertifications'] = 'Aggiungere programmi alle certificazioni';
$string['muprog:admin'] = 'Amministrazione avanzata dei programmi';
$string['muprog:allocate'] = 'Allocare utenti ai programmi';
$string['muprog:clone'] = 'Clonare contenuto e impostazioni dei programmi';
$string['muprog:configurecustomfields'] = 'Configurare i campi personalizzati dei programmi';
$string['muprog:deallocate'] = 'Deallocare utenti dai programmi';
$string['muprog:delete'] = 'Eliminare programmi';
$string['muprog:edit'] = 'Aggiungere e modificare programmi';
$string['muprog:export'] = 'Esportare programmi';
$string['muprog:manageallocation'] = 'Gestire le allocazioni degli utenti';
$string['muprog:manageevidence'] = 'Gestire altre attestazioni di completamento';
$string['muprog:reset'] = 'Reimpostare l\'avanzamento nei programmi';
$string['muprog:takeattendance'] = 'Rilevare le presenze offline';
$string['muprog:upload'] = 'Caricare programmi';
$string['muprog:view'] = 'Visualizzare la gestione dei programmi';
$string['muprog:viewuserprograms'] = 'Visualizzare i programmi di altri utenti';
$string['myprograms'] = 'I miei programmi';
$string['notification_allocation'] = 'Utente allocato';
$string['notification_allocation_body'] = 'Gentile {$a->user_fullname},

ti è stato allocato il programma "{$a->program_fullname}", la data di inizio è {$a->program_startdate}.
';
$string['notification_allocation_description'] = 'Notifica inviata agli utenti quando vengono allocati a un programma.';
$string['notification_allocation_subject'] = 'Notifica di allocazione al programma';
$string['notification_cc_supervisor_body'] = 'Gentile {$a->supervisor_fullname},

è stata inviata una notifica al seguente utente:

* {$a->subordinate_title}: {$a->user_fullname}
* Tipo di notifica: {$a->notification_name}
* Programma correlato: {$a->program_fullname}

';
$string['notification_cc_supervisor_subject'] = 'Notifica ({$a->supervisor_title}) - {$a->program_fullname}';
$string['notification_completion'] = 'Programma completato';
$string['notification_completion_body'] = 'Gentile {$a->user_fullname},

hai completato il programma "{$a->program_fullname}".
';
$string['notification_completion_description'] = 'Notifica inviata agli utenti quando completano il proprio programma.';
$string['notification_completion_subject'] = 'Programma completato';
$string['notification_deallocation'] = 'Utente deallocato';
$string['notification_deallocation_body'] = 'Gentile {$a->user_fullname},

la tua allocazione al programma "{$a->program_fullname}" è stata rimossa.
';
$string['notification_deallocation_description'] = 'Notifica inviata agli utenti quando vengono deallocati da un programma.';
$string['notification_deallocation_subject'] = 'Notifica di deallocazione dal programma';
$string['notification_due'] = 'Programma in ritardo';
$string['notification_due_body'] = 'Gentile {$a->user_fullname},

il completamento del programma "{$a->program_fullname}" era previsto entro {$a->program_duedate}.
';
$string['notification_due_description'] = 'Notifica inviata agli utenti quando il completamento del loro programma è in ritardo.';
$string['notification_due_subject'] = 'Il completamento del programma è in ritardo';
$string['notification_duesoon'] = 'Data limite del programma imminente';
$string['notification_duesoon_body'] = 'Gentile {$a->user_fullname},

il completamento del programma "{$a->program_fullname}" è previsto per {$a->program_duedate}.
';
$string['notification_duesoon_description'] = 'Notifica inviata agli utenti prima della data limite di completamento del loro programma, a meno che il programma non sia già completato. Il tempo prima della data limite è configurabile, il valore predefinito è di 3 giorni.';
$string['notification_duesoon_interval'] = 'Tempo prima della data limite';
$string['notification_duesoon_subject'] = 'Il completamento del programma è previsto a breve';
$string['notification_endcompleted'] = 'Fine del programma completato';
$string['notification_endcompleted_body'] = 'Gentile {$a->user_fullname},

il programma "{$a->program_fullname}" è terminato, lo avevi già completato in precedenza.
';
$string['notification_endcompleted_description'] = 'Notifica inviata agli utenti quando termina un programma che hanno completato.';
$string['notification_endcompleted_subject'] = 'Il programma completato è terminato';
$string['notification_endfailed'] = 'Programma terminato senza completamento';
$string['notification_endfailed_body'] = 'Gentile {$a->user_fullname},

il programma "{$a->program_fullname}" è terminato senza che tu l\'abbia completato.
';
$string['notification_endfailed_description'] = 'Notifica inviata agli utenti quando termina un programma che non hanno completato.';
$string['notification_endfailed_subject'] = 'Programma terminato senza completamento';
$string['notification_endsoon'] = 'Data di fine del programma imminente';
$string['notification_endsoon_body'] = 'Gentile {$a->user_fullname},

il programma "{$a->program_fullname}" terminerà il {$a->program_enddate}.
';
$string['notification_endsoon_description'] = 'Notifica inviata agli utenti prima della data di fine del loro programma, a meno che il programma non sia già completato. Il tempo prima della data di fine è configurabile, il valore predefinito è di 3 giorni.';
$string['notification_endsoon_interval'] = 'Tempo prima della data di fine';
$string['notification_endsoon_subject'] = 'Il programma termina a breve';
$string['notification_endverysoon'] = 'Ultimo avviso prima della fine del programma';
$string['notification_endverysoon_body'] = 'Gentile {$a->user_fullname},

**questo è l\'ultimo avviso**: il programma "{$a->program_fullname}" terminerà il {$a->program_enddate} e non lo hai ancora completato.

Completa subito il programma: dopo la data di fine non sarà più possibile farlo.
';
$string['notification_endverysoon_description'] = 'Ultimo avviso inviato agli utenti poco prima della data di fine del loro programma, a meno che il programma non sia già completato. Il tempo prima della data di fine è configurabile, il valore predefinito è di 1 giorno.';
$string['notification_endverysoon_interval'] = 'Tempo prima della data di fine';
$string['notification_endverysoon_subject'] = 'Urgente: completa il programma prima che termini';
$string['notification_reminder'] = 'Promemoria settimanale';
$string['notification_reminder_body'] = 'Gentile {$a->user_fullname},

ti ricordiamo che non hai ancora completato il programma "{$a->program_fullname}".
';
$string['notification_reminder_description'] = 'Notifica settimanale inviata agli utenti che non hanno ancora completato il programma, fino a 3 mesi dopo la data di inizio del programma.';
$string['notification_reminder_subject'] = 'Promemoria: completamento del programma in sospeso';
$string['notification_reset'] = 'Avanzamento dell\'utente reimpostato';
$string['notification_reset_body'] = 'Gentile {$a->user_fullname},

il tuo avanzamento nel programma "{$a->program_fullname}" è stato reimpostato.
';
$string['notification_reset_description'] = 'Notifica inviata agli utenti quando il loro avanzamento nel programma viene reimpostato.';
$string['notification_reset_subject'] = 'Notifica di reimpostazione del programma';
$string['notification_start'] = 'Programma iniziato';
$string['notification_start_body'] = 'Gentile {$a->user_fullname},

il programma "{$a->program_fullname}" è iniziato.
';
$string['notification_start_description'] = 'Notifica inviata agli utenti quando il loro programma è iniziato.';
$string['notification_start_subject'] = 'Programma iniziato';
$string['notificationdates'] = 'Date delle notifiche';
$string['notset'] = 'Non impostato';
$string['operation_aborted'] = 'L\'operazione è stata interrotta prima del termine.';
$string['operation_courses'] = 'Corsi creati: {$a}';
$string['operation_failed'] = 'La duplicazione di questo programma è iniziata il {$a->started} ed è fallita dopo la copia di {$a->done} corsi su {$a->total}: {$a->error} Il programma è bloccato. È possibile eliminarlo insieme ai corsi creati per esso e duplicare nuovamente il programma originale, oppure ignorare l\'operazione fallita e correggere il programma manualmente.';
$string['operation_running'] = 'La duplicazione di questo programma è in corso dal {$a->started}, corsi copiati: {$a->done} su {$a->total}. Il programma non può essere modificato fino al termine della duplicazione.';
$string['plugindisabled'] = 'Il plugin Iscrizione tramite programmi è disabilitato, i programmi non funzioneranno.

[Abilita il plugin ora]({$a->url})';
$string['pluginname'] = 'Programmi';
$string['privacy:favourites'] = 'Programmi preferiti';
$string['privacy:metadata:core_customfield'] = 'Valori dei campi personalizzati dell\'assegnazione';
$string['privacy:metadata:core_favourites'] = 'Programmi contrassegnati come preferiti';
$string['privacy:metadata:field:allocationid'] = 'ID dell\'allocazione al programma';
$string['privacy:metadata:field:archived'] = 'Indica se il record è archiviato';
$string['privacy:metadata:field:createdby'] = 'Attestazione creata da';
$string['privacy:metadata:field:datajson'] = 'Informazioni sulla richiesta';
$string['privacy:metadata:field:evidencejson'] = 'Informazioni sull\'attestazione di completamento';
$string['privacy:metadata:field:issueid'] = 'ID del certificato rilasciato';
$string['privacy:metadata:field:itemid'] = 'ID dell\'elemento';
$string['privacy:metadata:field:programid'] = 'ID del programma';
$string['privacy:metadata:field:rejectedby'] = 'Richiesta rifiutata da';
$string['privacy:metadata:field:sourcedatajson'] = 'Informazioni sulla fonte dell\'allocazione';
$string['privacy:metadata:field:sourceid'] = 'Fonte dell\'allocazione';
$string['privacy:metadata:field:status'] = 'Stato';
$string['privacy:metadata:field:takenby'] = 'Presenza rilevata da';
$string['privacy:metadata:field:timeallocated'] = 'Data di allocazione al programma';
$string['privacy:metadata:field:timecompleted'] = 'Data di completamento';
$string['privacy:metadata:field:timecreated'] = 'Data di creazione';
$string['privacy:metadata:field:timedue'] = 'Data limite';
$string['privacy:metadata:field:timeeffective'] = 'Data di decorrenza';
$string['privacy:metadata:field:timeend'] = 'Data di fine';
$string['privacy:metadata:field:timerejected'] = 'Data del rifiuto';
$string['privacy:metadata:field:timerequested'] = 'Data della richiesta';
$string['privacy:metadata:field:timestart'] = 'Data di inizio';
$string['privacy:metadata:field:timestarted'] = 'Data di avvio dell\'operazione';
$string['privacy:metadata:field:userid'] = 'ID dell\'utente';
$string['privacy:metadata:table:tool_muprog_allocation'] = 'Informazioni sulle allocazioni ai programmi';
$string['privacy:metadata:table:tool_muprog_attendance'] = 'Presenza offline';
$string['privacy:metadata:table:tool_muprog_cert_issue'] = 'Certificati rilasciati per le allocazioni ai programmi';
$string['privacy:metadata:table:tool_muprog_completion'] = 'Completamenti delle allocazioni ai programmi';
$string['privacy:metadata:table:tool_muprog_evidence'] = 'Informazioni sulle altre attestazioni di completamento';
$string['privacy:metadata:table:tool_muprog_operation'] = 'Operazioni lunghe sui programmi, come la duplicazione dei programmi, e gli utenti che le hanno avviate';
$string['privacy:metadata:table:tool_muprog_request'] = 'Informazioni sulla richiesta di allocazione';
$string['program'] = 'Programma';
$string['program_actions'] = 'Azioni sul programma';
$string['program_allocations_edit'] = 'Modifica allocazioni';
$string['program_archive'] = 'Archivia programma';
$string['program_archive_info'] = 'L\'archiviazione del programma:

* sospende le iscrizioni ai corsi del programma,
* elimina gli eventi del programma dal calendario,
* impedisce le modifiche al programma,
* e in generale nasconde il programma agli utenti normali.

L\'archiviazione è un passaggio obbligatorio prima di poter eliminare il programma.';
$string['program_create'] = 'Aggiungi programma';
$string['program_delete'] = 'Elimina programma';
$string['program_delete_info'] = 'Con l\'eliminazione del programma vengono eliminati tutti i suoi dati e gli utenti vengono disiscritti dai corsi del programma.';
$string['program_draftdefault'] = 'I nuovi programmi sono bozze';
$string['program_draftdefault_desc'] = 'Valore di default dell\'impostazione Bozza quando si aggiungono manualmente nuovi programmi.';
$string['program_move'] = 'Sposta programma';
$string['program_operation_dismiss'] = 'Ignora operazione fallita';
$string['program_operation_dismiss_info'] = 'L\'operazione non è terminata, il programma e i suoi corsi sono incompleti:

* alcuni corsi possono mancare o essere stati copiati solo in parte,
* il contenuto del programma può essere mancante.

Dopo aver ignorato l\'operazione fallita il programma potrà essere nuovamente modificato. Correggere tutto manualmente prima di pubblicare il programma.';
$string['program_release'] = 'Pubblica programma';
$string['program_release_info'] = 'La pubblicazione di un programma in bozza:

* consente l\'allocazione degli utenti tramite le fonti di allocazione abilitate,
* aggiunge ai corsi del programma i metodi di iscrizione del programma,
* consente di aggiungere il programma al catalogo e alle certificazioni.

Un programma pubblicato non può tornare in bozza.';
$string['program_restore'] = 'Ripristina programma';
$string['program_restore_info'] = 'Il ripristino del programma annulla le modifiche effettuate durante l\'archiviazione del programma.

Si raccomanda tuttavia di verificare in seguito tutte le impostazioni del programma e gli utenti allocati.';
$string['program_update'] = 'Modifica programma';
$string['programallocations'] = 'Allocazioni al programma';
$string['programautofix'] = 'Ripara automaticamente il programma';
$string['programcategory'] = 'Categoria del programma';
$string['programcompletion'] = 'Data di completamento del programma';
$string['programcompletionoverride'] = 'Sovrascrivi completamento del programma';
$string['programdue'] = 'Data limite del programma';
$string['programdue_date'] = 'Data limite';
$string['programdue_delay'] = 'Data limite dopo l\'inizio';
$string['programdue_help'] = 'La data limite del programma indica entro quando gli utenti devono completare il programma.';
$string['programend'] = 'Fine del programma';
$string['programend_date'] = 'Data di fine del programma';
$string['programend_delay'] = 'Fine dopo l\'inizio';
$string['programend_help'] = 'Gli utenti non possono accedere ai corsi del programma dopo la fine del programma.';
$string['programidnumber'] = 'Codice identificativo del programma';
$string['programimage'] = 'Immagine del programma';
$string['programinternalid'] = 'ID interno del programma';
$string['programname'] = 'Nome del programma';
$string['programprogress'] = 'Avanzamento';
$string['programs'] = 'Programmi';
$string['programsearch'] = 'Cerca programmi';
$string['programstart'] = 'Inizio del programma';
$string['programstart_allocation'] = 'Inizio subito dopo l\'allocazione';
$string['programstart_date'] = 'Data di inizio del programma';
$string['programstart_delay'] = 'Inizio ritardato dopo l\'allocazione';
$string['programstart_help'] = 'Gli utenti non possono accedere ai corsi del programma prima dell\'inizio del programma.';
$string['programstatus'] = 'Stato del programma';
$string['programstatus_archived'] = 'Archiviato';
$string['programstatus_archivedcompleted'] = 'Archiviato (completato)';
$string['programstatus_completed'] = 'Completato';
$string['programstatus_failed'] = 'Non superato';
$string['programstatus_future'] = 'Non ancora aperto';
$string['programstatus_open'] = 'Aperto';
$string['programstatus_overdue'] = 'In ritardo';
$string['programurl'] = 'URL del programma';
$string['resettype'] = 'Tipo di reimpostazione';
$string['resettype_deallocate'] = 'Solo deallocazione dal programma';
$string['resettype_full'] = 'Svuotamento completo dei corsi';
$string['resettype_none'] = 'Nessuno';
$string['resettype_standard'] = 'Svuotamento standard dei corsi';
$string['scheduling'] = 'Pianificazione';
$string['sequencetype'] = 'Tipo di completamento';
$string['sequencetype_allinanyorder'] = 'Tutti in qualsiasi ordine';
$string['sequencetype_allinorder'] = 'Tutti in ordine';
$string['sequencetype_atleast'] = 'Almeno {$a->min}';
$string['sequencetype_minpoints'] = 'Punti minimi: {$a->minpoints}';
$string['set'] = 'Set di corsi';
$string['settings'] = 'Impostazioni dei programmi';
$string['source'] = 'Fonte';
$string['source_active_locked'] = 'La fonte non può essere disattivata finché ci sono utenti allocati tramite essa.';
$string['source_approval'] = 'Richieste con approvazione';
$string['source_approval_active_desc'] = 'Gli utenti richiedono l\'allocazione e i manager dei programmi approvano o rifiutano le richieste.';
$string['source_approval_allownew'] = 'Consenti approvazioni';
$string['source_approval_allownew_desc'] = 'Consente di aggiungere ai programmi nuove fonti _richieste con approvazione_';
$string['source_approval_allowrequest'] = 'Consenti nuove richieste';
$string['source_approval_confirm'] = 'Confermare di voler richiedere l\'allocazione al programma.';
$string['source_approval_daterejected'] = 'Data del rifiuto';
$string['source_approval_daterequested'] = 'Data della richiesta';
$string['source_approval_inactive_desc'] = 'Gli utenti non possono richiedere l\'allocazione, le richieste in attesa vengono eliminate.';
$string['source_approval_makerequest'] = 'Richiedi accesso';
$string['source_approval_notification_approval_reject_body'] = 'Gentile {$a->user_fullname},

la tua richiesta di accesso al programma "{$a->program_fullname}" è stata rifiutata.

{$a->reason}
';
$string['source_approval_notification_approval_reject_subject'] = 'Notifica di rifiuto della richiesta relativa al programma';
$string['source_approval_notification_approval_request_body'] = '
L\'utente {$a->user_fullname} ha richiesto l\'accesso al programma "{$a->program_fullname}".
';
$string['source_approval_notification_approval_request_subject'] = 'Notifica di richiesta relativa al programma';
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
$string['source_cohort'] = 'Allocazione automatica dei gruppi globali';
$string['source_cohort_active_desc'] = 'I membri dei gruppi globali selezionati vengono allocati automaticamente.';
$string['source_cohort_allownew'] = 'Consenti allocazione dei gruppi globali';
$string['source_cohort_allownew_desc'] = 'Consente di aggiungere ai programmi nuove fonti _allocazione automatica dei gruppi globali_';
$string['source_cohort_cohortstoallocate'] = 'Alloca gruppi globali';
$string['source_cohort_inactive_desc'] = 'I membri dei gruppi globali non vengono allocati automaticamente, la selezione dei gruppi globali viene scartata.';
$string['source_extdb'] = 'Allocazione da database esterno';
$string['source_extdb_active_desc'] = 'Gli utenti restituiti dalla query selezionata del database esterno vengono allocati automaticamente.';
$string['source_extdb_allownew'] = 'Consenti sincronizzazione con database esterno';
$string['source_extdb_allownew_desc'] = 'La sincronizzazione con database esterno richiede la selezione di una query predefinita.
Per utilizzare questa fonte di allocazione, gli amministratori del sito devono configurare il server del database esterno e le query in _Amministrazione del sito / Server / Database esterni_.';
$string['source_extdb_archiveremoved'] = 'Archivia utenti mancanti';
$string['source_extdb_inactive_desc'] = 'Gli utenti non vengono allocati da un database esterno, la selezione della query viene scartata.';
$string['source_extdb_lastsync'] = 'Ultimo aggiornamento delle allocazioni';
$string['source_extdb_pendingsync'] = 'Aggiornamento delle allocazioni in attesa';
$string['source_extdb_sync'] = 'Elabora allocazioni';
$string['source_extdb_sync_notqueued'] = 'Impossibile richiedere l\'aggiornamento delle allocazioni';
$string['source_extdb_sync_queued'] = 'Aggiornamento delle allocazioni richiesto';
$string['source_manual'] = 'Allocazione manuale';
$string['source_manual_active_desc'] = 'I manager dei programmi allocano gli utenti uno alla volta oppure li caricano in blocco.';
$string['source_manual_allocateusers'] = 'Alloca utenti';
$string['source_manual_inactive_desc'] = 'Gli utenti non possono essere allocati manualmente.';
$string['source_manual_upload_column_ignore'] = 'Non utilizzata';
$string['source_manual_upload_column_number'] = 'Colonna {$a}';
$string['source_manual_upload_columns'] = 'Significato delle colonne';
$string['source_manual_upload_columns_headers'] = 'La prima riga contiene i nomi delle colonne';
$string['source_manual_upload_columns_info'] = 'Indicare il contenuto di ciascuna colonna. Righe lette: {$a}.';
$string['source_manual_upload_counts'] = 'Pronte per l\'allocazione: {$a->allocated}. Saltate: {$a->skipped}. Problemi: {$a->error}.';
$string['source_manual_upload_done'] = 'Utenti allocati: {$a->allocated}, saltati: {$a->skipped}.';
$string['source_manual_upload_error_allocated'] = 'L\'utente è già allocato.';
$string['source_manual_upload_error_ambiguous'] = 'Più di un utente corrisponde a "{$a}".';
$string['source_manual_upload_error_columntwice'] = 'Ogni significato di colonna può essere utilizzato una sola volta.';
$string['source_manual_upload_error_columnunknown'] = 'Questo significato di colonna è sconosciuto.';
$string['source_manual_upload_error_date'] = 'Data non valida "{$a}".';
$string['source_manual_upload_error_dates'] = 'Le date del programma non sono valide.';
$string['source_manual_upload_error_duplicate'] = 'L\'utente è elencato più di una volta.';
$string['source_manual_upload_error_empty'] = 'Non sono state trovate righe utilizzabili.';
$string['source_manual_upload_error_headers'] = 'Indicare se la prima riga contiene i nomi delle colonne.';
$string['source_manual_upload_error_missing'] = 'Nessun utente corrisponde a "{$a}".';
$string['source_manual_upload_error_nodatarows'] = 'Oltre ai nomi delle colonne non sono presenti dati.';
$string['source_manual_upload_error_nouser'] = 'Una colonna deve identificare l\'utente.';
$string['source_manual_upload_error_nouservalue'] = 'La riga non identifica un utente.';
$string['source_manual_upload_error_rowsize'] = 'Tutte le righe devono contenere lo stesso numero di colonne.';
$string['source_manual_upload_failed'] = 'Non è stato allocato nessuno, righe con problemi: {$a->error}.';
$string['source_manual_upload_more_rows'] = 'Altre righe non visualizzate: {$a}.';
$string['source_manual_upload_options'] = 'Opzioni di caricamento';
$string['source_manual_upload_refresh'] = 'Aggiorna anteprima';
$string['source_manual_upload_result_allocated'] = 'Da allocare';
$string['source_manual_upload_result_error'] = 'Problema';
$string['source_manual_upload_result_skipped'] = 'Saltata';
$string['source_manual_upload_skip_allocated'] = 'Salta gli utenti già allocati o elencati più di una volta';
$string['source_manual_upload_skip_ambiguous'] = 'Salta le righe che corrispondono a più di un utente';
$string['source_manual_upload_skip_info'] = 'Le righe con un problema bloccano il caricamento, a meno che non vengano saltate qui. Non viene scritto nulla finché i dati non sono stati verificati.';
$string['source_manual_upload_skip_invalid'] = 'Salta le righe con valori mancanti o date non valide';
$string['source_manual_upload_skip_missing'] = 'Salta le righe senza un utente corrispondente';
$string['source_manual_upload_source'] = 'Caricamento';
$string['source_manual_upload_source_info'] = 'Caricare un file CSV oppure incollare i dati. Gli utenti possono essere identificati tramite username, indirizzo email o codice identificativo, le altre colonne possono contenere le date di inizio, limite e fine del programma.';
$string['source_manual_uploadusers'] = 'Carica allocazioni';
$string['source_manual_userupload_allocated'] = 'Allocato a \'{$a}\'';
$string['source_manual_userupload_alreadyallocated'] = 'Già allocato a \'{$a}\'';
$string['source_manual_userupload_invalidprogram'] = 'Impossibile allocare a \'{$a}\'';
$string['source_mucertify'] = 'Certificazioni';
$string['source_mucertify_active_desc'] = 'Le certificazioni che utilizzano questo programma allocano automaticamente i propri utenti.';
$string['source_mucertify_allownew'] = 'Consenti allocazione tramite certificazioni';
$string['source_mucertify_allownew_desc'] = 'Consente di aggiungere ai programmi nuove fonti _certificazione_';
$string['source_mucertify_inactive_desc'] = 'Le certificazioni non possono allocare utenti a questo programma.';
$string['source_program'] = 'Programma completato';
$string['source_program_active_desc'] = 'Gli utenti che completano il programma selezionato vengono allocati automaticamente.';
$string['source_program_allownew'] = 'Consenti allocazione al completamento di un programma';
$string['source_program_allownew_desc'] = 'Consente di aggiungere ai programmi nuove fonti _completamento di un programma_';
$string['source_program_completedprogram'] = 'Programma da completare';
$string['source_program_inactive_desc'] = 'Gli utenti non vengono allocati dopo il completamento di un altro programma, la selezione del programma viene scartata.';
$string['source_selfallocation'] = 'Allocazione spontanea';
$string['source_selfallocation_active_desc'] = 'Gli utenti si allocano autonomamente al programma, la chiave di accesso e il limite al numero di utenti sono facoltativi.';
$string['source_selfallocation_allocate'] = 'Aderisci';
$string['source_selfallocation_allownew'] = 'Consenti l\'allocazione spontanea';
$string['source_selfallocation_allownew_desc'] = 'Consente di aggiungere ai programmi nuove fonti _allocazione spontanea_';
$string['source_selfallocation_allowsignup'] = 'Consenti nuove adesioni';
$string['source_selfallocation_confirm'] = 'Confermare di voler essere allocati al programma.';
$string['source_selfallocation_inactive_desc'] = 'Gli utenti non possono allocarsi autonomamente, le impostazioni di allocazione spontanea vengono scartate.';
$string['source_selfallocation_key'] = 'Chiave di accesso';
$string['source_selfallocation_keyrequired'] = 'La chiave di accesso è obbligatoria';
$string['source_selfallocation_maxusers'] = 'Numero massimo di utenti';
$string['source_selfallocation_maxusers_status'] = 'Utenti {$a->count}/{$a->max}';
$string['source_selfallocation_maxusersreached'] = 'È già stato raggiunto il numero massimo di utenti con allocazione spontanea';
$string['source_selfallocation_signupallowed'] = 'Le adesioni sono consentite';
$string['source_selfallocation_signupnotallowed'] = 'Le adesioni non sono consentite';
$string['taballocation'] = 'Impostazioni di allocazione';
$string['tabcontent'] = 'Contenuto';
$string['tabgeneral'] = 'Generale';
$string['tabusers'] = 'Utenti';
$string['tabvisibility'] = 'Visibilità nel catalogo';
$string['tagarea_tool_muprog_program'] = 'Programmi';
$string['task_extdb_cron'] = 'Cron dell\'allocazione ai programmi da database esterno';
$string['taskcertificate'] = 'Cron del rilascio dei certificati dei programmi';
$string['taskcron'] = 'Cron del plugin Programmi';
$string['unlinkeditems'] = 'Elementi non collegati';
$string['updateattendance'] = 'Modifica presenza offline';
$string['updatecourse'] = 'Modifica corso';
$string['updatecredits'] = 'Modifica crediti';
$string['updatescheduling'] = 'Modifica pianificazione';
$string['updateset'] = 'Modifica set di corsi';
$string['updatesource'] = 'Modifica {$a}';
$string['upload'] = 'Carica programmi';
$string['upload_files'] = 'File';
$string['upload_files_error'] = 'Sono attesi più file CSV, un file JSON oppure un archivio Zip';
$string['upload_invalidcount'] = 'Record non validi';
$string['upload_preview'] = 'Anteprima dei dati';
$string['upload_status'] = 'Stato';
$string['upload_status_invalid'] = 'Non valido';
$string['upload_targetcontext'] = 'Aggiungi programmi nel contesto';
$string['upload_uploadcount'] = 'Programmi da caricare';
$string['upload_usecategory'] = 'Usa la colonna categoria per i contesti';
$string['userprograms'] = 'Programmi dell’utente';
$string['userupload_completion_error'] = 'Il completamento del programma non può essere aggiornato';
$string['userupload_completion_updated'] = 'Il completamento del programma è stato aggiornato';
