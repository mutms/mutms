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
 * Strings for component 'mod_mubook', language 'es'.
 *
 * NOTE: This Spanish translation was produced automatically by an AI language
 * model and has not yet been reviewed by a human translator. Corrections are
 * welcome.
 *
 * @package    mod_mubook
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['book_actions'] = 'Acciones del libro';
$string['book_print'] = 'Imprimir libro';
$string['book_toc'] = 'Tabla de contenidos';
$string['book_viewall'] = 'Ver todos los capítulos';
$string['chapter_actions'] = 'Acciones del capítulo';
$string['chapter_actions_a'] = 'Acciones del capítulo: {$a}';
$string['chapter_create'] = 'Añadir capítulo';
$string['chapter_delete'] = 'Eliminar capítulo';
$string['chapter_first_a'] = 'Primer capítulo {$a}';
$string['chapter_move'] = 'Mover capítulo';
$string['chapter_next_a'] = 'Capítulo siguiente {$a}';
$string['chapter_position'] = 'Posición del capítulo';
$string['chapter_position_after'] = 'Después de {$a}';
$string['chapter_position_first'] = 'Primer capítulo';
$string['chapter_previous_a'] = 'Capítulo anterior {$a}';
$string['chapter_title'] = 'Título del capítulo';
$string['chapter_update'] = 'Editar capítulo';
$string['chapters_all'] = 'Todos los capítulos';
$string['content_actions_a'] = 'Acciones del contenido {$a}';
$string['content_create'] = 'Añadir contenido';
$string['content_create_a'] = 'Añadir: {$a}';
$string['content_delete'] = 'Eliminar contenido';
$string['content_files'] = 'Archivos';
$string['content_hidden'] = 'Contenido oculto';
$string['content_sortorder'] = 'Posición';
$string['content_text'] = 'Texto';
$string['content_type_disclosure'] = 'Botón Mostrar solución';
$string['content_type_disclosure_hide'] = 'Ocultar solución';
$string['content_type_disclosure_hide_custom'] = 'Texto personalizado para ocultar';
$string['content_type_disclosure_printed'] = 'Solución';
$string['content_type_disclosure_printed_custom'] = 'Texto personalizado para la impresión';
$string['content_type_disclosure_show'] = 'Mostrar solución';
$string['content_type_disclosure_show_custom'] = 'Texto personalizado para mostrar';
$string['content_type_disclosure_target'] = 'Contenido de destino';
$string['content_type_disclosure_target_info'] = 'El botón de mostrar la solución se aplica al contenido siguiente del mismo capítulo.';
$string['content_type_disclosure_target_none'] = 'No existe un elemento siguiente; el botón de mostrar la solución quedará deshabilitado.';
$string['content_type_html'] = 'Texto HTML';
$string['content_type_markdown'] = 'Texto Markdown';
$string['content_type_unknown'] = 'Tipo de contenido desconocido';
$string['content_type_unsafehtml'] = 'HTML sin procesar no seguro';
$string['content_unavailable'] = 'Contenido no disponible';
$string['content_unknowntype'] = 'El contenido no puede mostrarse (tipo de contenido desconocido "{$a}").';
$string['content_unsafetrusted'] = 'Contenido no seguro de confianza';
$string['content_unsafetrusted_confirmation'] = 'Habilítelo únicamente si confía plenamente en el origen de este HTML y de todos los archivos asociados';
$string['content_update'] = 'Editar contenido';
$string['content_update_a'] = 'Editar: {$a}';
$string['contentdefault'] = 'Tipo de contenido predeterminado';
$string['contentdefault_desc'] = 'Tipo de contenido preseleccionado al añadir contenido a un capítulo. Los tipos no seguros no pueden ser el predeterminado.';
$string['event_all_chapters_viewed'] = 'Página de todos los capítulos vista';
$string['event_chapter_created'] = 'Capítulo creado';
$string['event_chapter_deleted'] = 'Capítulo eliminado';
$string['event_chapter_moved'] = 'Capítulo movido';
$string['event_chapter_updated'] = 'Capítulo actualizado';
$string['event_chapter_viewed'] = 'Página de capítulo vista';
$string['event_content_created'] = 'Contenido creado';
$string['event_content_deleted'] = 'Contenido eliminado';
$string['event_content_updated'] = 'Contenido actualizado';
$string['markdown_alert_caution'] = 'Precaución';
$string['markdown_alert_important'] = 'Importante';
$string['markdown_alert_note'] = 'Nota';
$string['markdown_alert_tip'] = 'Consejo';
$string['markdown_alert_warning'] = 'Advertencia';
$string['markdown_html'] = 'Tratamiento del HTML en Markdown';
$string['markdown_html_allow'] = 'Permitir HTML';
$string['markdown_html_escape'] = 'Escapar HTML';
$string['markdown_html_setting'] = 'Tratamiento predeterminado del HTML en Markdown';
$string['markdown_html_setting_desc'] = 'Seleccione el tratamiento predeterminado del HTML en Markdown para los libros interactivos nuevos.';
$string['markdown_html_strip'] = 'Quitar HTML';
$string['markdown_task_completed'] = 'Tarea completada';
$string['markdown_task_notcompleted'] = 'Tarea no completada';
$string['modulename'] = 'Libro interactivo';
$string['modulename_help'] = '#### Características principales
* Capítulos y subcapítulos con tabla de contenidos y navegación al anterior y al siguiente
* Contenido escrito en Markdown o HTML, con fórmulas matemáticas, código y avisos
* Botones para mostrar la solución y contenido oculto para el profesorado
* Todos los capítulos en una sola página, listos para imprimir

#### Formas de usarlo
* Apuntes del curso, libros de texto y manuales
* Ejercicios con soluciones que el alumnado puede mostrar
* Libros escritos junto con el alumnado';
$string['modulename_link'] = 'mod/mubook/view';
$string['modulenameplural'] = 'Libros interactivos';
$string['mubook:addinstance'] = 'Añadir un nuevo libro interactivo';
$string['mubook:editchapter'] = 'Gestionar capítulos';
$string['mubook:editcontent'] = 'Editar el contenido de los capítulos';
$string['mubook:usexss'] = 'Utilizar HTML sin procesar no seguro';
$string['mubook:view'] = 'Ver el contenido del libro';
$string['mubook:viewall'] = 'Ver el libro en una sola página';
$string['mubook:viewhiddencontent'] = 'Ver el contenido oculto';
$string['nocontent'] = 'Todavía no se ha añadido contenido a este libro.';
$string['nocontent_edit'] = 'Active el modo de edición para crear los capítulos del libro.';
$string['numbering'] = 'Numeración de capítulos';
$string['numberingdefault'] = 'Numeración de capítulos predeterminada';
$string['page-mod-mubook-viewall'] = 'Todos los capítulos del libro en una página';
$string['page-mod-mubook-viewchapter'] = 'Un capítulo del libro por página';
$string['page-mod-mubook-x'] = 'Cualquier página del libro interactivo';
$string['pluginadministration'] = 'Administración del libro interactivo';
$string['pluginname'] = 'Libro interactivo';
$string['privacy:metadata'] = 'El módulo Libro interactivo no almacena ningún dato personal.';
$string['restoreothertrustunsafe'] = 'Confiar en el contenido no seguro de otros sitios';
$string['restoreothertrustunsafe_desc'] = 'Por motivos de seguridad no se recomienda confiar en el contenido no seguro de libros restaurado desde otros sitios.

Si se deshabilita, cada instancia de contenido no seguro restaurada a partir de copias de seguridad de otros sitios deberá marcarse manualmente como de confianza.';
$string['subchapter'] = 'Subcapítulo';
$string['subchapter_actions'] = 'Acciones del subcapítulo';
$string['subchapter_actions_a'] = 'Acciones del subcapítulo: {$a}';
$string['subchapter_create'] = 'Añadir subcapítulo';
$string['subchapter_delete'] = 'Eliminar subcapítulo';
$string['subchapter_move'] = 'Mover subcapítulo';
$string['subchapter_position'] = 'Posición del subcapítulo';
$string['subchapter_position_after'] = 'Después de {$a}';
$string['subchapter_position_first'] = 'Primero en "{$a}"';
$string['subchapter_title'] = 'Título del subcapítulo';
$string['subchapter_update'] = 'Editar subcapítulo';
$string['subchapters'] = 'Subcapítulos';
$string['subchapters_delete_a'] = 'Confirmar la eliminación de los subcapítulos (número: {$a})';
$string['subchapters_orphaned'] = 'Subcapítulos huérfanos';
$string['tagarea_mubook_chapter'] = 'Capítulos de libros interactivos';
$string['toc'] = 'Tabla de contenidos';
