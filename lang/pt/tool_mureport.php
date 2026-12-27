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
 * Strings for component 'tool_mureport', language 'pt'.
 *
 * NOTE: This Portuguese translation was produced automatically by an AI
 * language model and has not yet been reviewed by a human translator. Corrections
 * are welcome.
 *
 * @package    tool_mureport
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['allcustomfields'] = 'Todos os campos personalizados';
$string['allprofilefields'] = 'Todos os campos do perfil';
$string['bulknopermission'] = 'Não pode alterar esta conta de utilizador';
$string['bulksuspended'] = 'Número de contas de utilizador suspensas: {$a}';
$string['bulksuspendusers'] = 'Suspender contas de utilizador';
$string['bulkunsuspended'] = 'Número de contas de utilizador ativadas: {$a}';
$string['bulkunsuspendusers'] = 'Ativar contas de utilizador';
$string['cellhidden'] = 'Oculto';
$string['entity_mutask'] = 'Tarefa avançada';
$string['entity_mutaskentry'] = 'Entrada da fila de tarefas avançadas';
$string['entity_report'] = 'Relatório';
$string['entity_user'] = 'Utilizador';
$string['entityid'] = 'ID de {$a}';
$string['error_exportfile'] = 'Não foi possível criar o ficheiro de exportação';
$string['error_exportnotallowed'] = 'A exportação não é permitida neste relatório';
$string['error_exportrows'] = 'Demasiadas linhas para exportar, uma folha pode conter no máximo {$a} linhas';
$string['error_exportrowsformat'] = 'Demasiadas linhas para exportar neste formato, são permitidas no máximo {$a} linhas, utilize antes um formato de folha de cálculo';
$string['error_reportchanged'] = 'O relatório foi alterado por outra pessoa, recarregue a página e tente novamente';
$string['error_reportnotavailable'] = 'Este relatório não está disponível neste site';
$string['export_csv'] = 'CSV';
$string['export_html'] = 'Tabela HTML (.html)';
$string['export_ods'] = 'Folha de cálculo OpenDocument (.ods)';
$string['export_pdf'] = 'Documento PDF (.pdf)';
$string['export_sheet'] = 'Folha';
$string['export_xlsx'] = 'Folha de cálculo Excel (.xlsx)';
$string['formatter_date'] = 'Data';
$string['formatter_datetime'] = 'Data e hora';
$string['formatter_format'] = 'Formato de data';
$string['formatter_fullname'] = 'Nome';
$string['formatter_link'] = 'Nome com ligação';
$string['formatter_picturelink'] = 'Imagem e nome';
$string['formatter_picturelinkstatus'] = 'Imagem, nome e estado';
$string['identityfields'] = 'Campos de identidade do utilizador';
$string['mureport:manageownfilters'] = 'Gerir os próprios filtros guardados';
$string['mureport:managesystemreports'] = 'Gerir relatórios do sistema';
$string['mutask_claim'] = 'Reserva';
$string['mutask_classname'] = 'Classe da tarefa';
$string['mutask_data'] = 'Dados';
$string['mutask_debug'] = 'Informações de depuração';
$string['mutask_duration'] = 'Duração';
$string['mutask_entryid'] = 'ID da entrada da fila';
$string['mutask_error'] = 'Erro';
$string['mutask_id'] = 'ID da tarefa';
$string['mutask_idempotent'] = 'Idempotente';
$string['mutask_itemid'] = 'ID do item';
$string['mutask_status_executed'] = 'Executada';
$string['mutask_status_failed'] = 'Falhou';
$string['mutask_status_queued'] = 'Na fila';
$string['mutask_status_running'] = 'Em execução';
$string['mutask_status_skipped'] = 'Ignorada';
$string['mutask_subitemid'] = 'ID do subitem';
$string['mutask_timeclaimexpires'] = 'Expiração da reserva';
$string['mutask_timecreated'] = 'Hora de entrada na fila';
$string['mutask_timedequeued'] = 'Hora de saída da fila';
$string['mutask_timeeffective'] = 'Efetiva a partir de';
$string['mutask_timestarted'] = 'Hora de início';
$string['mutask_timetoignore'] = 'Ignorar após';
$string['mutask_usercreated'] = 'Colocada na fila por';
$string['pluginname'] = 'Construtor avançado de relatórios';
$string['privacy:metadata:field:filtersjson'] = 'Valores de filtros guardados';
$string['privacy:metadata:field:name'] = 'Nome dos filtros guardados';
$string['privacy:metadata:field:timecreated'] = 'Data e hora de criação';
$string['privacy:metadata:field:timemodified'] = 'Data e hora de modificação';
$string['privacy:metadata:field:userid'] = 'Utilizador';
$string['privacy:metadata:preference:pagesize'] = 'Número de linhas por página em todos os relatórios';
$string['privacy:metadata:table:tool_mureport_saved_filter'] = 'Filtros guardados dos utilizadores de relatórios';
$string['privacy:report'] = 'Relatório {$a}';
$string['report_addcolumn'] = 'Adicionar coluna';
$string['report_checkcell'] = 'Verificar visibilidade das células';
$string['report_checkcolumn'] = 'Verificar acesso à coluna';
$string['report_checkfilter'] = 'Verificar acesso ao filtro';
$string['report_classname'] = 'Classe';
$string['report_column'] = 'Coluna';
$string['report_columns'] = 'Colunas';
$string['report_configure'] = 'Configurar';
$string['report_configured'] = 'Configurado';
$string['report_configureheading'] = 'Configurar: {$a}';
$string['report_customtitle'] = 'Título personalizado';
$string['report_customtitle_help'] = 'Deixe vazio para utilizar o título original. {$a->title} é substituído pelo título original, por exemplo "RH: {$a->title}" mostra "RH: Departamento". Aplica-se a cada coluna ou filtro de grupos como Todos os campos do perfil.';
$string['report_defaultsused'] = 'São utilizados os valores predefinidos do código, a primeira alteração copia-os.';
$string['report_entity'] = 'Entidade';
$string['report_filter'] = 'Filtro';
$string['report_filters'] = 'Filtros';
$string['report_formatter'] = 'Apresentação';
$string['report_id'] = 'ID do relatório';
$string['report_multisearch'] = 'Utilizar na pesquisa múltipla';
$string['report_mutaskqueue'] = 'Fila de tarefas avançadas';
$string['report_offered'] = 'Disponibilizado';
$string['report_onlyoffered'] = 'Mostrar apenas os disponibilizados';
$string['report_preset'] = 'Pré-configurado';
$string['report_presetvalue'] = 'Valor pré-configurado';
$string['report_reports'] = 'Relatórios do sistema';
$string['report_reset'] = 'Repor predefinições';
$string['report_resetcolumn'] = 'Repor colunas';
$string['report_resetcolumnconfirm'] = 'As colunas deste relatório serão repostas com os valores predefinidos do código.';
$string['report_resetconfirm'] = 'As colunas, os filtros e as configurações deste relatório serão repostos com os valores predefinidos do código.';
$string['report_resetfilter'] = 'Repor filtros';
$string['report_resetfilterconfirm'] = 'Os filtros deste relatório serão repostos com os valores predefinidos do código.';
$string['report_resetsetting'] = 'Repor configurações';
$string['report_resetsettingconfirm'] = 'As configurações deste relatório serão repostas com os valores predefinidos do código.';
$string['report_revision'] = 'Revisão';
$string['report_selector'] = 'Seletor';
$string['report_setting_export'] = 'Permitir exportação';
$string['report_setting_multisearch'] = 'Pesquisa múltipla';
$string['report_setting_multisearchlabel'] = 'Rótulo da pesquisa múltipla';
$string['report_settingdefault'] = 'Predefinido ({$a})';
$string['report_settings'] = 'Configurações';
$string['report_showtitle'] = 'Mostrar título';
$string['report_systemreport'] = 'Relatório do sistema';
$string['report_title'] = 'Relatório';
$string['report_unknownselector'] = 'Desconhecido: {$a}';
$string['searchmutasks'] = 'Pesquisar tarefas';
$string['searchreports'] = 'Pesquisar relatórios';
$string['searchusers'] = 'Pesquisar utilizadores';
$string['sortfirstname'] = 'Nome, apelido';
$string['sortlastname'] = 'Apelido, nome';
$string['ui_actions'] = 'Ações';
$string['ui_bulkactions'] = 'Operações em massa';
$string['ui_bulkcancel'] = 'Cancelar seleção';
$string['ui_bulkmaximum'] = '(máximo)';
$string['ui_bulknotshown'] = '(não visíveis: {$a})';
$string['ui_bulkselected'] = 'Selecionados para operações em massa: {$a}';
$string['ui_bulkselectpage'] = 'Selecionar tudo nesta página';
$string['ui_bulkselectrow'] = 'Selecionar linha';
$string['ui_checkoff'] = 'A verificação de privacidade está desativada';
$string['ui_configure'] = 'Configurar relatório';
$string['ui_configureall'] = 'Configurar relatório para todos os utilizadores';
$string['ui_configurepage'] = 'Abrir página de configuração';
$string['ui_count'] = 'Número de linhas: {$a}';
$string['ui_customtitlehint'] = '{$a->title} é substituído pelo título original';
$string['ui_dateafter'] = 'depois de {$a}';
$string['ui_datebefore'] = 'antes de {$a}';
$string['ui_datethismonth'] = 'Este mês';
$string['ui_datethisweek'] = 'Esta semana';
$string['ui_datethisyear'] = 'Este ano';
$string['ui_datetoday'] = 'Hoje';
$string['ui_debugsql'] = 'Mostrar SQL do relatório';
$string['ui_deleteconfirm'] = 'Apagar "{$a}"?';
$string['ui_error'] = 'Não foi possível carregar o relatório';
$string['ui_export'] = 'Exportar';
$string['ui_exporterror'] = 'A exportação falhou';
$string['ui_filteradd'] = 'Filtro';
$string['ui_filterafter'] = 'Depois de';
$string['ui_filterany'] = 'Qualquer';
$string['ui_filterbefore'] = 'Antes de';
$string['ui_filterfrom'] = 'De';
$string['ui_filtergroup'] = '{$a->entity} · {$a->category}';
$string['ui_filterremove'] = 'Remover filtro';
$string['ui_filters'] = 'Filtros';
$string['ui_filtersadd'] = 'Adicionar filtro';
$string['ui_filtersall'] = 'Todos os filtros…';
$string['ui_filterscurrent'] = 'Filtros atuais';
$string['ui_filtersearch'] = 'Procurar filtro';
$string['ui_filtersnone'] = 'Sem filtros';
$string['ui_filterto'] = 'Até';
$string['ui_loading'] = 'A carregar...';
$string['ui_moveleft'] = 'Mover para a esquerda';
$string['ui_moveright'] = 'Mover para a direita';
$string['ui_multisearchused'] = 'Utilizado na pesquisa múltipla';
$string['ui_next'] = 'Página seguinte';
$string['ui_noresults'] = 'Não existe informação para apresentar';
$string['ui_optionsearch'] = 'Procurar opção';
$string['ui_page'] = 'Página {$a}';
$string['ui_pages'] = 'Páginas';
$string['ui_pagesize'] = 'Linhas por página';
$string['ui_pagesizedefault'] = 'Predefinição do relatório ({$a})';
$string['ui_pagesizedesc'] = 'Aplica-se a todos os relatórios que disponibilizam este número de linhas.';
$string['ui_panel'] = 'Configurações do relatório';
$string['ui_performance'] = 'Consulta {$a->query} ms, formatação {$a->format} ms, leituras da base de dados: {$a->reads}, {$a->memory} MB';
$string['ui_picker'] = 'Escolher valores';
$string['ui_pickeraddselected'] = 'Adicionar selecionados ({$a})';
$string['ui_pickerfound'] = 'Encontrados: {$a}';
$string['ui_pickeroverflow'] = 'Apenas são disponibilizados os primeiros {$a} valores do relatório.';
$string['ui_pickerselect'] = 'Selecionar';
$string['ui_pickerselectrow'] = 'Selecionar';
$string['ui_preferences'] = 'Preferências dos relatórios';
$string['ui_previous'] = 'Página anterior';
$string['ui_qualifiedtitle'] = '{$a->entity}: {$a->title}';
$string['ui_range'] = '{$a->from}–{$a->to} de {$a->total}';
$string['ui_reloadreport'] = 'Recarregar o relatório após cada alteração';
$string['ui_reporttools'] = 'Ferramentas do relatório';
$string['ui_reset'] = 'Repor';
$string['ui_savedfilterbroken'] = 'Os valores guardados estão danificados';
$string['ui_savedfilterdelete'] = 'Apagar filtros guardados';
$string['ui_savedfiltermissing'] = 'Não disponível neste relatório: {$a}';
$string['ui_savedfiltername'] = 'Nome dos filtros guardados';
$string['ui_savedfilternone'] = 'Ainda não existem filtros guardados';
$string['ui_savedfilterpreset'] = 'Filtros pré-configurados';
$string['ui_savedfilterproblems'] = 'Alguns valores guardados não podem ser utilizados neste relatório';
$string['ui_savedfilters'] = 'Filtros guardados';
$string['ui_savedfiltersave'] = 'Guardar filtros atuais…';
$string['ui_savedfilterupdate'] = 'Atualizar com os filtros atuais';
$string['ui_savedfilterupdateconfirm'] = 'Substituir os valores guardados de "{$a}" pelos filtros atuais? Os valores anteriores serão perdidos.';
$string['ui_search'] = 'Pesquisar';
$string['ui_searchclear'] = 'Limpar pesquisa';
$string['ui_sortascending'] = 'Ascendente';
$string['ui_sortby'] = 'Ordenar por';
$string['ui_sortdescending'] = 'Descendente';
$string['ui_unknownitem'] = 'Coluna ou filtro desconhecido, não é mostrado no relatório';
$string['useraccount'] = 'Conta';
$string['userid'] = 'ID do utilizador';
$string['userorder'] = 'Ordem predefinida dos utilizadores';
$string['userorder_desc'] = 'Ordenação predefinida dos nomes de utilizadores nos relatórios, os utilizadores podem escolher a outra ordem em cada relatório.';
$string['userperson'] = 'Pessoa';
