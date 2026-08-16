<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Kelulusan - RS Citra Husada</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,400&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f1f5f9;
            font-family: 'Montserrat', sans-serif;
            text-align: center;
        }

        /* Container Sertifikat - Rasio Standar A4 Landscape */
        .certificate-container {
            width: 1050px;
            height: 742px;
            background-color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            padding: 40px 60px;
            margin: 40px auto;
            text-align: left;
            /* Pattern Garis Diagonal Halus Latar Belakang */
            background-image: repeating-linear-gradient(-45deg,
                    rgba(220, 220, 220, 0.15) 0px,
                    rgba(220, 220, 220, 0.15) 8px,
                    transparent 8px,
                    transparent 22px);
        }

        .certificate-container.page-2 {
            padding-top: 40px;
        }

        /* Watermark Logo Transparan di Tengah */
        .watermark {
            position: absolute;
            top: 150px;
            left: 325px;
            width: 400px;
            opacity: 0.10;
            pointer-events: none;
            text-align: center;
            z-index: 1;
        }

        .watermark-svg {
            width: 140px;
            height: 140px;
            margin: 0 auto 10px auto;
        }

        .watermark-text {
            font-size: 38px;
            font-weight: 800;
            color: #0b3c5d;
            letter-spacing: 2px;
            line-height: 1.1;
        }

        /* HEADER */
        .header-table {
            width: 100%;
            border-bottom: 3.5px solid #111111;
            padding-bottom: 10px;
            position: relative;
            z-index: 10;
        }

        .logo-placeholder {
            height: 60px;
            min-width: 200px;
            border: 1px dashed #cbd5e1;
            border-radius: 6px;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.8);
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            padding: 15px;
            display: inline-block;
        }

        /* CONTENT UTAMA */
        .content {
            text-align: center;
            position: relative;
            z-index: 10;
            margin-top: 20px;
        }

        .title-main {
            font-family: 'Cinzel', serif;
            font-size: 40px;
            font-weight: 700;
            color: #0d0d0d;
            letter-spacing: 3px;
            line-height: 1;
            margin: 0;
        }

        .title-sub {
            font-size: 14px;
            font-weight: 800;
            color: #d99b26;
            letter-spacing: 1.5px;
            margin-top: 6px;
            margin-bottom: 6px;
        }

        .recipient-label {
            font-size: 13px;
            color: #334155;
            font-weight: 500;
            margin-top: 7px;
            margin-bottom: 5px;
        }

        .recipient-name {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            color: #0f172a;
            border-bottom: 1.5px solid #475569;
            display: inline-block;
            min-width: 450px;
            padding-bottom: 4px;
        }

        .description-text {
            font-size: 13.5px;
            color: #1e293b;
            line-height: 1.6;
            max-width: 780px;
            margin: 0 auto;
        }

        .description-text strong {
            font-weight: 800;
            color: #000000;
        }

        .course-title {
            font-size: 26px;
            font-weight: 700;
            color: #0f172a;
            margin: 10px 0;
        }

        /* BADGE & INFORMASI PELATIHAN */
        .info-pills-table {
            margin: 25px auto 0 auto;
        }

        .info-pills-table td {
            padding: 0 15px;
        }

        .pill-box {
            background-color: #cbdbe6;
            border-radius: 14px;
            padding: 10px 22px;
            width: 220px;
            text-align: center;
        }

        .pill-label {
            font-size: 9px;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 4px;
        }

        .pill-value {
            font-size: 12px;
            font-weight: 800;
            color: #0f172a;
        }

        /* FOOTER / TANDA TANGAN */
        .footer {
            text-align: center;
            position: absolute;
            bottom: 80px;
            width: 100%;
            left: 0;
            z-index: 10;
        }

        .signature-title {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 40px;
        }

        .signature-name {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            border-bottom: 1px solid #64748b;
            display: inline-block;
            padding-bottom: 2px;
        }

        /* ORNAMEN VEKTOR KURVA BAWAH */
        .vector-decor {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 220px;
            z-index: 2;
            pointer-events: none;
        }

        @media print {
            body {
                background: none;
                padding: 0;
                margin: 0;
            }

            .certificate-container {
                box-shadow: none;
                margin: 0;
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    @php
        function getBase64ImageSertif($path)
        {
            if (!$path)
                return '';
            $fullPath = storage_path('app/public/' . $path);
            if (file_exists($fullPath)) {
                $type = pathinfo($fullPath, PATHINFO_EXTENSION);
                $data = file_get_contents($fullPath);
                return 'data:image/' . $type . ';base64,' . base64_encode($data);
            }
            return '';
        }

        $unitKerja = 'Unit Kerja';
        if (isset($user) && $user) {
            $unitKerja = $user->unitKerjas->pluck('unit_name')->join(', ') ?: 'Unit Kerja';
        }

        $nilaiStr = null;
        if (isset($progress) && $progress) {
            $nilai = \App\Models\SkorUser::where('progress_id', $progress->progress_id)->avg('skor');
            if ($nilai !== null) {
                $nilaiStr = number_format($nilai, 2);
            }
        }
    @endphp

    @if($type === 'depan' || $type === 'full')
        <!-- HALAMAN PERTAMA (BAGIAN DEPAN) -->
        <div class="certificate-container">

            <!-- Watermark Logo Transparan di Tengah -->
            <div class="watermark">
                @if(isset($direktur) && $direktur->logo_background_path)
                    <img src="{{ getBase64ImageSertif($direktur->logo_background_path) }}" alt="Watermark"
                        style="max-width: 400px; max-height: 400px; object-fit: contain;">
                @else
                    <svg class="watermark-svg" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="45" fill="none" stroke="#0f4c81" stroke-width="4" />
                        <rect x="44" y="25" width="12" height="50" fill="#0f4c81" rx="2" />
                        <rect x="25" y="44" width="50" height="12" fill="#0f4c81" rx="2" />
                    </svg>
                    <div class="watermark-text">RUMAH SAKIT<br>CITRA HUSADA</div>
                @endif
            </div>

            <!-- HEADER -->
            <table class="header-table">
                <tr>
                    <td style="width: 50%; text-align: left; vertical-align: middle;">
                        @if(isset($direktur) && $direktur->logo_atas_kiri_path)
                            <img src="{{ getBase64ImageSertif($direktur->logo_atas_kiri_path) }}" alt="Logo Kiri"
                                style="max-height: 80px; object-fit: contain;">
                        @else
                            <div class="logo-placeholder">[ Slot Logo RS Citra Husada ]</div>
                        @endif
                    </td>
                    <td style="width: 50%; text-align: right; vertical-align: middle;">
                        @if(isset($direktur) && $direktur->logo_atas_kanan_path)
                            <img src="{{ getBase64ImageSertif($direktur->logo_atas_kanan_path) }}" alt="Logo Kanan"
                                style="max-height: 80px; object-fit: contain;">
                        @else
                            <div class="logo-placeholder">[ Slot Logo Akreditasi ]</div>
                        @endif
                    </td>
                </tr>
            </table>

            <!-- CONTENT UTAMA -->
            <div class="content">
                <h1 class="title-main">SERTIFIKAT</h1>
                <div class="title-sub">CERTIFICATE OF COMPLETION</div>
                <p style="margin-top: 3px; margin-bottom: 3px; font-size: 14px; letter-spacing: 1.5px;">Nomor:
                    {{ $nomorSurat ?? '123/LMS/2024' }}
                </p>
                <p class="recipient-label">Diberikan Kepada:</p>

                <div class="recipient-name" style="margin-bottom: 8px;">
                    {{ $namaUser ?? 'Arya Aji Pamungkas' }}
                </div>

                <div class="description-text">
                    <p>Atas keberhasilannya dalam menyelesaikan dan dinyatakan <strong>LULUS</strong> pada pelatihan:</p>
                    <div class="course-title">
                        {{ $judulMateri ?? 'BHD & Blue Code' }}
                    </div>
                    <p>yang diselenggarakan melalui Learning Management System (LMS)</p>
                    <p style="margin-top: 5px;">Pada tanggal {{ $tanggalMateri ?? '15 Juli 2026' }}</p>
                </div>

                <table class="info-pills-table">
                    <tr>
                        <td>
                            <div class="pill-box">
                                <div class="pill-label">DURASI PELATIHAN</div>
                                <div class="pill-value">{{ $durasi ?? '00 Jam 00 Menit' }}</div>
                            </div>
                        </td>
                        <td>
                            <div class="pill-box">
                                <div class="pill-label">PREDIKAT</div>
                                <div class="pill-value">LULUS @if($nilaiStr) ({{ $nilaiStr }}) @endif</div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- FOOTER / TANDA TANGAN -->
            <div class="footer">
                <div style="font-size: 13px; margin-bottom: 5px;">Jember,
                    {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') }}
                </div>
                <div class="signature-title">Mengetahui<br><span
                        style="font-size: 13px; font-weight: 600;">{{ isset($direktur) ? $direktur->jabatan : 'Direktur Utama' }}</span>
                </div>

                <div style="position: absolute; bottom: 25px; left: 50%; transform: translateX(-50%); z-index: 5;">
                    @if(isset($direktur) && $direktur->ttd_path)
                        <img src="{{ getBase64ImageSertif($direktur->ttd_path) }}" alt="Tanda Tangan"
                            style="max-height: 120px; object-fit: contain;">
                    @endif
                </div>

                <div class="signature-name" style="margin-top: 5px;">
                    {{ isset($direktur) ? $direktur->nama : 'Nama Direktur' }}
                </div>
                <div style="font-size: 12px; margin-top: 5px;">
                    NIP. {{ isset($direktur) ? $direktur->nip : '000000000' }}
                </div>
            </div>

            <!-- VEKTOR KURVA GELOMBANG BAWAH -->
            <svg class="vector-decor" viewBox="0 0 1000 300" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="greenGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#22C55E" />
                        <stop offset="100%" stop-color="#06702d" />
                    </linearGradient>

                    <linearGradient id="redGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#F87171" />
                        <stop offset="100%" stop-color="#991B1B" />
                    </linearGradient>
                </defs>

                <path d="M 0 220 Q 400 320 1000 80 L 1000 300 L 0 300 Z" fill="url(#greenGradient)" />
                <path d="M 0 260 Q 480 320 1000 150 L 1000 300 L 0 300 Z" fill="url(#redGradient)" />
                <path d="M 0 160 Q 300 320 1000 230 L 1000 300 L 0 300 Z" fill="#0A4B88" />
            </svg>

        </div>
    @endif

    @if($type === 'belakang' || $type === 'full')
        <!-- HALAMAN KEDUA (BAGIAN BELAKANG) -->
        <div class="certificate-container page-2"
            style="{{ $type === 'full' ? 'page-break-before: always;' : '' }} position: relative;">

            <!-- Watermark Logo Transparan di Tengah -->
            <div class="watermark">
                @if(isset($direktur) && $direktur->logo_background_path)
                    <img src="{{ getBase64ImageSertif($direktur->logo_background_path) }}" alt="Watermark"
                        style="max-width: 400px; max-height: 400px; object-fit: contain;">
                @else
                    <svg class="watermark-svg" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="45" fill="none" stroke="#0f4c81" stroke-width="4" />
                        <rect x="44" y="25" width="12" height="50" fill="#0f4c81" rx="2" />
                        <rect x="25" y="44" width="50" height="12" fill="#0f4c81" rx="2" />
                    </svg>
                    <div class="watermark-text">RUMAH SAKIT<br>CITRA HUSADA</div>
                @endif
            </div>

            <!-- HEADER -->
            <table class="header-table">
                <tr>
                    <td style="width: 50%; text-align: left; vertical-align: middle;">
                        @if(isset($direktur) && $direktur->logo_atas_kiri_path)
                            <img src="{{ getBase64ImageSertif($direktur->logo_atas_kiri_path) }}" alt="Logo Kiri"
                                style="max-height: 80px; object-fit: contain;">
                        @else
                            <div class="logo-placeholder">[ Slot Logo RS Citra Husada ]</div>
                        @endif
                    </td>
                    <td style="width: 50%; text-align: right; vertical-align: middle;">
                        @if(isset($direktur) && $direktur->logo_atas_kanan_path)
                            <img src="{{ getBase64ImageSertif($direktur->logo_atas_kanan_path) }}" alt="Logo Kanan"
                                style="max-height: 80px; object-fit: contain;">
                        @else
                            <div class="logo-placeholder">[ Slot Logo Akreditasi ]</div>
                        @endif
                    </td>
                </tr>
            </table>

            <!-- CONTENT UTAMA HALAMAN KEDUA (Tabel Materi) -->
            <div class="content" style="margin-top: 30px; padding: 0 40px; position: relative; z-index: 10;">
                <table
                    style="width: 100%; border-collapse: collapse; text-align: left; font-family: 'Montserrat', sans-serif; font-size: 15px; background-color: rgba(255, 255, 255, 0.85);">
                    <thead>
                        <tr>
                            <th
                                style="border: 2px solid #111; padding: 12px; text-align: center; font-weight: 700; color: #0f172a;">
                                Materi</th>
                            <th
                                style="border: 2px solid #111; padding: 12px; text-align: center; font-weight: 700; color: #0f172a; width: 30%;">
                                Pemateri</th>
                            <th
                                style="border: 2px solid #111; padding: 12px; text-align: center; font-weight: 700; color: #0f172a; width: 15%;">
                                JPL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="border: 2px solid #111; padding: 12px; color: #1e293b; font-weight: 500;">
                                {{ $judulMateri ?? 'BHD & Blue Code' }}
                            </td>
                            <td style="border: 2px solid #111; padding: 12px; text-align: center; color: #1e293b;">
                                {{ $materiPemateri ?? 'Nama Pemateri' }}
                            </td>
                            <td
                                style="border: 2px solid #111; padding: 12px; text-align: center; color: #1e293b; font-weight: 600;">
                                {{ $materiJpl ?? '2' }}
                            </td>
                        </tr>
                        <tr>
                            <td style="border: 2px solid #111; padding: 12px; text-align: right; font-weight: 700; color: #0f172a;"
                                colspan="2">TOTAL</td>
                            <td
                                style="border: 2px solid #111; padding: 12px; text-align: center; font-weight: 800; color: #0f172a;">
                                {{ $materiJpl ?? '2' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- TANDA TANGAN (Kanan Bawah) -->
            <div style="position: absolute; bottom: 50px; right: 80px; text-align: center; z-index: 10;">
                <div style="font-size: 13px; font-weight: 600; margin-bottom: 50px; color: #0f172a;">
                    {{ isset($direktur) ? $direktur->jabatan : 'Direktur Utama' }}
                </div>

                <div style="position: absolute; bottom: 150px; left: 50%; transform: translateX(-50%); z-index: 5;">
                    @if(isset($direktur) && $direktur->ttd_path)
                        <img src="{{ getBase64ImageSertif($direktur->ttd_path) }}" alt="Tanda Tangan"
                            style="max-height: 120px; object-fit: contain;">
                    @endif
                </div>

                <div class="signature-name"
                    style="border-bottom: 1px solid #64748b; display: inline-block; padding-bottom: 2px; font-weight: 700; font-size: 13px; color: #0f172a;">
                    {{ isset($direktur) ? $direktur->nama : 'Nama Direktur' }}
                </div>
                <div style="font-size: 12px; margin-top: 5px; color: #0f172a; margin-bottom: 100px;">
                    NIP. {{ isset($direktur) ? $direktur->nip : '000000000' }}
                </div>
            </div>

            <!-- VEKTOR KURVA GELOMBANG BAWAH -->
            <svg class="vector-decor" viewBox="0 0 1000 300" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="greenGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#22C55E" />
                        <stop offset="100%" stop-color="#06702d" />
                    </linearGradient>

                    <linearGradient id="redGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#F87171" />
                        <stop offset="100%" stop-color="#991B1B" />
                    </linearGradient>
                </defs>

                <path d="M 0 220 Q 400 320 1000 80 L 1000 300 L 0 300 Z" fill="url(#greenGradient)" />
                <path d="M 0 260 Q 480 320 1000 150 L 1000 300 L 0 300 Z" fill="url(#redGradient)" />
                <path d="M 0 160 Q 300 320 1000 230 L 1000 300 L 0 300 Z" fill="#0A4B88" />
            </svg>
        </div>
    @endif

    {{-- Print Script --}}
    <script>
        // Automatically print if 'print=true' is in URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('print') === 'true') {
            window.onload = function () {
                window.print();
            }
        }
    </script>
</body>

</html>