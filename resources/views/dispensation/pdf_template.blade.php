<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Surat Dispensasi - {{ $dispensation->student_name }}</title>
    <style>
        /* Mengatur font default yang umum ada untuk PDF */
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            margin: 45px;
        }
        
        /* KOP SURAT */
        .header {
            width: 100%;
            text-align: center;
            border-bottom: 3px solid black;
            padding-bottom: 15px;
            margin-bottom: 0px; /* Reset margin */
        }
        .header img {
            /* Posisikan logo di kiri */
            position: absolute;
            left: 45px; /* Sesuaikan dengan margin body */
            top: 40px; /* Sesuaikan dengan margin body */
            height: 80px; /* Atur tinggi logo */
        }
        .header .school-name {
            font-size: 16pt;
            font-weight: bold;
        }
        .header .main-title {
            font-size: 18pt;
            font-weight: bold;
        }
        .header .address {
            font-size: 10pt;
            margin-top: 5px;
        }
        
        /* JUDUL SURAT */
        .title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            margin-top: 30px; /* Beri jarak dari kop surat */
        }
        
        /* ISI SURAT */
        .content {
            margin-top: 30px;
            line-height: 1.6;
            text-align: justify;
        }
        .details {
            margin-top: 20px;
            margin-bottom: 20px;
            margin-left: 40px; /* Menjorok ke dalam */
        }
        .details table {
            border-collapse: collapse; /* Hilangkan spasi antar sel */
            width: 100%;
        }
        .details td {
            padding: 4px 0;
            vertical-align: top; /* Jaga agar : rata atas */
        }
        .details td:first-child {
            width: 100px; /* Lebar tetap untuk label */
        }
        .details td:nth-child(2) {
            width: 20px; /* Lebar tetap untuk : */
        }
        
        /* TANDA TANGAN */
        .signature-section {
            margin-top: 40px;
            width: 100%;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }
        .signature-table td {
            width: 50%; /* Bagi dua kolom */
            text-align: center;
            padding: 10px;
        }
        .signature-space {
            height: 70px; /* Ruang kosong untuk ttd */
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- 1. KOP SURAT -->
    <div class="header">
        <!-- Path ke logo menggunakan public_path() agar domPDF bisa menemukannya -->
        <img src="{{ public_path('images/logo.png') }}" alt="Logo">
        
        <div class="school-name">PEMERINTAH PROVINSI KALIMANTAN TIMUR</div>
        <div class="school-name">DINAS PENDIDIKAN DAN KEBUDAYAAN</div>
        <div class="main-title">SMA NEGERI 3 BONTANG</div>
        <!-- Ganti dengan alamat sekolah Anda yang sebenarnya -->
        <div class="address">
            Jl. P.M. Noor, Bontang Utara, Kota Bontang, Kalimantan Timur 75311
        </div>
    </div>

    <!-- 2. JUDUL SURAT -->
    <div class="title">
        SURAT IZIN DISPENSASI
    </div>

    <!-- 3. ISI SURAT -->
    <div class="content">
        <p>Yang bertanda tangan di bawah ini, Wali Kelas dan Guru Piket SMA Negeri 3 Bontang, dengan ini memberikan izin dispensasi kepada siswa:</p>
        
        <div class="details">
            <table>
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td><strong>{{ $dispensation->student_name }}</strong></td>
                </tr>
                <tr>
                    <td>Kelas</td>
                    <td>:</td>
                    <td>{{ $dispensation->student_class }}</td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>:</td>
                    <td>{{ \Carbon\Carbon::parse($dispensation->dispensation_date)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Jam Keluar</td>
                    <td>:</td>
                    <!-- 
                        Menggunakan format 'H:i' (H besar) untuk skema 24 jam.
                        Contoh: 14:30
                    -->
                    <td>Pukul {{ date('H:i', strtotime($dispensation->dispensation_time)) }} WITA</td>
                </tr>
                <tr>
                    <td>Alasan</td>
                    <td>:</td>
                    <td>{{ $dispensation->reason }}</td>
                </tr>
            </table>
        </div>

        <p>Demikian surat izin dispensasi ini dibuat untuk dapat dipergunakan sebagaimana mestinya. Atas perhatian dan kerjasamanya, kami ucapkan terima kasih.</p>
    </div>

    <!-- 4. TANDA TANGAN -->
    <div class="signature-section">
        <table class="signature-table">
            <tr>
                <td>
                    Mengetahui,<br>
                    Wali Kelas
                    <div class="signature-space"></div>
                    <div class="signature-name">{{ $dispensation->guardian->name }}</div>
                </td>
                <td>
                    Bontang, {{ \Carbon\Carbon::parse($dispensation->updated_at)->translatedFormat('d F Y') }}<br>
                    Menyetujui,<br>
                    Guru Piket
                    <div class="signature-space"></div>
                    <div class="signature-name">{{ $dispensation->picketTeacher->name }}</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>

