<?php

namespace App\Support;

/**
 * Minimal dependency-free PDF writer (A4, Helvetica) used by the seeders to
 * generate sample brochures. For real catalogs, upload designed PDFs in the admin.
 */
class SimplePdf
{
    private const WIDTH = 595;
    private const HEIGHT = 842;
    private const MARGIN = 56;

    /** @var list<array{text:string,size:int,bold:bool,gap:int}> */
    private array $lines = [];

    public function heading(string $text): static
    {
        return $this->add($text, 18, true, 28);
    }

    public function subheading(string $text): static
    {
        return $this->add($text, 12, true, 22);
    }

    public function text(string $text, int $size = 10): static
    {
        foreach ($this->wrap($text, $size) as $line) {
            $this->add($line, $size, false, $size + 5);
        }

        return $this;
    }

    public function spacer(int $height = 10): static
    {
        return $this->add('', 1, false, $height);
    }

    public function render(): string
    {
        $pages = $this->paginate();
        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        $kids = [];
        $next = 5;
        foreach ($pages as $stream) {
            $pageId = $next++;
            $contentId = $next++;
            $kids[] = "{$pageId} 0 R";
            $objects[$pageId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' . self::WIDTH . ' ' . self::HEIGHT . "] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$contentId} 0 R >>";
            $objects[$contentId] = '<< /Length ' . strlen($stream) . " >>\nstream\n{$stream}\nendstream";
        }
        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . count($kids) . ' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= 'xref' . "\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf . 'trailer << /Size ' . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
    }

    private function add(string $text, int $size, bool $bold, int $gap): static
    {
        $this->lines[] = compact('text', 'size', 'bold', 'gap');

        return $this;
    }

    /** @return list<string> one content stream per page */
    private function paginate(): array
    {
        $pages = [];
        $stream = '';
        $y = self::HEIGHT - self::MARGIN;

        foreach ($this->lines as $line) {
            if ($y - $line['gap'] < self::MARGIN) {
                $pages[] = $stream;
                $stream = '';
                $y = self::HEIGHT - self::MARGIN;
            }
            $y -= $line['gap'];
            if ($line['text'] !== '') {
                $font = $line['bold'] ? 'F2' : 'F1';
                $stream .= "BT /{$font} {$line['size']} Tf " . self::MARGIN . " {$y} Td (" . $this->escape($line['text']) . ") Tj ET\n";
            }
        }

        $pages[] = $stream;

        return $pages;
    }

    private function wrap(string $text, int $size): array
    {
        // Helvetica averages ~0.5em per glyph.
        $max = (int) floor((self::WIDTH - 2 * self::MARGIN) / ($size * 0.5));

        return explode("\n", wordwrap($text, $max, "\n", true));
    }

    private function escape(string $text): string
    {
        $text = strtr($text, ['₹' => 'Rs ', '°' => ' deg', '—' => '-', '–' => '-', '•' => '-', '’' => "'", '“' => '"', '”' => '"']);
        $text = (string) iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);

        return strtr($text, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);
    }
}
