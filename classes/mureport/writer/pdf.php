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

namespace tool_mureport\mureport\writer;

use core\exception\moodle_exception;
use tool_mureport\mureport\export_value;
use tool_mureport\mureport\writer;

/**
 * PDF writer: A4 landscape table with headings repeated on every page, sheets start on a new page.
 *
 * Values are plain text, links only with absolute http and https urls.
 * PDF is meant for narrow reports with a limited number of rows.
 *
 * @package     tool_mureport
 * @copyright   2026 Petr Skoda
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class pdf extends writer {
    /** @var int maximum number of rows in one file */
    public const MAX_ROWS = 5000;
    /** @var float font size in points */
    private const FONT_SIZE = 8;
    /** @var float page margin in mm */
    private const MARGIN = 10;

    /** @var \pdf|null document */
    private ?\pdf $pdf = null;
    /** @var string|null target file */
    private ?string $filepath = null;
    /** @var string[]|null headings of current sheet */
    private ?array $headings = null;
    /** @var float[] column widths of current sheet */
    private array $widths = [];
    /** @var int number of written rows */
    private int $rows = 0;

    #[\Override]
    public static function get_name(): string {
        return get_string('export_pdf', 'tool_mureport');
    }

    #[\Override]
    public function get_extension(): string {
        return 'pdf';
    }

    #[\Override]
    public function get_mimetype(): string {
        return 'application/pdf';
    }

    #[\Override]
    public function supports_sheets(): bool {
        return true;
    }

    #[\Override]
    public function open(string $filepath): void {
        global $CFG;
        require_once($CFG->libdir . '/pdflib.php');

        $this->filepath = $filepath;
        $this->headings = null;
        $this->widths = [];
        $this->rows = 0;
        $this->pdf = new \pdf('L', 'mm', 'A4');
        $this->pdf->setPrintHeader(false);
        $this->pdf->setPrintFooter(false);
        $this->pdf->SetMargins(self::MARGIN, self::MARGIN, self::MARGIN);
        $this->pdf->SetAutoPageBreak(false, self::MARGIN);
        $this->pdf->SetFont(PDF_FONT_NAME_MAIN, '', self::FONT_SIZE);
        $this->pdf->SetFillColor(240, 240, 240);
        $this->pdf->SetDrawColor(200, 200, 200);
        $this->pdf->setCellPaddings(1, 0.75, 1, 0.75);
    }

    #[\Override]
    public function start_sheet(string $name): void {
        $name = trim($name);
        if ($name === '') {
            $name = get_string('export_sheet', 'tool_mureport');
        }
        if ($this->pdf->getNumPages() === 0) {
            $this->pdf->SetTitle($name);
        }
        $this->headings = null;
        $this->widths = [];
        $this->pdf->AddPage();
        $this->pdf->SetFont('', 'B', self::FONT_SIZE + 4);
        $this->pdf->MultiCell(0, 0, $name, 0, 'L', false, 1);
        $this->pdf->SetFont('', '', self::FONT_SIZE);
        $this->pdf->Ln(2);
    }

    #[\Override]
    public function write_row(array $values, bool $heading = false): void {
        if ($this->pdf->getNumPages() === 0) {
            $this->start_sheet('');
        }
        $texts = [];
        foreach ($values as $value) {
            $texts[] = $this->format_text($value);
        }
        if (!$this->widths) {
            $this->widths = $this->get_widths(count($texts));
        }
        if ($heading) {
            $this->headings = $texts;
            $this->write_headings(false);
            return;
        }
        if ($this->rows >= self::MAX_ROWS) {
            throw new moodle_exception('error_exportrowsformat', 'tool_mureport', '', self::MAX_ROWS);
        }
        $this->rows++;

        $height = $this->get_row_height($texts, false);
        if ($this->pdf->GetY() + $height > $this->get_bottom()) {
            $this->pdf->AddPage();
            $this->write_headings(true);
            $height = min($height, $this->get_bottom() - $this->pdf->GetY());
        }
        $x = self::MARGIN;
        $y = $this->pdf->GetY();
        foreach (array_values($values) as $i => $value) {
            $width = $this->widths[$i] ?? 0;
            if (!$width) {
                continue;
            }
            $align = self::is_numeric_value($value) ? 'R' : 'L';
            $this->pdf->MultiCell($width, $height, $texts[$i], 1, $align, false, 0, $x, $y, true, 0, false, true, $height, 'T');
            if ($value->type === export_value::TYPE_LINK && $value->url !== null && self::is_safe_url($value->url)) {
                $this->pdf->Link($x, $y, $width, $height, $value->url);
            }
            $x += $width;
        }
        $this->pdf->SetY($y + $height);
    }

    #[\Override]
    public function close(): void {
        if ($this->pdf->getNumPages() === 0) {
            $this->start_sheet('');
        }
        $this->pdf->Output($this->filepath, 'F');
        $this->pdf = null;
    }

    /**
     * Write column headings, repeated at the top of every page.
     *
     * @param bool $newpage
     */
    private function write_headings(bool $newpage): void {
        if ($this->headings === null) {
            return;
        }
        $this->pdf->SetFont('', 'B', self::FONT_SIZE);
        $height = min($this->get_row_height($this->headings, true), ($this->get_bottom() - $this->pdf->GetY()) / 2);
        if (!$newpage && $this->pdf->GetY() + $height > $this->get_bottom()) {
            $this->pdf->AddPage();
        }
        $x = self::MARGIN;
        $y = $this->pdf->GetY();
        foreach ($this->headings as $i => $text) {
            $width = $this->widths[$i] ?? 0;
            if (!$width) {
                continue;
            }
            $this->pdf->MultiCell($width, $height, $text, 1, 'L', true, 0, $x, $y, true, 0, false, true, $height, 'B');
            $x += $width;
        }
        $this->pdf->SetY($y + $height);
        $this->pdf->SetFont('', '', self::FONT_SIZE);
    }

    /**
     * Returns height of row limited by page height.
     *
     * @param string[] $texts
     * @param bool $heading
     * @return float
     */
    private function get_row_height(array $texts, bool $heading): float {
        $height = 0;
        foreach ($texts as $i => $text) {
            $width = $this->widths[$i] ?? 0;
            if ($width) {
                $height = max($height, $this->pdf->getStringHeight($width, $text, false, true, '', 1));
            }
        }
        return min($height, $this->get_bottom() - self::MARGIN);
    }

    /**
     * Returns equal column widths filling the page width.
     *
     * @param int $count
     * @return float[]
     */
    private function get_widths(int $count): array {
        if ($count === 0) {
            return [];
        }
        $width = ($this->pdf->getPageWidth() - 2 * self::MARGIN) / $count;
        return array_fill(0, $count, $width);
    }

    /**
     * Returns bottom limit of page content.
     *
     * @return float
     */
    private function get_bottom(): float {
        return $this->pdf->getPageHeight() - self::MARGIN;
    }
}
