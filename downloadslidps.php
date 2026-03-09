<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;

ob_start();
include 'generate_payslip.php';
$html = ob_get_clean();

$dompdf = new Dompdf();
$dompdf->setPaper('A4', 'portrait');

// 

// ===== CSS =====
$css = '
<style>
@page {
    margin:5mm;
}

body {
    margin:0;
    font-family: Arial, sans-serif;
}

.wrapper {
    width:100%;
    display:flex;
    flex-wrap:wrap; /* wrap payslips */
    justify-content:flex-start;
}

.payslip {
    width:48%; /* 2 per row */
    border:1px solid #000;
    margin:1%;
    box-sizing:border-box;
    padding:5px;
    font-size:9px;
    page-break-inside: avoid;
}

.header {
    margin-bottom:5px;
}

.header table {
    width:100%;
}

.header img {
    float:left;
    width:80px;
    height:auto;
}

.section {
    margin-top:4px;
}

table {
    width:100%;
    border-collapse: collapse;
    font-size:9px;
}

td, th {
    padding:2px;
}

.right {
    text-align:right;
}

.page-break {
    clear:both;
    page-break-after:always;
}

.footer {
    text-align:center;
    font-size:8px;
    margin-top:5px;
}
</style>
';

// ===== Wrap HTML =====
$final_html = $css . '<div class="wrapper">' . $html . '</div>';


$dompdf->loadHtml($html);
$dompdf->set_option('isHtml5ParserEnabled', true);
$dompdf->set_option('isPhpEnabled', true);

$dompdf->render();
$dompdf->stream("all_payslips.pdf",["Attachment"=>true]);
?>