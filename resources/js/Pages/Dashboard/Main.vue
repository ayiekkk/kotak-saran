<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';

// Backend SetUp Area
const props = defineProps({
    statistik: {
        type: Array,
        default: () => [
            { label: 'PENDING', jumlah: 4 },
            { label: 'ACCEPTED', jumlah: 35 },
            { label: 'ARCHIVED', jumlah: 10 },
            { label: 'REKAP', jumlah: 20 }
        ]
    },
    ringkasanLaporan: {
        type: Object,
        default: () => ({
            pending: 55,
            accepted: 100,
            archived: 75
        })
    },
    aktivitasTerbaru: {
        type: Array,
        default: () => [
            { id: 1, judul: 'Laporan baru masuk', subjudul: 'Dari divisi Kesiswaan', waktu: '10 menit yang lalu', warnaBg: 'bg-[#2A3382]' },
            { id: 2, judul: 'Rekap baru dibuat', subjudul: 'Rekap Bulan November 2026', waktu: '1 jam yang lalu', warnaBg: 'bg-[#3665D8]' },
            { id: 3, judul: 'Laporan baru masuk', subjudul: 'Dari divisi Sarana & Prasarana', waktu: '3 jam yang lalu', warnaBg: 'bg-[#2A3382]' }
        ]
    },
    statistikDivisi: {
        type: Array,
        default: () => [
            { nama: 'Kesiswaan', persen: 30, warna: 'bg-[#2A3382]', hex: '#2A3382' },
            { nama: 'Sarana & Prasarana', persen: 45, warna: 'bg-[#3665D8]', hex: '#3665D8' },
            { nama: 'Kurikulum', persen: 15, warna: 'bg-[#8CC657]', hex: '#8CC657' },
            { nama: 'Hubungan Masyarakat', persen: 10, warna: 'bg-[#FBE84E]', hex: '#FBE84E' }
        ]
    }
});

const filterLaporan = ref('30 Hari');
const filterDivisi = ref('30 Hari');

// Backend SetUp Area
const ubahFilterLaporan = (periode) => {
    filterLaporan.value = periode;
};

// Backend SetUp Area
const ubahFilterDivisi = (periode) => {
    filterDivisi.value = periode;
};

const gayaPieChart = computed(() => {
    let akumulasi = 0;
    const segmen = props.statistikDivisi.map((div) => {
        const awal = akumulasi;
        akumulasi += div.persen;
        return `${div.hex} ${awal}% ${akumulasi}%`;
    });
    return `conic-gradient(${segmen.join(', ')})`;
});
</script>

<template>
    <AdminLayout halamanAktif="dashboard">
        
        <!-- Backend SetUp Area -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div v-for="item in statistik" :key="item.label" class="bg-[#DDE5F7] rounded-2xl px-6 py-5 flex flex-col justify-between">
                <span class="text-xs font-semibold text-gray-600 tracking-wider uppercase mb-2">{{ item.label }}</span>
                <span class="text-3xl font-bold text-gray-900">{{ item.jumlah }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            
            <div class="lg:col-span-7 flex flex-col gap-7">
                
                <!-- Backend SetUp Area -->
                <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-7">
                        <div class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-800" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" />
                            </svg>
                            <h2 class="text-base font-bold text-gray-900">Ringkasan Laporan</h2>
                        </div>
                        <div class="flex items-center gap-2">
                            <button @click="ubahFilterLaporan('30 Hari')" :class="filterLaporan === '30 Hari' ? 'bg-[#3665D8] text-white' : 'bg-white text-[#3665D8] border border-gray-200'" class="text-xs font-medium px-4 py-1.5 rounded-full">30 Hari</button>
                            <button @click="ubahFilterLaporan('Custom')" :class="filterLaporan === 'Custom' ? 'bg-[#3665D8] text-white' : 'bg-white text-[#3665D8] border border-gray-200'" class="text-xs font-medium px-4 py-1.5 rounded-full">Custom</button>
                        </div>
                    </div>

                    <div class="flex items-end gap-4 pt-2">
                        <div class="flex flex-col justify-between h-32 text-[11px] text-gray-500 font-medium pr-2">
                            <span>100%</span>
                            <span>80%</span>
                            <span>60%</span>
                            <span>40%</span>
                            <span>20%</span>
                        </div>
                        <div class="flex-1 h-32 border-l border-b border-gray-200 grid grid-cols-3 items-end px-4 sm:px-8">
                            <div class="flex justify-center h-full items-end">
                                <div class="w-14 sm:w-20 bg-[#FBE84E] rounded-t-sm transition-all duration-500" :style="{ height: ringkasanLaporan.pending + '%' }"></div>
                            </div>
                            <div class="flex justify-center h-full items-end">
                                <div class="w-14 sm:w-20 bg-[#0A7B3E] rounded-t-sm transition-all duration-500" :style="{ height: ringkasanLaporan.accepted + '%' }"></div>
                            </div>
                            <div class="flex justify-center h-full items-end">
                                <div class="w-14 sm:w-20 bg-[#3665D8] rounded-t-sm transition-all duration-500" :style="{ height: ringkasanLaporan.archived + '%' }"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-around pt-5 text-xs font-medium text-gray-800">
                        <div class="flex items-center gap-2"><span class="w-3.5 h-3.5 rounded-full bg-[#FBE84E]"></span><span>Pending</span></div>
                        <div class="flex items-center gap-2"><span class="w-3.5 h-3.5 rounded-full bg-[#0A7B3E]"></span><span>Accepted</span></div>
                        <div class="flex items-center gap-2"><span class="w-3.5 h-3.5 rounded-full bg-[#3665D8]"></span><span>Archived</span></div>
                    </div>
                </div>

                <!-- Backend SetUp Area -->
                <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100">
                    <div class="flex items-center gap-3 pb-4 border-b border-gray-200 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h2 class="text-lg font-medium text-gray-900">Aktivitas Terbaru</h2>
                    </div>

                    <div class="max-h-56 overflow-y-auto divide-y divide-gray-100 pr-1">
                        <div v-for="akt in aktivitasTerbaru" :key="akt.id" class="py-4 flex items-center justify-between gap-4 hover:bg-gray-50 px-2 rounded-xl cursor-pointer">
                            <div class="flex items-center gap-4">
                                <div :class="akt.warnaBg" class="w-11 h-11 rounded-full text-white flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ akt.judul }}</p>
                                    <p class="text-xs text-gray-500">{{ akt.subjudul }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 text-gray-500 shrink-0">
                                <span class="text-xs">{{ akt.waktu }}</span>
                                <span class="text-sm font-bold">›</span>
                            </div>
                        </div>
                        <div v-if="aktivitasTerbaru.length === 0" class="py-8 text-center text-xs text-gray-500">
                            Belum ada aktivitas terbaru.
                        </div>
                    </div>
                </div>

            </div>

            <!-- Backend SetUp Area -->
            <div class="lg:col-span-5 bg-white rounded-3xl p-7 shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100 flex flex-col justify-between">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-8">
                    <h2 class="text-xl font-semibold text-gray-900">Statistik Divisi</h2>
                    <div class="flex items-center gap-2">
                        <button @click="ubahFilterDivisi('30 Hari')" :class="filterDivisi === '30 Hari' ? 'bg-[#3665D8] text-white' : 'bg-white text-[#3665D8] border border-gray-200'" class="text-xs font-medium px-4 py-1.5 rounded-full">30 Hari</button>
                        <button @click="ubahFilterDivisi('Custom')" :class="filterDivisi === 'Custom' ? 'bg-[#3665D8] text-white' : 'bg-white text-[#3665D8] border border-gray-200'" class="text-xs font-medium px-4 py-1.5 rounded-full">Custom</button>
                    </div>
                </div>

                <div class="flex justify-center my-6">
                    <div class="w-56 h-56 rounded-full shadow-inner transition-all duration-500" :style="{ background: gayaPieChart }"></div>
                </div>

                <div class="flex flex-col gap-5 mt-8 pt-2">
                    <div v-for="divisi in statistikDivisi" :key="divisi.nama" class="flex items-center justify-between">
                        <div class="flex items-center gap-3.5">
                            <span :class="divisi.warna" class="w-5 h-5 rounded-full shrink-0"></span>
                            <span class="text-sm font-medium text-gray-800">{{ divisi.nama }}</span>
                        </div>
                        <span class="text-xs font-medium text-gray-600">{{ divisi.persen }}%</span>
                    </div>
                </div>
            </div>

        </div>

    </AdminLayout>
</template>