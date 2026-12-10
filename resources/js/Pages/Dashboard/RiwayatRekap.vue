<script setup>
import { ref, computed } from 'vue';
import AdminLayout from '../../Layouts/AdminLayout.vue';

// Backend SetUp Area
const props = defineProps({
    riwayatRekap: {
        type: Array,
        default: () => [
            {
                idRekap: '0005',
                admin: 'Administrator BK',
                periode: '30/11/2026',
                periodeLengkap: '30 November 2026',
                tanggalRekap: '30/11/2026 14:06',
                waktuLengkap: '30 November 2026, 14:05',
                divisiList: [
                    {
                        nama: 'HUMAS',
                        laporan: ['Fasilitas kelas', 'Kebersihan lingkungan', 'Saran kegiatan sekolah']
                    },
                    {
                        nama: 'SARANA & PRASARANA',
                        laporan: ['Penambahan tempat sampah depan kelas F', 'Perbaikan kipas angin ruang XII RPL']
                    }
                ]
            },
        ]
    }
});

const kataKunci = ref('');
const filterTerbuka = ref(false);
const divisiFilter = ref('');
const urutan = ref('desc');

const modalDetailTerbuka = ref(false);
const rekapTerpilih = ref(null);

// Backend SetUp Area
const daftarDivisi = [
    'Kesiswaan',
    'Sarana & Prasarana',
    'Kurikulum',
    'Hubungan Masyarakat'
];

const rekapTersaring = computed(() => {
    const q = kataKunci.value.toLowerCase();
    const hasil = props.riwayatRekap.filter((item) => {
        const cocokKata = !q || item.idRekap.includes(q) || item.admin.toLowerCase().includes(q) || item.periode.includes(q);
        const cocokDivisi = !divisiFilter.value || item.divisiList.some((d) => d.nama.toLowerCase().includes(divisiFilter.value.toLowerCase()));
        return cocokKata && cocokDivisi;
    });

    return [...hasil].sort((a, b) => {
        return urutan.value === 'desc'
            ? b.idRekap.localeCompare(a.idRekap)
            : a.idRekap.localeCompare(b.idRekap);
    });
});

const totalLaporanRekap = computed(() => {
    if (!rekapTerpilih.value) return 0;
    return rekapTerpilih.value.divisiList.reduce((acc, d) => acc + d.laporan.length, 0);
});

const bukaDetail = (item) => {
    rekapTerpilih.value = item;
    modalDetailTerbuka.value = true;
};

// Backend SetUp Area
const unduhExcel = () => {
    modalDetailTerbuka.value = false;
};
</script>

<template>
    <AdminLayout halamanAktif="riwayat-rekap">
        <h1 class="text-3xl font-normal text-gray-900 tracking-tight">Riwayat Rekap</h1>

        <div class="flex flex-wrap items-center gap-3">
            <div class="flex items-center bg-[#E4E6EB] rounded-full px-4 py-2.5 w-64 sm:w-72">
                <input v-model="kataKunci" type="text" placeholder="Search text" class="w-full bg-transparent text-sm text-gray-800 placeholder-gray-600 focus:outline-none" />
                <span class="text-gray-600 ml-2">🔍</span>
            </div>

            <!-- Backend SetUp Area -->
            <div class="relative">
                <button type="button" @click="filterTerbuka = !filterTerbuka" class="bg-[#3665D8] hover:bg-[#2851b8] text-white text-sm font-medium px-4 py-2.5 rounded-xl flex items-center gap-2 shadow-sm">
                    <span>Filter{{ divisiFilter ? ': ' + divisiFilter : '' }}</span>
                </button>

                <div v-if="filterTerbuka" class="absolute left-0 mt-1.5 w-56 bg-[#EAECEF] rounded-md shadow-xl border border-gray-200 z-30 overflow-hidden">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-300 text-xs font-medium text-gray-800">
                        <span>Urutkan dari</span>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="urutan = 'desc'" :class="urutan === 'desc' ? 'text-[#2A3382]' : 'text-gray-400'" title="Terbaru">▲</button>
                            <button type="button" @click="urutan = 'asc'" :class="urutan === 'asc' ? 'text-[#2A3382]' : 'text-gray-400'" title="Terlama">▼</button>
                        </div>
                    </div>

                    <div class="py-1">
                        <button
                            v-for="div in daftarDivisi"
                            :key="div"
                            type="button"
                            @click="divisiFilter = divisiFilter === div ? '' : div; filterTerbuka = false"
                            :class="{ 'font-semibold text-[#2A3382] bg-gray-200': divisiFilter === div }"
                            class="w-full text-left px-4 py-3 text-sm text-gray-800 hover:bg-gray-200"
                        >
                            {{ div }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Backend SetUp Area -->
        <div class="w-full overflow-x-auto mt-1">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#CDD5E0] text-gray-800 text-xs sm:text-sm font-medium">
                        <th class="py-3.5 px-6 w-16">No</th>
                        <th class="py-3.5 px-6">ID Rekap</th>
                        <th class="py-3.5 px-6">Admin</th>
                        <th class="py-3.5 px-6">Periode</th>
                        <th class="py-3.5 px-6">Tanggal Rekap</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm text-gray-800">
                    <tr v-for="(item, index) in rekapTersaring" :key="item.idRekap" class="hover:bg-white/70">
                        <td class="py-4 px-6">{{ index + 1 }}</td>
                        <td class="py-4 px-6">{{ item.idRekap }}</td>
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-2">
                                <span class="text-gray-600">👤</span>
                                <span>{{ item.admin }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6">{{ item.periode }}</td>
                        <td class="py-4 px-6">{{ item.tanggalRekap }}</td>
                        <td class="py-4 px-6 text-center">
                            <button 
                                type="button"
                                @click="bukaDetail(item)" 
                                class="bg-[#DCE4F5] hover:bg-[#c8d5f0] text-[#2A3382] text-xs font-semibold px-4 py-2 rounded-lg transition-colors"
                            >
                                Lihat Detail
                            </button>
                        </td>
                    </tr>
                    <tr v-if="rekapTersaring.length === 0">
                        <td colspan="6" class="py-8 text-center text-gray-500">Tidak ada data riwayat rekap.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- Backend SetUp Area -->
        <div v-if="modalDetailTerbuka && rekapTerpilih" @click.self="modalDetailTerbuka = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 py-6">
            <div class="w-full max-w-xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
                
                <div class="px-7 pt-6 pb-4 border-b border-gray-200 flex items-start justify-between shrink-0">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 tracking-tight">RIWAYAT REKAP {{ rekapTerpilih.idRekap }}</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Rincian kompilasi laporan per divisi dan berkas Excel tersimpan</p>
                    </div>
                    <button type="button" @click="modalDetailTerbuka = false" class="text-gray-700 hover:text-gray-900 text-lg font-medium p-1">✕</button>
                </div>

                <div class="p-7 overflow-y-auto flex-1 flex flex-col gap-6">
                    
                    <!-- Backend SetUp Area -->
                    <div class="border border-gray-300 rounded-2xl p-5 bg-[#FAFAFB] shrink-0">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="w-5 h-5 rounded-full border border-gray-700 text-xs flex items-center justify-center font-serif">i</span>
                            <h3 class="text-xs font-bold text-gray-900 tracking-wider uppercase">INFORMASI REKAP</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="border border-gray-300 bg-white rounded-xl px-4 py-3">
                                <p class="text-[11px] text-gray-500 mb-0.5">ID Rekap</p>
                                <p class="text-sm font-bold text-gray-900">{{ rekapTerpilih.idRekap }}</p>
                            </div>
                            <div class="border border-gray-300 bg-white rounded-xl px-4 py-3">
                                <p class="text-[11px] text-gray-500 mb-0.5">Periode Laporan</p>
                                <p class="text-sm font-bold text-gray-900">{{ rekapTerpilih.periodeLengkap }}</p>
                            </div>
                            <div class="border border-gray-300 bg-white rounded-xl px-4 py-3">
                                <p class="text-[11px] text-gray-500 mb-0.5">Admin Pembuat</p>
                                <p class="text-sm font-bold text-gray-900">{{ rekapTerpilih.admin }}</p>
                            </div>
                            <div class="border border-gray-300 bg-white rounded-xl px-4 py-3">
                                <p class="text-[11px] text-gray-500 mb-0.5">Waktu Rekap Dibuat</p>
                                <p class="text-sm font-bold text-gray-900">{{ rekapTerpilih.waktuLengkap }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between shrink-0">
                        <div class="flex items-center gap-2">
                            <span class="text-gray-800">🗂️</span>
                            <h3 class="text-xs font-bold text-gray-900 tracking-wider uppercase">DAFTAR DIVISI & LAPORAN</h3>
                        </div>
                        <span class="bg-[#ECEEF2] text-gray-700 text-[11px] font-semibold px-3 py-1 rounded-full">
                            {{ rekapTerpilih.divisiList?.length ?? 0 }} Divisi • {{ totalLaporanRekap }} Total Laporan
                        </span>
                    </div>

                    <!-- Backend SetUp Area -->
                    <div v-for="div in rekapTerpilih.divisiList" :key="div.nama" class="border border-gray-300 rounded-2xl overflow-hidden shrink-0">
                        <div class="bg-[#F4F5F7] px-5 py-3.5 border-b border-gray-300 flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-900 uppercase">DIVISI: {{ div.nama }}</span>
                            <span class="bg-[#DCE4F5] text-[#2A3382] text-[11px] font-semibold px-3 py-1 rounded-full">
                                Jumlah Laporan: {{ div.laporan.length }}
                            </span>
                        </div>
                        <div class="divide-y divide-gray-200 bg-white max-h-44 overflow-y-auto">
                            <div v-for="(lap, idx) in div.laporan" :key="idx" class="px-5 py-3.5 flex items-center gap-3 text-sm text-gray-800">
                                <span class="w-5 h-5 rounded-full bg-[#3665D8] text-white text-[11px] font-bold flex items-center justify-center shrink-0">
                                    {{ idx + 1 }}
                                </span>
                                <span>{{ lap }}</span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Backend SetUp Area -->
                <div class="px-7 py-4 border-t border-gray-200 bg-gray-50 flex justify-end gap-3 shrink-0">
                    <button type="button" @click="modalDetailTerbuka = false" class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 text-xs font-semibold hover:bg-gray-100">
                        Tutup
                    </button>
                    <button type="button" @click="unduhExcel" class="px-5 py-2 rounded-xl bg-[#3665D8] hover:bg-[#2851b8] text-white text-xs font-semibold shadow-sm">
                        Unduh Excel
                    </button>
                </div>

            </div>
        </div>
    </AdminLayout>
</template>