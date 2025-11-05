<script setup>
import { Icon } from '@iconify/vue'
import { ref } from 'vue'

const isOpen = ref(false)

const togglePopup = () => {
    isOpen.value = !isOpen.value
}
</script>

<template>
    <!-- Trigger Button -->
    <button @click="togglePopup" class="button2 bg-green-500 hover:bg-green-600">
        <Icon icon="material-symbols:info-outline" class="size-6" />
    </button>
    <!-- Popup -->
    <div v-show="isOpen" class="fixed inset-0 bg-black/30 backdrop-blur-sm z-50 grid place-items-center p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto p-8">
            <!-- Header -->
            <div class="top-0 bg-white flex justify-between items-center border-b pb-3 border-tborder mb-3">
                <h3 class="text-xl font-bold text-primary">
                    <slot name="title">Detail</slot>
                </h3>
            </div>

            <!-- Content -->
            <div class="w-full text-left space-y-4">
                <slot></slot>
            </div>

            <!-- Footer -->
            <div class="bottom-0 bg-white flex justify-end">
                <button @click="togglePopup"
                    class="px-4 py-2 bg-rose-500 hover:bg-rose-600 text-white font-bold rounded-md">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</template>