<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="bg-gray-100 flex justify-center min-h-screen font-sans">
        <div class="w-full max-w-md bg-[#2A3382] min-h-screen flex flex-col justify-between overflow-hidden shadow-xl">
            <div class="h-14 w-full flex-shrink-0"></div>
            <div class="bg-white flex-1 rounded-t-[50%] rounded-b-[50%] -mx-20 px-24 py-12 flex flex-col items-center justify-center text-center shadow-inner">
                
                <img 
                    src="/images/logo.png" 
                    alt="Logo Smea" 
                    class="w-36 h-36 object-contain mx-auto mb-6"
                />

                <h1 class="text-xl font-bold text-gray-900 mb-3 tracking-tight">
                    Terima Kasih Atas Partisipasi Anda
                </h1>

                <p class="text-xs text-gray-600 leading-relaxed mb-8 max-w-xs">
                    Aspirasi dan saran telah berhasil dikirimkan serta akan menjadi bahan evaluasi dan pertimbangan lebih lanjut.
                </p>

                <div class="w-full flex items-center justify-center gap-3">
                    <Link 
                        href="/form" 
                        class="flex-1 bg-[#2A3382] hover:bg-[#1f2663] active:scale-[0.98] text-white font-medium text-xs py-3.5 px-3 rounded-xl shadow-md transition duration-200 text-center"
                    >
                        Kirim Aspirasi Lain
                    </Link>

                    <Link 
                        href="/" 
                        class="flex-1 bg-[#2A3382] hover:bg-[#1f2663] active:scale-[0.98] text-white font-medium text-xs py-3.5 px-3 rounded-xl shadow-md transition duration-200 text-center"
                    >
                        Kembali ke Beranda
                    </Link>
                </div>

            </div>
            <div class="h-14 w-full flex-shrink-0"></div>
        </div>
    </div>
</template>