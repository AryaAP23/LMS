@extends('components.layout')
@section('title', 'Template Sertifikat')

@section('content')
<div class="flex h-screen overflow-hidden bg-slate-50 dark:bg-slate-950 transition-colors duration-300" 
    x-data="templateSertifikatData()">
    
    {{-- Sidebar --}}
    <aside id="sidebar"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-slate-900 border-r dark:border-slate-800 transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0 flex-shrink-0 overflow-y-auto">
        @include('components.nav-superadmin', ['hideSideMenu' => true])
    </aside>

    {{-- Overlay Mobile --}}
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden" x-cloak></div>

    <div class="flex-1 flex flex-col min-w-0 transition-colors duration-300">
        {{-- Header --}}
        @include('components.header-superadmin', ['title' => 'Template Sertifikat'])

        <main class="flex-1 overflow-y-auto p-4 lg:p-8 custom-scrollbar relative">
            
            {{-- Breadcrumb --}}
            <nav class="mb-6 text-[14px] font-medium">
                <ol class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                    <li class="flex items-center gap-2">
                        <span class="text-gray-800 dark:text-white font-semibold">Template Sertifikat</span>
                    </li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start">
                
                {{-- Kolom Kiri: Form Upload Master Sertifikat --}}
                <div class="xl:col-span-4 bg-white dark:bg-slate-900 rounded-xl border border-gray-100 dark:border-slate-800 shadow-sm p-6 lg:p-8">
                    <div class="mb-8">
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-tight">Template Master Sertifikat</h3>
                        <p class="text-[10px] text-gray-400 mt-1">Unggah desain master sertifikat dalam format .PNG (Maks 5MB)</p>
                    </div>

                    <form @submit.prevent="submitMasterSertifikat" class="space-y-6">
                        
                        {{-- Upload Master Depan --}}
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase">Master Bagian Depan</label>
                            
                            <template x-if="!masterForm.preview_depan">
                                <div class="relative border-2 border-dashed border-gray-200 dark:border-slate-700 rounded-xl p-8 flex flex-col items-center justify-center bg-gray-50/50 dark:bg-slate-800/30 group hover:border-blue-400 transition-colors cursor-pointer">
                                    <div class="w-12 h-12 bg-white dark:bg-slate-900 rounded-full shadow-sm flex items-center justify-center mb-3">
                                        <i class="fa-solid fa-file-image text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                                    </div>
                                    <p class="text-[11px] font-bold text-gray-600 dark:text-white">Pilih File PNG</p>
                                    <input type="file" @change="handleMasterFileChange($event, 'depan')" accept="image/png" class="absolute inset-0 opacity-0 cursor-pointer">
                                </div>
                            </template>

                            <template x-if="masterForm.preview_depan">
                                <div class="relative border border-gray-200 dark:border-slate-700 rounded-xl p-4 flex flex-col items-center justify-center bg-white dark:bg-slate-800">
                                    <img :src="masterForm.preview_depan" alt="Preview Master Depan" class="max-h-32 object-contain mb-3">
                                </div>
                            </template>
                            
                            <div class="flex justify-center" x-show="masterForm.preview_depan">
                                <button @click="removeMaster('depan')" type="button" class="text-[10px] font-bold text-red-500 hover:text-red-600 transition flex items-center gap-1 mt-2">
                                    <i class="fa-solid fa-trash-can"></i> Ganti File
                                </button>
                            </div>
                        </div>

                        {{-- Upload Master Belakang --}}
                        <div class="space-y-2 pt-4 border-t border-gray-100 dark:border-slate-800">
                            <label class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase">Master Bagian Belakang</label>
                            
                            <template x-if="!masterForm.preview_belakang">
                                <div class="relative border-2 border-dashed border-gray-200 dark:border-slate-700 rounded-xl p-8 flex flex-col items-center justify-center bg-gray-50/50 dark:bg-slate-800/30 group hover:border-blue-400 transition-colors cursor-pointer">
                                    <div class="w-12 h-12 bg-white dark:bg-slate-900 rounded-full shadow-sm flex items-center justify-center mb-3">
                                        <i class="fa-solid fa-file-image text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                                    </div>
                                    <p class="text-[11px] font-bold text-gray-600 dark:text-white">Pilih File PNG</p>
                                    <input type="file" @change="handleMasterFileChange($event, 'belakang')" accept="image/png" class="absolute inset-0 opacity-0 cursor-pointer">
                                </div>
                            </template>

                            <template x-if="masterForm.preview_belakang">
                                <div class="relative border border-gray-200 dark:border-slate-700 rounded-xl p-4 flex flex-col items-center justify-center bg-white dark:bg-slate-800">
                                    <img :src="masterForm.preview_belakang" alt="Preview Master Belakang" class="max-h-32 object-contain mb-3">
                                </div>
                            </template>
                            
                            <div class="flex justify-center" x-show="masterForm.preview_belakang">
                                <button @click="removeMaster('belakang')" type="button" class="text-[10px] font-bold text-red-500 hover:text-red-600 transition flex items-center gap-1 mt-2">
                                    <i class="fa-solid fa-trash-can"></i> Ganti File
                                </button>
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" :disabled="isSaving || (!masterForm.file_depan && !masterForm.file_belakang)" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg text-xs font-bold shadow-lg shadow-blue-100 dark:shadow-none transition-all active:scale-95 disabled:opacity-50 flex items-center justify-center gap-2">
                                <i x-show="isSaving" class="fa-solid fa-spinner fa-spin"></i>
                                <span x-text="isSaving ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Kolom Kanan: Pratinjau Sertifikat Saat Ini --}}
                <div class="xl:col-span-8 bg-white dark:bg-slate-900 rounded-xl border border-gray-100 dark:border-slate-800 shadow-sm p-6 lg:p-10 min-h-[600px]">
                    <div class="mb-10">
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-widest">
                            Template Master Saat Ini
                        </h3>
                    </div>

                    <div class="space-y-8">
                        {{-- Bagian Depan --}}
                        <div>
                            <h4 class="text-xs font-bold text-gray-600 dark:text-gray-400 mb-3 uppercase">Master Depan</h4>
                            <div class="flex items-center justify-center bg-gray-50 dark:bg-slate-950/50 rounded-2xl p-4 lg:p-8 border dark:border-slate-800 relative">
                                <img 
                                    :src="previewSertifikatUrl || '{{ Storage::url('materi/Sertifikat/Master_Sertifikat_Depan.png') }}'" 
                                    class="w-full h-auto transition-all duration-500 shadow-lg"
                                    alt="Master Sertifikat Depan"
                                    onerror="this.onerror=null; this.src='https://via.placeholder.com/800x600?text=Gambar+Sertifikat+Depan+Tidak+Ditemukan';"
                                >
                            </div>
                        </div>

                        {{-- Bagian Belakang --}}
                        <div>
                            <h4 class="text-xs font-bold text-gray-600 dark:text-gray-400 mb-3 uppercase">Master Belakang</h4>
                            <div class="flex items-center justify-center bg-gray-50 dark:bg-slate-950/50 rounded-2xl p-4 lg:p-8 border dark:border-slate-800 relative">
                                <img 
                                    :src="previewSertifikatUrlBelakang || '{{ Storage::url('materi/Sertifikat/Master_Sertifikat_Belakang.png') }}'" 
                                    class="w-full h-auto transition-all duration-500 shadow-lg"
                                    alt="Master Sertifikat Belakang"
                                    onerror="this.onerror=null; this.src='https://via.placeholder.com/800x600?text=Gambar+Sertifikat+Belakang+Tidak+Ditemukan';"
                                >
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; }
    [x-cloak] { display: none !important; }
</style>

<script>
function templateSertifikatData() {
    return {
        sidebarOpen: false, 
        darkMode: localStorage.getItem('theme') === 'dark',
        masterForm: {
            file_depan: null,
            preview_depan: null,
            file_belakang: null,
            preview_belakang: null
        },
        isSaving: false,
        previewSertifikatUrl: null,
        previewSertifikatUrlBelakang: null,
        
        init() {
            // Check current theme
            document.documentElement.classList.toggle('dark', this.darkMode);
        },
        
        handleMasterFileChange(event, type) {
            const file = event.target.files[0];
            if (file) {
                if (file.type !== 'image/png') {
                    if (typeof Toast !== 'undefined') {
                        Toast.fire({ icon: 'error', title: 'File harus berformat PNG.' });
                    } else {
                        alert('File harus berformat PNG.');
                    }
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    if (typeof Toast !== 'undefined') {
                        Toast.fire({ icon: 'error', title: 'Ukuran file maksimal 5MB.' });
                    } else {
                        alert('Ukuran file maksimal 5MB.');
                    }
                    return;
                }
                
                if(type === 'depan') {
                    this.masterForm.file_depan = file;
                    this.masterForm.preview_depan = URL.createObjectURL(file);
                } else {
                    this.masterForm.file_belakang = file;
                    this.masterForm.preview_belakang = URL.createObjectURL(file);
                }
            }
        },

        removeMaster(type) {
            if(type === 'depan') {
                this.masterForm.file_depan = null;
                this.masterForm.preview_depan = null;
            } else {
                this.masterForm.file_belakang = null;
                this.masterForm.preview_belakang = null;
            }
        },

        async submitMasterSertifikat() {
            if (!this.masterForm.file_depan && !this.masterForm.file_belakang) return;
            
            this.isSaving = true;
            try {
                const token = localStorage.getItem('access_token');
                const formData = new FormData();
                
                if (this.masterForm.file_depan) formData.append('master_depan', this.masterForm.file_depan);
                if (this.masterForm.file_belakang) formData.append('master_belakang', this.masterForm.file_belakang);

                const response = await fetch('/api/admin/sertifikat/master', {
                    method: 'POST',
                    headers: {
                        'Authorization': token ? `Bearer ${token}` : '',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const res = await response.json();
                
                if (response.ok && res.success) {
                    if (typeof Toast !== 'undefined') {
                        Toast.fire({ icon: 'success', title: 'Berhasil', text: res.message });
                    } else {
                        alert(res.message);
                    }

                    // Refresh preview panel on the right with cache buster
                    if (this.masterForm.file_depan) {
                        this.previewSertifikatUrl = `{{ Storage::url('materi/Sertifikat/Master_Sertifikat_Depan.png') }}?t=${Date.now()}`;
                    }
                    if (this.masterForm.file_belakang) {
                        this.previewSertifikatUrlBelakang = `{{ Storage::url('materi/Sertifikat/Master_Sertifikat_Belakang.png') }}?t=${Date.now()}`;
                    }

                    this.removeMaster('depan');
                    this.removeMaster('belakang');
                } else {
                    if (typeof Toast !== 'undefined') {
                        Toast.fire({ icon: 'error', title: 'Error', text: res.message || 'Gagal mengunggah file' });
                    } else {
                        alert(res.message || 'Gagal mengunggah file');
                    }
                }
            } catch (e) {
                console.error(e);
                if (typeof Toast !== 'undefined') {
                    Toast.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan sistem.' });
                } else {
                    alert('Terjadi kesalahan sistem.');
                }
            } finally {
                this.isSaving = false;
            }
        }
    }
}
</script>
@endsection
