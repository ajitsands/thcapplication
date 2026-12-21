<?php
/**
 * THC Facility Management - Printable Job Completion Certificate / Report (JCC)
 * Matches THC Corporate Reporting Design System & JCC Template
 */

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);

require_once __DIR__ . '/../../model/common/session_init.php';
require_once __DIR__ . '/../../model/db_connection/connection.php';
require_once __DIR__ . '/../template/thc_logo.php';

$quotationId = isset($_GET['quotation_id']) ? (int)$_GET['quotation_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
$jccNoParam = isset($_GET['jcc_no']) ? trim($_GET['jcc_no']) : '';
$autoPrint = isset($_GET['autoprint']) && $_GET['autoprint'] == '1';
$download = (!isset($_GET['preview']) || $_GET['preview'] != '1') && (!isset($_GET['html']) || $_GET['html'] != '1');

$jcc = null;
$quote = null;
$footerConfig = [
    'phone' => '+973 17 100 190',
    'email' => 'info@thc.com.bh',
    'website' => 'www.thc.com.bh',
    'cr_no' => '88982-1',
    'address_line1' => 'Level 14, Office 1403/1404, Bldg 155, Road 1703, Block 317',
    'address_line2' => 'YBA Kanoo Tower, Diplomatic Area, Kingdom of Bahrain',
    'bg_color' => '#1e2560',
    'show_badges' => 1,
    'badges_image' => 'global_assets/images/a.png',
    'show_page_no' => 1,
    'show_ref_no' => 1,
    'doc_number' => ''
];

$db = null;
try {
    $dbConn = new DBConnection();
    $db = $dbConn->ConnectToMYSQL();
    if ($db && !mysqli_connect_errno()) {
        mysqli_set_charset($db, 'utf8mb4');

        // Load footer config
        $fcRes = @mysqli_query($db, "SELECT `setting_value` FROM `tbl_quotation_settings_v2` WHERE `setting_key` = 'quotation_footer_config' LIMIT 1");
        if ($fcRes && ($fcRow = mysqli_fetch_assoc($fcRes))) {
            $parsedFc = json_decode($fcRow['setting_value'], true);
            if (is_array($parsedFc)) {
                $footerConfig = array_merge($footerConfig, $parsedFc);
            }
        }

        if ($quotationId > 0) {
            $res = @mysqli_query($db, "SELECT * FROM `tbl_quotation_jcc` WHERE `quotation_id` = {$quotationId} LIMIT 1");
        } elseif ($jccNoParam !== '') {
            $escNo = mysqli_real_escape_string($db, $jccNoParam);
            $res = @mysqli_query($db, "SELECT * FROM `tbl_quotation_jcc` WHERE `jcc_no` = '{$escNo}' LIMIT 1");
        } else {
            $res = null;
        }

        if ($res && ($row = mysqli_fetch_assoc($res))) {
            $jcc = $row;
            $jcc['items'] = json_decode($row['items_json'] ?? '[]', true);
            if (!is_array($jcc['items'])) $jcc['items'] = [];
            $quotationId = (int)$row['quotation_id'];
            if ($quotationId > 0) {
                $qRes = @mysqli_query($db, "SELECT `vat_rate` FROM `tbl_quotations_v2` WHERE `id` = {$quotationId} LIMIT 1");
                if ($qRes && ($qRow = mysqli_fetch_assoc($qRes))) {
                    $quote = $qRow;
                }
            }
        }
    }
} catch (\Throwable $e) {}

// JSON fallback
if (!$jcc) {
    $fcFile = __DIR__ . '/../../scratch/quotation_footer_config.json';
    if (file_exists($fcFile)) {
        $parsedFc = json_decode(@file_get_contents($fcFile), true);
        if (is_array($parsedFc)) $footerConfig = array_merge($footerConfig, $parsedFc);
    }
    $jccFile = __DIR__ . '/../../scratch/quotation_jcc.json';
    if (file_exists($jccFile)) {
        $list = json_decode(@file_get_contents($jccFile), true);
        if (is_array($list)) {
            foreach ($list as $item) {
                if (($quotationId > 0 && (int)($item['quotation_id'] ?? 0) === $quotationId) ||
                    ($jccNoParam !== '' && ($item['jcc_no'] ?? '') === $jccNoParam)) {
                    $jcc = $item;
                    break;
                }
            }
        }
    }
}

if (!$jcc) {
    die("<div style='font-family:sans-serif;padding:30px;color:#c00;'><h3>Job Completion Certificate (JCC) not found. Please issue the JCC from the Quotation Module first.</h3></div>");
}

function cleanJccText($val) {
    if ($val === null) return '';
    $str = (string)$val;
    if ($str === '') return '';
    if (function_exists('mb_check_encoding') && !mb_check_encoding($str, 'UTF-8')) {
        $str = mb_convert_encoding($str, 'UTF-8', 'Windows-1252');
    }
    return $str;
}

function fmtJccLongDate($d) {
    if (!$d) return '—';
    $ts = strtotime((string)$d);
    return $ts ? date('F j, Y', $ts) : (string)$d;
}

function fmtJccDmy($d) {
    if (!$d) return '';
    $ts = strtotime((string)$d);
    return $ts ? date('d/m/Y', $ts) : (string)$d;
}

if (!function_exists('renderJccFormattedInline')) {
    function renderJccFormattedInline($str) {
        if ($str === null || $str === '') return '';
        $s = htmlspecialchars((string)$str);
        $s = preg_replace('/&lt;b&gt;/i', '<b>', $s);
        $s = preg_replace('/&lt;\/b&gt;/i', '</b>', $s);
        $s = preg_replace('/&lt;strong&gt;/i', '<b>', $s);
        $s = preg_replace('/&lt;\/strong&gt;/i', '</b>', $s);
        $s = preg_replace('/&lt;u&gt;/i', '<u>', $s);
        $s = preg_replace('/&lt;\/u&gt;/i', '</u>', $s);
        $s = preg_replace('/&lt;i&gt;/i', '<i>', $s);
        $s = preg_replace('/&lt;\/i&gt;/i', '</i>', $s);
        $s = preg_replace('/\*\*([^*]+)\*\*/', '<b>$1</b>', $s);
        $s = preg_replace('/__([^_]+)__/', '<u>$1</u>', $s);
        return $s;
    }
}

if (!function_exists('formatJccDescPdf')) {
    function formatJccDescPdf($desc) {
        if ($desc === null || $desc === '') return '';
        $lines = preg_split('/\r\n|\r|\n/', (string)$desc);
        $formatted = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                $formatted[] = '';
            } elseif (preg_match('/^[\x{2022}\-\*]\s+(.*)$/u', $trimmed, $m)) {
                $formatted[] = '&nbsp;&nbsp;&bull;&nbsp;' . renderJccFormattedInline($m[1]);
            } else {
                $formatted[] = renderJccFormattedInline($line);
            }
        }
        return implode('<br>', $formatted);
    }
}

if (!function_exists('formatJccDescHtml')) {
    function formatJccDescHtml($desc) {
        if ($desc === null || $desc === '') return '';
        $lines = preg_split('/\r\n|\r|\n/', (string)$desc);
        $out = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                $out[] = '<div style="height:6px;"></div>';
            } elseif (preg_match('/^[\x{2022}\-\*]\s+(.*)$/u', $trimmed, $m)) {
                $out[] = '<div style="padding-left:14px;text-indent:-10px;margin:2px 0;">&bull;&nbsp;' . renderJccFormattedInline($m[1]) . '</div>';
            } else {
                $out[] = '<div>' . renderJccFormattedInline($line) . '</div>';
            }
        }
        return implode('', $out);
    }
}

$jccNo = cleanJccText($jcc['jcc_no'] ?? '');
$clientName = cleanJccText($jcc['client_name'] ?? '');
$clientAddress = cleanJccText($jcc['client_address'] ?? '');
$attention = cleanJccText($jcc['attention'] ?? '');
$contactNo = cleanJccText($jcc['contact_no'] ?? '');
$paymentTerms = cleanJccText($jcc['payment_terms'] ?? '');
$deliveryDate = fmtJccLongDate($jcc['delivery_date'] ?? '');
$quotationRef = cleanJccText($jcc['quotation_ref'] ?? '');
$items = is_array($jcc['items'] ?? null) ? $jcc['items'] : [];
$notes = cleanJccText($jcc['notes'] ?? '');
$clientSignedBy = cleanJccText($jcc['client_signed_by'] ?? '');
$clientSignedDate = !empty($jcc['client_signed_date']) ? fmtJccDmy($jcc['client_signed_date']) : '';

$jccVatRate = (is_array($quote) && isset($quote['vat_rate'])) ? (float)$quote['vat_rate'] : 10.0;
$jccVatLabel = rtrim(rtrim(number_format($jccVatRate, 2, '.', ''), '0'), '.');
$jccSubtotalExclVat = 0.0;
foreach ($items as $itSum) {
    $jccSubtotalExclVat += (float)str_replace(',', '', (string)($itSum['project_value'] ?? 0));
}
$jccVatAmount = round($jccSubtotalExclVat * ($jccVatRate / 100), 3);
$jccTotalInclVat = $jccSubtotalExclVat + $jccVatAmount;

$safeFileRef = preg_replace('/[^A-Za-z0-9_-]+/', '_', $jccNo ?: ('JCC_' . $quotationId));
$pdfFilename = $safeFileRef . '.pdf';

if ($download) {
    error_reporting(0);
    ini_set('display_errors', '0');

    require_once __DIR__ . '/../../printpdf/tcpdf.php';

    if (!class_exists('THCJCCTCPDF')) {
        class THCJCCTCPDF extends TCPDF {
            public $footerConfig = [];
            public $jccRef = '';

            public function Header() {
                if ($this->page > 1) {
                    $this->SetY(8);
                    $this->SetFont('helvetica', 'I', 8);
                    $this->SetTextColor(100, 116, 139);
                    $this->Cell(0, 5, 'THC Facility Management — Job Completion Report (' . $this->jccRef . ') — Page ' . $this->page, 0, 0, 'R');
                    $this->SetDrawColor(203, 213, 225);
                    $this->Line(15, 14, 195, 14);
                }
            }

            private function hex2rgb($hex) {
                $hex = ltrim($hex, '#');
                if (strlen($hex) == 3) {
                    $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
                    $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
                    $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
                } else {
                    $r = hexdec(substr($hex, 0, 2));
                    $g = hexdec(substr($hex, 2, 2));
                    $b = hexdec(substr($hex, 4, 2));
                }
                return [$r, $g, $b];
            }

            public function Footer() {
                $curY = -26;
                $this->SetY($curY);

                $cfg = $this->footerConfig;
                $this->SetFont('helvetica', '', 8);
                $this->SetTextColor(71, 85, 105);
                $pageNumStr = 'Page ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages();
                $this->Cell(180, 4.5, $pageNumStr, 0, 1, 'C', false);

                $barY = $this->GetY() + 0.5;
                $barH = 17;

                $bgColorHex = !empty($cfg['bg_color']) ? $cfg['bg_color'] : '#1e2560';
                $rgb = $this->hex2rgb($bgColorHex);
                $this->SetFillColor($rgb[0], $rgb[1], $rgb[2]);
                $this->Rect(15, $barY, 180, $barH, 'F');

                $phone = htmlspecialchars($cfg['phone'] ?? '+973 17 100 190');
                $email = htmlspecialchars($cfg['email'] ?? 'info@thc.com.bh');
                $website = htmlspecialchars($cfg['website'] ?? 'www.thc.com.bh');
                $crNo = htmlspecialchars($cfg['cr_no'] ?? '88982-1');
                $addr1 = htmlspecialchars($cfg['address_line1'] ?? 'Level 14, Office 1403/1404, Bldg 155, Road 1703, Block 317');
                $addr2 = htmlspecialchars($cfg['address_line2'] ?? 'YBA Kanoo Tower, Diplomatic Area, Kingdom of Bahrain');

                $htmlText = '<table cellpadding="0" cellspacing="0" border="0" style="color:#ffffff;font-size:7pt;line-height:1.4;">
                    <tr><td>Tel: <b>' . $phone . '</b> | ' . $email . ' | ' . $website . '</td></tr>
                    <tr><td>CR : <b>' . $crNo . '</b> | ' . $addr1 . '</td></tr>
                    <tr><td><b>' . $addr2 . '</b></td></tr>
                </table>';
                $this->writeHTMLCell(128, $barH - 2, 17, $barY + 1.5, $htmlText, 0, 0, false, true, 'L', true);

                $badgeCandidates = [
                    __DIR__ . '/../global_assets/images/a.png',
                    __DIR__ . '/../../httpdocs/global_assets/images/a.png',
                    __DIR__ . '/../assets/images/a.png'
                ];
                $badgeFile = null;
                foreach ($badgeCandidates as $b) {
                    if (file_exists($b)) { $badgeFile = $b; break; }
                }
                if (!empty($cfg['show_badges']) && $badgeFile) {
                    $imgW = 46;
                    $imgH = 10;
                    $imgX = 15 + 180 - $imgW - 3;
                    $imgY = $barY + (($barH - $imgH) / 2);
                    $this->Image($badgeFile, $imgX, $imgY, $imgW, $imgH, 'PNG', '', '', false, 300, '', false, false, 0, false, false, false);
                }
            }
        }
    }

    $pdf = new THCJCCTCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->jccRef = $jccNo;
    $pdf->footerConfig = $footerConfig;
    $pdf->SetCreator('THC Facility Management');
    $pdf->SetAuthor('THC Facility Management');
    $pdf->SetTitle('Job Completion Report - ' . $jccNo);
    $pdf->setPrintHeader(true);
    $pdf->setPrintFooter(true);
    $pdf->SetMargins(15, 16, 15);
    $pdf->SetAutoPageBreak(TRUE, 29);
    $pdf->SetFont('helvetica', '', 9);
    $pdf->AddPage();

    // Letterhead Logo
    $logoCandidates = [
        __DIR__ . '/../global_assets/images/logo_print.png',
        __DIR__ . '/../global_assets/images/final_logo2.png',
        __DIR__ . '/../global_assets/images/backgrounds/final_logo2.png',
        __DIR__ . '/../assets/images/final_logo2.png'
    ];
    $logoFile = null;
    foreach ($logoCandidates as $cand) {
        if (file_exists($cand)) { $logoFile = $cand; break; }
    }
    if ($logoFile) {
        $pdf->Image($logoFile, 15, 10, 52, 0, 'PNG');
    }

    // Centered Title
    $pdf->SetY(32);
    $pdf->SetFont('helvetica', 'B', 15);
    $pdf->SetTextColor(15, 23, 42);
    $pdf->Cell(0, 8, 'Job Completion Report', 0, 1, 'C');
    $pdf->Ln(6);

    // Client Details & Contractor Details 2-column table
    $html = '<table cellpadding="5" cellspacing="0" border="1" style="width:100%;border-collapse:collapse;border-color:#64748b;font-size:8.8pt;color:#1e293b;">'
        . '<tr style="background-color:#d9e2ec;color:#1e293b;font-weight:bold;">'
        . '<td width="42%">Client Details</td>'
        . '<td width="58%">Contractor Details</td>'
        . '</tr>'
        . '<tr>'
        . '<td width="42%" valign="top">'
        . '<table cellpadding="2" cellspacing="0" border="0" style="width:100%;font-size:8.5pt;">'
        . '<tr><td width="30%" valign="top"><b>Customer</b></td><td width="70%" valign="top"><b>' . htmlspecialchars($clientName) . '</b></td></tr>'
        . ($attention !== '' ? '<tr><td valign="top"><b>Attn:</b></td><td valign="top">' . htmlspecialchars($attention) . '</td></tr>' : '')
        . ($clientAddress !== '' ? '<tr><td valign="top"><b>Address</b></td><td valign="top">' . nl2br(htmlspecialchars($clientAddress)) . '</td></tr>' : '')
        . ($contactNo !== '' ? '<tr><td valign="top"><b>Phone:</b></td><td valign="top">' . htmlspecialchars($contactNo) . '</td></tr>' : '')
        . '</table>'
        . '</td>'
        . '<td width="58%" valign="top">'
        . '<table cellpadding="2" cellspacing="0" border="0" style="width:100%;font-size:8.5pt;">'
        . '<tr><td width="28%" valign="top"><b>Name</b></td><td width="72%" valign="top">THC Facility Management</td></tr>'
        . '<tr><td valign="top"><b>Address</b></td><td valign="top">YBA-Kanoo Tower, 14th floor,<br>Diplomatic Area – Kingdom of Bahrain</td></tr>'
        . '<tr><td valign="top"><b>Phone</b></td><td valign="top">+973 17100190</td></tr>'
        . '</table>'
        . '</td>'
        . '</tr>'
        . '<tr>'
        . '<td width="42%" valign="top">'
        . '<b>Payment Terms</b><br>'
        . '<span style="font-size:8.3pt;">' . ($paymentTerms !== '' ? nl2br(htmlspecialchars($paymentTerms)) : 'As per quotation terms') . '</span>'
        . '</td>'
        . '<td width="58%" valign="top">'
        . '<table cellpadding="2" cellspacing="0" border="0" style="width:100%;font-size:8.5pt;">'
        . '<tr><td width="34%"><b>Delivery Date</b></td><td width="66%">' . htmlspecialchars($deliveryDate) . '</td></tr>'
        . '<tr><td><b>Ref.</b></td><td><b>' . htmlspecialchars($quotationRef) . '</b></td></tr>'
        . '<tr><td><b>JCC No.</b></td><td><b>' . htmlspecialchars($jccNo) . '</b></td></tr>'
        . '</table>'
        . '</td>'
        . '</tr>'
        . '</table>';

    $html .= '<br><br>';

    // Scope of Work Table
    $html .= '<table cellpadding="5" cellspacing="0" border="1" style="width:100%;border-collapse:collapse;border-color:#94a3b8;font-size:8.5pt;color:#0f172a;">'
        . '<tr style="background-color:#3b69b8;color:#ffffff;font-weight:bold;">'
        . '<td width="10%" align="center">Qty.</td>'
        . '<td width="46%" align="left">Description of Work</td>'
        . '<td width="14%" align="center">Job Status</td>'
        . '<td width="14%" align="center">Date</td>'
        . '<td width="16%" align="right">Project Value (BD)<br><span style="font-size:7pt;font-weight:normal;">Excl. VAT</span></td>'
        . '</tr>';

    if (empty($items)) {
        $html .= '<tr><td colspan="5" align="center">No scope items recorded.</td></tr>';
    } else {
        foreach ($items as $idx => $it) {
            $bg = ($idx % 2 === 1) ? '#f8fafc' : '#ffffff';
            $qty = htmlspecialchars((string)($it['qty'] ?? '01.'));
            $desc = formatJccDescPdf($it['description'] ?? '');
            $jStatus = htmlspecialchars((string)($it['job_status'] ?? 'Completed'));
            $jDate = htmlspecialchars((string)($it['date'] ?? ''));
            $pValNum = (float)str_replace(',', '', (string)($it['project_value'] ?? 0));
            $pVal = number_format($pValNum, 3, '.', ',');

            $html .= '<tr style="background-color:' . $bg . ';">'
                . '<td width="10%" align="center" valign="top">' . $qty . '</td>'
                . '<td width="46%" align="left" valign="top">' . $desc . '</td>'
                . '<td width="14%" align="center" valign="top">' . $jStatus . '</td>'
                . '<td width="14%" align="center" valign="top">' . $jDate . '</td>'
                . '<td width="16%" align="right" valign="top">' . $pVal . '</td>'
                . '</tr>';
        }
        $html .= '<tr style="background-color:#f1f5f9;">'
            . '<td colspan="4" align="right"><b>Amount Excl. VAT (BD)</b></td>'
            . '<td width="16%" align="right"><b>' . number_format($jccSubtotalExclVat, 3, '.', ',') . '</b></td>'
            . '</tr>'
            . '<tr style="background-color:#f8fafc;">'
            . '<td colspan="4" align="right"><b>VAT ' . htmlspecialchars($jccVatLabel) . '% (BD)</b></td>'
            . '<td width="16%" align="right"><b>' . number_format($jccVatAmount, 3, '.', ',') . '</b></td>'
            . '</tr>'
            . '<tr style="background-color:#e2e8f0;">'
            . '<td colspan="4" align="right"><b>Total Incl. VAT (BD)</b></td>'
            . '<td width="16%" align="right"><b>' . number_format($jccTotalInclVat, 3, '.', ',') . '</b></td>'
            . '</tr>';
    }
    $html .= '</table>';

    if ($notes !== '') {
        $html .= '<br><table cellpadding="4" cellspacing="0" border="0" style="width:100%;font-size:8.3pt;color:#334155;">'
            . '<tr><td><b>Remarks / Completion Notes:</b> ' . nl2br(htmlspecialchars($notes)) . '</td></tr>'
            . '</table>';
    }

    $html .= '<br><br><br>';

    // Client Signature & Date
    $sigDisplay = '';
    if ($clientSignedBy !== '' || $clientSignedDate !== '') {
        $sigDisplay = htmlspecialchars(trim($clientSignedBy . ' ' . $clientSignedDate));
    } else {
        $sigDisplay = '_____________________________________________';
    }

    $html .= '<table cellpadding="4" cellspacing="0" border="0" style="width:100%;font-size:9.5pt;color:#1e293b;">'
        . '<tr>'
        . '<td width="34%" style="color:#1e40af;font-weight:bold;">Client Signature &amp; Date:</td>'
        . '<td width="66%">' . $sigDisplay . '</td>'
        . '</tr>'
        . '</table>';

    $pdf->writeHTML($html, true, false, true, false, '');

    if (ob_get_length()) {
        @ob_end_clean();
    }
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $pdfFilename . '"');
    $pdf->Output($pdfFilename, 'D');
    exit;
}

// HTML Preview Mode
$thcLogoHtml = function_exists('renderThcLogoHtml') ? renderThcLogoHtml() : '<strong style="font-size:22px;color:#1e2560;">thc. | FACILITY MANAGEMENT</strong>';
$badgeImgPath = '../global_assets/images/a.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Completion Report — <?= htmlspecialchars($jccNo) ?></title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; background: #e2e8f0; margin: 0; padding: 20px; color: #1e293b; }
        .toolbar { max-width: 820px; margin: 0 auto 14px; display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 10px 16px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .toolbar a, .toolbar button { background: #1e2560; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; cursor: pointer; }
        .toolbar button.sec { background: #475569; margin-left: 8px; }
        .sheet { max-width: 820px; margin: 0 auto; background: #fff; padding: 36px 42px; box-shadow: 0 4px 20px rgba(0,0,0,0.12); min-height: 1050px; display: flex; flex-direction: column; justify-content: space-between; }
        .title { text-align: center; font-size: 20px; font-weight: 700; margin: 18px 0 18px; color: #0f172a; }
        table.info-grid { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12.5px; }
        table.info-grid th, table.info-grid td { border: 1px solid #64748b; padding: 8px 10px; vertical-align: top; text-align: left; }
        table.info-grid th { background: #d9e2ec; color: #1e293b; font-weight: 700; }
        table.inner-kv { width: 100%; border-collapse: collapse; }
        table.inner-kv td { border: none; padding: 3px 4px; vertical-align: top; }
        table.scope-grid { width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 12.5px; }
        table.scope-grid th { background: #3b69b8; color: #fff; padding: 7px 8px; border: 1px solid #2c5282; font-weight: 700; }
        table.scope-grid td { border: 1px solid #94a3b8; padding: 7px 8px; vertical-align: top; }
        .sig-row { margin-top: 28px; font-size: 13.5px; display: flex; gap: 16px; align-items: baseline; }
        .sig-label { color: #1e40af; font-weight: 700; }
        .footer-wrap { margin-top: 40px; }
        .footer-bar { background: <?= htmlspecialchars($footerConfig['bg_color'] ?: '#1e2560') ?>; color: #fff; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center; font-size: 10px; line-height: 1.5; }
        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none; }
            .sheet { box-shadow: none; padding: 20px; min-height: auto; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div><b>Job Completion Report</b> &middot; <?= htmlspecialchars($jccNo) ?></div>
        <div>
            <a href="print_jcc.php?quotation_id=<?= (int)$quotationId ?>">⬇ Download PDF</a>
            <button class="sec" onclick="window.print()">🖨 Print</button>
        </div>
    </div>

    <div class="sheet">
        <div>
            <div style="margin-bottom:10px;">
                <img src="../global_assets/images/logo_print.png" alt="THC Facility Management" style="height:46px;" onerror="this.style.display='none'">
            </div>
            <div class="title">Job Completion Report</div>

            <table class="info-grid">
                <tr>
                    <th style="width:42%;">Client Details</th>
                    <th style="width:58%;">Contractor Details</th>
                </tr>
                <tr>
                    <td>
                        <table class="inner-kv">
                            <tr><td style="width:70px;"><b>Customer</b></td><td><b><?= htmlspecialchars($clientName) ?></b></td></tr>
                            <?php if ($attention !== ''): ?><tr><td><b>Attn:</b></td><td><?= htmlspecialchars($attention) ?></td></tr><?php endif; ?>
                            <?php if ($clientAddress !== ''): ?><tr><td><b>Address</b></td><td><?= nl2br(htmlspecialchars($clientAddress)) ?></td></tr><?php endif; ?>
                            <?php if ($contactNo !== ''): ?><tr><td><b>Phone:</b></td><td><?= htmlspecialchars($contactNo) ?></td></tr><?php endif; ?>
                        </table>
                    </td>
                    <td>
                        <table class="inner-kv">
                            <tr><td style="width:95px;"><b>Name</b></td><td>THC Facility Management</td></tr>
                            <tr><td><b>Address</b></td><td>YBA-Kanoo Tower, 14th floor,<br>Diplomatic Area – Kingdom of Bahrain</td></tr>
                            <tr><td><b>Phone</b></td><td>+973 17100190</td></tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <b>Payment Terms</b><br>
                        <div style="margin-top:4px;"><?= $paymentTerms !== '' ? nl2br(htmlspecialchars($paymentTerms)) : 'As per quotation terms' ?></div>
                    </td>
                    <td>
                        <table class="inner-kv">
                            <tr><td style="width:110px;"><b>Delivery Date</b></td><td><?= htmlspecialchars($deliveryDate) ?></td></tr>
                            <tr><td><b>Ref.</b></td><td><b><?= htmlspecialchars($quotationRef) ?></b></td></tr>
                            <tr><td><b>JCC No.</b></td><td><b><?= htmlspecialchars($jccNo) ?></b></td></tr>
                        </table>
                    </td>
                </tr>
            </table>

            <table class="scope-grid">
                <thead>
                    <tr>
                        <th style="width:9%;text-align:center;">Qty.</th>
                        <th style="width:47%;text-align:left;">Description of Work</th>
                        <th style="width:14%;text-align:center;">Job Status</th>
                        <th style="width:14%;text-align:center;">Date</th>
                        <th style="width:16%;text-align:right;">Project Value (BD)<br><span style="font-size:10px;font-weight:normal;">Excl. VAT</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                        <tr><td colspan="5" style="text-align:center;">No scope items recorded.</td></tr>
                    <?php else: ?>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td style="text-align:center;"><?= htmlspecialchars((string)($it['qty'] ?? '01.')) ?></td>
                                <td><?= formatJccDescHtml($it['description'] ?? '') ?></td>
                                <td style="text-align:center;"><?= htmlspecialchars((string)($it['job_status'] ?? 'Completed')) ?></td>
                                <td style="text-align:center;"><?= htmlspecialchars((string)($it['date'] ?? '')) ?></td>
                                <td style="text-align:right;"><?= number_format((float)str_replace(',', '', (string)($it['project_value'] ?? 0)), 3, '.', ',') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr style="background:#f1f5f9;">
                            <td colspan="4" style="text-align:right;"><b>Amount Excl. VAT (BD)</b></td>
                            <td style="text-align:right;"><b><?= number_format($jccSubtotalExclVat, 3, '.', ',') ?></b></td>
                        </tr>
                        <tr style="background:#f8fafc;">
                            <td colspan="4" style="text-align:right;"><b>VAT <?= htmlspecialchars($jccVatLabel) ?>% (BD)</b></td>
                            <td style="text-align:right;"><b><?= number_format($jccVatAmount, 3, '.', ',') ?></b></td>
                        </tr>
                        <tr style="background:#e2e8f0;">
                            <td colspan="4" style="text-align:right;"><b>Total Incl. VAT (BD)</b></td>
                            <td style="text-align:right;"><b><?= number_format($jccTotalInclVat, 3, '.', ',') ?></b></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php if ($notes !== ''): ?>
                <div style="font-size:12px;color:#334155;margin-bottom:14px;"><b>Remarks:</b> <?= nl2br(htmlspecialchars($notes)) ?></div>
            <?php endif; ?>

            <div class="sig-row">
                <span class="sig-label">Client Signature &amp; Date:</span>
                <span><?= ($clientSignedBy !== '' || $clientSignedDate !== '') ? htmlspecialchars(trim($clientSignedBy . ' ' . $clientSignedDate)) : '_____________________________________________' ?></span>
            </div>
        </div>

        <div class="footer-wrap">
            <div style="text-align:center;font-size:11px;color:#475569;margin-bottom:6px;">Page 1 of 1</div>
            <div class="footer-bar">
                <div>
                    <div>Tel: <b><?= htmlspecialchars($footerConfig['phone']) ?></b> | <?= htmlspecialchars($footerConfig['email']) ?> | <?= htmlspecialchars($footerConfig['website']) ?></div>
                    <div>CR : <b><?= htmlspecialchars($footerConfig['cr_no']) ?></b> | <?= htmlspecialchars($footerConfig['address_line1']) ?></div>
                    <div><b><?= htmlspecialchars($footerConfig['address_line2']) ?></b></div>
                </div>
                <?php if (!empty($footerConfig['show_badges'])): ?>
                    <img src="<?= htmlspecialchars($badgeImgPath) ?>" alt="ISO Certified" style="height:36px;" onerror="this.style.display='none'">
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php if ($autoPrint): ?>
    <script>window.onload = function(){ window.print(); };</script>
    <?php endif; ?>
</body>
</html>
