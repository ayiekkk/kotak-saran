<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

// Backend SetUp Area
const props = defineProps({
    mailboxes: {
        type: Array,
        default: () => [
            {
                id: 1,
                judul: 'Tolong apakan dulu itu',
                deskripsi: 'jos dan jis',
                divisi: 'Sarana & Prasarana',
                tanggal: '30/11/2026'
            }
        ]
    }
});

const kataKunci = ref('');
const modalDetailTerbuka = ref(false);
const modalTolakTerbuka = ref(false);
const editKategori = ref(false);
const laporanTerpilih = ref(null);

// Backend SetUp Area
const daftarDivisi = [
    'Kesiswaan',
    'Sarana & Prasarana',
    'Kurikulum',
    'Humas',
    'Tidak Mengetahui'
];

const mailboxTersaring = computed(() => {
    if (!kataKunci.value.trim()) return props.mailboxes;
    const q = kataKunci.value.toLowerCase();
    return props.mailboxes.filter(
        (item) =>
            item.judul.toLowerCase().includes(q) ||
            item.divisi.toLowerCase().includes(q) ||
            item.tanggal.includes(q)
    );
});

const bukaDetail = (item) => {
    laporanTerpilih.value = { ...item };
    editKategori.value = false;
    modalDetailTerbuka.value = true;
};

// Backend SetUp Area
const terimaLaporan = () => {
    modalDetailTerbuka.value = false;
};

// Backend SetUp Area
const hapusLaporanPermanen = () => {
    modalTolakTerbuka.value = false;
    modalDetailTerbuka.value = false;
};
</script>

<template>
    <AdminLayout halamanAktif="mailbox">
        
        <h1 class="text-3xl font-normal text-gray-900 tracking-tight">Mailbox</h1>

        <div class="w-full max-w-xs">
            <div class="flex items-center bg-[#E4E6EB] rounded-full px-4 py-2.5">
                <input 
                    v-model="kataKunci"
                    type="text" 
                    placeholder="Search text" 
                    class="w-full bg-transparent text-sm text-gray-800 placeholder-gray-600 focus:outline-none"
                />
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-700 ml-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        <!-- Backend SetUp Area -->
        <div class="w-full overflow-x-auto mt-1">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#2A3382] text-white text-sm font-medium">
                        <th class="py-3.5 px-6 w-20">No</th>
                        <th class="py-3.5 px-6">Judul</th>
                        <th class="py-3.5 px-6">Divisi</th>
                        <th class="py-3.5 px-6">Tanggal</th>
                        <th class="py-3.5 px-6 w-16 text-center"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm text-gray-800">
                    <tr v-for="(item, index) in mailboxTersaring" :key="item.id" class="hover:bg-white/70">
                        <td class="py-4 px-6">{{ index + 1 }}</td>
                        <td class="py-4 px-6">{{ item.judul }}</td>
                        <td class="py-4 px-6">{{ item.divisi }}</td>
                        <td class="py-4 px-6">{{ item.tanggal }}</td>
                        <td class="py-4 px-6 text-center">
                            <button @click="bukaDetail(item)" class="p-1.5 rounded-full hover:bg-gray-200 font-bold tracking-widest">
                                •••
                            </button>
                        </td>
                    </tr>
                    <tr v-if="mailboxTersaring.length === 0">
                        <td colspan="5" class="py-8 text-center text-gray-500">Tidak ada pesan laporan di Mailbox.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Backend SetUp Area -->
        <div v-if="modalDetailTerbuka && laporanTerpilih" @click.self="modalDetailTerbuka = false" class="fixed inset-0 z-40 flex items-center justify-center bg-black/45 px-4">
            <div class="w-full max-w-lg bg-white rounded-3xl p-7 shadow-2xl flex flex-col gap-5">
                
                <div class="relative">
                    <label class="absolute -top-2.5 left-3 bg-white px-1.5 text-xs text-gray-600">Judul</label>
                    <div class="border border-gray-500 rounded-md px-4 py-3 text-sm text-gray-900">{{ laporanTerpilih.judul }}</div>
                </div>

                <div class="relative">
                    <label class="absolute -top-2.5 left-3 bg-white px-1.5 text-xs text-gray-600">Deskripsi</label>
                    <div class="border border-gray-500 rounded-md px-4 py-3.5 text-sm text-gray-900 min-h-[110px]">{{ laporanTerpilih.deskripsi }}</div>
                </div>

                <div class="relative">
                    <label class="absolute -top-2.5 left-3 bg-white px-1.5 text-xs text-gray-600">Kategori</label>
                    <div class="border border-gray-500 rounded-md px-4 py-3 flex items-center justify-between">
                        <select v-if="editKategori" v-model="laporanTerpilih.divisi" @change="editKategori = false" class="w-full text-sm text-gray-900 bg-transparent focus:outline-none">
                            <option v-for="div in daftarDivisi" :key="div" :value="div">{{ div }}</option>
                        </select>
                        <span v-else class="text-sm text-gray-900">{{ laporanTerpilih.divisi }}</span>
                        <button type="button" @click="editKategori = !editKategori" class="text-gray-700 hover:text-[#2A3382] ml-2">✎</button>
                    </div>
                </div>

                <div class="relative">
                    <label class="absolute -top-2.5 left-3 bg-white px-1.5 text-xs text-gray-600">Tanggal terkirim</label>
                    <div class="border border-gray-500 rounded-md px-4 py-3 text-sm text-gray-900">{{ laporanTerpilih.tanggal }}</div>
                </div>

                <!-- Backend SetUp Area -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="modalTolakTerbuka = true" class="px-5 py-2 rounded-lg border border-[#3665D8] text-[#3665D8] hover:bg-blue-50 text-sm font-medium">Tolak</button>
                    <button type="button" @click="terimaLaporan" class="px-5 py-2 rounded-lg bg-[#3665D8] hover:bg-[#2851b8] text-white text-sm font-medium">Terima</button>
                </div>

            </div>
        </div>

        <!-- Backend SetUp Area -->
        <div v-if="modalTolakTerbuka" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
            <div class="w-full max-w-[340px] bg-[#ECECEF] rounded-[28px] p-7 shadow-2xl text-center">
                <h2 class="text-2xl font-normal text-gray-900 mb-3">Tolak Laporan?</h2>
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-7">Laporan akan di hapus secara permanen dari sistem</p>
                <div class="flex items-center justify-around">
                    <button type="button" @click="modalTolakTerbuka = false" class="text-sm font-semibold text-[#2A3382]">Batal</button>
                    <button type="button" @click="hapusLaporanPermanen" class="text-sm font-semibold text-[#2A3382]">Hapus Laporan</button>
                </div>
            </div>
        </div>

    </AdminLayout>
</template>