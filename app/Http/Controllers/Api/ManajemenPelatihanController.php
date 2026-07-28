<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Kategori;
use App\Models\UnitKerja;
use App\Models\JenisTenaga;
use App\Models\LogAktivitas;
use App\Models\UserProgress;
use App\Models\SubMateri;
use App\Models\PostTest;
use App\Models\Soal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ManajemenPelatihanController extends Controller
{
    public function index()
    {
        return view('SuperAdmin_Views.manajemen-pelatihan');
    }

    public function getData(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'terbaru');
        $today = now()->startOfDay();

        $query = Materi::aktif()->with(['kategori', 'unitKerjas', 'jenisTenagas'])->withCount('subMateris');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'LIKE', "%{$search}%")
                    ->orWhere('subjudul', 'LIKE', "%{$search}%");
            });
        }

        $query->where('tanggal_selesai', '>=', $today);

        if ($sort === 'terlama') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $materis = $query->paginate(12);

        $kategoris = Kategori::all();
        $unitKerjas = UnitKerja::all();
        $jenisTenagas = JenisTenaga::all();

        return response()->json([
            'success' => true,
            'data' => [
                'materis' => $materis,
                'kategoris' => $kategoris,
                'unitKerjas' => $unitKerjas,
                'jenisTenagas' => $jenisTenagas
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'nama_pemateri' => 'required|string|max:255',
            'subjudul' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'jam_pelajaran' => 'required|integer|min:1',
            'tanggal_upload' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_upload',
            'kategori_id' => 'required|exists:kategoris,kategori_id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:' . config('upload.thumbnail_max_kb'),
            'unit_kerja_ids' => 'nullable|string',
            'jenis_tenaga_ids' => 'nullable|string',
            'nomor_surat' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $imagePath = null;
            if ($request->hasFile('thumbnail')) {
                $imagePath = $request->file('thumbnail')->store('materi/Cover');
            }

            $materi = Materi::create([
                'judul' => $request->judul,
                'nama_pemateri' => $request->nama_pemateri,
                'subjudul' => $request->subjudul,
                'deskripsi' => $request->deskripsi,
                'jam_pelajaran' => $request->jam_pelajaran,
                'tanggal_upload' => $request->tanggal_upload,
                'tanggal_selesai' => $request->tanggal_selesai,
                'kategori_id' => $request->kategori_id,
                'image_path' => $imagePath,
                'nomor_surat' => $request->nomor_surat,
            ]);

            if ($request->filled('unit_kerja_ids')) {
                $materi->unitKerjas()->sync(explode(',', $request->unit_kerja_ids));
            }
            if ($request->filled('jenis_tenaga_ids')) {
                $materi->jenisTenagas()->sync(explode(',', $request->jenis_tenaga_ids));
            }

            $this->logActivity($request, 'Insert', 'materis', $materi->materi_id, "Menambah folder pelatihan baru: [{$materi->judul}]");

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data pelatihan berhasil ditambahkan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan pelatihan: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'nama_pemateri' => 'required|string|max:255',
            'subjudul' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'jam_pelajaran' => 'required|integer|min:1',
            'tanggal_upload' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_upload',
            'kategori_id' => 'required|exists:kategoris,kategori_id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:' . config('upload.thumbnail_max_kb'),
            'unit_kerja_ids' => 'nullable|string',
            'jenis_tenaga_ids' => 'nullable|string',
            'nomor_surat' => 'nullable|string|max:255',
        ]);

        $materi = Materi::find($id);
        if (!$materi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        DB::beginTransaction();
        try {
            if ($request->hasFile('thumbnail')) {
                if ($materi->image_path)
                    Storage::disk(config('filesystems.default', 'local'))->delete($materi->image_path);
                $materi->image_path = $request->file('thumbnail')->store('materi/Cover');
            }

            $materi->update([
                'judul' => $request->judul,
                'nama_pemateri' => $request->nama_pemateri,
                'subjudul' => $request->subjudul,
                'deskripsi' => $request->deskripsi,
                'jam_pelajaran' => $request->jam_pelajaran,
                'tanggal_upload' => $request->tanggal_upload,
                'tanggal_selesai' => $request->tanggal_selesai,
                'kategori_id' => $request->kategori_id,
                'nomor_surat' => $request->nomor_surat,
            ]);

            $unitKerjas = $request->filled('unit_kerja_ids') ? explode(',', $request->unit_kerja_ids) : [];
            $jenisTenagas = $request->filled('jenis_tenaga_ids') ? explode(',', $request->jenis_tenaga_ids) : [];

            $materi->unitKerjas()->sync($unitKerjas);
            $materi->jenisTenagas()->sync($jenisTenagas);

            $this->logActivity($request, 'Update', 'materis', $materi->materi_id, "Memperbarui data folder pelatihan: [{$materi->judul}]");

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data pelatihan berhasil diperbarui.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui pelatihan: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request, $id)
    {
        $materi = Materi::find($id);
        if (!$materi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        $judul = $materi->judul;
        $materi->delete();

        $this->logActivity($request, 'Delete', 'materis', $id, "Menghapus folder pelatihan: [{$judul}]");
        return response()->json(['success' => true, 'message' => 'Data berhasil dihapus.']);
    }

    public function archiveIndex()
    {
        return view('SuperAdmin_Views.arsip-pelatihan');
    }

    public function getArchiveData(Request $request)
    {
        $search = $request->input('search');
        $today = now()->startOfDay();

        $query = Materi::aktif()->where('tanggal_selesai', '<', $today)->with('kategori');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'LIKE', "%{$search}%")
                    ->orWhere('subjudul', 'LIKE', "%{$search}%");
            });
        }

        $materis = $query->latest()->paginate(12);

        return response()->json([
            'success' => true,
            'data' => [
                'materis' => $materis
            ]
        ]);
    }

    public function unarchive(Request $request, $id)
    {
        $request->validate([
            'tanggal_upload' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_upload',
        ]);

        $materi = Materi::find($id);
        if (!$materi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        $materi->update([
            'tanggal_upload' => $request->tanggal_upload,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        // Update status user_progress yang sebelumnya "Sesi Berakhir" (jangan ubah "Selesai")
        $sesiBerakhirProgresses = UserProgress::where('materi_id', $id)
            ->where('status', 'Sesi Berakhir')
            ->get();

        foreach ($sesiBerakhirProgresses as $progress) {
            if ($progress->urutan_selesai == 0) {
                $progress->update(['status' => 'Belum Dimulai']);
            } else {
                $progress->update(['status' => 'Progres']);
            }
        }

        $this->logActivity($request, 'Update', 'materis', $id, "Memulihkan folder [{$materi->judul}] dari arsip (Periode baru: {$request->tanggal_upload} s/d {$request->tanggal_selesai})");
        return response()->json(['success' => true, 'message' => 'Data pelatihan berhasil dipulihkan.']);
    }

    public function destroyFromArchive(Request $request, $id)
    {
        $materi = Materi::find($id);
        if (!$materi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        $judul = $materi->judul;

        $materi->delete();

        $this->logActivity($request, 'Delete', 'materis', $id, "Memindahkan folder [{$judul}] dari arsip ke sampah");
        return response()->json(['success' => true, 'message' => 'Data berhasil dipindahkan ke sampah.']);
    }

    public function trash()
    {
        return view('SuperAdmin_Views.sampah-pelatihan');
    }

    public function getTrashData(Request $request)
    {
        $search = $request->input('search');
        $query = Materi::onlyTrashed()->with('kategori');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'LIKE', "%{$search}%")
                    ->orWhere('subjudul', 'LIKE', "%{$search}%");
            });
        }

        $query->orderBy('deleted_at', 'desc');
        $trashedMateris = $query->paginate(12);

        return response()->json([
            'success' => true,
            'data' => [
                'trashedMateris' => $trashedMateris
            ]
        ]);
    }

    public function restore($id)
    {
        $materi = Materi::onlyTrashed()->findOrFail($id);
        $materi->restore();
        return response()->json(['success' => true, 'message' => 'Data pelatihan berhasil dipulihkan.']);
    }

    public function forceDestroy($id)
    {
        $materi = Materi::onlyTrashed()->with(['subMateris', 'postTests.soals'])->findOrFail($id);

        DB::beginTransaction();
        try {
            // 1. Hapus file thumbnail fisik
            if ($materi->image_path) {
                Storage::disk(config('filesystems.default', 'local'))->delete($materi->image_path);
            }

            // 2. Hapus file sub-materi fisik & null-kan path-nya
            foreach ($materi->subMateris as $subMateri) {
                if ($subMateri->file_materi) {
                    Storage::disk(config('filesystems.default', 'local'))->delete($subMateri->file_materi);
                }
                $subMateri->update(['file_materi' => null]);
            }

            // 3. Kembalikan dari soft-delete (agar ID-nya hidup kembali untuk tabel sertifikat)
            $materi->restore(); 
            
            // 4. Tandai sebagai sudah dibersihkan (is_cleaned) dan kosongkan link image
            $materi->update([
                'is_cleaned' => true,
                'image_path' => null,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'File media berhasil dihapus. Data riwayat pelatihan berhasil diamankan di database.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal mengarsipkan data: ' . $e->getMessage()], 500);
        }
    }

    public function showMateriContent($materiId)
    {
        return view('SuperAdmin_Views.daftar-materi-kuis-superadmin', compact('materiId'));
    }

    public function showArchivedMateriContent($materiId)
    {
        $readOnly = true;
        return view('SuperAdmin_Views.daftar-materi-kuis-superadmin', compact('materiId', 'readOnly'));
    }

    public function getContentData($materiId)
    {
        $materi = Materi::with(['subMateris', 'postTests.soals', 'kategori'])->find($materiId);
        if (!$materi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        $contents = collect();

        foreach ($materi->subMateris as $sub) {
            $sub->type = 'materi';
            $sub->sort_order = $sub->urutan_sub_materi;
            $contents->push($sub);
        }

        foreach ($materi->postTests as $test) {
            $test->type = 'kuis';
            $test->sort_order = $test->urutan_post_test;
            $contents->push($test);
        }

        $contents = $contents->sortBy('sort_order')->values();

        foreach ($contents as $item) {
            $item->jumlah_pengerjaan = UserProgress::where('materi_id', $materiId)
                ->where('urutan_selesai', '>=', $item->sort_order)
                ->distinct('user_id')
                ->count();
        }

        // Hitung statistik penyelesaian dari user_progress
        $totalUsers = UserProgress::where('materi_id', $materiId)->count();
        $selesaiCount = UserProgress::where('materi_id', $materiId)
            ->where('status', 'Selesai')
            ->count();
        $belumSelesaiCount = $totalUsers - $selesaiCount;
        $persentaseSelesai = $totalUsers > 0 ? round(($selesaiCount / $totalUsers) * 100, 1) : 0;

        $nilaiRataRata = UserProgress::where('materi_id', $materiId)
            ->where('status', 'Selesai')
            ->avg('skor_total') ?? 0;
        $nilaiRataRata = round($nilaiRataRata, 1);

        return response()->json([
            'success' => true,
            'data' => [
                'materi' => $materi,
                'contents' => $contents,
                'statistics' => [
                    'total_users' => $totalUsers,
                    'selesai' => $selesaiCount,
                    'belum_selesai' => $belumSelesaiCount,
                    'persentase_selesai' => $persentaseSelesai,
                    'nilai_rata_rata' => $nilaiRataRata,
                ]
            ]
        ]);
    }

    public function storeSubMateri(Request $request, $materiId)
    {
        $videoMaxKb = config('upload.materi_video_max_kb');
        $docMaxKb   = config('upload.materi_doc_max_kb');
        $videoMaxMb = round($videoMaxKb / 1024);
        $docMaxMb   = round($docMaxKb / 1024);

        $request->validate([
            'judul'      => 'required|string|max:255',
            'deskripsi'  => 'nullable|string',
            'file_materi' => [
                'required',
                'file',
                function ($attribute, $value, $fail) use ($videoMaxKb, $docMaxKb, $videoMaxMb, $docMaxMb) {
                    $ext  = strtolower($value->getClientOriginalExtension());
                    $size = $value->getSize() / 1024; // dalam KB

                    $videoExt = ['mp4', 'mov', 'avi', 'mkv'];

                    if (in_array($ext, $videoExt)) {
                        if ($size > $videoMaxKb) {
                            $fail("Ukuran file video terlalu besar, maksimal {$videoMaxMb}MB.");
                        }
                    } else {
                        if ($size > $docMaxKb) {
                            $fail("Ukuran file dokumen terlalu besar, maksimal {$docMaxMb}MB.");
                        }
                    }
                },
            ],
        ], [
            'file_materi.required' => 'File materi wajib diisi/diunggah.',
            'judul.required'       => 'Judul materi wajib diisi.',
        ]);


        $materi = Materi::find($materiId);
        if (!$materi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        $existingCount = $materi->subMateris->count() + $materi->postTests->count();
        $newOrder = $existingCount + 1;

        $file = $request->file('file_materi');
        $ext = $file->getClientOriginalExtension();
        $folder = 'materi/PDF';
        if (in_array(strtolower($ext), ['mp4', 'mov', 'avi', 'mkv'])) {
            $folder = 'materi/Video';
        } elseif (in_array(strtolower($ext), ['ppt', 'pptx'])) {
            $folder = 'materi/PPT';
        }

        $path = $file->store($folder);

        SubMateri::create([
            'materi_id' => $materiId,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_materi' => $path,
            'urutan_sub_materi' => $newOrder,
        ]);

        $this->logActivity($request, 'Insert', 'sub_materis', null, "Menambah materi baru: [{$request->judul}]");
        return response()->json(['success' => true, 'message' => 'Materi berhasil diunggah!']);
    }

    public function updateSubMateri(Request $request, $id)
    {
        $videoMaxKb = config('upload.materi_video_max_kb');
        $docMaxKb   = config('upload.materi_doc_max_kb');
        $videoMaxMb = round($videoMaxKb / 1024);
        $docMaxMb   = round($docMaxKb / 1024);

        $request->validate([
            'judul'      => 'required|string|max:255',
            'deskripsi'  => 'nullable|string',
            'file_materi' => [
                'nullable',
                'file',
                function ($attribute, $value, $fail) use ($videoMaxKb, $docMaxKb, $videoMaxMb, $docMaxMb) {
                    $ext  = strtolower($value->getClientOriginalExtension());
                    $size = $value->getSize() / 1024; // dalam KB

                    $videoExt = ['mp4', 'mov', 'avi', 'mkv'];

                    if (in_array($ext, $videoExt)) {
                        if ($size > $videoMaxKb) {
                            $fail("Ukuran file video terlalu besar, maksimal {$videoMaxMb}MB.");
                        }
                    } else {
                        if ($size > $docMaxKb) {
                            $fail("Ukuran file dokumen terlalu besar, maksimal {$docMaxMb}MB.");
                        }
                    }
                },
            ],
        ], [
            'judul.required' => 'Judul materi wajib diisi.',
        ]);

        $sub = SubMateri::find($id);
        if (!$sub) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        if ($request->hasFile('file_materi')) {
            if ($sub->file_materi)
                Storage::disk(config('filesystems.default', 'local'))->delete($sub->file_materi);
            $file = $request->file('file_materi');
            $ext = $file->getClientOriginalExtension();
            $folder = 'materi/PDF';
            if (in_array(strtolower($ext), ['mp4', 'mov', 'avi', 'mkv'])) {
                $folder = 'materi/Video';
            } elseif (in_array(strtolower($ext), ['ppt', 'pptx'])) {
                $folder = 'materi/PPT';
            }
            $sub->file_materi = $file->store($folder);
        }

        $sub->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        $this->logActivity($request, 'Update', 'sub_materis', $id, "Mengupdate materi: [{$sub->judul}]");
        return response()->json(['success' => true, 'message' => 'Materi berhasil diperbarui!']);
    }

    public function destroySubMateri(Request $request, $id)
    {
        $sub = SubMateri::find($id);
        if (!$sub) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        $judul = $sub->judul;

        if ($sub->file_materi)
            Storage::disk(config('filesystems.default', 'local'))->delete($sub->file_materi);
        $sub->delete();

        $this->logActivity($request, 'Delete', 'sub_materis', $id, "Menghapus materi: [{$judul}]");
        return response()->json(['success' => true, 'message' => 'Materi berhasil dihapus!']);
    }

    public function storePostTest(Request $request, $materiId)
    {
        // To simplify, we receive questions as a JSON string and parse it, because FormData appends objects awkwardly
        $questions = is_string($request->questions) ? json_decode($request->questions, true) : $request->questions;

        $materi = Materi::find($materiId);
        if (!$materi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        $existingCount = $materi->subMateris->count() + $materi->postTests->count();
        $newOrder = $existingCount + 1;

        DB::beginTransaction();
        try {
            $postTest = PostTest::create([
                'materi_id' => $materiId,
                'judul' => $request->judul,
                'urutan_post_test' => $newOrder,
                'waktu_pengerjaan' => $request->waktu_pengerjaan,
                'ulang_post_test' => $request->ulang_post_test,
                'pretest' => $request->boolean('pretest'),
            ]);

            if ($questions && is_array($questions)) {
                foreach ($questions as $index => $q) {
                    $jawabanRaw = $q['jawaban_benar'];
                    $jawabanConverted = str_replace(
                        ['A', 'B', 'C', 'D', 'E', 'a', 'b', 'c', 'd', 'e'],
                        ['1', '2', '3', '4', '5', '1', '2', '3', '4', '5'],
                        $jawabanRaw
                    );

                    Soal::create([
                        'post_test_id' => $postTest->post_test_id,
                        'urutan_soal' => $index + 1,
                        'status_pilihan' => $q['status_pilihan'] === 'true' || $q['status_pilihan'] === true ? 1 : 0,
                        'soal' => $q['soal'],
                        'pilihan_1' => $q['options'][0] ?? null,
                        'pilihan_2' => $q['options'][1] ?? null,
                        'pilihan_3' => $q['options'][2] ?? null,
                        'pilihan_4' => $q['options'][3] ?? null,
                        'pilihan_5' => $q['options'][4] ?? null,
                        'jawaban_benar' => $jawabanConverted,
                        'poin' => 10,
                    ]);
                }
            }

            $this->logActivity($request, 'Insert', 'post_tests', $postTest->post_test_id, "Menambah kuis baru: [{$request->judul}]");
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Kuis berhasil dibuat!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan kuis: ' . $e->getMessage()], 500);
        }
    }

    public function updatePostTest(Request $request, $id)
    {
        $questions = is_string($request->questions) ? json_decode($request->questions, true) : $request->questions;
        $postTest = PostTest::find($id);
        if (!$postTest) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        DB::beginTransaction();
        try {
            $postTest->update([
                'judul' => $request->judul,
                'waktu_pengerjaan' => $request->waktu_pengerjaan,
                'ulang_post_test' => $request->ulang_post_test,
                'pretest' => $request->boolean('pretest'),
            ]);

            $postTest->soals()->delete();

            if ($questions && is_array($questions)) {
                foreach ($questions as $index => $q) {
                    $jawabanRaw = $q['jawaban_benar'];
                    $jawabanConverted = str_replace(
                        ['A', 'B', 'C', 'D', 'E', 'a', 'b', 'c', 'd', 'e'],
                        ['1', '2', '3', '4', '5', '1', '2', '3', '4', '5'],
                        $jawabanRaw
                    );

                    Soal::create([
                        'post_test_id' => $postTest->post_test_id,
                        'urutan_soal' => $index + 1,
                        'status_pilihan' => $q['status_pilihan'] === 'true' || $q['status_pilihan'] === true ? 1 : 0,
                        'soal' => $q['soal'],
                        'pilihan_1' => $q['options'][0] ?? null,
                        'pilihan_2' => $q['options'][1] ?? null,
                        'pilihan_3' => $q['options'][2] ?? null,
                        'pilihan_4' => $q['options'][3] ?? null,
                        'pilihan_5' => $q['options'][4] ?? null,
                        'jawaban_benar' => $jawabanConverted,
                        'poin' => 10,
                    ]);
                }
            }

            $this->logActivity($request, 'Update', 'post_tests', $id, "Mengupdate kuis: [{$postTest->judul}]");
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Kuis berhasil diperbarui!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui kuis: ' . $e->getMessage()], 500);
        }
    }

    public function destroyPostTest(Request $request, $id)
    {
        $postTest = PostTest::find($id);
        if (!$postTest) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        $judul = $postTest->judul;

        DB::beginTransaction();
        try {
            $postTest->soals()->delete();
            $postTest->delete();

            $this->logActivity($request, 'Delete', 'post_tests', $id, "Menghapus kuis: [{$judul}]");
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Kuis berhasil dihapus!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menghapus kuis: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Download file sub-materi dan catat log.
     */
    // public function downloadSubMateri(Request $request, $id)
    // {
    //     $sub = SubMateri::findOrFail($id);
    //     $filePath = $sub->file_materi;
    //     $judul = $sub->judul;

    //     if (!$filePath || !Storage::disk('s3')->exists($filePath)) {
    //         return back()->with('error', 'File tidak ditemukan di server.');
    //     }

    //     // Log Aktivitas
    //     $this->logActivity($request, 'Download', 'sub_materis', $id, "Mengunduh file materi: [{$judul}]");

    //     return Storage::disk('s3')->download($filePath);
    // }

    /**
     * Auto-cleanup: Dipanggil oleh scheduler, hapus permanen materi
     * yang sudah di sampah lebih dari 30 hari.
     */
    public static function autoCleanTrash()
    {
        $cutoff     = now()->subDays(30);
        $oldTrashed = Materi::onlyTrashed()
            ->with(['subMateris', 'postTests.soals'])
            ->where('deleted_at', '<=', $cutoff)
            ->get();

        foreach ($oldTrashed as $materi) {
            // Hapus thumbnail
            if ($materi->image_path) {
                Storage::disk(config('filesystems.default', 'local'))->delete($materi->image_path);
            }

            // Hapus file sub_materi
            foreach ($materi->subMateris as $subMateri) {
                if ($subMateri->file_materi) {
                    Storage::disk(config('filesystems.default', 'local'))->delete($subMateri->file_materi);
                }
                $subMateri->delete();
            }

            // Hapus post_test & soals
            foreach ($materi->postTests as $postTest) {
                $postTest->soals()->delete();
                $postTest->delete();
            }

            // Detach pivot
            $materi->unitKerjas()->detach();
            $materi->jenisTenagas()->detach();

            // Force delete materi
            $materi->forceDelete();
        }
    }

    public function reorderContent(Request $request, $materiId)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.type' => 'required|in:materi,kuis',
            'items.*.id' => 'required|integer',
            'items.*.sort_order' => 'required|integer|min:1',
        ]);

        $materi = Materi::find($materiId);
        if (!$materi) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        DB::beginTransaction();
        try {
            foreach ($request->items as $item) {
                if ($item['type'] === 'materi') {
                    SubMateri::where('sub_materi_id', $item['id'])
                        ->where('materi_id', $materiId)
                        ->update(['urutan_sub_materi' => $item['sort_order']]);
                } else {
                    PostTest::where('post_test_id', $item['id'])
                        ->where('materi_id', $materiId)
                        ->update(['urutan_post_test' => $item['sort_order']]);
                }
            }

            $this->logActivity($request, 'Update', 'materis', $materiId, "Mengubah urutan konten pada pelatihan: [{$materi->judul}]");
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Urutan berhasil diperbarui!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui urutan: ' . $e->getMessage()], 500);
        }
    }

    private function logActivity(Request $request, $tipe, $tabel, $subjectId, $perubahan)
    {
        try {
            LogAktivitas::create([
                'user_id'    => auth()->id(),
                'tipe'       => $tipe,
                'tabel'      => $tabel,
                'subject_id' => $subjectId,
                'perubahan'  => $perubahan,
                'ip_address' => $request->ip(),
            ]);
        } catch (\Exception $e) {
            Log::error('Log Aktivitas Gagal: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // CHUNKED UPLOAD
    // =========================================================================

    /**
     * Menerima satu chunk file dan menyimpannya sementara.
     * POST /api/admin/manajemen-pelatihan/sub-materi/chunk
     */
    public function storeChunk(Request $request)
    {
        $request->validate([
            'chunk'        => 'required|file',
            'chunk_index'  => 'required|integer|min:0',
            'total_chunks' => 'required|integer|min:1',
            'upload_id'    => 'required|string|max:128',
            'filename'     => 'required|string|max:255',
        ]);

        $uploadId   = preg_replace('/[^a-zA-Z0-9_\-]/', '', $request->upload_id);
        $chunkIndex = (int) $request->chunk_index;
        $chunkDir   = storage_path('app/' . config('upload.chunk_dir') . '/' . $uploadId);

        if (!is_dir($chunkDir)) {
            mkdir($chunkDir, 0755, true);
        }

        $request->file('chunk')->move($chunkDir, "chunk_{$chunkIndex}");

        Log::info("[ChunkedUpload] Chunk {$chunkIndex}/{$request->total_chunks} diterima. upload_id={$uploadId}");

        return response()->json([
            'success' => true,
            'message' => "Chunk {$chunkIndex} diterima.",
        ]);
    }

    /**
     * Assembly semua chunk menjadi file final dan simpan ke storage.
     * POST /api/admin/manajemen-pelatihan/content/{materiId}/sub-materi/assemble
     */
    public function assembleSubMateri(Request $request, $materiId)
    {
        $request->validate([
            'upload_id'    => 'required|string|max:128',
            'filename'     => 'required|string|max:255',
            'total_chunks' => 'required|integer|min:1',
            'judul'        => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
        ]);

        $uploadId    = preg_replace('/[^a-zA-Z0-9_\-]/', '', $request->upload_id);
        $totalChunks = (int) $request->total_chunks;
        $chunkDir    = storage_path('app/' . config('upload.chunk_dir') . '/' . $uploadId);

        // Verifikasi semua chunk hadir
        for ($i = 0; $i < $totalChunks; $i++) {
            if (!file_exists("{$chunkDir}/chunk_{$i}")) {
                return response()->json([
                    'success' => false,
                    'message' => "Chunk {$i} tidak ditemukan. Upload mungkin tidak lengkap.",
                ], 422);
            }
        }

        // Tentukan ekstensi & folder tujuan
        $originalName = basename($request->filename);
        $ext          = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $videoExt     = ['mp4', 'mov', 'avi', 'mkv'];
        $folder       = in_array($ext, $videoExt) ? 'materi/Video'
                      : (in_array($ext, ['ppt', 'pptx']) ? 'materi/PPT' : 'materi/PDF');

        // Assembly ke file temp
        $tmpPath = "{$chunkDir}/assembled.{$ext}";
        $out     = fopen($tmpPath, 'wb');
        for ($i = 0; $i < $totalChunks; $i++) {
            $in = fopen("{$chunkDir}/chunk_{$i}", 'rb');
            stream_copy_to_stream($in, $out);
            fclose($in);
        }
        fclose($out);

        // Validasi ukuran file hasil assembly via config
        $fileSizeKb = filesize($tmpPath) / 1024;
        $maxKb      = in_array($ext, $videoExt)
            ? config('upload.materi_video_max_kb')
            : config('upload.materi_doc_max_kb');
        $maxMb      = round($maxKb / 1024);

        if ($fileSizeKb > $maxKb) {
            array_map('unlink', glob("{$chunkDir}/*"));
            rmdir($chunkDir);
            return response()->json([
                'success' => false,
                'message' => "Ukuran file melebihi batas maksimal {$maxMb}MB.",
            ], 422);
        }

        // Simpan ke storage (MinIO / local)
        $uniqueName = uniqid() . '_' . $originalName;
        $storedPath = $folder . '/' . $uniqueName;
        Storage::disk(config('filesystems.default', 'local'))
               ->put($storedPath, fopen($tmpPath, 'r'));

        // Cleanup chunk sementara
        array_map('unlink', glob("{$chunkDir}/*"));
        rmdir($chunkDir);

        // Simpan ke database
        $materi = Materi::find($materiId);
        if (!$materi) {
            return response()->json(['success' => false, 'message' => 'Data pelatihan tidak ditemukan.'], 404);
        }
        $existingCount = $materi->subMateris->count() + $materi->postTests->count();

        SubMateri::create([
            'materi_id'         => $materiId,
            'judul'             => $request->judul,
            'deskripsi'         => $request->deskripsi,
            'file_materi'       => $storedPath,
            'urutan_sub_materi' => $existingCount + 1,
        ]);

        $this->logActivity($request, 'Insert', 'sub_materis', null,
            "Menambah materi baru (chunked): [{$request->judul}]");

        Log::info("[ChunkedUpload] Assembly selesai. file={$storedPath}");

        return response()->json(['success' => true, 'message' => 'Materi berhasil diunggah!']);
    }
}

