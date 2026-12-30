<?php
namespace App\Support;

/**
 * Colorful professional A4 PDF for Customer Ledger — invoice wala style.
 * SBT logo circle, Urdu naam, aligned header, table form lines ke saath.
 * Dependency-free raw PDF (koi package nahi chahiye), save karke WhatsApp send.
 */
class CustomerLedgerPdf
{
    private const NAVY = '0.027 0.122 0.302';
    private const EMERALD = '0.02 0.59 0.41';
    private const GREEN = '0.082 0.502 0.239';
    private const GREY = '0.29 0.33 0.41';
    private const DARK = '0.07 0.09 0.15';
    private const LINE = '0.78 0.83 0.90';
    // Column x-edges: S.No | Date | Transaction | Qty | Memo | Debit | Credit | Running Total
    private const COLS = [36, 68, 130, 202, 234, 362, 427, 492, 559];

    public static function make(array $d): string
    {
        $rows = [];
        $rows[] = ['-', $d['from']->format('d-M-Y'), 'OB', '-', 'Opening Balance', '-', '-', number_format($d['opening'], 2), 'open'];
        foreach ($d['entries'] as $i => $e) {
            $rows[] = [(string) ($i + 1), $e['date']->format('d-M-Y'), $e['no'], $e['qty'] ? (string) $e['qty'] : '-',
                $e['memo'], $e['debit'] ? number_format($e['debit'], 2) : '-',
                $e['credit'] ? number_format($e['credit'], 2) : '-', number_format($e['running'], 2), $i % 2 ? 'alt' : 'row'];
        }

        $pages = [];
        $first = true;
        $idx = 0;
        $total = count($rows);
        do {
            $perPage = $first ? 21 : 32;
            $chunk = array_slice($rows, $idx, $perPage);
            $idx += count($chunk);
            $isLast = $idx >= $total;
            $pages[] = self::page($d, $chunk, $first, $isLast, count($pages) + 1);
            $first = false;
        } while (! $isLast);

        return self::assemble($pages, self::logoImage($d['logoPath'] ?? null));
    }

    private static function page(array $d, array $rows, bool $first, bool $isLast, int $pageNo): string
    {
        $c = $d['item'];
        $s = '';
        if ($first) {
            $s .= self::header($d);
            // CUSTOMER LEDGER band — invoice band style
            $s .= self::rect(36, 648, 523, 34, self::NAVY);
            $s .= self::rect(36, 648, 8, 34, self::EMERALD);
            $s .= self::rect(551, 648, 8, 34, self::EMERALD);
            $s .= self::text('CUSTOMER LEDGER', 297.5, 660, 17, true, '1 1 1', 'center');
            $s .= self::text('Period: '.$d['from']->format('d-M-Y').' to '.$d['to']->format('d-M-Y'), 297.5, 634, 10, true, self::GREY, 'center');
            // Meta box
            $s .= self::rect(36, 578, 523, 44, '0.97 0.98 1', self::LINE);
            $s .= self::text('Customer', 48, 608, 8, true, self::GREY);
            $s .= self::text(self::fit($c->name, 150, 13), 48, 590, 13, true, self::NAVY);
            $s .= self::text('WhatsApp', 212, 608, 8, true, self::GREY);
            $s .= self::text($c->whatsapp ?: ($c->phone ?: '-'), 212, 590, 11, true, self::DARK);
            $s .= self::text('Address', 318, 608, 8, true, self::GREY);
            $s .= self::text(self::fit($c->address ?: '-', 118, 10), 318, 590, 10, true, self::DARK);
            $s .= self::rect(446, 578, 113, 44, self::NAVY);
            $s .= self::text('Closing Balance', 502.5, 608, 8, true, '0.75 0.85 1', 'center');
            $s .= self::text('Rs '.number_format($d['closing'], 2), 502.5, 590, 12, true, '1 1 1', 'center');
            $y = 562;
        } else {
            $s .= self::rect(36, 786, 523, 26, self::NAVY);
            $s .= self::rect(36, 786, 8, 26, self::EMERALD);
            $s .= self::text('SANAN BATTERY TRADERS — CUSTOMER LEDGER', 297.5, 795, 12, true, '1 1 1', 'center');
            $y = 770;
        }

        // Table header
        $heads = ['S.No', 'Date', 'Transaction', 'Qty', 'Memo / Description', 'Debit (Rs)', 'Credit (Rs)', 'Running Total'];
        $s .= self::rect(36, $y - 22, 523, 22, self::NAVY);
        foreach ($heads as $i => $h) {
            $align = $i >= 5 ? 'right' : ($i === 4 ? 'left' : 'center');
            $x = $align === 'right' ? self::COLS[$i + 1] - 6 : ($align === 'left' ? self::COLS[$i] + 6 : (self::COLS[$i] + self::COLS[$i + 1]) / 2);
            $s .= self::text($h, $x, $y - 15, 8.5, true, '1 1 1', $align);
        }
        $s .= self::grid($y, $y - 22);
        $y -= 22;

        foreach ($rows as $r) {
            $h = 20;
            $fill = $r[8] === 'open' ? '0.93 0.96 1' : ($r[8] === 'alt' ? '0.96 0.98 1' : '1 1 1');
            $s .= self::rect(36, $y - $h, 523, $h, $fill);
            $bold = $r[8] === 'open';
            for ($i = 0; $i < 8; $i++) {
                $align = $i >= 5 ? 'right' : ($i === 4 || $i === 2 ? 'left' : 'center');
                $w = self::COLS[$i + 1] - self::COLS[$i] - 10;
                $val = self::fit((string) $r[$i], $w, 9);
                $x = $align === 'right' ? self::COLS[$i + 1] - 6 : ($align === 'left' ? self::COLS[$i] + 6 : (self::COLS[$i] + self::COLS[$i + 1]) / 2);
                $color = $i === 7 ? self::NAVY : self::DARK;
                $s .= self::text($val, $x, $y - 14, 9, $bold || $i === 7, $color, $align);
            }
            $s .= self::grid($y, $y - $h);
            $y -= $h;
        }

        if ($isLast) {
            $h = 24;
            $s .= self::rect(36, $y - $h, 523, $h, self::EMERALD);
            $s .= self::text('Report Totals — Balance Due', 42, $y - 16, 10, true, '1 1 1');
            $s .= self::text(number_format($d['totalDebit'], 2), self::COLS[6] - 6, $y - 16, 10, true, '1 1 1', 'right');
            $s .= self::text(number_format($d['totalCredit'], 2), self::COLS[7] - 6, $y - 16, 10, true, '1 1 1', 'right');
            $s .= self::text(number_format($d['closing'], 2), self::COLS[8] - 6, $y - 16, 10, true, '1 1 1', 'right');
            $s .= self::grid($y, $y - $h, [36, 362, 427, 492, 559]);
            $y -= $h + 22;
            $s .= self::text('Prepared by: Sanan Battery Traders | Computer Generated Ledger', 36, $y, 8.5, false, self::GREY);
            $queries = \App\Models\Setting::companyWhatsapp();
            $s .= self::text('E & OE. Please verify your balance.'.($queries ? ' Queries: '.$queries : ''), 559, $y, 8.5, false, self::GREY, 'right');
        }
        $s .= self::text('Page '.$pageNo, 297.5, 28, 8.5, false, self::GREY, 'center');
        return $s;
    }

    /** Invoice wala header: SBT logo left, naam/Urdu/address/numbers/IBAN center aligned. */
    private static function header(array $d): string
    {
        $s = '';
        $s .= self::rect(0, 836, 595, 6, self::EMERALD);
        // Main ledger page wala hi logo: Settings uploaded logo ho to wohi image,
        // warna default Design 10 SBT circle (logo-circle.svg jaisa).
        if (! empty($d['logoPath']) && self::logoImage($d['logoPath'])) {
            $s .= 'q 92 0 0 92 40 716 cm /Logo Do Q'."\n";
        } else {
            $s .= self::circle(86, 762, 46, '0.016 0.086 0.227', '0.114 0.306 0.847', 1.5);
            $s .= self::arc(86, 762, 30, 55, 305, '0.85 0.89 0.94', 4);
            $s .= self::arc(86, 762, 31, 195, 345, '0.133 0.773 0.369', 4.5);
            $s .= self::text('SBT', 86, 756, 24, true, '0.96 0.98 1', 'center');
            $s .= self::text('SANAN BATTERY TRADERS', 86, 734, 4.6, true, '1 1 1', 'center');
        }
        // Center block (logo ke right, page center se thora right)
        $cx = 352;
        $s .= self::text('SANAN BATTERY TRADERS', $cx, 792, 24, true, self::NAVY, 'center');
        // Urdu naam image (725x107) centered
        $uw = 196; $uh = $uw * 107 / 725;
        $s .= 'q '.$uw.' 0 0 '.round($uh, 2).' '.round($cx - $uw / 2, 2).' 748 cm /Urdu Do Q'."\n";
        // Empty means empty: jo Settings mein khaali hai woh PDF par bhi nahi ayega.
        if (\App\Models\Setting::companyAddress() === 'ایڈریس: دکان نمبر 2، مشترکہ مارکیٹ، نزد Daewoo بس اڈہ، حاجی کیمپ، پشاور') {
            // Card wala Urdu address PDF mein image ki tarah (sequence card wali hi)
            $aw = 440; $ah = $aw * 110 / 1298;
            $s .= 'q '.$aw.' 0 0 '.round($ah, 2).' '.round($cx - $aw / 2, 2).' 726 cm /UrduAddr Do Q'."\n";
        } elseif (\App\Models\Setting::companyAddress()) {
            $s .= self::text(\App\Models\Setting::companyAddress(), $cx, 734, 10.5, true, self::DARK, 'center');
        }
        // Pehle number ke saath WhatsApp icon, doosre ke saath phone icon — sirf jab number ho
        $nums = [];
        if (\App\Models\Setting::companyWhatsapp()) $nums[] = ['wa', \App\Models\Setting::companyWhatsapp()];
        if (\App\Models\Setting::companyPhone()) $nums[] = ['ph', \App\Models\Setting::companyPhone()];
        if ($nums) {
            $totalW = -18;
            foreach ($nums as $n) $totalW += 16 + self::width($n[1], 11.5) + 18;
            $x = $cx - $totalW / 2;
            foreach ($nums as $n) {
                $s .= $n[0] === 'wa' ? self::whatsappIcon($x + 6, 722) : self::phoneIcon($x + 6, 722);
                $s .= self::text($n[1], $x + 16, 718, 11.5, true, $n[0] === 'wa' ? self::GREEN : self::NAVY);
                $x += 16 + self::width($n[1], 11.5) + 18;
            }
        }
        // IBAN pill — sirf jab bank/IBAN Settings mein ho
        $iban = trim(\App\Models\Setting::bankName().(\App\Models\Setting::bankIban() ? ' IBAN: '.\App\Models\Setting::bankIban() : ''));
        if ($iban) {
            $iw = self::width($iban, 10.5) + 28;
            $s .= self::rect($cx - $iw / 2, 690, $iw, 20, '1 0.96 0.85', '0.92 0.75 0.35');
            $s .= self::text($iban, $cx, 697, 10.5, true, self::NAVY, 'center');
        }
        $s .= self::line(36, 684, 559, 684, self::NAVY, 2);
        return $s;
    }


    private static function arc(float $cx, float $cy, float $r, float $a1, float $a2, string $color, float $w): string
    {
        $s = "$color RG $w w 1 J\n";
        $steps = 24;
        for ($i = 0; $i <= $steps; $i++) {
            $a = deg2rad($a1 + ($a2 - $a1) * $i / $steps);
            $x = round($cx + $r * cos($a), 2); $y = round($cy + $r * sin($a), 2);
            $s .= "$x $y ".($i === 0 ? 'm' : 'l')."\n";
        }
        return $s."S\n";
    }

    /** WhatsApp icon: green circle + white handset + chhoti tail. */
    private static function whatsappIcon(float $cx, float $cy): string
    {
        $s = self::circle($cx, $cy, 7, '0.145 0.827 0.4', null, 0);
        $s .= '0.145 0.827 0.4 rg '.round($cx - 5, 2).' '.round($cy - 6, 2).' m '.round($cx - 7.5, 2).' '.round($cy - 9.5, 2).' l '.round($cx - 1.5, 2).' '.round($cy - 7.5, 2)." l f\n";
        return $s.self::handset($cx, $cy);
    }

    /** Phone icon: navy circle + white handset. */
    private static function phoneIcon(float $cx, float $cy): string
    {
        return self::circle($cx, $cy, 7, self::NAVY, null, 0).self::handset($cx, $cy);
    }

    private static function handset(float $cx, float $cy): string
    {
        // Simple white telephone handset shape (rotated classic receiver)
        $pts = [[-3.6, 3.4], [-1.8, 3.9], [-1.2, 1.8], [-2.2, 0.9], [-0.6, -1.2], [0.9, -2.2], [1.8, -1.2], [3.9, -1.8], [3.4, -3.6], [1.6, -3.9], [-1.4, -2.4], [-3.4, 0.6], [-3.9, 1.6]];
        $s = "1 1 1 rg\n";
        foreach ($pts as $i => $pt) {
            $s .= round($cx + $pt[0], 2).' '.round($cy + $pt[1], 2).' '.($i === 0 ? 'm' : 'l')."\n";
        }
        return $s."h f\n";
    }

    /** Uploaded logo image ko PDF XObject data mein badlo (JPG direct, PNG GD se). */
    private static function logoImage(?string $path): ?array
    {
        static $cache = [];
        if (! $path || ! is_file($path)) return null;
        if (array_key_exists($path, $cache)) return $cache[$path];
        $result = null;
        $info = @getimagesize($path);
        if ($info) {
            [$w, $h, $type] = $info;
            if ($type === IMAGETYPE_JPEG) {
                $result = ['w' => $w, 'h' => $h, 'filter' => 'DCTDecode', 'data' => file_get_contents($path), 'alpha' => null];
            } elseif (function_exists('imagecreatefromstring')) {
                $im = @imagecreatefromstring(file_get_contents($path));
                if ($im) {
                    $rgb = ''; $alpha = ''; $hasAlpha = false;
                    for ($y = 0; $y < $h; $y++) {
                        for ($x = 0; $x < $w; $x++) {
                            $c = imagecolorat($im, $x, $y);
                            $a = ($c >> 24) & 0x7F;
                            if ($a > 0) $hasAlpha = true;
                            $rgb .= chr(($c >> 16) & 0xFF).chr(($c >> 8) & 0xFF).chr($c & 0xFF);
                            $alpha .= chr(255 - (int) round($a * 255 / 127));
                        }
                    }
                    $result = ['w' => $w, 'h' => $h, 'filter' => 'FlateDecode', 'data' => gzcompress($rgb), 'alpha' => $hasAlpha ? gzcompress($alpha) : null];
                }
            }
        }
        return $cache[$path] = $result;
    }

    private static function grid(float $top, float $bottom, ?array $cols = null): string
    {
        $s = self::LINE.' RG 0.6 w'."\n";
        foreach ($cols ?? self::COLS as $x) {
            $s .= "$x $bottom m $x $top l S\n";
        }
        $s .= '36 '.$bottom.' m 559 '.$bottom." l S\n";
        $s .= '36 '.$top.' m 559 '.$top." l S\n";
        return $s;
    }

    private static function rect(float $x, float $y, float $w, float $h, ?string $fill, ?string $stroke = null): string
    {
        $s = '';
        if ($fill) $s .= "$fill rg\n";
        if ($stroke) $s .= "$stroke RG 0.8 w\n";
        $op = $fill && $stroke ? 'B' : ($fill ? 'f' : 'S');
        $s .= round($x, 2).' '.round($y, 2).' '.round($w, 2).' '.round($h, 2)." re $op\n";
        return $s;
    }

    private static function line(float $x1, float $y1, float $x2, float $y2, string $color, float $w): string
    {
        return "$color RG $w w $x1 $y1 m $x2 $y2 l S\n";
    }

    private static function circle(float $cx, float $cy, float $r, ?string $fill, ?string $stroke, float $w): string
    {
        $k = 0.5523 * $r;
        $s = '';
        if ($fill) $s .= "$fill rg\n";
        if ($stroke) $s .= "$stroke RG $w w\n";
        $op = $fill && $stroke ? 'B' : ($fill ? 'f' : 'S');
        $p = fn ($x, $y) => round($x, 2).' '.round($y, 2);
        $s .= $p($cx + $r, $cy)." m\n";
        $s .= $p($cx + $r, $cy + $k).' '.$p($cx + $k, $cy + $r).' '.$p($cx, $cy + $r)." c\n";
        $s .= $p($cx - $k, $cy + $r).' '.$p($cx - $r, $cy + $k).' '.$p($cx - $r, $cy)." c\n";
        $s .= $p($cx - $r, $cy - $k).' '.$p($cx - $k, $cy - $r).' '.$p($cx, $cy - $r)." c\n";
        $s .= $p($cx + $k, $cy - $r).' '.$p($cx + $r, $cy - $k).' '.$p($cx + $r, $cy)." c $op\n";
        return $s;
    }

    private static function text(string $t, float $x, float $y, float $size, bool $bold, string $color, string $align = 'left'): string
    {
        $t = self::ascii($t);
        if ($align === 'center') $x -= self::width($t, $size) / 2;
        if ($align === 'right') $x -= self::width($t, $size);
        $esc = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $t);
        $font = $bold ? 'F2' : 'F1';
        return "BT $color rg /$font $size Tf ".round($x, 2)." $y Td ($esc) Tj ET\n";
    }

    /** Helvetica approx width (em fractions) — alignment ke liye. */
    private static function width(string $t, float $size): float
    {
        $w = 0;
        foreach (str_split($t) as $ch) {
            $w += match (true) {
                $ch === ' ' => 0.278,
                ctype_digit($ch) => 0.556,
                str_contains('.,:;|!iIlj', $ch) => 0.278,
                str_contains('ftr-()/', $ch) => 0.333,
                str_contains('mwMW', $ch) => 0.889,
                ctype_upper($ch) => 0.667,
                default => 0.5,
            };
        }
        return $w * $size;
    }

    private static function fit(string $t, float $maxW, float $size): string
    {
        $t = self::ascii($t);
        while ($t !== '' && self::width($t, $size) > $maxW) {
            $t = substr($t, 0, -1);
        }
        return $t;
    }

    private static function ascii(string $s): string
    {
        $s = str_replace('•', '-', $s);
        $out = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
        return $out === false ? '' : $out;
    }

    private static function assemble(array $pageStreams, ?array $logo = null): string
    {
        $objects = [];
        // 1 catalog, 2 pages, 3 helvetica, 4 helvetica-bold, 5 urdu image, 6 urdu alpha
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';
        $rgb = base64_decode(self::urduRgb());
        $alpha = base64_decode(self::urduAlpha());
        $objects[6] = "<< /Type /XObject /Subtype /Image /Width 725 /Height 107 /ColorSpace /DeviceGray /BitsPerComponent 8 /Filter /FlateDecode /Length ".strlen($alpha)." >>\nstream\n".$alpha."\nendstream";
        $objects[5] = "<< /Type /XObject /Subtype /Image /Width 725 /Height 107 /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /FlateDecode /SMask 6 0 R /Length ".strlen($rgb)." >>\nstream\n".$rgb."\nendstream";
        $aRgb = base64_decode(self::urduAddrRgb());
        $aAlpha = base64_decode(self::urduAddrAlpha());
        $objects[7] = "<< /Type /XObject /Subtype /Image /Width 1298 /Height 110 /ColorSpace /DeviceGray /BitsPerComponent 8 /Filter /FlateDecode /Length ".strlen($aAlpha)." >>\nstream\n".$aAlpha."\nendstream";
        $objects[8] = "<< /Type /XObject /Subtype /Image /Width 1298 /Height 110 /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /FlateDecode /SMask 7 0 R /Length ".strlen($aRgb)." >>\nstream\n".$aRgb."\nendstream";
        $next = 9;
        $logoRef = '';
        if ($logo) {
            $alphaRef = '';
            if (! empty($logo['alpha'])) {
                $alphaId = $next++;
                $objects[$alphaId] = "<< /Type /XObject /Subtype /Image /Width {$logo['w']} /Height {$logo['h']} /ColorSpace /DeviceGray /BitsPerComponent 8 /Filter /FlateDecode /Length ".strlen($logo['alpha'])." >>\nstream\n".$logo['alpha']."\nendstream";
                $alphaRef = " /SMask $alphaId 0 R";
            }
            $logoId = $next++;
            $objects[$logoId] = "<< /Type /XObject /Subtype /Image /Width {$logo['w']} /Height {$logo['h']} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /{$logo['filter']}$alphaRef /Length ".strlen($logo['data'])." >>\nstream\n".$logo['data']."\nendstream";
            $logoRef = " /Logo $logoId 0 R";
        }
        $kids = [];
        foreach ($pageStreams as $stream) {
            $contentId = $next++;
            $pageId = $next++;
            $objects[$contentId] = '<< /Length '.strlen($stream)." >>\nstream\n".$stream.'endstream';
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents $contentId 0 R /Resources << /Font << /F1 3 0 R /F2 4 0 R >> /XObject << /Urdu 5 0 R /UrduAddr 8 0 R$logoRef >> >> >>";
            $kids[] = "$pageId 0 R";
        }
        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.count($kids).' >>';
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        ksort($objects);
        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "$id 0 obj\n$body\nendobj\n";
        }
        $xref = strlen($pdf);
        $max = max(array_keys($objects));
        $pdf .= "xref\n0 ".($max + 1)."\n0000000000 65535 f \n";
        for ($i = 1; $i <= $max; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        }
        $pdf .= 'trailer'."\n<< /Size ".($max + 1)." /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
        return $pdf;
    }

    private static function urduAddrRgb(): string
    {
        return ''
        . 'eNrtwjENAAAMAyAPfeqg/iXOw24I6aKqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq'
        . 'qqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq'
        . 'qqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq'
        . 'qqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq'
        . 'qqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq'
        . 'qqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqr6fWkcJxk=';
    }

    private static function urduAddrAlpha(): string
    {
        return ''
        . 'eNrtXQd8FEX7vkslhIReQ5UiUeoHiHT+VLEAn4gIIigg8IkiKogggkpTUcRCEWw0aUqVjiIgiNKLIEqJQCAklPR+9/637+zubL097i43z+8n7m'
        . '12Z3bKvvvOM8+843AQEBAQEBAQEBAQEBhA6fdIHRAQEBCwBvHoAVIJBAQEBDTKHoV3SS0QEBAQUKh8CuA/pBoICAgIHI56lwDOk2ogICAgcDha'
        . '3QQgg2YCAgICCj2zKYNYUJVUBAEBAcGIQsogwmpSEUEPIsAiIHC8Q9tDcDUiNRH0BpEIsAiCHqFfMgYRiHcQ9CACLAKC4j+yBnFDCKmLIAcRYB'
        . 'EQlDvIGsTtkaQughxEgEVAUOscaxDXE4MY7CACLAKCJtdZg7gglNRFkIMIsAgI2qcy9tA9nlRFsIMIsAgIumczBjG7D6mKYAcRYBEQdMhlXoPr'
        . 'LUhVBDmIAIuAwBF/m3kLTlYnVRHkIAIsAgJHuUvMW7A1hlRFsPcEIsAiIHCsZN6C+WSSOdjhHQFWidGkZgkCCT2ZSebXSUUEO7wjwCqxbyepWo'
        . 'IAQnQi9RLk9ScVEezwjgArZh9MJHVLEECYSL0FmV1JPQQ7vCPAKvs7ABHyEAQQit8ESHuQ1EOwwzsCrGpnAP4ilUsQQBhFGcSWpBqCHd4RYDW8'
        . 'SqU5hdQuQQDhT8jvTGoh2OEdAVZHmpksJAukCQIIbQBeJbUQ9PCKAKsfMxBfS2qXIICwAM6Q5QlBD68IsMa4mVSbk+olCByE3oT3SS0EO7whwH'
        . 'LOYsWNn5PqJQggPAgwkNRCsMMLAqyI5axB3BVOqpcggDAS4GFSC0EOLwiwYn9iDeKBEn5YXuf8f1qTVifAYiZAG1ILQQ77BVhVjnMeol8GD5kL'
        . 'UEjWWhNgsQDgflILQQ7bBVj1E1iDuDTCH4v7NvNsA0i7E2CwBIDIxYIctguwWqSwBnGaXxa3L/twJPwEAQ6rAEqQWgj2cYK9Aqy26YzJyX/OP4'
        . 'v7K2sRPyMNT4DBOigklRDcsFuA1TKTsTh3OvlpeUtupR/vTGnS8gQYbIZbpBKCGzYLsOqyQ+aL8X5b4LBlADuIQSTAYif8TSohuGGvAKvkecYg'
        . '/lbej0vs/Oxj+5YrzmxHulBRwh44QCohuGGvAGsZYxDXRenkub2ozOe1c5H9K4sUfoNNpBKCG7YKsJ4ytC3BBwApRSMkZ6XL+dG+yPdLsimSl3'
        . 'AUviGVENywU4BViiER39W5ahx9UXJsEai7qD9gg+2J9tdXy3c/S/qtl/AnzCKVENywU4D1ER3sRm85SCsmJg7UCfyqc64B1wN2J1oje6TuNevI'
        . 'yM5bOA/jSSX47xt3Nxbg2ijAqpAF4NKVIUZtpA3iCl9XbnvPt3+ZCV5wKJbD/+ldEpa1EP+HumSfbU9xBYYW9SJyK8oKc9L+Pb5pzsC4AHr0u7'
        . 'IA10YB1juUQRykf1nYGoBf4of5NC5ny13Q3dM0hgHsC7P7weq7oKbeNbXgPez5yKSexKR5iFv+EfrGm0QxZxF5uHZ2CpTGuTsLcA0IsLoYC3IY'
        . 'dg1Af8TnuP+TihvW1L8Meyv5rGYj3ndBivlF190kC126FcCVil74Crp1A6g1VxnZPQ8ViEnzEAXQ0A+ewm6iWMJNyywihe8Cg9S/SwtwDQiwVq'
        . '4zlNIjAB9j/xA/BPEH70uGhIal/qRKllDRRzVb+ySV+0fm79uI1kPDNMhsYvujhaRAku5FnWE49vypa8SieYgyACX94DFsJoql3LTSIsLJgPiU'
        . 'Wl+Aa8rl1hdgxWYbW+a3DC7J/a43k3o5HA/egX3CdHYNypGEm2zZvsCl0jW7npcr9oFkegLIfC6VCpHBatxlcPWy/9nqAxzVvehx6BY1ds+eBr'
        . 'LT7eAXYtI8RCu44gdPoSCKPSSIpdw0xiLCrxEB0DiWF+Cac7n1BVh9jIyFHY7QOwp6azxVgEnN6R35krip5dgzSDPsxqTSMAPme7deu2XRea83'
        . 'f+MwxDUrSbmZr3vh4ToBbNa96FloeowOtiY7vQgWFwWj5FP5/hgD1e99yIliDwliGTedwEemKlGj17wM7l38JBC6htUFuOZcbn0B1qfGyOaWAE'
        . '9KzzzH1DWzIx9vgb5FP0zDlInE/AOQ39ibtdqaMYhgIUTuOujGHxbbA7DIG0/3FMA83YtevspE5JVd6LwRiHsmdZOPgXwg32+77Er+tW8fKke9'
        . 'csfgHdtLZB5yothDgljGTSegsfrKbmDfxfxa7M8u4747lJhZmJ105Kv+xdBEwvstPJGUl3Zx7SieVvieuZF9siv04ePI6SrcRVGDvjmdnJ92ac'
        . 'vEe9DUVE7rwdoCXFVtBh76AqyTxsjmF0CmG2ldgFi/Pey5XmnMr5Vqm1LNp/9w3IsufMM7dA43Zli49TbU545CqFbfEeaNxxtoxPWcAmnDS7WG'
        . '3rKSAYwNPIu4UcZR3335fvQyvo/uar0D9LVPZktkAXKi2DOCWM5NSyyiI2Q9W3h2ZJaEeiw3kRAwQxOF06njnfwLT6EPfViTOfxYTOIvzoKNSR'
        . 'bntFcKwQ5UTt8tl1sHugKsGDeUNZLQHICmkhMrkcot5De2anyd+jXOMbSw8BVlEi02uZirZ3qtcspS3eHEWEtMZW0A/kX9DOC0dwh4yiI+oXvR'
        . 'itsNHJHzz8i+lk8DDAk4gyjhZh2+kO+XPSYh1HKK2VwiK5ARxR4SxHJuWmoRHeXY8H2XlRZR/MSGfSc5vSmCS5fCHPpwEHN4RDzLjl8iN0luS+'
        . 'Tsg8ppNb/QY1V2c3Oqe10BVgvIN5QQ9amtJTlRbAld3qS2f1H9rK9osM9n0oKing8pUxhayHdLr+3P8iMkWZ0PeQIyRT8msZrDWxaxrt419TI7'
        . 'VXvtUr58aPm+EWPqbxgm84bw8v3+Lb32ACWkBhG+t7tEViAjij0kiOXctMwiOr5gS14PYxFdDfknkIJ9nkTBDLJ/L6Rf2+HMIdsTV8huu1ZV67'
        . 'TqmN9TVXZnc02iK8AaBImGEtoAUEZ2agZAQryj3KEL6Fq3irVUEujtFuroPi/1/xGQWNPqvRPgAnvQzw1p3qI6n4UMp84lFc8mnQbIf0p+nhr9'
        . 'dAs4i7hO/sw4+b6RhY1WsUH2dv7X9hJZgJQo9pQglnPTcovYjy35I6xF3PNi8/JhxWo/9w9zcglzxcPMcfa0+OJVh1xnjrtzPhBnBs+xSTzEn3'
        . 'SXZV1dBqsaR1YakyV+b1ROq8AGVbaKNkMF+gKsmXDCUErbARSs54S15ah/ixtaOF07VeiW6XpDl8iqtco6zVdNuVSwrs9fBAeZ/7fJhTyvqfzH'
        . '6wyQwtaeYYiFg8rJh4MAgRdQSORmWWDl+8s9J/fU8JLMICYY3188dvTPKQWpF7Z88GhJrRJZgZQo9pQglnPTcovYki36s/TxKmFta0VmFvoGc/'
        . 'wHcwE7lmySz6h16MMhvHGswNXedOrkv8xMAHMpuyPnGtbdYY7dDdRP42GHKltFm6ECfQHWSthlKKVfIN2Tx444LPbLTzV5hceXMbxs+t5Xy5nM'
        . '4wODxh2LbfAjM+pPBldfr1mInTBF2yI+8/qkSeMG4UbWfwfgvpoIN8sAK983srDRImpkySziMMO39hYHmIV/zPyPWoksQUoUe0oQy7lpuUWMZ0'
        . 'shH5nuZs5Wp47i2L3XufOMeXTRTmANPqE+tM2i/tvHz7HMpi+sDignfJD5MUH1tAr227AtEl6boQZ9AdYvsNJQSgc9E7cuFrtlkpala3FIvDBt'
        . 'lKksiqXCIesPeJQZQsRSI9YXvPR+hlSfAWA5Jjf1magWaBZR5GZZA4WV7xtZ2GgRPwBs7xEX2XQ5R9jsM6zteNEtW/XRE1siS5ARxZ4SxHJuWm'
        . '4RW7ElGMw6Jj3n7rmSViiUizb1/TGSboYauMipSD6hmcMUgNxIbo7lUc6SU+DXCE9mfm1RPa2C0rs83xYJr81Q8zn0BVhnwZia5xicsv7Q4QuQ'
        . '6b72WqRILuzsXjq2+2n22rfMZNKDumGz5VAfV2gVq3MDwNveeDeL5569RL9ktyy//LkApQLNIgrcLDsOxcr3DS1stIYWANw3teEymrNJNNw5er'
        . 'vlJmISrkSWICeKPSWI5dy03CIOQHjExy/LikXzFa9hLOIz9NVfMq9rJOUsAFRcR/3Tnj1VyLjJY5kLN0tyOap6WnXsuFKhyi5ncqINr81Q+Etb'
        . 'M1Z2KtPCgADrDnxoKN+zLLlgDv+X1jEiJDZ+2CmAw82iWy9Mp8ZLmpscrHazm0uXv8EOWMysy2dnxP622L2yYSrTnN5ZUjOY62mWdd9hgOFx/R'
        . '08N8sCL983tLDRGjYhKZc8mrbC8GKZqqlyC3GtOK5EFppRSRR7ShDLuWm5RfyaLQHtRw5UGPou1NmpGIs4SjRnbWIpl/Kc4xXq8E2auwH4jUl3'
        . 'KsIXOhy92B3pVE+rj5wUqux3znvicqvhE6MCLOpNm2wo44ssz2YO8wDcbCscY6Zfojt11pZnh/EGnJ2DMhOwoSs/FjAT1PBVnuKPoNu7Ti6kb7'
        . '6Z888cu+P2xFxCeqAllALICjSDyHOz/NuBle8bWthoCdVccMbaYoAfFRbiSWyJLFhEJVHsKUEs56ZlFrFStqBHjFYYeqY/4nzEF+lbK7MkID32'
        . '+tLRjPp3WyVhhsUuH1GJEknLPXG5VdDBbVSAVQ7gFUM5J8IyMw/6DO0ENBOWtWSbFeV24paoG6+ZG3xebuNBwxsDP/lWgZ7xE6SlKZq+afHRxt'
        . 'n1OucXxEU0PcCle8Fptd9XBa8NLr2Ho5y8g69tnHz/KcOcuPnhJMAZK2Eyu0LOR63KhJW+t/e0A4VS+yIrkR3wiCDGcNNSixi6VVyz0ocVIc5o'
        . 'QHffHYJFfFp19HKWIQGpHGCQI5Qa36WzlGNnh8gjnsPziOc0eMR7M+ZovKGRq+F/nrjcKmbuimEBVm0wFujBkQZzTbRUzTxYOGhqmvAYb5lt6o'
        . 'bsfX8ZZxPAgkWcBeXFenipvfiNvBCp3n7FfoIEo+Ocqn9JPr0jLHf9+hCAOw1fkUUYwMn3B3onpgZlLH5iF6W9bJ7+vCgqbKrQ/WqhU61ENsAy'
        . 'QazCTUssYvktyLrmCczhQvQy2iJWY46uYhjuuUwF0p/zWrR7TI2XmUgG7LCTnYqG2uylv/GTyiqnEawDOKu6rKzlKTNyZQ1thqP1jebCcexBfQ'
        . 'FWV+7D8h9OqaQHp4tzlo096V48DWMcrbnZQaPXPyZm9ruZV5ZfvtwEYPhu5IlfUG0/ZqVobg+9L83EtiVLNZt6W1INx8K0G0Mc8C2Kl51pzi0f'
        . 'CCgw3KzEkVfK9wd6aS2Oc4V0BYYZ8MRW+MNfpwCkDdcokcewThCrcNOCRYyu3mt+Jhr7ZgoSBmcUwuIcYQ7F6YS6s99gD/rwVXiV+vGmfFKMFR'
        . '6uRF+/BuqnBdxPW/Hr9+IHeouoP9oUsG1/obA0ruFpfQFW5C1Oc9MRYKAhJowe7+ijzaUrM+Kjmu6S0RKDTZdnGHvjuwYvr4isTzIugG8kcnNt'
        . 'AWagT3xAtf0+ZsfVIfpDNjky6ug0hoDnFJtsd8RHV/NrMNysHowsbLSCiaKe0GJkkQfn3aIlYB+WN1kic7BMEKtx0+rxEVnpTO6ICsWbfuNG7n'
        . '2UPd76SPnQ2Ht6TTsBfOiEMjz5Rq+7bCcf73H2ckWjiIqjWcv7g8ZpAewE2zkM8RQ6Ok0tRIx5PA+wf0TTMuEhFR5eWgBwYg/7WEfUvj4D+LFy'
        . 'T4M+YhVDOtLaqYCDhdWk65gb82oa/ND+jLS+ca5uHCTzhz2oypIs+YxSab/e3NC8tG6DoNi/q8B9qa5eYyC9porszCPghZ1SvYwKRlZjGFjYaA'
        . 'UtxchM+VZcsGLDT9C94Kdni6uVKPz5X+7kJ64f7uEsnAWCWJubVo+hXT4bO7PicHwjP81Hs+BXhdPMXmQu94P/WDtXy+5Kqq5xWqjCfBBDSEhQ'
        . 'frc0fY/QOEfyDMnlnMwkeJ6qAGsvLyofAMaIzPqcLlPbKfgNaxB/jDJdoJoFZujHsCUA60fMYta6XDdBU2+Ff/nDvlT3lzx0E5X263jTkJF/Qd'
        . 'opNAPg7VUEg0nIlluJfvR8n9+j5g+pqasEkQvNzereMt4rocHLXhIr/yfzt4eOosMcHHlN/l1CSlTrOE9bHxhvcmGfhJo2TxDrcNNKi7gsVuE3'
        . 'w/69iEWUxb4RLeJHgAx7OSYsQyDiim2V3HS9ueZpDm9wpwvkX5Iy3ND2pLLE1fguFZo0wVgdNbyuVBMNzoGkZmo3NBGmLIYblCQ/ANBC5U9xXQ'
        . 'awpYteKavYU1MuuQsPDtb1AaoplGJrmfvXaQ1NhWxDOu0HN831FBt5NHNrLRN9K1GYE+PC3yLorNZ+99CarP16s80SSUOCpryiiWL+qC4o4qQP'
        . 'RSVm/gSUAy3LzOidL4Fws7r36y1sNM48I0x6sT1I7ZtflNmI8o2uz6iPayq+RJUkWud/ZjfTtM+jn68hHf+I1LQJgtgYNy3fi297B/Fv7/PD4P'
        . 'WltklG3IP/xVrER9ift5k3eDo3uEa42tduivmsqahzmv3bBf4vconLetW54JiT23giw+AS8IduSSvhT91op0sEHvVVgG+N5NEFABv6Mex5WtF+'
        . 'tX3z1l3fln+dbhnUWYkllo45t6lvP8Fl2+mVRRv30yN1S9OVJUFchzOazvCPEfVii9/36kVhpRK2/cofgdW6Xi/HQ6+cl5Dz17ulDTYGj5GcCB'
        . 'bBy5xGzN8g4UC5qFKzRW5Wi0DetKaSZwsbVZl0Zm0Y7/LvMz0ofzQTrgzBTkmKJdou6+tawQFqUNbTtUBwC6XUtAmC2Bg3zb2Frty0f49t+niA'
        . '1BVr8c2FnIzzS3uwU8cIBxna89PfE7PzU84f3vLBM4155jWGHaptZH50ZxOWTCcUH7z4z5SC9IRtb9YxcJqCqOf4QVbp3GnM7kzr8+8XaC4j7l'
        . 'tlhgVIUrg3WkPgQmgmvrl/GmmNvpCKHa6fxY6T/2276kbil0bdNbHEHDrkMdZEnRGXZ7vFEhXVDNGO0gOKT7lUIhYyK5ZU269UP/202Q/qLwYC'
        . 'lCKNweNH5YrJidw6LH8DyoHW5ri7OxECN6thEWM4VuuWPauaBSa9VMspyZQdbBzaknnpr5re1qVdLixVEXAJJeot7/Eaot4wdqn+76UdOGraBE'
        . 'Fshpv2V3wu+m1SnuJvloL4SPkmjxQ9htUGpiSaLmKsx61HxZrSV0ytFcdpU6mnYC3XkH5aZuUNrKilr5SrPf0/dulqoqn4giPlPlIz2utzTVF/'
        . 'HFm2kKKzEer9EwX3AQ3Z25nqVUg9gDCjHHKCU82qtR9im8fGqLZ85ntGXva1ikFzdA7k8YT+Y8nsy0n5UlX9sYejHKiwTK+rwM1iOeoSQ8PFQZ'
        . 'hNG9rImPRDjBPf+3DWxupmU4q6pR6KhS+R87jMIP6uMXvDEzKbnThq2gRBbIab9lc8vE+IrS2jkxnOEROHLy4zVwjyfxrytTduqTv2BJf8m6En'
        . 'hLlW3dewEzJl8QHfNtSweIom3YOZFH+iUNJGaTUcYSMPZyTOr2ymjtASs2QNTZQkP6R+hyxbfaZo1R3BV/sMCdnbGyFFZlHJiLsW7odUp1b7IZ'
        . 'zQHbwbuBR2PWEookcn5fwRrZLgCPzYc9fZg0/hlj92cJQDvUeY3h0nmAKsVuUDWFIpdkyhxsJGnli2yqTnmYlJHFpD8vMruBWmYdzeRId4Qn73'
        . 'q3PjIeekSwFl1LQJgtgEN+3HaPUTVwD0ZCzt1+XNxpNKYvTELICzqp+4cv+dI845XY5yNEjnfGnd97D4WUFS7nDMpgVbVFM5j1KOpvqHrqkbI1'
        . 'tsIf0uW4y3vkQWL/K+FCqpHRqaBnm2+I2h0Q+HSwjf8BaqWBwAsJr/A6My5PbciZwqxrDEtp+IePd8tS+IsaBiksbgQJvhHGbns2qH+AdZbDCM'
        . '5V0GyoF+JDTIIoGb/QpzT3fJBw23sFEglq0y6dPNlOHVPFSeUCZDuuekZB8QvkRbqDdzcFx4mfYTdzMe3xvqRRB1fKzGVU5NmyCITXDTfo0+Kc'
        . 'J+BTy2AdweF427uLYLtvPHxZhIDXM7y1n8kOpdxi4/KwljQTtUdb+96nadfiHUQC8W9MesRaT8ypXMMseaardU+xvcciWCo6x0fgo2WaoetMSM'
        . 'y3iNGjFP0BjAy7OFvXoK3DnQljt6XBKytz8yYGHr4dSchZMmLkuS8MeY9hMxV0hahr9AueFL42ec2o3Bogs3EFvx3co8IQ7HRpjoh31bwoGKE2'
        . 'trBO4TlVJU2ZP166jGzd7K013YKBDLFpn0i2bkXtUzv0N/TgCQSBDRQQVfomou2MkPDUr2uwa/haoXwTFCnHeNxVDTJghi49y0n6Py7/S2Ayit'
        . '5YbDKm8x9WLm8CRcad69Prfpi+ljR48c/uLYSR8v33EmVzGRMdvM40zjw58JvwQoIhfW6f5M365PvziX8j+VwVjXyWaWrfEaaIlp/4yqrJzHtG'
        . '5YJ6dw9IQwUampfI/lVK1zBVZIcCZmyFKtp9F+iIeXnor/AkUWSsRK0672cDg6ZsCuipqNwXoXFyQPwlnc36C5H3ZtlAONUXwbaW5WpH1CD+Dm'
        . '4HALG0Vi2RqTXtjWTBk25kocgVPShf6SQQVfopfhtiC8CJkN2fW0uPFR0raUU9MYgthzbtrfEUsNb8eIPyP+gKxolUtp/yelDeIjGsF6M6L8Sf'
        . 'Qy4wgZoylRJQtv9evnkL8p9C1DpQ+RH2+tctASswbSpSkFl2ULq3SXTPcFYYvdcows/lwZwWN8VjYiEebxNNrP0fHWZO49fgpUdu9tBICM+6cA'
        . 'uF9rSy9pulJNqzEYw7FRKrbncrp8M8T/OraEA40TH3opjpudjuu6KXU0iWVrTDqWe8Q56OzAXMJ7MGHzd4+sgh1U8CXaLVLu7Y8oA/ZLitAgC6'
        . 'YMXM+O6HphqGkMQewxN+3/GIYudg75Tn3h3D1sTEPOJCQbM4jfhJnoAdNk1u0pNCVJdTe9KOGO5WrEqmmSh7jd1FrVSEvsaFoI8M+avyif1J2T'
        . 'cur7sQoBjyzbmwZiif+AvCLhywB+5jsrNWoWKCKZ1qu/evs52lGmbTdrVNerbSExEG6LP/7Hridl1w9oNQZtEJcCXN2n2JMmwvWF/3VrKQfqFJ'
        . 'eJzFJys9Gz5d128qZC177q2sSyJSZ9gazjqzroDLa6JUpsbq+qgkXswPtXyaCCK1FUvou1mPFjjuOlX2IRwo4yE5dN/hS2g5dR00qC2GNuOgAw'
        . 'D9kSiQ6jnarGc3Rg6yo3nnvfDMA1Xd4gGj0glNm8NQlxqxojSUlkwe2kpkdBkdNRNd0rHvpgz+mkvPyLb1klN6QlVsTqLBipnm121pGXDWQbno'
        . '5Ses65n4Uh7qZg59tINe4hqu3naMCs3d7LtGUGqGwPvQyJ2tMRnUnYrNUYDkcJOnrTZHHtj5sL1FgfWvtft5ZxoN3yZLE2BG52yrsbMpDRBPPv'
        . 'twaIZStM+nG58EDVQWfwAGyTNRygmyGV3IIOKrgSXYDb48dMWrCT9ViuV9AqwkuQzAyBS9MmsQOGmlYSxKa46cBE10JRl1V+n5YEqwnXHM8zv5'
        . '4wYBCPKtbWafSA2K1iyHDeQiCO6PPo6EE6e5dbXTEUpUZ0bT2vG2mJ73HJy5cZ6Wm27UAICyvDW3BdJBvRCWx3B9X2c5S6JAaA66CWdOhNWCAS'
        . 'VSi30FarMRzV6aX1+ZXFIfxa7g+t9vtft1ZwoI3W3Cy4/sPbAnk4A99lBz95Ouf4iyEGiGU7mHRVB5236lIaV1iZz8UACVuMDCpwJSpor1WEsE'
        . 'Re3NgenblEqGkFQWyUm5ZNgwcSHsqCRP69bsms/OyoOg5hHbMs1pRxMS81cPnFUBM9oMYp5uxhyT2fCYkdRkbfYUekGcnlBTGJAGmN7Bh5SUo8'
        . 'WlnEmp5m+yq7ByPWx0FWoK3HLOtUtp8QlS6VZoLHqiXdDv28RK+hb7jS9gLAnR6ajfH4bTakZwsh9Pi9/tutMRwog4mCml3Kza75ivWVZxgnlm'
        . '1g0tUcdA4ls0G6M+Qp4WLOMXV+Lg4q5Gyz2mIVsQjdAZ7mTqahgf9EalpBEBvkph2yafDAgXNcoVgro5mBRYK6toShn9381Fb5BK1u4P75qXAz'
        . 'PaAlq0/Ils6fVOPHMzfRqZFx0qx2yr/oH1HD9R621I+kxCuVpSzlabaL5R1JwGV0ScUDonu62KnWfjSG0ELkwidYqlsl6RWSyeqQ+QD/1HFUPn'
        . 'mqjlZjxLAbFmbEORx70A2A/BPTAL+cvEyKENRSws3+EeaIX5qYsVtPaiIhlj1i0rUcdB4j5XvriWHlcAv5lCuLF2oX4X2BQnCmSdam8NS0kiA2'
        . 'xk075NPgAYO4neI+A6XYiC5aGquwLcDGceFM4ja1TpD/8ytx5nrAENZvdPWR3dGLPZ+EGsSqmZLMDsvVAPcVCPs1egpJiZXRxC57nO1xiXVCeS'
        . '8AtMwvcSYx9w2nSvtxeDgbsnvxDgU26XsK4ZrkxMxV9KRVieJajdE3UeQPat0wr6q6q8BxoKz13wiuGhhu1m1UPCQhli0y6QjwDjpiAGVBRgTt'
        . 'RTYutTbyvDeFaRdhrzDxPgAkw2OemlYQxMa4aYdiGjxAEPICTcNfZHmIBzgGKkdrkVv4e7fQr6iz9x5lF8jaM/2hGJM9IPILVqr1vXJOuNHafM'
        . 'haFCMldyUCF8X8xQ6A7XbF+URLfOzm2tf7NKtXtXRkSFTpum2Gfn7+S0+zDctTkcCGH5L5Bw+uuOZ2J71fTa39BLT/lZ3vCC9QSXorgOZ+YpjG'
        . 'uIcLKpfBLtKouiwP0sf7bb/GcaBshX2NhI5EudnVlohla0y69IkwDrqAEvmIPIh9f/gVy9jdyaNky6Xw0ZmQIpyn/vdx3chKnRYWwM84alpBEB'
        . 'vjph2KafDAwAPMhifnGAmJcyy3wjvreXOJVHn68y1nkjNdBRnJl35fN2/8Y7VDzPeAOgwveHqCsT284xDqOne/ssc9RrkHFb3yBdG0d5ayrSDZ'
        . 'QgLBJwDvmGg/DCqqJD1SZ8cvZWNEvEnHrnCdnvvf6EDo11hCmqHlfqRK0QjDzeYa3otRQixbYtLlUDjoyPhIGcM+eiHb+fHhF6RO67JwvSIgsQ'
        . 'xz66tR0xIY46YdimnwQEDVpbQ+4NgohqKNY7ceyds6tKS388X0gIHplJmcYXhKYib12ANqqBreSOrL1+Pu16e1bO+lBRIYtdP7oLfBh6T9cKiP'
        . 'T/oxyitN15AFYRqjZc7J5a91jA2Qjo0npOlB5SUpsyZysyaiwkqIZQtMuhnMwS2KLz38N9WtgRC2GXJH6xfhgmxTeDw1jcIgN+2QT4P7P8rMoj'
        . 'zss9M4Ze/jtJglYVFf33T6eu5DkxuaGGheh7laQWffsmt3GHOwlu2DgPPkymwE5YJijfYzkfQT9FhgicnGcAZOx1YlpIvNos3FldIYbvZrxdc1'
        . 'nrYX4WtOKkkcKZVunkk3g92ivkmCVVCg4nvxJQL3OnW3VyyCuGZP/CZgqGkEhrlp2TS4/xvE1Oyd44SixUHC8v/5UElRzpwRKZiv9eda2XCu+N'
        . '0vg8Vsu2AWdoX2Z2LC9zbcfsaTLr+UOdnCtsbwN6gS0h2YBSRnpQMRmpt1XXpSYfDrJsHqqNAfqEHTs4ocpFS6aSbdDFIA1d6LmKc+YcGwzem7'
        . 'JmmOL4QilOcWft18XCCGsNS0eKdVbtr/0VbCE1QKqGevrMnNbIfClj54KIvZPshtMttZ+JyWHc6u1z7qNN5++NGjIulqk1niaI+jqEKNkK7IxJ'
        . '/5vb+xJfYV6eH1rsWMr6VPhJhk0k04CvQDYALxts5XHdSazuLzy/lXf3lBoMp0qGnL3DSB7zBIiFDly2wN6/XrCvFsN374xoiXJn99jFds9vT0'
        . 'kaRJj56y5Ax/ontRbXwVQrrY62kASXOaGPUzDyL+3grflYYmgjFb0ndMh5RIr2SoS01b5aYJfIe4O7Av1PfZGtbrh+ao8FA7PB9A5qokbdvOym'
        . 'oBW3wFFUK6ZyIkft7BuOM2B62sKb4rDjN+yJUFo3aOLZCvWrIJBqhpi9w0ge/g3A53qvs+WxN6/YN4q3WriudPdQCfdHZNz5PWDtjiM+A50M7j'
        . 'mpqy3CwVCcxmQ38U911pWCL4usQkNqJpy3RvcL1GqGmr3DSBzzAW4AnfZ2tGr/863mzZUYpJ+KQHep6ydsCWgAez18jbUWsB1vhSgMkF/M+Zws'
        . '9zhHRbXeg9v9UANR2U3HRA44F83ZX6dyNbM3r9qnk4q/WhHY9VATtstmHtnU7AlsDH0EL3hAbTo+a/5VNW4F4h+ufOD8aMfOPDnVwEvOQYnz1S'
        . 'EHLTAY0Kl2FjiB9ka0qv/x7Gai2y502chUva8wrSCdhSFPBojzapcNACc6EuZDSP8Dy8k+/D6Ane56YJbETEXjgd4xfZmtHrRx9VrHV4164nUy'
        . 'QNM21IVidgS5FAKzrm0skIs7dpCRnNYx/W+PjUK/ciN01gN5zLIKGan2RrRq9fVrbfeEJX+7zXQ9KkL3a2I1WdgC1FAXEplmYLzAkZdfEqzvhc'
        . '8ulqSu9x0wS2YxYk1g7IbCMnIxKcxPF26rqiZyFJn3vZpnkCzYAtRQKVmK/UP1EmG9JmIWO5TKXtSWvs04rxGjdNYDumQnJ8oGZbYfT6vzNc2Y'
        . 'l7Pu5u9+6OcaM3X0jLv3F20xutbZwm0AjYUjRQYgfAebNfOtuFjO8qbE96B5/7HV7hpglsH7t+CAn1gyZbAq8jYsN204FbbBcyRshYD0j0+bbY'
        . 'XuKmCexG/axjlYMnWwL/hO1CxvInJbZnY3nfl9E73DSB7WgVE0zZEvgnbBcyllgohjw89JhflNE73DQBAUERhGUhoyrqTd2Xkp+T+NN0/1km5x'
        . '1umoCAoAiOVawJGQkICAiKHiwKGQkICAiKIKwJGQkICAiKJCwJGQkICAiKJqwIGQkICAgICAgICAgICAgIDOD/AYaQfkc=';
    }

    private static function urduRgb(): string
    {
        return ''
        . 'eNrtXYd3VNXW/yueIE+wvmd9KnafSBFCUWogFCEgCApSBAQBQSAhjRTSSUI6aUBIDykkpBfSSe+9T3pPJpnw7eWsN984M/fcO3Pb'
        . 'zJ3zW2e5FIe7z91733P2PmeX588xNMT88/ms5mLbdL+2oW7MDQwMDAwMDAy20T7cvdrjx39c/xqGU1YgZggGBgYGBgYG29jgdVRq'
        . 'e8BY73UUMwQDAwMDAwODVfSODchsDxgvXF/ePozvXzAwMDAwMDBYRH1/q7z5AcMxE9+/cIRZyVxSXa5liufYzATmBgYGBquYfz4f'
        . 'XZkaU5WGWYGhDRieGpO3Pd6w2lDcWY3ZwgHKu+s+cdwlZXtExRPMEAwMDPYMj0fV6SvcfoDVxibNFzMEQ0vwpvVGmfnxnfcvmCEc'
        . 'QCyZXWpvJGP7Tw+vY55gYGCwgfiazFXuh2SrzY1kd8wTDC3BVr9TMs2Ef8cM4QCF7RXyh04vmxtMiqcwWzAwMBhEakO+LKtRNq4k'
        . 'OGHOYGgJ/kxwlmnmjrtnZH/eNSq6lujyscPOl8xWb/A6im8MGURKQ57CmhBenozZgoGBwQg6R0SHHvypsMhIx7kYG8wfDC0BbHwy'
        . 'zdwdeB7+RDIvcc0OWWJuoKC3xiGXRqfHMcfoo7y7Tp6xS+2NmgY6MFswMDBoQiyZdc4Kellp9ZaNExHmmEsYWoL24R45A+Ni79jA'
        . 'Jp/jRKr7lcs+XBmVPsZnJuW5eizMFPMEAwODJjKbi2GJJlq9peNw6FXMKAztwYe3tks1c43H4Y8cjNDa+5nT7r7xQcw0mpDn88lI'
        . 'C8wQDAwMOnDKCkQv3TIfE/MKQ3sA3jcVvZWNdZ4/iyWzmG90cODeZRk/z0Zby/68ob/ttxib/9htW2y2ZvvdMxlNRZhXGBgYpLBM'
        . '8aSyehsFnMW80mZ45YWlNRboz/sGFMWoZX7AcM4KwnpCB46Z/++qnI+1gz+ZmRObJLm9aLpSgdVgjcD/whzDwMCgv4xv8jmOeaW1'
        . 'iKvOWGCyYom5QV5bmZ68cnVvk4KKbvY98bAsqX24Gza+oalRMMaMQy7K/+ATx11YVeggp+WZjJl/xDvW97d+fXs/0Yrxnfcvg5Mj'
        . 'mGkYGBhESG3Ip2J+rL1zBPNKO5HfVi7L+HjVYl1he4U+vLX85ctiszVBxbEqfxZZkfKS2Wrpz/598zusLXQwNTv9zxvfyMqtAD/R'
        . 'i8Z6r6O4NggGBgYRakTNVMwPcHMwr7QQVb2N/7L6Vl5Sr1muL+qoFNhrtg93l3fXwfYn/c8HpQmy933bZnNFT73KvzUzJ06qywU3'
        . 'XHY8ghWGJmTMpDh+uH8ZMw0DA0MlxmYmqCwjnzntxrzSNjQPdrxnu1VZWGCBFAjrDORcrC281wKTFctcjU9EmL9qsU76pu/abqnt'
        . 'a5H9bEI81THSm9ZY4JIdvCfo/CsWa+XZ4lcQiXWGJiyeeKobchNZkYL5JjwMTo6AF+Ce+wCzAoMOZIs5YrxvZ4gZpW0HAkvtdxDJ'
        . 'C2T6tLVUMC8r63Sm8fjKZR8OhqSPxNpsBcbuC774qDq9e7RPLJkdmBiOq85QqMFi6P8r5pvAEFzySFokaqHJChzhg0EHpEU/8L25'
        . 'tqFrVPSp4260yGB9EEYKZMdIL03bA7S3qrcRqw1NSOYlm31PyHP1cV2Oyl+CU7zAZIWsMAtmnZBQ3l0nEy6Me8/iMU8wNMaOu2dI'
        . 'F/Al5gaYUVqCnrH+L5y/p7LtLjZbk9KQJ4BXTm8sQCRZoMfbNpux7aEZ6vtba0RNslMj23Q/GVdBA9uHe1T+rQnxVHRl6jJXY+kv'
        . 'j+OCycKCdaqP/Pcl7XqAgaEZTkZakK7hYO5iRmkDROODXzrvpb75OmUFCsb1DitPWn77gFq2B3jruDWJxtgVeA54+KLpylXuh05E'
        . 'mMvqe4AGgg0s+9nYzETbUPfjuhy7dP9tfqdk2THS8aT+KeakkHAlwUlevqAVAxPDmC0YmoFi5TFcNFIbAK7lOs+fKW6+3wf9Pv98'
        . 'XmAcyGgqOhZmiuhPJB3v2W4NLI4V3utzhpk58RIyJpMOQ//TmJMCg3z1ORh7gy/IUtIwMNSFX0EklZUEdw7VEgxOjlC5iQAXdXhq'
        . 'TKhMmJ6dSWnIM0v2MAo4+4njLrBGFpisgH9KU2NiqtKwtUwTua2lNG2Pjx12do2KMCcFBvi45KUcWpqIeYKhMRJqs6gsJkw17RqY'
        . 'GD4fa4fTEGjycJX7IXSwJb50wKCJiIonS+2NNLM9Pnfa0zmCbQ8Bor6/VV7QoCSYJxgao6y7jsp60j7MQNdycFq/9T4mrUc0K5nD'
        . 'zNcYQ1Oj6zx/Uimpl8xW5woo6xaDR4Cb4FsQ8bHDTrVsjwP3Lotwi2GBQjIvka+oE1uVLvtfKQ15e4MvvGa5HtyfU5GWrUNdmF0Y'
        . 'aMBCQWVJAaOXJqG5eQlYHbIH/vTwOvwJ5r/GmBBPSYMD5cdCkxVx1RmYORjM7jjxNZn77/2hEFaqsj5hfE0W5piwscX3pEziUnF3'
        . 'joiU16Il5gbBJY8wuzAQmH8+v8h0Fan5Ud5dR5PQmeibCs88GmaCLRA6EEtmj0eYy/j5wvXlRN1PMDDoY2xmAozbq4ku2/xOLbU3'
        . 'Wmy2ZoHJCvB2V7odPBdrC86vBH/OegCzZA/ZmpNcnxtTlfaG1QaijePPBGccAY6BAKJ+pmzQ7GV2/fFtlY/9+SG2QOjCLt0fDA9g'
        . 'pk9+OOYGBgYGq3hclyN/0SZdfBADFn/MNAwirPc6Smp+ZDYXa/x8hUo1CuPHB1dxHAhNRFWm3HkaivmgjNq+Fj3pAoyBwQ1Gpsfl'
        . 'C59SGXeLojHfMFTi4P0rpPqjcfkgp6xA0ofvv/cHzoXBYBaVPQ2G/qdBu4xDLmJuYGAwiDUeh9UyP142N5AvVYeBIcMf8Y6k+qNZ'
        . 'QKNrdghF/dwdeH56dgbLAoMReOeHL/yfg/a65Xp8wYeBwSAuPLql0N/hUpxDbmvp8NSYWDLbNtTtWxDxwS1D+d+4ZAdjvmEoQ6GQ'
        . 'ncqhQX63x9NQ6uYx6Cou3ovBCGChU9Cuks5qzBYMDEbQMdL7L6tvZR/Xao8fmwdVVBmaFE8devCn7GcWTzwx6zCUce9ZPKl5oEFn'
        . 'w8iKFIpXhC+arsxvK8eCwKCPjKYiZa3THs9rcHIEPEeifm06jfnn82HlSTgGSXgobK9oH+6WJrDMzUs2+RyXfVmHQ68S3Zt3jYpA'
        . 'GWSl+0E3sJ5jKCOtsYDUQvAvjNLgyfC3SOOiYfgWRGApYNDHrGTuK5d9ygq24+4ZLbHzpSmK8sWahIGmgY7vvH+BV4O9CeuhkDA9'
        . 'O7PYbA1I9hWLtVv9Tu0NvqAybxH+BUzrGlFzeHny1USXFW4/yK/8r1uuHxFE2w6s54yjureJ1ELwzHuo2cNJLZBLcQ5YBBiMILoy'
        . 'lagSLL+NsUanx+Vr7gnsIDqwOFbm5MJWhRvu6JtzSjqEEfghGD0Hf197WlGD1cqq/oDTt5DgFsY45CIOC2QDZd11bUPd+kZ6X/BF'
        . 'IgVOacjjSxatQ13LXP/WJXBX4DmOD4VYejJ8vApRiDjSRnvAiNzNn9yhaXvsv/eHrtejE5KeJ9Zmw3YM5lNOyzMtmRJpOWW7dH86'
        . 'z0+ozZKe4MmPjT7H9adZM2eZxSPT42eiby4wWeGcFcTxO/JI+vlfd7KvW64nUuCriS68yL2hv+0/dtsUJvOW9SZuqJd21W7yOR5d'
        . 'mcrS7iYfWygbXnlh+rzpF7RXXHvsus7z53/f/G6R6aql9juMQy49rsvhcg4Myn1SPHUz1Vvm9as7BFDWSUh6Xthe8fL/RPmKxdq8'
        . 'tjJtmBVpa0v6x8X5beXwPcoeuNLtoIA7wstDLJl1y72/zNWYA1rAZJkoN/ue4PI1eSQtO2RAKPBXLvu4n1L7cLey7SEdHSO9bK+Z'
        . 'lime0ihcsAnZMPZgZ1H5asfCb+in4QHb/Qq3H4g0EIwQDlY8luTeNz54LdHlVYt11A0PcGmtU310/XBbSHpeI2qW34JhgEC1IemD'
        . 'tPAp2PP0qTQPdvzXZS88bZnr/v6JIX1YkWpETavcD0l52Ds2wCqtsPIk+VOsF01XDk2NcvOaPJKWoaijCq3DLYOdXM5nQjwFNjaz'
        . 'hXQoYnByZKNcesKHt7YzTgL8EUTjOX0zPGr7WuTzQYjG2jtHWD3vZVvuo9Pj4PIT9dpWCPau62sVgGQFo+fgnb1vZ6j8FmCBPOW7'
        . 'Q7p8XJzKcTHOnhFCYP+fjrJieyPWEoSUxL1ktlrGQ1YPYINLHimH+HKT7MYjaXnktDxjKXxaM5yPtUNMxirFiyW6nSOiL533KpBj'
        . 'di/IaytDx5PDPqg/tod3frj8Z44e7LnMHMhdnlZQceyZ6JtgirxjsxlcD/A43rTeCDaYZYpndW+TMCQrGD3vGOn9yIHwguMVi7XZ'
        . 'LSU8Tk85rkZhnI22fo6hDm4kuyvw0CbNlyVayfW58Pmr7OjH9mvySFr5oAmtw0YBZzmbTEVPPbrozZ6g82zQHZoaVQhzZSP14Jv/'
        . 'HegRjdSGfH34xmfmxGBOqBsOwUbIHzdy1zcIQ897xvo/d9qDfpEl5gbpjQV8zfBWhj96escjzLE2UsdlVXXsWWo+AtqlcKMnn27P'
        . 'asgrj6SVMT4zid7xwUcb5ar4wG8xNugP6l3bLYwTnX8+vzPgN5Xk1nsdZYpKUUcl6Q7rlBUo+G8c9G373TMaRGOu8/xJF+WubxCG'
        . 'nveODUgDHqjE6nAcIC1DUHEsem6HQ69ihaSIm6neRIXl2SCH7hiYVJfL3pvySFolvr69H63GD8s4uhL6zGk36ffePdrHLFGvvDAi'
        . 'Wi9cX84UOeWa9nq4XEyIp771PqZxLmoxozmb3Mhd3yAAPe+fGFJZhpFo3Mrw52WeT+qfoidmHHIJKyQVxFalI64L+8YHmSVX2dOA'
        . 'vp38NcqKpTflkTQRzsXaotUY7CVuZiKtbooeibXZzDrjb1pvRJDzzg9nhJDyraLy+Nxpj4C/8Zk5sWbnHmzcZXMmd32DAPR8Uh0j'
        . 'eWfAb9K6+tyjoqeedG5YIUkxODmCXgqS6xk+ELj22BUtuH/f/I6lvHseSRMhoTaLtPE3fJIczASRgCkb1mk+DFL0LYhAk9vqd4ob'
        . 'QlKne2xmQqif+dEwE5qVuODTYKoSF2dy1zcIQ8+HpkYR+XfydhSPYbTglWMdpo+riS4cn26RBkfBYCmmiEfSRJianVaubke/dzMb'
        . 'thmMfcFMxgLtCjyHJrfAZAUj5/DNgx1Udljes/lYgkNmAP0i5DCKOqp0S+76BsHoOdgVqz1+RLzCG1Yb6vv5zJKefz6/yHQVYoZ6'
        . 'G8IETkpmc7FfQSQsO/efxSOqRYkls0RxmLLxw/3LzE6PlCKMc7G2bHCGR9IIoMNRpCWgOZhGVW8jKXPet2MyFmip/Q5Siu65Dxih'
        . 'ReVEV5AtQbOaiyl28SYdtul+Oid3fYNg9Hx4aoyotNc/b3wDWs37DD+4ZYhgMri6eqh+SXW5CjGEC01W/BplpfKODAxIUl392GEn'
        . '9zbA2zab2ag9yCNpBOKqM0gDvLlpvknqljIbC0SlIuU6z58ZoRVfk0VK62SkhcBWA/AiVRZu0mwwlXnNpdz1DULS80nxFKic8slY'
        . 'TFWaNkwPXcuOm5rhWoWIiicqO+VtIDgIKuuuo7LsMFsOlGJgcxoLlyA8kkZgZk5Mahf5FUZxMJO8tjJS5jDYCO/DW9upiIORboBg'
        . 'fpNeKMMPBLYg0A/5kB/v2W7VObmrhcaB9nvP4h0yA3wLIp511egiXYHp+axkDnxn+cn7014JYb1tHuygP7cD91CFTz9x3MXGTpFY'
        . 'm+3xNNQlOxhsMK2qIAdGAtEudrcomuivoDNBpCOT0ZMuiksiG0koPJJG41Kcg5Y4g0YBZzmrG0BU+UFhMNUNkPSUaZHpKo4Lv7AK'
        . '0txAhULWZ6JvwprWMdIrlsz2jQ/CEqdcGZWR4s8cy50KRqfHDz34U2ExXOV+iO0WsWzQFZ6eO2YGSllE89oIbDPw0MEwYKQiOjyE'
        . 's3tqQHh58ts2m+VJwOf5Z4KzlvTABdEQVYdDlK6iku9wO+ceg/MEW4jK4vMvq29hGWSWRTySRqO2r4V0VjWiZg5mQtqGhsHasHbp'
        . '/lTEsdrjR27OS2FU9NQLw/aA/QWWWSrshTXNPffBhKrsqry2ssVma96z3bov+KJNmm9SXe707Iwuyp10VyK6dtwbfEEX6QpPz2Or'
        . '0t1y79N5Qvtw9za/U7L+PowYRehMMQZfP7k+lyiCi6ljurl5iV9hlMGdIy+bG8CacCLCvEakRieCtXeOqJzeTw+vI/4WUcEx9po+'
        . 'DE6OyPd647IIGI+kSSH7NIjGH/GO3MwE9hrENL6+vZ8pQtW9TRR9c0YOSwG5raVoQqFlj4Vhfrjm3CPl6kKTFVcTXSaQad0TLCR9'
        . 'cy93NPwLo4gmEF+TpYt09UfPKQLe9zXL9cyW03xQmoDg8CsWa5ma/PDU2Lu2W1RS2eJ7kqlTuK1KGxD1mtsN/W2aNSptGewkvX9h'
        . 'cMeR4tCDP6ksPqciLRnXQx5Jk5r36Cm9brl+gpMCIFW9jYhcCdBJBkujoNPr2LjxMQ65hCBk8cRTAIvtyPT4v6y+RbP0E8ddxSzf'
        . 'LGiV3IkwNjNBdGcNmxR7Uehs09UHPacIqxQvZQ7QL36S2VyM4PCLpiuZmr/KfijSkVDLjHmsMixhdyDVUHPLFE+iK13S81LSq1jg'
        . 'JCOHrjLAukex0hHjRcB4JI2GZF5CWvacmwBUwIkIc8Q0GMy4Dy55REUcBneOMEWxtq9lIbFx9eMDIZReJ+2HtSfoPLhUPM6Qe7kT'
        . 'wTbdj4g6ew03OaCrD3pOBURdvOkXsWkaIKmywsim2TrURXRi/4Xz94wUfU1rLFD5/OjKVCp/Heaw1F51b+JjYaakfz2jqZB0HSjt'
        . 'qmVWK/YGX6Cy/rBRBIxH0mj4ER/GSsd/XfZyU2S4c0SEKIbGYJsnsWSWShUIGO3DPUwRPRttTURljcdhXV9vp2an37LehI6s5ji1'
        . 'XEvkrvLMmeiYCNZ8EdP9JjimK2w9pwJElBEYwDQfDtYFWnX7J4bovwLs4Kx6o+Blq0wIBQecYnxyFvEpUGRFCpUnGBDEjchGSEkc'
        . 's4pRI2paSKEaEhtFwHgkTarP7/w9tlndqzQGYZbsQTQH34IILo0uxmsl9Yz1ExlXb9ts1vUlF32wcJmrCCItlLtax0SsNkznhq6w'
        . '9ZwUmc3FiLiCa49d6ZNA2/n0I5cQ9+BvWm9kJOflNkGQ2KU4B4pPOE5wVP6i6UqK5apIO49cTXRhXD3QiUvMlhrQHtJouGaHcNz6'
        . 'nAigOUR308x2fgHzm0p/bUP/Xxkkev3xbaKOGLyfDNDEOs+fEecefLXo0hK5K2g4IkKGvbofXNIVsJ6TngF+6oi6y6Ye2IAAOoSp'
        . 'vLuO5vMRB/WMRO/0jg3IR+RqkBs1NjOxxNyAftebNR6HOe7fhyhU8veE0yYhkUZjUjxFegBC8UqOPVvIJMmNWUKJtdmkslhkuorB'
        . '0q+DkyOvE3x3Ot14DhGC/n3Q7xIt23G4l7s8VEYkSsdm3xPsvTWXdIWq56TwyQ9H69VS+x30qaDje3NantF5+FPi9CX4KHrG+unP'
        . 'n+jggvrdHKKWhas69TrQByBL7Y1YOYAtiOTr9JVH0mi45z5Azwqsem5KzUzPzqhM+GIjJI9KKSpm7S6iXUCnvUKiU/1lrsajnNTt'
        . '1365y/y+lwm8tr/yXjNZel/u6QpSz0nxpTP5wRp9A+zCo1uI59OJkZt/Pr+BoOUNU6UwMpqK6F+vI04t6vrUy1BAPOqF68uZTX6R'
        . 'AtyxVWRdaI1DLrKhnzySJt30Sft0gNpzMxnnrCBl6oHFsYwTahxoJy3JcprRarQDE8PKx4b/sdum06uuyi5dwFhuatbphNzRfp/U'
        . 'vGfvmIh7uoLUczRA26l1cK6kScgpC1V5LKw8SeMn+yMjo+jf0A1PjRH1PlhstobieSNMA6HMzJ6FqmvMUAToALoj5xtWG1jSUqZI'
        . '940P0r/mk0dQcSzpt/OgNIGDD3loalQ5eq2wvYINWkTJ4+x1PzwZaaFAwijgrO6uupPiKZVNwF0ZrVosALk/LEvipdkuX3QFpuek'
        . 'AOedivkRRNuNQgtU4/Y0ua2liMTDTT7HaU57Zk6MqHJ5gnLws7Je0SySuZY4BSa1IZ8lbfkdeYT1V/Jdt9aSBocF9AE8OFg9mDrP'
        . 'hGeSFsN/0XQlHesajcHJkbjqjHMxNsqBKC+ZrWapYQRptBiM7tE++oRah7q88sK+8/6FvZ7yvCCn5ZnyGy2/fUDLj9k5k7sUAUUx'
        . 'Ko00+R4TkyzU9+OerlD1nBSIOl1/S36hnU+BriIFm2nniEitB4ols7CPKPda+vtF6v6YqjSND8pE44OG/qcRzy+g5l3CcxDnli+b'
        . 'G1xJcFL39ZPqcokeCJYeS9oyOj3+nu1WBEPYK31Mn7R8/uA37oeYaggLxh6VLwgsBPpdwGYlcy2DnY/rclyyg4+FmX7pvBeRsMaq'
        . '30RaguY/dtvAl1c3FnF6dqaksxqcETDs0TsdSwc73EDlgW0a5+VrtEfuCgDhEvVYUT72hC3saWspI7UHOaOrJ3pOCkStDIXiezQJ'
        . 'jc1MoGuGv265HqxKKqF6w1NjISVxnzvtodiP4GOHnfYZd9W6VJ0QTwUVxxLVb5cOcHspPs0kyY10kuAjG4dchD2Ueg81onZFjJf+'
        . 'kEdkRQriLVi11emQBr9S+QZttcePvgURGndDBj2ELcMu3X8JcYiawlXdD/cvBxbHgikORGfmxGAYwz/BkwLjCv6kY6QXtLSooxIe'
        . 'G1uVHlzyyCkrECz/o2Emm31PgBqDklBvjeqTH87q0oE40JMPZoClA9yErObinrF+eFP4svrGB8Hdq+5tym8rDy9PdsgM+C3GZsfd'
        . 'M5857ab4gmCIak9eqgZQzrKkf07LGTSQO3pVhx0czBXQ/PiaTODM8tsHqCu5vD0AHxd8jI+q0+FRYOqTHlCwRxeUE+s5FfwSbkaF'
        . 'D5847qJPa5mrMZUepmAQwqYAIusaFcEKD6N7tA+ECLvPzVRvsE4pNiNTHiD3M9E37zwNhY8CFAMWfNBA2ALAFhWND9b2tcCy750f'
        . 'Djx51WId6dMoXhjViJpeprY9ycww2G7CypNIE3aI+nTDh8CqzuwOPM9LCSA6pBHpQgtMVhjcOXIlwQkMg5yWZ40D7aBy0msL+PZB'
        . 'N+A/O0dE4K0k1maD0MEe+D7od/giSFvw8DgWma5ipJQf+t6HNPWYpcFGcRsucTrKisuOaVoid/jQFqoarKoKEVG26WI9pwJ0L1p5'
        . 'IdLPpyAq6q6LAxgSUfEE3FjwWMF1le1WYOfDVlXYXhFQFAO2LmlzEPT4wvn7Y+E3XHPuZTQVqXTSVab8lDEaXamMlsFOojuvfcEX'
        . 'tZM0oqwxIodId/XzwL3LHKweoaWJvLwd92VemMWR0GsKmgbuMzdNY3Va7vo2dF3PSUG9pXJVbyNNWohwBQEMDnarpfZG4Hdfjnf0'
        . 'ygtLrs8FP/1xXQ7bXedUwjrNh6VYX5ZIU+xbIZiRWJvNzQKylTgwm6XBWTlZ9kCU1PmVy75LcQ5RlSms9k/RUbnr2xCAnlPBSreD'
        . 'VLhBsSkJAmLJLJUKlnhQH8pHiN+4H+JAZ2bmxCoPdpbfPqCFpAcnR/RKKz64ZchZF+AaUTM6TYDxEVAUw+NqGVOVVtvXQvMhYGNQ'
        . 'aeVs6P/rxTh7n/zwjKbCtqFurcqL4V7u+jZ41HNGlJwiENU4/9Y/IpWB/hHXHrtivWJ1cNapKqxcRSY1N8aPuqSrehv1Sgc8uK0B'
        . 'SzF7jpHxru0WlrKJqWDif/U63rHZfCT0ml9hlGZZdYj+nuh4nk8ddxsFnAWGh5TENfS38WuBcCl3fRs86jlTSk4RU7PTVEKJDode'
        . 'pU+ra1SEbWZWR1JdLjdaCjqpHEvMagsGjUnnEtfkF954y3oTG8UQEOgdG0DU3mF2OGcF8bjhKgR7f+60R7PnkDaOpDg+cjCySvFi'
        . 'sNSG1spddqzH13EixxR51HOmlJw6XAl6ubLh2N5IdmdPavA5GPr/qre2xz9vfDPB4dajnAlLP0GbDdKNA+36owP2GXe5X7KuJbpw'
        . '8GpvWG3gtx+KadLf1q7fNa2oDxs3s1lOl+IcxmcmhSp32dreMtjpnR++gNukFe7p8qvnTCk5dYC79DbZAcirFuuYOmz5wvl7lgTn'
        . 'kh0slsz+9PC6fpofuwLPcamorUNdChM4EnpNC0nPzInVyn3W0fGp4+4HpQm8NEvtHBGx/XYH71/hPTfkW+9j8lOKqtQ8HA7dt1qz'
        . 'uHS2U954kbssyE3G7UfV6VQKI+goXd71nEElpw6Pp6GknBGNDzJCC7xRNmJQDe4ckUZnwQqsYMLpyQguecSlolo88eQrUV1d0r8q'
        . 'VVpg79LWMTMQNgKaOddq5YAb+p+GtZHHLu2hZY/Ze8Htd8/kt5U/5xtgxCpUHKLTYsArL4wNrxmWVsHIXV7DFVa2+v7WZa77BUZX'
        . 'G/ScWSVXiy5pcmIBcwVgSzqrma1ZtMTcQCEWK7IihTMjWd1hHHKRetVW6mewQ1OjnCnqrGROuQq6xr172CbdNNDxmuV6VmW60u0g'
        . 'zEEWMDYwMbwn6DyrayP4Ka7ZIeqW6+fAY2LqJvFw6FVYKJ5rBwrbKxQyU+g8bXR6nI2ibSAILutksiF35VOd3NZSlRuW+ZM7atUB'
        . '1k66WqXnzCq5WiBt38nsOQyYVQbEfdPUGmBmqOyY0D7cs+PuGW2zPWDZkRbmzWgq/PmhCVP3AtxUmpIhpipNeQ7ZLSVaSzq+Jkvj'
        . 'erlo3TseYa7SbQERBxbHvs3cLvPC9eUr3H64FOcAHADzRkv25cqeBpXWkcav+Y37ITCr2K7aqi488x7KT3KD11G211vNRkJtlo7K'
        . 'XTn12CrFC90+pkbUDOseswzkjK4W6jnjSk4dc/OSL533ItjFeKNhoOiac4+OW7rQZAXs4GgHMLoyVeNoE7ANfgk3+9hhJ4Pq7ZZ7'
        . 'XyHwJqLiyQ/3L79isZbOY5PrczlTlVnJnMoS+vS7qrFKurSrlqm4IxAWiAwER9qlaHxm0uNpKPrLQnhGX9/e/9PD67cy/BNrszVu'
        . 'T8MqfnxwVXnm4EbBp039w4E13zjk4p2nodwc9moAhV4nR8NMaD4QrFNwexk3Pzhr0c6I3P+hqtHJsfAb95/FU0/gquipPxdjQ/Os'
        . 'mxu6Wq7njCu5WoDlFMG6a+zc7I9Oj9/OufeVyz61tAXcQNt0P4pChD0rsiJlq98pirVJX7dcD8btvWfx0ghkybwkrjpjGxOF/sCY'
        . 'IWoqNzMnTmssuJLgtPz2AXVrqC6138Hl1f8dVZFCH97arv2kQRPCypPAqtfATQNjAP7i9ce30xsLNMjKr+ptBMvzSOg18Hqk5zAg'
        . 'ZViOQHZgnKz2+HF34Pkz0Tdvpnr7FUaBsQEeFmfVwzSGyhao4FDItPFZV41Nmu++4IvSUz545X9ZfQtG4Bbfk+A4wMvCh1nX16r9'
        . 'rbVAavLveIGJjADQIootVtXyyDgwU9WVu3Rii83WwNL6js3mTxx3rXQ7CDoAy+xvMTbWqT6BxbGZf/Wno8PM1IZ8kyS3nQG/feRg'
        . 'JL0fAX2Df+Ge7ktmq9+03qhzes6GkqtlkK/6+wTkx69RVqxS7xjpDSqO/SPeET5JEJzsqBwU+FPH3d96H4OlGxQmtipd4wMrUDPQ'
        . 'N7DxDO4ckT4ftGWpvRHo5MH7V8ySPcDkqOxpINrKmwY6HDIDYKdQd00A4+pqogtYyxTnCQtIfE2maZL79rtnqITpgsfBmZIMTAzD'
        . 'DqI8h1ORljpEGjgcU5V2I9kdnLg1HofBgAE+w6IB6xUoxhtWG8AqWOf5MyxTYHUHlzwq6qjiseCVdgIMaZVeAyitwN4UFkaFGhfX'
        . 'HrsydQIMSshsUmd0ZSqWO4b2KDl1IEricJZWqf1oH+4BJ/pyvONGn+NgUYPZD7b9qxbr3rPd+pnTbrAh9wSd/zPB2a8gMqOpiP7t'
        . 'XueICNwNcIrB9QYpbPM7tcx1/7u2W8Ckhx0TdmTO8sTBMCNqOwsMESppDJUAj091heQ0H+F97wrveC7WlsHnl3fXGfqfZsr8sEzx'
        . 'xHLH0DYlp4j1qvqo/oP9fqYY2g+iQkMvXF/ex1BethaSxlBGSEkc0fZH/ZRPV5DdUsKBLwZGyO+PbtGPVT4ZaYHljkFfyX9+aML9'
        . 'NFTe68HYG3wBy0ifgYjVB99NqKQxVK5URGlEnzjuEt77Khe4YC/Cc/75fFl3nWvOvWNhpivcfnjJbLW65gd7EYP6Jne9grKS7w48'
        . 'z8tMVPZTZqTtC4aOwikrEBEQG16eLEjSGMqIqUpbQpwtfv3xbeG9snJVxi+cv+eM+uDkSI2oOau5OKku91F1elh5Umhpomyci7FR'
        . 'mNuVBCcsdwz6Sv717f28zCSvrUxZwS7G2WMZ6SFmJXNno63R2WQshWXySBpDJewz7iJMwQUmK1oGO4X31rbpfsovy3vplfnn8w6Z'
        . 'AQuVwlaDimOx3DHoKzmIdWxmgpfJ7Az4TbmjCpaRvqGyp4G0PwVLGdk8ksZQRo2oaTtZET/jkEuCfHerFC/ll42vyeJxSo0D7Vt8'
        . 'T6qUArOFcPVZ7noFlUqe2VzM/UzEktkjodcUZpLSkIdlpD9oH+4+G229kCwl8BWLtYxHfvJIWhfBthsOTL4c70il0HROyzNBctgu'
        . '3V/5Zc/H2vEymZk5sX3GXaKYEAaDUrDclY+btLP0H3tKbvHEk+NpAIeV7eoXri8XMOeFh0nxlF9BZEVP/Zya5chgcYuvyTx4/8pC'
        . 'arUIwGbWHtJ6CFg0PnIwQtTfA65GVaa0DaldZRF8kLjqDHBsKXa4EHBoukt2sMo+U9wviREVT0DcCCnInEQsd8YBe/FnTru7RkX6'
        . 'o+Tv2Gzm8na7urfpU0cVzTrXeBzGS70O4f6zeNkRwbfex85E33TLvQ+be0lnNXw+I9PjsMiAeTAhnuoZ63/WVQMr1c1U7x13zyxR'
        . 'pwfNv29+p1xyhEfSgkFwySMqZWwfliVJb+QRFkhYeZKUY29Zb9p+98zFOHvv/PDHdTmlXbXdo32jf4kDVhhwdRv624o6qmCDu/bY'
        . 'FRwQtboALDJdpdDzUUjwL4xS+da3Mvw5m0NBewVRSQTZ2CFX+AvLneKBBnxrVIqRws+kr8ygBdI+3LPO8+eOkV5tVvLQssfcCMI9'
        . '9wHRmR44WXhP1yFsZaJEPOkILU3UKtLCwKU4B3jB38kqHqc1FshnQf5lgfQo/2w7J10XhZ34EF+TRdRwsK6vlW3q5d11hx78SaUp'
        . 'QG1fC5a7WlueNLL9zwRn9C8Ta7Plz4LAAgETjib1gYlhaSuor1z2acPNApGSL7U3GmHZ0QPXydD/V0SrTQ0O8TD4QutQl7pdYzQY'
        . 'KhOxeSQtDFxJcJK9JmJVLOqoVO6V/InjLoWwQ/iuORDHKvdDws4/KumsJnr3Za7GE5SblKm7OaY05FHv2S3fEhTLnQrOx9rJ3sUs'
        . '2YPoZ09bSxWqkUszr+l02ByfmVwr1/D9G/dDQ1OjWqvk7K23wAfzJ3fQxW2MQ3C9U13CzVRvtlee9+0MVX4vPJIWAMCXVHhZlRbI'
        . 's64alb1vYHzutEe+f5Z1qg/b4lhiblDf3yrsD2psZgKxm2/xPclsCDR41o6ZgWr1jd0bfEH+BgHLnRR/xDsqvNGNZHflnxW2VxD1'
        . 'ZAfLU7OGGmLJrLJVCdbICK+3yWglv5bowmxXUyB352noOxRq/Ba0V+A9XYeQWJtNs/00acoJmMraRlrXAf6Xyle+GGcvv7MgbA9Z'
        . 'f0PZqsi2OBaarIitSteHbwod8AkmcV5bGU0SovHBu0XR2/xOqduBbqXbQYX6DFjuaFwl6OCgkMiPsD1kjdfVvTeZm5ccDr2q8mlr'
        . 'PA7zewuDVvJ9wRcZMZBqRM2X4x3RjJWNA/cu4w1d51AjUh1CTH/888Y3GU2F2klad6Ey6V42TkdZSV2P7JYSKp/tBq+jHIgDRkBR'
        . 'jJ58UMqFCJTHzoDf1NXPSfFURlMRSN/gzhHNrkuW2u9QGQmJ5U79jFF+/P7oltTaT28soBKFC+aiWrbH0TATtD3DYzEBUiV/w2qD'
        . 'daqPBofPYB6DnoN195nTbrVO2HA5Ox3F8NSYccglxg2AmKo0bSati7BJ8yV9/Z8eXh+fmfzw1nYqvAr8e91LNsQBHvqdp6H68zXd'
        . 'LYqmbg/AFuNbEAG+c9NAB/izsOnAjgaWhmh8sKy7LqE263bOvZORFuDtUkxuJaZl1DrUxeVnqOtyJzpjlB/HI8xhu3zXdgulGHjK'
        . 'iSHgQRwLv0H6wC+cv1cZQ649Sr7YbM32u2fs0v0zm4vr+1v7J4ZmJXOg4VOz02CZdI/21YiaUxvyg4pjYWWDb+FL572amdYe+rTC'
        . 'CBKw0C0yXcXIyvOW9abc1lKdIK1DcMwMpGh91fW1VvY0/Pvmd+hfEvWpZFAc4JXEVWfo1XfUNSpS906E7fG50x5EvRcsd2VQDImB'
        . '7RWc7mddNa+TnTSeirSkbnuAVUORzx/cMmwe7NBzJcc95oSB8u66Za77aSrD8tsHNMh+4pG0riC45BEV10CW1wAWCCJea7XHj+CD'
        . 'sCqOZa7GpV21evgdbeMko5zi2ORznHqcAJa7FL4FEVTe1K8gUvp7sEAQ1v56r6PUE3/kM9pIx0cORsNTY/qs5CvdDk6yk1CGwT3g'
        . 'MzFL9tDMCXrRdKVpkvv07IzOkdYVeOWFofmw/94f8tGnDf1tS+13qHSaSPt90BHHQpMVIA697fEXUfFES2yPX6Os1JUClrsUrtkh'
        . '6Jc9EnpN/vc1oub37QyVf/axw061Em8reurREePyldyKOir1Wcnftd2CC30IDzWiJrVqgsGyAx9j40C7TpPWCXjmPST2OvePz0wq'
        . '/L5nrH+V+yH5n8HiBksle+L4JdxMwHVNqWBuXqJW4Bwb42VzgwelCVx+hsKTu8rq4rJKJspOd8dIr8LZ0ZvWGzXgSUlnNRULhI2G'
        . 'xTqk5EvtjfRn2ddDJNZmK+xcKnXgRrI7IqpN50hrPwKLY5Wb3bxnu5XIERibmdgVeE62K+W3lbMhji+cv7d44onjz6WIrUrncWXe'
        . '4HWUkVIbWO4++eHKQQ4f3tpOdHg4PDVm6H9a+rPXLNcXa5r7X9Zdh47duvbYVZ+V/L8ue5nt14yhnUhvLDgWZgq7G2x5S8wNPrhl'
        . 'uN7r6MlIC3DDq3obhUpayxFfkylfAPB1y/WVPQ1oV+VyvONiszV0+mLLxLHIdBWsjZ847oJt7lysrX9hVHVvE/5SFGAccpGXQw/3'
        . '3AfM1n3Sc7lHVabI9ywADsiXrFfGrGTufKwdCIJmgRfgrcrbHGl2G5XuM0JV8p0Bv7HdvBsDAwOBoo4qacYfOFkUy/1pScsqPcHg'
        . '5Iha9UhpjheuLz8aZoJdQjbwtLX0LetN0otLisUMGfnW2od7pN1e5IdRwFmxZFY/lRx8Lo+noVpiemFg6DNgr9nmd6oQlxrWVtSI'
        . 'mqTbFttjq98pHqMQ9QHtw91bfE9yn9ED+/tGn+MyQX/n/cuEliV6cKbk672O4lNWDAwMDIqABfODW4bsrcmG/qdzWp5hPgsYM3Ni'
        . 'aSWQdZ4/jfLa7YUvJf+vy149admAgYGBwSD6J4aMAs4yuyAvMl11NMzkWVcNZq+ewL8wiq8SH3wpubSsR1Bx7ByjsUwYGBgYeoWH'
        . 'ZUkqa7CoO75xP+SWex+H3mEIWMlfNjc4HWWF7xMxMDAwGMGsZC6sPMnQ/7S6DVxesVi7J+i8e+4DPUwzx9ATJX/h+vLltw9cTXR5'
        . 'Uv8UFzLFwMDAYAODkyOPqtNNktz2Bl+AJfdN642LzdbA8rvIdNWrFus+vLXd4M6RA/cuww9CSuKqehvx4TOGMJR8wV8lFN6x2fyp'
        . '4+5V7od2BZ67HO/oWxCR0VTUPzGEmaZX+D/N+VOJ'
        ;
    }

    private static function urduAlpha(): string
    {
        return ''
        . 'eNrtXXlgTFcXn8kukcgmtkQSayWxFRWKopYi1iDSVm2tpVSVaumXKqoUUSmtFlUUpQu11K6iaq1dRUWEoLVHFllkm/u9mXnLfTPv'
        . 'vnffvDsvM+mcf5i837v3nHvPu8u555yr0ahE2o4fhmkc5KAKRKFnAHjf0QwOqkh0DABw3NEMDqpAVJ3SaaALdTSEgyoONdQrNZhW'
        . 'XtW79PzY29EJ5ULagbEVVTRfvU5ntSqn2pulAxDn0K/yUOn+F8CMCivdQ0qpj5RT3a4ZVOUbHRqmPvU9R7X8vAorXjIlXXI51R2t'
        . 'nybyPB06pjJ1O2NYdC6usAJ+Rkm3j/q3VuL1wmMqr7K6G9p2iEPLVKXgn4CRvq6wIg6hpNulcXo33yDnVh9Vl9T6KjPqOfRMzSXf'
        . 'e3m0ToM1FVbI2pR026ofZgS9HKZi3ZX1Na53KJqK1OkyYOmHiivmLQBO3+AkTQtSsW59vasdmqYevQ8g2lZx5VwP+HTCVb26t1D1'
        . 'raD+bbD834L9nR06Z3X6GO7pvbbD14SuZMt73USpwXvqyTKNqm6Zxn1+iaHi5W4OrbMy8Tr7sM2w1a8s/3miBUYZBPz95VA3v67b'
        . '9P9NV0+YDlR1nzf8i2nlI/4OtbMudYOV+k9b4aptPgC50aSXHwUj6R+DCwF4pJ40lYoASH7ENfNxh83auhQBK/VfNsJU48d6bnJa'
        . 'EykstFkljWYoVd79pvRf3HoeoQZtFeU5YrL02ezQO6uSN9zYabbBU907RnZy2pAo7StQlrImF4C7jagfXiFdp+58oi98rIoCzTFd'
        . '0A+2ZZXwHzrJ3rU6F2rrf2yCo9CbDD+57QgUlw6E6LKa27UYQ5Xb+9d0DexnsJX/ZsMKMSIPlAbYuVJDZmo115loqnWNYyhPuQEs'
        . 'RFCnHzVWUSKn36kaM3vRvyaVAXDadvWhGcUeGGbnSr0P6up8G+CnRiqsfAXdFRfY5S9znb6vlk43jKRmhA+pGlNr03/xGpgCwFrb'
        . '1YeZwOBRYN+0GurrsvJnp9oVvvoRCCx0ir9ootO/q+aIsRuUnFtTAsCVGvr9S1ivhINP9Qy8ZLv6sFjPX0mgfSs17/TFtdzZ8TrB'
        . 'U79ftURK7bw+jyvzziitWtK45wsufg7YsD7oT4rAjkr2rdRj4db2KX9+/OHVwhVfUsV6dJ+7Nz2vLC9lTayKX257QZ2+XsuG9SFW'
        . 'z+Grdr786A03N8rNJ3CZesaCwHMsO5l2768Zl2Gu01eDbZljQzinvQefNYfbGxFv7XEUbHZRjSO/kzQ3he01dk9u466b6PSWajbN'
        . 'sJPeij+A+k/3HTmPvg23z1avBjd4Q0GI82Z9kJ2zeuvq3QZmSvtpKgI59f2lCDrf6mPr/B6iuOyjCTb2Qf4Iu2xzbTGk1M0EISsN'
        . 'zzaop9Wua/VpOkZqKgp591t0MKOgLOf8V92dbJ7ZuVTb94jNYlTiM609tvhNSKkFfYgW0A+/V0+rNQk68KbGQeVBvfRLJB2nEwvs'
        . 'UYjjkFJ3Eng+k336o3rras2gidYsvVG0Q3lRVKXMZBPwhh0K8TPEv8ChABwa80vF8G9vcqAix/goptMmSp1Xw/5k+Bzi33xr9i5P'
        . 'vl0eFaDTxpcCkO3sUF4UfWHwT1jS3tc1bNxt/f+n2p8M0yClNbNPvs3/aG8H2n+fTTVI0tKhvAgK0Tuzn6lr/OGpz54xx/6EGAYp'
        . 'rZl31mDeAqukrf33WWejRPJGn4AvapOpXRs/0YbbJjpUq3HW+8b+4E7/pdbEfADi7U/urpDWjjZ7OhraB4Nx9q/TLrSr7T5Z332W'
        . '4ThCOdU7YkNxoGbkUQCeJO+g7VzO/hFDFl3Q9352FfuTOwrS2rc0Ylq9pAJMrgOZ00p8lx2fzaSm4FHUsFfgarNt01XQU4XAkpqA'
        . '3OPkOTYGSPA/rJTJCqL+5qp5GGngdkZUbEft8Et6+G6saUD0qfMXtrKaR/D5iaBO/6L0vIiE3DGlBR1kvfCUEyBB6HnvAsOzP8i6'
        . 'I7pLQ6qsLMPLzoEN1GizGVEXYfLZ4F8D/IE08tnDA0U1ic5YOMEaatpm4YnM4ptbe+FgkXx6zhLwlFV8OEFC7ug8AJ7IypkBOZIJ'
        . 'T7Jt9eH9531JdoLrOymSmLYZmDHf2EBq2OWCFPFeCP2XxodI9d3HZWCl2Of0I13QOiusqS4wUm2V7CVRPoMSc/kqXTRT6fRMQu6I'
        . 'TEPEqhwzBXSkuFAYUfdvcKkqyV6IPAdAdQlMvN4NqMRPujBsIEXPcbLWwcF7nUeb8PmLuD8ozC0RwByrhew3OgynbqmkjE+fCSeh'
        . '0vY9o5g7AnKH/yM/DnszJ8RSBMT3m+oku2F4IVWXxFQ5wrhBlTYnYQP11EF0U2xOy1j4bFFcsDEKDa0Dz3P7bcKh2uMLeWPrOmV8'
        . '6jEjV568V1Ty8PDHUcq5IyB3CJvY88kL2C99wbXIClX2KfMMdYnfxdGjhPaikioMG2icIuQlDmzKmel3iuH8LkkZCs5yFXcj2ZZu'
        . '60wXwR0U8UmalMtd4yoUGd4F963/cS+pEuWchJFitQaTpStbwt0EG2ikypyWFmHEri3nmuau2LpxD5NQDIVoTTaWmJNnv9nO7qQS'
        . 'PkmTcrmr/w0L97QX5msj1U1QPYs5chcDcV5WPcVLwwbSBEVAviyNToPasyYaNoHB6FCgqcAqjex1VMAG10oBn6RJsdxVL/OF+x/m'
        . 'ey9xr2y1vpgDdFIBkRQ14VZiq0RLwwYy9BUn7M/S6CyoOWPQw+VDFjRedMVFxygSa0v3/UKG5RUK+LTOSlOB3J78z3YPbshCU+gd'
        . 'q0vpzzVsDzRqIZRLSdROig1kCIozxrgw6wLUnh8hUeM4ULI0BOiIXRS6QTj7lJPlfJIm5XL7nYe/C+wsyEFqyroIayaBthegC+Y+'
        . 'BGBtIioViPgkin0zYDsStRtKB4SY1+vCWteOUFtOFz7WBs9ZzidpIiB3wBm2gKyG2G9BUYpW2EA4dRo7/TX25ML1EVZCWwgFvhIr'
        . 'HRsosAgHv0iCG2Nlz4QD4lAJQ+FZlJDDWscyhFJ/qIBP0kRAbl/mIOVpRxlv3WarPUtcqJ6GvVbpKnot1BDO6YJ+KxPOeyd2poUN'
        . 'ZKkftJWWdj/bjZEUhZc49gQC0wfCkLnUyP8fhE4jrY84fJImEnJ77jTOLrLuv+TOkFJIyxRHe0Mdo3/zsoygDwF5W16x21+wgSy5'
        . 'Qd/BGEn081DxSBeoWzATYYjpEFoanrfigtqQV00BnyZUf9j0cS2U4IjI7bJK2C/a0J91hd/ZwlYrdhGKW8zbU2NlXlfi98gkeNNP'
        . 'JxHmK9Bhq3B7Fs/+sUTWcLUXw866B+eCJGiGKCYR6vkSX5FzV8aGuAZNNZ4uVlfAJ0w+Pxm661xLBTgyck/TCS9etHHpiFPwpThZ'
        . '14fcN7ghfybLV28icxLkI2RPmIx87w24+R+LeOJiAzlqBL0RIYmGnEWQZ5YJMBNnpOdD0FS5Trvxcsnfn+RFzywFd7bP6OmhhE9I'
        . 'Y5jF1w4lODJyD3hH6K+hB5HhHtMwsq73YHYlqMnIecypvPtrIvl//JN+aSP7l1lYbgoBRXD7ixyrYAMhOsi98Lk0erv0jThRvDET'
        . 'MR3CySJfUa7UU6AaSxd5sX/3EnkHj0+ORjPQPkpwZOXm0Ss56EO8oWytT5A70Ls04hBqBko27r14Z88NzF3c6uiw7k36CW7+bzUE'
        . 'gNBHz72Q7SVtAGFtDEVIQ/gZrIzaWyU8fOVQlcdchemtcN/C45Mhb2bteNtZEY6k3DyabSxV2PzdiYusRb2fxCB6iy9u+SnomdzX'
        . 'uR6CC7sSdMKFVnDzZ4ocq2ADISNjmpytomaNRKZBikbATJxCrntKWcd7xf0J+evsxHd0x+OToQ8Z5AxlOJJyw7RM1Cxfj5MUoWbh'
        . 'zCyfijimZMLbeDEVWib8AL5t/kWoXZ9Fc7wDYB6rYAM5GsO98Lf0sWswe1yDdKZxhS3AABl4voJBKL7ypdIDbncsw4sfk0967mUm'
        . 'g6JqCnHk5BbcIQjnsPTgBEWEAqyXGNmYGO1M3v62o+ANa6e42oajWY4sxTxWwQZC8t4TS99jRnOlg+nHAJwzhhrM53FfaYdyQ26S'
        . 'rPfw+DSZDNYqxZGTG15e6CQiWx5I7B7YdeVDhO1jsmC8+VpmmcE75IC8L8TiBJdiGF7lATl6F8tRk12/Zkp6f7jA/pHo++SYVJs6'
        . 'pTFS7B0iq+TlJMXkk79qb6EYR0xuaK7i7nDbJbWBaCY+xSNW+tVzhGw23vnCHiWnsfyn/OAT8EgSQI48oaF6IP43MB8NiYF4KEYe'
        . 'VPozYb8KXZrYDfivciO98fiEdmGS0Z84OFJyQ/QmJ8dNqX25YNhEO7YZEKkC1wqumVgb8hQ+mhuqM8TYHos7U47Fn1IZmsS9cU3a'
        . '8O5xV3rDBB9sDJTUAIUjFjPjp8i/owePT2qcYm9+6itaHh6OkNwQwZe4CX8qXECX0F5Ie0zCsNxZeNHJjsimEXHsA51Yvkkn7u4X'
        . '8SgZbCCkppDfxBfS8PeMyFEikPpQoolvkKhA4+T1r8IepT18nkbIfxWPT26cAtfEJwM8HCG5OYqANwfCd9hz6XqFwldZ2zpi1eTL'
        . '+BQU8OazFqy46DlQNAC0NeeFlqWxBBjUDPkKFO0Dhko2oV8BOiW9qflS3FNrNXZ4pNjqqVhwBsQjPD5fxnTnw8URkRsi2E8bjJRg'
        . 'TcBppD1r0hJOh+bGntCtEZBD8NjuT7xYzC8lb1gSBTodfjoJNd85Qcf1JeKB6AH9vjYuwQvdMHcuqMiv8AlHxH1DMYkOib9o0WSO'
        . 'wadG8zrnjTxZLJQCD0dKboiSYKVOFIRwJxh/ml6H5jqJi8C/FCswxVQ7wD5vw/s7O8/lLTYttCdemKDPHYB3UCsM1NuvzqJc67rB'
        . 'rfK1sAeQS51eU9df0WGGn0MG+H+nmO7BPFqOXnNN/BYSfBotwylRJp8GioYdbkFWUjvEmRYGjqjcQjZmtKutN3d2nT0Z3jj5Dr/K'
        . 'v9byA5NlnNfIu+zDC7wn8+EUwNv68H2NTkobqvU0WNLvXQTobFwVnRknkG/Ct2sCL8NWweZRrQLcnNw8ffxDIlp3HTDi/cQNv18v'
        . '4TvCSV1CA1+IXbRzUscanl5B4VFth0xfvi+NV9QdhXcDLRCZNzHIjE+ux12qRPRdcNHMlzVrc0L/iOrQUCyO01pJboi+g8tF+Jam'
        . 'wL5ua8a1reXrWzNq8KzdRebOumkrJ3YMD3Bx8qjWqOv473JReYAj8/ivZW+Ih0wnjN9kfwned+HmbhAAskaWslOLR3Wo7+um0Xr4'
        . 'BreMGZ34a7oOyKdiqRxV/vcwS1qksEe/wfEyksVnWamRJBhnYKXAIlpETKd5NwWAMmF7wzKgnMriWoX4UJpTKTj69eVpQojUdVM6'
        . '0w7ZtEGluQTvdQolAwSRwBWm1euUybdFsqVfxSwpUmGPbjJIk1DX0vdfBeVDkeSUmu9w2FgQ05MY45Kak/Fr0oQe9XtJeTTR9JHo'
        . 'HlUUeJNwl8RIN3UyVkEnlfYoY0a7vGSQZRccJJeLTp/UECQ4xpzvhsFtBx+pLGApZkikOz3kX5QNDCDM8W0MD8CIYpySXsfuudhG'
        . 'gn9eAudD+G3pmy+GybSD4PFJml5XKLbwyZ6eZgpjFpbLt4vhjROPGxFsCmxMmNe3ZVuaEHTXHbdzvYrBvU1jzC1OCebr/Wt7k4Y3'
        . 'sNAiphJhy40Sm2+ZhDcGiNxPtcrl28WIVHFKwXFAEAC2J8vqA0+c/qheIF3Se9iqZ9hOC+Q16o0o+cZs3GweOHxSkxPuJIaFek+p'
        . '2HyCQ39QQ948cY4KfrOCThd5YYg4WMQUKQasT5bXD/A6JFGyoCx8f41P9fgvBVQSbaFZUpkUn1Sf1xlfBojh8OVGiW1yrHqfKzsX'
        . 'NZynirI01XUjeaXGukfFmPt/k2ygex5BTq8NxXSHC5Yq6WcZNgtDIphBAg9Oi+zDm5Phk9r2UDX3zyWFkyE3Umw+wVd8osIT6ovt'
        . 'FU85a5w+Ja7UI3BEnINr4jQFrsJY5k1rnoZhqzzQH9vD8xXxovbLueHBvQjlIDBBbESsT4BPvdSG3ml4iQhOjtxosU1wkHmrDQrU'
        . 'En12kG/YgwzOla+3266KnGbg3GjhcgflkyIFrJcjwdv50dTWJXCnRJ8dfTdYI3NwRa22fpB3QVW0wboh6BYgdsxzVKuQT+OI355W'
        . 'nU9KlOJkyo0W24QgpzT0uB56CsFVLu1lUHufXJ2+56l98fs8i08z9OYdI/YFC4B9nopwlruWHjy0o+4jbe4XlsTKu7e6Cf0lCBR2'
        . '9l25t+a8pX/tmFR/mlNvRXwaDYWzOaeQiC3oqjBwsuUWEZtPzldwXASdpwgNbqXfc0PVQIGVd95315FCGzKQeMZtfiL0sAfOQE0f'
        . '4Fe3BPgsap/wZHMc5OFS+e0r5qPLXxv/FyMzHRVF9E1U0VP4TfJo28RQ2WUZfTQ2CD7S/iCi1Hst5pN20Vj3Gt/U0/RrwTlaGmeR'
        . '3CJim1AcW1GiGMxnsknidnDhQx5bLoOTeWeG2VuG+Wic+h0Ubt7vGDcmt66LL5qeNd7EWajSKZ5uWQZ0iT9mNhgVHVvQxcyHtPE7'
        . 'm84WAd2jm1fO7Fo5a0xMhGWXB9IOcDmUZC1mbM8Duseph76fNfgZyxx5DGmKESEM7rtFdm4BcvkEpQXZ99LPH9qyfOaoTkLRTe7d'
        . '5u+5UQJ0JXi4wocK5BYT2+TTZqNDpBLOhYz8fHcqNXHnXTu6aeYAgamjxqjVp56CkozzP88d1oRRzHrTz5i27eVF/CxT/n0/3Q9v'
        . 'RnFc3APpqM5vLQb6x8778fStzELd06ybJ7YkjnjOXWM1cqVHhP1EStMabMkLUbPqPLQZbaCqfBImcbERBvtN1uKmdnzSH+k5pbl3'
        . '0s7u/GxsZ+GVVPCLYxZsOnjpbnbhYwy7pRPjfBdPCmhVYrxtPyLTnoay0Ekfmh1AKfXHqvJJWo0kxObRcUx/N1si5ohAF0QKaE0a'
        . 'zihVUyLFvSA5BjX7UniPu1pVPgmTUWy8CwTZgIcd9qPT7B7/ACmgVXuDcT5PJ1PeKxi7Pm3zKesvFJoq9QZV+SRMRrF3YaKTRZ0/'
        . 'bJDeZ7eWQwgBrUmxbCjNAjIFGk/MUjGQAREde/aPf5Wirw3vLFaVT8JkFPsvTDSdFH+pnai0C+fkn+lOBGhV+oD9sMrqkCmRzrso'
        . 'w1CunW706B2pKp+EySh2GW7aG2Mek6n2odNNIP+GRCJAa1IkdKEhqbso6QQw+FFb9Q/RHASryidhosXuhGlwMkQBoW8usSUKXQGF'
        . 'wT0JIgBUQlKDZVASfETcgVCttNf0Mky4+weFUocv1uHTOEkEaMiKjZfKOsD4HesCbEt9Pcc2NQ3bcO/7My+yc7Y8IHFKuMGeP7kP'
        . 'CjMbK/pt5Xk9ENuI0zcg5+Oda8bdYDnori6fBpqTVous2Pdw7oeJorMvnLYtnda8Rg2wR1e+07dlrSquzl41WgyatS/f5KzVRx6Q'
        . 'AI2ADztf1gFWq+MBeLB/6fhez9b0cXULavBc3MJDJh4AxQ1IMcEkxsK5jbvNcY6DfarwqR0BHxeOAACp1bVPhFgitvRVGlo2JU2C'
        . 'jSm1dAzoqzKBymkJ7KLeVW8Bu0EHuO6XZIKcSYG5gTD3GSlkM/iOkKJGavCpXQE+437F6OeANOGwm8Ar4HKABWJnSF1yGcrGrejC'
        . 'bEunwyWjz3+QCVROi6nC2B5rbfQxTDdsvkIlmThHzv7SkikzRTRASNud7zs5SRU+9Tk15jI/2hmDw1KFvM4q61PMnfWzQGzx/qz8'
        . 'CWee32ZjA/Usqdb/x08mUDEZ8x/RWt2CSSl+Ve+/M1OKifyG5JqGS5t1CL0BrjnNxM9uh1YNPj83lDLP+COa8e1MMXeNcDV+cX9W'
        . 'sUDsRLTHm/dE2KO8jY0pdYxE4MGTlnKBSom5DGOpFtZpAC5XlWaidADJtuG2fv88Lwio9sZBU6+m8944jaWUz0WwCTWa81e+YLqp'
        . 'dWZcZE/7WyD2dsSnEJGUI9svX10L7zXR0NwX5QOJmEkp+sZJ8wLceMckmZCR0QOHNkEl7zGVz7Pz7FPmi4ybtXAaSymfC9iCvtRq'
        . 'usA70IMmOs1dSHwhyAKxs2aaTb/enRNNIvDybfAQyXeriKrGWgJUQjOgQjdW5l3mPUqKibKJZFvmDb6+bhgXXS/AWetZrXnvyatP'
        . 'CwZPZYTjNJZSPudCZa31vgsXzTdZOK2DHqXWtkTsgv0JnRpWddFW8qsZ0W3kjA1XdJYlZFGdJqNyjjxobyHQYuLlHXz6TJNM7tf3'
        . 'Ukzk9yPcLrWwEhRAdDUUp7GU8jmTnx6hRTb3i+/N7rSWnx2krlXEtlVfpmbCocgXwywGWmyg1vHtCE3Y/ciZShJMpDxLvF0OytPp'
        . 'wwE4jaWYT14S/7HUvoON/DjubmZFglPt+FpD7POeNqrUGve55sNKyaceCoCWEpR84Bf9TrEBHYd/O1icidJPreBLFSdLp1e5YTQW'
        . 'CT6hC/sM3t4R9AU6101Mek0f8057WltD7LthGtulSJOzldJN9RUCLaS3mIIvGXMd1TDEwT2OEGfiuwbWaBTnNPzezRuK01hk+JzK'
        . 'WruNw2SIYU54aFZ2S1irR1pD7Iz6GpumGOiOrYx54QSAltEoozvJHWYI8N5NaUxbMSZS51hr/z0Au3ePNZRuLHJ8vmlc9t5ipi/f'
        . 'AwDktDLHNediUhdaQ+y/gzW2Tl3W3ynNv3189VuNSQEtor76o6rsJtzAkVTQSZiJ4kfpx74aHWXFJtmGOUxPchJrLPJ8DtL7DmRy'
        . 'GXddluUJmtKjmKv9NmqtIPaeQI2DMOm5uyCHd0gVUm6s+F/H6FvdBvUHrHYPwOOWGG1U25hSZa8rebEL39Y6dBWfgg9G2workQ8k'
        . 'Oze5dXkwFnoIz4oS8AfF4hEv8mIfj3Ioqr1SlETy5wMdbFwAt7XgpA9xsf8e4FANO6aqe0VSbG5oYQcSjPYlLDY4P9LZoRj2TS8j'
        . 'rmQ6+07gf1HsvG9aO3TC/skl/oCpq8eTnZPC/4Ni6y4uesnToRAVhAL6z99x8WGBrjj31qkt84c3dv5PiV2Wf+/aud1J4zpXtQuu'
        . '/w+E1j44'
        ;
    }
}
