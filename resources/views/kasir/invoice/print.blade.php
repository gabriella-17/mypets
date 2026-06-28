<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice['no_invoice'] }} — MyPets</title>
    <style>
        :root {
            --mp-blue: #1a3a6b;
            --mp-orange: #e8611a;
            --mp-border: #e2e6f0;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 13px;
            color: #1f2937;
            margin: 0;
            padding: 32px;
            background: #fff;
        }
        .sheet { max-width: 640px; margin: 0 auto; }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px solid var(--mp-border);
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .brand { display: flex; gap: 8px; align-items: center; }
        .brand-name { font-weight: 700; color: var(--mp-blue); font-size: 17px; }
        .brand-sub { font-size: 11px; color: #6b7280; }
        .invoice-no { font-family: monospace; font-weight: 700; text-align: right; }
        .posting-date { font-size: 11px; color: #9ca3af; text-align: right; }
        .status {
            display: inline-block; padding: 3px 12px; border-radius: 20px;
            font-size: 11px; font-weight: 700; margin-top: 6px;
        }
        .status-lunas { background: #d1fae5; color: #065f46; }
        .status-dp { background: #fef3c7; color: #92400e; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 20px; }
        .info-label { font-size: 10px; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.04em; }
        .info-value { font-weight: 600; }
        .info-sub { font-size: 11px; color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        thead th {
            text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.04em;
            color: #6b7280; background: #f9fafb; padding: 8px 10px; border: 1px solid var(--mp-border);
        }
        tbody td { padding: 8px 10px; border: 1px solid var(--mp-border); font-size: 12.5px; }
        .text-end { text-align: right; }
        .totals { display: flex; justify-content: flex-end; }
        .totals-box { min-width: 240px; }
        .totals-row { display: flex; justify-content: space-between; padding: 3px 0; font-size: 12.5px; }
        .totals-row.muted { color: #6b7280; }
        .totals-row.grand {
            border-top: 1.5px solid var(--mp-border); margin-top: 6px; padding-top: 8px;
            font-weight: 700; font-size: 15px; color: var(--mp-blue);
        }
        .footer { text-align: center; margin-top: 28px; padding-top: 14px; border-top: 1px solid var(--mp-border); font-size: 11px; color: #6b7280; }
        .footer .small { font-size: 10px; color: #9ca3af; }
        .no-print { text-align: center; margin-top: 20px; }
        .btn-print {
            background: var(--mp-blue); color: #fff; border: none; padding: 8px 20px;
            border-radius: 6px; font-size: 13px; cursor: pointer;
        }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="header">
            <div class="brand">
                <span style="font-size:22px;">🐾</span>
                <div>
                    <div class="brand-name">MYpets</div>
                    <div class="brand-sub">Pet Salon &amp; Pet Hotel</div>
                    <div class="brand-sub">Jl. T. Amir Hamzah No. 55A, Medan</div>
                </div>
            </div>
            <div>
                <div class="invoice-no">{{ $invoice['no_invoice'] }}</div>
                <div class="posting-date">Posting Date: {{ $invoice['tanggal']->format('d F Y') }}</div>
                <div style="text-align:right;">
                    @if($invoice['status_bayar']==='lunas')
                        <span class="status status-lunas">LUNAS</span>
                    @else
                        <span class="status status-dp">BELUM LUNAS</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="info-grid">
            <div>
                <div class="info-label">Nama Pemilik</div>
                <div class="info-value">{{ $invoice['nama_pemilik'] }}</div>
                <div class="info-sub">{{ $invoice['no_telepon'] }}</div>
            </div>
            <div>
                <div class="info-label">Data Hewan</div>
                <div class="info-value">{{ $invoice['nama_hewan'] }}</div>
                <div class="info-sub">
                    {{ ucfirst($invoice['jenis_hewan']) }}
                    @if($invoice['ras']) · {{ $invoice['ras'] }} @endif
                    · {{ $invoice['berat'] }} kg
                </div>
            </div>
            <div>
                <div class="info-label">Kasir</div>
                <div class="info-value">{{ $invoice['kasir'] }}</div>
            </div>
            <div>
                <div class="info-label">Metode Bayar</div>
                <div class="info-value">{{ $invoice['metode_bayar'] ?? '-' }}</div>
            </div>
            @if($invoice['jenis']==='pet_hotel')
            <div>
                <div class="info-label">Tanggal Masuk</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($invoice['tgl_masuk'])->format('d M Y') }}</div>
            </div>
            <div>
                <div class="info-label">Tanggal Keluar</div>
                <div class="info-value">
                    {{ \Carbon\Carbon::parse($invoice['tgl_keluar'])->format('d M Y') }}
                    <span style="font-weight:400; color:#6b7280;">({{ $invoice['jumlah_hari'] }} malam)</span>
                </div>
            </div>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Description</th>
                    <th class="text-end">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice['items'] as $item)
                <tr>
                    <td style="font-weight:600;">{{ $item['nama'] }}</td>
                    <td style="color:#6b7280;">{{ $item['deskripsi'] }}</td>
                    <td class="text-end" style="font-weight:600;">
                        {{ $item['harga'] !== null ? 'Rp '.number_format($item['harga'], 0, ',', '.') : '—' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div class="totals-box">
                <div class="totals-row muted">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($invoice['subtotal'], 0, ',', '.') }}</span>
                </div>
                <div class="totals-row muted">
                    <span>Diskon</span>
                    <span>{{ $invoice['diskon'] > 0 ? 'Rp '.number_format($invoice['diskon'], 0, ',', '.') : '-' }}</span>
                </div>
                <div class="totals-row grand">
                    <span>Total</span>
                    <span>Rp {{ number_format($invoice['total'], 0, ',', '.') }}</span>
                </div>
                @if($invoice['jenis']==='pet_hotel')
                <div class="totals-row muted">
                    <span>DP dibayar</span>
                    <span>Rp {{ number_format($invoice['dp_dibayar'], 0, ',', '.') }}</span>
                </div>
                <div class="totals-row" style="font-weight:700; color: {{ $invoice['sisa_bayar'] > 0 ? '#e8611a' : '#16a34a' }};">
                    <span>Sisa pembayaran</span>
                    <span>Rp {{ number_format($invoice['sisa_bayar'], 0, ',', '.') }}</span>
                </div>
                @endif
            </div>
        </div>

        @if($invoice['catatan'])
        <div style="margin-top:14px; font-size:11px; color:#6b7280;">
            Catatan: {{ $invoice['catatan'] }}
        </div>
        @endif

        <div class="footer">
            Terima kasih telah mempercayakan perawatan hewan kesayangan Anda kepada MyPets Smart<br>
            <span class="small">Simpan struk ini sebagai bukti pembayaran yang sah · MyPets Indonesia</span>
        </div>
    </div>

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak / Simpan sebagai PDF</button>
    </div>

    <script>
        // Auto-buka dialog print agar pengguna bisa langsung "Save as PDF" dari browser.
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 300);
        });
    </script>
</body>
</html>
