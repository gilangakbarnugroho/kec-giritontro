@extends('letters.pdf.layout')

@section('title', 'Surat Pengantar Nikah - '.$letter->ticket_no)

@section('letter_body')
    <div class="doc-title">SURAT PENGANTAR NIKAH</div>

    <table class="meta-top">
        <tr>
            <td class="meta-label">Nomor</td>
            <td class="meta-colon">:</td>
            <td>${nomor_naskah}</td>
            <td class="meta-date">Giritontro, ${tanggal_naskah}</td>
        </tr>
        <tr>
            <td class="meta-label">Sifat</td>
            <td class="meta-colon">:</td>
            <td colspan="2">${sifat_naskah}</td>
        </tr>
        <tr>
            <td class="meta-label">Lampiran</td>
            <td class="meta-colon">:</td>
            <td colspan="2">{{ $lampiran ?: '1 berkas' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Hal</td>
            <td class="meta-colon">:</td>
            <td colspan="2">Pengantar Persyaratan Pernikahan</td>
        </tr>
    </table>

    <div class="recipient">
        Yth. Kepala Kantor Urusan Agama Kecamatan Giritontro<br>
        di<br>
        <span class="indent">Giritontro</span>
    </div>

    <p class="body-para">Dengan hormat,</p>
    <p class="body-para">Bersama ini kami menerangkan dan mengantar permohonan pencatatan pernikahan warga berikut:</p>

    <table class="data-table">
        <tr>
            <td class="data-label">Calon suami</td>
            <td class="data-colon">:</td>
            <td>{{ $data['nama_calon_suami'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">NIK calon suami</td>
            <td class="data-colon">:</td>
            <td>{{ $data['nik_calon_suami'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Tempat/tanggal lahir</td>
            <td class="data-colon">:</td>
            <td>{{ $data['ttl_calon_suami'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Alamat</td>
            <td class="data-colon">:</td>
            <td>{{ $data['alamat_calon_suami'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label" style="padding-top:6px;">Calon istri</td>
            <td class="data-colon" style="padding-top:6px;">:</td>
            <td style="padding-top:6px;">{{ $data['nama_calon_istri'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">NIK calon istri</td>
            <td class="data-colon">:</td>
            <td>{{ $data['nik_calon_istri'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Tempat/tanggal lahir</td>
            <td class="data-colon">:</td>
            <td>{{ $data['ttl_calon_istri'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Alamat</td>
            <td class="data-colon">:</td>
            <td>{{ $data['alamat_calon_istri'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label" style="padding-top:6px;">Rencana akad</td>
            <td class="data-colon" style="padding-top:6px;">:</td>
            <td style="padding-top:6px;">{{ $data['tanggal_rencana_akad'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Tempat akad</td>
            <td class="data-colon">:</td>
            <td>{{ $data['tempat_akad'] ?? '' }}</td>
        </tr>
    </table>

    <p class="body-para">
        Sehubungan dengan rencana pernikahan tersebut, kami mohon agar yang bersangkutan dapat diproses sesuai ketentuan dan persyaratan administrasi yang berlaku pada Kantor Urusan Agama.
    </p>
    <p class="body-para">
        Demikian surat pengantar ini kami sampaikan. Atas perhatian dan kerja sama, kami ucapkan terima kasih.
    </p>

    <div class="signature-wrap">
        <div class="signature-box">
            <div>Camat Giritontro,</div>
            <div class="ttd-space">${ttd_pengirim}</div>
            <div><strong>${nama_pengirim}</strong></div>
            <div>NIP. ${nip_pengirim}</div>
        </div>
    </div>
@endsection
