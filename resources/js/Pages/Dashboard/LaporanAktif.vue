<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

// Backend SetUp Area
const props = defineProps({
    laporanAktif: {
        type: Array,
        default: () => [
            { id: 1, judul: 'Keperluan toilet', deskripsi: 'Tambahkan wewangian di setiap kamar mandi siswa agar lebih nyaman.', divisi: 'Sarana & Prasarana', tanggal: '30/11/2026' },
        ]
    }
});

const kataKunci = ref('');
const filterTerbuka = ref(false);
const divisiTerpilih = ref('');

const modalDetailTerbuka = ref(false);
const editKategori = ref(false);
const laporanTerpilih = ref(null);
const modalRekapTerbuka = ref(false);
const toastRekapMuncul = ref(false);

// Backend SetUp Area
const daftarDivisi = [
    'Kesiswaan',
    'Sarana & Prasarana',
    'Kurikulum',
    'Hubungan Masyarakat'
];

const laporanTersaring = computed(() => {
    return props.laporanAktif.filter((item) => {
        const cocokDivisi = !divisiTerpilih.value || item.divisi === divisiTerpilih.value;
        const q = kataKunci.value.toLowerCase();
        const cocokKata = !q || item.judul.toLowerCase().includes(q) || item.deskripsi.toLowerCase().includes(q) || item.divisi.toLowerCase().includes(q);
        return cocokDivisi && cocokKata;
    });
});

const pilihFilterDivisi = (div) => {
    divisiTerpilih.value = divisiTerpilih.value === div ? '' : div;
    filterTerbuka.value = false;
};

const bukaDetail = (item) => {
    laporanTerpilih.value = { ...item };
    editKategori.value = false;
    modalDetailTerbuka.value = true;
};

// Backend SetUp Area
const tutupDetail = () => {
    modalDetailTerbuka.value = false;
};

// Backend SetUp Area
const prosesBuatRekap = () => {
    modalRekapTerbuka.value = false;
    toastRekapMuncul.value = true;
};
</script>

<template>
    <AdminLayout halamanAktif="laporan-aktif">
        <h1 class="text-3xl font-normal text-gray-900 tracking-tight">Laporan Aktif</h1>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center bg-[#E4E6EB] rounded-full px-4 py-2.5 w-64 sm:w-72">
                    <input v-model="kataKunci" type="text" placeholder="Search text" class="w-full bg-transparent text-sm text-gray-800 placeholder-gray-600 focus:outline-none" />
                    <span class="text-gray-600 ml-2">🔍</span>
                </div>

                <!-- Backend SetUp Area -->
                <div class="relative">
                    <button type="button" @click="filterTerbuka = !filterTerbuka" class="bg-[#3665D8] hover:bg-[#2851b8] text-white text-sm font-medium px-4 py-2.5 rounded-xl flex items-center gap-2 shadow-sm">
                        <span>Filter{{ divisiTerpilih ? ': ' + divisiTerpilih : '' }}</span>
                    </button>

                    <div v-if="filterTerbuka" class="absolute left-0 mt-1.5 w-56 bg-[#EAECEF] rounded-md shadow-xl border border-gray-200 py-2 z-30">
                        <button v-for="div in daftarDivisi" :key="div" type="button" @click="pilihFilterDivisi(div)" :class="{ 'font-semibold text-[#2A3382] bg-gray-200': divisiTerpilih === div }" class="w-full text-left px-4 py-3 text-sm text-gray-800 hover:bg-gray-200">
                            {{ div }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Backend SetUp Area -->
            <button type="button" @click="modalRekapTerbuka = true" class="bg-[#3665D8] hover:bg-[#2851b8] text-white text-sm font-medium px-4 py-2.5 rounded-xl flex items-center gap-2 shadow-sm">
                <span>Rekap</span>
            </button>
        </div>

        <!-- Backend SetUp Area -->
        <div class="w-full overflow-x-auto mt-1">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#2A3382] text-white text-sm font-medium">
                        <th class="py-3.5 px-6 w-16">No</th>
                        <th class="py-3.5 px-6">Judul</th>
                        <th class="py-3.5 px-6">Deskripsi</th>
                        <th class="py-3.5 px-6">Divisi</th>
                        <th class="py-3.5 px-6">Tanggal</th>
                        <th class="py-3.5 px-6 w-16 text-center"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm text-gray-800">
                    <tr v-for="(item, index) in laporanTersaring" :key="item.id" class="hover:bg-white/70">
                        <td class="py-4 px-6">{{ index + 1 }}</td>
                        <td class="py-4 px-6">{{ item.judul }}</td>
                        <td class="py-4 px-6 max-w-xs truncate">{{ item.deskripsi }}</td>
                        <td class="py-4 px-6">{{ item.divisi }}</td>
                        <td class="py-4 px-6">{{ item.tanggal }}</td>
                        <td class="py-4 px-6 text-center">
                            <button @click="bukaDetail(item)" class="p-1.5 rounded-full hover:bg-gray-200 font-bold tracking-widest">•••</button>
                        </td>
                    </tr>
                    <tr v-if="laporanTersaring.length === 0">
                        <td colspan="6" class="py-8 text-center text-gray-500">Tidak ada laporan aktif saat ini.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- Backend SetUp Area -->
        <div v-if="modalDetailTerbuka && laporanTerpilih" @click.self="tutupDetail" class="fixed inset-0 z-40 flex items-center justify-center bg-black/45 px-4">
            <div class="w-full max-w-lg bg-white rounded-3xl p-7 shadow-2xl flex flex-col gap-5">
                <div class="flex justify-end -mb-2">
                    <button type="button" @click="tutupDetail" class="text-gray-700 hover:text-gray-900 text-lg font-medium p-1">✕</button>
                </div>

                <div class="relative">
                    <label class="absolute -top-2.5 left-3 bg-white px-1.5 text-xs text-[#2A3382] font-medium">Judul</label>
                    <div class="border-2 border-[#2A3382] rounded-md px-4 py-3 text-sm text-gray-900">{{ laporanTerpilih.judul }}</div>
                </div>

                <div class="relative">
                    <label class="absolute -top-2.5 left-3 bg-white px-1.5 text-xs text-[#2A3382] font-medium">Deskripsi</label>
                    <div class="border-2 border-[#2A3382] rounded-md px-4 py-3.5 text-sm text-gray-900 min-h-[110px]">{{ laporanTerpilih.deskripsi }}</div>
                </div>

                <div class="relative">
                    <label class="absolute -top-2.5 left-3 bg-white px-1.5 text-xs text-[#2A3382] font-medium">Kategori</label>
                    <div class="border-2 border-[#2A3382] rounded-md px-4 py-3 flex items-center justify-between">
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
            </div>
        </div>

        <!-- Backend SetUp Area -->
        <div v-if="modalRekapTerbuka" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
            <div class="w-full max-w-[360px] bg-[#ECECEF] rounded-[28px] p-7 shadow-2xl text-center">
                <h2 class="text-2xl font-normal text-gray-900 mb-3">Buat Rekap?</h2>
                <p class="text-xs text-gray-600 leading-relaxed mb-3 text-left">Seluruh laporan aktif akan dimasukkan ke dalam rekap dan diarsipkan.</p>
                <p class="text-xs text-gray-600 leading-relaxed mb-7 text-left">Tindakan ini tidak dapat dibatalkan melalui aplikasi.</p>
                <div class="flex items-center justify-around">
                    <button type="button" @click="modalRekapTerbuka = false" class="text-sm font-semibold text-[#2A3382]">Batal</button>
                    <button type="button" @click="prosesBuatRekap" class="text-sm font-semibold text-[#2A3382]">Buat Rekap</button>
                </div>
            </div>
        </div>

        <!-- Backend SetUp Area -->
        <div v-if="toastRekapMuncul" class="fixed bottom-6 right-6 z-50 bg-[#2E3033] text-white px-5 py-3.5 rounded-md shadow-xl flex items-center gap-8 text-sm">
            <span>Rekap berhasil dibuat</span>
            <div class="flex items-center gap-4">
                <button type="button" @click="router.visit('/dashboard/riwayatrekap')" class="text-[#93B4FF] font-semibold hover:underline">Lihat</button>
                <button type="button" @click="toastRekapMuncul = false" class="text-gray-300 hover:text-white">✕</button>
            </div>
        </div>
    </AdminLayout>
</template>