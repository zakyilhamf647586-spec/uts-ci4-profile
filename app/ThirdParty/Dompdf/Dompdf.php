<?php

namespace Dompdf;

class Dompdf
{
    protected string $html = '';
    protected string $paper = 'A4';
    protected string $orientation = 'portrait';
    protected string $output = '';

    public function loadHtml(string $html): void
    {
        $this->html = $html;
    }

    public function setPaper(string $paper, string $orientation = 'portrait'): void
    {
        $this->paper = $paper;
        $this->orientation = $orientation;
    }

    public function render(): void
    {
        $text = $this->htmlToText($this->html);
        $this->output = $this->buildPdf($text);
    }

    public function output(): string
    {
        return $this->output;
    }

    public function stream(string $filename, array $options = []): void
    {
        if ($this->output === '') {
            $this->render();
        }

        $attachment = $options['Attachment'] ?? true;

        if (! headers_sent()) {
            header('Content-Type: application/pdf');
            header('Content-Length: ' . strlen($this->output));
            $disposition = $attachment ? 'attachment' : 'inline';
            header('Content-Disposition: ' . $disposition . '; filename="' . $filename . '"');
        }

        echo $this->output;
    }

    protected function htmlToText(string $html): string
    {
        $html = preg_replace('~<script\b[^>]*>.*?</script>~is', '', $html);
        $html = preg_replace('~<style\b[^>]*>.*?</style>~is', '', $html);
        $html = str_ireplace(['</tr>', '</p>', '</div>', '</h1>', '</h2>', '</h3>', '<br>', '<br/>', '<br />'], "\n", $html);
        $html = str_ireplace(['</td>', '</th>'], "\t", $html);
        $html = strip_tags($html);
        $html = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $html = preg_replace("/[ \t]+\n/", "\n", $html);
        $html = preg_replace("/\n{3,}/", "\n\n", $html);
        $html = trim($html);

        $lines = [];
        foreach (preg_split("/\r?\n/", $html) as $line) {
            $line = trim($line);
            if ($line === '') {
                $lines[] = '';
                continue;
            }

            $wrapped = wordwrap($line, 90, "\n", true);
            foreach (preg_split("/\r?\n/", $wrapped) as $wrappedLine) {
                $lines[] = trim($wrappedLine);
            }
        }

        $lines = array_values(array_filter($lines, static fn($line) => $line !== '' || true));
        return implode("\n", $lines);
    }

    protected function buildPdf(string $text): string
    {
        $lines = preg_split("/\r?\n/", $text) ?: [];
        $lines = array_map([$this, 'sanitizePdfText'], $lines);

        $maxLinesPerPage = 46;
        $pages = array_chunk($lines, $maxLinesPerPage);
        if (empty($pages)) {
            $pages = [[]];
        }

        $objects = [];
        $objects[] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>"; // 1 = font

        $pageCount = count($pages);

        for ($pageIndex = 0; $pageIndex < $pageCount; $pageIndex++) {
            $pageLines = $pages[$pageIndex];

            $content = "BT\n/F1 12 Tf\n";
            $y = 800;
            foreach ($pageLines as $line) {
                if ($line === '') {
                    $y -= 14;
                    continue;
                }

                $content .= sprintf("1 0 0 1 50 %d Tm\n", $y);
                $content .= '(' . $line . ') Tj
';
                $y -= 14;
            }
            $content .= "ET\n";

            $contentObjNum = 2 + ($pageIndex * 2);
            $pageObjNum = 3 + ($pageIndex * 2);

            $objects[$contentObjNum - 1] = "<< /Length " . strlen($content) . " >>\nstream\n{$content}endstream";
            $objects[$pageObjNum - 1] = sprintf(
                '<< /Type /Page /Parent %d 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 1 0 R >> >> /Contents %d 0 R >>',
                (2 * $pageCount) + 2,
                $contentObjNum
            );
        }

        $pagesObjNum = (2 * $pageCount) + 2;
        $catalogObjNum = (2 * $pageCount) + 3;

        $kids = [];
        for ($pageIndex = 0; $pageIndex < $pageCount; $pageIndex++) {
            $kids[] = (3 + ($pageIndex * 2)) . ' 0 R';
        }

        $objects[$pagesObjNum - 1] = sprintf('<< /Type /Pages /Kids [%s] /Count %d >>', implode(' ', $kids), $pageCount);
        $objects[$catalogObjNum - 1] = sprintf('<< /Type /Catalog /Pages %d 0 R >>', $pagesObjNum);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $index => $obj) {
            $offsets[$index + 1] = strlen($pdf);
            $pdf .= ($index + 1) . " 0 obj\n" . $obj . "\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $pdf .= "xref\n";
        $pdf .= "0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        }
        $pdf .= "trailer\n";
        $pdf .= sprintf("<< /Size %d /Root %d 0 R >>\n", count($objects) + 1, $catalogObjNum);
        $pdf .= "startxref\n";
        $pdf .= $xrefPos . "\n%%EOF";

        return $pdf;
    }

    protected function sanitizePdfText(string $text): string
    {
        $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
        $text = preg_replace('/[^\P{C}\n\t ]/u', '', $text) ?? $text;
        return $text;
    }
}
