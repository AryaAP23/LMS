@extends('components.layout')
@section('title', 'Detail Materi & Kuis')

@section('content')
    <div class="flex h-screen overflow-hidden bg-slate-50 dark:bg-slate-950 transition-colors duration-300"
        x-data="daftarMateriKuisData({{ $materiId }}, {{ isset($readOnly) && $readOnly ? 'true' : 'false' }})" x-init="initData()">

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-slate-900 border-r dark:border-slate-800 transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0 shrink-0 overflow-y-auto">
            @include('components.nav-superadmin')
        </aside>

        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            x-transition:enter="transition opacity-100 ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:leave="transition opacity-100 ease-in duration-200" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden" x-cloak></div>

        <div class="flex-1 flex flex-col min-w-0 transition-colors duration-300">
            @include('components.header-superadmin', ['title' => 'Daftar materi dan kuis'])

            <main class="flex-1 overflow-y-auto p-4 lg:p-8 custom-scrollbar">
                {{-- Breadcrumb --}}
                <nav class="mb-6 text-[14px] font-medium">
                    <ol class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                        @if(isset($readOnly) && $readOnly)
                            <li><a href="{{ route('pelatihan.arsip') }}"
                                    class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Arsip</a>
                            </li>
                        @else
                            <li><a href="{{ route('manajemen-pelatihan') }}"
                                    class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Manajemen Media</a>
                            </li>
                        @endif
                        <li class="flex items-center gap-2"><span class="text-gray-300 dark:text-gray-600"> > </span><span
                                class="text-gray-800 dark:text-white font-semibold">Daftar materi dan kuis</span></li>
                    </ol>
                </nav>

                <div class="flex flex-col sm:flex-row justify-between items-start gap-4 mb-8">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white" x-text="materiInfo.judul"></h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1"
                            x-text="materiInfo.subjudul || 'Manajemen Konten Pembelajaran'"></p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3" x-show="!readOnly">
                        <button @click="openTambahKuisModal()"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg flex items-center gap-2 text-xs font-bold transition shadow-sm active:scale-95">
                            <i class="fa-solid fa-vial"></i> Tambah Kuis
                        </button>
                        <button @click="openTambahMateriModal()"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg flex items-center gap-2 text-xs font-bold transition shadow-sm active:scale-95">
                            <i class="fa-solid fa-file-arrow-up"></i> Tambah Materi
                        </button>
                    </div>
                </div>

                {{-- Statistik Penyelesaian --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8" x-show="!isLoading && statistics.total_users > 0" x-transition>
                    {{-- Card Grafik Lingkaran --}}
                    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-gray-100 dark:border-slate-800 p-6 transition-colors">
                        <div class="flex items-center gap-2 mb-5">
                            <div class="w-8 h-8 bg-blue-50 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-chart-pie text-blue-500 text-sm"></i>
                            </div>
                            <h3 class="text-sm font-bold text-gray-800 dark:text-white">Persentase Penyelesaian</h3>
                        </div>
                        <div class="flex items-center justify-center gap-8">
                            <div class="relative w-40 h-40">
                                <canvas id="completionChart"></canvas>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-2xl font-extrabold text-gray-800 dark:text-white" x-text="statistics.persentase_selesai + '%'"></span>
                                    <span class="text-[10px] text-gray-400 font-medium">Selesai</span>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-3 h-3 rounded-full bg-emerald-500 shrink-0"></span>
                                    <div>
                                        <p class="text-xs font-bold text-gray-700 dark:text-white">Selesai</p>
                                        <p class="text-lg font-extrabold text-emerald-600 dark:text-emerald-400" x-text="statistics.selesai"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="w-3 h-3 rounded-full bg-gray-300 dark:bg-slate-600 shrink-0"></span>
                                    <div>
                                        <p class="text-xs font-bold text-gray-700 dark:text-white">Belum Selesai</p>
                                        <p class="text-lg font-extrabold text-gray-500 dark:text-gray-400" x-text="statistics.belum_selesai"></p>
                                    </div>
                                </div>
                                <div class="pt-2 border-t dark:border-slate-700">
                                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Total Peserta</p>
                                    <p class="text-sm font-bold text-gray-600 dark:text-gray-300" x-text="statistics.total_users + ' user'"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Card Nilai Rata-rata --}}
                    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-gray-100 dark:border-slate-800 p-6 transition-colors">
                        <div class="flex items-center gap-2 mb-5">
                            <div class="w-8 h-8 bg-amber-50 dark:bg-amber-900/30 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-ranking-star text-amber-500 text-sm"></i>
                            </div>
                            <h3 class="text-sm font-bold text-gray-800 dark:text-white">Nilai Rata-rata</h3>
                        </div>
                        <div class="flex flex-col items-center justify-center h-[calc(100%-3rem)]">
                            <div class="relative mb-3">
                                <span class="text-6xl font-extrabold bg-clip-text text-transparent"
                                    :class="statistics.nilai_rata_rata >= 75 ? 'bg-gradient-to-r from-emerald-500 to-teal-500' : (statistics.nilai_rata_rata >= 50 ? 'bg-gradient-to-r from-amber-500 to-orange-500' : 'bg-gradient-to-r from-red-500 to-rose-500')"
                                    x-text="statistics.nilai_rata_rata"></span>
                            </div>
                            <p class="text-xs text-gray-400 dark:text-gray-500 mb-4"
                                x-text="'dari ' + statistics.selesai + ' user yang sudah menyelesaikan'"></p>
                            <div class="px-4 py-2 rounded-full text-[11px] font-bold uppercase tracking-wider"
                                :class="statistics.nilai_rata_rata >= 75 ? 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400' : (statistics.nilai_rata_rata >= 50 ? 'bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400' : 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400')">
                                <i class="fa-solid mr-1"
                                    :class="statistics.nilai_rata_rata >= 75 ? 'fa-circle-check' : (statistics.nilai_rata_rata >= 50 ? 'fa-triangle-exclamation' : 'fa-circle-xmark')"></i>
                                <span x-text="statistics.nilai_rata_rata >= 75 ? 'Sangat Baik' : (statistics.nilai_rata_rata >= 50 ? 'Cukup Baik' : 'Perlu Ditingkatkan')"></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Combined Table --}}
                <div
                    class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-gray-100 dark:border-slate-800 overflow-hidden mb-10 transition-colors">
                    <div x-show="isLoading" class="flex justify-center items-center py-20">
                        <i class="fa-solid fa-spinner fa-spin text-3xl text-blue-500"></i>
                    </div>

                    <table x-show="!isLoading" class="w-full text-left text-xs min-w-[800px]">
                        <thead
                            class="text-gray-500 dark:text-white font-bold border-b dark:border-slate-800 bg-gray-50/50 dark:bg-slate-800/50">
                            <tr>
                                <th class="py-4 px-6 uppercase tracking-wider">No</th>
                                <th class="py-4 px-3 uppercase tracking-wider text-center" x-show="!readOnly">Urutan</th>
                                <th class="py-4 px-6 uppercase tracking-wider">Daftar materi dan kuis</th>
                                <th class="py-4 px-6 uppercase tracking-wider text-center">Jumlah Pengerjaan</th>
                                <th class="py-4 px-6 uppercase tracking-wider" x-show="!readOnly">Keterangan</th>
                                <th class="py-4 px-6 uppercase tracking-wider text-right" x-show="!readOnly">Aksi</th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-white transition-colors">
                            <template x-for="(item, index) in contents" :key="index">
                                <tr class="hover:bg-gray-50 dark:hover:bg-slate-800 transition">
                                    <td class="py-5 px-6 font-bold text-gray-400 dark:text-gray-500" x-text="index + 1">
                                    </td>
                                    <td class="py-5 px-3 text-center" x-show="!readOnly">
                                        <div class="flex flex-col items-center gap-1">
                                            <button @click="moveItem(index, 'up')" :disabled="index === 0"
                                                class="w-7 h-7 rounded-md flex items-center justify-center transition-all active:scale-90"
                                                :class="index === 0 ? 'text-gray-300 dark:text-gray-600 cursor-not-allowed' : 'text-gray-500 hover:bg-blue-50 hover:text-blue-600 dark:hover:bg-blue-900/20 dark:hover:text-blue-400'"
                                                title="Pindah ke atas">
                                                <i class="fa-solid fa-chevron-up text-[11px]"></i>
                                            </button>
                                            <button @click="moveItem(index, 'down')" :disabled="index === contents.length - 1"
                                                class="w-7 h-7 rounded-md flex items-center justify-center transition-all active:scale-90"
                                                :class="index === contents.length - 1 ? 'text-gray-300 dark:text-gray-600 cursor-not-allowed' : 'text-gray-500 hover:bg-blue-50 hover:text-blue-600 dark:hover:bg-blue-900/20 dark:hover:text-blue-400'"
                                                title="Pindah ke bawah">
                                                <i class="fa-solid fa-chevron-down text-[11px]"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="py-5 px-6">
                                        <div class="flex items-center gap-4">
                                            <div :class="item.type === 'materi' ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400' : 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400'"
                                                class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0">
                                                <i class="fa-solid"
                                                    :class="item.type === 'materi' ? 'fa-file-lines' : 'fa-clipboard-question'"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800 dark:text-white text-sm"
                                                    x-text="item.judul"></p>
                                                <div class="flex items-center gap-2 mt-0.5">
                                                    <p class="text-[10px] uppercase font-bold tracking-widest"
                                                        :class="item.type === 'materi' ? 'text-blue-500' : 'text-emerald-500'"
                                                        x-text="item.type"></p>
                                                    <template x-if="item.type === 'kuis' && item.pretest">
                                                        <span class="bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 px-1.5 py-0.5 rounded text-[8px] font-bold uppercase tracking-wider">
                                                            Pretest
                                                        </span>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-5 px-6 text-center">
                                        <span
                                            class="bg-gray-100 dark:bg-slate-800 px-3 py-1.5 rounded-full font-bold text-[10px]">
                                            <i class="fa-solid fa-users mr-1 opacity-50"></i> <span
                                                x-text="item.jumlah_pengerjaan"></span> User
                                        </span>
                                    </td>
                                    <td class="py-5 px-6 text-gray-500 dark:text-gray-400 max-w-xs truncate italic" x-show="!readOnly"
                                        x-text="item.type === 'materi' ? (item.deskripsi || 'Materi Pembelajaran') : '-'">
                                    </td>
                                    <td class="py-5 px-6 text-right" x-show="!readOnly">
                                        <div class="flex justify-end gap-4">
                                            <template x-if="item.type === 'materi'">
                                                <div class="flex gap-4">
                                                    <button @click="prepareEditMateri(item)"
                                                        class="hover:bg-blue-50 dark:hover:bg-blue-900/20 text-gray-500 rounded-lg transition-all active:scale-90"
                                                        title="Edit Materi">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </button>
                                                    <button @click="deleteSubMateri(item.sub_materi_id)"
                                                        class="hover:bg-red-50 dark:hover:bg-red-900/20 text-gray-500 rounded-lg transition-all active:scale-90"><i
                                                            class="fa-solid fa-trash-can"></i></button>
                                                </div>
                                            </template>
                                            <template x-if="item.type === 'kuis'">
                                                <div class="flex gap-4">
                                                    <button @click="prepareEditKuis(item)"
                                                        class="hover:bg-emerald-50 dark:hover:bg-emerald-900/20 text-gray-500 rounded-lg transition-all active:scale-90"
                                                        title="Edit Kuis">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </button>
                                                    <button @click="deletePostTest(item.post_test_id)"
                                                        class="hover:bg-red-50 dark:hover:bg-red-900/20 text-gray-500 rounded-lg transition-all active:scale-90"><i
                                                            class="fa-solid fa-trash-can"></i></button>
                                                </div>
                                            </template>
                                        </div>
                                    </td>
                                </tr>
                            </template>

                            <template x-if="contents.length === 0">
                                <tr>
                                    <td colspan="6" class="py-16 text-center text-gray-400 dark:text-gray-500 italic">
                                        Belum ada materi atau kuis di pelatihan ini.
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>

        {{-- MODAL TAMBAH MATERI --}}
        <div x-show="openTambahMateri"
            class="fixed inset-0 z-[60] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" x-transition
            x-cloak>
            <div @click.away="openTambahMateri = false"
                class="bg-white dark:bg-slate-900 w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden transition-all duration-300">
                <div class="flex justify-between items-center px-8 py-5 border-b dark:border-slate-800">
                    <h2 class="text-base font-bold text-gray-800 dark:text-white">Tambah Materi Baru</h2>
                    <button @click="openTambahMateri = false"
                        class="text-gray-400 hover:text-gray-800 dark:hover:text-white transition"><i
                            class="fa-solid fa-xmark text-lg"></i></button>
                </div>
                <div class="p-8">
                    <form @submit.prevent="submitTambahSubMateri" class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-white mb-2 uppercase">Judul
                                Sub-Materi</label>
                            <input type="text" x-model="formTambahMateri.judul" required
                                placeholder="Contoh: Pengenalan Alat Medis"
                                class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg h-12 px-4 text-sm dark:text-white outline-none focus:ring-2 focus:ring-blue-500/20">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-white mb-2 uppercase">Deskripsi
                                Singkat</label>
                            <textarea x-model="formTambahMateri.deskripsi" rows="3"
                                class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg p-4 text-sm dark:text-white resize-none outline-none focus:ring-2 focus:ring-blue-500/20"></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-white mb-2 uppercase">Unggah File Materi <span class="text-red-500">*</span></label>
                            <p class="text-xs text-gray-400 dark:text-gray-500 mb-3">Pilih salah satu: Video (MP4, MOV) atau Dokumen (PDF, PPT)</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <label
                                :class="formTambahMateri.uploadType === 'doc' ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'"
                                class="relative border-2 border-dashed border-gray-200 dark:border-slate-700 rounded-xl p-6 flex flex-col items-center justify-center bg-slate-50/50 dark:bg-slate-800/50 hover:bg-slate-50 transition-colors">
                                <input type="file" accept="video/*" :disabled="formTambahMateri.uploadType === 'doc'"
                                    @change="formTambahMateri.file = $event.target.files[0]; formTambahMateri.uploadType = $event.target.files.length ? 'video' : null"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <i class="fa-solid fa-film text-blue-500 text-2xl mb-2"></i>
                                <p class="text-[11px] font-bold text-gray-700 dark:text-white uppercase w-full text-center break-all"
                                    x-text="formTambahMateri.uploadType === 'video' ? formTambahMateri.file.name : 'Upload Video'">
                                </p>
                                <p class="text-[9px] text-gray-400 mt-1">MP4, MOV (Max {{ round(config('upload.materi_video_max_kb') / 1024) }}MB)</p>
                            </label>
                            <label
                                :class="formTambahMateri.uploadType === 'video' ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'"
                                class="relative border-2 border-dashed border-gray-200 dark:border-slate-700 rounded-xl p-6 flex flex-col items-center justify-center bg-slate-50/50 dark:bg-slate-800/50 hover:bg-slate-50 transition-colors">
                                <input type="file" accept=".pdf,.ppt,.pptx"
                                    :disabled="formTambahMateri.uploadType === 'video'"
                                    @change="formTambahMateri.file = $event.target.files[0]; formTambahMateri.uploadType = $event.target.files.length ? 'doc' : null"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <i class="fa-solid fa-file-pdf text-red-500 text-2xl mb-2"></i>
                                <p class="text-[11px] font-bold text-gray-700 dark:text-white uppercase w-full text-center break-all"
                                    x-text="formTambahMateri.uploadType === 'doc' ? formTambahMateri.file.name : 'Upload Dokumen'">
                                </p>
                                <p class="text-[9px] text-gray-400 mt-1">PDF, PPT (Max {{ round(config('upload.materi_doc_max_kb') / 1024) }}MB)</p>
                            </label>
                        </div>

                        {{-- Progress Upload --}}
                        <div x-show="uploadStatus !== ''" x-transition class="space-y-2">
                            <div class="w-full bg-gray-100 dark:bg-slate-800 rounded-full h-2 overflow-hidden">
                                <div class="h-2 rounded-full transition-all duration-300"
                                    :class="uploadStatus === 'error' ? 'bg-red-500' :
                                            uploadStatus === 'done'  ? 'bg-emerald-500' :
                                            uploadStatus === 'assembling' ? 'bg-amber-500 animate-pulse' : 'bg-blue-500'"
                                    :style="'width: ' + uploadProgress + '%'"></div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[11px] font-semibold"
                                    :class="uploadStatus === 'error' ? 'text-red-500' :
                                            uploadStatus === 'done'  ? 'text-emerald-600 dark:text-emerald-400' :
                                            'text-blue-500'"
                                    x-text="uploadStatus === 'uploading'   ? 'Mengunggah... ' + uploadProgress + '%' :
                                             uploadStatus === 'assembling' ? 'Memproses file di server...' :
                                             uploadStatus === 'done'       ? '✓ Upload selesai!' :
                                             uploadStatus === 'error'      ? '✗ Upload gagal' : ''"></span>
                                <span class="text-[10px] text-gray-400"
                                    x-text="uploadStatus === 'uploading' && uploadSpeed
                                             ? uploadSpeed + (uploadETA ? ' · ' + uploadETA : '') : ''"></span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4">
                            <button @click="openTambahMateri = false" type="button" :disabled="isSubmitting"
                                class="w-full sm:w-auto px-8 py-2.5 border dark:border-slate-700 text-gray-500 dark:text-white font-bold rounded-lg hover:bg-gray-50 dark:hover:bg-slate-800 transition text-xs disabled:opacity-50">Batal</button>
                            <button type="submit" :disabled="isSubmitting || !formTambahMateri.file"
                                :class="(!formTambahMateri.file || isSubmitting) ? 'opacity-50 cursor-not-allowed' : ''"
                                class="w-full sm:w-auto px-8 py-2.5 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition text-xs active:scale-95">
                                <span x-show="!isSubmitting">Unggah Materi</span>
                                <span x-show="isSubmitting" class="flex items-center gap-2"><i class="fa-solid fa-spinner fa-spin"></i> Mengunggah...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL EDIT MATERI --}}
        <div x-show="openEditMateri"
            class="fixed inset-0 z-[60] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" x-transition
            x-cloak>
            <div @click.away="openEditMateri = false"
                class="bg-white dark:bg-slate-900 w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden transition-all duration-300">
                <div class="flex justify-between items-center px-8 py-5 border-b dark:border-slate-800">
                    <h2 class="text-base font-bold text-gray-800 dark:text-white">Edit Materi</h2>
                    <button @click="openEditMateri = false"
                        class="text-gray-400 hover:text-gray-800 dark:hover:text-white transition"><i
                            class="fa-solid fa-xmark text-lg"></i></button>
                </div>
                <div class="p-8">
                    <form @submit.prevent="submitEditSubMateri" class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-white mb-2 uppercase">Judul
                                Sub-Materi</label>
                            <input type="text" x-model="selectedMateri.judul" required
                                class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg h-12 px-4 text-sm dark:text-white outline-none focus:ring-2 focus:ring-blue-500/20">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-white mb-2 uppercase">Deskripsi
                                Singkat</label>
                            <textarea x-model="selectedMateri.deskripsi" rows="3"
                                class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg p-4 text-sm dark:text-white resize-none outline-none focus:ring-2 focus:ring-blue-500/20"></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-white mb-2 uppercase">Ganti File Materi <span class="text-gray-400 font-normal">(Opsional)</span></label>
                            <p class="text-xs text-gray-400 dark:text-gray-500 mb-3">Pilih file baru jika ingin mengganti materi</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <label
                                :class="selectedMateri.uploadType === 'doc' ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'"
                                class="relative border-2 border-dashed border-gray-200 dark:border-slate-700 rounded-xl p-6 flex flex-col items-center justify-center bg-slate-50/50 dark:bg-slate-800/50 hover:bg-slate-50 transition-colors">
                                <input type="file" accept="video/*" :disabled="selectedMateri.uploadType === 'doc'"
                                    @change="selectedMateri.file = $event.target.files[0]; selectedMateri.uploadType = $event.target.files.length ? 'video' : null"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <i class="fa-solid fa-film text-blue-500 text-2xl mb-2"></i>
                                <p class="text-[11px] font-bold text-gray-700 dark:text-white uppercase w-full text-center break-all"
                                    x-text="selectedMateri.uploadType === 'video' ? selectedMateri.file.name : 'Ganti Video'">
                                </p>
                                <p class="text-[9px] text-gray-400 mt-1">MP4, MOV (Max {{ round(config('upload.materi_video_max_kb') / 1024) }}MB)</p>
                            </label>
                            <label
                                :class="selectedMateri.uploadType === 'video' ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'"
                                class="relative border-2 border-dashed border-gray-200 dark:border-slate-700 rounded-xl p-6 flex flex-col items-center justify-center bg-slate-50/50 dark:bg-slate-800/50 hover:bg-slate-50 transition-colors">
                                <input type="file" accept=".pdf,.ppt,.pptx"
                                    :disabled="selectedMateri.uploadType === 'video'"
                                    @change="selectedMateri.file = $event.target.files[0]; selectedMateri.uploadType = $event.target.files.length ? 'doc' : null"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <i class="fa-solid fa-file-pdf text-red-500 text-2xl mb-2"></i>
                                <p class="text-[11px] font-bold text-gray-700 dark:text-white uppercase w-full text-center break-all"
                                    x-text="selectedMateri.uploadType === 'doc' ? selectedMateri.file.name : 'Ganti Dokumen'">
                                </p>
                                <p class="text-[9px] text-gray-400 mt-1">PDF, PPT (Max {{ round(config('upload.materi_doc_max_kb') / 1024) }}MB)</p>
                            </label>
                        </div>

                        <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4">
                            <button @click="openEditMateri = false" type="button"
                                class="w-full sm:w-auto px-8 py-2.5 border dark:border-slate-700 text-gray-500 dark:text-white font-bold rounded-lg hover:bg-gray-50 dark:hover:bg-slate-800 transition text-xs">Batal</button>
                            <button type="submit" :disabled="isSubmitting"
                                class="w-full sm:w-auto px-8 py-2.5 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition text-xs active:scale-95">Perbarui
                                Materi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL TAMBAH KUIS --}}
        <div x-show="openTambahKuis"
            class="fixed inset-0 z-[60] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" x-transition
            x-cloak>
            <div
                class="bg-white dark:bg-slate-900 w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden transition-all duration-300 max-h-[90vh] flex flex-col">
                <div class="flex justify-between items-center px-8 py-5 border-b dark:border-slate-800 shrink-0">
                    <div class="flex items-center gap-3">
                        <h2 class="text-base font-bold text-gray-800 dark:text-white">Tambah Kuis</h2>
                    </div>
                    <button @click="openTambahKuis = false"
                        class="text-gray-400 hover:text-gray-800 dark:hover:text-white transition"><i
                            class="fa-solid fa-xmark text-lg"></i></button>
                </div>

                <div class="p-8 overflow-y-auto custom-scrollbar flex-1">
                    <form @submit.prevent="submitTambahPostTest" class="space-y-8">
                        <div>
                            <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-gray-100 dark:border-slate-800">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-gray-700 dark:text-white uppercase">Pretest</span>
                                    <span class="text-[10px] text-gray-400 dark:text-gray-500">Aktifkan jika kuis ini merupakan ujian pretest sebelum materi dimulai.</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" x-model="formTambahKuis.pretest" class="sr-only peer">

                                    <div class="w-11 h-6 bg-gray-200 dark:bg-slate-700 rounded-full relative peer-checked:bg-emerald-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:w-5 after:h-5 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-5">
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div
                            class="bg-slate-50 dark:bg-slate-800/50 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="md:col-span-1">
                                <label
                                    class="block text-[10px] font-bold text-gray-400 dark:text-white uppercase mb-2">Judul Kuis</label>
                                <input type="text" x-model="formTambahKuis.judul" required
                                    class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg h-10 px-4 text-sm dark:text-white outline-none focus:ring-2 focus:ring-emerald-500/20">
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] font-bold text-gray-400 dark:text-white uppercase mb-2">Waktu (Detik)</label>
                                <input type="number" x-model="formTambahKuis.waktu_pengerjaan" required min="1"
                                    class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg h-10 px-4 text-sm dark:text-white outline-none focus:ring-2 focus:ring-emerald-500/20">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 dark:text-white uppercase mb-2">Maks Percobaan</label>
                                <input type="number" x-model="formTambahKuis.ulang_post_test" required min="1"
                                    class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg h-10 px-4 text-sm dark:text-white outline-none focus:ring-2 focus:ring-emerald-500/20">
                            </div>
                        </div>

                        <div class="space-y-6">
                            <template x-for="(q, index) in formTambahKuis.questions" :key="index">
                                <div
                                    class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-2xl overflow-hidden shadow-sm relative">
                                    <div
                                        class="bg-slate-50 dark:bg-slate-800/30 px-6 py-3 border-b dark:border-slate-800 flex justify-between items-center">
                                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Pertanyaan
                                            #<span x-text="index + 1"></span></span>
                                        <button type="button" @click="removeQuestionFromTambah(index)"
                                            class="text-red-400 hover:text-red-600 transition"><i
                                                class="fa-solid fa-trash-can"></i></button>
                                    </div>
                                    <div class="p-6 space-y-6">
                                        <textarea x-model="q.soal" required placeholder="Tuliskan pertanyaan..."
                                            class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-xl p-4 text-sm dark:text-white resize-none h-24"></textarea>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                            <div class="space-y-4">
                                                <div class="flex items-center justify-between">
                                                    <label class="text-[10px] font-bold text-gray-400 uppercase">Pilihan
                                                        Jawaban</label>
                                                    <button type="button" @click="addOptionToQuestion(q)"
                                                        x-show="q.options.length < 5"
                                                        class="text-[10px] font-bold text-emerald-600">+ Tambah
                                                        Opsi</button>
                                                </div>
                                                <div class="space-y-3">
                                                    <template x-for="(opt, oIndex) in q.options" :key="oIndex">
                                                        <div class="flex items-center gap-3">
                                                            <div class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-[10px] font-bold text-gray-400"
                                                                x-text="String.fromCharCode(65 + oIndex)"></div>
                                                            <input type="text" x-model="q.options[oIndex]" required
                                                                class="flex-1 bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg h-9 px-3 text-xs dark:text-white">
                                                            <button type="button"
                                                                @click="removeOptionFromQuestion(q, oIndex)"
                                                                x-show="q.options.length > 2"
                                                                class="text-gray-300 hover:text-red-400 transition text-[10px]"><i
                                                                    class="fa-solid fa-xmark"></i></button>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                            <div class="space-y-6">
                                                <div
                                                    class="flex items-center gap-4 bg-slate-50 dark:bg-slate-800/50 p-2 rounded-lg border dark:border-slate-800">
                                                    <button type="button" @click="q.status_pilihan = 0"
                                                        :class="q.status_pilihan === 0 ? 'bg-white dark:bg-slate-700 text-emerald-600' : 'text-gray-400'"
                                                        class="flex-1 py-1.5 rounded-md text-[10px] font-bold uppercase">Single</button>
                                                    <button type="button" @click="q.status_pilihan = 1"
                                                        :class="q.status_pilihan === 1 ? 'bg-white dark:bg-slate-700 text-emerald-600' : 'text-gray-400'"
                                                        class="flex-1 py-1.5 rounded-md text-[10px] font-bold uppercase">Multiple</button>
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Jawaban
                                                        Benar</label>
                                                    <input type="text" x-model="q.jawaban_benar" required
                                                        placeholder="A atau 1"
                                                        class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg h-10 px-4 text-xs dark:text-white">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <button type="button" @click="addQuestionToTambah()"
                            class="w-full py-4 border-2 border-dashed border-gray-200 dark:border-slate-800 rounded-2xl text-gray-400 hover:text-emerald-500 transition-all font-bold text-xs uppercase tracking-widest bg-white dark:bg-slate-900/50">
                            <i class="fa-solid fa-plus mr-2"></i> Tambah Pertanyaan Baru
                        </button>

                        <div
                            class="flex flex-col sm:flex-row justify-end gap-3 pt-6 border-t dark:border-slate-800 sticky bottom-0 bg-white dark:bg-slate-900 py-4">
                            <button @click="openTambahKuis = false" type="button"
                                class="w-full sm:w-auto px-8 py-2.5 border dark:border-slate-700 text-gray-500 font-bold rounded-lg text-xs">Batal</button>
                            <button type="submit" :disabled="isSubmitting"
                                class="w-full sm:w-auto px-8 py-2.5 bg-emerald-600 text-white font-bold rounded-lg text-xs">Simpan
                                Kuis</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL EDIT KUIS --}}
        <div x-show="openEditKuis"
            class="fixed inset-0 z-[60] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" x-transition
            x-cloak>
            <div
                class="bg-white dark:bg-slate-900 w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden transition-all duration-300 max-h-[90vh] flex flex-col">
                <div class="flex justify-between items-center px-8 py-5 border-b dark:border-slate-800 shrink-0">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 text-blue-600 flex items-center justify-center rounded-lg">
                            <i class="fa-solid fa-pen-to-square text-sm"></i>
                        </div>
                        <h2 class="text-base font-bold text-gray-800 dark:text-white">Edit Quiz Builder</h2>
                    </div>
                    <button @click="openEditKuis = false"
                        class="text-gray-400 hover:text-gray-800 dark:hover:text-white transition"><i
                            class="fa-solid fa-xmark text-lg"></i></button>
                </div>

                <div class="p-8 overflow-y-auto custom-scrollbar flex-1">
                    <form @submit.prevent="submitEditPostTest" class="space-y-8">
                        <div>
                            <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-gray-100 dark:border-slate-800">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-gray-700 dark:text-white uppercase">Jadikan Pretest</span>
                                    <span class="text-[10px] text-gray-400 dark:text-gray-500">Aktifkan jika kuis ini merupakan ujian pretest sebelum materi dimulai.</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" x-model="selectedKuis.pretest" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 dark:bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>
                        <div
                            class="bg-slate-50 dark:bg-slate-800/50 p-6 rounded-2xl border border-gray-100 dark:border-slate-800 grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="md:col-span-1">
                                <label
                                    class="block text-[10px] font-bold text-gray-400 dark:text-white uppercase mb-2">Judul
                                    Kuis</label>
                                <input type="text" x-model="selectedKuis.judul" required
                                    class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg h-10 px-4 text-sm dark:text-white">
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] font-bold text-gray-400 dark:text-white uppercase mb-2">Waktu
                                    (Detik)</label>
                                <input type="number" x-model="selectedKuis.waktu_pengerjaan" required min="1"
                                    class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg h-10 px-4 text-sm dark:text-white">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 dark:text-white uppercase mb-2">Maks
                                    Percobaan</label>
                                <input type="number" x-model="selectedKuis.ulang_post_test" required min="1"
                                    class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg h-10 px-4 text-sm dark:text-white">
                            </div>
                        </div>

                        <div class="space-y-6">
                            <template x-for="(q, index) in selectedKuis.questions" :key="index">
                                <div
                                    class="bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-2xl overflow-hidden shadow-sm relative">
                                    <div
                                        class="bg-slate-50 dark:bg-slate-800/30 px-6 py-3 border-b dark:border-slate-800 flex justify-between items-center">
                                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Pertanyaan
                                            #<span x-text="index + 1"></span></span>
                                        <button type="button" @click="selectedKuis.questions.splice(index, 1)"
                                            class="text-red-400 hover:text-red-600 transition"><i
                                                class="fa-solid fa-trash-can"></i></button>
                                    </div>
                                    <div class="p-6 space-y-6">
                                        <textarea x-model="q.soal" required placeholder="Tuliskan pertanyaan..."
                                            class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-xl p-4 text-sm dark:text-white resize-none h-24"></textarea>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                            <div class="space-y-4">
                                                <div class="flex items-center justify-between">
                                                    <label class="text-[10px] font-bold text-gray-400 uppercase">Pilihan
                                                        Jawaban</label>
                                                    <button type="button" @click="addOptionToQuestion(q)"
                                                        x-show="q.options.length < 5"
                                                        class="text-[10px] font-bold text-emerald-600">+ Tambah
                                                        Opsi</button>
                                                </div>
                                                <div class="space-y-3">
                                                    <template x-for="(opt, oIndex) in q.options" :key="oIndex">
                                                        <div class="flex items-center gap-3">
                                                            <div class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-[10px] font-bold text-gray-400"
                                                                x-text="String.fromCharCode(65 + oIndex)"></div>
                                                            <input type="text" x-model="q.options[oIndex]" required
                                                                class="flex-1 bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg h-9 px-3 text-xs dark:text-white">
                                                            <button type="button"
                                                                @click="removeOptionFromQuestion(q, oIndex)"
                                                                x-show="q.options.length > 2"
                                                                class="text-gray-300 hover:text-red-400 transition text-[10px]"><i
                                                                    class="fa-solid fa-xmark"></i></button>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                            <div class="space-y-6">
                                                <div
                                                    class="flex items-center gap-4 bg-slate-50 dark:bg-slate-800/50 p-2 rounded-lg border dark:border-slate-800">
                                                    <button type="button" @click="q.status_pilihan = 0"
                                                        :class="q.status_pilihan === 0 ? 'bg-white dark:bg-slate-700 text-emerald-600' : 'text-gray-400'"
                                                        class="flex-1 py-1.5 rounded-md text-[10px] font-bold uppercase">Single</button>
                                                    <button type="button" @click="q.status_pilihan = 1"
                                                        :class="q.status_pilihan === 1 ? 'bg-white dark:bg-slate-700 text-emerald-600' : 'text-gray-400'"
                                                        class="flex-1 py-1.5 rounded-md text-[10px] font-bold uppercase">Multiple</button>
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Jawaban
                                                        Benar</label>
                                                    <input type="text" x-model="q.jawaban_benar" required
                                                        class="w-full bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-lg h-10 px-4 text-xs dark:text-white">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <button type="button"
                            @click="selectedKuis.questions.push({ soal: '', options: ['', ''], status_pilihan: 0, jawaban_benar: '' })"
                            class="w-full py-4 border-2 border-dashed border-gray-200 dark:border-slate-800 rounded-2xl text-gray-400 hover:text-blue-500 transition-all font-bold text-xs uppercase tracking-widest bg-white dark:bg-slate-900/50">
                            <i class="fa-solid fa-plus mr-2"></i> Tambah Pertanyaan Baru
                        </button>

                        <div
                            class="flex flex-col sm:flex-row justify-end gap-3 pt-6 border-t dark:border-slate-800 sticky bottom-0 bg-white dark:bg-slate-900 py-4">
                            <button @click="openEditKuis = false" type="button"
                                class="w-full sm:w-auto px-8 py-2.5 border dark:border-slate-700 text-gray-500 font-bold rounded-lg text-xs">Batal</button>
                            <button type="submit" :disabled="isSubmitting"
                                class="w-full sm:w-auto px-8 py-2.5 bg-blue-600 text-white font-bold rounded-lg text-xs">Simpan
                                Perubahan Kuis</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function daftarMateriKuisData(materiId, readOnly = false) {
            return {
                materiId: materiId,
                readOnly: readOnly,
                sidebarOpen: false,
                darkMode: localStorage.getItem('theme') === 'dark',
                isLoading: true,
                isSubmitting: false,
                materiInfo: {},
                contents: [],
                statistics: { total_users: 0, selesai: 0, belum_selesai: 0, persentase_selesai: 0, nilai_rata_rata: 0 },
                completionChartInstance: null,

                openTambahMateri: false,
                openTambahKuis: false,
                openEditMateri: false,
                openEditKuis: false,

                formTambahMateri: { judul: '', deskripsi: '', file: null, uploadType: null },
                selectedMateri: { id: '', judul: '', deskripsi: '', file: null, uploadType: null },

                // State progress upload
                uploadProgress: 0,
                uploadStatus: '',   // '' | 'uploading' | 'assembling' | 'done' | 'error'
                uploadSpeed: '',
                uploadETA: '',
                CHUNK_SIZE: {{ config('upload.chunk_size_bytes') }},

                formTambahKuis: {
                    judul: '',
                    waktu_pengerjaan: '',
                    ulang_post_test: '',
                    pretest: false,
                    questions: [{ soal: '', options: ['', ''], status_pilihan: 0, jawaban_benar: '' }]
                },

                selectedKuis: {
                    id: '', judul: '', waktu_pengerjaan: '', ulang_post_test: '', pretest: false, questions: []
                },

                async initData() {
                    this.fetchData();
                },

                async fetchData() {
                    this.isLoading = true;
                    try {
                        const response = await fetch(`/api/admin/manajemen-pelatihan/content/${this.materiId}/data`, {
                            headers: {
                                'Accept': 'application/json',
                                'Authorization': 'Bearer ' + localStorage.getItem('token')
                            }
                        });
                        const res = await response.json();
                        if (res.success) {
                            this.materiInfo = res.data.materi;
                            this.contents = res.data.contents;
                            this.statistics = res.data.statistics || this.statistics;
                            this.$nextTick(() => this.renderChart());
                        }
                    } catch (e) { console.error(e); }
                    this.isLoading = false;
                },

                renderChart() {
                    const canvas = document.getElementById('completionChart');
                    if (!canvas) return;

                    if (this.completionChartInstance) {
                        this.completionChartInstance.destroy();
                    }

                    const ctx = canvas.getContext('2d');
                    this.completionChartInstance = new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Selesai', 'Belum Selesai'],
                            datasets: [{
                                data: [this.statistics.selesai, this.statistics.belum_selesai],
                                backgroundColor: ['#10b981', '#e2e8f0'],
                                borderWidth: 0,
                                hoverOffset: 6
                            }]
                        },
                        options: {
                            cutout: '72%',
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    backgroundColor: this.darkMode ? '#1e293b' : '#fff',
                                    titleColor: this.darkMode ? '#f1f5f9' : '#1e293b',
                                    bodyColor: this.darkMode ? '#94a3b8' : '#64748b',
                                    borderColor: this.darkMode ? '#334155' : '#e2e8f0',
                                    borderWidth: 1,
                                    cornerRadius: 8,
                                    padding: 12,
                                    displayColors: true,
                                    boxPadding: 6,
                                    callbacks: {
                                        label: (ctx) => ` ${ctx.label}: ${ctx.raw} user`
                                    }
                                }
                            }
                        }
                    });
                },

                // Sub Materi Methods
                openTambahMateriModal() {
                    this.formTambahMateri = { judul: '', deskripsi: '', file: null, uploadType: null };
                    this.openTambahMateri = true;
                },

                async submitTambahSubMateri() {
                    if (!this.formTambahMateri.file) {
                        Toast.fire({ icon: 'warning', title: 'File Belum Dipilih',
                            text: 'Mohon pilih file materi terlebih dahulu (Video atau Dokumen).' });
                        return;
                    }

                    const file        = this.formTambahMateri.file;
                    const totalChunks = Math.ceil(file.size / this.CHUNK_SIZE);
                    const uploadId    = Date.now() + '_' + Math.random().toString(36).slice(2, 9);
                    const token       = localStorage.getItem('token');

                    this.isSubmitting   = true;
                    this.uploadProgress = 0;
                    this.uploadStatus   = 'uploading';
                    this.uploadSpeed    = '';
                    this.uploadETA      = '';

                    const startTime = Date.now();

                    try {
                        // ── 1. Kirim chunk satu per satu ──────────────────────────
                        for (let i = 0; i < totalChunks; i++) {
                            const start = i * this.CHUNK_SIZE;
                            const blob  = file.slice(start, start + this.CHUNK_SIZE);
                            const fd    = new FormData();
                            fd.append('chunk',        blob, file.name);
                            fd.append('chunk_index',  i);
                            fd.append('total_chunks', totalChunks);
                            fd.append('upload_id',    uploadId);
                            fd.append('filename',     file.name);

                            const res = await fetch('/api/admin/manajemen-pelatihan/sub-materi/chunk', {
                                method: 'POST',
                                headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' },
                                body: fd
                            });
                            if (!res.ok) {
                                const err = await res.json().catch(() => ({}));
                                throw new Error(err.message || 'Chunk ' + i + ' gagal dikirim.');
                            }

                            // Hitung progress, speed dan ETA
                            const pct      = Math.min(Math.round(((i + 1) / totalChunks) * 90), 90);
                            const elapsed  = (Date.now() - startTime) / 1000;
                            const uploaded = Math.min((i + 1) * this.CHUNK_SIZE, file.size);
                            const speed    = elapsed > 0 ? uploaded / elapsed : 0;
                            const remaining = speed > 0 ? (file.size - uploaded) / speed : 0;

                            this.uploadProgress = pct;
                            this.uploadSpeed    = speed > 0
                                ? (speed / 1024 / 1024).toFixed(1) + ' MB/s' : '';
                            this.uploadETA      = remaining > 1
                                ? '~' + Math.ceil(remaining) + ' detik' : '';
                        }

                        // ── 2. Assembly di server ──────────────────────────────────
                        this.uploadStatus   = 'assembling';
                        this.uploadProgress = 95;
                        this.uploadSpeed    = '';
                        this.uploadETA      = '';

                        const fdAssemble = new FormData();
                        fdAssemble.append('upload_id',    uploadId);
                        fdAssemble.append('filename',     file.name);
                        fdAssemble.append('total_chunks', totalChunks);
                        fdAssemble.append('judul',        this.formTambahMateri.judul);
                        fdAssemble.append('deskripsi',    this.formTambahMateri.deskripsi || '');

                        const assembleRes = await fetch(
                            '/api/admin/manajemen-pelatihan/content/' + this.materiId + '/sub-materi/assemble',
                            {
                                method: 'POST',
                                headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' },
                                body: fdAssemble
                            }
                        );
                        const result = await assembleRes.json();
                        if (!result.success) throw new Error(result.message || 'Assembly gagal.');

                        this.uploadProgress = 100;
                        this.uploadStatus   = 'done';
                        Toast.fire({ icon: 'success', title: 'Berhasil', text: 'Materi berhasil diunggah!' });
                        this.openTambahMateri = false;
                        this.fetchData();

                    } catch (err) {
                        console.error(err);
                        this.uploadStatus = 'error';
                        Toast.fire({ icon: 'error', title: 'Gagal Upload', text: err.message });
                    } finally {
                        this.isSubmitting = false;
                        setTimeout(() => {
                            this.uploadProgress = 0;
                            this.uploadStatus   = '';
                            this.uploadSpeed    = '';
                            this.uploadETA      = '';
                        }, 3000);
                    }
                },

                prepareEditMateri(item) {
                    this.selectedMateri = {
                        id: item.sub_materi_id,
                        judul: item.judul,
                        deskripsi: item.deskripsi || '',
                        file: null,
                        file_path: item.file_materi || null,
                        uploadType: null
                    };
                    this.openEditMateri = true;
                },

                async submitEditSubMateri() {
                    // Validasi file wajib diisi saat edit (minimal saat pertama kali ditambah)
                    if (!this.selectedMateri.file && !this.selectedMateri.file_path) {
                        Toast.fire({ 
                            icon: 'warning', 
                            title: 'File Belum Dipilih', 
                            text: 'Mohon pilih file materi terlebih dahulu untuk mengedit materi ini.' 
                        });
                        return;
                    }

                    this.isSubmitting = true;
                    let formData = new FormData();
                    formData.append('_method', 'PUT');
                    formData.append('judul', this.selectedMateri.judul);
                    formData.append('deskripsi', this.selectedMateri.deskripsi || '');
                    if (this.selectedMateri.file) formData.append('file_materi', this.selectedMateri.file);

                    try {
                        const response = await fetch(`/api/admin/manajemen-pelatihan/sub-materi/${this.selectedMateri.id}`, {
                            method: 'POST',
                            headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + localStorage.getItem('token') },
                            body: formData
                        });
                        const res = await response.json();
                        if (res.success) {
                            Toast.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Materi berhasil diperbarui!' });
                            this.openEditMateri = false;
                            this.fetchData();
                        } else { Toast.fire({ icon: 'error', title: 'Gagal', text: res.message || 'Gagal memperbarui materi.' }); }
                    } catch (e) { console.error(e); }
                    this.isSubmitting = false;
                },

                async deleteSubMateri(id) {
                    const result = await this.confirmDeleteDialog("Materi ini akan dihapus secara permanen!");
                    if (result.isConfirmed) {
                        try {
                            const response = await fetch(`/api/admin/manajemen-pelatihan/sub-materi/${id}`, {
                                method: 'DELETE',
                                headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + localStorage.getItem('token') }
                            });
                            const res = await response.json();
                            if (res.success) {
                                Toast.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Materi berhasil dihapus.' });
                                this.fetchData();
                            }
                        } catch (e) { console.error(e); }
                    }
                },

                // Post Test Methods
                openTambahKuisModal() {
                    this.formTambahKuis = {
                        judul: '',
                        waktu_pengerjaan: '',
                        ulang_post_test: '',
                        pretest: false,
                        questions: [{ soal: '', options: ['', ''], status_pilihan: 0, jawaban_benar: '' }]
                    };
                    this.openTambahKuis = true;
                },

                addQuestionToTambah() { this.formTambahKuis.questions.push({ soal: '', options: ['', ''], status_pilihan: 0, jawaban_benar: '' }); },
                removeQuestionFromTambah(index) { if (this.formTambahKuis.questions.length > 1) this.formTambahKuis.questions.splice(index, 1); },

                addOptionToQuestion(q) { if (q.options.length < 5) q.options.push(''); },
                removeOptionFromQuestion(q, index) { if (q.options.length > 2) q.options.splice(index, 1); },

                async submitTambahPostTest() {
                    this.isSubmitting = true;
                    try {
                        const response = await fetch(`/api/admin/manajemen-pelatihan/content/${this.materiId}/quiz`, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'Authorization': 'Bearer ' + localStorage.getItem('token')
                            },
                            body: JSON.stringify(this.formTambahKuis)
                        });
                        const res = await response.json();
                        if (res.success) {
                            Toast.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Kuis berhasil dibuat!' });
                            this.openTambahKuis = false;
                            this.fetchData();
                        } else { Toast.fire({ icon: 'error', title: 'Gagal', text: res.message || 'Gagal membuat kuis.' }); }
                    } catch (e) { console.error(e); }
                    this.isSubmitting = false;
                },

                prepareEditKuis(item) {
                    this.selectedKuis = {
                        id: item.post_test_id,
                        judul: item.judul,
                        waktu_pengerjaan: item.waktu_pengerjaan,
                        ulang_post_test: item.ulang_post_test,
                        pretest: !!item.pretest,
                        questions: item.soals.map(s => {
                            let opts = [];
                            if (s.pilihan_1) opts.push(s.pilihan_1);
                            if (s.pilihan_2) opts.push(s.pilihan_2);
                            if (s.pilihan_3) opts.push(s.pilihan_3);
                            if (s.pilihan_4) opts.push(s.pilihan_4);
                            if (s.pilihan_5) opts.push(s.pilihan_5);
                            return {
                                soal: s.soal,
                                options: opts,
                                status_pilihan: s.status_pilihan,
                                jawaban_benar: s.jawaban_benar
                            };
                        })
                    };
                    this.openEditKuis = true;
                },

                async submitEditPostTest() {
                    this.isSubmitting = true;
                    try {
                        const response = await fetch(`/api/admin/manajemen-pelatihan/post-test/${this.selectedKuis.id}`, {
                            method: 'PUT',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'Authorization': 'Bearer ' + localStorage.getItem('token')
                            },
                            body: JSON.stringify(this.selectedKuis)
                        });
                        const res = await response.json();
                        if (res.success) {
                            Toast.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Kuis berhasil diperbarui!' });
                            this.openEditKuis = false;
                            this.fetchData();
                        } else { Toast.fire({ icon: 'error', title: 'Gagal', text: res.message || 'Gagal memperbarui kuis.' }); }
                    } catch (e) { console.error(e); }
                    this.isSubmitting = false;
                },

                async deletePostTest(id) {
                    const result = await this.confirmDeleteDialog("Kuis ini akan dihapus secara permanen!");
                    if (result.isConfirmed) {
                        try {
                            const response = await fetch(`/api/admin/manajemen-pelatihan/post-test/${id}`, {
                                method: 'DELETE',
                                headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + localStorage.getItem('token') }
                            });
                            const res = await response.json();
                            if (res.success) {
                                Toast.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Kuis berhasil dihapus.' });
                                this.fetchData();
                            }
                        } catch (e) { console.error(e); }
                    }
                },

                async confirmDeleteDialog(text) {
                    return await Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: text,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-2xl dark:bg-slate-800 dark:text-white',
                            confirmButton: 'rounded-lg px-6 py-2.5 text-xs font-bold',
                            cancelButton: 'rounded-lg px-6 py-2.5 text-xs font-bold'
                        }
                    });
                },

                async moveItem(index, direction) {
                    const targetIndex = direction === 'up' ? index - 1 : index + 1;
                    if (targetIndex < 0 || targetIndex >= this.contents.length) return;

                    // Swap items in the array
                    const temp = this.contents[index];
                    this.contents[index] = this.contents[targetIndex];
                    this.contents[targetIndex] = temp;

                    // Reassign sort_order based on new positions
                    const items = this.contents.map((item, i) => ({
                        type: item.type,
                        id: item.type === 'materi' ? item.sub_materi_id : item.post_test_id,
                        sort_order: i + 1
                    }));

                    try {
                        const response = await fetch(`/api/admin/manajemen-pelatihan/content/${this.materiId}/reorder`, {
                            method: 'PUT',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'Authorization': 'Bearer ' + localStorage.getItem('token')
                            },
                            body: JSON.stringify({ items })
                        });
                        const res = await response.json();
                        if (res.success) {
                            Toast.fire({ icon: 'success', title: 'Berhasil', text: res.message });
                            this.fetchData();
                        } else {
                            Toast.fire({ icon: 'error', title: 'Gagal', text: res.message || 'Gagal mengubah urutan.' });
                            this.fetchData(); // Revert by refetching
                        }
                    } catch (e) {
                        console.error(e);
                        Toast.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan saat mengubah urutan.' });
                        this.fetchData();
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #E2E8F0;
            border-radius: 10px;
        }

        .dark .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #334155;
        }
    </style>
@endsection