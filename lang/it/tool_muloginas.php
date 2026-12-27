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
 * Strings for component 'tool_muloginas', language 'it'.
 *
 * @package    tool_muloginas
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['creatingtoken'] = 'Preparazione del token per "Login come"...';
$string['error_incognitoproblem'] = 'Errore durante l\'inizializzazione della sessione "Login come", assicurarsi che tutte le finestre di navigazione in incognito siano chiuse e riprovare.';
$string['error_invalidrequest'] = 'È stata rilevata una richiesta "Login come" non valida.';
$string['error_linkexpired'] = 'Il link "Login come" è scaduto, riprovare se necessario.';
$string['error_notincognito'] = 'Il link "Login come" non è stato aperto in una nuova finestra di navigazione in incognito.';
$string['info_heading'] = '"Login come" nel sito {$a}';
$string['loggedinas'] = 'Ora sei collegato come utente "{$a}", al termine esci oppure chiudi questa finestra.';
$string['loggedoutprev'] = 'La precedente sessione "Login come" per l\'utente "{$a}" è stata terminata.';
$string['loginas'] = 'Login come (in una nuova finestra di navigazione in incognito)';
$string['loginas_a'] = 'Login come "{$a}"';
$string['logoutinfo'] = 'La sessione "Login come" è terminata, chiudi questa finestra per continuare.';
$string['messageprovider:loginas_notification'] = 'Notifica quando qualcuno effettua il login come te';
$string['muloginas:loginas'] = 'Effettuare il login come altro utente in una finestra di navigazione in incognito';
$string['notification_body'] = '{$a->realuser} ha effettuato il login come te su {$a->site} il {$a->time}.';
$string['notification_subject'] = '{$a->realuser} ha effettuato il login come te';
$string['notifytarget'] = 'Notifica gli utenti di destinazione';
$string['notifytarget_desc'] = 'Invia una notifica agli utenti quando qualcuno effettua il login come loro in una finestra di navigazione in incognito.';
$string['pluginname'] = 'Login come in finestra di navigazione in incognito';
$string['popup_link'] = 'Fai clic con il pulsante destro del mouse su questo link e seleziona <strong>Apri link in finestra di navigazione in incognito</strong> o un\'opzione simile.';
$string['privacy:metadata'] = 'Il plugin Login come memorizza solo token di richiesta di breve durata, eliminati automaticamente entro pochi giorni';
$string['privacy:metadata:targetuserid'] = 'ID dell\'utente di destinazione';
$string['privacy:metadata:tool_muloginas_request:tableexplanation'] = 'Token delle richieste "Login come"';
$string['privacy:metadata:userid'] = 'ID dell\'utente';
$string['taskcron'] = 'Pulizia dei token "Login come"';
