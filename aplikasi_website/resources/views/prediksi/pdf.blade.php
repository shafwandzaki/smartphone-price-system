<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Valuasi {{ $p->brand }} {{ $p->model }}</title>
<style>
    @page { margin: 30px 36px 36px 36px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1f2937; line-height: 1.45; }
    table { border-collapse: collapse; width: 100%; }
    td, th { vertical-align: top; }
    .judul { font-size: 18px; font-weight: bold; color: #0f172a; margin: 0; }
    .merek { font-size: 20px; font-weight: bold; color: #0f172a; }
    .aksen { color: #0284c7; }
    .redup { color: #6b7280; }
    .kecil { font-size: 8.5px; }
    .garis { border-top: 2px solid #0284c7; margin: 10px 0 14px 0; }
    .h2 { font-size: 11.5px; font-weight: bold; color: #0f172a; margin: 18px 0 6px 0; border-bottom: 1px solid #e5e7eb; padding-bottom: 3px; }
    .kartu { border: 1px solid #d1d9e6; border-radius: 6px; padding: 10px 12px; }
    .kartu-utama { border: 1px solid #0284c7; background: #f0f9ff; border-radius: 6px; padding: 10px 12px; }
    .label { font-size: 8px; text-transform: uppercase; letter-spacing: 0.6px; color: #6b7280; font-weight: bold; }
    .angka { font-size: 17px; font-weight: bold; margin-top: 4px; }
    .spek td { padding: 5px 8px; border-bottom: 1px solid #eef2f7; }
    .spek td.k { color: #6b7280; width: 21%; }
    .spek td.v { font-weight: bold; width: 29%; }
    .foto td { text-align: center; padding: 0 5px; width: 33%; }
    .foto img { height: 150px; border: 1px solid #d1d9e6; }
    .aturan td { padding: 5px 8px; border-bottom: 1px solid #eef2f7; }
    .catatan { border: 1px solid #fde68a; background: #fffbeb; border-radius: 6px; padding: 8px 12px; color: #92400e; }
    .penafian { border: 1px solid #e5e7eb; background: #f9fafb; border-radius: 6px; padding: 8px 12px; color: #4b5563; margin-top: 16px; }
</style>
</head>
<body>

<table>
    <tr>
        <td>
            <div class="merek">Re<span class="aksen">sale</span></div>
            <div class="redup">Laporan Valuasi Smartphone Bekas</div>
        </td>
        <td style="text-align: right;" class="redup kecil">
            Tanggal valuasi: {{ $tanggal }}<br>
            No. laporan: {{ strtoupper(substr($p->uuid, 0, 8)) }}
        </td>
    </tr>
</table>
<div class="garis"></div>

<div class="judul">{{ $p->brand }} {{ $p->model }}</div>
<div class="redup">RAM {{ $p->ram_gb }} GB &middot; Penyimpanan {{ $p->storage_gb }} GB</div>

<table style="margin-top: 12px;">
    <tr>
        <td style="width: 38%; padding-right: 6px;">
            <div class="kartu-utama">
                <div class="label">Rekomendasi harga jual</div>
                <div class="angka aksen">{{ $rp($p->recommended_price) }}</div>
                <div class="redup kecil">Kisaran {{ $rp($p->recommended_price_min) }} - {{ $rp($p->recommended_price_max) }}</div>
            </div>
        </td>
        <td style="width: 31%; padding: 0 3px;">
            <div class="kartu">
                <div class="label">Harga pasar</div>
                <div class="angka">{{ $rp($p->market_price) }}</div>
                <div class="redup kecil">Estimasi dari spesifikasi</div>
            </div>
        </td>
        <td style="width: 31%; padding-left: 6px;">
            <div class="kartu">
                <div class="label">Kondisi fisik</div>
                <div class="angka">{{ $p->condition_category }}</div>
                <div class="redup kecil">Skor {{ number_format((float) $p->condition_score, 0) }} / 100 (100 = terbaik)</div>
            </div>
        </td>
    </tr>
</table>

<div class="h2">Spesifikasi perangkat</div>
<table class="spek">
    <tr>
        <td class="k">Merek &amp; model</td><td class="v">{{ $p->brand }} {{ $p->model }}</td>
        <td class="k">Lama pemakaian</td><td class="v">{{ $p->service_life_months }} bulan</td>
    </tr>
    <tr>
        <td class="k">Kapasitas RAM</td><td class="v">{{ $p->ram_gb }} GB</td>
        <td class="k">Garansi resmi</td><td class="v">{{ $p->has_warranty ? 'Ya' : 'Tidak' }}</td>
    </tr>
    <tr>
        <td class="k">Penyimpanan</td><td class="v">{{ $p->storage_gb }} GB</td>
        <td class="k">Kotak asli</td><td class="v">{{ $p->has_box ? 'Ya' : 'Tidak' }}</td>
    </tr>
    <tr>
        <td class="k">Battery health</td><td class="v">{{ $p->battery_health ? $p->battery_health . '%' : '-' }}</td>
        <td class="k">Aksesoris bawaan</td><td class="v">{{ $p->has_accessories ? 'Ya' : 'Tidak' }}</td>
    </tr>
</table>

<div class="h2">Penilaian kondisi fisik</div>
<p style="margin: 0 0 8px 0;">
    Kerusakan terdeteksi: <b>{{ count($p->detected_damage ?? []) > 0 ? implode(', ', $p->detected_damage) : 'tidak ada kerusakan layar yang terdeteksi' }}</b>. Skor keseluruhan memakai skor foto layar depan yang paling rendah.
</p>
@if (count($foto) > 0)
<table class="foto">
    <tr>
        @foreach ($foto as $f)
        <td>
            @if ($f['gambar'])
            <img src="{{ $f['gambar'] }}">
            @endif
            <div class="kecil" style="margin-top: 3px;"><b>{{ $f['label'] }}</b><br>Skor {{ $f['skor'] }}</div>
        </td>
        @endforeach
    </tr>
</table>
@endif

<div class="h2">Cara menghitung rekomendasi</div>
<p style="margin: 0 0 6px 0;">
    Harga rekomendasi adalah <b>{{ $p->fuzzy_ratio }}%</b> dari estimasi harga pasar, ditentukan dengan logika fuzzy
    (Mamdani) dari skor kondisi fisik dan segmen harga. Aturan yang berpengaruh:
</p>
@if (count($aturan) > 0)
<table class="aturan">
    @foreach ($aturan as $a)
    <tr><td>{{ $a['teks'] }}</td><td style="text-align: right; width: 90px;" class="redup">pengaruh {{ $a['kuat'] }}%</td></tr>
    @endforeach
</table>
@endif

@if (count($p->warnings ?? []) > 0)
<div class="h2">Catatan</div>
<div class="catatan">
    @foreach ($p->warnings as $w)
    &bull; {{ $w }}<br>
    @endforeach
</div>
@endif

<div class="penafian kecil">
    <b>Penting:</b> dokumen ini dihasilkan otomatis oleh sistem sebagai estimasi indikatif pada tanggal valuasi, bukan harga
    pasti dan bukan sertifikat atau penilaian resmi. Penilaian kondisi hanya mencakup retak atau benturan pada layar yang
    tampak pada foto layar depan; kondisi internal (baterai, fungsi komponen) tidak dinilai. Harga pasar dapat berubah.<br>
    Versi model: Random Forest {{ $p->rf_version }} &middot; CNN {{ $p->cnn_version }} &middot; Fuzzy {{ $p->fuzzy_version }}
</div>

</body>
</html>