<!DOCTYPE html>
<html>
<head>
    <title>Surat PDF</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 10px; }
        .logo { float: left; width: 80px; }
        .kop { text-align: center; }
        .line { border-top: 2px solid #000; margin: 10px 0 20px 0; }
        .meta { margin-bottom: 10px; }
        .meta td { vertical-align: top; padding: 2px 5px; }
        .content { margin-top: 20px; }
        .signature { margin-top: 40px; text-align: right; }
        .bold { font-weight: bold; }
        .underline { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="header">
        <table width="100%">
            <tr>
                <td width="80">
                    <!-- Ganti src logo sesuai lokasi logo Anda -->
                    <img src="{{ public_path('images/logo.png') }}" alt="Logo" width="70">
                </td>
                <td class="kop">
                    <div style="font-size:16px; font-weight:bold;">PEMERINTAH KABUPATEN BADUNG</div>
                    <div style="font-size:14px; font-weight:bold;">DINAS KESEHATAN</div>
                    <div style="font-size:14px; font-weight:bold;">UPTD PUSKESMAS ABIANSEMAL</div>
                    <div style="font-size:12px;">
                        Jl. Raya Abiansemal No. 63 Desa Taman Abiansemal Telp 082115376227<br>
                        Hotline SMS: 082321282128 e_mail : puskemasabiansemal@gmail.com<br>
                        Website: puskemasabs.badung.go.id &nbsp;&nbsp;&nbsp; Kode pos 123456
                    </div>
                </td>
            </tr>
        </table>
        <div class="line"></div>
    </div>
    <div style="text-align:right; margin-bottom:10px;">
        Cidahu, {{ \Carbon\Carbon::parse($surat->tgl)->translatedFormat('d F Y') }}
    </div>
    <table class="meta" width="100%">
        <tr>
            <td width="120">Nomor</td>
            <td width="10">:</td>
            <td>{{ $surat->nomor_surat }}/{{$surat->tahun_surat}}/{{$surat->kasi}}</td>
            <td>Kepada :</td>
        </tr>
        <tr>
            <td>Sifat</td>
            <td>:</td>
            <td>Segera</td>
            <td>Yth. Kepala Desa {{ $surat->banjar }}</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>-</td>
            <td>Di -</td>
        </tr>
        <tr>
            <td>Hal</td>
            <td>:</td>
            <td>Pemberitahuan Posyandu Remaja</td>
            <td class="bold underline">{{ strtoupper($surat->banjar) }}</td>
        </tr>
    </table>
    <div class="content">
        <p>
            Dengan ini melaporakan telah dilakukan kegiatan posyandu remaja. Berikut merupakan hasil dan dokumentasi kegiatan (POSYANDU) Remaja. <br> Maka dengan ini kami mohon bantuan dan kerjasamanya agar dapat mencairkan dana pasca kegiatan (Remaja Usia 10 - 18 tahun) dengan detail kegiatan sebagai berikut:
        </p>
        <table>
            <tr>
                <td width="80">Hari</td>
                <td width="10">:</td>
                <td>{{ \Carbon\Carbon::parse($surat->tgl)->translatedFormat('l') }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::parse($surat->tgl)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Jam</td>
                <td>:</td>
                <td>{{ $surat->waktu }} WIB S/D Selesai</td>
            </tr>
            <tr>
                <td>Tempat</td>
                <td>:</td>
                <td>Balai Desa {{ $surat->banjar }}</td>
            </tr>
            <tr>
                <td>Catatan</td>
                <td>:</td>
                <td class="bold">Sasaran diharapkan memakai pakaian olah raga</td>
            </tr>
        </table>
        <p>
            Demikian disampaikan atas bantuan dan kerjasamanya kami ucapkan terimakasih.
        </p>
    </div>
    <div class="signature">
        <div>KEPALA UPTD PUSKESMAS DTP CIDAHU</div>
        <div>KECAMATAN CIDAHU</div>
        <br><br><br>
        <div class="bold underline">{{ $surat->petugas }}</div>
    </div>
</body>
</html>