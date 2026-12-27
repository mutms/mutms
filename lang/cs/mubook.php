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
 * Strings for component 'mod_mubook', language 'cs'.
 *
 * @package    mod_mubook
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['book_actions'] = 'Akce knihy';
$string['book_print'] = 'Vytisknout knihu';
$string['book_toc'] = 'Obsah';
$string['book_viewall'] = 'Zobrazit všechny kapitoly';
$string['chapter_actions'] = 'Akce kapitoly';
$string['chapter_actions_a'] = 'Akce kapitoly: {$a}';
$string['chapter_create'] = 'Přidat kapitolu';
$string['chapter_delete'] = 'Odstranit kapitolu';
$string['chapter_first_a'] = 'První kapitola {$a}';
$string['chapter_move'] = 'Přesunout kapitolu';
$string['chapter_next_a'] = 'Další kapitola {$a}';
$string['chapter_position'] = 'Pozice kapitoly';
$string['chapter_position_after'] = 'Za kapitolou „{$a}“';
$string['chapter_position_first'] = 'První kapitola';
$string['chapter_previous_a'] = 'Předchozí kapitola {$a}';
$string['chapter_title'] = 'Název kapitoly';
$string['chapter_update'] = 'Upravit kapitolu';
$string['chapters_all'] = 'Všechny kapitoly';
$string['content_actions_a'] = 'Akce obsahu {$a}';
$string['content_create'] = 'Přidat obsah';
$string['content_create_a'] = 'Přidat: {$a}';
$string['content_delete'] = 'Odstranit obsah';
$string['content_files'] = 'Soubory';
$string['content_hidden'] = 'Skrytý obsah';
$string['content_sortorder'] = 'Pozice';
$string['content_text'] = 'Text';
$string['content_type_disclosure'] = 'Tlačítko Zobrazit řešení';
$string['content_type_disclosure_hide'] = 'Skrýt řešení';
$string['content_type_disclosure_hide_custom'] = 'Vlastní popisek pro skrytí';
$string['content_type_disclosure_printed'] = 'Řešení';
$string['content_type_disclosure_printed_custom'] = 'Vlastní popisek pro tisk';
$string['content_type_disclosure_show'] = 'Zobrazit řešení';
$string['content_type_disclosure_show_custom'] = 'Vlastní popisek pro zobrazení';
$string['content_type_disclosure_target'] = 'Cílový obsah';
$string['content_type_disclosure_target_info'] = 'Zobrazení řešení se vztahuje na následující obsah ve stejné kapitole.';
$string['content_type_disclosure_target_none'] = 'Následující prvek neexistuje, zobrazení řešení bude vypnuto.';
$string['content_type_html'] = 'Text HTML';
$string['content_type_markdown'] = 'Text v Markdownu';
$string['content_type_unknown'] = 'Neznámý typ obsahu';
$string['content_type_unsafehtml'] = 'Nebezpečné surové HTML';
$string['content_unavailable'] = 'Nedostupný obsah';
$string['content_unknowntype'] = 'Obsah nelze zobrazit (neznámý typ obsahu „{$a}“).';
$string['content_unsafetrusted'] = 'Důvěryhodný nebezpečný obsah';
$string['content_unsafetrusted_confirmation'] = 'Povolte pouze v případě, že plně důvěřujete zdroji tohoto HTML a všech souvisejících souborů';
$string['content_update'] = 'Upravit obsah';
$string['content_update_a'] = 'Upravit: {$a}';
$string['contentdefault'] = 'Výchozí typ obsahu';
$string['contentdefault_desc'] = 'Typ obsahu předvybraný při přidávání obsahu kapitoly. Nebezpečné typy nemohou být výchozí.';
$string['event_all_chapters_viewed'] = 'Zobrazena stránka se všemi kapitolami';
$string['event_chapter_created'] = 'Kapitola vytvořena';
$string['event_chapter_deleted'] = 'Kapitola odstraněna';
$string['event_chapter_moved'] = 'Kapitola přesunuta';
$string['event_chapter_updated'] = 'Kapitola upravena';
$string['event_chapter_viewed'] = 'Zobrazena stránka kapitoly';
$string['event_content_created'] = 'Obsah vytvořen';
$string['event_content_deleted'] = 'Obsah odstraněn';
$string['event_content_updated'] = 'Obsah upraven';
$string['markdown_alert_caution'] = 'Pozor';
$string['markdown_alert_important'] = 'Důležité';
$string['markdown_alert_note'] = 'Poznámka';
$string['markdown_alert_tip'] = 'Tip';
$string['markdown_alert_warning'] = 'Varování';
$string['markdown_html'] = 'Zpracování HTML v Markdownu';
$string['markdown_html_allow'] = 'Povolit HTML';
$string['markdown_html_escape'] = 'Escapovat HTML';
$string['markdown_html_setting'] = 'Výchozí zpracování HTML v Markdownu';
$string['markdown_html_setting_desc'] = 'Vyberte výchozí zpracování HTML v Markdownu pro nové interaktivní knihy.';
$string['markdown_html_strip'] = 'Odebrat HTML';
$string['markdown_task_completed'] = 'Úkol dokončen';
$string['markdown_task_notcompleted'] = 'Úkol nedokončen';
$string['modulename'] = 'Interaktivní kniha';
$string['modulename_help'] = '#### Hlavní funkce
* Kapitoly a podkapitoly s obsahem a navigací na předchozí a další kapitolu
* Obsah psaný v Markdownu nebo HTML, s matematickými vzorci, kódem a upozorněními
* Tlačítka pro zobrazení řešení a skrytý obsah pro učitele
* Všechny kapitoly na jedné stránce, připravené k tisku

#### Možnosti využití
* Studijní materiály, učebnice a příručky
* Cvičení s řešeními, která si studenti mohou zobrazit
* Knihy psané společně se studenty';
$string['modulename_link'] = 'mod/mubook/view';
$string['modulenameplural'] = 'Interaktivní knihy';
$string['mubook:addinstance'] = 'Přidat novou interaktivní knihu';
$string['mubook:editchapter'] = 'Spravovat kapitoly';
$string['mubook:editcontent'] = 'Upravit obsah kapitol';
$string['mubook:usexss'] = 'Používat nebezpečné surové HTML';
$string['mubook:view'] = 'Zobrazit obsah knihy';
$string['mubook:viewall'] = 'Zobrazit knihu jako jednu stránku';
$string['mubook:viewhiddencontent'] = 'Zobrazit skrytý obsah';
$string['nocontent'] = 'Do této knihy zatím nebyl přidán žádný obsah.';
$string['nocontent_edit'] = 'Kapitoly knihy vytvoříte po zapnutí režimu úprav.';
$string['numbering'] = 'Číslování kapitol';
$string['numberingdefault'] = 'Výchozí číslování kapitol';
$string['page-mod-mubook-viewall'] = 'Všechny kapitoly knihy na jedné stránce';
$string['page-mod-mubook-viewchapter'] = 'Jedna kapitola knihy na stránku';
$string['page-mod-mubook-x'] = 'Libovolná stránka interaktivní knihy';
$string['pluginadministration'] = 'Správa interaktivní knihy';
$string['pluginname'] = 'Interaktivní kniha';
$string['privacy:metadata'] = 'Modul Interaktivní kniha neukládá žádné osobní údaje.';
$string['restoreothertrustunsafe'] = 'Důvěřovat nebezpečnému obsahu z jiných stránek';
$string['restoreothertrustunsafe_desc'] = 'Z bezpečnostních důvodů se nedoporučuje důvěřovat obnovenému nebezpečnému obsahu knih z jiných stránek.

Pokud je tato možnost vypnutá, bude nutné každou instanci nebezpečného obsahu obnovenou ze záloh z jiných stránek ručně označit jako důvěryhodnou.';
$string['subchapter'] = 'Podkapitola';
$string['subchapter_actions'] = 'Akce podkapitoly';
$string['subchapter_actions_a'] = 'Akce podkapitoly: {$a}';
$string['subchapter_create'] = 'Přidat podkapitolu';
$string['subchapter_delete'] = 'Odstranit podkapitolu';
$string['subchapter_move'] = 'Přesunout podkapitolu';
$string['subchapter_position'] = 'Pozice podkapitoly';
$string['subchapter_position_after'] = 'Za podkapitolou „{$a}“';
$string['subchapter_position_first'] = 'První v kapitole „{$a}“';
$string['subchapter_title'] = 'Název podkapitoly';
$string['subchapter_update'] = 'Upravit podkapitolu';
$string['subchapters'] = 'Podkapitoly';
$string['subchapters_delete_a'] = 'Potvrdit odstranění podkapitol (počet: {$a})';
$string['subchapters_orphaned'] = 'Osiřelé podkapitoly';
$string['tagarea_mubook_chapter'] = 'Kapitoly interaktivní knihy';
$string['toc'] = 'Obsah';
