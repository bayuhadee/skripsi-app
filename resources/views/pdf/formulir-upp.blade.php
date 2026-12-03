<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Formulir Pendaftaran UPP</title>
<style>
    @page { margin: 1.5cm 2cm; }
    body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; }
    table { width: 100%; border-collapse: collapse; }
    td { vertical-align: top; padding: 2px 0; }
    .kop { border-bottom: 3px double #000; padding-bottom: 6px; margin-bottom: 14px; }
    .kop td { vertical-align: middle; }
    .kop .teks { text-align: center; }
    .kop .univ { font-size: 14pt; font-weight: bold; }
    .kop .fak { font-size: 16pt; font-weight: bold; }
    .judul { text-align: center; font-weight: bold; font-size: 13pt; margin: 6px 0 16px; }
    .ttd { margin-top: 24px; }
    .ttd td { text-align: center; }
</style>
</head>
<body>

@if ($kop)
    <img src="{{ $kop }}" style="width: 100%; margin-bottom: 12px;">
@else
    <table class="kop">
        <tr>
            <td style="width: 18%;">@if ($logo = \App\Support\Logo::pdfSrc())<img src="{{ $logo }}" style="height: 70px;">@endif</td>
            <td class="teks">
                <div class="univ">UNIVERSITAS WARMADEWA</div>
                <div class="fak">FAKULTAS EKONOMI DAN BISNIS</div>
            </td>
            <td style="width: 18%;"></td>
        </tr>
    </table>
@endif

<div class="judul">FORMULIR PENDAFTARAN<br>USULAN PROPOSAL PENELITIAN</div>

<table>
    <tr><td colspan="4">Yang namanya tersebut di bawah ini</td></tr>
    <tr><td style="width:5%"></td><td style="width:30%">Nama</td><td style="width:2%">:</td><td>{{ $nama }}</td></tr>
    <tr><td></td><td>NPM</td><td>:</td><td>{{ $upp->npm }}</td></tr>
    <tr><td></td><td>Jurusan</td><td>:</td><td>{{ $jurusan }}</td></tr>
    <tr><td></td><td>No. Telp/Hp</td><td>:</td><td>{{ $upp->telp }}</td></tr>
    <tr><td></td><td>Pemb. Akademik</td><td>:</td><td>{{ $upp->dosenPA }}</td></tr>
</table>

<table style="margin-top: 12px;">
    <tr><td style="width:5%">I</td><td colspan="3">Judul Proposal/UPP</td></tr>
    <tr><td></td><td colspan="3"><strong>{{ $upp->judul }}</strong></td></tr>
    <tr><td colspan="4">&nbsp;</td></tr>

    <tr><td>II</td><td colspan="3">Rencana Ujian Skripsi</td></tr>
    <tr><td></td><td style="width:3%"></td><td style="width:30%">- Hari, Tanggal</td><td>: .......................................</td></tr>
    <tr><td></td><td></td><td>- Waktu</td><td>: .......................................</td></tr>
    <tr><td></td><td></td><td>- Tempat</td><td>: .......................................</td></tr>
    <tr><td colspan="4">&nbsp;</td></tr>

    <tr><td>III</td><td colspan="3">Penguji Ujian Skripsi</td></tr>
    <tr><td></td><td></td><td>- Ketua/Penguji</td><td>: ....................................... (Pembimbing I)</td></tr>
    <tr><td></td><td></td><td>- Sekretaris/Penguji</td><td>: ....................................... (Pembimbing II)</td></tr>
    <tr><td></td><td></td><td>- Anggota/Penguji</td><td>: ....................................... (Kejur/Sekjur)</td></tr>
    <tr><td colspan="4">&nbsp;</td></tr>

    <tr><td>IV</td><td colspan="3">Kelengkapan Administrasi</td></tr>
    <tr><td></td><td></td><td colspan="2">- Kelengkapan SPP, SKS, KRS Skripsi</td></tr>
    <tr><td></td><td></td><td colspan="2">- Transkrip Akademik</td></tr>
    <tr><td></td><td></td><td colspan="2">- Fotocopy Sertifikat Pemantapan UPP, Lab dan Seminar Dosen</td></tr>
    <tr><td colspan="4">&nbsp;</td></tr>

    <tr><td></td><td colspan="3">Demikian untuk mendapat tindak lanjut sebagaimana mestinya.</td></tr>
</table>

<table class="ttd">
    <tr><td style="width:50%"></td><td>Denpasar, {{ $tanggal }}</td></tr>
    <tr><td></td><td>Ka. Prodi {{ $jurusan }}</td></tr>
    <tr><td></td><td style="height: 70px;"></td></tr>
    <tr><td></td><td>( {{ $pejabat?->nama_lengkap ?? '.......................................' }} )</td></tr>
    <tr><td></td><td>NIP. {{ $pejabat?->NIP }}</td></tr>
</table>

</body>
</html>
