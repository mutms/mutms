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
 * Strings for component 'mod_mubook', language 'it'.
 *
 * @package    mod_mubook
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['book_actions'] = 'Azioni del libro';
$string['book_print'] = 'Stampa libro';
$string['book_toc'] = 'Sommario';
$string['book_viewall'] = 'Visualizza tutti i capitoli';
$string['chapter_actions'] = 'Azioni del capitolo';
$string['chapter_actions_a'] = 'Azioni del capitolo: {$a}';
$string['chapter_create'] = 'Aggiungi capitolo';
$string['chapter_delete'] = 'Elimina capitolo';
$string['chapter_first_a'] = 'Primo capitolo: {$a}';
$string['chapter_move'] = 'Sposta capitolo';
$string['chapter_next_a'] = 'Capitolo successivo: {$a}';
$string['chapter_position'] = 'Posizione del capitolo';
$string['chapter_position_after'] = 'Dopo {$a}';
$string['chapter_position_first'] = 'Primo capitolo';
$string['chapter_previous_a'] = 'Capitolo precedente: {$a}';
$string['chapter_title'] = 'Titolo del capitolo';
$string['chapter_update'] = 'Modifica capitolo';
$string['chapters_all'] = 'Tutti i capitoli';
$string['content_actions_a'] = 'Azioni del contenuto {$a}';
$string['content_create'] = 'Aggiungi contenuto';
$string['content_create_a'] = 'Aggiungi {$a}';
$string['content_delete'] = 'Elimina contenuto';
$string['content_files'] = 'File';
$string['content_hidden'] = 'Contenuto nascosto';
$string['content_sortorder'] = 'Posizione';
$string['content_text'] = 'Testo';
$string['content_type_disclosure'] = 'Pulsante Mostra soluzione';
$string['content_type_disclosure_hide'] = 'Nascondi soluzione';
$string['content_type_disclosure_hide_custom'] = 'Etichetta personalizzata per nascondere';
$string['content_type_disclosure_printed'] = 'Soluzione';
$string['content_type_disclosure_printed_custom'] = 'Etichetta personalizzata per la stampa';
$string['content_type_disclosure_show'] = 'Mostra soluzione';
$string['content_type_disclosure_show_custom'] = 'Etichetta personalizzata per mostrare';
$string['content_type_disclosure_target'] = 'Contenuto di destinazione';
$string['content_type_disclosure_target_info'] = 'Il pulsante Mostra soluzione agisce sul contenuto successivo dello stesso capitolo.';
$string['content_type_disclosure_target_none'] = 'L\'elemento successivo non esiste, il pulsante Mostra soluzione sarà disabilitato.';
$string['content_type_html'] = 'Testo HTML';
$string['content_type_markdown'] = 'Testo Markdown';
$string['content_type_unknown'] = 'Tipo di contenuto sconosciuto';
$string['content_type_unsafehtml'] = 'HTML grezzo non sicuro';
$string['content_unavailable'] = 'Contenuto non disponibile';
$string['content_unknowntype'] = 'Il contenuto non può essere visualizzato (tipo di contenuto "{$a}" sconosciuto).';
$string['content_unsafetrusted'] = 'Contenuto non sicuro considerato attendibile';
$string['content_unsafetrusted_confirmation'] = 'Abilitare solo se si ha piena fiducia nella provenienza di questo HTML e di tutti i file associati';
$string['content_update'] = 'Modifica contenuto';
$string['content_update_a'] = 'Modifica {$a}';
$string['contentdefault'] = 'Tipo di contenuto di default';
$string['contentdefault_desc'] = 'Tipo di contenuto preselezionato quando si aggiunge contenuto a un capitolo. I tipi non sicuri non possono essere predefiniti.';
$string['event_all_chapters_viewed'] = 'Visualizzazione della pagina con tutti i capitoli';
$string['event_chapter_created'] = 'Creazione capitolo';
$string['event_chapter_deleted'] = 'Eliminazione capitolo';
$string['event_chapter_moved'] = 'Spostamento capitolo';
$string['event_chapter_updated'] = 'Aggiornamento capitolo';
$string['event_chapter_viewed'] = 'Visualizzazione della pagina del capitolo';
$string['event_content_created'] = 'Creazione contenuto';
$string['event_content_deleted'] = 'Eliminazione contenuto';
$string['event_content_updated'] = 'Aggiornamento contenuto';
$string['markdown_alert_caution'] = 'Cautela';
$string['markdown_alert_important'] = 'Importante';
$string['markdown_alert_note'] = 'Nota';
$string['markdown_alert_tip'] = 'Suggerimento';
$string['markdown_alert_warning'] = 'Attenzione';
$string['markdown_html'] = 'Elaborazione dell\'HTML in Markdown';
$string['markdown_html_allow'] = 'Consenti HTML';
$string['markdown_html_escape'] = 'Esegui l\'escape dell\'HTML';
$string['markdown_html_setting'] = 'Elaborazione di default dell\'HTML in Markdown';
$string['markdown_html_setting_desc'] = 'Selezionare l\'elaborazione di default dell\'HTML in Markdown per i nuovi libri interattivi.';
$string['markdown_html_strip'] = 'Rimuovi HTML';
$string['markdown_task_completed'] = 'Voce completata';
$string['markdown_task_notcompleted'] = 'Voce non completata';
$string['modulename'] = 'Libro interattivo';
$string['modulename_help'] = '#### Funzionalità principali
* Capitoli e sottocapitoli con indice e navigazione al capitolo precedente e successivo
* Contenuti scritti in Markdown o HTML, con formule matematiche, codice e avvisi
* Pulsanti per mostrare la soluzione e contenuti nascosti per i docenti
* Tutti i capitoli in una sola pagina, pronti per la stampa

#### Come usarlo
* Dispense, libri di testo e manuali
* Esercizi con soluzioni che gli studenti possono mostrare
* Libri scritti insieme agli studenti';
$string['modulename_link'] = 'mod/mubook/view';
$string['modulenameplural'] = 'Libri interattivi';
$string['mubook:addinstance'] = 'Aggiungere libri interattivi';
$string['mubook:editchapter'] = 'Gestire i capitoli';
$string['mubook:editcontent'] = 'Modificare i contenuti dei capitoli';
$string['mubook:usexss'] = 'Utilizzare HTML grezzo non sicuro';
$string['mubook:view'] = 'Visualizzare i contenuti del libro';
$string['mubook:viewall'] = 'Visualizzare il libro in un\'unica pagina';
$string['mubook:viewhiddencontent'] = 'Visualizzare i contenuti nascosti';
$string['nocontent'] = 'Questo libro al momento non ha contenuti.';
$string['nocontent_edit'] = 'Attiva la modalità modifica per creare i capitoli del libro.';
$string['numbering'] = 'Numerazione dei capitoli';
$string['numberingdefault'] = 'Numerazione dei capitoli di default';
$string['page-mod-mubook-viewall'] = 'Tutti i capitoli del libro in un\'unica pagina';
$string['page-mod-mubook-viewchapter'] = 'Un capitolo del libro per pagina';
$string['page-mod-mubook-x'] = 'Qualsiasi pagina del libro interattivo';
$string['pluginadministration'] = 'Gestione libro interattivo';
$string['pluginname'] = 'Libro interattivo';
$string['privacy:metadata'] = 'Il modulo Libro interattivo non memorizza dati personali.';
$string['restoreothertrustunsafe'] = 'Considera attendibili i contenuti non sicuri provenienti da altri siti';
$string['restoreothertrustunsafe_desc'] = 'Per motivi di sicurezza si sconsiglia di considerare attendibili i contenuti non sicuri dei libri ripristinati da altri siti.

Se l\'impostazione è disabilitata, ogni contenuto non sicuro ripristinato da backup di altri siti dovrà essere contrassegnato manualmente come attendibile.';
$string['subchapter'] = 'Sottocapitolo';
$string['subchapter_actions'] = 'Azioni del sottocapitolo';
$string['subchapter_actions_a'] = 'Azioni del sottocapitolo: {$a}';
$string['subchapter_create'] = 'Aggiungi sottocapitolo';
$string['subchapter_delete'] = 'Elimina sottocapitolo';
$string['subchapter_move'] = 'Sposta sottocapitolo';
$string['subchapter_position'] = 'Posizione del sottocapitolo';
$string['subchapter_position_after'] = 'Dopo {$a}';
$string['subchapter_position_first'] = 'Primo in {$a}';
$string['subchapter_title'] = 'Titolo del sottocapitolo';
$string['subchapter_update'] = 'Modifica sottocapitolo';
$string['subchapters'] = 'Sottocapitoli';
$string['subchapters_delete_a'] = 'Conferma l\'eliminazione dei sottocapitoli (numero: {$a})';
$string['subchapters_orphaned'] = 'Sottocapitoli orfani';
$string['tagarea_mubook_chapter'] = 'Capitoli dei libri interattivi';
$string['toc'] = 'Sommario';
