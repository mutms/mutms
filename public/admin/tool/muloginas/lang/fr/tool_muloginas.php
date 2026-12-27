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
 * Strings for component 'tool_muloginas', language 'fr'.
 *
 * NOTE: This French translation was produced automatically by an AI language
 * model and has not yet been reviewed by a human translator. Corrections are
 * welcome.
 *
 * @package    tool_muloginas
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['creatingtoken'] = 'Préparation du jeton « Se connecter sous ce nom »...';
$string['error_incognitoproblem'] = 'Erreur lors de l’initialisation de la session « Se connecter sous ce nom », assurez-vous que toutes les fenêtres de navigation privée sont fermées et réessayez.';
$string['error_invalidrequest'] = 'Requête « Se connecter sous ce nom » non valide détectée.';
$string['error_linkexpired'] = 'Le lien « Se connecter sous ce nom » est échu, réessayez si nécessaire.';
$string['error_notincognito'] = 'Le lien « Se connecter sous ce nom » n’a pas été ouvert dans une nouvelle fenêtre de navigation privée.';
$string['info_heading'] = '« Se connecter sous ce nom » sur {$a}';
$string['loggedinas'] = 'Vous êtes maintenant connecté en tant qu’utilisateur « {$a} », déconnectez-vous ou fermez cette fenêtre lorsque vous avez terminé.';
$string['loggedoutprev'] = 'La session « Se connecter sous ce nom » précédente de l’utilisateur « {$a} » a été terminée.';
$string['loginas'] = 'Se connecter sous ce nom (dans une nouvelle fenêtre de navigation privée)';
$string['loginas_a'] = 'Se connecter en tant que « {$a} »';
$string['logoutinfo'] = 'Session « Se connecter sous ce nom » terminée, fermez cette fenêtre pour continuer.';
$string['messageprovider:loginas_notification'] = 'Notification lorsque quelqu’un se connecte sous votre nom';
$string['muloginas:loginas'] = 'Se connecter sous ce nom dans une fenêtre de navigation privée';
$string['notification_body'] = '{$a->realuser} s’est connecté sous votre nom sur {$a->site} le {$a->time}.';
$string['notification_subject'] = '{$a->realuser} s’est connecté sous votre nom';
$string['notifytarget'] = 'Notifier les utilisateurs cibles';
$string['notifytarget_desc'] = 'Envoyer une notification aux utilisateurs lorsque quelqu’un se connecte sous leur nom dans une fenêtre de navigation privée.';
$string['pluginname'] = 'Se connecter sous ce nom dans une fenêtre de navigation privée';
$string['popup_link'] = 'Faites un clic droit sur ce lien et sélectionnez <strong>Ouvrir le lien dans une fenêtre de navigation privée</strong> ou une option similaire.';
$string['privacy:metadata'] = 'Le plugin Se connecter sous ce nom n’enregistre que des jetons de requête de courte durée, supprimés automatiquement en quelques jours';
$string['privacy:metadata:targetuserid'] = 'Identifiant de l’utilisateur cible';
$string['privacy:metadata:tool_muloginas_request:tableexplanation'] = 'Jetons des requêtes « Se connecter sous ce nom »';
$string['privacy:metadata:userid'] = 'Identifiant de l’utilisateur';
$string['taskcron'] = 'Tâche de nettoyage des jetons « Se connecter sous ce nom »';
