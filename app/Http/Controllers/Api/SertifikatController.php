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
                'nama' => 'required|string|max:255',
                'jabatan' => 'required|string|max:255',
                'nip' => 'required|string|max:255',
                'file_ttd' => 'nullable|image|mimes:png,jpg,jpeg|max:' . config('upload.ttd_max_kb'),
                'file_logo_atas_kiri' => 'nullable|image|mimes:png,jpg,jpeg|max:' . config('upload.ttd_max_kb'),
                'file_logo_atas_kanan' => 'nullable|image|mimes:png,jpg,jpeg|max:' . config('upload.ttd_max_kb'),
                'file_logo_background' => 'nullable|image|mimes:png,jpg,jpeg|max:' . config('upload.ttd_max_kb')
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
                if ($direktur->ttd_path && Storage::disk(config('filesystems.default', 'local'))->exists($direktur->ttd_path)) {
                    Storage::disk(config('filesystems.default', 'local'))->delete($direktur->ttd_path);
                }

                $path = $request->file('file_ttd')->store('sertifikat/ttd');
                $direktur->ttd_path = $path;
            }

            if ($request->hasFile('file_logo_atas_kiri')) {
                if ($direktur->logo_atas_kiri_path && Storage::disk(config('filesystems.default', 'local'))->exists($direktur->logo_atas_kiri_path)) {
                    Storage::disk(config('filesystems.default', 'local'))->delete($direktur->logo_atas_kiri_path);
                }
                $direktur->logo_atas_kiri_path = $request->file('file_logo_atas_kiri')->store('sertifikat/logo');
            }

            if ($request->hasFile('file_logo_atas_kanan')) {
                if ($direktur->logo_atas_kanan_path && Storage::disk(config('filesystems.default', 'local'))->exists($direktur->logo_atas_kanan_path)) {
                    Storage::disk(config('filesystems.default', 'local'))->delete($direktur->logo_atas_kanan_path);
                }
                $direktur->logo_atas_kanan_path = $request->file('file_logo_atas_kanan')->store('sertifikat/logo');
            }

            if ($request->hasFile('file_logo_background')) {
                if ($direktur->logo_background_path && Storage::disk(config('filesystems.default', 'local'))->exists($direktur->logo_background_path)) {
                    Storage::disk(config('filesystems.default', 'local'))->delete($direktur->logo_background_path);
                }
                $direktur->logo_background_path = $request->file('file_logo_background')->store('sertifikat/logo');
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
            $materiPemateri = 'Nama Pemateri (Preview)';
            $materiJpl = '2';
            $user = null;
            $materi = null;
            $progress = null;

            return view('Sertifikat.template-html', compact(
                'user',
                'materi',
                'progress',
                'direktur',
                'namaUser',
                'nomorSurat',
                'judulMateri',
                'tanggalMateri',
                'durasi',
                'namaDir',
                'jabatanDir',
                'type',
                'materiPemateri',
                'materiJpl'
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
            $materiPemateri = $materi ? ($materi->nama_pemateri ?? 'Nama Pemateri') : 'Nama Pemateri';
            $materiJpl = $materi ? ($materi->jam_pelajaran ?? '0') : '0';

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
                'user',
                'materi',
                'progress',
                'direktur',
                'namaUser',
                'nomorSurat',
                'judulMateri',
                'tanggalMateri',
                'durasi',
                'namaDir',
                'jabatanDir',
                'type',
                'materiPemateri',
                'materiJpl'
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

                // Hanya tambah JPL jika sebelumnya belum berstatus 'Disetujui' (mencegah duplikasi)
                $wasNotApproved = $sertifikat->status !== 'Disetujui';

                $sertifikat->status = 'Disetujui';
                $sertifikat->deskripsi = $request->input('deskripsi');
                $sertifikat->image_path = null; // Tidak lagi generate image/pdf di backend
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

    public function viewUserSertifikat(\Illuminate\Http\Request $request, $materiId)
    {
        $userId = auth()->user()->user_id;

        $sertif = \App\Models\Sertifikat::where('user_id', $userId)
            ->where('materi_id', $materiId)
            ->where('status', 'Disetujui')
            ->first();

        if (!$sertif) {
            abort(404, 'Sertifikat tidak ditemukan atau belum disetujui.');
        }

        return $this->generateUserSertifikat($request, $userId, $materiId);
    }

    public function printSertifikat(\Illuminate\Http\Request $request, $userId, $materiId)
    {
        $currentUser = auth()->user();

        // Cek izin: Pemilik sertifikat, atau memiliki role super_admin / admin
        if ($currentUser->user_id != $userId && !$currentUser->hasAnyRole(['super_admin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses ke sertifikat ini.');
        }

        $sertif = \App\Models\Sertifikat::where('user_id', $userId)
            ->where('materi_id', $materiId)
            ->where('status', 'Disetujui')
            ->first();

        if (!$sertif) {
            abort(404, 'Sertifikat tidak ditemukan atau belum disetujui.');
        }

        return $this->generateUserSertifikat($request, $userId, $materiId);
    }

    public function uploadSertifikatEksternal(Request $request)
    {
        $sertifikatMaxKb = config('upload.sertifikat_max_kb');
        $sertifikatMaxMb = round($sertifikatMaxKb / 1024);

        $request->validate([
            'judul' => 'required|string|max:255',
            'file_sertifikat' => 'required|file|mimes:pdf|max:' . $sertifikatMaxKb,
        ], [
            'judul.required' => 'Judul sertifikat wajib diisi.',
            'file_sertifikat.required' => 'File sertifikat wajib diunggah.',
            'file_sertifikat.mimes' => 'Format file sertifikat harus berupa PDF.',
            'file_sertifikat.max' => "Ukuran file sertifikat maksimal adalah {$sertifikatMaxMb}MB.",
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
