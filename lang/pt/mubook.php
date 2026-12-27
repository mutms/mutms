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
 * Strings for component 'mod_mubook', language 'pt'.
 *
 * NOTE: This Portuguese translation was produced automatically by an AI
 * language model and has not yet been reviewed by a human translator. Corrections
 * are welcome.
 *
 * @package    mod_mubook
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['book_actions'] = 'Ações do livro';
$string['book_print'] = 'Imprimir livro';
$string['book_toc'] = 'Índice';
$string['book_viewall'] = 'Ver todos os capítulos';
$string['chapter_actions'] = 'Ações do capítulo';
$string['chapter_actions_a'] = 'Ações do capítulo: {$a}';
$string['chapter_create'] = 'Adicionar capítulo';
$string['chapter_delete'] = 'Apagar capítulo';
$string['chapter_first_a'] = 'Primeiro capítulo {$a}';
$string['chapter_move'] = 'Mover capítulo';
$string['chapter_next_a'] = 'Capítulo seguinte {$a}';
$string['chapter_position'] = 'Posição do capítulo';
$string['chapter_position_after'] = 'Depois de {$a}';
$string['chapter_position_first'] = 'Primeiro capítulo';
$string['chapter_previous_a'] = 'Capítulo anterior {$a}';
$string['chapter_title'] = 'Título do capítulo';
$string['chapter_update'] = 'Editar capítulo';
$string['chapters_all'] = 'Todos os capítulos';
$string['content_actions_a'] = 'Ações do conteúdo {$a}';
$string['content_create'] = 'Adicionar conteúdo';
$string['content_create_a'] = 'Adicionar {$a}';
$string['content_delete'] = 'Apagar conteúdo';
$string['content_files'] = 'Ficheiros';
$string['content_hidden'] = 'Conteúdo oculto';
$string['content_sortorder'] = 'Posição';
$string['content_text'] = 'Texto';
$string['content_type_disclosure'] = 'Botão Mostrar solução';
$string['content_type_disclosure_hide'] = 'Ocultar solução';
$string['content_type_disclosure_hide_custom'] = 'Texto personalizado para ocultar';
$string['content_type_disclosure_printed'] = 'Solução';
$string['content_type_disclosure_printed_custom'] = 'Texto personalizado para a impressão';
$string['content_type_disclosure_show'] = 'Mostrar solução';
$string['content_type_disclosure_show_custom'] = 'Texto personalizado para mostrar';
$string['content_type_disclosure_target'] = 'Conteúdo de destino';
$string['content_type_disclosure_target_info'] = 'O botão Mostrar solução aplica-se ao conteúdo seguinte do mesmo capítulo.';
$string['content_type_disclosure_target_none'] = 'O elemento seguinte não existe; o botão Mostrar solução será desativado.';
$string['content_type_html'] = 'Texto HTML';
$string['content_type_markdown'] = 'Texto Markdown';
$string['content_type_unknown'] = 'Tipo de conteúdo desconhecido';
$string['content_type_unsafehtml'] = 'HTML em bruto não seguro';
$string['content_unavailable'] = 'Conteúdo indisponível';
$string['content_unknowntype'] = 'O conteúdo não pode ser apresentado (tipo de conteúdo desconhecido "{$a}").';
$string['content_unsafetrusted'] = 'Conteúdo não seguro de confiança';
$string['content_unsafetrusted_confirmation'] = 'Ative apenas se confiar totalmente na origem deste HTML e de todos os ficheiros associados';
$string['content_update'] = 'Editar conteúdo';
$string['content_update_a'] = 'Editar {$a}';
$string['contentdefault'] = 'Tipo de conteúdo predefinido';
$string['contentdefault_desc'] = 'Tipo de conteúdo pré-selecionado ao adicionar conteúdo a um capítulo. Os tipos não seguros não podem ser o predefinido.';
$string['event_all_chapters_viewed'] = 'Página de todos os capítulos visualizada';
$string['event_chapter_created'] = 'Capítulo criado';
$string['event_chapter_deleted'] = 'Capítulo apagado';
$string['event_chapter_moved'] = 'Capítulo movido';
$string['event_chapter_updated'] = 'Capítulo atualizado';
$string['event_chapter_viewed'] = 'Página do capítulo visualizada';
$string['event_content_created'] = 'Conteúdo criado';
$string['event_content_deleted'] = 'Conteúdo apagado';
$string['event_content_updated'] = 'Conteúdo atualizado';
$string['markdown_alert_caution'] = 'Cuidado';
$string['markdown_alert_important'] = 'Importante';
$string['markdown_alert_note'] = 'Nota';
$string['markdown_alert_tip'] = 'Dica';
$string['markdown_alert_warning'] = 'Aviso';
$string['markdown_html'] = 'Processamento de HTML em Markdown';
$string['markdown_html_allow'] = 'Permitir HTML';
$string['markdown_html_escape'] = 'Escapar HTML';
$string['markdown_html_setting'] = 'Processamento predefinido de HTML em Markdown';
$string['markdown_html_setting_desc'] = 'Selecione o processamento predefinido de HTML em Markdown para os novos livros interativos.';
$string['markdown_html_strip'] = 'Remover HTML';
$string['markdown_task_completed'] = 'Tarefa concluída';
$string['markdown_task_notcompleted'] = 'Tarefa não concluída';
$string['modulename'] = 'Livro interativo';
$string['modulename_help'] = '#### Principais funcionalidades
* Capítulos e subcapítulos com índice e navegação para o anterior e o seguinte
* Conteúdo escrito em Markdown ou HTML, com fórmulas matemáticas, código e avisos
* Botões para mostrar a solução e conteúdo oculto para os professores
* Todos os capítulos numa só página, prontos para imprimir

#### Formas de utilização
* Apontamentos do curso, manuais e guias
* Exercícios com soluções que os alunos podem mostrar
* Livros escritos em conjunto com os alunos';
$string['modulename_link'] = 'mod/mubook/view';
$string['modulenameplural'] = 'Livros interativos';
$string['mubook:addinstance'] = 'Adicionar um novo livro interativo';
$string['mubook:editchapter'] = 'Gerir capítulos';
$string['mubook:editcontent'] = 'Editar o conteúdo dos capítulos';
$string['mubook:usexss'] = 'Utilizar HTML em bruto não seguro';
$string['mubook:view'] = 'Ver o conteúdo do livro';
$string['mubook:viewall'] = 'Ver o livro numa única página';
$string['mubook:viewhiddencontent'] = 'Ver conteúdo oculto';
$string['nocontent'] = 'Ainda não foi adicionado nenhum conteúdo a este livro.';
$string['nocontent_edit'] = 'Ative o modo de edição para criar capítulos do livro.';
$string['numbering'] = 'Numeração dos capítulos';
$string['numberingdefault'] = 'Numeração predefinida dos capítulos';
$string['page-mod-mubook-viewall'] = 'Todos os capítulos do livro numa página';
$string['page-mod-mubook-viewchapter'] = 'Um capítulo do livro por página';
$string['page-mod-mubook-x'] = 'Qualquer página do livro interativo';
$string['pluginadministration'] = 'Administração do livro interativo';
$string['pluginname'] = 'Livro interativo';
$string['privacy:metadata'] = 'O módulo Livro interativo não armazena quaisquer dados pessoais.';
$string['restoreothertrustunsafe'] = 'Confiar em conteúdo não seguro de outros sites';
$string['restoreothertrustunsafe_desc'] = 'Por motivos de segurança, não é recomendável confiar em conteúdos de livros não seguros restaurados a partir de outros sites.

Se esta opção estiver desativada, cada instância de conteúdo não seguro restaurada a partir de cópias de segurança de outros sites terá de ser marcada manualmente como de confiança.';
$string['subchapter'] = 'Subcapítulo';
$string['subchapter_actions'] = 'Ações do subcapítulo';
$string['subchapter_actions_a'] = 'Ações do subcapítulo: {$a}';
$string['subchapter_create'] = 'Adicionar subcapítulo';
$string['subchapter_delete'] = 'Apagar subcapítulo';
$string['subchapter_move'] = 'Mover subcapítulo';
$string['subchapter_position'] = 'Posição do subcapítulo';
$string['subchapter_position_after'] = 'Depois de {$a}';
$string['subchapter_position_first'] = 'Primeiro em {$a}';
$string['subchapter_title'] = 'Título do subcapítulo';
$string['subchapter_update'] = 'Editar subcapítulo';
$string['subchapters'] = 'Subcapítulos';
$string['subchapters_delete_a'] = 'Confirmar que pretende apagar os subcapítulos (número de subcapítulos: {$a})';
$string['subchapters_orphaned'] = 'Subcapítulos órfãos';
$string['tagarea_mubook_chapter'] = 'Capítulos de livros interativos';
$string['toc'] = 'Índice';
