<script setup>
import { Link } from '@inertiajs/vue3';

const langkahAspirasi = [
    {
        nomor: 1,
        judul: 'Pilih Kategori Aspirasi',
        deskripsi: 'Tentukan divisi yang paling sesuai dengan saranmu. Mulai dari Kesiswaan, Sarana & Prasarana, Kurikulum atau Hubungan Masyarakat.'
    },
    {
        nomor: 2,
        judul: 'Tulis Aspirasi dengan Jelas',
        deskripsi: 'Sampaikan gagasan atau catatan perbaikan secara spesifik. Aspirasimu akan di kirim secara anonim.'
    },
    {
        nomor: 3,
        judul: 'Kirim & Masuk Tahap Rekap',
        deskripsi: 'Aspirasimu langsung tersimpan di sistem untuk direkap secara berkala sebagai bahan pertimbangan dan evaluasi.'
    }
];
</script>

<template>
    <div class="bg-gray-100 flex justify-center min-h-screen font-sans">
        <div class="w-full max-w-md bg-[#2A3382] min-h-screen flex flex-col justify-between overflow-x-hidden shadow-xl">
            <div class="bg-white rounded-b-[50%] -mx-16 px-20 pt-10 pb-12 flex flex-col items-center text-center shadow-md">
                
                <img 
                    src="/images/logo.png" 
                    alt="Logo Smea" 
                    class="w-32 h-32 object-contain mx-auto mb-5"
                />

                <h1 class="text-xl font-bold text-gray-900 mb-2 tracking-tight">
                    Cara Menyampaikan Aspirasi
                </h1>

                <p class="text-xs text-gray-500 max-w-xs leading-relaxed">
                    Cukup tiga langkah singkat untuk menyalurkan ide dan masukanmu.
                </p>

            </div>

            <div class="px-6 py-8 flex flex-col gap-5">
                
                <div 
                    v-for="item in langkahAspirasi" 
                    :key="item.nomor"
                    class="bg-[#EAECEF] rounded-3xl p-6 shadow-sm flex flex-col items-start text-left"
                >
                    <div class="w-10 h-10 rounded-full bg-[#2A3382] text-white font-semibold text-sm flex items-center justify-center mb-4">
                        {{ item.nomor }}
                    </div>

                    <h2 class="text-lg font-semibold text-gray-900 mb-2 leading-snug">
                        {{ item.judul }}
                    </h2>

                    <p class="text-xs text-gray-600 leading-relaxed">
                        {{ item.deskripsi }}
                    </p>
                </div>

                <div class="pt-3 pb-4">
                    <Link 
                        href="/form" 
                        class="w-full bg-white hover:bg-gray-100 active:scale-[0.98] text-[#2A3382] font-semibold text-sm py-4 px-6 rounded-2xl shadow-lg text-center block transition duration-200"
                    >
                        Tulis Masukan Sekarang
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>