@extends('letters.pdf.layout')

@section('title', 'Surat Pengantar Permohonan Kartu Keluarga - '.$letter->ticket_no)

@section('letter_body')
    <div class="doc-title">SURAT PENGANTAR PERMOHONAN KARTU KELUARGA</div>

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
            <td colspan="2">Pengantar Permohonan Kartu Keluarga</td>
        </tr>
    </table>

    <div class="recipient">
        Yth. Kepala Dinas Kependudukan dan Pencatatan Sipil Kabupaten Wonogiri<br>
        di<br>
        <span class="indent">Wonogiri</span>
    </div>

    <p class="body-para">Dengan hormat,</p>
    <p class="body-para">Bersama ini kami mengantar permohonan pelayanan administrasi Kartu Keluarga (KK) bagi warga berikut:</p>

    <table class="data-table">
        <tr>
            <td class="data-label">Nama kepala keluarga</td>
            <td class="data-colon">:</td>
            <td>{{ $data['nama_kepala_keluarga'] ?? $letter->applicant_name }}</td>
        </tr>
        <tr>
            <td class="data-label">NIK</td>
            <td class="data-colon">:</td>
            <td>{{ $data['nik_kepala_keluarga'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Nomor KK saat ini</td>
            <td class="data-colon">:</td>
            <td>{{ $data['nomor_kk_lama'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Alamat</td>
            <td class="data-colon">:</td>
            <td>{{ $data['alamat_lengkap'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Jenis permohonan</td>
            <td class="data-colon">:</td>
            <td>{{ $data['jenis_permohonan_kk'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Keterangan</td>
            <td class="data-colon">:</td>
            <td>{{ $data['keterangan_permohonan'] ?? '' }}</td>
        </tr>
    </table>

    <p class="body-para">
        Permohonan ini disampaikan untuk diproses lebih lanjut sesuai ketentuan administrasi kependudukan yang berlaku. Dokumen pendukung yang diperlukan telah dilampirkan untuk menjadi bahan verifikasi.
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
