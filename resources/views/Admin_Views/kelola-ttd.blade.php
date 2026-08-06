@extends('components.layout')
@section('title', 'Kelola Tanda Tangan')

@section('content')
    <div class="flex h-screen overflow-hidden bg-slate-50 dark:bg-slate-950 transition-colors duration-300"
        x-data="kelolaTtdData()">

        {{-- Sidebar --}}
        <aside id="sidebar" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-slate-900 border-r dark:border-slate-800 transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0 flex-shrink-0 overflow-y-auto">
            @include('components.nav-superadmin', ['hideSideMenu' => true])
        </aside>

        {{-- Overlay Mobile --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden" x-cloak></div>

        <div class="flex-1 flex flex-col min-w-0 transition-colors duration-300">
            {{-- Header --}}
            @include('components.header-superadmin', ['title' => 'Laporan & Monitoring'])

            <main class="flex-1 overflow-y-auto p-4 lg:p-8 custom-scrollbar relative">
                {{-- Loading Overlay --}}
                <div x-show="isLoading"
                    class="absolute inset-0 z-50 bg-white/70 dark:bg-slate-900/70 backdrop-blur-sm flex items-center justify-center"
                    x-cloak>
                    <i class="fa-solid fa-circle-notch fa-spin text-3xl text-blue-500"></i>
                </div>

                {{-- Breadcrumb --}}
                <nav class="mb-6 text-[14px] font-medium">
                    <ol class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                        <li>
                            <a href="/laporan-monitoring"
                                class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                                Laporan & Monitoring
                            </a>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-gray-300 dark:text-gray-600"> > </span>
                            <span class="text-gray-800 dark:text-white font-semibold">Kelola Tanda Tangan</span>
                        </li>
                    </ol>
                </nav>

                <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start">

                    {{-- Kolom Kiri: Form Informasi Direktur --}}
                    <div
                        class="xl:col-span-4 bg-white dark:bg-slate-900 rounded-xl border border-gray-100 dark:border-slate-800 shadow-sm p-6 lg:p-8">
                        <div class="mb-8">
                            <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-tight">Informasi
                                Direktur</h3>
                            <p class="text-[10px] text-gray-400 mt-1">Detail ini akan dicetak di bagian bawah sertifikat.
                            </p>
                        </div>

                        <div class="space-y-6">
                            {{-- Upload Tanda Tangan --}}
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase">File Tanda
                                    Tangan</label>

                                <template x-if="!form.ttd_preview">
                                    <div
                                        class="relative border-2 border-dashed border-gray-200 dark:border-slate-700 rounded-xl p-8 flex flex-col items-center justify-center bg-gray-50/50 dark:bg-slate-800/30 group hover:border-blue-400 transition-colors cursor-pointer">
                                        <div
                                            class="w-12 h-12 bg-white dark:bg-slate-900 rounded-full shadow-sm flex items-center justify-center mb-3">
                                            <i
                                                class="fa-solid fa-upload text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                                        </div>
                                        <p class="text-[11px] font-bold text-gray-600 dark:text-white">Unggah</p>
                                        <input type="file" id="file_ttd" @change="handleFileChange"
                                            accept="image/png, image/jpeg, image/jpg"
                                            class="absolute inset-0 opacity-0 cursor-pointer">
                                    </div>
                                </template>

                                <template x-if="form.ttd_preview">
                                    <div
                                        class="relative border border-gray-200 dark:border-slate-700 rounded-xl p-4 flex flex-col items-center justify-center bg-white dark:bg-slate-800">
                                        <img :src="form.ttd_preview" alt="Preview Tanda Tangan"
                                            class="max-h-32 object-contain mb-3">
                                    </div>
                                </template>

                                <div class="flex justify-center" x-show="form.ttd_preview">
                                    <button @click="removeTtd" type="button"
                                        class="text-[10px] font-bold text-red-500 hover:text-red-600 transition flex items-center gap-1 mt-2">
                                        <i class="fa-solid fa-trash-can"></i> Ganti Tanda Tangan
                                    </button>
                                </div>
                            </div>

                            {{-- Input Nama --}}
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase">Nama
                                    Lengkap</label>
                                <input type="text" x-model="form.nama" required
                                    class="w-full bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-lg px-3 py-2 text-xs text-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all">
                            </div>

                            {{-- Input Jabatan --}}
                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase">Jabatan</label>
                                <input type="text" x-model="form.jabatan" required
                                    class="w-full bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-lg px-3 py-2 text-xs text-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all">
                            </div>

                            {{-- Input NIP --}}
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase">NIP</label>
                                <input type="text" x-model="form.nip" required
                                    class="w-full bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-lg px-3 py-2 text-xs text-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all">
                            </div>

                        </div>
                    </div>

                    {{-- Kolom Kanan: Logo Sertifikat --}}
                    <div
                        class="xl:col-span-8 bg-white dark:bg-slate-900 rounded-xl border border-gray-100 dark:border-slate-800 shadow-sm p-6 lg:p-10 min-h-[600px]">
                        <div class="mb-10">
                            <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-widest">
                                Logo Sertifikat
                            </h3>
                            <p class="text-[10px] text-gray-400 mt-1">Kelola logo yang akan digunakan pada desain sertifikat
                                HTML/CSS.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            {{-- Logo Atas Kiri --}}
                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase text-center block mb-3">Logo
                                    Atas Kiri</label>

                                <template x-if="!form.logo_atas_kiri_preview">
                                    <div
                                        class="relative border-2 border-dashed border-gray-200 dark:border-slate-700 rounded-xl p-6 flex flex-col items-center justify-center bg-gray-50/50 dark:bg-slate-800/30 group hover:border-blue-400 transition-colors cursor-pointer min-h-[160px]">
                                        <div
                                            class="w-10 h-10 bg-white dark:bg-slate-900 rounded-full shadow-sm flex items-center justify-center mb-2">
                                            <i
                                                class="fa-solid fa-upload text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                                        </div>
                                        <p class="text-[10px] font-bold text-gray-600 dark:text-white">Unggah Gambar</p>
                                        <input type="file" id="file_logo_atas_kiri"
                                            @change="handleLogoChange($event, 'logo_atas_kiri')"
                                            accept="image/png, image/jpeg, image/jpg"
                                            class="absolute inset-0 opacity-0 cursor-pointer">
                                    </div>
                                </template>

                                <template x-if="form.logo_atas_kiri_preview">
                                    <div
                                        class="relative border border-gray-200 dark:border-slate-700 rounded-xl p-4 flex flex-col items-center justify-center bg-white dark:bg-slate-800 min-h-[160px]">
                                        <img :src="form.logo_atas_kiri_preview" alt="Preview Logo Atas Kiri"
                                            class="max-h-24 object-contain mb-3">
                                    </div>
                                </template>

                                <div class="flex justify-center" x-show="form.logo_atas_kiri_preview">
                                    <button @click="removeLogo('logo_atas_kiri')" type="button"
                                        class="text-[10px] font-bold text-red-500 hover:text-red-600 transition flex items-center gap-1 mt-2">
                                        <i class="fa-solid fa-trash-can"></i> Ganti Logo
                                    </button>
                                </div>
                            </div>

                            {{-- Logo Atas Kanan --}}
                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase text-center block mb-3">Logo
                                    Atas Kanan</label>

                                <template x-if="!form.logo_atas_kanan_preview">
                                    <div
                                        class="relative border-2 border-dashed border-gray-200 dark:border-slate-700 rounded-xl p-6 flex flex-col items-center justify-center bg-gray-50/50 dark:bg-slate-800/30 group hover:border-blue-400 transition-colors cursor-pointer min-h-[160px]">
                                        <div
                                            class="w-10 h-10 bg-white dark:bg-slate-900 rounded-full shadow-sm flex items-center justify-center mb-2">
                                            <i
                                                class="fa-solid fa-upload text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                                        </div>
                                        <p class="text-[10px] font-bold text-gray-600 dark:text-white">Unggah Gambar</p>
                                        <input type="file" id="file_logo_atas_kanan"
                                            @change="handleLogoChange($event, 'logo_atas_kanan')"
                                            accept="image/png, image/jpeg, image/jpg"
                                            class="absolute inset-0 opacity-0 cursor-pointer">
                                    </div>
                                </template>

                                <template x-if="form.logo_atas_kanan_preview">
                                    <div
                                        class="relative border border-gray-200 dark:border-slate-700 rounded-xl p-4 flex flex-col items-center justify-center bg-white dark:bg-slate-800 min-h-[160px]">
                                        <img :src="form.logo_atas_kanan_preview" alt="Preview Logo Atas Kanan"
                                            class="max-h-24 object-contain mb-3">
                                    </div>
                                </template>

                                <div class="flex justify-center" x-show="form.logo_atas_kanan_preview">
                                    <button @click="removeLogo('logo_atas_kanan')" type="button"
                                        class="text-[10px] font-bold text-red-500 hover:text-red-600 transition flex items-center gap-1 mt-2">
                                        <i class="fa-solid fa-trash-can"></i> Ganti Logo
                                    </button>
                                </div>
                            </div>

                            {{-- Logo Background --}}
                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase text-center block mb-3">Logo
                                    Background</label>

                                <template x-if="!form.logo_background_preview">
                                    <div
                                        class="relative border-2 border-dashed border-gray-200 dark:border-slate-700 rounded-xl p-6 flex flex-col items-center justify-center bg-gray-50/50 dark:bg-slate-800/30 group hover:border-blue-400 transition-colors cursor-pointer min-h-[160px]">
                                        <div
                                            class="w-10 h-10 bg-white dark:bg-slate-900 rounded-full shadow-sm flex items-center justify-center mb-2">
                                            <i
                                                class="fa-solid fa-upload text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                                        </div>
                                        <p class="text-[10px] font-bold text-gray-600 dark:text-white">Unggah Gambar</p>
                                        <input type="file" id="file_logo_background"
                                            @change="handleLogoChange($event, 'logo_background')"
                                            accept="image/png, image/jpeg, image/jpg"
                                            class="absolute inset-0 opacity-0 cursor-pointer">
                                    </div>
                                </template>

                                <template x-if="form.logo_background_preview">
                                    <div
                                        class="relative border border-gray-200 dark:border-slate-700 rounded-xl p-4 flex flex-col items-center justify-center bg-white dark:bg-slate-800 min-h-[160px]">
                                        <img :src="form.logo_background_preview" alt="Preview Logo Background"
                                            class="max-h-24 object-contain mb-3">
                                    </div>
                                </template>

                                <div class="flex justify-center" x-show="form.logo_background_preview">
                                    <button @click="removeLogo('logo_background')" type="button"
                                        class="text-[10px] font-bold text-red-500 hover:text-red-600 transition flex items-center gap-1 mt-2">
                                        <i class="fa-solid fa-trash-can"></i> Ganti Logo
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="mt-6 bg-white dark:bg-slate-900 rounded-xl border border-gray-100 dark:border-slate-800 shadow-sm p-4 flex justify-end gap-3">
                    <a href="{{ route('kelola-ttd.preview') }}" target="_blank"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white py-2.5 px-6 rounded-lg text-xs font-bold shadow-lg shadow-emerald-100 dark:shadow-none transition-all active:scale-95 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-eye"></i> Preview Sertifikat
                    </a>
                    <button @click="submitForm" :disabled="isSaving"
                        class="bg-blue-600 hover:bg-blue-700 text-white py-2.5 px-8 rounded-lg text-xs font-bold shadow-lg shadow-blue-100 dark:shadow-none transition-all active:scale-95 disabled:opacity-50 flex items-center justify-center gap-2">
                        <i x-show="isSaving" class="fa-solid fa-spinner fa-spin"></i>
                        <span x-text="isSaving ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
                    </button>
                </div>
            </main>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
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
    </style>

    <script>
        function kelolaTtdData() {
            return {
                sidebarOpen: false,
                darkMode: localStorage.getItem('theme') === 'dark',
                form: {
                    nama: '',
                    jabatan: '',
                    nip: '',
                    file_ttd: null,
                    ttd_preview: null,
                    file_logo_atas_kiri: null,
                    logo_atas_kiri_preview: null,
                    file_logo_atas_kanan: null,
                    logo_atas_kanan_preview: null,
                    file_logo_background: null,
                    logo_background_preview: null
                },
                isLoading: false,
                isSaving: false,

                async init() {
                    await this.fetchData();
                },

                async fetchData() {
                    this.isLoading = true;
                    try {
                        const token = localStorage.getItem('access_token');
                        const response = await fetch('/api/admin/sertifikat/direktur', {
                            headers: {
                                'Authorization': `Bearer ${token}`,
                                'Accept': 'application/json'
                            }
                        });
                        const res = await response.json();
                        if (res.success && res.data) {
                            this.form.nama = res.data.nama || '';
                            this.form.jabatan = res.data.jabatan || '';
                            this.form.nip = res.data.nip || '';
                            if (res.data.ttd_path) {
                                this.form.ttd_preview = res.data.ttd_url || ('{{ Storage::disk('public')->url('') }}' + res.data.ttd_path);
                            }
                            if (res.data.logo_atas_kiri_path) {
                                this.form.logo_atas_kiri_preview = res.data.logo_atas_kiri_url || ('{{ Storage::disk('public')->url('') }}' + res.data.logo_atas_kiri_path);
                            }
                            if (res.data.logo_atas_kanan_path) {
                                this.form.logo_atas_kanan_preview = res.data.logo_atas_kanan_url || ('{{ Storage::disk('public')->url('') }}' + res.data.logo_atas_kanan_path);
                            }
                            if (res.data.logo_background_path) {
                                this.form.logo_background_preview = res.data.logo_background_url || ('{{ Storage::disk('public')->url('') }}' + res.data.logo_background_path);
                            }
                        }
                    } catch (e) {
                        console.error('Error fetching data:', e);
                    } finally {
                        this.isLoading = false;
                    }
                },

                handleFileChange(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.form.file_ttd = file;
                    this.form.ttd_preview = URL.createObjectURL(file);
                },

                removeTtd() {
                    this.form.file_ttd = null;
                    this.form.ttd_preview = null;
                    // Need to reset the input element so the same file can be selected again
                    setTimeout(() => {
                        const fileInput = document.getElementById('file_ttd');
                        if (fileInput) fileInput.value = '';
                    }, 50);
                },

                handleLogoChange(event, logoType) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.form['file_' + logoType] = file;
                    this.form[logoType + '_preview'] = URL.createObjectURL(file);
                },

                removeLogo(logoType) {
                    this.form['file_' + logoType] = null;
                    this.form[logoType + '_preview'] = null;
                    setTimeout(() => {
                        const fileInput = document.getElementById('file_' + logoType);
                        if (fileInput) fileInput.value = '';
                    }, 50);
                },

                async submitForm() {
                    this.isSaving = true;
                    try {
                        const token = localStorage.getItem('access_token');
                        const formData = new FormData();
                        formData.append('nama', this.form.nama);
                        formData.append('jabatan', this.form.jabatan);
                        formData.append('nip', this.form.nip);
                        if (this.form.file_ttd) {
                            formData.append('file_ttd', this.form.file_ttd);
                        }
                        if (this.form.file_logo_atas_kiri) {
                            formData.append('file_logo_atas_kiri', this.form.file_logo_atas_kiri);
                        }
                        if (this.form.file_logo_atas_kanan) {
                            formData.append('file_logo_atas_kanan', this.form.file_logo_atas_kanan);
                        }
                        if (this.form.file_logo_background) {
                            formData.append('file_logo_background', this.form.file_logo_background);
                        }

                        const response = await fetch('/api/admin/sertifikat/direktur', {
                            method: 'POST',
                            headers: {
                                'Authorization': `Bearer ${token}`,
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        if (response.status === 413) {
                            Toast.fire({
                                icon: 'error',
                                title: 'Ukuran Terlalu Besar',
                                text: 'Ukuran file melebihi batas maksimal yang diizinkan server.'
                            });
                            this.isSaving = false;
                            return;
                        }

                        let res;
                        try {
                            res = await response.json();
                        } catch (e) {
                            throw new Error('Invalid JSON response from server');
                        }

                        if (response.status === 422) {
                            let errorMsg = res.message;
                            if (res.errors) {
                                errorMsg = Object.values(res.errors).flat()[0];
                            }
                            Toast.fire({
                                icon: 'error',
                                title: 'Validasi Gagal',
                                text: errorMsg || 'File yang diunggah tidak sesuai ketentuan atau terlalu besar.'
                            });
                            this.isSaving = false;
                            return;
                        }

                        if (res.success) {
                            // Update preview path if newly uploaded
                            if (res.data) {
                                if (res.data.ttd_path) this.form.ttd_preview = res.data.ttd_url || ('{{ Storage::disk('public')->url('') }}' + res.data.ttd_path);
                                if (res.data.logo_atas_kiri_path) this.form.logo_atas_kiri_preview = res.data.logo_atas_kiri_url || ('{{ Storage::disk('public')->url('') }}' + res.data.logo_atas_kiri_path);
                                if (res.data.logo_atas_kanan_path) this.form.logo_atas_kanan_preview = res.data.logo_atas_kanan_url || ('{{ Storage::disk('public')->url('') }}' + res.data.logo_atas_kanan_path);
                                if (res.data.logo_background_path) this.form.logo_background_preview = res.data.logo_background_url || ('{{ Storage::disk('public')->url('') }}' + res.data.logo_background_path);
                            }
                            this.form.file_ttd = null; // Clear file after upload
                            this.form.file_logo_atas_kiri = null;
                            this.form.file_logo_atas_kanan = null;
                            this.form.file_logo_background = null;
                            Toast.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Pengaturan berhasil diperbarui.',
                            });
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: 'Error',
                                text: res.message || 'Terjadi kesalahan saat menyimpan'
                            });
                        }
                    } catch (e) {
                        console.error('Error saving data:', e);
                        Toast.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Gagal terhubung ke server atau ukuran file melebihi batas maksimal server.'
                        });
                    } finally {
                        this.isSaving = false;
                    }
                }
            }
        }
    </script>
@endsection