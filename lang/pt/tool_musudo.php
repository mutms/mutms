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
 * Strings for component 'tool_musudo', language 'pt'.
 *
 * NOTE: This Portuguese translation was produced automatically by an AI
 * language model and has not yet been reviewed by a human translator. Corrections
 * are welcome.
 *
 * @package    tool_musudo
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['contextid'] = 'ID do contexto';
$string['error_mfadisabled'] = 'É necessária MFA, mas o plugin MFA está desativado; contacte o administrador.';
$string['error_sudo_start'] = 'Não foi possível iniciar a sessão privilegiada.';
$string['event_sudo_ended'] = 'Sessão privilegiada terminada';
$string['event_sudo_started'] = 'Sessão privilegiada iniciada';
$string['event_sudoer_created'] = 'Utilizador privilegiado adicionado';
$string['event_sudoer_deleted'] = 'Utilizador privilegiado removido';
$string['event_sudoer_updated'] = 'Utilizador privilegiado atualizado';
$string['maxduration'] = 'Duração máxima da sessão privilegiada';
$string['maxduration_desc'] = 'As sessões privilegiadas terminam automaticamente após este tempo, as alterações aplicam-se também às sessões ativas. Zero significa sem limite.';
$string['mfarequired'] = 'MFA obrigatória';
$string['musudo:view'] = 'Ver utilizadores privilegiados';
$string['pluginname'] = 'Sessões privilegiadas (ou sudo)';
$string['privacy:metadata:tool_musudo_sudoer:mfarequired'] = 'MFA obrigatória';
$string['privacy:metadata:tool_musudo_sudoer:note'] = 'Nota';
$string['privacy:metadata:tool_musudo_sudoer:privilegesjson'] = 'Privilégios em JSON';
$string['privacy:metadata:tool_musudo_sudoer:tableexplanation'] = 'Lista de utilizadores privilegiados';
$string['privacy:metadata:tool_musudo_sudoer:timecreated'] = 'Data de criação';
$string['privacy:metadata:tool_musudo_sudoer:userid'] = 'Utilizador privilegiado';
$string['privilege_delete'] = 'Apagar privilégio {no}';
$string['privilege_details'] = '{$a->role} em {$a->context}';
$string['privilege_heading'] = 'Privilégio {no}';
$string['privilege_more'] = 'Adicionar privilégio';
$string['privileges'] = 'Privilégios';
$string['settings'] = 'Definições das sessões privilegiadas';
$string['sudo_end'] = 'Terminar sessão privilegiada';
$string['sudo_end_expiry'] = 'Terminar sessão privilegiada (termina às {$a})';
$string['sudo_ended'] = 'A sessão privilegiada terminou.';
$string['sudo_ended_expired'] = 'A sessão privilegiada terminou porque atingiu a duração máxima, inicie-a novamente se necessário.';
$string['sudo_ended_mfa'] = 'A sessão privilegiada terminou porque agora requer verificação MFA, inicie-a novamente se necessário.';
$string['sudo_ended_removed'] = 'A sessão privilegiada terminou porque os seus privilégios foram removidos.';
$string['sudo_ended_switched'] = 'A sessão privilegiada terminou porque mudou de papel num contexto privilegiado.';
$string['sudo_expiry'] = 'Termina automaticamente às {$a}.';
$string['sudo_maxduration'] = 'A sessão privilegiada termina automaticamente após {$a}.';
$string['sudo_start'] = 'Iniciar sessão privilegiada';
$string['sudo_started'] = 'A sessão privilegiada foi iniciada.';
$string['sudoer'] = 'Utilizador privilegiado';
$string['sudoer_create'] = 'Adicionar utilizador privilegiado';
$string['sudoer_delete'] = 'Remover utilizador privilegiado';
$string['sudoer_note'] = 'Nota';
$string['sudoer_update'] = 'Editar utilizador privilegiado';
$string['sudoers'] = 'Utilizadores privilegiados';
$string['tenant'] = 'Inquilino';
$string['warning_mfadisabled'] = 'Alguns utilizadores privilegiados requerem MFA, mas o <a href="{$a}">plugin MFA</a> está desativado. Não podem iniciar sessões privilegiadas.';
