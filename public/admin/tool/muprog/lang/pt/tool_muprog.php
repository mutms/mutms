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
 * Strings for component 'tool_muprog', language 'pt'.
 *
 * NOTE: This Portuguese translation was produced automatically by an AI
 * language model and has not yet been reviewed by a human translator. Corrections
 * are welcome.
 *
 * @package    tool_muprog
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allocation'] = 'Alocação';
$string['allocation_archive'] = 'Arquivar alocação';
$string['allocation_reset'] = 'Reiniciar progresso no programa';
$string['allocation_reset_updateallocation'] = 'Editar alocação';
$string['allocation_restore'] = 'Restaurar alocação';
$string['allocation_update'] = 'Editar alocação';
$string['allocationdate'] = 'Data de alocação';
$string['allocationend'] = 'Fim da alocação';
$string['allocationend_help'] = 'O significado da data de fim da alocação depende das fontes de alocação ativas. Normalmente, se esta data for indicada, não são possíveis novas alocações depois dela.';
$string['allocations'] = 'Alocações';
$string['allocationsources'] = 'Fontes de alocação';
$string['allocationstart'] = 'Início da alocação';
$string['allocationstart_help'] = 'O significado da data de início da alocação depende das fontes de alocação ativas. Normalmente, se esta data for indicada, só são possíveis novas alocações depois dela.';
$string['appenditem'] = 'Acrescentar elemento';
$string['archived'] = 'Arquivado';
$string['attendance'] = 'Assiduidade presencial';
$string['attendance_effective'] = 'Data efetiva';
$string['attendance_status'] = 'Estado';
$string['attendance_status_completed'] = 'Concluído';
$string['attendance_status_failed'] = 'Reprovado';
$string['attendance_status_noshow'] = 'Não compareceu';
$string['attendance_take'] = 'Registar assiduidade';
$string['calendarprogramdue'] = 'Data limite: {$a}';
$string['calendarprogramend'] = 'Fim: {$a}';
$string['calendarprogramstart'] = 'Início: {$a}';
$string['certificatetemplatechoose'] = 'Escolher um modelo...';
$string['cohort_usage_source'] = 'Programas: {$a}';
$string['completiondate'] = 'Data de conclusão';
$string['completiondelay'] = 'Adiamento da conclusão';
$string['completionoverride'] = 'Sobrepor conclusão';
$string['creategroups'] = 'Grupos das disciplinas';
$string['creategroups_help'] = 'Se esta opção estiver ativa, será criado um grupo em cada disciplina adicionada ao programa e todos os utilizadores alocados serão adicionados como membros do grupo.';
$string['credits'] = 'Créditos';
$string['credits_progress'] = 'Créditos atuais: {$a->current}/{$a->total}';
$string['credits_requiredcredits'] = 'Créditos necessários: {$a}';
$string['customfields'] = 'Campos personalizados de programas';
$string['customfields_allocation'] = 'Campos personalizados de alocações a programas';
$string['customfieldsettings'] = 'Configurações comuns dos campos personalizados de programas';
$string['customfieldvisible:allocated'] = 'Utilizadores alocados a programas';
$string['customfieldvisible:allocatee'] = 'Utilizador alocado';
$string['customfieldvisible:everyone'] = 'Todos os que podem ver os restantes detalhes do programa';
$string['customfieldvisible:viewcapability'] = 'Utilizadores com permissão para ver programas';
$string['customfieldvisibleto'] = 'O conteúdo do campo é visível para';
$string['delay_oneunit'] = 'Utilize apenas uma unidade de tempo.';
$string['deleteallocation'] = 'Apagar alocação ao programa';
$string['deleteattendance'] = 'Apagar assiduidade presencial';
$string['deletecourse'] = 'Remover disciplina';
$string['deletecredits'] = 'Remover créditos';
$string['deleteset'] = 'Apagar conjunto';
$string['draft'] = 'Rascunho';
$string['draft_cataloguenotice'] = 'Os programas em rascunho não podem ser adicionados ao catálogo, lance primeiro o programa.';
$string['draft_help'] = 'Os programas em rascunho podem ser configurados da mesma forma que os outros programas, mas não é possível alocar utilizadores nem utilizar o programa no catálogo ou em certificações até que seja lançado. Um programa lançado não pode voltar a rascunho.';
$string['duedate'] = 'Data limite';
$string['enrolrole'] = 'Papel na disciplina';
$string['enrolrole_desc'] = 'Selecione o papel que será utilizado pelos programas na inscrição em disciplinas';
$string['errorcontentproblem'] = 'Foi detetado um problema na estrutura do conteúdo do programa, a conclusão do programa não será acompanhada corretamente!';
$string['errorcoursemissing'] = 'A disciplina não existe';
$string['errorcoursesmissing'] = 'Disciplinas em falta: {$a}';
$string['errordifferenttenant'] = 'Não é possível aceder a um programa de outro inquilino';
$string['errornomyprograms'] = 'Não está alocado a nenhum programa.';
$string['errorprogramfrozen'] = 'O programa não pode ser modificado, está bloqueado por uma operação não concluída.';
$string['event_allocation_archived'] = 'Alocação do utilizador arquivada';
$string['event_allocation_completed'] = 'Utilizador concluiu o programa';
$string['event_allocation_created'] = 'Utilizador alocado ao programa';
$string['event_allocation_deleted'] = 'Utilizador desalocado do programa';
$string['event_allocation_restored'] = 'Alocação do utilizador restaurada';
$string['event_allocation_updated'] = 'Alocação do utilizador ao programa atualizada';
$string['event_allocation_viewed'] = 'Alocação ao programa visualizada';
$string['event_program_archived'] = 'Programa arquivado';
$string['event_program_created'] = 'Programa criado';
$string['event_program_deleted'] = 'Programa apagado';
$string['event_program_released'] = 'Programa lançado';
$string['event_program_restored'] = 'Programa restaurado';
$string['event_program_updated'] = 'Programa atualizado';
$string['event_program_viewed'] = 'Programa visualizado';
$string['evidence'] = 'Outro comprovativo';
$string['evidence_details'] = 'Detalhes';
$string['evidence_detailsdefault'] = 'Detalhes predefinidos';
$string['evidencedate'] = 'Data de conclusão segundo o comprovativo';
$string['evidenceupdate'] = 'Editar outro comprovativo';
$string['evidenceupload'] = 'Carregar comprovativos de conclusão';
$string['evidenceupload_column_ignore'] = 'Não utilizada';
$string['evidenceupload_column_number'] = 'Coluna {$a}';
$string['evidenceupload_columns'] = 'Significado das colunas';
$string['evidenceupload_columns_headers'] = 'A primeira linha contém os nomes das colunas';
$string['evidenceupload_columns_info'] = 'Indique o que cada coluna contém. Linhas lidas: {$a}.';
$string['evidenceupload_counts'] = 'Prontos para atualizar: {$a->updated}. Ignorados: {$a->skipped}. Problemas: {$a->error}.';
$string['evidenceupload_done'] = 'Utilizadores com comprovativo de conclusão atualizado: {$a->updated}. Ignorados: {$a->skipped}.';
$string['evidenceupload_error_ambiguous'] = 'Mais do que um utilizador corresponde a "{$a}".';
$string['evidenceupload_error_archived'] = 'A alocação do utilizador está arquivada.';
$string['evidenceupload_error_columntwice'] = 'Cada significado de coluna só pode ser utilizado uma vez.';
$string['evidenceupload_error_columnunknown'] = 'Este significado de coluna não é conhecido.';
$string['evidenceupload_error_date'] = 'Data inválida "{$a}".';
$string['evidenceupload_error_duplicate'] = 'O utilizador está listado mais do que uma vez.';
$string['evidenceupload_error_empty'] = 'Não foram encontradas linhas utilizáveis.';
$string['evidenceupload_error_headers'] = 'Indique se a primeira linha contém os nomes das colunas.';
$string['evidenceupload_error_missing'] = 'Nenhum utilizador corresponde a "{$a}".';
$string['evidenceupload_error_nocompletion'] = 'Uma coluna tem de conter a data de conclusão.';
$string['evidenceupload_error_nodatarows'] = 'Além dos nomes das colunas, não existem dados.';
$string['evidenceupload_error_nodate'] = 'Falta a data de conclusão.';
$string['evidenceupload_error_notallocated'] = 'O utilizador não está alocado.';
$string['evidenceupload_error_nouser'] = 'Uma coluna tem de identificar o utilizador.';
$string['evidenceupload_error_nouservalue'] = 'A linha não identifica nenhum utilizador.';
$string['evidenceupload_error_rowsize'] = 'Todas as linhas têm de conter o mesmo número de colunas.';
$string['evidenceupload_failed'] = 'Nada foi atualizado. Linhas com problemas: {$a->error}.';
$string['evidenceupload_more_rows'] = 'Linhas adicionais não apresentadas: {$a}.';
$string['evidenceupload_options'] = 'Opções de carregamento';
$string['evidenceupload_refresh'] = 'Atualizar pré-visualização';
$string['evidenceupload_result_error'] = 'Problema';
$string['evidenceupload_result_skipped'] = 'Ignorado';
$string['evidenceupload_result_updated'] = 'Será atualizado';
$string['evidenceupload_skip_ambiguous'] = 'Ignorar linhas que correspondem a mais do que um utilizador';
$string['evidenceupload_skip_archived'] = 'Ignorar utilizadores com alocação arquivada';
$string['evidenceupload_skip_info'] = 'As linhas com problemas impedem o carregamento, a menos que sejam ignoradas aqui. Nada é gravado até que os dados tenham sido verificados.';
$string['evidenceupload_skip_invalid'] = 'Ignorar linhas sem utilizador, com datas inválidas ou com utilizadores listados mais de uma vez';
$string['evidenceupload_skip_missing'] = 'Ignorar linhas sem utilizador correspondente';
$string['evidenceupload_skip_nodate'] = 'Ignorar linhas sem data de conclusão';
$string['evidenceupload_skip_notallocated'] = 'Ignorar utilizadores que não estão alocados';
$string['evidenceupload_source'] = 'Carregamento';
$string['evidenceupload_source_info'] = 'Carregue um ficheiro CSV ou cole os dados. Os utilizadores podem ser identificados pelo nome de utilizador, endereço de e-mail ou número de identificação (ID), uma coluna tem de conter a data de conclusão e outra pode conter os detalhes do comprovativo.';
$string['export'] = 'Exportar programas';
$string['exportfile_programs'] = 'programas';
$string['exportformat'] = 'Formato do ficheiro';
$string['exportformat_csv'] = 'CSV';
$string['exportformat_json'] = 'JSON';
$string['extdb_query_allocation'] = 'Alocação a programas';
$string['favourite'] = 'Programa com estrela';
$string['fixeddate'] = 'Numa data fixa';
$string['formatter_allocationlink'] = 'Nome com ligação à alocação';
$string['importallocationend'] = 'Fim da alocação ({$a})';
$string['importallocationstart'] = 'Início da alocação ({$a})';
$string['importprogramallocation'] = 'Importar configurações de alocação';
$string['importprogramallocationconfirmation'] = 'Está a importar as configurações de alocação do programa __{$a->fullname} / {$a->idnumber} / {$a->category}__.

Selecione todas as configurações que pretende importar.';
$string['importprogramcontent'] = 'Importar conteúdo de programa';
$string['importprogramcontentconfirmation'] = 'Está a importar o conteúdo do programa __{$a->fullname} / {$a->idnumber} / {$a->category}__.';
$string['importprogramdue'] = 'Data limite do programa ({$a})';
$string['importprogramend'] = 'Fim do programa ({$a})';
$string['importprogramstart'] = 'Início do programa ({$a})';
$string['importselectprogram'] = 'Selecionar programa';
$string['includesubcontexts'] = 'Incluir subcontextos';
$string['invalidallocationdates'] = 'Datas de alocação ao programa inválidas';
$string['invalidcompletiondate'] = 'Data de conclusão do programa inválida';
$string['item'] = 'Elemento';
$string['item_create_attendance'] = 'Adicionar assiduidade presencial';
$string['item_create_course'] = 'Adicionar disciplinas';
$string['item_create_credits'] = 'Adicionar créditos';
$string['item_create_set'] = 'Adicionar conjunto';
$string['item_type'] = 'Tipo de elemento';
$string['item_update_attendance'] = 'Editar assiduidade presencial';
$string['itemcompletion'] = 'Conclusão do elemento do programa';
$string['itempoints'] = 'Pontos';
$string['itemrecalculate'] = 'Recalcular conclusão do elemento';
$string['management'] = 'Gestão de programas';
$string['management_index_actions'] = 'Ações dos programas';
$string['management_program_allocation_actions'] = 'Ações das configurações de alocação';
$string['management_program_general_actions'] = 'Ações do programa';
$string['management_program_users_actions'] = 'Ações dos utilizadores';
$string['messageprovider:allocation_notification'] = 'Notificação de alocação a programa';
$string['messageprovider:approval_reject_notification'] = 'Notificação de rejeição de pedido relativo a programa';
$string['messageprovider:approval_request_notification'] = 'Notificação de pedido de aprovação relativo a programa';
$string['messageprovider:cc_supervisor_notification'] = 'Cópia das notificações de programas dos subordinados';
$string['messageprovider:completion_notification'] = 'Notificação de programa concluído';
$string['messageprovider:deallocation_notification'] = 'Notificação de desalocação de programa';
$string['messageprovider:due_notification'] = 'Notificação de programa em atraso';
$string['messageprovider:duesoon_notification'] = 'Notificação de data limite do programa próxima';
$string['messageprovider:endcompleted_notification'] = 'Notificação de fim de programa concluído';
$string['messageprovider:endfailed_notification'] = 'Notificação de fim de programa falhado';
$string['messageprovider:endsoon_notification'] = 'Notificação de data de fim do programa próxima';
$string['messageprovider:endverysoon_notification'] = 'Notificação de último aviso antes do fim do programa';
$string['messageprovider:reminder_notification'] = 'Notificação de lembrete semanal do programa';
$string['messageprovider:reset_notification'] = 'Notificação de reinício do programa';
$string['messageprovider:start_notification'] = 'Notificação de início do programa';
$string['moveafter'] = 'Mover "{$a->item}" para depois de "{$a->target}"';
$string['movebefore'] = 'Mover "{$a->item}" para antes de "{$a->target}"';
$string['moveinto'] = 'Mover "{$a->item}" para dentro de "{$a->target}"';
$string['moveitem'] = 'Mover elemento';
$string['moveitemcancel'] = 'Cancelar movimentação';
$string['muprog:addcourse'] = 'Adicionar disciplina a programas';
$string['muprog:addtocertifications'] = 'Adicionar programa a certificações';
$string['muprog:admin'] = 'Administração avançada de programas';
$string['muprog:allocate'] = 'Alocar utilizadores a programas';
$string['muprog:clone'] = 'Clonar conteúdo e configurações de programas';
$string['muprog:configurecustomfields'] = 'Configurar campos personalizados de programas';
$string['muprog:deallocate'] = 'Desalocar utilizadores de programas';
$string['muprog:delete'] = 'Apagar programas';
$string['muprog:edit'] = 'Adicionar e editar programas';
$string['muprog:export'] = 'Exportar programas';
$string['muprog:manageallocation'] = 'Gerir alocações de utilizadores';
$string['muprog:manageevidence'] = 'Gerir outros comprovativos de conclusão';
$string['muprog:reset'] = 'Reiniciar progresso no programa';
$string['muprog:takeattendance'] = 'Registar assiduidade presencial';
$string['muprog:upload'] = 'Carregar programas';
$string['muprog:view'] = 'Ver gestão de programas';
$string['muprog:viewuserprograms'] = 'Ver programas de outros utilizadores';
$string['myprograms'] = 'Os meus programas';
$string['notification_allocation'] = 'Utilizador alocado';
$string['notification_allocation_body'] = 'Olá {$a->user_fullname},

foi alocado ao programa "{$a->program_fullname}", a data de início é {$a->program_startdate}.
';
$string['notification_allocation_description'] = 'Notificação enviada aos utilizadores quando são alocados a um programa.';
$string['notification_allocation_subject'] = 'Notificação de alocação a programa';
$string['notification_cc_supervisor_body'] = 'Olá {$a->supervisor_fullname},

foi enviada uma notificação ao seguinte utilizador:

* {$a->subordinate_title}: {$a->user_fullname}
* Tipo de notificação: {$a->notification_name}
* Programa relacionado: {$a->program_fullname}

';
$string['notification_cc_supervisor_subject'] = 'Notificação para {$a->supervisor_title} - {$a->program_fullname}';
$string['notification_completion'] = 'Programa concluído';
$string['notification_completion_body'] = 'Olá {$a->user_fullname},

concluiu o programa "{$a->program_fullname}".
';
$string['notification_completion_description'] = 'Notificação enviada aos utilizadores quando concluem o seu programa.';
$string['notification_completion_subject'] = 'Programa concluído';
$string['notification_deallocation'] = 'Utilizador desalocado';
$string['notification_deallocation_body'] = 'Olá {$a->user_fullname},

foi desalocado do programa "{$a->program_fullname}".
';
$string['notification_deallocation_description'] = 'Notificação enviada aos utilizadores quando são desalocados de um programa.';
$string['notification_deallocation_subject'] = 'Notificação de desalocação de programa';
$string['notification_due'] = 'Programa em atraso';
$string['notification_due_body'] = 'Olá {$a->user_fullname},

a conclusão do programa "{$a->program_fullname}" era esperada antes de {$a->program_duedate}.
';
$string['notification_due_description'] = 'Notificação enviada aos utilizadores quando a conclusão do seu programa está em atraso.';
$string['notification_due_subject'] = 'A conclusão do programa está em atraso';
$string['notification_duesoon'] = 'Data limite do programa próxima';
$string['notification_duesoon_body'] = 'Olá {$a->user_fullname},

a conclusão do programa "{$a->program_fullname}" é esperada em {$a->program_duedate}.
';
$string['notification_duesoon_description'] = 'Notificação enviada aos utilizadores antes da data de conclusão do seu programa, exceto se o programa já estiver concluído. O tempo antes da data limite é configurável, o valor predefinido é de 3 dias.';
$string['notification_duesoon_interval'] = 'Tempo antes da data limite';
$string['notification_duesoon_subject'] = 'A conclusão do programa é esperada em breve';
$string['notification_endcompleted'] = 'Programa concluído terminou';
$string['notification_endcompleted_body'] = 'Olá {$a->user_fullname},

o programa "{$a->program_fullname}" terminou, já o tinha concluído anteriormente.
';
$string['notification_endcompleted_description'] = 'Notificação enviada aos utilizadores quando termina um programa que concluíram.';
$string['notification_endcompleted_subject'] = 'Programa concluído terminou';
$string['notification_endfailed'] = 'Programa falhado terminou';
$string['notification_endfailed_body'] = 'Olá {$a->user_fullname},

o programa "{$a->program_fullname}" terminou, não conseguiu concluí-lo.
';
$string['notification_endfailed_description'] = 'Notificação enviada aos utilizadores quando termina um programa que não conseguiram concluir.';
$string['notification_endfailed_subject'] = 'Programa falhado terminou';
$string['notification_endsoon'] = 'Data de fim do programa próxima';
$string['notification_endsoon_body'] = 'Olá {$a->user_fullname},

o programa "{$a->program_fullname}" termina em {$a->program_enddate}.
';
$string['notification_endsoon_description'] = 'Notificação enviada aos utilizadores antes da data de fim do seu programa, exceto se o programa já estiver concluído. O tempo antes da data de fim é configurável, o valor predefinido é de 3 dias.';
$string['notification_endsoon_interval'] = 'Tempo antes da data de fim';
$string['notification_endsoon_subject'] = 'O programa termina em breve';
$string['notification_endverysoon'] = 'Último aviso antes do fim do programa';
$string['notification_endverysoon_body'] = 'Olá {$a->user_fullname},

**este é o último aviso**, o programa "{$a->program_fullname}" termina em {$a->program_enddate} e ainda não o concluiu.

Conclua o programa de imediato, não será possível depois da data de fim.
';
$string['notification_endverysoon_description'] = 'Último aviso enviado aos utilizadores pouco antes da data de fim do seu programa, exceto se o programa já estiver concluído. O tempo antes da data de fim é configurável, o valor predefinido é de 1 dia.';
$string['notification_endverysoon_interval'] = 'Tempo antes da data de fim';
$string['notification_endverysoon_subject'] = 'Urgente: conclua o programa antes de este terminar';
$string['notification_reminder'] = 'Lembrete semanal';
$string['notification_reminder_body'] = 'Olá {$a->user_fullname},

este é um lembrete de que ainda não concluiu o programa "{$a->program_fullname}".
';
$string['notification_reminder_description'] = 'Notificação semanal enviada aos utilizadores que ainda não concluíram o programa, até 3 meses após a data de início do programa.';
$string['notification_reminder_subject'] = 'Lembrete: conclusão do programa pendente';
$string['notification_reset'] = 'Progresso do utilizador reiniciado';
$string['notification_reset_body'] = 'Olá {$a->user_fullname},

o seu progresso no programa "{$a->program_fullname}" foi reiniciado.
';
$string['notification_reset_description'] = 'Notificação enviada aos utilizadores quando o seu progresso no programa é reiniciado.';
$string['notification_reset_subject'] = 'Notificação de reinício do programa';
$string['notification_start'] = 'Programa iniciado';
$string['notification_start_body'] = 'Olá {$a->user_fullname},

o programa "{$a->program_fullname}" já começou.
';
$string['notification_start_description'] = 'Notificação enviada aos utilizadores quando o seu programa começa.';
$string['notification_start_subject'] = 'Programa iniciado';
$string['notificationdates'] = 'Datas das notificações';
$string['notset'] = 'Não definido';
$string['operation_aborted'] = 'A operação foi interrompida antes de terminar.';
$string['operation_courses'] = 'Disciplinas criadas: {$a}';
$string['operation_failed'] = 'A duplicação deste programa começou em {$a->started} e falhou depois de copiar {$a->done} de {$a->total} disciplinas: {$a->error} O programa está bloqueado. Pode apagá-lo juntamente com as disciplinas criadas para ele e duplicar novamente o programa original, ou descartar a operação falhada e corrigir o programa manualmente.';
$string['operation_running'] = 'Este programa está a ser duplicado desde {$a->started}, foram copiadas {$a->done} de {$a->total} disciplinas. O programa não pode ser modificado até que a duplicação termine.';
$string['plugindisabled'] = 'O módulo de inscrição por programas está desativado, os programas não irão funcionar.

[Ativar o módulo agora]({$a->url})';
$string['pluginname'] = 'Programas';
$string['privacy:favourites'] = 'Programas favoritos';
$string['privacy:metadata:core_customfield'] = 'Valores dos campos personalizados da atribuição';
$string['privacy:metadata:core_favourites'] = 'Programas marcados como favoritos';
$string['privacy:metadata:field:allocationid'] = 'ID da alocação ao programa';
$string['privacy:metadata:field:archived'] = 'Indica se o registo está arquivado';
$string['privacy:metadata:field:createdby'] = 'Comprovativo criado por';
$string['privacy:metadata:field:datajson'] = 'Informação sobre o pedido';
$string['privacy:metadata:field:evidencejson'] = 'Informação sobre o comprovativo de conclusão';
$string['privacy:metadata:field:issueid'] = 'ID da emissão';
$string['privacy:metadata:field:itemid'] = 'ID do elemento';
$string['privacy:metadata:field:programid'] = 'ID do programa';
$string['privacy:metadata:field:rejectedby'] = 'Pedido rejeitado por';
$string['privacy:metadata:field:sourcedatajson'] = 'Informação sobre a fonte da alocação';
$string['privacy:metadata:field:sourceid'] = 'Fonte da alocação';
$string['privacy:metadata:field:status'] = 'Estado';
$string['privacy:metadata:field:takenby'] = 'Assiduidade registada por';
$string['privacy:metadata:field:timeallocated'] = 'Data de alocação ao programa';
$string['privacy:metadata:field:timecompleted'] = 'Data de conclusão';
$string['privacy:metadata:field:timecreated'] = 'Data de criação';
$string['privacy:metadata:field:timedue'] = 'Data limite';
$string['privacy:metadata:field:timeeffective'] = 'Data efetiva';
$string['privacy:metadata:field:timeend'] = 'Data de fim';
$string['privacy:metadata:field:timerejected'] = 'Data de rejeição';
$string['privacy:metadata:field:timerequested'] = 'Data do pedido';
$string['privacy:metadata:field:timestart'] = 'Data de início';
$string['privacy:metadata:field:timestarted'] = 'Data em que a operação foi iniciada';
$string['privacy:metadata:field:userid'] = 'ID do utilizador';
$string['privacy:metadata:table:tool_muprog_allocation'] = 'Informação sobre as alocações a programas';
$string['privacy:metadata:table:tool_muprog_attendance'] = 'Assiduidade presencial';
$string['privacy:metadata:table:tool_muprog_cert_issue'] = 'Emissões de certificados das alocações a programas';
$string['privacy:metadata:table:tool_muprog_completion'] = 'Conclusões das alocações a programas';
$string['privacy:metadata:table:tool_muprog_evidence'] = 'Informação sobre outros comprovativos de conclusão';
$string['privacy:metadata:table:tool_muprog_operation'] = 'Operações demoradas sobre programas, como a duplicação de programas, e os utilizadores que as iniciaram';
$string['privacy:metadata:table:tool_muprog_request'] = 'Informação sobre o pedido de alocação';
$string['program'] = 'Programa';
$string['program_actions'] = 'Ações do programa';
$string['program_allocations_edit'] = 'Editar alocações';
$string['program_archive'] = 'Arquivar programa';
$string['program_archive_info'] = 'O arquivamento do programa:

* suspende as inscrições nas disciplinas do programa,
* apaga os eventos do programa do calendário,
* impede alterações ao programa,
* e, em geral, oculta o programa dos utilizadores comuns.

O arquivamento é um passo obrigatório antes de o programa poder ser apagado.';
$string['program_create'] = 'Adicionar programa';
$string['program_delete'] = 'Apagar programa';
$string['program_delete_info'] = 'Ao apagar o programa, todos os dados do programa são apagados e as inscrições dos utilizadores nas disciplinas do programa são anuladas.';
$string['program_draftdefault'] = 'Os novos programas são rascunhos';
$string['program_draftdefault_desc'] = 'Valor predefinido da opção Rascunho ao adicionar novos programas manualmente.';
$string['program_move'] = 'Mover programa';
$string['program_operation_dismiss'] = 'Descartar operação falhada';
$string['program_operation_dismiss_info'] = 'A operação não terminou, o programa e as suas disciplinas estão incompletos:

* algumas disciplinas podem estar em falta ou apenas parcialmente copiadas,
* pode faltar conteúdo do programa.

Depois de descartar a operação falhada, o programa pode voltar a ser modificado. Corrija tudo manualmente antes de lançar o programa.';
$string['program_release'] = 'Lançar programa';
$string['program_release_info'] = 'O lançamento de um programa em rascunho:

* permite a alocação de utilizadores através das fontes de alocação ativas,
* adiciona os métodos de inscrição por programa às disciplinas do programa,
* permite adicionar o programa ao catálogo e a certificações.

Um programa lançado não pode voltar a rascunho.';
$string['program_restore'] = 'Restaurar programa';
$string['program_restore_info'] = 'O restauro do programa reverte as alterações efetuadas durante o arquivamento do programa.

No entanto, recomenda-se que verifique depois todas as configurações do programa e os utilizadores alocados.';
$string['program_update'] = 'Editar programa';
$string['programallocations'] = 'Alocações a programas';
$string['programautofix'] = 'Reparar programa automaticamente';
$string['programcategory'] = 'Categoria do programa';
$string['programcompletion'] = 'Data de conclusão do programa';
$string['programcompletionoverride'] = 'Sobrepor conclusão do programa';
$string['programdue'] = 'Data limite do programa';
$string['programdue_date'] = 'Data limite';
$string['programdue_delay'] = 'Data limite após o início';
$string['programdue_help'] = 'A data limite do programa indica quando se espera que os utilizadores concluam o programa.';
$string['programend'] = 'Fim do programa';
$string['programend_date'] = 'Data de fim do programa';
$string['programend_delay'] = 'Fim após o início';
$string['programend_help'] = 'Os utilizadores não podem entrar nas disciplinas do programa depois do fim do programa.';
$string['programidnumber'] = 'ID do programa';
$string['programimage'] = 'Imagem do programa';
$string['programinternalid'] = 'ID interno do programa';
$string['programname'] = 'Nome do programa';
$string['programprogress'] = 'Progresso';
$string['programs'] = 'Programas';
$string['programsearch'] = 'Pesquisar programas';
$string['programstart'] = 'Início do programa';
$string['programstart_allocation'] = 'Iniciar imediatamente após a alocação';
$string['programstart_date'] = 'Data de início do programa';
$string['programstart_delay'] = 'Adiar o início após a alocação';
$string['programstart_help'] = 'Os utilizadores não podem entrar nas disciplinas do programa antes do início do programa.';
$string['programstatus'] = 'Estado do programa';
$string['programstatus_archived'] = 'Arquivado';
$string['programstatus_archivedcompleted'] = 'Arquivado concluído';
$string['programstatus_completed'] = 'Concluído';
$string['programstatus_failed'] = 'Falhado';
$string['programstatus_future'] = 'Ainda não aberto';
$string['programstatus_open'] = 'Aberto';
$string['programstatus_overdue'] = 'Em atraso';
$string['programurl'] = 'URL do programa';
$string['resettype'] = 'Tipo de reinício';
$string['resettype_deallocate'] = 'Apenas desalocação do programa';
$string['resettype_full'] = 'Limpeza completa das disciplinas';
$string['resettype_none'] = 'Nenhum';
$string['resettype_standard'] = 'Limpeza padrão das disciplinas';
$string['scheduling'] = 'Calendarização';
$string['sequencetype'] = 'Tipo de conclusão';
$string['sequencetype_allinanyorder'] = 'Todos por qualquer ordem';
$string['sequencetype_allinorder'] = 'Todos por ordem';
$string['sequencetype_atleast'] = 'Pelo menos {$a->min}';
$string['sequencetype_minpoints'] = 'Mínimo de {$a->minpoints} pontos';
$string['set'] = 'Conjunto';
$string['settings'] = 'Configurações dos programas';
$string['source'] = 'Fonte';
$string['source_active_locked'] = 'A fonte não pode ser desativada enquanto existirem utilizadores alocados através dela.';
$string['source_approval'] = 'Pedidos com aprovação';
$string['source_approval_active_desc'] = 'Os utilizadores pedem a alocação e os gestores de programas aprovam ou rejeitam os pedidos.';
$string['source_approval_allownew'] = 'Permitir aprovações';
$string['source_approval_allownew_desc'] = 'Permitir adicionar novas fontes _pedidos com aprovação_ aos programas';
$string['source_approval_allowrequest'] = 'Permitir novos pedidos';
$string['source_approval_confirm'] = 'Confirme que pretende pedir a alocação ao programa.';
$string['source_approval_daterejected'] = 'Data de rejeição';
$string['source_approval_daterequested'] = 'Data do pedido';
$string['source_approval_inactive_desc'] = 'Os utilizadores não podem pedir a alocação, os pedidos pendentes são apagados.';
$string['source_approval_makerequest'] = 'Pedir acesso';
$string['source_approval_notification_approval_reject_body'] = 'Olá {$a->user_fullname},

o seu pedido de acesso ao programa "{$a->program_fullname}" foi rejeitado.

{$a->reason}
';
$string['source_approval_notification_approval_reject_subject'] = 'Notificação de rejeição de pedido relativo a programa';
$string['source_approval_notification_approval_request_body'] = '
O utilizador {$a->user_fullname} pediu acesso ao programa "{$a->program_fullname}".
';
$string['source_approval_notification_approval_request_subject'] = 'Notificação de pedido relativo a programa';
$string['source_approval_rejectionreason'] = 'Motivo da rejeição';
$string['source_approval_request'] = 'Pedido';
$string['source_approval_requestallowed'] = 'Os pedidos são permitidos';
$string['source_approval_requestapprove'] = 'Aprovar pedido';
$string['source_approval_requestdelete'] = 'Apagar pedido';
$string['source_approval_requestnotallowed'] = 'Os pedidos não são permitidos';
$string['source_approval_requestpending'] = 'Pedido de acesso pendente';
$string['source_approval_requestreject'] = 'Rejeitar pedido';
$string['source_approval_requestrejected'] = 'O pedido de acesso foi rejeitado';
$string['source_approval_requests'] = 'Pedidos';
$string['source_cohort'] = 'Alocação automática de grupos globais';
$string['source_cohort_active_desc'] = 'Os membros dos grupos globais selecionados são alocados automaticamente.';
$string['source_cohort_allownew'] = 'Permitir alocação de grupos globais';
$string['source_cohort_allownew_desc'] = 'Permitir adicionar novas fontes _alocação automática de grupos globais_ aos programas';
$string['source_cohort_cohortstoallocate'] = 'Alocar grupos globais';
$string['source_cohort_inactive_desc'] = 'Os membros dos grupos globais não são alocados automaticamente, a seleção de grupos globais é descartada.';
$string['source_extdb'] = 'Alocação por base de dados externa';
$string['source_extdb_active_desc'] = 'Os utilizadores devolvidos pela consulta à base de dados externa selecionada são alocados automaticamente.';
$string['source_extdb_allownew'] = 'Permitir sincronização com base de dados externa';
$string['source_extdb_allownew_desc'] = 'A sincronização com base de dados externa requer a seleção de uma consulta predefinida.
Para utilizar esta fonte de alocação, os administradores do site têm de configurar o servidor de base de dados externa e as consultas em _Administração do site / Servidor / Bases de dados externas_.';
$string['source_extdb_archiveremoved'] = 'Arquivar utilizadores em falta';
$string['source_extdb_inactive_desc'] = 'Os utilizadores não são alocados a partir de uma base de dados externa, a seleção da consulta é descartada.';
$string['source_extdb_lastsync'] = 'Última atualização das alocações';
$string['source_extdb_pendingsync'] = 'Atualização das alocações pendente';
$string['source_extdb_sync'] = 'Processar alocações';
$string['source_extdb_sync_notqueued'] = 'Não é possível solicitar a atualização das alocações';
$string['source_extdb_sync_queued'] = 'Atualização das alocações solicitada';
$string['source_manual'] = 'Alocação manual';
$string['source_manual_active_desc'] = 'Os gestores de programas alocam os utilizadores um a um ou carregam-nos em massa.';
$string['source_manual_allocateusers'] = 'Alocar utilizadores';
$string['source_manual_inactive_desc'] = 'Os utilizadores não podem ser alocados manualmente.';
$string['source_manual_upload_column_ignore'] = 'Não utilizada';
$string['source_manual_upload_column_number'] = 'Coluna {$a}';
$string['source_manual_upload_columns'] = 'Significado das colunas';
$string['source_manual_upload_columns_headers'] = 'A primeira linha contém os nomes das colunas';
$string['source_manual_upload_columns_info'] = 'Indique o que cada coluna contém. Linhas lidas: {$a}.';
$string['source_manual_upload_counts'] = 'Prontos para alocar: {$a->allocated}. Ignorados: {$a->skipped}. Problemas: {$a->error}.';
$string['source_manual_upload_done'] = 'Utilizadores alocados: {$a->allocated}. Ignorados: {$a->skipped}.';
$string['source_manual_upload_error_allocated'] = 'O utilizador já está alocado.';
$string['source_manual_upload_error_ambiguous'] = 'Mais do que um utilizador corresponde a "{$a}".';
$string['source_manual_upload_error_columntwice'] = 'Cada significado de coluna só pode ser utilizado uma vez.';
$string['source_manual_upload_error_columnunknown'] = 'Este significado de coluna não é conhecido.';
$string['source_manual_upload_error_date'] = 'Data inválida "{$a}".';
$string['source_manual_upload_error_dates'] = 'As datas do programa não são válidas.';
$string['source_manual_upload_error_duplicate'] = 'O utilizador está listado mais do que uma vez.';
$string['source_manual_upload_error_empty'] = 'Não foram encontradas linhas utilizáveis.';
$string['source_manual_upload_error_headers'] = 'Indique se a primeira linha contém os nomes das colunas.';
$string['source_manual_upload_error_missing'] = 'Nenhum utilizador corresponde a "{$a}".';
$string['source_manual_upload_error_nodatarows'] = 'Além dos nomes das colunas, não existem dados.';
$string['source_manual_upload_error_nouser'] = 'Uma coluna tem de identificar o utilizador.';
$string['source_manual_upload_error_nouservalue'] = 'A linha não identifica nenhum utilizador.';
$string['source_manual_upload_error_rowsize'] = 'Todas as linhas têm de conter o mesmo número de colunas.';
$string['source_manual_upload_failed'] = 'Nada foi alocado. Linhas com problemas: {$a->error}.';
$string['source_manual_upload_more_rows'] = 'Linhas adicionais não apresentadas: {$a}.';
$string['source_manual_upload_options'] = 'Opções de carregamento';
$string['source_manual_upload_refresh'] = 'Atualizar pré-visualização';
$string['source_manual_upload_result_allocated'] = 'Será alocado';
$string['source_manual_upload_result_error'] = 'Problema';
$string['source_manual_upload_result_skipped'] = 'Ignorado';
$string['source_manual_upload_skip_allocated'] = 'Ignorar utilizadores que já estão alocados ou listados mais de uma vez';
$string['source_manual_upload_skip_ambiguous'] = 'Ignorar linhas que correspondem a mais do que um utilizador';
$string['source_manual_upload_skip_info'] = 'As linhas com problemas impedem o carregamento, a menos que sejam ignoradas aqui. Nada é gravado até que os dados tenham sido verificados.';
$string['source_manual_upload_skip_invalid'] = 'Ignorar linhas com valores em falta ou datas inválidas';
$string['source_manual_upload_skip_missing'] = 'Ignorar linhas sem utilizador correspondente';
$string['source_manual_upload_source'] = 'Carregamento';
$string['source_manual_upload_source_info'] = 'Carregue um ficheiro CSV ou cole os dados. Os utilizadores podem ser identificados pelo nome de utilizador, endereço de e-mail ou número de identificação (ID), as outras colunas podem conter as datas de início, limite e de fim do programa.';
$string['source_manual_uploadusers'] = 'Carregar alocações';
$string['source_manual_userupload_allocated'] = 'Alocado a \'{$a}\'';
$string['source_manual_userupload_alreadyallocated'] = 'Já alocado a \'{$a}\'';
$string['source_manual_userupload_invalidprogram'] = 'Não é possível alocar a \'{$a}\'';
$string['source_mucertify'] = 'Certificações';
$string['source_mucertify_active_desc'] = 'As certificações que utilizam este programa alocam os seus utilizadores automaticamente.';
$string['source_mucertify_allownew'] = 'Permitir alocação por certificações';
$string['source_mucertify_allownew_desc'] = 'Permitir adicionar novas fontes _certificação_ aos programas';
$string['source_mucertify_inactive_desc'] = 'As certificações não podem alocar utilizadores a este programa.';
$string['source_program'] = 'Programa concluído';
$string['source_program_active_desc'] = 'Os utilizadores que concluem o programa selecionado são alocados automaticamente.';
$string['source_program_allownew'] = 'Permitir alocação por conclusão de programa';
$string['source_program_allownew_desc'] = 'Permitir adicionar novas fontes _conclusão de programa_ aos programas';
$string['source_program_completedprogram'] = 'Programa a concluir';
$string['source_program_inactive_desc'] = 'Os utilizadores não são alocados depois de concluírem outro programa, a seleção do programa é descartada.';
$string['source_selfallocation'] = 'Autoalocação';
$string['source_selfallocation_active_desc'] = 'Os utilizadores alocam-se a si próprios ao programa, a chave de acesso e o limite do número de utilizadores são opcionais.';
$string['source_selfallocation_allocate'] = 'Aderir';
$string['source_selfallocation_allownew'] = 'Permitir autoalocação';
$string['source_selfallocation_allownew_desc'] = 'Permitir adicionar novas fontes _autoalocação_ aos programas';
$string['source_selfallocation_allowsignup'] = 'Permitir novas adesões';
$string['source_selfallocation_confirm'] = 'Confirme que pretende ser alocado ao programa.';
$string['source_selfallocation_inactive_desc'] = 'Os utilizadores não se podem alocar a si próprios, as configurações de autoalocação são descartadas.';
$string['source_selfallocation_key'] = 'Chave de acesso';
$string['source_selfallocation_keyrequired'] = 'A chave de acesso é obrigatória';
$string['source_selfallocation_maxusers'] = 'Número máximo de utilizadores';
$string['source_selfallocation_maxusers_status'] = 'Utilizadores {$a->count}/{$a->max}';
$string['source_selfallocation_maxusersreached'] = 'O número máximo de utilizadores autoalocados já foi atingido';
$string['source_selfallocation_signupallowed'] = 'As adesões são permitidas';
$string['source_selfallocation_signupnotallowed'] = 'As adesões não são permitidas';
$string['taballocation'] = 'Configurações de alocação';
$string['tabcontent'] = 'Conteúdo';
$string['tabgeneral'] = 'Geral';
$string['tabusers'] = 'Utilizadores';
$string['tabvisibility'] = 'Visibilidade no catálogo';
$string['tagarea_tool_muprog_program'] = 'Programas';
$string['task_extdb_cron'] = 'Cron da alocação a programas por base de dados externa';
$string['taskcertificate'] = 'Cron de emissão de certificados dos programas';
$string['taskcron'] = 'Cron do módulo Programas';
$string['unlinkeditems'] = 'Elementos não ligados';
$string['updateattendance'] = 'Editar assiduidade presencial';
$string['updatecourse'] = 'Editar disciplina';
$string['updatecredits'] = 'Editar créditos';
$string['updatescheduling'] = 'Editar calendarização';
$string['updateset'] = 'Editar conjunto';
$string['updatesource'] = 'Editar: {$a}';
$string['upload'] = 'Carregar programas';
$string['upload_files'] = 'Ficheiros';
$string['upload_files_error'] = 'São esperados vários ficheiros CSV, um ficheiro JSON ou um arquivo Zip';
$string['upload_invalidcount'] = 'Registos inválidos';
$string['upload_preview'] = 'Pré-visualização dos dados';
$string['upload_status'] = 'Estado';
$string['upload_status_invalid'] = 'Inválido';
$string['upload_targetcontext'] = 'Adicionar programas ao contexto';
$string['upload_uploadcount'] = 'Programas a carregar';
$string['upload_usecategory'] = 'Utilizar a coluna de categoria para os contextos';
$string['userprograms'] = 'Programas do utilizador';
$string['userupload_completion_error'] = 'Não é possível atualizar a conclusão do programa';
$string['userupload_completion_updated'] = 'A conclusão do programa foi atualizada';
