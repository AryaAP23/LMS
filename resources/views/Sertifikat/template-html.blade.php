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
    </style>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen p-8">

    <div class="w-[1024px] p-[50px] bg-white shadow-2xl relative mx-auto">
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
                <p class="font-bold text-gray-800 tracking-wider">
                    RENR NCLEX AND CONTINUING EDUCATION (CME) Review Masters
                </p>
                
                <h1 class="font-normal text-[48px] text-[#0C5280] my-4 leading-none">
                    Certificate of Completion
                </h1>
                
                <p class="text-[24px] text-gray-800 mb-6">
                    {{ $user->name ?? 'Matthew Taylor' }}
                </p>
                
                <div class="w-[750px] mx-auto text-center space-y-4">
                    <p class="text-gray-700 max-w-[400px] mx-auto">
                        has completed [hours] hours on topic title here online on Date [Date of Completion]
                    </p>
                    <p class="text-gray-800 font-medium">
                        The Topic consists of [hours] Continuity hours and includes the following:
                    </p>
                    <p class="text-gray-500 text-sm px-10">
                        Contract administrator - Types of claim - Claim Strategy - Delay analysis - The preliminaries to a claim - The essential elements to a successful claim - Responses - Claim preparation and presentation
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

</body>
</html>
