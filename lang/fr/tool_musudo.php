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
 * Strings for component 'tool_musudo', language 'fr'.
 *
 * NOTE: This French translation was produced automatically by an AI language
 * model and has not yet been reviewed by a human translator. Corrections are
 * welcome.
 *
 * @package    tool_musudo
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['contextid'] = 'Identifiant du contexte';
$string['error_mfadisabled'] = 'La MFA est requise mais le plugin MFA est désactivé, contactez l’administrateur.';
$string['error_sudo_start'] = 'Impossible de démarrer la session privilégiée.';
$string['event_sudo_ended'] = 'Session privilégiée terminée';
$string['event_sudo_started'] = 'Session privilégiée démarrée';
$string['event_sudoer_created'] = 'Utilisateur privilégié ajouté';
$string['event_sudoer_deleted'] = 'Utilisateur privilégié retiré';
$string['event_sudoer_updated'] = 'Utilisateur privilégié mis à jour';
$string['maxduration'] = 'Durée maximale de la session privilégiée';
$string['maxduration_desc'] = 'Les sessions privilégiées prennent fin automatiquement après cette durée, les modifications s\'appliquent aussi aux sessions actives. Zéro signifie aucune limite.';
$string['mfarequired'] = 'Authentification multifacteur requise';
$string['musudo:view'] = 'Voir les utilisateurs privilégiés';
$string['pluginname'] = 'Sessions privilégiées (alias sudo)';
$string['privacy:metadata:tool_musudo_sudoer:mfarequired'] = 'Authentification multifacteur requise';
$string['privacy:metadata:tool_musudo_sudoer:note'] = 'Remarque';
$string['privacy:metadata:tool_musudo_sudoer:privilegesjson'] = 'Privilèges au format JSON';
$string['privacy:metadata:tool_musudo_sudoer:tableexplanation'] = 'Liste des utilisateurs privilégiés';
$string['privacy:metadata:tool_musudo_sudoer:timecreated'] = 'Date de création';
$string['privacy:metadata:tool_musudo_sudoer:userid'] = 'Utilisateur privilégié';
$string['privilege_delete'] = 'Supprimer le privilège {no}';
$string['privilege_details'] = '{$a->role} dans {$a->context}';
$string['privilege_heading'] = 'Privilège {no}';
$string['privilege_more'] = 'Ajouter un privilège';
$string['privileges'] = 'Privilèges';
$string['settings'] = 'Réglages des sessions privilégiées';
$string['sudo_end'] = 'Terminer la session privilégiée';
$string['sudo_end_expiry'] = 'Terminer la session privilégiée (se termine à {$a})';
$string['sudo_ended'] = 'La session privilégiée est terminée.';
$string['sudo_ended_expired'] = 'La session privilégiée a pris fin car elle a atteint la durée maximale, démarrez-la à nouveau si nécessaire.';
$string['sudo_ended_mfa'] = 'La session privilégiée a pris fin car elle nécessite désormais une vérification MFA, relancez-la si nécessaire.';
$string['sudo_ended_removed'] = 'La session privilégiée a pris fin car vos privilèges ont été retirés.';
$string['sudo_ended_switched'] = 'La session privilégiée a pris fin car vous avez changé de rôle dans un contexte privilégié.';
$string['sudo_expiry'] = 'Elle se termine automatiquement à {$a}.';
$string['sudo_maxduration'] = 'La session privilégiée se termine automatiquement après {$a}.';
$string['sudo_start'] = 'Démarrer la session privilégiée';
$string['sudo_started'] = 'La session privilégiée a démarré.';
$string['sudoer'] = 'Utilisateur privilégié';
$string['sudoer_create'] = 'Ajouter un utilisateur privilégié';
$string['sudoer_delete'] = 'Retirer l’utilisateur privilégié';
$string['sudoer_note'] = 'Remarque';
$string['sudoer_update'] = 'Modifier l’utilisateur privilégié';
$string['sudoers'] = 'Utilisateurs privilégiés';
$string['tenant'] = 'Locataire';
$string['warning_mfadisabled'] = 'Certains utilisateurs privilégiés nécessitent la MFA, mais le <a href="{$a}">plugin MFA</a> est désactivé. Ils ne peuvent pas démarrer de sessions privilégiées.';
