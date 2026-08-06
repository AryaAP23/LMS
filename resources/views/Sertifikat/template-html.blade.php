<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Penyelesaian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; }
        @media print {
            body { background: white; margin: 0; padding: 0; }
            .border-\[20px\] { border-width: 15px !important; }
            @page { size: landscape; margin: 0; }
            .page-break { page-break-before: always; }
        }
    </style>
</head>
<body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen p-8 gap-8">

    @if($type === 'depan' || $type === 'full')
    <div class="w-[1024px] p-[50px] bg-white shadow-2xl relative mx-auto page-break-inside-avoid">
        {{-- Border and Background --}}
        <div class="border-[20px] border-[#0C5280] p-[25px] h-[600px] relative z-10 flex flex-col items-center justify-between">
            
            {{-- Watermark Background --}}
            <div class="absolute inset-0 bg-[url('https://image.ibb.co/ckrVv7/water_mark_logo.png')] bg-contain bg-center bg-no-repeat opacity-20 -z-10"></div>

            {{-- Header (Logo) --}}
            <div class="mt-4">
                <img src="https://rnmastersreview.com/img/logo.png" alt="Logo" class="w-20 h-20 object-contain">
            </div>

            {{-- Body --}}
            <div class="text-center w-full mt-4 flex-1 flex flex-col justify-center items-center">
                <p class="font-bold text-gray-800 tracking-wider uppercase">
                    RUMAH SAKIT CITRA HUSADA JEMBER
                </p>
                
                <h1 class="font-normal text-[48px] text-[#0C5280] my-4 leading-none">
                    Certificate of Completion
                </h1>
                
                <p class="text-[28px] font-bold text-gray-800 mb-2">
                    {{ $namaUser ?? 'Nama Peserta' }}
                </p>
                
                @php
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

                <p class="text-lg text-gray-600 mb-6 italic">
                    Asal: {{ $unitKerja }}
                </p>
                
                <div class="w-[750px] mx-auto text-center space-y-4">
                    <p class="text-gray-700 max-w-[500px] mx-auto text-lg">
                        telah menyelesaikan pelatihan <strong>{{ $judulMateri ?? 'Judul Pelatihan' }}</strong>
                    </p>
                    <p class="text-gray-800 font-medium">
                        Diselesaikan pada tanggal: {{ $tanggalMateri ?? '-' }} <br>
                        Total Durasi: {{ $durasi ?? '-' }}
                    </p>

                    @if($nilaiStr)
                    <p class="text-[#0C5280] font-bold text-xl mt-4">
                        Nilai Akhir: {{ $nilaiStr }}
                    </p>
                    @endif
                    
                    <p class="text-gray-500 text-sm px-10 mt-2">
                        Nomor Sertifikat: {{ $nomorSurat ?? '-' }}
                    </p>
                </div>
            </div>

            {{-- Footer (Signatures) --}}
            <div class="w-full text-gray-500 flex justify-between items-end px-12 pb-4">
                <div class="w-1/2 text-left">
                    <p class="mb-1">Principal: ______________________</p>
                </div>
                <div class="w-1/2 flex justify-between text-left">
                    <div>
                        <p class="mb-1">Accredited by</p>
                    </div>
                    <div>
                        <p class="mb-1">Endorsed by</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @endif

    @if($type === 'belakang' || $type === 'full')
    <div class="w-[1024px] p-[50px] bg-white shadow-2xl relative mx-auto @if($type === 'full') page-break @endif page-break-inside-avoid mt-4 print:mt-0">
        {{-- Border and Background --}}
        <div class="border-[20px] border-[#0C5280] p-[25px] h-[600px] relative z-10 flex flex-col items-center">
            
            {{-- Watermark Background --}}
            <div class="absolute inset-0 bg-[url('https://image.ibb.co/ckrVv7/water_mark_logo.png')] bg-contain bg-center bg-no-repeat opacity-10 -z-10"></div>

            <div class="w-full h-full p-8 text-left">
                <h2 class="text-2xl font-bold text-[#0C5280] mb-6 text-center border-b-2 border-[#0C5280] pb-2">TRANSKRIP PELATIHAN</h2>
                
                <table class="w-full mb-6">
                    <tr>
                        <td class="py-1 font-bold w-48 text-gray-700">Nama Peserta</td>
                        <td class="py-1 text-gray-600">: {{ $namaUser ?? 'Nama Peserta' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-bold w-48 text-gray-700">Judul Pelatihan</td>
                        <td class="py-1 text-gray-600">: {{ $judulMateri ?? 'Judul Pelatihan' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-bold w-48 text-gray-700">Tanggal Pelatihan</td>
                        <td class="py-1 text-gray-600">: {{ $tanggalMateri ?? '-' }}</td>
                    </tr>
                </table>

                <h3 class="text-lg font-bold text-gray-800 mb-3">Daftar Materi & Pencapaian</h3>
                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100 text-gray-800">
                            <th class="border border-gray-300 px-4 py-2 text-left w-12">No.</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border border-gray-300 px-4 py-3 text-center text-gray-600">1</td>
                            <td class="border border-gray-300 px-4 py-3 text-gray-600">Penyelesaian Modul Pelatihan</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 px-4 py-3 text-center text-gray-600">2</td>
                            <td class="border border-gray-300 px-4 py-3 text-gray-600">Evaluasi dan Ujian (Post-Test)</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    @endif

    {{-- Print Script --}}
    <script>
        // Automatically print if 'print=true' is in URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('print') === 'true') {
            window.onload = function() {
                window.print();
            }
        }
    </script>
</body>
</html>
