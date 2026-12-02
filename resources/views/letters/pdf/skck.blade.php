@extends('letters.pdf.layout')

@section('title', 'Surat Pengantar SKCK - '.$letter->ticket_no)

@section('letter_body')
    <div class="doc-title">SURAT PENGANTAR SKCK</div>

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
            <td colspan="2">{{ $lampiran ?: '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Hal</td>
            <td class="meta-colon">:</td>
            <td colspan="2">Pengantar Permohonan SKCK</td>
        </tr>
    </table>

    <div class="recipient">
        Yth. Kepala Kepolisian Sektor {{ $data['nama_polsek'] ?? '' }}<br>
        di<br>
        <span class="indent">{{ $data['wilayah_polsek'] ?? '' }}</span>
    </div>

    <p class="body-para">Dengan hormat,</p>
    <p class="body-para">Yang bertanda tangan di bawah ini, Camat Giritontro, menerangkan bahwa:</p>

    <table class="data-table">
        <tr>
            <td class="data-label">Nama</td>
            <td class="data-colon">:</td>
            <td>{{ $data['nama_pemohon'] ?? $letter->applicant_name }}</td>
        </tr>
        <tr>
            <td class="data-label">NIK</td>
            <td class="data-colon">:</td>
            <td>{{ $data['nik_pemohon'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Tempat, tanggal lahir</td>
            <td class="data-colon">:</td>
            <td>{{ $data['tempat_tanggal_lahir'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Jenis kelamin</td>
            <td class="data-colon">:</td>
            <td>{{ $data['jenis_kelamin'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Agama</td>
            <td class="data-colon">:</td>
            <td>{{ $data['agama'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Pekerjaan</td>
            <td class="data-colon">:</td>
            <td>{{ $data['pekerjaan'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="data-label">Alamat</td>
            <td class="data-colon">:</td>
            <td>{{ $data['alamat_lengkap'] ?? '' }}</td>
        </tr>
    </table>

    <p class="body-para">
        Berdasarkan keterangan yang bersangkutan, nama tersebut di atas adalah benar warga yang berdomisili di wilayah Kecamatan Giritontro.
        Surat pengantar ini diberikan untuk keperluan pengajuan Surat Keterangan Catatan Kepolisian (SKCK).
    </p>
    <p class="body-para">
        Demikian surat pengantar ini dibuat untuk dipergunakan sebagaimana mestinya. Atas perhatian dan kerja sama yang baik, kami ucapkan terima kasih.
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
