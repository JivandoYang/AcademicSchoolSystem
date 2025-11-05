<script setup>
import { computed, ref, watch,onMounted,onBeforeUnmount } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import Navbar from '@/components/Navbar.vue';
import Sidebar from '@/components/Sidebar.vue';
import { toast } from 'vue3-toastify';

const page = usePage();

const showToast = () => {
    const { message, status } = page.props.flash;
    if (!message) return;
    
    const toastMethods = {
        success: toast.success,
        error: toast.error,
        warning: toast.warning,
        info: toast.info
    };
    
    toastMethods[status]?.(message) || toast(message);
};

watch(() => page.props.flash, showToast, { deep: true, immediate: true });


// Ambil data user dari session yang dibagikan oleh backend
const user = computed(() => page.props.auth.user ?? null);
const role = computed(() => user.value?.role || 'guest');
const username = computed(() => user.value?.username || '');
const foto = computed(() => user.value?.foto || null);

const isSidebarOpen = ref(true);

const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value;
};

onMounted(() => {
    const isLargeScreen = window.innerWidth >= 640;
    isSidebarOpen.value = isLargeScreen;
    window.addEventListener('resize', handleResize);
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', handleResize);
});

const handleResize = () => {
    const isLargeScreen = window.innerWidth >= 640;
    isSidebarOpen.value = isLargeScreen;
};


// Melacak path URL saat ini
const currentPath = ref(window.location.pathname);

router.on('navigate', () => {
    currentPath.value = window.location.pathname;
});

// Menentukan apakah layout admin perlu ditampilkan
const showAdminLayout = computed(() => {
    const adminPaths = ['/siswa', '/admin', '/guru'];
    return adminPaths.some(path => currentPath.value.startsWith(path));
});
</script>

<template>
    <div class="h-screen flex flex-col">
        <template v-if="showAdminLayout">
            <!-- Kirim username (dan foto jika perlu) ke Navbar -->
            <Navbar :username="username" :foto="foto" @toggle-sidebar="toggleSidebar" />
            <div class="flex flex-1 relative">
                <Sidebar :isOpen="isSidebarOpen" :role="role" :current-url="currentPath"/>
                <div class="p-4 bg-secondary flex-1 overflow-auto">
                    <slot></slot>
                </div>
            </div>
        </template>
        <template v-else>
            <slot></slot>
        </template>
    </div>
</template>
