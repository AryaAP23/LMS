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

            // Resolve full URLs untuk setiap file gambar agar blade tidak perlu menyusun URL manual.
            // Ini memastikan URL benar di semua environment (local symlink, MinIO/S3, dll).
            if ($direktur) {
                $imageFields = ['ttd_path', 'logo_atas_kiri_path', 'logo_atas_kanan_path', 'logo_background_path'];
                foreach ($imageFields as $field) {
                    $urlField = str_replace('_path', '_url', $field);
                    $direktur->$urlField = null;

                    if (!empty($direktur->$field)) {
                        // Prioritas: cek di disk 'public' (lokasi upload yang benar)
                        if (Storage::disk('public')->exists($direktur->$field)) {
                            $direktur->$urlField = Storage::disk('public')->url($direktur->$field);
                        }
                        // Fallback: file ada di private, tidak bisa diakses lewat URL publik.
                        // Harap upload ulang.
                        elseif (Storage::disk(config('filesystems.default', 'local'))->exists($direktur->$field)) {
                            $direktur->$urlField = null;
                        }
                    }
                }
            }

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
                'nama'     => 'required|string|max:255',
                'jabatan'  => 'required|string|max:255',
                'nip'      => 'required|string|max:255',
                'file_ttd' => 'nullable|image|mimes:png,jpg,jpeg|max:' . config('upload.ttd_max_kb'),
                'file_logo_atas_kiri' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
                'file_logo_atas_kanan' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
                'file_logo_background' => 'nullable|image|mimes:png,jpg,jpeg|max:5120'
            ]);

            $direktur = \App\Models\Direktur::first();
            
            if (!$direktur) {
                $direktur = new \App\Models\Direktur();
            }

            $direktur->nama = $request->nama;
            $direktur->jabatan = $request->jabatan;
            $direktur->nip = $request->nip;

            if ($request->hasFile('file_ttd')) {
                // Hapus file lama jika ada
                if ($direktur->ttd_path && Storage::disk('public')->exists($direktur->ttd_path)) {
                    Storage::disk('public')->delete($direktur->ttd_path);
                } elseif ($direktur->ttd_path && Storage::disk(config('filesystems.default', 'local'))->exists($direktur->ttd_path)) {
                    Storage::disk(config('filesystems.default', 'local'))->delete($direktur->ttd_path);
                }

                $path = $request->file('file_ttd')->store('sertifikat/ttd', 'public');
                $direktur->ttd_path = $path;
            }

            $logos = [
                'file_logo_atas_kiri' => 'logo_atas_kiri_path',
                'file_logo_atas_kanan' => 'logo_atas_kanan_path',
                'file_logo_background' => 'logo_background_path'
            ];

            foreach ($logos as $fileKey => $dbColumn) {
                if ($request->hasFile($fileKey)) {
                    if ($direktur->$dbColumn && Storage::disk('public')->exists($direktur->$dbColumn)) {
                        Storage::disk('public')->delete($direktur->$dbColumn);
                    } elseif ($direktur->$dbColumn && Storage::disk(config('filesystems.default', 'local'))->exists($direktur->$dbColumn)) {
                        Storage::disk(config('filesystems.default', 'local'))->delete($direktur->$dbColumn);
                    }
                    $path = $request->file($fileKey)->store('sertifikat/logo', 'public');
                    $direktur->$dbColumn = $path;
                }
            }

            $direktur->save();

            // Resolve full URLs agar response konsisten dengan getDirektur().
            // Ini hanya menambahkan field *_url ke response, tidak mengubah field yang sudah ada.
            $imageFields = ['ttd_path', 'logo_atas_kiri_path', 'logo_atas_kanan_path', 'logo_background_path'];
            foreach ($imageFields as $field) {
                $urlField = str_replace('_path', '_url', $field);
                $direktur->$urlField = null;
                if (!empty($direktur->$field) && Storage::disk('public')->exists($direktur->$field)) {
                    $direktur->$urlField = Storage::disk('public')->url($direktur->$field);
                }
            }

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

            // Inisialisasi ImageManager dengan driver GD
            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            
            $masterFile = $type === 'belakang' 
                ? 'materi/Sertifikat/Master_Sertifikat_Belakang.png'
                : 'materi/Sertifikat/Master_Sertifikat_Depan.png';

            if (!Storage::disk(config('filesystems.default', 'local'))->exists($masterFile)) {
                return response('Master sertifikat tidak ditemukan.', 404);
            }

            $image = $manager->read(Storage::disk(config('filesystems.default', 'local'))->get($masterFile));

            if ($type === 'depan') {
                // ==========================================
                // KOORDINAT TEKS DI SINI (BAGIAN DEPAN)
                // ==========================================
                $x_nama = 2250; $y_nama = 2600;
                $x_jabatan = 2250; $y_jabatan = 2280;
                $x_nik = 2250; $y_nik = 2650;

                // Pastikan font tersedia (dari resources/fonts agar tidak hilang saat deploy).
                $fontPath = resource_path('fonts/roboto/Roboto-Regular.ttf');
                if (!file_exists($fontPath)) {
                    $fontPath = public_path('fonts/roboto/Roboto-Regular.ttf');
                }

                if (file_exists($fontPath)) {
                    $image->text($nama, $x_nama, $y_nama, function ($font) use ($fontPath) {
                        $font->file($fontPath);
                        $font->size(50);
                        $font->color('#000000');
                        $font->align('center');
                        $font->valign('middle');
                    });
                    
                    $image->text($jabatan, $x_jabatan, $y_jabatan, function ($font) use ($fontPath) {
                        $font->file($fontPath);
                        $font->size(50);
                        $font->color('#000000');
                        $font->align('center');
                        $font->valign('middle');
                    });

                    // $image->text('NIP. ' . $nip, $x_nik, $y_nik, function ($font) use ($fontPath) {
                    //     $font->file($fontPath);
                    //     $font->size(40);
                    //     $font->color('#000000');
                    //     $font->align('center');
                    //     $font->valign('middle');
                    // });
                }

                // ==========================================
                // KOORDINAT TANDA TANGAN DI SINI (DEPAN)
                // ==========================================
                $x_ttd = 1950; 
                $y_ttd = 2250;
                $lebar_ttd = 700; // Lebar gambar tanda tangan (pixels)

                if ($direktur && $direktur->ttd_path) {
                    $ttdDisk = Storage::disk('public')->exists($direktur->ttd_path) ? 'public' : config('filesystems.default', 'local');
                    if (Storage::disk($ttdDisk)->exists($direktur->ttd_path)) {
                        $ttd = $manager->read(Storage::disk($ttdDisk)->get($direktur->ttd_path));
                        $ttd->scale(width: $lebar_ttd);
                        $image->place($ttd, 'top-left', $x_ttd, $y_ttd); 
                    }
                }
            } else {
                // ==========================================
                // KOORDINAT TEKS DI SINI (BAGIAN BELAKANG)
                // ==========================================
                $x_nama = 3450; $y_nama = 2500;
                $x_jabatan = 3450; $y_jabatan = 2080;
                $x_nik = 3450; $y_nik = 2750;

                // Pastikan font tersedia (dari resources/fonts agar tidak hilang saat deploy).
                $fontPath = resource_path('fonts/roboto/Roboto-Regular.ttf');
                if (!file_exists($fontPath)) {
                    $fontPath = public_path('fonts/roboto/Roboto-Regular.ttf');
                }

                if (file_exists($fontPath)) {
                    $image->text($nama, $x_nama, $y_nama, function ($font) use ($fontPath) {
                        $font->file($fontPath);
                        $font->size(50);
                        $font->color('#000000');
                        $font->align('center');
                        $font->valign('middle');
                    });
                    
                    $image->text($jabatan, $x_jabatan, $y_jabatan, function ($font) use ($fontPath) {
                        $font->file($fontPath);
                        $font->size(50);
                        $font->color('#000000');
                        $font->align('center');
                        $font->valign('middle');
                    });

                    // $image->text('NIP. ' . $nip, $x_nik, $y_nik, function ($font) use ($fontPath) {
                    //     $font->file($fontPath);
                    //     $font->size(40);
                    //     $font->color('#000000');
                    //     $font->align('center');
                    //     $font->valign('middle');
                    // });
                }

                // ==========================================
                // KOORDINAT TANDA TANGAN DI SINI (BELAKANG)
                // ==========================================
                $x_ttd = 3130; 
                $y_ttd = 2100;
                $lebar_ttd = 700; // Lebar gambar tanda tangan (pixels)

                if ($direktur && $direktur->ttd_path) {
                    $ttdDisk = Storage::disk('public')->exists($direktur->ttd_path) ? 'public' : config('filesystems.default', 'local');
                    if (Storage::disk($ttdDisk)->exists($direktur->ttd_path)) {
                        $ttd = $manager->read(Storage::disk($ttdDisk)->get($direktur->ttd_path));
                        $ttd->scale(width: $lebar_ttd);
                        $image->place($ttd, 'top-left', $x_ttd, $y_ttd); 
                    }
                }
            }

            return response($image->toPng())->header('Content-Type', 'image/png');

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
            
            $materiPemateri = $materi ? ($materi->nama_pemateri ?? '-') : '-';
            $materiJpl = $materi ? (int) $materi->jam_pelajaran : 0;
            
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

            return response()->view('exports.sertifikat', compact(
                'direktur', 'user', 'materi', 'namaUser', 'nomorSurat', 'judulMateri', 'tanggalMateri', 'durasi', 'materiPemateri', 'materiJpl'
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
                
                $requestGenerate = Request::create('/', 'GET');
                $viewResponse = $this->generateUserSertifikat($requestGenerate, $user->user_id, $materi->materi_id);
                
                if ($viewResponse->getStatusCode() !== 200) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal membuat sertifikat: ' . $viewResponse->getContent()
                    ], 500);
                }

                $html = $viewResponse->getContent();
                
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)
                    ->setPaper('a4', 'landscape')
                    ->setOptions([
                        'isRemoteEnabled' => true, 
                        'isHtml5ParserEnabled' => true,
                        'chroot' => public_path(),
                        'defaultFont' => 'sans-serif'
                    ]);
                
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
}
