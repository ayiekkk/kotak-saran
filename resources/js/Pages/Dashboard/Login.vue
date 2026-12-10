<script setup>
import { ref } from 'vue';
import { useForm, router, Link } from '@inertiajs/vue3';

const lihatSandi = ref(false);
const pesanError = ref('');

// Backend SetUp Area
const form = useForm({
    username: '',
    password: '',
    remember: false
});

// Backend SetUp Area
const prosesLogin = () => {
    pesanError.value = '';

    if (form.username === 'admin' && form.password === 'admin1234') {
        localStorage.setItem('admin_sudah_login', 'true');
        router.visit('/dashboard');
    } else {
        pesanError.value = 'Nama pengguna atau kata sandi salah!';
    }
};
</script>


<template>
    <div class="min-h-screen w-full bg-[#F4F6FA] relative overflow-hidden flex items-center justify-center font-sans px-6 sm:px-10 md:px-16 py-12">
        
        <div class="hidden md:block absolute -top-[28vw] -left-[9vw] w-[66vw] h-[66vw] min-w-[820px] min-h-[820px] rounded-full bg-gradient-to-br from-[#2B59C3] to-[#1A3180] pointer-events-none"></div>
        <div class="hidden md:block absolute bottom-[8vh] left-[33vw] w-[14vw] h-[14vw] min-w-[160px] min-h-[160px] max-w-[230px] max-h-[230px] rounded-full bg-gradient-to-tr from-[#192E78] to-[#2B59C3] shadow-xl pointer-events-none"></div>
        <div class="hidden md:block absolute -bottom-[14vw] -left-[6vw] w-[28vw] h-[28vw] min-w-[320px] min-h-[320px] rounded-full bg-gradient-to-tr from-[#264FB8] to-[#172B70] pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-20 md:-bottom-[10vw] md:-right-[6vw] w-64 h-64 md:w-[24vw] md:h-[24vw] rounded-full bg-gradient-to-tl from-[#264FB8] to-[#172B70] pointer-events-none"></div>

        <div class="relative z-10 w-full max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-12 items-center gap-10 md:gap-12">
            
            <div class="md:col-span-6 lg:col-span-7 text-center md:text-left">
                <h1 class="text-3xl sm:text-4xl md:text-[42px] lg:text-5xl font-bold uppercase tracking-wide leading-tight text-[#1D3587] md:text-white mb-4">
                    RUANG ASPIRASI<br />DAN SARAN SISWA
                </h1>
                <p class="text-lg sm:text-xl md:text-2xl lg:text-[26px] text-gray-600 md:text-blue-100 font-normal">
                    Portal Aspirasi Digital.
                </p>
            </div>

            <div class="md:col-span-6 lg:col-span-5 flex justify-center md:justify-end">
                <div class="w-full max-w-[420px] bg-white rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.08)] p-8 sm:p-10">
                    
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-1.5">Selamat Datang</h2>
                        <p class="text-xs sm:text-sm text-gray-500">Silakan masukkan detail akun Anda</p>
                    </div>

                    <!-- Backend SetUp Area -->
                    <div v-if="pesanError" class="mb-5 p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-600 font-medium">
                        {{ pesanError }}
                    </div>

                    <!-- Backend SetUp Area -->
                    <form @submit.prevent="prosesLogin" class="flex flex-col gap-6">
                        
                        <div class="flex items-center border-b border-gray-400 pb-2.5 focus-within:border-[#2A3382]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <input v-model="form.username" type="text" placeholder="Nama Pengguna" class="w-full text-sm text-gray-800 placeholder-gray-500 focus:outline-none bg-transparent" />
                        </div>

                        <div class="flex items-center border-b border-gray-400 pb-2.5 focus-within:border-[#2A3382]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <input 
                                v-model="form.password" 
                                :type="lihatSandi ? 'text' : 'password'" 
                                placeholder="Kata Sandi" 
                                class="w-full text-sm text-gray-800 placeholder-gray-500 focus:outline-none bg-transparent" 
                            />
                            <button 
                                type="button" 
                                @click="lihatSandi = !lihatSandi" 
                                class="text-gray-500 hover:text-gray-700 ml-2 focus:outline-none"
                                :title="lihatSandi ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                            >
                                <svg v-if="!lihatSandi" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>

                        <div class="flex items-center justify-between text-xs mt-1">
                            <label class="flex items-center gap-2 cursor-pointer text-gray-700 select-none">
                                <input v-model="form.remember" type="checkbox" class="w-4 h-4 rounded accent-[#2A3382] cursor-pointer" />
                                <span>Ingat saya</span>
                            </label>
                            <!-- Backend SetUp Area -->
                            <Link href="/lupa-sandi" class="text-gray-600 hover:text-[#2A3382] hover:underline">Lupa kata sandi?</Link>
                        </div>

                        <button type="submit" class="w-full bg-[#2A3382] hover:bg-[#1f2663] active:scale-[0.99] text-white font-medium text-sm py-3.5 rounded-xl shadow-md transition duration-200 mt-2">
                            Masuk
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>
</template>