<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 20mm;
            size: A4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background: white;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #8B4513;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #8B4513;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .company-info {
            font-size: 11px;
            color: #666;
            margin-bottom: 15px;
        }

        .report-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }

        .report-period {
            font-size: 13px;
            color: #666;
            background: #f8f9fa;
            padding: 8px 15px;
            border-radius: 5px;
            display: inline-block;
            border-left: 4px solid #8B4513;
        }

        .summary-section {
            display: flex;
            justify-content: space-between;
            margin: 25px 0;
            gap: 15px;
        }

        .summary-card {
            flex: 1;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            border-top: 3px solid #8B4513;
        }

        .summary-label {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #8B4513;
        }

        .table-container {
            margin: 20px 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        }

        th {
            padding: 12px 10px;
            color: white;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            text-align: left;
        }

        th:first-child { text-align: center; }
        th:last-child { text-align: right; }

        tbody tr {
            border-bottom: 1px solid #e9ecef;
        }

        tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        tbody tr:hover {
            background: #e9ecef;
        }

        td {
            padding: 10px;
            border: none;
            font-size: 11px;
            vertical-align: middle;
        }

        .date-cell {
            text-align: center;
            font-weight: 600;
            color: #8B4513;
        }

        .customer-cell {
            font-weight: 500;
        }

        .method-cell {
            text-align: center;
        }

        .method-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .method-dine-in {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .method-takeaway {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .method-delivery {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        .total-cell {
            text-align: right;
            font-weight: bold;
            color: #8B4513;
            font-size: 12px;
        }

        .footer-summary {
            margin-top: 20px;
            border-top: 2px solid #8B4513;
            padding-top: 15px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8f9fa;
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .total-label {
            font-weight: bold;
            font-size: 13px;
            color: #333;
        }

        .total-value {
            font-weight: bold;
            font-size: 16px;
            color: #8B4513;
        }

        .report-footer {
            margin-top: 40px;
            border-top: 1px solid #dee2e6;
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 10px;
            color: #666;
        }

        .print-info {
            text-align: left;
        }

        .signature-area {
            text-align: right;
            min-width: 200px;
        }

        .signature-line {
            border-top: 1px solid #333;
            margin-top: 50px;
            padding-top: 5px;
            text-align: center;
            font-weight: bold;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }

        /* Print specific styles */
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .summary-section {
                page-break-inside: avoid;
            }

            .table-container {
                page-break-inside: avoid;
            }

            thead {
                display: table-header-group;
            }

            tr {
                page-break-inside: avoid;
            }
        }

        /* Responsive untuk preview */
        @media screen and (max-width: 768px) {
            .summary-section {
                flex-direction: column;
            }

            .report-footer {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">Nama Restaurant Anda</div>
        <div class="company-info">
            Alamat: Jl. Contoh No. 123, Kota • Telp: (021) 123-4567 • Email: info@restaurant.com
        </div>
        <div class="report-title">Laporan Penjualan</div>
        <div class="report-period">
            Periode:
            @if(request('tanggal_mulai') && request('tanggal_selesai'))
                {{ \Carbon\Carbon::parse(request('tanggal_mulai'))->format('d F Y') }}
                s/d
                {{ \Carbon\Carbon::parse(request('tanggal_selesai'))->format('d F Y') }}
            @else
                Semua Data
            @endif
        </div>
    </div>

    @php
        $totalPenjualan = 0;
        $totalPesanan = count($pesanans ?? []);

        if(isset($pesanans)) {
            foreach($pesanans as $pesanan) {
                $totalPenjualan += $pesanan->total;
            }
        }

        $rataRata = $totalPesanan > 0 ? $totalPenjualan / $totalPesanan : 0;
    @endphp

    <div class="summary-section">
        <div class="summary-card">
            <div class="summary-label">Total Penjualan</div>
            <div class="summary-value">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Total Pesanan</div>
            <div class="summary-value">{{ $totalPesanan }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Rata-rata per Pesanan</div>
            <div class="summary-value">Rp{{ number_format($rataRata, 0, ',', '.') }}</div>
        </div>
    </div>

    @if(isset($pesanans) && count($pesanans) > 0)
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Pelanggan</th>
                        <th>Metode</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanans as $index => $pesanan)
                        <tr>
                            <td class="date-cell">
                                {{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->format('d/m/Y') }}
                            </td>
                            <td class="customer-cell">
                                {{ $pesanan->user->nama ?? 'Pelanggan Tidak Dikenal' }}
                            </td>
                            <td class="method-cell">
                                @php
                                    $metodeClass = match(strtolower($pesanan->metode)) {
                                        'dine in' => 'method-dine-in',
                                        'takeaway' => 'method-takeaway',
                                        'delivery' => 'method-delivery',
                                        default => 'method-dine-in'
                                    };
                                @endphp
                                <span class="method-badge {{ $metodeClass }}">
                                    {{ ucfirst($pesanan->metode) }}
                                </span>
                            </td>
                            <td class="total-cell">
                                Rp{{ number_format($pesanan->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="footer-summary">
            <div class="total-row">
                <span class="total-label">TOTAL KESELURUHAN PENJUALAN:</span>
                <span class="total-value">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</span>
            </div>
        </div>
    @else
        <div class="no-data">
            <p>Tidak ada data penjualan untuk periode yang dipilih</p>
        </div>
    @endif

    <div class="report-footer">
        <div class="print-info">
            <div>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y, H:i:s') }}</div>
            <div>Dibuat oleh: Sistem Laporan Restaurant</div>
        </div>
        <div class="signature-area">
            <div>Mengetahui,</div>
            <div class="signature-line">Pemilik Restaurant</div>
        </div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };

        // Close window after print dialog is closed
        window.onafterprint = function() {
            // Optional: close window after printing
            // window.close();
        };
    </script>
</body>
</html>
