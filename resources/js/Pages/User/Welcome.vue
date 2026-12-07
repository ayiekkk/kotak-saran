<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="bg-gray-100 flex justify-center min-h-screen font-sans">
        <div class="w-full max-w-md bg-[#2A3382] min-h-screen flex flex-col justify-between overflow-hidden shadow-xl">
            <div class="h-30 w-full flex-shrink-0"></div>
            <div class="bg-white flex-1 rounded-t-[50%] -mx-16 px-20 pt-10 pb-12 flex flex-col items-center text-center shadow-inner">

                <div class="mb-6">
                    <img 
                        src="/images/logo.png" 
                        alt="Logo Smea" 
                        class="w-36 h-36 object-contain mx-auto"
                    />
                </div>

                <h1 class="text-xl font-bold text-gray-900 mb-3 tracking-tight">
                    Ruang Aspirasi & Saran Siswa
                </h1>

                <p class="text-sm text-gray-500 leading-relaxed mb-8 max-w-xs">
                    Bagikan saran, masukan, atau catatan perbaikanmu lewat kotak aspirasi digital. Cepat, praktis, dan anonim.
                </p>

                <Link 
                    href="/tutorial" 
                    class="w-full max-w-xs bg-[#2A3382] hover:bg-[#1f2663] active:scale-[0.98] text-white font-medium text-sm py-3.5 px-6 rounded-xl shadow-md transition duration-200 block"
                >
                    Mulai
                </Link>
            </div>
        </div>
    </div>
</template>