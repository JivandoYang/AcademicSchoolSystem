<script setup>
import { Icon } from '@iconify/vue/dist/iconify.js';
import logo from '../../assets/logo.png';
const emit = defineEmits(['toggle-sidebar']);
const props = defineProps({
    username: String,
    foto: String,
});

</script>

<template>
    <div class="font-poppins shadow-lg relative z-40 bg-white">
        <nav class="px-5 py-3 flex-center text-primary font-bold ">
            <div class="flex-center -ml-2 mr-17">
                <img class="w-14 h-10" :src="logo" alt="">
                <h2 class="text-2xl leading-none">Witama</h2>
            </div>
            <div class="flex-center flex-1 justify-end sm:justify-between">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    @click="emit('toggle-sidebar')" stroke="currentColor" class="size-9 cursor-pointer">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <div class="hidden sm:flex items-center space-x-5">
                    <h3 class="text-lg mr-3">{{ username }}</h3> <!-- Menampilkan username -->
                    <img v-if="foto" class="size-10 rounded-full" :src="foto ? `/storage/${foto}` : ''"  alt="Foto Profil">
                    <Icon v-else icon="gg:profile" class="size-10 text-primary" />
                </div>
            </div>
        </nav>
    </div>
</template>
