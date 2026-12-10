<script setup>
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';

const dropdownTerbuka = ref(false);
const tampilKonfirmasi = ref(false);

// Backend SetUp Area
const daftarKategori = [
    'Kesiswaan',
    'Sarana & Prasarana',
    'Kurikulum',
    'Humas',
    'Tidak Mengetahui'
];

// Backend SetUp Area
const form = useForm({
    judul: '',
    kategori: '',
    deskripsi: ''
});

const pilihKategori = (item) => {
    form.kategori = item;
    dropdownTerbuka.value = false;
};

const bukaKonfirmasi = () => {
    if (!form.kategori) return alert('Silakan pilih kategori divisi terlebih dahulu.');
    if (!form.deskripsi.trim()) return alert('Silakan isi deskripsi aspirasi Anda.');
    tampilKonfirmasi.value = true;
};

// Backend SetUp Area
const prosesKirim = () => {
    tampilKonfirmasi.value = false;
    router.visit('/sent');
};
</script>

<template>
    <div class="bg-gray-100 flex justify-center min-h-screen font-sans">
        <div class="w-full max-w-md bg-white min-h-screen flex flex-col justify-between relative overflow-hidden shadow-xl">
            <div class="absolute -top-24 -right-20 w-72 h-48 bg-[#2A3382] rounded-bl-[100%] pointer-events-none"></div>
            <div class="relative z-10 px-6 pt-16 pb-8 flex flex-col items-center">
                <img src="/images/logo.png" alt="Logo Smea" class="w-32 h-32 object-contain mx-auto mb-5" />
                
                <h1 class="text-xl font-bold text-gray-900 mb-2.5 text-center">Suaramu Berarti di Sini.</h1>
                <p class="text-xs text-gray-600 text-center leading-relaxed mb-7 max-w-xs">
                    Sampaikan ide, saran, dan aspirasimu seputar lingkungan, fasilitas, maupun kegiatan belajar secara terbuka dan konstruktif.
                </p>

                <!-- Backend SetUp Area -->
                <form @submit.prevent="bukaKonfirmasi" class="w-full flex flex-col gap-5">
                    <div class="relative">
                        <label class="absolute -top-2.5 left-3 bg-white px-1.5 text-[11px] font-medium text-gray-500">Judul (opsional)</label>
                        <div class="flex items-center border border-gray-400 rounded-md px-3.5 py-3 focus-within:border-[#2A3382]">
                            <input v-model="form.judul" type="text" placeholder="Judul Singkat Aspirasi" class="w-full text-sm text-gray-800 placeholder-gray-500 focus:outline-none" />
                            <button v-if="form.judul" @click="form.judul = ''" type="button" class="text-gray-500 ml-2">✕</button>
                        </div>
                    </div>

                    <div class="relative">
                        <label class="absolute -top-2.5 left-3 bg-white px-1.5 text-[11px] font-medium text-gray-500 z-20">Kategori</label>
                        <button type="button" @click="dropdownTerbuka = !dropdownTerbuka" class="w-full flex items-center justify-between border border-gray-400 rounded-md px-3.5 py-3 text-left bg-white">
                            <span :class="form.kategori ? 'text-gray-800 text-sm' : 'text-gray-500 text-sm'">
                                {{ form.kategori || 'Pilih divisi yang paling sesuai' }}
                            </span>
                            <span class="text-xs text-gray-700">▼</span>
                        </button>

                        <div v-if="dropdownTerbuka" class="absolute left-0 right-0 mt-1 bg-[#EAECEF] rounded-md shadow-lg border border-gray-200 py-2 z-30">
                            <button v-for="item in daftarKategori" :key="item" type="button" @click="pilihKategori(item)" class="w-full text-left px-4 py-3 text-sm text-gray-800 hover:bg-gray-200">
                                {{ item }}
                            </button>
                        </div>
                    </div>

                    <div>
                        <div class="relative">
                            <label class="absolute -top-2.5 left-3 bg-white px-1.5 text-[11px] font-medium text-gray-500">Deskripsi</label>
                            <div class="flex items-start border border-gray-400 rounded-md px-3.5 py-3 focus-within:border-[#2A3382]">
                                <textarea v-model="form.deskripsi" rows="1" maxlength="255" placeholder="Isi Aspirasi atau Saran" class="w-full text-sm text-gray-800 placeholder-gray-500 focus:outline-none resize-none"></textarea>
                                <button v-if="form.deskripsi" @click="form.deskripsi = ''" type="button" class="text-gray-500 ml-2">✕</button>
                            </div>
                        </div>
                        <div class="flex justify-between mt-1.5 px-0.5 text-[11px] text-gray-500">
                            <p>Maksimal 255 karakter. Gunakan bahasa yang sopan dan jelas.</p>
                            <span class="ml-2 shrink-0">{{ form.deskripsi.length }}/255</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#2A3382] hover:bg-[#1f2663] text-white font-medium text-sm py-3.5 rounded-xl shadow-md mt-1">
                        Kirim Aspirasi
                    </button>
                </form>

                <p class="text-[11px] italic text-gray-500 text-center leading-relaxed mt-5 max-w-xs">
                    *Identitas pengirim tidak ditampilkan. Aspirasi tercatat dan direkap secara berkala untuk bahan evaluasi.
                </p>
            </div>

            <div class="relative h-20 w-full pointer-events-none">
                <div class="absolute -bottom-16 -left-16 w-64 h-36 bg-[#2A3382] rounded-tr-[100%]"></div>
            </div>

            <!-- Backend SetUp Area -->
            <div v-if="tampilKonfirmasi" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-6">
                <div class="w-full max-w-[330px] bg-[#ECECEF] rounded-[28px] p-6 shadow-2xl text-left">
                    <h2 class="text-2xl font-normal text-gray-900 leading-snug mb-3.5">Kirim Aspirasi<br />Sekarang?</h2>
                    <p class="text-[13px] text-gray-600 leading-relaxed mb-7">
                        Pastikan isi aspirasi sudah jelas dan sesuai. Setelah dikirim, pesan akan langsung masuk ke daftar rekap dan tidak dapat diubah.
                    </p>
                    <div class="flex items-center justify-end gap-5">
                        <button type="button" @click="tampilKonfirmasi = false" class="text-[13px] font-semibold text-[#2A3382]">Periksa Kembali</button>
                        <button type="button" @click="prosesKirim" class="text-[13px] font-semibold text-[#2A3382]">Ya, Kirim Aspirasi</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>