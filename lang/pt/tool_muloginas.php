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
 * Strings for component 'tool_muloginas', language 'pt'.
 *
 * NOTE: This Portuguese translation was produced automatically by an AI
 * language model and has not yet been reviewed by a human translator. Corrections
 * are welcome.
 *
 * @package    tool_muloginas
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['creatingtoken'] = 'A preparar o token para "Entrar como"...';
$string['error_incognitoproblem'] = 'Erro ao iniciar a sessão "Entrar como"; certifique-se de que todas as janelas de navegação anónima estão fechadas e tente novamente.';
$string['error_invalidrequest'] = 'Foi detetado um pedido "Entrar como" inválido.';
$string['error_linkexpired'] = 'O link "Entrar como" expirou; tente novamente, se necessário.';
$string['error_notincognito'] = 'O link "Entrar como" não foi aberto numa nova janela de navegação anónima.';
$string['info_heading'] = '"Entrar como" no site {$a}';
$string['loggedinas'] = 'Está agora autenticado como o utilizador "{$a}"; quando terminar, saia ou feche esta janela.';
$string['loggedoutprev'] = 'A sessão "Entrar como" anterior do utilizador "{$a}" foi terminada.';
$string['loginas'] = 'Entrar como (através de uma nova janela de navegação anónima)';
$string['loginas_a'] = 'Entrar como "{$a}"';
$string['logoutinfo'] = 'A sessão "Entrar como" foi terminada; feche esta janela para continuar.';
$string['messageprovider:loginas_notification'] = 'Notificação quando alguém entra na sua conta através de "Entrar como"';
$string['muloginas:loginas'] = 'Entrar como através de uma janela de navegação anónima';
$string['notification_body'] = '{$a->realuser} entrou na sua conta em {$a->site} através de "Entrar como" em {$a->time}.';
$string['notification_subject'] = '{$a->realuser} entrou na sua conta através de "Entrar como"';
$string['notifytarget'] = 'Notificar os utilizadores de destino';
$string['notifytarget_desc'] = 'Enviar uma notificação aos utilizadores quando alguém entra como eles através de uma janela de navegação anónima.';
$string['pluginname'] = 'Entrar como através de uma janela de navegação anónima';
$string['popup_link'] = 'Clique com o botão direito do rato neste link e selecione <strong>Abrir link numa janela de navegação anónima</strong> ou uma opção semelhante.';
$string['privacy:metadata'] = 'O módulo Entrar como armazena apenas tokens de pedidos de curta duração, que são apagados automaticamente em poucos dias';
$string['privacy:metadata:targetuserid'] = 'ID do utilizador de destino';
$string['privacy:metadata:tool_muloginas_request:tableexplanation'] = 'Tokens de pedidos "Entrar como"';
$string['privacy:metadata:userid'] = 'ID do utilizador';
$string['taskcron'] = 'Tarefa de limpeza dos tokens "Entrar como"';
