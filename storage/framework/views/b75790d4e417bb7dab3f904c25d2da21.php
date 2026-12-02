<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title', 'Surat Pengantar'); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 17mm 23mm 20mm 27mm;
        }
        body {
            font-family: "Times New Roman", Times, DejaVu Serif, serif;
            font-size: 11pt;
            line-height: 1.42;
            color: #000000;
            margin: 0;
            padding: 0;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #000000;
            padding-bottom: 6px;
            margin-bottom: 14px;
        }
        .kop-logo-cell {
            width: 72px;
            vertical-align: middle;
            padding-bottom: 8px;
        }
        .kop-logo {
            width: 64px;
            height: auto;
        }
        .kop-text-cell {
            text-align: center;
            vertical-align: middle;
            padding-bottom: 8px;
            padding-right: 12px;
        }
        .kop-regency {
            font-size: 12pt;
            font-weight: bold;
            letter-spacing: 0.4px;
        }
        .kop-district {
            font-size: 14pt;
            font-weight: bold;
            letter-spacing: 0.6px;
            margin: 1px 0 2px;
        }
        .kop-contact {
            font-size: 9pt;
            line-height: 1.3;
        }
        .doc-title {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 6px 0 12px;
            letter-spacing: 0.3px;
        }
        .meta-top {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .meta-top td {
            vertical-align: top;
            padding: 1px 0;
        }
        .meta-label {
            width: 88px;
        }
        .meta-colon {
            width: 14px;
        }
        .meta-date {
            text-align: right;
            white-space: nowrap;
        }
        .recipient {
            margin: 10px 0 14px;
            line-height: 1.4;
        }
        .recipient .indent {
            padding-left: 24px;
        }
        p.body-para {
            margin: 0 0 10px;
            text-align: justify;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0 12px 16px;
        }
        .data-table td {
            vertical-align: top;
            padding: 2px 0;
        }
        .data-label {
            width: 165px;
        }
        .data-colon {
            width: 14px;
        }
        .signature-wrap {
            width: 100%;
            margin-top: 22px;
        }
        .signature-box {
            width: 48%;
            margin-left: 52%;
            text-align: left;
            line-height: 1.45;
        }
        .ttd-space {
            margin: 26px 0 24px;
        }
    </style>
</head>
<body>
    <table class="kop-table">
        <tr>
            <td class="kop-logo-cell">
                <?php if(!empty($logoBase64)): ?>
                    <img src="<?php echo e($logoBase64); ?>" alt="Logo Kabupaten Wonogiri" class="kop-logo">
                <?php endif; ?>
            </td>
            <td class="kop-text-cell">
                <div class="kop-regency">PEMERINTAH KABUPATEN WONOGIRI</div>
                <div class="kop-district">KECAMATAN GIRITONTRO</div>
                <div class="kop-contact">
                    Jalan Raya Giritontro – Wonogiri 57676<br>
                    Telepon (0273) 4631098 Faksimile (0273) 4631098<br>
                    Web : kec.giritontro.wonogirikab.go.id Email : kec.giritontro@gmail.com
                </div>
            </td>
        </tr>
    </table>

    <?php echo $__env->yieldContent('letter_body'); ?>
</body>
</html>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/letters/pdf/layout.blade.php ENDPATH**/ ?>