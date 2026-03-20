<?php
// Initialize data from GET parameters
$printData = [
    'tanggal' => $_GET['tanggal'] ?? date('Y-m-d'),
    'sekolah' => $_GET['sekolah'] ?? 'Sekolah Tidak Terdaftar',
    'porsi' => $_GET['porsi'] ?? '0',
    'penerima' => $_GET['penerima'] ?? '.........................',
    'menu' => $_GET['menu'] ?? 'Menu Tidak Ditemukan',
    'buah' => $_GET['buah'] ?? '-',
    'kalori' => $_GET['kalori'] ?? '0',
    'karbohidrat' => $_GET['karbohidrat'] ?? '0',
    'protein' => $_GET['protein'] ?? '0',
    'lemak' => $_GET['lemak'] ?? '0',
    'vitamin' => $_GET['vitamin'] ?? '-',
    'gizi' => $_GET['gizi'] ?? '.........................',
    'sppg' => $_GET['sppg'] ?? '.........................',
    'tercetak' => date('d F Y')
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - SPPG Mutih Kulon</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
            color: #1a1a2e;
            background: #f1f5f9;
            font-size: 13px;
            line-height: 1.5;
        }

        /* Print toolbar - hidden on print */
        .print-toolbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            background: #1e40af;
            color: #fff;
            padding: 10px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .print-toolbar span { font-weight: 600; font-size: 14px; }
        .print-btn {
            background: #fff;
            color: #1e40af;
            border: none;
            padding: 8px 22px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all .2s;
        }
        .print-btn:hover { background: #dbeafe; }

        /* Page wrapper */
        .page-wrapper {
            max-width: 794px; /* A4 width */
            margin: 72px auto 24px;
            padding: 32px 40px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        }

        /* ===== HEADER ===== */
        .doc-header {
            display: flex;
            align-items: center;
            gap: 18px;
            padding-bottom: 18px;
            margin-bottom: 6px;
            border-bottom: 2px solid #1e40af;
        }
        .doc-logo {
            width: 64px;
            height: 64px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .doc-header-text { flex: 1; }
        .doc-header-text .org-name {
            font-size: 17px;
            font-weight: 800;
            color: #1e293b;
            letter-spacing: .3px;
            text-transform: uppercase;
        }
        .doc-header-text .org-sub {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 2px;
        }
        .doc-header-right {
            text-align: right;
            font-size: 11px;
            color: #94a3b8;
            flex-shrink: 0;
        }
        .doc-header-right strong {
            display: block;
            font-size: 12px;
            color: #334155;
            font-weight: 700;
        }

        /* ===== DOCUMENT TITLE ===== */
        .doc-title {
            text-align: center;
            margin: 14px 0 16px;
        }
        .doc-title h2 {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 2px;
            display: inline-block;
            border-bottom: 2px solid #1e40af;
            padding-bottom: 4px;
        }

        /* ===== META INFO TABLE ===== */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
        }
        .meta-table td {
            padding: 6px 12px;
            font-size: 12px;
            vertical-align: top;
            border-bottom: 1px solid #f1f5f9;
        }
        .meta-table tr:last-child td { border-bottom: none; }
        .meta-table td.label {
            width: 160px;
            font-weight: 600;
            color: #475569;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: .4px;
            background: #f8fafc;
            border-right: 1px solid #e2e8f0;
        }
        .meta-table td.colon {
            width: 20px;
            color: #94a3b8;
            text-align: center;
            padding: 9px 6px;
            background: #f8fafc;
            border-right: 1px solid #e2e8f0;
        }
        .meta-table td.value {
            font-weight: 600;
            color: #1e293b;
        }
        .status-ok {
            color: #16a34a;
            font-weight: 700;
        }

        /* ===== SECTION TITLE ===== */
        .section-title {
            font-size: 11px;
            font-weight: 700;
            color: #1e40af;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0 0 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        /* ===== MENU CARD ===== */
        .menu-card {
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 16px;
        }
        .menu-card-header {
            background: #f8fafc;
            border-bottom: 1.5px solid #cbd5e1;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .menu-card-header .menu-icon {
            width: 38px; height: 38px;
            background: #dbeafe;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .menu-card-header .menu-main-name {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
        }
        .menu-card-header .menu-fruit {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 2px;
        }

        /* ===== NUTRITION TABLE ===== */
        .nutrition-table {
            width: 100%;
            border-collapse: collapse;
        }
        .nutrition-table th {
            background: #f1f5f9;
            font-size: 10px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 9px 12px;
            text-align: center;
            border-right: 1px solid #e2e8f0;
        }
        .nutrition-table th:last-child { border-right: none; }
        .nutrition-table td {
            padding: 14px 12px;
            text-align: center;
            border-right: 1px solid #f1f5f9;
            border-top: 1px solid #f1f5f9;
        }
        .nutrition-table td:last-child { border-right: none; }
        .nutrition-icon { font-size: 18px; display: block; margin-bottom: 4px; }
        .nutrition-value {
            font-size: 17px;
            font-weight: 800;
            color: #1e293b;
            line-height: 1;
            display: block;
        }
        .nutrition-value.highlight { color: #1e40af; }
        .nutrition-unit {
            font-size: 9px;
            color: #94a3b8;
            font-weight: 500;
            display: block;
            margin-top: 2px;
        }

        /* ===== SIGNATURE SECTION ===== */
        .signature-section {
            margin-top: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
        }
        .sign-box {
            text-align: center;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px 10px;
        }
        .sign-role {
            font-size: 11px;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 2px;
        }
        .sign-role-subtitle {
            font-size: 10px;
            color: #94a3b8;
            margin-bottom: 48px;
        }
        .sign-line {
            border-top: 1.5px solid #334155;
            margin-bottom: 5px;
        }
        .sign-name {
            font-size: 12px;
            font-weight: 700;
            color: #1e293b;
        }
        .sign-nip {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 2px;
        }
        .sign-location {
            font-size: 10.5px;
            color: #64748b;
            margin-bottom: 6px;
        }

        /* ===== FOOTER ===== */
        .doc-footer {
            margin-top: 28px;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #cbd5e1;
        }

        /* ===== PRINT MEDIA ===== */
        @media print {
            body { background: #fff !important; }
            .print-toolbar { display: none !important; }
            .page-wrapper {
                margin: 0 !important;
                padding: 1cm 1.2cm !important;
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                max-width: none !important;
            }
            @page { margin: 1.2cm; size: A4; }
            .menu-card, .meta-table, .sign-box { break-inside: avoid; }
        }
    </style>
</head>
<body>
    <!-- Toolbar (screen only) -->
    <div class="print-toolbar">
        <span>📄 Pratinjau Cetak — SPPG Mutih Kulon</span>
        <button class="print-btn" onclick="window.print()">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="page-wrapper">

        <!-- Header -->
        <div class="doc-header">
            <img class="doc-logo" src="https://i.ibb.co.com/8gDNvQZV/download-removebg-preview.png" alt="Logo SPPG">
            <div class="doc-header-text">
                <div class="org-name">SPPG Mutih Kulon</div>
                <div class="org-sub">Badan Gizi Nasional &mdash; Program Makan Bergizi Gratis</div>
                <div class="org-sub">Kel. Mutih Kulon Rt 004/Rw 004, Kec. Wedung, Kab. Demak, Jawa Tengah</div>
            </div>
            <div class="doc-header-right">
                <span>Diterbitkan</span>
                <strong><?= $printData['tercetak'] ?></strong>
            </div>
        </div>

        <!-- Document Title -->
        <div class="doc-title">
            <h2>Lembar Penyerahan Makanan Bergizi</h2>
        </div>

        <!-- Meta Info Table -->
        <div class="section-title">Informasi Distribusi</div>
        <table class="meta-table">
            <tr>
                <td class="label">Tanggal</td>
                <td class="colon">:</td>
                <td class="value"><?= $printData['tanggal'] ?></td>
            </tr>
            <tr>
                <td class="label">Sekolah Penerima</td>
                <td class="colon">:</td>
                <td class="value"><?= $printData['sekolah'] ?></td>
            </tr>
            <tr>
                <td class="label">Jumlah Porsi</td>
                <td class="colon">:</td>
                <td class="value"><?= $printData['porsi'] ?> porsi</td>
            </tr>
            <tr>
                <td class="label">Nama Penerima</td>
                <td class="colon">:</td>
                <td class="value"><?= $printData['penerima'] ?></td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td class="colon">:</td>
                <td class="value"><span class="status-ok">&#10003; Terverifikasi</span></td>
            </tr>
        </table>

        <!-- Menu Section -->
        <div class="section-title">Detail Menu Makanan</div>
        <div class="menu-card">
            <div class="menu-card-header">
                <div class="menu-icon">🍽️</div>
                <div>
                    <div class="menu-main-name"><?= $printData['menu'] ?></div>
                    <div class="menu-fruit">🍎 Buah Pendamping: <?= $printData['buah'] ?></div>
                </div>
            </div>
            <!-- Nutrition Table -->
            <table class="nutrition-table">
                <thead>
                    <tr>
                        <th>🔥 Kalori</th>
                        <th>🌾 Karbohidrat</th>
                        <th>🥩 Protein</th>
                        <th>🫙 Lemak</th>
                        <th>💊 Vitamin</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <span class="nutrition-value highlight"><?= $printData['kalori'] ?></span>
                            <span class="nutrition-unit">kkal</span>
                        </td>
                        <td>
                            <span class="nutrition-value"><?= $printData['karbohidrat'] ?></span>
                            <span class="nutrition-unit">gram</span>
                        </td>
                        <td>
                            <span class="nutrition-value"><?= $printData['protein'] ?></span>
                            <span class="nutrition-unit">gram</span>
                        </td>
                        <td>
                            <span class="nutrition-value"><?= $printData['lemak'] ?></span>
                            <span class="nutrition-unit">gram</span>
                        </td>
                        <td>
                            <span class="nutrition-value" style="font-size:12px;"><?= $printData['vitamin'] ?></span>
                            <span class="nutrition-unit">&nbsp;</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Signature Section -->
        <div class="section-title">Tanda Tangan</div>
        <div style="text-align:right; font-size:10.5px; color:#64748b; margin-bottom:6px;">Mutih Kulon, <?= $printData['tercetak'] ?></div>
        <div class="signature-section">
            <div class="sign-box">
                <div class="sign-role">Ahli Gizi</div>
                <div class="sign-role-subtitle">SPPG Mutih Kulon</div>
                <div class="sign-line"></div>
                <div class="sign-name"><?= $printData['gizi'] ?></div>
                <div class="sign-nip">NIP. _______________</div>
            </div>
            <div class="sign-box">
                <div class="sign-role">Kepala SPPG</div>
                <div class="sign-role-subtitle">SPPG Mutih Kulon</div>
                <div class="sign-line"></div>
                <div class="sign-name"><?= $printData['sppg'] ?></div>
                <div class="sign-nip">NIP. _______________</div>
            </div>
            <div class="sign-box">
                <div class="sign-role">Penerima</div>
                <div class="sign-role-subtitle"><?= $printData['sekolah'] ?></div>
                <div class="sign-line"></div>
                <div class="sign-name"><?= $printData['penerima'] ?></div>
                <div class="sign-nip">Jabatan: _______________</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="doc-footer">
            <span>Dokumen ini diterbitkan secara digital oleh Sistem SPPG Mutih Kulon</span>
            <span>&copy; Badan Gizi Nasional <?= $printData['tercetak'] ?></span>
        </div>

    </div>
</body>
</html>
