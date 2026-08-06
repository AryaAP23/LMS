@extends('components.layout')
@section('title', 'Laporan & Monitoring')

@section('content')
    <!-- Flatpickr CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <div class="flex h-screen overflow-hidden bg-slate-50 dark:bg-slate-950 transition-colors duration-300" 
         x-data="monitoringData()" x-init="initData(); initFlatpickr()">

        <aside id="sidebar" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-slate-900 border-r dark:border-slate-800 transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0 shrink-0 overflow-y-auto">
            @include('components.nav-superadmin')
        </aside>

        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            x-transition:enter="transition opacity-100 ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:leave="transition opacity-100 ease-in duration-200" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden" x-cloak>
        </div>

        <div class="flex-1 flex flex-col min-w-0 transition-colors duration-300">

            @include('components.header-superadmin', ['title' => 'Laporan & Monitoring'])

            <main class="flex-1 overflow-y-auto p-4 lg:p-8 custom-scrollbar">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                    <div>
                    <h2 class="text-lg lg:text-xl font-bold text-gray-800 dark:text-white transition-colors"
                        x-text="activeTab === 'internal' ? 'Monitoring Pelatihan Karyawan' : (showDetail ? 'Detail Sertifikat: ' + selectedUser : 'Sertifikat Eksternal')">
                    </h2>
                    <p class="text-xs lg:text-sm text-gray-500 dark:text-gray-200 transition-colors leading-relaxed">Pantau kemajuan dan sertifikasi pelatihan seluruh staf rumah sakit secara real-time.</p>
                    </div>

                    @if(auth()->user()->hasRole('admin'))
                        <a href="/kelola-ttd" class="bg-amber-400 hover:bg-amber-500 text-amber-950 px-5 py-2.5 rounded-xl items-center gap-2 text-xs font-bold shadow-sm transition active:scale-95 inline-flex">
                            <i class="fa-solid fa-file-signature text-sm"></i>
                            Kelola Tanda Tangan
                        </a>
                    @endif
                </div>

                <div x-show="activeTab === 'internal'" x-transition:enter="transition ease-out duration-300"
                    class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
                    <div
                        class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-3 lg:gap-4 transition hover:shadow-md">
                        <div
                            class="w-10 h-10 lg:w-12 lg:h-12 bg-blue-600 rounded-lg flex items-center justify-center text-white shadow-lg shrink-0">
                            <i class="fa-solid fa-users text-sm lg:text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <p
                                class="text-[9px] lg:text-[10px] font-bold text-gray-400 dark:text-white uppercase tracking-wider transition-colors truncate">
                                Total Peserta</p>
                            <p class="text-base lg:text-lg font-bold text-gray-800 dark:text-white" x-text="stats.total_peserta"><i class="fa-solid fa-spinner fa-spin text-sm"></i></p>
                        </div>
                    </div>
                    <div
                        class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-3 lg:gap-4 transition hover:shadow-md">
                        <div
                            class="w-10 h-10 lg:w-12 lg:h-12 bg-emerald-500 rounded-lg flex items-center justify-center text-white shadow-lg shrink-0">
                            <i class="fa-solid fa-check-double text-sm lg:text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <p
                                class="text-[9px] lg:text-[10px] font-bold text-gray-400 dark:text-white uppercase tracking-wider transition-colors truncate">
                                Penyelesaian</p>
                            <p class="text-base lg:text-lg font-bold text-gray-800 dark:text-white" x-text="stats.penyelesaian_percent + '%'"><i class="fa-solid fa-spinner fa-spin text-sm"></i></p>
                        </div>
                    </div>
                    <div
                        class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-3 lg:gap-4 transition hover:shadow-md">
                        <div
                            class="w-10 h-10 lg:w-12 lg:h-12 bg-indigo-500 rounded-lg flex items-center justify-center text-white shadow-lg shrink-0">
                            <i class="fa-solid fa-certificate text-sm lg:text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <p
                                class="text-[9px] lg:text-[10px] font-bold text-gray-400 dark:text-white uppercase tracking-wider transition-colors truncate">
                                Sertifikat</p>
                            <p class="text-base lg:text-lg font-bold text-gray-800 dark:text-white" x-text="stats.total_sertifikat"><i class="fa-solid fa-spinner fa-spin text-sm"></i></p>
                        </div>
                    </div>
                    <div
                        class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-3 lg:gap-4 transition hover:shadow-md">
                        <div
                            class="w-10 h-10 lg:w-12 lg:h-12 bg-amber-500 rounded-lg flex items-center justify-center text-white shadow-lg shrink-0">
                            <i class="fa-solid fa-star text-sm lg:text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <p
                                class="text-[9px] lg:text-[10px] font-bold text-gray-400 dark:text-white uppercase tracking-wider transition-colors truncate">
                                Rata-rata Nilai</p>
                            <p class="text-base lg:text-lg font-bold text-gray-800 dark:text-white" x-text="stats.rata_rata_nilai"><i class="fa-solid fa-spinner fa-spin text-sm"></i></p>
                        </div>
                    </div>
                </div>

                <div class="w-full">
                    <div class="flex p-1 bg-gray-100 dark:bg-slate-800 rounded-xl mb-6 border dark:border-slate-700">
                        <button @click="activeTab = 'internal'; showDetail = false"
                            :class="activeTab === 'internal' ? 'bg-emerald-500 text-white shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700'"
                            class="flex-1 py-2.5 text-xs font-bold rounded-lg transition-all duration-300">
                            Sertifikat Internal
                        </button>
                        <button @click="activeTab = 'external'; showDetail = false; filters.status = ''"
                            :class="activeTab === 'external' ? 'bg-emerald-500 text-white shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700'"
                            class="flex-1 py-2.5 text-xs font-bold rounded-lg transition-all duration-300">
                            Sertifikat Eksternal
                        </button>
                    </div>
                </div>

                <div x-show="activeTab === 'external' && showDetail" class="mb-4" x-cloak>
                    <button @click="showDetail = false"
                        class="flex items-center gap-2 text-xs font-bold text-blue-600 hover:text-blue-700 transition">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Sertifikat Eksternal
                    </button>
                </div>

                <div
                    class="bg-white dark:bg-slate-900 p-4 lg:p-6 rounded-xl border border-gray-100 dark:border-slate-800 shadow-sm mb-8 transition-colors">
                    <form @submit.prevent="fetchData(1)"
                        class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 items-end">
                        <div>
                            <label
                                class="text-[11px] font-bold text-gray-500 dark:text-white uppercase mb-2 block tracking-tight">Rentang Waktu</label>
                            <input type="text" id="date_range_picker" x-model="filters.date_range"
                                placeholder="Pilih Tanggal..."
                                class="w-full border-gray-200 dark:border-slate-700 rounded-lg text-xs p-2.5 bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-white focus:outline-none transition-all cursor-pointer" readonly>
                        </div>
                        <div>
                            <label
                                class="text-[11px] font-bold text-gray-500 dark:text-white uppercase mb-2 block tracking-tight">Unit
                                Kerja</label>
                            <select x-model="filters.unit_name"
                                class="w-full border-gray-200 dark:border-slate-700 rounded-lg text-xs p-2.5 bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-white">
                                <option value="">Semua Unit</option>
                                @foreach($unit_kerja as $unit)
                                    <option value="{{ $unit->unit_kerja_id }}">{{ $unit->unit_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div x-show="activeTab === 'internal'">
                            <label
                                class="text-[11px] font-bold text-gray-500 dark:text-white uppercase mb-2 block tracking-tight">Status Pelatihan</label>
                            <select x-model="filters.status"
                                class="w-full border-gray-200 dark:border-slate-700 rounded-lg text-xs p-2.5 bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-white">
                                <option value="">Semua Status</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Progres">Progres</option>
                                <option value="Belum Dimulai">Belum Dimulai</option>
                            </select>
                        </div>
                        <button type="submit"
                            :class="activeTab === 'external' ? 'sm:col-span-2' : ''"
                            class="bg-blue-700 hover:bg-blue-800 text-white py-2.5 rounded-lg text-xs font-bold transition flex items-center justify-center gap-2 active:scale-95 shadow-lg shadow-blue-100 dark:shadow-none">
                            <i class="fa-solid fa-filter text-[10px]"></i>
                            Terapkan Filter
                        </button>
                    </form>
                </div>

                <div
                    class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-gray-100 dark:border-slate-800 p-4 lg:p-8 mb-10 transition-colors duration-300">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                        <h3 class="font-bold text-gray-800 dark:text-white transition-colors"
                            x-text="activeTab === 'internal' ? 'Daftar Laporan Pelatihan' : (showDetail ? 'Daftar Pelatihan Eksternal' : 'Daftar Sertifikat Eksternal')">
                        </h3>
                    </div>

                    <div class="overflow-x-auto border dark:border-slate-800 rounded-lg transition-colors">
                        <table x-show="activeTab === 'internal'" class="w-full text-left text-xs min-w-[900px]">
                            <thead
                                class="bg-gray-50 dark:bg-slate-800/50 text-gray-500 dark:text-white font-bold border-b dark:border-slate-800">
                                <tr>
                                    <th class="py-4 px-6 uppercase tracking-wider">Nama Karyawan</th>
                                    <th class="py-4 px-4 uppercase tracking-wider">Unit Kerja</th>
                                    <th class="py-4 px-4 uppercase tracking-wider">Nama Pelatihan</th>
                                    <th class="py-4 px-4 uppercase tracking-wider text-center">Progres</th>
                                    <th class="py-4 px-4 uppercase tracking-wider text-center">Status</th>
                                    <th class="py-4 px-4 uppercase tracking-wider text-center">Nilai</th>
                                    @if(auth()->check() && auth()->user()->hasRole('admin'))
                                        <th class="py-4 px-4 uppercase tracking-wider text-center">Sertifikat</th>
                                    @endif
                                    <th class="py-4 px-6 uppercase tracking-wider text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody
                                class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-white transition-colors">
                                <template x-if="isLoading">
                                    <tr>
                                        <td colspan="7" class="py-10 text-center">
                                            <i class="fa-solid fa-spinner fa-spin text-3xl text-blue-500 mb-2"></i>
                                            <p class="text-xs text-gray-500">Memuat data...</p>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="!isLoading && reports.length === 0">
                                    <tr>
                                        <td colspan="7" class="py-12 text-center text-gray-400 italic">Data monitoring belum tersedia.</td>
                                    </tr>
                                </template>
                                <template x-if="!isLoading && reports.length > 0">
                                    <template x-for="report in reports" :key="report.progress_id">
                                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-800 transition-colors">
                                            <td class="py-4 px-6">
                                                <div class="flex items-center gap-3">
                                                    <div
                                                        class="w-8 h-8 bg-gray-100 dark:bg-slate-700 rounded-lg flex items-center justify-center font-bold text-gray-400 dark:text-white text-[10px] border border-gray-200 dark:border-slate-600 uppercase" x-text="report.user && report.user.name ? report.user.name.substring(0, 2) : '??'">
                                                    </div>
                                                    <div class="truncate max-w-[150px]">
                                                        <p class="font-bold text-gray-800 dark:text-white truncate" x-text="report.user ? report.user.name : '-'"></p>
                                                        <p class="text-[10px] text-gray-400 dark:text-gray-300 italic" x-text="report.user ? report.user.nik : '-'"></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-gray-500 dark:text-gray-200" x-text="(report.user && report.user.unit_kerjas && report.user.unit_kerjas.length > 0) ? report.user.unit_kerjas.map(u => u.unit_name).join(', ') : '-'"></td>
                                            <td class="py-4 px-4 font-bold text-gray-800 dark:text-white truncate max-w-[200px]" x-text="report.materi ? report.materi.judul : '-'"></td>
                                            <td class="py-4 px-4">
                                                <div class="flex items-center gap-2 justify-center">
                                                    <p class="text-[10px] text-gray-400 dark:text-white w-8 font-bold" x-text="getPercent(report) + '%'"></p>
                                                    <div
                                                        class="w-20 bg-gray-100 dark:bg-slate-800 rounded-full h-1.5 overflow-hidden">
                                                        <div class="bg-blue-600 h-1.5 rounded-full transition-all duration-1000"
                                                            :style="'width: ' + getPercent(report) + '%'"></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-center">
                                                <span
                                                    class="font-bold text-[10px] px-2 py-1 rounded-full border" :class="report.status === 'Selesai' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-blue-50 text-blue-600 border-blue-100'" x-text="report.status">
                                                </span>
                                            </td>
                                            <td class="py-4 px-4 text-center font-bold dark:text-white italic" x-text="report.skor_total !== null ? parseFloat(report.skor_total).toFixed(1) : '-'">
                                            </td>

                                            @if(auth()->check() && auth()->user()->hasRole('admin'))
                                                <td class="py-4 px-4 text-center font-bold dark:text-white italic">
                                                    <template x-if="report.sertifikat_status">
                                                        <span
                                                            class="text-[9px] px-2 py-1 rounded-full border font-bold"
                                                            :class="{
                                                                'bg-emerald-50 text-emerald-600 border-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-400 dark:border-emerald-800': report.sertifikat_status === 'Disetujui',
                                                                'bg-amber-50 text-amber-600 border-amber-100 dark:bg-amber-900/30 dark:text-amber-400 dark:border-amber-800': report.sertifikat_status === 'Belum Disetujui' || report.sertifikat_status === 'Menunggu',
                                                                'bg-red-50 text-red-600 border-red-100 dark:bg-red-900/30 dark:text-red-400 dark:border-red-800': report.sertifikat_status === 'Tidak Disetujui' || report.sertifikat_status === 'Ditolak'
                                                            }"
                                                            x-text="report.sertifikat_status === 'Ditolak' ? 'Tidak Disetujui' : report.sertifikat_status">
                                                        </span>
                                                    </template>

                                                    <template x-if="!report.sertifikat_status">
                                                        <span class="text-gray-300 italic text-[9px]">
                                                            Belum Disetujui
                                                        </span>
                                                    </template>
                                                </td>
                                            @endif

                                            <td class="py-4 px-6 text-center">
                                                <template x-if="report.status === 'Selesai'">
                                                    <div>
                                                        <template x-if="report.sertifikat_status !== 'Tidak Disetujui' && report.sertifikat_status !== 'Ditolak'">
                                                            <button @click="viewUserSertifikat(report)" class="text-blue-600 hover:text-blue-800 transition">
                                                                <i class="fa-solid fa-eye"></i>
                                                            </button>
                                                        </template>
                                                        @if(auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasRole('super_admin')))
                                                            <a :href="`verifikasi-pelatihan/${report.user_id}/${report.materi_id}`" class="hover:text-emerald-600 transition"><i class="fa-solid fa-file-circle-check"></i></a>
                                                        @endif
                                                    </div>
                                                </template>
                                                <template x-if="report.status !== 'Selesai'">
                                                    <span class="text-gray-300 italic text-[9px]">Belum Lulus</span>
                                                </template>
                                            </td>
                                        </tr>
                                    </template>
                                </template>
                            </tbody>
                        </table>

                        {{-- Tabel Sertifikat Eksternal --}}
                        <table x-show="activeTab === 'external' && !showDetail" x-cloak
                            class="w-full text-left text-xs min-w-[700px]">
                            <thead
                                class="bg-gray-50 dark:bg-slate-800/50 text-gray-500 dark:text-white font-bold border-b dark:border-slate-800">
                                <tr>
                                    <th class="py-4 px-6 uppercase tracking-wider">Nama Karyawan</th>
                                    <th class="py-4 px-4 uppercase tracking-wider">Unit Kerja</th>
                                    <th class="py-4 px-4 uppercase tracking-wider text-center">Jumlah Sertifikat</th>
                                    @if(auth()->check() && auth()->user()->hasRole('admin'))
                                        <th class="py-4 px-4 uppercase tracking-wider text-center">Belum Disetujui</th>
                                    @endif
                                    <th class="py-4 px-6 uppercase tracking-wider text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody
                                class="divide-y divide-gray-100 dark:divide-slate-800 text-gray-700 dark:text-white transition-colors">
                                <template x-if="isLoadingEksternal">
                                    <tr>
                                        <td colspan="{{ auth()->check() && auth()->user()->hasRole('admin') ? 5 : 4 }}" class="py-10 text-center">
                                            <i class="fa-solid fa-spinner fa-spin text-3xl text-blue-500 mb-2"></i>
                                            <p class="text-xs text-gray-500">Memuat data...</p>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="!isLoadingEksternal && eksternalReports.length === 0">
                                    <tr>
                                        <td colspan="{{ auth()->check() && auth()->user()->hasRole('admin') ? 5 : 4 }}" class="py-12 text-center text-gray-400 italic">Belum ada data sertifikat eksternal.</td>
                                    </tr>
                                </template>
                                <template x-if="!isLoadingEksternal && eksternalReports.length > 0">
                                    <template x-for="item in eksternalReports" :key="item.user_id">
                                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-800 transition-colors">
                                            <td class="py-4 px-6">
                                                <div class="flex items-center gap-3">
                                                    <div
                                                        class="w-8 h-8 bg-gray-100 dark:bg-slate-700 rounded-lg flex items-center justify-center font-bold text-gray-400 dark:text-white text-[10px] border border-gray-200 dark:border-slate-600 uppercase" x-text="item.name ? item.name.substring(0, 2) : '??'">
                                                    </div>
                                                    <div class="truncate max-w-[150px]">
                                                        <p class="font-bold text-gray-800 dark:text-white truncate" x-text="item.name || '-'"></p>
                                                        <p class="text-[10px] text-gray-400 dark:text-gray-300 italic" x-text="item.nip || '-'"></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-gray-500 dark:text-gray-200" x-text="(item.unit_kerjas && item.unit_kerjas.length > 0) ? item.unit_kerjas.map(u => u.unit_name).join(', ') : '-'"></td>
                                            <td class="py-4 px-4 text-center">
                                                <span class="inline-flex items-center gap-1 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-[10px] font-bold px-2.5 py-1 rounded-full border border-indigo-100 dark:border-indigo-800">
                                                    <span x-text="item.jumlah_sertifikat"></span>
                                                    <i class="fa-solid text-[8px]">Sertifikat</i>
                                                </span>
                                            </td>
                                            @if(auth()->check() && auth()->user()->hasRole('admin'))
                                                <td class="py-4 px-4 text-center">
                                                    <span class="inline-flex items-center gap-1 bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 text-[10px] font-bold px-2.5 py-1 rounded-full border border-amber-100 dark:border-amber-800">
                                                        <span x-text="item.jumlah_belum_disetujui || 0"></span>
                                                    </span>
                                                </td>
                                            @endif
                                            <td class="py-4 px-6 text-center">
                                                <a :href="'/sertifikat-eksternal/' + item.user_id" class="text-blue-600 hover:text-blue-800 transition" title="Lihat Detail">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    </template>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination Internal --}}
                    <div x-show="activeTab === 'internal'" class="mt-8 flex justify-center gap-2">
                        <template x-if="pagination.links">
                            <div class="flex flex-wrap items-center justify-center gap-1">
                                <template x-for="(link, index) in pagination.links" :key="index">
                                    <button @click="if(link.url) fetchData(new URL(link.url).searchParams.get('page'))"
                                        x-html="link.label"
                                        :disabled="!link.url || link.active"
                                        :class="[
                                            'px-3 py-1.5 text-[10px] sm:text-xs font-medium rounded-md transition-colors',
                                            link.active ? 'bg-blue-600 text-white shadow-md' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-slate-700 hover:bg-gray-50 dark:hover:bg-slate-700',
                                            !link.url ? 'opacity-50 cursor-not-allowed' : ''
                                        ]"></button>
                                </template>
                            </div>
                        </template>
                    </div>

                    {{-- Pagination Eksternal --}}
                    <div x-show="activeTab === 'external' && !showDetail" class="mt-8 flex justify-center gap-2">
                        <template x-if="eksternalPagination.links">
                            <div class="flex flex-wrap items-center justify-center gap-1">
                                <template x-for="(link, index) in eksternalPagination.links" :key="'ext-'+index">
                                    <button @click="if(link.url) fetchSertifikatEksternal(new URL(link.url).searchParams.get('page'))"
                                        x-html="link.label"
                                        :disabled="!link.url || link.active"
                                        :class="[
                                            'px-3 py-1.5 text-[10px] sm:text-xs font-medium rounded-md transition-colors',
                                            link.active ? 'bg-blue-600 text-white shadow-md' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-slate-700 hover:bg-gray-50 dark:hover:bg-slate-700',
                                            !link.url ? 'opacity-50 cursor-not-allowed' : ''
                                        ]"></button>
                                </template>
                            </div>
                        </template>
                    </div>

                    <div class="flex flex-col xl:flex-row justify-between items-center mt-8 gap-6 transition-colors">
                        <p class="text-[10px] text-gray-400 dark:text-white font-medium italic order-3 xl:order-1">Sistem
                            Laporan Otomatis Citra Husada</p>
                        <div class="flex flex-col sm:flex-row items-center gap-4 order-1 xl:order-2 w-full sm:w-auto">
                            <div class="flex gap-2 w-full sm:w-auto transition-colors">
                                <a :href="'{{ route('laporan.monitoring.excel') }}' + getQueryString()" onclick="showExportNotification && typeof showExportNotification === 'function' ? showExportNotification() : null"
                                    class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-4 py-2 border-2 border-blue-600 text-blue-600 rounded-lg text-[10px] lg:text-[11px] font-bold active:scale-95 transition-all">
                                    <i class="fa-solid fa-file-excel"></i> Export Excel
                                </a>
                                <a :href="'{{ route('laporan.monitoring.pdf') }}' + getQueryString()" onclick="showExportNotification && typeof showExportNotification === 'function' ? showExportNotification() : null"
                                    class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-4 py-2 border-2 border-red-500 text-red-500 rounded-lg text-[10px] lg:text-[11px] font-bold active:scale-95 transition-all">
                                    <i class="fa-solid fa-file-pdf"></i> Export PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        {{-- Modal Pop-Up Sertifikat --}}
        <div x-show="openSertifikat" class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-data="{ currentSlide: 'full' }" x-effect="if(!openSertifikat) { currentSlide = 'full'; sertifikatPdfUrl = null; activeReport = null; }" x-cloak>
            <div x-show="openSertifikat" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="openSertifikat = false"></div>
            <div x-show="openSertifikat" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative bg-white dark:bg-slate-900 w-full max-w-4xl max-h-[90vh] flex flex-col rounded-2xl shadow-2xl overflow-hidden border dark:border-slate-800 transition-all duration-300">
                <div class="flex items-center justify-between px-6 py-4 border-b dark:border-slate-800 shrink-0">
                    <h3 class="text-base font-bold text-slate-800 dark:text-white">Pratinjau Sertifikat</h3>
                    <div class="flex items-center gap-3">
                        <template x-if="!sertifikatLoading && activeReport">
                            <a :href="`/sertifikat/print/${activeReport.user_id}/${activeReport.materi_id}?type=full&print=true`" target="_blank" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-xs font-bold rounded-lg shadow-sm transition flex items-center gap-2">
                                <i class="fa-solid fa-file-pdf"></i> Print PDF
                            </a>
                        </template>
                        <button @click="openSertifikat = false"
                            class="text-slate-400 hover:text-slate-600 dark:hover:text-white transition"><i
                                class="fa-solid fa-xmark text-xl"></i></button>
                    </div>
                </div>
                <div class="p-6 overflow-y-auto custom-scrollbar flex-1 bg-slate-50 dark:bg-slate-950/50">
                    <div x-show="sertifikatLoading" class="flex flex-col items-center justify-center py-20">
                        <i class="fa-solid fa-circle-notch fa-spin text-4xl text-blue-500 mb-4"></i>
                        <p class="text-sm text-gray-500 dark:text-gray-400 font-bold">Membuat sertifikat...</p>
                    </div>
                    
                    <div x-show="!sertifikatLoading" class="w-full">
                        <!-- PDF Viewer if sertifikatPdfUrl is set -->
                        <template x-if="sertifikatPdfUrl">
                            <div class="w-full h-[65vh] rounded-xl overflow-hidden border dark:border-slate-800 bg-white dark:bg-slate-900">
                                <iframe :src="sertifikatPdfUrl" class="w-full h-full" frameborder="0"></iframe>
                            </div>
                        </template>

                        <!-- Slider view if it's dynamic generation -->
                        <template x-if="!sertifikatPdfUrl">
                            <div class="relative max-w-4xl mx-auto group">
                                <!-- Slide Container -->
                                <div class="relative overflow-hidden w-full">
                                    <!-- Slide Full (Keduanya) -->
                                    <div x-show="currentSlide === 'full'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="w-full flex flex-col gap-6">
                                        <div class="flex items-center justify-between mb-1">
                                            <h4 class="text-xs font-bold text-gray-600 dark:text-gray-400 uppercase">Tampilan Penuh (Full)</h4>
                                        </div>
                                        <iframe :srcdoc="sertifikatDepanUrl" class="w-full h-[600px] rounded-lg shadow-lg border border-gray-200 dark:border-slate-700 bg-white" title="Sertifikat Depan" frameborder="0"></iframe>
                                        <iframe :srcdoc="sertifikatBelakangUrl" class="w-full h-[600px] rounded-lg shadow-lg border border-gray-200 dark:border-slate-700 bg-white" title="Sertifikat Belakang" frameborder="0"></iframe>
                                    </div>

                                    <!-- Slide Bagian Depan -->
                                    <div x-show="currentSlide === 'depan'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-8" x-transition:enter-end="opacity-100 transform translate-x-0" class="w-full" x-cloak>
                                        <div class="flex items-center justify-between mb-3">
                                            <h4 class="text-xs font-bold text-gray-600 dark:text-gray-400 uppercase">Bagian Depan</h4>
                                        </div>
                                        <iframe :srcdoc="sertifikatDepanUrl" class="w-full h-[600px] rounded-lg shadow-lg border border-gray-200 dark:border-slate-700 bg-white" title="Sertifikat Depan" frameborder="0"></iframe>
                                    </div>
                                    
                                    <!-- Slide Bagian Belakang -->
                                    <div x-show="currentSlide === 'belakang'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-x-8" x-transition:enter-end="opacity-100 transform translate-x-0" class="w-full" x-cloak>
                                        <div class="flex items-center justify-between mb-3">
                                            <h4 class="text-xs font-bold text-gray-600 dark:text-gray-400 uppercase">Bagian Belakang</h4>
                                        </div>
                                        <iframe :srcdoc="sertifikatBelakangUrl" class="w-full h-[600px] rounded-lg shadow-lg border border-gray-200 dark:border-slate-700 bg-white" title="Sertifikat Belakang" frameborder="0"></iframe>
                                    </div>
                                </div>

                                <!-- Indicator dots under the slide -->
                                <div class="flex justify-center gap-2 mt-6">
                                    <button type="button" @click="currentSlide = 'full'" :class="currentSlide === 'full' ? 'bg-blue-600 px-4' : 'bg-gray-300 dark:bg-slate-700 px-2'" class="h-2 rounded-full transition-all duration-300 text-[10px] font-bold text-white flex items-center justify-center overflow-hidden"><span x-show="currentSlide === 'full'">Full</span></button>
                                    <button type="button" @click="currentSlide = 'depan'" :class="currentSlide === 'depan' ? 'bg-blue-600 px-4' : 'bg-gray-300 dark:bg-slate-700 px-2'" class="h-2 rounded-full transition-all duration-300 text-[10px] font-bold text-white flex items-center justify-center overflow-hidden"><span x-show="currentSlide === 'depan'">Depan</span></button>
                                    <button type="button" @click="currentSlide = 'belakang'" :class="currentSlide === 'belakang' ? 'bg-blue-600 px-4' : 'bg-gray-300 dark:bg-slate-700 px-2'" class="h-2 rounded-full transition-all duration-300 text-[10px] font-bold text-white flex items-center justify-center overflow-hidden"><span x-show="currentSlide === 'belakang'">Belakang</span></button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
            height: 4px;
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

        [x-cloak] {
            display: none !important;
        }

        .certificate-scaler-wrapper {
            min-height: 250px;
        }

        @media (max-width: 850px) {
            .certificate-content {
                transform: scale(0.8);
                transform-origin: center center;
            }
        }

        @media (max-width: 640px) {
            .certificate-content {
                transform: scale(0.55);
            }

            .certificate-scaler-wrapper {
                height: 320px;
            }
        }

        @media (max-width: 480px) {
            .certificate-content {
                transform: scale(0.42);
            }

            .certificate-scaler-wrapper {
                height: 250px;
            }
        }
    </style>

    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('monitoringData', () => ({
            sidebarOpen: false, 
            darkMode: localStorage.getItem('theme') === 'dark', 
            openSertifikat: false,
            activeTab: 'internal',
            showDetail: false,
            selectedUser: '',
            selectedCourse: '',
            selectedDate: '',
            selectedCertId: '',
            isLoading: true,
            sertifikatDepanUrl: null,
            sertifikatBelakangUrl: null,
            sertifikatPdfUrl: null,
            sertifikatLoading: false,
            stats: {
                total_peserta: 0,
                penyelesaian_percent: 0,
                total_sertifikat: 0,
                rata_rata_nilai: 0
            },
            reports: [],
            pagination: {},
            eksternalReports: [],
            eksternalPagination: {},
            isLoadingEksternal: false,
            filters: {
                date_range: (function() {
                    const start = new URLSearchParams(window.location.search).get('start_date');
                    const end = new URLSearchParams(window.location.search).get('end_date');
                    return (start && end) ? `${start} to ${end}` : '';
                })(),
                unit_name: new URLSearchParams(window.location.search).get('unit_name') || '',
                status: new URLSearchParams(window.location.search).get('status') || ''
            },

            async initData() {
                await this.fetchData();
                await this.fetchSertifikatEksternal();
            },

            initFlatpickr() {
                flatpickr("#date_range_picker", {
                    mode: 'range',
                    dateFormat: 'Y-m-d',
                    defaultDate: this.filters.date_range || null,
                    onChange: (selectedDates, dateStr) => {
                        this.filters.date_range = dateStr;
                    }
                });
            },

            async fetchData(page = 1) {
                if (this.activeTab === 'external') {
                    return this.fetchSertifikatEksternal(page);
                }
                this.isLoading = true;
                try {
                    const url = new URL('/api/admin/laporan-monitoring/data', window.location.origin);
                    url.searchParams.append('page', page);
                    if (this.filters.date_range) {
                        const dates = this.filters.date_range.split(' to ');
                        if (dates.length === 2) {
                            url.searchParams.append('start_date', dates[0]);
                            url.searchParams.append('end_date', dates[1]);
                        } else if (dates.length === 1 && dates[0]) {
                            url.searchParams.append('start_date', dates[0]);
                            url.searchParams.append('end_date', dates[0]);
                        }
                    }
                    if (this.filters.unit_name) url.searchParams.append('unit_name', this.filters.unit_name);
                    if (this.filters.status) url.searchParams.append('status', this.filters.status);

                    const params = new URLSearchParams(url.search);
                    params.delete('page');
                    window.history.replaceState({}, '', `${window.location.pathname}?${params}`);

                    const response = await fetch(url.toString(), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await response.json();
                    
                    this.stats = data.stats;
                    this.reports = data.reports.data;
                    this.pagination = {
                        current_page: data.reports.current_page,
                        last_page: data.reports.last_page,
                        links: data.reports.links
                    };
                } catch (error) {
                    console.error(error);
                } finally {
                    this.isLoading = false;
                }
            },

            async fetchSertifikatEksternal(page = 1) {
                this.isLoadingEksternal = true;
                try {
                    const url = new URL('/api/admin/laporan-monitoring/sertifikat-eksternal', window.location.origin);
                    url.searchParams.append('page', page);
                    if (this.filters.date_range) {
                        const dates = this.filters.date_range.split(' to ');
                        if (dates.length === 2) {
                            url.searchParams.append('start_date', dates[0]);
                            url.searchParams.append('end_date', dates[1]);
                        } else if (dates.length === 1 && dates[0]) {
                            url.searchParams.append('start_date', dates[0]);
                            url.searchParams.append('end_date', dates[0]);
                        }
                    }
                    if (this.filters.unit_name) url.searchParams.append('unit_name', this.filters.unit_name);

                    const response = await fetch(url.toString(), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const result = await response.json();
                    
                    this.eksternalReports = result.data.data;
                    this.eksternalPagination = {
                        current_page: result.data.current_page,
                        last_page: result.data.last_page,
                        links: result.data.links
                    };
                } catch (error) {
                    console.error('Error fetching sertifikat eksternal:', error);
                } finally {
                    this.isLoadingEksternal = false;
                }
            },

            getPercent(report) {
                if (!report.materi) return 0;
                const totalSteps = (report.materi.sub_materis_count || 0) + (report.materi.post_tests_count || 0);
                if (totalSteps > 0) return Math.round((report.urutan_selesai / totalSteps) * 100);
                return 0;
            },

            formatDate(dateStr) {
                if (!dateStr) return '-';
                return new Date(dateStr).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            },

            getQueryString() {
                const params = new URLSearchParams();
                if (this.filters.date_range) {
                    const dates = this.filters.date_range.split(' to ');
                    if (dates.length === 2) {
                        params.append('start_date', dates[0]);
                        params.append('end_date', dates[1]);
                    } else if (dates.length === 1 && dates[0]) {
                        params.append('start_date', dates[0]);
                        params.append('end_date', dates[0]);
                    }
                }
                if (this.filters.unit_name) params.append('unit_name', this.filters.unit_name);
                if (this.filters.status) params.append('status', this.filters.status);
                const str = params.toString();
                return str ? '?' + str : '';
            },

            async viewUserSertifikat(report) {
                this.openSertifikat = true;
                this.sertifikatPdfUrl = null;
                this.activeReport = report;

                if (report.sertifikat_status === 'Disetujui' && report.sertifikat_image_path) {
                    this.sertifikatLoading = false;
                    this.sertifikatPdfUrl = '{{ Storage::url("") }}' + report.sertifikat_image_path;
                    return;
                }

                this.sertifikatLoading = true;
                this.sertifikatDepanUrl = null;
                this.sertifikatBelakangUrl = null;
                const userId = report.user_id;
                const materiId = report.materi_id;

                try {
                    const token = localStorage.getItem('access_token') || '';
                    const headers = { 
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    };
                    if (token) headers['Authorization'] = `Bearer ${token}`;

                    // Fetch Depan
                    const resDepan = await fetch(`/api/admin/sertifikat/generate/${userId}/${materiId}?type=depan`, { headers });
                    if(resDepan.ok) {
                        const htmlDepan = await resDepan.text();
                        this.sertifikatDepanUrl = htmlDepan;
                    }

                    // Fetch Belakang
                    const resBelakang = await fetch(`/api/admin/sertifikat/generate/${userId}/${materiId}?type=belakang`, { headers });
                    if(resBelakang.ok) {
                        const htmlBelakang = await resBelakang.text();
                        this.sertifikatBelakangUrl = htmlBelakang;
                    }
                } catch(e) {
                    console.error('Error fetching certificate:', e);
                } finally {
                    this.sertifikatLoading = false;
                }
            }
        }));
    });
    </script>
@endsection