<script setup>
import { Icon } from "@iconify/vue";
import { ref } from "vue";
import { router } from "@inertiajs/vue3";
import { toast } from "vue3-toastify";

const props = defineProps({
    id: {
        type: Number,
        required: true
    },
    routes: String,
});

const showPopup = ref(false);

const confirmDelete = () => {
    router.delete(route(props.routes, props.id), {
    });
};
</script>

<template>
    <div class="relative inline-block">
        <!-- Trigger Button -->
        <button @click="showPopup = true" class="button2 bg-rose-500 hover:bg-rose-600">
            <Icon icon="mdi:trash" class="size-6" />
        </button>

        <!-- Confirmation Popup -->
        <div v-show="showPopup" class="fixed inset-0 bg-black/30 backdrop-blur-sm z-50 grid place-items-center">
            <div class="bg-white rounded-lg p-6 w-full max-w-sm mx-4 border border-gray-200">
                <div class="my-4 text-center">
                    <Icon icon="mdi:alert-circle-outline" class="mx-auto size-12 text-amber-500" />
                    <h3 class="text-lg font-semibold mt-2">Konfirmasi Hapus</h3>
                    <p class="text-gray-600 mt-2">Yakin ingin menghapus data ini?</p>
                </div>
                <div class="flex justify-center gap-3 mt-6">
                    <button @click="showPopup = false"
                        class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded border border-gray-300">
                        Batal
                    </button>
                    <button @click="confirmDelete" class="px-4 py-2 bg-red-500 text-white hover:bg-red-600 rounded">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
