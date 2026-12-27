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
 * Strings for component 'tool_muprog', language 'fr'.
 *
 * NOTE: This French translation was produced automatically by an AI language
 * model and has not yet been reviewed by a human translator. Corrections are
 * welcome.
 *
 * @package    tool_muprog
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allocation'] = 'Affectation';
$string['allocation_archive'] = 'Archiver l’affectation';
$string['allocation_reset'] = 'Réinitialiser la progression dans le programme';
$string['allocation_reset_updateallocation'] = 'Modifier l’affectation';
$string['allocation_restore'] = 'Restaurer l’affectation';
$string['allocation_update'] = 'Modifier l’affectation';
$string['allocationdate'] = 'Date d’affectation';
$string['allocationend'] = 'Fin des affectations';
$string['allocationend_help'] = 'La signification de la date de fin des affectations dépend des sources d’affectation activées. En général, si elle est indiquée, aucune nouvelle affectation n’est possible après cette date.';
$string['allocations'] = 'Affectations';
$string['allocationsources'] = 'Sources d’affectation';
$string['allocationstart'] = 'Début des affectations';
$string['allocationstart_help'] = 'La signification de la date de début des affectations dépend des sources d’affectation activées. En général, si elle est indiquée, les nouvelles affectations ne sont possibles qu’après cette date.';
$string['appenditem'] = 'Ajouter un élément';
$string['archived'] = 'Archivé';
$string['attendance'] = 'Présence hors ligne';
$string['attendance_effective'] = 'Date d’effet';
$string['attendance_status'] = 'Statut';
$string['attendance_status_completed'] = 'Terminé';
$string['attendance_status_failed'] = 'Échoué';
$string['attendance_status_noshow'] = 'Absent';
$string['attendance_take'] = 'Saisir les présences';
$string['calendarprogramdue'] = 'Date limite de « {$a} »';
$string['calendarprogramend'] = 'Fin de « {$a} »';
$string['calendarprogramstart'] = 'Début de « {$a} »';
$string['certificatetemplatechoose'] = 'Choisir un modèle…';
$string['cohort_usage_source'] = 'Programmes : {$a}';
$string['completiondate'] = 'Date d’achèvement';
$string['completiondelay'] = 'Délai d’achèvement';
$string['completionoverride'] = 'Outrepasser l’achèvement';
$string['creategroups'] = 'Groupes de cours';
$string['creategroups_help'] = 'Si ce réglage est activé, un groupe sera créé dans chaque cours ajouté au programme et tous les utilisateurs affectés seront ajoutés comme membres de ce groupe.';
$string['credits'] = 'Crédits';
$string['credits_progress'] = 'Crédits actuels : {$a->current}/{$a->total}';
$string['credits_requiredcredits'] = 'Crédits requis : {$a}';
$string['customfields'] = 'Champs personnalisés de programme';
$string['customfields_allocation'] = 'Champs personnalisés d’affectation à un programme';
$string['customfieldsettings'] = 'Réglages communs des champs personnalisés de programme';
$string['customfieldvisible:allocated'] = 'Utilisateurs affectés à des programmes';
$string['customfieldvisible:allocatee'] = 'Utilisateur affecté';
$string['customfieldvisible:everyone'] = 'Toute personne pouvant voir les autres détails du programme';
$string['customfieldvisible:viewcapability'] = 'Utilisateurs disposant de la capacité de consulter les programmes';
$string['customfieldvisibleto'] = 'Le contenu du champ est visible pour';
$string['delay_oneunit'] = 'Utilisez une seule unité de temps.';
$string['deleteallocation'] = 'Supprimer l’affectation au programme';
$string['deleteattendance'] = 'Supprimer la présence hors ligne';
$string['deletecourse'] = 'Retirer le cours';
$string['deletecredits'] = 'Retirer les crédits';
$string['deleteset'] = 'Supprimer l’ensemble';
$string['draft'] = 'Brouillon';
$string['draft_cataloguenotice'] = 'Les programmes à l’état de brouillon ne peuvent pas être ajoutés au catalogue, publiez d’abord le programme.';
$string['draft_help'] = 'Les programmes à l’état de brouillon peuvent être configurés de la même manière que les autres programmes, mais aucun utilisateur ne peut y être affecté et le programme ne peut pas être utilisé dans le catalogue ni dans les certifications tant qu’il n’a pas été publié. Un programme publié ne peut pas redevenir un brouillon.';
$string['duedate'] = 'Date limite';
$string['enrolrole'] = 'Rôle dans les cours';
$string['enrolrole_desc'] = 'Sélectionnez le rôle que les programmes utiliseront pour l’inscription aux cours';
$string['errorcontentproblem'] = 'Un problème a été détecté dans la structure du contenu du programme, l’achèvement du programme ne sera pas suivi correctement !';
$string['errorcoursemissing'] = 'Le cours est manquant';
$string['errorcoursesmissing'] = 'Cours manquants : {$a}';
$string['errordifferenttenant'] = 'Impossible d’accéder à un programme d’un autre locataire';
$string['errornomyprograms'] = 'Vous n’êtes affecté à aucun programme.';
$string['errorprogramfrozen'] = 'Le programme ne peut pas être modifié, il est gelé par une opération inachevée.';
$string['event_allocation_archived'] = 'Affectation de l’utilisateur archivée';
$string['event_allocation_completed'] = 'Programme terminé par l’utilisateur';
$string['event_allocation_created'] = 'Utilisateur affecté au programme';
$string['event_allocation_deleted'] = 'Utilisateur désaffecté du programme';
$string['event_allocation_restored'] = 'Affectation de l’utilisateur restaurée';
$string['event_allocation_updated'] = 'Affectation de l’utilisateur au programme mise à jour';
$string['event_allocation_viewed'] = 'Affectation au programme consultée';
$string['event_program_archived'] = 'Programme archivé';
$string['event_program_created'] = 'Programme créé';
$string['event_program_deleted'] = 'Programme supprimé';
$string['event_program_released'] = 'Programme publié';
$string['event_program_restored'] = 'Programme restauré';
$string['event_program_updated'] = 'Programme mis à jour';
$string['event_program_viewed'] = 'Programme consulté';
$string['evidence'] = 'Autre preuve';
$string['evidence_details'] = 'Détails';
$string['evidence_detailsdefault'] = 'Détails par défaut';
$string['evidencedate'] = 'Date d’achèvement selon la preuve';
$string['evidenceupdate'] = 'Modifier l’autre preuve';
$string['evidenceupload'] = 'Déposer des preuves d’achèvement';
$string['evidenceupload_column_ignore'] = 'Non utilisée';
$string['evidenceupload_column_number'] = 'Colonne {$a}';
$string['evidenceupload_columns'] = 'Signification des colonnes';
$string['evidenceupload_columns_headers'] = 'La première ligne contient les noms des colonnes';
$string['evidenceupload_columns_info'] = 'Indiquez ce que contient chaque colonne. Nombre de lignes lues : {$a}.';
$string['evidenceupload_counts'] = 'Prêtes à être mises à jour : {$a->updated}. Ignorées : {$a->skipped}. Problèmes : {$a->error}.';
$string['evidenceupload_done'] = 'Nombre d’utilisateurs dont la preuve d’achèvement a été mise à jour : {$a->updated}. Ignorés : {$a->skipped}.';
$string['evidenceupload_error_ambiguous'] = 'Plusieurs utilisateurs correspondent à « {$a} ».';
$string['evidenceupload_error_archived'] = 'L’affectation de l’utilisateur est archivée.';
$string['evidenceupload_error_columntwice'] = 'Chaque signification de colonne ne peut être utilisée qu’une seule fois.';
$string['evidenceupload_error_columnunknown'] = 'Cette signification de colonne est inconnue.';
$string['evidenceupload_error_date'] = 'Date non valide « {$a} ».';
$string['evidenceupload_error_duplicate'] = 'L’utilisateur figure plusieurs fois dans la liste.';
$string['evidenceupload_error_empty'] = 'Aucune ligne utilisable n’a été trouvée.';
$string['evidenceupload_error_headers'] = 'Indiquez si la première ligne contient les noms des colonnes.';
$string['evidenceupload_error_missing'] = 'Aucun utilisateur ne correspond à « {$a} ».';
$string['evidenceupload_error_nocompletion'] = 'Une colonne doit contenir la date d’achèvement.';
$string['evidenceupload_error_nodatarows'] = 'Hormis les noms des colonnes, il n’y a aucune donnée.';
$string['evidenceupload_error_nodate'] = 'La date d’achèvement est manquante.';
$string['evidenceupload_error_notallocated'] = 'L’utilisateur n’est pas affecté.';
$string['evidenceupload_error_nouser'] = 'Une colonne doit identifier l’utilisateur.';
$string['evidenceupload_error_nouservalue'] = 'La ligne n’identifie aucun utilisateur.';
$string['evidenceupload_error_rowsize'] = 'Toutes les lignes doivent contenir le même nombre de colonnes.';
$string['evidenceupload_failed'] = 'Rien n’a été mis à jour. Lignes présentant un problème : {$a->error}.';
$string['evidenceupload_more_rows'] = 'Nombre de lignes supplémentaires non affichées : {$a}.';
$string['evidenceupload_options'] = 'Options de dépôt';
$string['evidenceupload_refresh'] = 'Actualiser l’aperçu';
$string['evidenceupload_result_error'] = 'Problème';
$string['evidenceupload_result_skipped'] = 'Ignorée';
$string['evidenceupload_result_updated'] = 'Sera mise à jour';
$string['evidenceupload_skip_ambiguous'] = 'Ignorer les lignes correspondant à plusieurs utilisateurs';
$string['evidenceupload_skip_archived'] = 'Ignorer les utilisateurs dont l’affectation est archivée';
$string['evidenceupload_skip_info'] = 'Les lignes présentant un problème bloquent le dépôt, sauf si elles sont ignorées ici. Rien n’est enregistré tant que les données n’ont pas été vérifiées.';
$string['evidenceupload_skip_invalid'] = 'Ignorer les lignes dont l’utilisateur est manquant, dont les dates ne sont pas valides ou dont l’utilisateur figure plusieurs fois dans la liste';
$string['evidenceupload_skip_missing'] = 'Ignorer les lignes sans utilisateur correspondant';
$string['evidenceupload_skip_nodate'] = 'Ignorer les lignes sans date d’achèvement';
$string['evidenceupload_skip_notallocated'] = 'Ignorer les utilisateurs qui ne sont pas affectés';
$string['evidenceupload_source'] = 'Dépôt';
$string['evidenceupload_source_info'] = 'Déposez un fichier CSV ou collez les données. Les utilisateurs peuvent être identifiés par leur nom d’utilisateur, leur adresse de courriel ou leur numéro d’identification ; une colonne doit contenir la date d’achèvement, une autre peut contenir les détails de la preuve.';
$string['export'] = 'Exporter des programmes';
$string['exportfile_programs'] = 'programmes';
$string['exportformat'] = 'Format de fichier';
$string['exportformat_csv'] = 'CSV';
$string['exportformat_json'] = 'JSON';
$string['extdb_query_allocation'] = 'Affectation à un programme';
$string['favourite'] = 'Programme favori';
$string['fixeddate'] = 'À une date fixe';
$string['formatter_allocationlink'] = 'Nom avec lien vers l\'affectation';
$string['importallocationend'] = 'Fin des affectations ({$a})';
$string['importallocationstart'] = 'Début des affectations ({$a})';
$string['importprogramallocation'] = 'Importer les réglages d’affectation';
$string['importprogramallocationconfirmation'] = 'Vous importez les réglages d’affectation du programme __{$a->fullname} / {$a->idnumber} / {$a->category}__.

Veuillez sélectionner tous les réglages que vous souhaitez importer.';
$string['importprogramcontent'] = 'Importer le contenu d’un programme';
$string['importprogramcontentconfirmation'] = 'Vous importez le contenu du programme __{$a->fullname} / {$a->idnumber} / {$a->category}__.';
$string['importprogramdue'] = 'Date limite du programme ({$a})';
$string['importprogramend'] = 'Fin du programme ({$a})';
$string['importprogramstart'] = 'Début du programme ({$a})';
$string['importselectprogram'] = 'Sélectionner un programme';
$string['includesubcontexts'] = 'Inclure les sous-contextes';
$string['invalidallocationdates'] = 'Dates d’affectation au programme non valides';
$string['invalidcompletiondate'] = 'Date d’achèvement du programme non valide';
$string['item'] = 'Élément';
$string['item_create_attendance'] = 'Ajouter une présence hors ligne';
$string['item_create_course'] = 'Ajouter des cours';
$string['item_create_credits'] = 'Ajouter des crédits';
$string['item_create_set'] = 'Ajouter un ensemble';
$string['item_type'] = 'Type d’élément';
$string['item_update_attendance'] = 'Modifier la présence hors ligne';
$string['itemcompletion'] = 'Achèvement de l’élément du programme';
$string['itempoints'] = 'Points';
$string['itemrecalculate'] = 'Recalculer l’achèvement de l’élément';
$string['management'] = 'Gestion des programmes';
$string['management_index_actions'] = 'Actions des programmes';
$string['management_program_allocation_actions'] = 'Actions des réglages d’affectation';
$string['management_program_general_actions'] = 'Actions du programme';
$string['management_program_users_actions'] = 'Actions des utilisateurs';
$string['messageprovider:allocation_notification'] = 'Notification d’affectation à un programme';
$string['messageprovider:approval_reject_notification'] = 'Notification de rejet d’une demande relative à un programme';
$string['messageprovider:approval_request_notification'] = 'Notification de demande d’approbation pour un programme';
$string['messageprovider:cc_supervisor_notification'] = 'Copie des notifications de programme des subordonnés';
$string['messageprovider:completion_notification'] = 'Notification de programme terminé';
$string['messageprovider:deallocation_notification'] = 'Notification de désaffectation d’un programme';
$string['messageprovider:due_notification'] = 'Notification de programme en retard';
$string['messageprovider:duesoon_notification'] = 'Notification de date limite du programme proche';
$string['messageprovider:endcompleted_notification'] = 'Notification de fin d’un programme terminé';
$string['messageprovider:endfailed_notification'] = 'Notification de fin d’un programme échoué';
$string['messageprovider:endsoon_notification'] = 'Notification de date de fin du programme proche';
$string['messageprovider:endverysoon_notification'] = 'Notification de dernier avertissement avant la fin du programme';
$string['messageprovider:reminder_notification'] = 'Notification de rappel hebdomadaire du programme';
$string['messageprovider:reset_notification'] = 'Notification de réinitialisation du programme';
$string['messageprovider:start_notification'] = 'Notification de début du programme';
$string['moveafter'] = 'Déplacer « {$a->item} » après « {$a->target} »';
$string['movebefore'] = 'Déplacer « {$a->item} » avant « {$a->target} »';
$string['moveinto'] = 'Déplacer « {$a->item} » dans « {$a->target} »';
$string['moveitem'] = 'Déplacer l’élément';
$string['moveitemcancel'] = 'Annuler le déplacement';
$string['muprog:addcourse'] = 'Ajouter un cours à des programmes';
$string['muprog:addtocertifications'] = 'Ajouter un programme à des certifications';
$string['muprog:admin'] = 'Administration avancée des programmes';
$string['muprog:allocate'] = 'Affecter des utilisateurs à des programmes';
$string['muprog:clone'] = 'Cloner le contenu et les réglages d’un programme';
$string['muprog:configurecustomfields'] = 'Configurer les champs personnalisés de programme';
$string['muprog:deallocate'] = 'Désaffecter des utilisateurs de programmes';
$string['muprog:delete'] = 'Supprimer des programmes';
$string['muprog:edit'] = 'Ajouter et modifier des programmes';
$string['muprog:export'] = 'Exporter des programmes';
$string['muprog:manageallocation'] = 'Gérer les affectations des utilisateurs';
$string['muprog:manageevidence'] = 'Gérer les autres preuves d’achèvement';
$string['muprog:reset'] = 'Réinitialiser la progression dans un programme';
$string['muprog:takeattendance'] = 'Saisir les présences hors ligne';
$string['muprog:upload'] = 'Déposer des programmes';
$string['muprog:view'] = 'Consulter la gestion des programmes';
$string['muprog:viewuserprograms'] = 'Consulter les programmes des autres utilisateurs';
$string['myprograms'] = 'Mes programmes';
$string['notification_allocation'] = 'Utilisateur affecté';
$string['notification_allocation_body'] = 'Bonjour {$a->user_fullname},

vous avez été affecté au programme « {$a->program_fullname} », la date de début est le {$a->program_startdate}.
';
$string['notification_allocation_description'] = 'Notification envoyée aux utilisateurs lorsqu’ils sont affectés à un programme.';
$string['notification_allocation_subject'] = 'Notification d’affectation à un programme';
$string['notification_cc_supervisor_body'] = 'Bonjour {$a->supervisor_fullname},

une notification a été envoyée à l’utilisateur suivant :

* {$a->subordinate_title} : {$a->user_fullname}
* Type de notification : {$a->notification_name}
* Programme concerné : {$a->program_fullname}

';
$string['notification_cc_supervisor_subject'] = '{$a->supervisor_title} : notification - {$a->program_fullname}';
$string['notification_completion'] = 'Programme terminé';
$string['notification_completion_body'] = 'Bonjour {$a->user_fullname},

vous avez terminé le programme « {$a->program_fullname} ».
';
$string['notification_completion_description'] = 'Notification envoyée aux utilisateurs lorsqu’ils terminent leur programme.';
$string['notification_completion_subject'] = 'Programme terminé';
$string['notification_deallocation'] = 'Utilisateur désaffecté';
$string['notification_deallocation_body'] = 'Bonjour {$a->user_fullname},

vous avez été désaffecté du programme « {$a->program_fullname} ».
';
$string['notification_deallocation_description'] = 'Notification envoyée aux utilisateurs lorsqu’ils sont désaffectés d’un programme.';
$string['notification_deallocation_subject'] = 'Notification de désaffectation d’un programme';
$string['notification_due'] = 'Programme en retard';
$string['notification_due_body'] = 'Bonjour {$a->user_fullname},

l’achèvement du programme « {$a->program_fullname} » était attendu avant le {$a->program_duedate}.
';
$string['notification_due_description'] = 'Notification envoyée aux utilisateurs lorsque l’achèvement de leur programme est en retard.';
$string['notification_due_subject'] = 'L’achèvement du programme est en retard';
$string['notification_duesoon'] = 'Date limite du programme proche';
$string['notification_duesoon_body'] = 'Bonjour {$a->user_fullname},

l’achèvement du programme « {$a->program_fullname} » est attendu le {$a->program_duedate}.
';
$string['notification_duesoon_description'] = 'Notification envoyée aux utilisateurs avant la date limite de leur programme, sauf si le programme est déjà terminé. Le délai avant la date limite est configurable, la valeur par défaut est de 3 jours.';
$string['notification_duesoon_interval'] = 'Délai avant la date limite';
$string['notification_duesoon_subject'] = 'L’achèvement du programme est attendu prochainement';
$string['notification_endcompleted'] = 'Fin d’un programme terminé';
$string['notification_endcompleted_body'] = 'Bonjour {$a->user_fullname},

le programme « {$a->program_fullname} » a pris fin, vous l’aviez déjà terminé.
';
$string['notification_endcompleted_description'] = 'Notification envoyée aux utilisateurs lorsqu’un programme qu’ils ont terminé prend fin.';
$string['notification_endcompleted_subject'] = 'Fin d’un programme terminé';
$string['notification_endfailed'] = 'Fin d’un programme échoué';
$string['notification_endfailed_body'] = 'Bonjour {$a->user_fullname},

le programme « {$a->program_fullname} » a pris fin, vous ne l’avez pas terminé.
';
$string['notification_endfailed_description'] = 'Notification envoyée aux utilisateurs lorsqu’un programme qu’ils n’ont pas terminé prend fin.';
$string['notification_endfailed_subject'] = 'Fin d’un programme échoué';
$string['notification_endsoon'] = 'Date de fin du programme proche';
$string['notification_endsoon_body'] = 'Bonjour {$a->user_fullname},

le programme « {$a->program_fullname} » prendra fin le {$a->program_enddate}.
';
$string['notification_endsoon_description'] = 'Notification envoyée aux utilisateurs avant la date de fin de leur programme, sauf si le programme est déjà terminé. Le délai avant la date de fin est configurable, la valeur par défaut est de 3 jours.';
$string['notification_endsoon_interval'] = 'Délai avant la date de fin';
$string['notification_endsoon_subject'] = 'Le programme prend bientôt fin';
$string['notification_endverysoon'] = 'Dernier avertissement avant la fin du programme';
$string['notification_endverysoon_body'] = 'Bonjour {$a->user_fullname},

**ceci est le dernier avertissement**, le programme « {$a->program_fullname} » prendra fin le {$a->program_enddate} et vous ne l’avez pas encore terminé.

Terminez le programme immédiatement, cela ne sera plus possible après la date de fin.
';
$string['notification_endverysoon_description'] = 'Dernier avertissement envoyé aux utilisateurs peu avant la date de fin de leur programme, sauf si le programme est déjà terminé. Le délai avant la date de fin est configurable, la valeur par défaut est de 1 jour.';
$string['notification_endverysoon_interval'] = 'Délai avant la date de fin';
$string['notification_endverysoon_subject'] = 'Urgent : terminez le programme avant sa fin';
$string['notification_reminder'] = 'Rappel hebdomadaire';
$string['notification_reminder_body'] = 'Bonjour {$a->user_fullname},

nous vous rappelons que vous n’avez pas encore terminé le programme « {$a->program_fullname} ».
';
$string['notification_reminder_description'] = 'Notification hebdomadaire envoyée aux utilisateurs qui n’ont pas encore terminé le programme, pendant 3 mois au maximum après la date de début du programme.';
$string['notification_reminder_subject'] = 'Rappel : achèvement du programme en attente';
$string['notification_reset'] = 'Progression de l’utilisateur réinitialisée';
$string['notification_reset_body'] = 'Bonjour {$a->user_fullname},

votre progression dans le programme « {$a->program_fullname} » a été réinitialisée.
';
$string['notification_reset_description'] = 'Notification envoyée aux utilisateurs lorsque leur progression dans le programme est réinitialisée.';
$string['notification_reset_subject'] = 'Notification de réinitialisation du programme';
$string['notification_start'] = 'Programme commencé';
$string['notification_start_body'] = 'Bonjour {$a->user_fullname},

le programme « {$a->program_fullname} » a commencé.
';
$string['notification_start_description'] = 'Notification envoyée aux utilisateurs lorsque leur programme a commencé.';
$string['notification_start_subject'] = 'Programme commencé';
$string['notificationdates'] = 'Dates des notifications';
$string['notset'] = 'Non défini';
$string['operation_aborted'] = 'L’opération a été interrompue avant d’être terminée.';
$string['operation_courses'] = 'Cours créés : {$a}';
$string['operation_failed'] = 'La duplication de ce programme a commencé le {$a->started} et a échoué après la copie de {$a->done} cours sur {$a->total} : {$a->error} Le programme est gelé. Vous pouvez soit le supprimer avec les cours créés pour lui et dupliquer à nouveau le programme d’origine, soit ignorer l’opération échouée et corriger le programme manuellement.';
$string['operation_running'] = 'Ce programme est en cours de duplication depuis le {$a->started}, {$a->done} cours sur {$a->total} ont été copiés. Le programme ne peut pas être modifié tant que la duplication n’est pas terminée.';
$string['plugindisabled'] = 'Le plugin Inscription par programme est désactivé, les programmes ne fonctionneront pas.

[Activer le plugin maintenant]({$a->url})';
$string['pluginname'] = 'Programmes';
$string['privacy:favourites'] = 'Programmes favoris';
$string['privacy:metadata:core_customfield'] = 'Valeurs des champs personnalisés de l\'affectation';
$string['privacy:metadata:core_favourites'] = 'Programmes marqués comme favoris';
$string['privacy:metadata:field:allocationid'] = 'Identifiant de l’affectation au programme';
$string['privacy:metadata:field:archived'] = 'Indique si l’enregistrement est archivé';
$string['privacy:metadata:field:createdby'] = 'Auteur de la preuve';
$string['privacy:metadata:field:datajson'] = 'Informations sur la demande';
$string['privacy:metadata:field:evidencejson'] = 'Informations sur la preuve d’achèvement';
$string['privacy:metadata:field:issueid'] = 'Identifiant de la délivrance';
$string['privacy:metadata:field:itemid'] = 'Identifiant de l’élément';
$string['privacy:metadata:field:programid'] = 'Identifiant du programme';
$string['privacy:metadata:field:rejectedby'] = 'Auteur du rejet de la demande';
$string['privacy:metadata:field:sourcedatajson'] = 'Informations sur la source de l’affectation';
$string['privacy:metadata:field:sourceid'] = 'Source de l’affectation';
$string['privacy:metadata:field:status'] = 'Statut';
$string['privacy:metadata:field:takenby'] = 'Auteur de la saisie de la présence';
$string['privacy:metadata:field:timeallocated'] = 'Date d’affectation au programme';
$string['privacy:metadata:field:timecompleted'] = 'Date d’achèvement';
$string['privacy:metadata:field:timecreated'] = 'Date de création';
$string['privacy:metadata:field:timedue'] = 'Date limite';
$string['privacy:metadata:field:timeeffective'] = 'Date d’effet';
$string['privacy:metadata:field:timeend'] = 'Date de fin';
$string['privacy:metadata:field:timerejected'] = 'Date du rejet';
$string['privacy:metadata:field:timerequested'] = 'Date de la demande';
$string['privacy:metadata:field:timestart'] = 'Date de début';
$string['privacy:metadata:field:timestarted'] = 'Date de lancement de l’opération';
$string['privacy:metadata:field:userid'] = 'Identifiant de l’utilisateur';
$string['privacy:metadata:table:tool_muprog_allocation'] = 'Informations sur les affectations aux programmes';
$string['privacy:metadata:table:tool_muprog_attendance'] = 'Présence hors ligne';
$string['privacy:metadata:table:tool_muprog_cert_issue'] = 'Certificats délivrés pour les affectations aux programmes';
$string['privacy:metadata:table:tool_muprog_completion'] = 'Achèvements des affectations aux programmes';
$string['privacy:metadata:table:tool_muprog_evidence'] = 'Informations sur les autres preuves d’achèvement';
$string['privacy:metadata:table:tool_muprog_operation'] = 'Opérations longues sur les programmes, telles que la duplication de programmes, et utilisateurs qui les ont lancées';
$string['privacy:metadata:table:tool_muprog_request'] = 'Informations sur les demandes d’affectation';
$string['program'] = 'Programme';
$string['program_actions'] = 'Actions du programme';
$string['program_allocations_edit'] = 'Modifier les affectations';
$string['program_archive'] = 'Archiver le programme';
$string['program_archive_info'] = 'L’archivage d’un programme :

* suspend les inscriptions aux cours du programme,
* supprime du calendrier les événements du programme,
* empêche les modifications du programme,
* et, de manière générale, masque le programme aux utilisateurs ordinaires.

L’archivage est une étape obligatoire avant de pouvoir supprimer un programme.';
$string['program_create'] = 'Ajouter un programme';
$string['program_delete'] = 'Supprimer le programme';
$string['program_delete_info'] = 'Lors de la suppression d’un programme, toutes les données du programme sont supprimées et les utilisateurs sont désinscrits des cours du programme.';
$string['program_draftdefault'] = 'Les nouveaux programmes sont des brouillons';
$string['program_draftdefault_desc'] = 'Valeur par défaut du réglage Brouillon lors de l’ajout manuel de nouveaux programmes.';
$string['program_move'] = 'Déplacer le programme';
$string['program_operation_dismiss'] = 'Ignorer l’opération échouée';
$string['program_operation_dismiss_info'] = 'L’opération ne s’est pas terminée, le programme et ses cours sont incomplets :

* certains cours peuvent être manquants ou n’avoir été copiés que partiellement,
* du contenu du programme peut être manquant.

Une fois l’opération échouée ignorée, le programme peut à nouveau être modifié. Corrigez tout manuellement avant de publier le programme.';
$string['program_release'] = 'Publier le programme';
$string['program_release_info'] = 'La publication d’un programme à l’état de brouillon :

* permet d’affecter des utilisateurs au moyen des sources d’affectation activées,
* ajoute les méthodes d’inscription par programme aux cours du programme,
* permet d’ajouter le programme au catalogue et aux certifications.

Un programme publié ne peut pas redevenir un brouillon.';
$string['program_restore'] = 'Restaurer le programme';
$string['program_restore_info'] = 'La restauration d’un programme annule les modifications effectuées lors de son archivage.

Il est toutefois recommandé de vérifier ensuite tous les réglages du programme et les utilisateurs affectés.';
$string['program_update'] = 'Modifier le programme';
$string['programallocations'] = 'Affectations au programme';
$string['programautofix'] = 'Réparer automatiquement le programme';
$string['programcategory'] = 'Catégorie du programme';
$string['programcompletion'] = 'Date d’achèvement du programme';
$string['programcompletionoverride'] = 'Outrepasser l’achèvement du programme';
$string['programdue'] = 'Date limite du programme';
$string['programdue_date'] = 'Date limite';
$string['programdue_delay'] = 'Date limite après le début';
$string['programdue_help'] = 'La date limite du programme indique quand les utilisateurs sont censés avoir terminé le programme.';
$string['programend'] = 'Fin du programme';
$string['programend_date'] = 'Date de fin du programme';
$string['programend_delay'] = 'Fin après le début';
$string['programend_help'] = 'Les utilisateurs ne peuvent plus entrer dans les cours du programme après la fin du programme.';
$string['programidnumber'] = 'N° d’identification du programme';
$string['programimage'] = 'Image du programme';
$string['programinternalid'] = 'ID interne du programme';
$string['programname'] = 'Nom du programme';
$string['programprogress'] = 'Progression';
$string['programs'] = 'Programmes';
$string['programsearch'] = 'Rechercher des programmes';
$string['programstart'] = 'Début du programme';
$string['programstart_allocation'] = 'Commencer immédiatement après l’affectation';
$string['programstart_date'] = 'Date de début du programme';
$string['programstart_delay'] = 'Différer le début après l’affectation';
$string['programstart_help'] = 'Les utilisateurs ne peuvent pas entrer dans les cours du programme avant le début du programme.';
$string['programstatus'] = 'Statut du programme';
$string['programstatus_archived'] = 'Archivé';
$string['programstatus_archivedcompleted'] = 'Archivé terminé';
$string['programstatus_completed'] = 'Terminé';
$string['programstatus_failed'] = 'Échoué';
$string['programstatus_future'] = 'Pas encore ouvert';
$string['programstatus_open'] = 'Ouvert';
$string['programstatus_overdue'] = 'En retard';
$string['programurl'] = 'URL du programme';
$string['resettype'] = 'Type de réinitialisation';
$string['resettype_deallocate'] = 'Désaffectation du programme uniquement';
$string['resettype_full'] = 'Purge complète des cours';
$string['resettype_none'] = 'Aucun';
$string['resettype_standard'] = 'Purge standard des cours';
$string['scheduling'] = 'Planification';
$string['sequencetype'] = 'Type d’achèvement';
$string['sequencetype_allinanyorder'] = 'Tous dans n’importe quel ordre';
$string['sequencetype_allinorder'] = 'Tous dans l’ordre';
$string['sequencetype_atleast'] = 'Au moins {$a->min}';
$string['sequencetype_minpoints'] = 'Minimum de points : {$a->minpoints}';
$string['set'] = 'Ensemble';
$string['settings'] = 'Réglages des programmes';
$string['source'] = 'Source';
$string['source_active_locked'] = 'La source ne peut pas être désactivée tant que des utilisateurs sont affectés par son intermédiaire.';
$string['source_approval'] = 'Demandes avec approbation';
$string['source_approval_active_desc'] = 'Les utilisateurs demandent leur affectation et les gestionnaires de programmes approuvent ou rejettent les demandes.';
$string['source_approval_allownew'] = 'Autoriser les approbations';
$string['source_approval_allownew_desc'] = 'Autoriser l’ajout de nouvelles sources _demandes avec approbation_ aux programmes';
$string['source_approval_allowrequest'] = 'Autoriser les nouvelles demandes';
$string['source_approval_confirm'] = 'Veuillez confirmer que vous souhaitez demander votre affectation au programme.';
$string['source_approval_daterejected'] = 'Date du rejet';
$string['source_approval_daterequested'] = 'Date de la demande';
$string['source_approval_inactive_desc'] = 'Les utilisateurs ne peuvent pas demander leur affectation, les demandes en attente sont supprimées.';
$string['source_approval_makerequest'] = 'Demander l’accès';
$string['source_approval_notification_approval_reject_body'] = 'Bonjour {$a->user_fullname},

votre demande d’accès au programme « {$a->program_fullname} » a été rejetée.

{$a->reason}
';
$string['source_approval_notification_approval_reject_subject'] = 'Notification de rejet d’une demande relative à un programme';
$string['source_approval_notification_approval_request_body'] = '
L’utilisateur {$a->user_fullname} a demandé l’accès au programme « {$a->program_fullname} ».
';
$string['source_approval_notification_approval_request_subject'] = 'Notification de demande relative à un programme';
$string['source_approval_rejectionreason'] = 'Motif du rejet';
$string['source_approval_request'] = 'Demande';
$string['source_approval_requestallowed'] = 'Les demandes sont autorisées';
$string['source_approval_requestapprove'] = 'Approuver la demande';
$string['source_approval_requestdelete'] = 'Supprimer la demande';
$string['source_approval_requestnotallowed'] = 'Les demandes ne sont pas autorisées';
$string['source_approval_requestpending'] = 'Demande d’accès en attente';
$string['source_approval_requestreject'] = 'Rejeter la demande';
$string['source_approval_requestrejected'] = 'La demande d’accès a été rejetée';
$string['source_approval_requests'] = 'Demandes';
$string['source_cohort'] = 'Affectation automatique par cohorte';
$string['source_cohort_active_desc'] = 'Les membres des cohortes sélectionnées sont affectés automatiquement.';
$string['source_cohort_allownew'] = 'Autoriser l’affectation par cohorte';
$string['source_cohort_allownew_desc'] = 'Autoriser l’ajout de nouvelles sources _affectation automatique par cohorte_ aux programmes';
$string['source_cohort_cohortstoallocate'] = 'Cohortes à affecter';
$string['source_cohort_inactive_desc'] = 'Les membres des cohortes ne sont pas affectés automatiquement, la sélection de cohortes est abandonnée.';
$string['source_extdb'] = 'Affectation par base de données externe';
$string['source_extdb_active_desc'] = 'Les utilisateurs renvoyés par la requête de base de données externe sélectionnée sont affectés automatiquement.';
$string['source_extdb_allownew'] = 'Autoriser la synchronisation avec une base de données externe';
$string['source_extdb_allownew_desc'] = 'La synchronisation avec une base de données externe nécessite la sélection d’une requête prédéfinie.
Pour utiliser cette source d’affectation, les administrateurs du site doivent configurer un serveur de base de données externe et des requêtes dans _Administration du site / Serveur / Bases de données externes_.';
$string['source_extdb_archiveremoved'] = 'Archiver les utilisateurs manquants';
$string['source_extdb_inactive_desc'] = 'Les utilisateurs ne sont pas affectés à partir d’une base de données externe, la sélection de la requête est abandonnée.';
$string['source_extdb_lastsync'] = 'Dernière mise à jour des affectations';
$string['source_extdb_pendingsync'] = 'Mise à jour des affectations en attente';
$string['source_extdb_sync'] = 'Traiter les affectations';
$string['source_extdb_sync_notqueued'] = 'Impossible de demander la mise à jour des affectations';
$string['source_extdb_sync_queued'] = 'Mise à jour des affectations demandée';
$string['source_manual'] = 'Affectation manuelle';
$string['source_manual_active_desc'] = 'Les gestionnaires de programmes affectent les utilisateurs un par un ou les déposent en lot.';
$string['source_manual_allocateusers'] = 'Affecter des utilisateurs';
$string['source_manual_inactive_desc'] = 'Les utilisateurs ne peuvent pas être affectés manuellement.';
$string['source_manual_upload_column_ignore'] = 'Non utilisée';
$string['source_manual_upload_column_number'] = 'Colonne {$a}';
$string['source_manual_upload_columns'] = 'Signification des colonnes';
$string['source_manual_upload_columns_headers'] = 'La première ligne contient les noms des colonnes';
$string['source_manual_upload_columns_info'] = 'Indiquez ce que contient chaque colonne. Nombre de lignes lues : {$a}.';
$string['source_manual_upload_counts'] = 'Prêtes pour l’affectation : {$a->allocated}. Ignorées : {$a->skipped}. Problèmes : {$a->error}.';
$string['source_manual_upload_done'] = 'Nombre d’utilisateurs affectés : {$a->allocated}. Ignorés : {$a->skipped}.';
$string['source_manual_upload_error_allocated'] = 'L’utilisateur est déjà affecté.';
$string['source_manual_upload_error_ambiguous'] = 'Plusieurs utilisateurs correspondent à « {$a} ».';
$string['source_manual_upload_error_columntwice'] = 'Chaque signification de colonne ne peut être utilisée qu’une seule fois.';
$string['source_manual_upload_error_columnunknown'] = 'Cette signification de colonne est inconnue.';
$string['source_manual_upload_error_date'] = 'Date non valide « {$a} ».';
$string['source_manual_upload_error_dates'] = 'Les dates du programme ne sont pas valides.';
$string['source_manual_upload_error_duplicate'] = 'L’utilisateur figure plusieurs fois dans la liste.';
$string['source_manual_upload_error_empty'] = 'Aucune ligne utilisable n’a été trouvée.';
$string['source_manual_upload_error_headers'] = 'Indiquez si la première ligne contient les noms des colonnes.';
$string['source_manual_upload_error_missing'] = 'Aucun utilisateur ne correspond à « {$a} ».';
$string['source_manual_upload_error_nodatarows'] = 'Hormis les noms des colonnes, il n’y a aucune donnée.';
$string['source_manual_upload_error_nouser'] = 'Une colonne doit identifier l’utilisateur.';
$string['source_manual_upload_error_nouservalue'] = 'La ligne n’identifie aucun utilisateur.';
$string['source_manual_upload_error_rowsize'] = 'Toutes les lignes doivent contenir le même nombre de colonnes.';
$string['source_manual_upload_failed'] = 'Aucune affectation n’a été effectuée. Lignes présentant un problème : {$a->error}.';
$string['source_manual_upload_more_rows'] = 'Nombre de lignes supplémentaires non affichées : {$a}.';
$string['source_manual_upload_options'] = 'Options de dépôt';
$string['source_manual_upload_refresh'] = 'Actualiser l’aperçu';
$string['source_manual_upload_result_allocated'] = 'Sera affecté';
$string['source_manual_upload_result_error'] = 'Problème';
$string['source_manual_upload_result_skipped'] = 'Ignorée';
$string['source_manual_upload_skip_allocated'] = 'Ignorer les utilisateurs déjà affectés ou figurant plusieurs fois dans la liste';
$string['source_manual_upload_skip_ambiguous'] = 'Ignorer les lignes correspondant à plusieurs utilisateurs';
$string['source_manual_upload_skip_info'] = 'Les lignes présentant un problème bloquent le dépôt, sauf si elles sont ignorées ici. Rien n’est enregistré tant que les données n’ont pas été vérifiées.';
$string['source_manual_upload_skip_invalid'] = 'Ignorer les lignes comportant des valeurs manquantes ou des dates non valides';
$string['source_manual_upload_skip_missing'] = 'Ignorer les lignes sans utilisateur correspondant';
$string['source_manual_upload_source'] = 'Dépôt';
$string['source_manual_upload_source_info'] = 'Déposez un fichier CSV ou collez les données. Les utilisateurs peuvent être identifiés par leur nom d’utilisateur, leur adresse de courriel ou leur numéro d’identification ; d’autres colonnes peuvent contenir les dates de début, limite et de fin du programme.';
$string['source_manual_uploadusers'] = 'Déposer des affectations';
$string['source_manual_userupload_allocated'] = 'Affecté à « {$a} »';
$string['source_manual_userupload_alreadyallocated'] = 'Déjà affecté à « {$a} »';
$string['source_manual_userupload_invalidprogram'] = 'Impossible d’affecter à « {$a} »';
$string['source_mucertify'] = 'Certifications';
$string['source_mucertify_active_desc'] = 'Les certifications qui utilisent ce programme y affectent automatiquement leurs utilisateurs.';
$string['source_mucertify_allownew'] = 'Autoriser l’affectation par les certifications';
$string['source_mucertify_allownew_desc'] = 'Autoriser l’ajout de nouvelles sources _certification_ aux programmes';
$string['source_mucertify_inactive_desc'] = 'Les certifications ne peuvent pas affecter d’utilisateurs à ce programme.';
$string['source_program'] = 'Programme terminé';
$string['source_program_active_desc'] = 'Les utilisateurs qui terminent le programme sélectionné sont affectés automatiquement.';
$string['source_program_allownew'] = 'Autoriser l’affectation par achèvement d’un programme';
$string['source_program_allownew_desc'] = 'Autoriser l’ajout de nouvelles sources _achèvement d’un programme_ aux programmes';
$string['source_program_completedprogram'] = 'Programme à terminer';
$string['source_program_inactive_desc'] = 'Les utilisateurs ne sont pas affectés après l’achèvement d’un autre programme, la sélection du programme est abandonnée.';
$string['source_selfallocation'] = 'Auto-affectation';
$string['source_selfallocation_active_desc'] = 'Les utilisateurs s’affectent eux-mêmes au programme ; une clef d’accès et une limite du nombre d’utilisateurs sont facultatives.';
$string['source_selfallocation_allocate'] = 'Adhérer';
$string['source_selfallocation_allownew'] = 'Autoriser l’auto-affectation';
$string['source_selfallocation_allownew_desc'] = 'Autoriser l’ajout de nouvelles sources _auto-affectation_ aux programmes';
$string['source_selfallocation_allowsignup'] = 'Autoriser les nouvelles adhésions';
$string['source_selfallocation_confirm'] = 'Veuillez confirmer que vous souhaitez être affecté au programme.';
$string['source_selfallocation_inactive_desc'] = 'Les utilisateurs ne peuvent pas s’affecter eux-mêmes, les réglages d’auto-affectation sont abandonnés.';
$string['source_selfallocation_key'] = 'Clef d’accès';
$string['source_selfallocation_keyrequired'] = 'La clef d’accès est requise';
$string['source_selfallocation_maxusers'] = 'Nombre maximal d’utilisateurs';
$string['source_selfallocation_maxusers_status'] = 'Utilisateurs : {$a->count}/{$a->max}';
$string['source_selfallocation_maxusersreached'] = 'Le nombre maximal d’utilisateurs auto-affectés est déjà atteint';
$string['source_selfallocation_signupallowed'] = 'Les adhésions sont autorisées';
$string['source_selfallocation_signupnotallowed'] = 'Les adhésions ne sont pas autorisées';
$string['taballocation'] = 'Réglages d’affectation';
$string['tabcontent'] = 'Contenu';
$string['tabgeneral'] = 'Général';
$string['tabusers'] = 'Utilisateurs';
$string['tabvisibility'] = 'Visibilité dans le catalogue';
$string['tagarea_tool_muprog_program'] = 'Programmes';
$string['task_extdb_cron'] = 'Cron d’affectation aux programmes par base de données externe';
$string['taskcertificate'] = 'Cron de délivrance des certificats des programmes';
$string['taskcron'] = 'Cron du plugin Programmes';
$string['unlinkeditems'] = 'Éléments non liés';
$string['updateattendance'] = 'Modifier la présence hors ligne';
$string['updatecourse'] = 'Modifier le cours';
$string['updatecredits'] = 'Modifier les crédits';
$string['updatescheduling'] = 'Modifier la planification';
$string['updateset'] = 'Modifier l’ensemble';
$string['updatesource'] = 'Modifier la source « {$a} »';
$string['upload'] = 'Déposer des programmes';
$string['upload_files'] = 'Fichiers';
$string['upload_files_error'] = 'Plusieurs fichiers CSV, un fichier JSON ou une archive Zip sont attendus';
$string['upload_invalidcount'] = 'Enregistrements non valides';
$string['upload_preview'] = 'Aperçu des données';
$string['upload_status'] = 'Statut';
$string['upload_status_invalid'] = 'Non valide';
$string['upload_targetcontext'] = 'Ajouter les programmes dans le contexte';
$string['upload_uploadcount'] = 'Programmes à déposer';
$string['upload_usecategory'] = 'Utiliser la colonne de catégorie pour les contextes';
$string['userprograms'] = 'Programmes de l’utilisateur';
$string['userupload_completion_error'] = 'L’achèvement du programme ne peut pas être mis à jour';
$string['userupload_completion_updated'] = 'L’achèvement du programme a été mis à jour';
