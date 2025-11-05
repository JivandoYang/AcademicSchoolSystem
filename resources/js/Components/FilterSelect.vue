<script setup>
import { ref, watch, onMounted, onBeforeUnmount } from 'vue'
import { router } from '@inertiajs/vue3'
import { Icon } from '@iconify/vue'

const props = defineProps({
    options1: Array,
    nama1: String,
    filters: Object,
    routes: String,
})

const filterModel = ref(props.filters.id_kelas || '')
const isOpen = ref(false)
const lastParams = ref({})

const applyFilter = () => {
    const params = {}
    if (filterModel.value) params.id_kelas = filterModel.value

    if (JSON.stringify(params) === JSON.stringify(lastParams.value)) return
    lastParams.value = params

    router.get(route(props.routes), params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })

    // ✅ Tutup dropdown setelah apply
    isOpen.value = false
}

watch(filterModel, applyFilter)

const toggle = () => {
    isOpen.value = !isOpen.value
}

// ✅ Deteksi klik luar dropdown
const dropdownRef = ref(null)
const handleClickOutside = (event) => {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
        isOpen.value = false
    }
}

onMounted(() => {
    document.addEventListener('click', handleClickOutside)
})
onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside)
})
</script>

<template>
    <div class="relative inline-block text-left" ref="dropdownRef">
        <button @click="toggle" type="button"
            class="cursor-pointer flex-center button bg-emerald-500 hover:bg-emerald-600 px-4 py-2 rounded">
            <span>Select {{ nama1 }}</span>
            <Icon icon="bxs:down-arrow" class="ml-1.5 my-1" />
        </button>
        <div v-show="isOpen"
            class="absolute z-30 sm:right-0 sm:left-auto mt-2 w-64 p-4 bg-white border border-gray-300 rounded shadow-lg space-y-2">
            <h3 class="font-semibold">{{ nama1 }}</h3>
            <label v-for="opt in options1" :key="opt.id_kelas" class="block">
                <input type="radio" :value="opt.id_kelas" v-model="filterModel" class="mr-2" />
                {{ opt.label }}
            </label>
        </div>
    </div>
</template>
