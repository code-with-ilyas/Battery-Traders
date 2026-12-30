<?php
namespace App\Support;

/** Colorful professional dependency-free A4 PDF for Customer Ledger (save karke WhatsApp send). Navy + emerald, B&W nahi. */
class CustomerLedgerPdf
{
    public static function make(array $d): string
    {
        $c = $d['item'];
        $lines = [];
        $lines[] = ['SANAN BATTERY TRADERS', 18, true, '1 1 1', '0.027 0.122 0.302'];
        $lines[] = ['Irum Plaza, Near Kohat Road Flyover, Ring Road, Peshawar', 10, false, '0.85 0.92 1', '0.027 0.122 0.302'];
        $lines[] = ['WhatsApp: 03336268019   Phone: 03139777379', 10, true, '0.65 0.95 0.82', '0.027 0.122 0.302'];
        $lines[] = ['Meezan Bank IBAN: PK84 MEZN 0007 1401 1240 7190', 10, true, '1 0.9 0.55', '0.027 0.122 0.302'];
        $lines[] = ['', 10, false];
        $lines[] = ['CUSTOMER LEDGER', 16, true, '1 1 1', '0.02 0.59 0.41'];
        $lines[] = ['Period: '.$d['from']->format('d-M-Y').' to '.$d['to']->format('d-M-Y'), 10, false, '0.29 0.33 0.41', null];
        $lines[] = ['Customer: '.$c->name.'    Phone: '.($c->whatsapp ?: $c->phone), 11, true, '0.027 0.122 0.302', '0.93 0.96 1'];
        $lines[] = ['Address: '.($c->address ?: '-'), 10, false, '0.29 0.33 0.41', '0.93 0.96 1'];
        $lines[] = ['', 10, false];
        $lines[] = [sprintf('%-5s %-12s %-14s %-6s %-34s %14s %14s %16s','S.No','Date','Transaction','Qty','Memo','Debit','Credit','Running Total'), 9, true, '1 1 1', '0.027 0.122 0.302'];
        $lines[] = [str_repeat('-', 118), 9, false];
        $lines[] = [sprintf('%-5s %-12s %-14s %-6s %-34s %14s %14s %16s','-',$d['from']->format('d-M-Y'),'OB','-','Opening Balance','-','-',number_format($d['opening'],2)), 9, true, '0.027 0.122 0.302', '0.99 0.95 0.8'];
        foreach ($d['entries'] as $i => $e) {
            $lines[] = [sprintf('%-5s %-12s %-14s %-6s %-34s %14s %14s %16s',
                $i+1, $e['date']->format('d-M-Y'), substr($e['no'],0,14), $e['qty'] ?: '-',
                substr($e['memo'],0,34),
                $e['debit'] ? number_format($e['debit'],2) : '-',
                $e['credit'] ? number_format($e['credit'],2) : '-',
                number_format($e['running'],2)), 9, false, '0.12 0.16 0.22', ($i % 2 ? '0.95 0.97 1' : '1 1 1')];
        }
        $lines[] = [str_repeat('-', 118), 9, false];
        $lines[] = [sprintf('%-72s %14s %14s %16s','Report Totals',number_format($d['totalDebit'],2),number_format($d['totalCredit'],2),number_format($d['closing'],2)), 10, true, '1 1 1', '0.02 0.59 0.41'];
        $lines[] = ['', 10, false];
        $lines[] = ['Prepared by: Sanan Battery Traders | Computer Generated Ledger', 9, false, '0.45 0.5 0.58', null];

        // Paginate 42 lines/page, build raw PDF
        $pages = array_chunk($lines, 42);
        $objects = [];
        $contentIds = [];
        $next = 4;
        foreach ($pages as $pageLines) {
            $stream = "";
            $y = 800;
            foreach ($pageLines as $line) {
                [$text,$size,$bold] = $line;
                $color = $line[3] ?? '0 0 0';
                $bg = $line[4] ?? null;
                if ($bg) {
                    $rectY = $y - 5; $rectH = $size + 9;
                    $stream .= "$bg rg 28 $rectY 539 $rectH re f\n";
                }
                $font = $bold ? 'F2' : 'F1';
                $esc = str_replace(['\\','(',')'],['\\\\','\\(','\\)'], self::ascii($text));
                $stream .= "BT $color rg /$font $size Tf 36 $y Td ($esc) Tj ET\n";
                $y -= ($size + 6);
            }
            $objects[$next] = "<< /Length ".strlen($stream)." >>\nstream\n$stream\nendstream";
            $contentIds[] = $next; $next++;
            $objects[$next] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents ".($next-1)." 0 R /Resources << /Font << /F1 3 0 R /F2 ".($next+1)." 0 R >> >> >>";
            $next += 2;
        }
        // Fix font refs: F1=3 (Helvetica), F2 = last object
        $boldId = $next;
        $objects[$boldId] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>";
        $objects[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
        $kids = [];
        foreach ($objects as $id => $body) if (str_contains($body,'/Type /Page ')) $kids[] = "$id 0 R";
        $objects[2] = "<< /Type /Pages /Kids [".implode(' ',$kids)."] /Count ".count($kids)." >>";
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        ksort($objects);
        $pdf = "%PDF-1.4\n"; $offsets = [];
        foreach ($objects as $id => $body) {
            $body = str_replace('/F2 '.($id+1).' 0 R', "/F2 $boldId 0 R", $body);
            $offsets[$id] = strlen($pdf);
            $pdf .= "$id 0 obj\n$body\nendobj\n";
        }
        $xref = strlen($pdf); $max = max(array_keys($objects));
        $pdf .= "xref\n0 ".($max+1)."\n0000000000 65535 f \n";
        for ($i=1;$i<=$max;$i++) $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        $pdf .= "trailer\n<< /Size ".($max+1)." /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
        return $pdf;
    }
    private static function ascii(string $s): string
    {
        $s = @iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$s);
        return $s === false ? '' : $s;
    }
}
