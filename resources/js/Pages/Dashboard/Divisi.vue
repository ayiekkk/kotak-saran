<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

// Backend SetUp Area
const props = defineProps({
    divisiList: {
        type: Array,
        default: () => [
            { id: 1, nama: 'Kesiswaan', totalSaran: 12 },
            { id: 2, nama: 'Kurikulum', totalSaran: 5 },
            { id: 3, nama: 'Sarana & Prasarana', totalSaran: 15 },
            { id: 4, nama: 'Hubungan Masyarakat', totalSaran: 3 }
        ]
    }
});

const modalTambahTerbuka = ref(false);
const modalEditTerbuka = ref(false);
const modalHapusTerbuka = ref(false);

const namaDivisiBaru = ref('');
const divisiTerpilih = ref(null);

const totalSemuaSaran = computed(() => {
    return props.divisiList.reduce((total, item) => total + item.totalSaran, 0);
});

const hitungPersen = (jumlah) => {
    if (totalSemuaSaran.value === 0) return 0;
    return Math.round((jumlah / totalSemuaSaran.value) * 100);
};

const bukaModalTambah = () => {
    namaDivisiBaru.value = '';
    modalTambahTerbuka.value = true;
};

// Backend SetUp Area
const simpanDivisiBaru = () => {
    modalTambahTerbuka.value = false;
};

const bukaModalEdit = (item) => {
    divisiTerpilih.value = { ...item };
    modalEditTerbuka.value = true;
};

// Backend SetUp Area
const simpanEditDivisi = () => {
    modalEditTerbuka.value = false;
};

const bukaModalHapus = (item) => {
    divisiTerpilih.value = item;
    modalHapusTerbuka.value = true;
};

// Backend SetUp Area
const konfirmasiHapusDivisi = () => {
    modalHapusTerbuka.value = false;
};
</script>

<template>
    <AdminLayout halamanAktif="divisi">
        
        <h1 class="text-3xl font-normal text-gray-900 tracking-tight">Divisi</h1>

        <div>
            <button 
                type="button" 
                @click="bukaModalTambah"
                class="bg-[#3665D8] hover:bg-[#2851b8] text-white text-sm font-medium px-5 py-2.5 rounded-xl inline-flex items-center gap-2 shadow-sm transition-colors"
            >
                <span class="text-base leading-none">+</span>
                <span>Baru</span>
            </button>
        </div>

        <!-- Backend SetUp Area -->
        <div class="w-full overflow-x-auto mt-1">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#2A3382] text-white text-sm font-medium">
                        <th class="py-3.5 px-6">Divisi</th>
                        <th class="py-3.5 px-6">Total Saran Masuk</th>
                        <th class="py-3.5 px-6">Proporsi Aspirasi</th>
                        <th class="py-3.5 px-6 w-28 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm text-gray-800">
                    <tr v-for="item in divisiList" :key="item.id" class="hover:bg-white/70 transition-colors">
                        <td class="py-4 px-6 font-medium text-gray-900">{{ item.nama }}</td>
                        <td class="py-4 px-6">{{ item.totalSaran }}</td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-4 max-w-md">
                                <div class="flex-1 h-2.5 bg-[#DCE4F5] rounded-full overflow-hidden">
                                    <div 
                                        class="h-full bg-[#1D4ED8] rounded-full transition-all duration-500"
                                        :style="{ width: hitungPersen(item.totalSaran) + '%' }"
                                    ></div>
                                </div>
                                <span class="text-xs font-medium text-gray-700 w-10 text-right">
                                    {{ hitungPersen(item.totalSaran) }}%
                                </span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center justify-center gap-3">
                                <button type="button" @click="bukaModalEdit(item)" class="text-gray-700 hover:text-[#2A3382] p-1" title="Edit Divisi">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>

                                <button type="button" @click="bukaModalHapus(item)" class="text-gray-700 hover:text-red-600 p-1" title="Hapus Divisi">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="divisiList.length === 0">
                        <td colspan="4" class="py-8 text-center text-gray-500">Belum ada data divisi.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Backend SetUp Area -->
        <div v-if="modalTambahTerbuka" @click.self="modalTambahTerbuka = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
            <div class="w-full max-w-md bg-white rounded-3xl p-7 shadow-2xl">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-base font-bold text-gray-900">Tambah Divisi Baru</h2>
                    <button type="button" @click="modalTambahTerbuka = false" class="text-gray-600 hover:text-gray-900">✕</button>
                </div>

                <form @submit.prevent="simpanDivisiBaru">
                    <label class="block text-[11px] font-semibold text-gray-700 uppercase tracking-wider mb-2">NAMA DIVISI</label>
                    <input 
                        v-model="namaDivisiBaru"
                        type="text" 
                        placeholder="Contoh: Kesiswaan / Kurikulum / Sarpras / Humas" 
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm text-gray-800 placeholder-gray-400 italic focus:outline-none focus:border-[#3665D8]"
                        autofocus
                    />

                    <div class="flex items-center justify-end gap-3 mt-6">
                        <button type="button" @click="modalTambahTerbuka = false" class="px-4 py-2 rounded-lg border border-[#3665D8] text-[#3665D8] hover:bg-blue-50 text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#3665D8] hover:bg-[#2851b8] text-white text-xs font-semibold shadow-sm">Simpan Divisi</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Backend SetUp Area -->
        <div v-if="modalEditTerbuka && divisiTerpilih" @click.self="modalEditTerbuka = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
            <div class="w-full max-w-md bg-white rounded-3xl p-7 shadow-2xl">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-base font-bold text-gray-900">Edit Divisi</h2>
                    <button type="button" @click="modalEditTerbuka = false" class="text-gray-600 hover:text-gray-900">✕</button>
                </div>

                <form @submit.prevent="simpanEditDivisi">
                    <label class="block text-[11px] font-semibold text-gray-700 uppercase tracking-wider mb-2">NAMA DIVISI</label>
                    <input 
                        v-model="divisiTerpilih.nama"
                        type="text" 
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm text-gray-800 focus:outline-none focus:border-[#3665D8]"
                        autofocus
                    />

                    <div class="flex items-center justify-end gap-3 mt-6">
                        <button type="button" @click="modalEditTerbuka = false" class="px-4 py-2 rounded-lg border border-[#3665D8] text-[#3665D8] hover:bg-blue-50 text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#3665D8] hover:bg-[#2851b8] text-white text-xs font-semibold shadow-sm">Simpan Divisi</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Backend SetUp Area -->
        <div v-if="modalHapusTerbuka && divisiTerpilih" @click.self="modalHapusTerbuka = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
            <div class="w-full max-w-[340px] bg-[#ECECEF] rounded-[28px] p-7 shadow-2xl text-center">
                <h2 class="text-2xl font-normal text-gray-900 leading-snug mb-7">
                    Apakah Anda Yakin<br />Ingin Menghapus Divisi?
                </h2>
                <div class="flex items-center justify-around">
                    <button type="button" @click="modalHapusTerbuka = false" class="text-sm font-semibold text-[#2A3382] hover:opacity-75">Batal</button>
                    <button type="button" @click="konfirmasiHapusDivisi" class="text-sm font-semibold text-[#2A3382] hover:opacity-75">Hapus Divisi</button>
                </div>
            </div>
        </div>

    </AdminLayout>
</template>