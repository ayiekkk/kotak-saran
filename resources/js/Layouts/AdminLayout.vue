<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

defineProps({
    halamanAktif: String
});

const page = usePage();

// Backend SetUp Area
onMounted(() => {
    const sudahLogin = localStorage.getItem('admin_sudah_login');
    const authBackend = page.props.auth?.user;

    if (!authBackend && sudahLogin !== 'true') {
        router.visit('/login');
    }
});

// Backend SetUp Area
const admin = computed(() => page.props.auth?.user || {
    name: 'Ulfi Rachma Amzi',
    role: 'Administrator BK'
});

// Backend SetUp Area
const badgeMailbox = computed(() => page.props.jumlahMailbox ?? 0);

const statusTersimpan = localStorage.getItem('sidebar_admin_terbuka');
const sidebarTerbuka = ref(statusTersimpan !== null ? statusTersimpan === 'true' : true);

watch(sidebarTerbuka, (nilaiBaru) => {
    localStorage.setItem('sidebar_admin_terbuka', nilaiBaru);
});

const mobileMenuTerbuka = ref(false);
const profilTerbuka = ref(false);

// Backend SetUp Area
const logoutAdmin = () => {
    localStorage.removeItem('admin_sudah_login');
    router.visit('/login');
};
</script>

<template>
    <div class="min-h-screen w-full bg-[#F8F9FB] flex font-sans text-gray-800 relative overflow-x-hidden">
        
        <div 
            v-if="mobileMenuTerbuka" 
            @click="mobileMenuTerbuka = false"
            class="fixed inset-0 z-40 bg-black/50 md:hidden transition-opacity"
        ></div>

        <aside 
            :class="[
                mobileMenuTerbuka ? 'translate-x-0 w-64 px-5' : '-translate-x-full md:translate-x-0',
                sidebarTerbuka ? 'md:w-64 md:px-5' : 'md:w-20 md:px-3 md:items-center'
            ]"
            class="fixed md:static inset-y-0 left-0 z-50 bg-white border-r border-gray-200 flex flex-col py-6 transition-all duration-300 shrink-0 select-none"
        >
            <div :class="sidebarTerbuka ? 'px-2 justify-between' : 'md:justify-center px-2 justify-between'" class="flex items-center mb-8">
                <button @click="sidebarTerbuka = !sidebarTerbuka" class="hidden md:block p-2 rounded-lg text-gray-700 hover:bg-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <button @click="mobileMenuTerbuka = false" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                    ✕
                </button>
            </div>

            <p :class="{ 'md:hidden': !sidebarTerbuka }" class="px-3 text-xs font-semibold text-gray-800 mb-3">Menu</p>

            <!-- Backend SetUp Area -->
            <nav class="flex flex-col gap-2 w-full">
                <Link 
                    href="/dashboard" 
                    @click="mobileMenuTerbuka = false"
                    :class="[
                        sidebarTerbuka ? 'md:px-4 md:py-3 md:rounded-full md:justify-start md:gap-3.5' : 'md:w-12 md:h-12 md:rounded-full md:justify-center md:mx-auto',
                        'px-4 py-3 rounded-full justify-start gap-3.5',
                        halamanAktif === 'dashboard' ? 'bg-[#2A3382] text-white shadow-sm' : 'text-gray-700 hover:bg-gray-100'
                    ]"
                    class="flex items-center text-sm font-medium transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <rect x="4" y="4" width="16" height="16" rx="3" />
                    </svg>
                    <span :class="{ 'md:hidden': !sidebarTerbuka }">Dashboard</span>
                </Link>

                <Link 
                    href="/dashboard/mailbox" 
                    @click="mobileMenuTerbuka = false"
                    :class="[
                        sidebarTerbuka ? 'md:px-4 md:py-3 md:rounded-full md:justify-between' : 'md:w-12 md:h-12 md:rounded-full md:justify-center md:mx-auto',
                        'px-4 py-3 rounded-full justify-between',
                        halamanAktif === 'mailbox' ? 'bg-[#2A3382] text-white shadow-sm' : 'text-gray-700 hover:bg-gray-100'
                    ]"
                    class="flex items-center text-sm font-medium transition-colors"
                >
                    <div class="flex items-center gap-3.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                        </svg>
                        <span :class="{ 'md:hidden': !sidebarTerbuka }">Mailbox</span>
                    </div>
                    <!-- Backend SetUp Area -->
                    <span 
                        :class="[
                            { 'md:hidden': !sidebarTerbuka },
                            halamanAktif === 'mailbox' ? 'bg-white text-[#2A3382]' : 'bg-[#3665D8] text-white'
                        ]"
                        class="text-[11px] font-bold w-6 h-6 rounded-full flex items-center justify-center"
                    >
                        {{ badgeMailbox }}
                    </span>
                </Link>

                <Link 
                    href="/dashboard/laporanaktif" 
                    @click="mobileMenuTerbuka = false"
                    :class="[
                        sidebarTerbuka ? 'md:px-4 md:py-3 md:rounded-full md:justify-start md:gap-3.5' : 'md:w-12 md:h-12 md:rounded-full md:justify-center md:mx-auto',
                        'px-4 py-3 rounded-full justify-start gap-3.5',
                        halamanAktif === 'laporan-aktif' ? 'bg-[#2A3382] text-white shadow-sm' : 'text-gray-700 hover:bg-gray-100'
                    ]"
                    class="flex items-center text-sm font-medium transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" />
                    </svg>
                    <span :class="{ 'md:hidden': !sidebarTerbuka }">Laporan Aktif</span>
                </Link>

                <Link 
                    href="/dashboard/riwayatrekap" 
                    @click="mobileMenuTerbuka = false"
                    :class="[
                        sidebarTerbuka ? 'md:px-4 md:py-3 md:rounded-full md:justify-start md:gap-3.5' : 'md:w-12 md:h-12 md:rounded-full md:justify-center md:mx-auto',
                        'px-4 py-3 rounded-full justify-start gap-3.5',
                        halamanAktif === 'riwayat-rekap' ? 'bg-[#2A3382] text-white shadow-sm' : 'text-gray-700 hover:bg-gray-100'
                    ]"
                    class="flex items-center text-sm font-medium transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm6 3a1 1 0 00-1 1v2H7l3 3 3-3h-2V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span :class="{ 'md:hidden': !sidebarTerbuka }">Riwayat Rekap</span>
                </Link>
            </nav>

            <p :class="{ 'md:hidden': !sidebarTerbuka }" class="px-3 text-xs font-semibold text-gray-800 mt-7 mb-3">Master Data</p>
            <div v-if="!sidebarTerbuka" class="hidden md:block my-4 border-t border-gray-200 w-8 mx-auto"></div>

            <!-- Backend SetUp Area -->
            <nav class="flex flex-col gap-2 w-full">
                <Link 
                    href="/dashboard/divisi" 
                    @click="mobileMenuTerbuka = false"
                    :class="[
                        sidebarTerbuka ? 'md:px-4 md:py-3 md:rounded-full md:justify-start md:gap-3.5' : 'md:w-12 md:h-12 md:rounded-full md:justify-center md:mx-auto',
                        'px-4 py-3 rounded-full justify-start gap-3.5',
                        halamanAktif === 'divisi' ? 'bg-[#2A3382] text-white shadow-sm' : 'text-gray-700 hover:bg-gray-100'
                    ]"
                    class="flex items-center text-sm font-medium transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span :class="{ 'md:hidden': !sidebarTerbuka }">Divisi</span>
                </Link>
            </nav>
        </aside>
        <div class="flex-1 flex flex-col min-w-0">
            
            <header class="h-16 sm:h-20 bg-white border-b border-gray-200 px-4 sm:px-8 flex items-center justify-between md:justify-end relative">
                
                <button @click="mobileMenuTerbuka = true" class="md:hidden p-2 rounded-lg text-gray-700 hover:bg-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Backend SetUp Area -->
                <button @click="profilTerbuka = !profilTerbuka" class="flex items-center gap-2.5 sm:gap-3.5 hover:bg-gray-50 p-1.5 sm:p-2 rounded-xl text-left">
                    <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-[#2A3382] text-white flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-bold text-gray-900 leading-tight">{{ admin.name }}</p>
                        <p class="text-[11px] sm:text-xs text-gray-500">{{ admin.role }}</p>
                    </div>
                </button>

                <!-- Backend SetUp Area -->
                <div v-if="profilTerbuka" class="absolute top-3 right-4 sm:right-6 z-50 w-72 bg-[#EAECEF] rounded-3xl shadow-2xl p-6 flex flex-col items-center text-center border border-gray-200">
                    <button @click="profilTerbuka = false" class="self-end text-gray-600 hover:text-gray-900 p-1">✕</button>
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-[#2A3382] text-white flex items-center justify-center mb-4 shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 sm:h-12 sm:w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900">{{ admin.name }}</h3>
                    <p class="text-xs text-gray-500 mb-6">{{ admin.role }}</p>
                    <button @click="logoutAdmin" class="w-full bg-[#3665D8] hover:bg-[#2851b8] text-white font-medium text-sm py-3 px-4 rounded-xl shadow-sm">
                        Keluar
                    </button>
                </div>

            </header>

            <!-- Backend SetUp Area -->
            <main class="p-4 sm:p-6 md:p-8 flex flex-col gap-6 max-w-7xl w-full mx-auto">
                <slot />
            </main>

        </div>
    </div>
</template>