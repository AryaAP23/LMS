<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SertifikatController extends Controller
{
    public function getDirektur()
    {
        try {
            $direktur = \App\Models\Direktur::first();
            return response()->json([
                'success' => true,
                'data' => $direktur
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data direktur: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateDirektur(Request $request)
    {
        try {
            $request->validate([
                'name'     => 'required|string|max:255',
                'jabatan'  => 'required|string|max:255',
                'nip'      => 'required|string|max:255',
                'file_ttd' => 'nullable|image|mimes:png,jpg,jpeg|max:' . config('upload.ttd_max_kb')
            ]);

            $direktur = \App\Models\Direktur::first();
            
            if (!$direktur) {
                $direktur = new \App\Models\Direktur();
            }

            $direktur->nama = $request->name;
            $direktur->jabatan = $request->jabatan;
            $direktur->nip = $request->nip;

            if ($request->hasFile('file_ttd')) {
                // Hapus file lama jika ada
                if ($direktur->ttd_path && Storage::disk(config('filesystems.default', 'local'))->exists($direktur->ttd_path)) {
                    Storage::disk(config('filesystems.default', 'local'))->delete($direktur->ttd_path);
                }

                $path = $request->file('file_ttd')->store('sertifikat/ttd');
                $direktur->ttd_path = $path;
            }

            $direktur->save();

            return response()->json([
                'success' => true,
                'message' => 'Data direktur berhasil disimpan.',
                'data' => $direktur
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data direktur: ' . $e->getMessage()
            ], 500);
        }
    }

    public function previewSertifikat(\Illuminate\Http\Request $request)
    {
        try {
            $type = $request->query('type', 'depan');
            $direktur = \App\Models\Direktur::first();
            $nama = $direktur->nama ?? 'Nama Direktur';
            $jabatan = $direktur->jabatan ?? 'Jabatan';
            $nip = $direktur->nip ?? '0000.000';

            // ==========================================
            // RENDER HTML TEMPLATE (MENGGANTIKAN GD)
            // ==========================================
            $namaUser = 'Nama Peserta (Preview)';
            $nomorSurat = '000/PREVIEW/2026';
            $judulMateri = 'Judul Pelatihan Preview';
            $tanggalMateri = '01 Jan 2026 - 02 Jan 2026';
            $durasi = '10 Jam 0 Menit';
            $namaDir = $nama;
            $jabatanDir = $jabatan;
            $user = null;
            $materi = null;
            $progress = null;

            return view('Sertifikat.template-html', compact(
                'user', 'materi', 'progress', 'direktur', 
                'namaUser', 'nomorSurat', 'judulMateri', 
                'tanggalMateri', 'durasi', 'namaDir', 'jabatanDir', 'type'
            ));

        } catch (\Exception $e) {
            return response('Gagal generate preview: ' . $e->getMessage(), 500);
        }
    }

    public function generateUserSertifikat(\Illuminate\Http\Request $request, $userId, $materiId)
    {
        try {
            $type = $request->query('type', 'depan');

            // Data Direktur
            $direktur = \App\Models\Direktur::first();
            $namaDir = $direktur->nama ?? 'Nama Direktur';
            $jabatanDir = $direktur->jabatan ?? 'Jabatan';
            $nikDir = $direktur->nip ?? '123456789';

            // Data User & Materi
            $user = \App\Models\User::find($userId);
            $materi = \App\Models\Materi::find($materiId);
            $progress = \Illuminate\Support\Facades\DB::table('user_progress')
                ->where('user_id', $userId)
                ->where('materi_id', $materiId)
                ->first();

            $namaUser = $user ? $user->name : 'Nama Peserta';
            $nomorSurat = $materi ? ($materi->nomor_surat ?? '') : '';
            $judulMateri = $materi ? $materi->judul : 'Judul Pelatihan';
            
            $tanggalMateri = '-';
            if ($materi && $materi->tanggal_upload && $materi->tanggal_selesai) {
                $start = \Carbon\Carbon::parse($materi->tanggal_upload)->format('d M Y');
                $end = \Carbon\Carbon::parse($materi->tanggal_selesai)->format('d M Y');
                $tanggalMateri = $start . ' - ' . $end;
            }

            $durasi = '0 Jam 0 Menit';
            if ($progress && $progress->created_at && $progress->updated_at) {
                $created = \Carbon\Carbon::parse($progress->created_at);
                $updated = \Carbon\Carbon::parse($progress->updated_at);
                $diffInMinutes = $created->diffInMinutes($updated);
                $hours = floor($diffInMinutes / 60);
                $minutes = $diffInMinutes % 60;
                $durasi = "{$hours} Jam {$minutes} Menit";
            }

            // ==========================================
            // RENDER HTML TEMPLATE (MENGGANTIKAN GD)
            // ==========================================
            return view('Sertifikat.template-html', compact(
                'user', 'materi', 'progress', 'direktur', 
                'namaUser', 'nomorSurat', 'judulMateri', 
                'tanggalMateri', 'durasi', 'namaDir', 'jabatanDir', 'type'
            ));

        } catch (\Exception $e) {
            return response('Gagal generate sertifikat user: ' . $e->getMessage(), 500);
        }
    }

    public function showValidasi($userId, $materiId)
    {
        $sertifikat = \App\Models\Sertifikat::with([
            'user.unitKerjas', 
            'user.jenisTenaga', 
            'materi.subMateris', 
            'materi.postTests'
        ])
        ->where('user_id', $userId)
        ->where('materi_id', $materiId)
        ->firstOrFail();

        $progress = \App\Models\UserProgress::where('user_id', $sertifikat->user_id)
            ->where('materi_id', $sertifikat->materi_id)
            ->first();

        // Get post tests and user scores
        $postTests = [];
        if ($sertifikat->materi && $sertifikat->materi->postTests) {
            foreach ($sertifikat->materi->postTests as $pt) {
                $score = \App\Models\SkorUser::where('progress_id', $progress->progress_id ?? 0)
                    ->where('post_test_id', $pt->post_test_id)
                    ->first();
                $postTests[] = [
                    'judul' => 'Kuis: ' . $pt->judul,
                    'minimal' => 75,
                    'skor' => $score ? $score->skor : 0
                ];
            }
        }

        return view('Admin_Views.validasi-pelatihan', compact('sertifikat', 'progress', 'postTests'));
    }

    public function processValidasi(Request $request, $userId, $materiId)
    {
        try {
            $sertifikat = \App\Models\Sertifikat::with(['user', 'materi'])
                ->where('user_id', $userId)
                ->where('materi_id', $materiId)
                ->firstOrFail();
            $action = $request->input('action');
            
            if ($action === 'tolak') {
                $request->validate([
                    'deskripsi' => 'required|string'
                ], [
                    'deskripsi.required' => 'Catatan evaluasi wajib diisi jika menolak validasi.'
                ]);

                $sertifikat->status = 'Tidak Disetujui';
                $sertifikat->deskripsi = $request->input('deskripsi');
                $sertifikat->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Validasi berhasil ditolak.'
                ]);
            } elseif ($action === 'setuju') {
                $request->validate([
                    'nomor_surat' => 'required|string|max:255',
                    'deskripsi' => 'nullable|string'
                ], [
                    'nomor_surat.required' => 'Nomor sertifikat wajib diisi sebelum menyetujui.'
                ]);

                $user = $sertifikat->user;
                $materi = $sertifikat->materi;

                if ($materi) {
                    $materi->nomor_surat = $request->input('nomor_surat');
                    $materi->save();
                }
                
                $namaMateri = $materi ? preg_replace('/[^A-Za-z0-9\-]/', '_', $materi->judul) : 'Materi';
                $namaUser = $user ? preg_replace('/[^A-Za-z0-9\-]/', '_', $user->name) : 'User';
                $tanggal = now()->format('Ymd');
                
                $fileName = "{$namaMateri}_{$namaUser}_{$tanggal}.pdf";
                
                $requestDepan = Request::create('/', 'GET', ['type' => 'depan']);
                $imgDepanResponse = $this->generateUserSertifikat($requestDepan, $user->user_id, $materi->materi_id);
                
                if ($imgDepanResponse->getStatusCode() !== 200) {
                    $errorMsg = $imgDepanResponse->getContent();
                    $decoded = json_decode($errorMsg, true);
                    if (json_last_error() === JSON_ERROR_NONE && isset($decoded['message'])) {
                        $errorMsg = $decoded['message'];
                    }
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal membuat gambar sertifikat depan: ' . $errorMsg
                    ], 500);
                }
                $imgDepanBase64 = base64_encode($imgDepanResponse->getContent());
                
                $requestBelakang = Request::create('/', 'GET', ['type' => 'belakang']);
                $imgBelakangResponse = $this->generateUserSertifikat($requestBelakang, $user->user_id, $materi->materi_id);
                
                if ($imgBelakangResponse->getStatusCode() !== 200) {
                    $errorMsg = $imgBelakangResponse->getContent();
                    $decoded = json_decode($errorMsg, true);
                    if (json_last_error() === JSON_ERROR_NONE && isset($decoded['message'])) {
                        $errorMsg = $decoded['message'];
                    }
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal membuat gambar sertifikat belakang: ' . $errorMsg
                    ], 500);
                }
                $imgBelakangBase64 = base64_encode($imgBelakangResponse->getContent());
                
                $html = '
                    <html>
                    <head>
                        <style>
                            @page { margin: 0px; size: A4 landscape; }
                            body { margin: 0px; padding: 0px; }
                            img { width: 100%; height: 100%; object-fit: contain; }
                        </style>
                    </head>
                    <body>
                        <img src="data:image/png;base64,' . $imgDepanBase64 . '" />
                        <div style="page-break-before: always;"></div>
                        <img src="data:image/png;base64,' . $imgBelakangBase64 . '" />
                    </body>
                    </html>
                ';
                
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)->setPaper('a4', 'landscape');
                
                $path = 'materi/Sertifikat/Generate/' . $fileName;
                Storage::disk(config('filesystems.default', 'local'))->put($path, $pdf->output());
                
                // Hanya tambah JPL jika sebelumnya belum berstatus 'Disetujui' (mencegah duplikasi)
                $wasNotApproved = $sertifikat->status !== 'Disetujui';

                $sertifikat->status = 'Disetujui';
                $sertifikat->deskripsi = $request->input('deskripsi');
                $sertifikat->image_path = $path;
                $sertifikat->save();

                if ($wasNotApproved && $user && $materi) {
                    $user->total_jpl += $materi->jam_pelajaran;
                    $user->save();
                }
                
                return response()->json([
                    'success' => true,
                    'message' => 'Sertifikat berhasil disetujui dan dibuat.'
                ]);
            }
            
            return response()->json(['success' => false, 'message' => 'Aksi tidak valid.'], 400);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses validasi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showUserSertifikat()
    {
        $user = auth()->user();
        
        $sertifikatsInternal = \App\Models\Sertifikat::with('materi')
            ->where('user_id', $user->user_id)
            ->get();
            
        $sertifikatsEksternal = \App\Models\SertifikatEksternal::where('user_id', $user->user_id)
            ->whereIn('status', ['Disetujui', 'Tidak Disetujui'])
            ->get();
            
        return view('page-sertif', compact('sertifikatsInternal', 'sertifikatsEksternal'));
    }

    public function uploadSertifikatEksternal(Request $request)
    {
        $sertifikatMaxKb = config('upload.sertifikat_max_kb');
        $sertifikatMaxMb = round($sertifikatMaxKb / 1024);

        $request->validate([
            'judul'           => 'required|string|max:255',
            'file_sertifikat' => 'required|file|mimes:pdf|max:' . $sertifikatMaxKb,
        ], [
            'judul.required'              => 'Judul sertifikat wajib diisi.',
            'file_sertifikat.required'    => 'File sertifikat wajib diunggah.',
            'file_sertifikat.mimes'       => 'Format file sertifikat harus berupa PDF.',
            'file_sertifikat.max'         => "Ukuran file sertifikat maksimal adalah {$sertifikatMaxMb}MB.",
        ]);

        try {
            $user = auth()->user();
            $file = $request->file('file_sertifikat');
            
            // Penamaan file unik
            $safeJudul = preg_replace('/[^A-Za-z0-9\-]/', '_', $request->input('judul'));
            $fileName = 'Sertifikat_Eksternal_' . $user->user_id . '_' . time() . '_' . $safeJudul . '.pdf';
            
            // Simpan file ke storage
            $path = 'materi/Sertifikat/SertifikatEksternal/' . $fileName;
            Storage::disk(config('filesystems.default', 'local'))->put($path, file_get_contents($file));
            // Storage::disk('public')->put($path, file_get_contents($file));

            \App\Models\SertifikatEksternal::create([
                'user_id' => $user->user_id,
                'judul' => $request->input('judul'),
                'image_path' => $path,
                'status' => 'Belum Disetujui',
            ]);

            return redirect()->back()->with('success', 'Sertifikat eksternal berhasil diunggah dan menunggu verifikasi admin.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah sertifikat: ' . $e->getMessage())->withInput();
        }
    }

    public function uploadMasterSertifikat(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'master_depan' => 'nullable|image|mimes:png|max:5120',
            'master_belakang' => 'nullable|image|mimes:png|max:5120',
        ], [
            'mimes' => 'File harus berformat PNG.',
            'max' => 'Ukuran file maksimal 5MB.'
        ]);

        $dir = 'materi/Sertifikat';
        $disk = config('filesystems.default', 'local');
        $uploaded = [];

        try {
            if ($request->hasFile('master_depan')) {
                $request->file('master_depan')->storeAs($dir, 'Master_Sertifikat_Depan.png', $disk);
                $uploaded[] = 'Bagian Depan';
            }

            if ($request->hasFile('master_belakang')) {
                $request->file('master_belakang')->storeAs($dir, 'Master_Sertifikat_Belakang.png', $disk);
                $uploaded[] = 'Bagian Belakang';
            }

            if (count($uploaded) === 0) {
                return response()->json(['success' => false, 'message' => 'Tidak ada file yang diunggah'], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Template ' . implode(' & ', $uploaded) . ' berhasil diperbarui',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunggah file: ' . $e->getMessage()
            ], 500);
        }
    }
}
