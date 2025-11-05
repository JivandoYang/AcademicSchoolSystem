<script setup>
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { debounce } from 'lodash';

const model = defineModel({
    type: null,
})

const props = defineProps({
    routes: String,
    routeParams: {
        type: Array,
        default: () => []
    },
    placeholder: {
        type: String,
        default: 'Search...'
    },
    filterStatus: {
        type: String,
        default: null
    },
    withStatusToggle: {
        type: Boolean,
        default: false
    }
});
const localFilterStatus = ref(props.filterStatus ?? 'new');
const toggleFilter = () => {
    localFilterStatus.value = localFilterStatus.value === 'old' ? 'new' : 'old';
};

watch([model, localFilterStatus], debounce(([search, status]) => {
    const params = { search };
    if (props.withStatusToggle) {
        params.filter_status = status;
    }
    router.get(route(props.routes, props.routeParams), params, { preserveState: true });
}, 500));
</script>

<template>
    <div class="flex-center sm:flex-row-reverse items-center gap-2">
        <!-- Search input -->
        <input type="search" class="h-full border rounded pl-2 py-1 text-sm" :placeholder="placeholder"
            v-model="model" />
        <!-- Toggle (hanya tampil jika withStatusToggle = true) -->
        <label v-if="withStatusToggle" class="relative inline-flex items-center cursor-pointer w-[84px] h-8 select-none">
            <input type="checkbox" class="sr-only peer" :checked="localFilterStatus === 'new'" @change="toggleFilter" />
            <div class="w-full h-full bg-red-500 rounded-full peer-checked:bg-blue-600 relative
                        after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                        after:bg-white after:rounded-full after:h-7 after:w-7 after:transition-all
                        peer-checked:after:translate-x-13"></div>
            <span
                class="absolute left-2.5 top-1.5 text-sm font-semibold text-white pointer-events-none transition-opacity duration-300"
                :class="localFilterStatus === 'new' ? 'opacity-100' : 'opacity-0'">
                Aktif
            </span>
            <span
                class="absolute right-2.5 top-1.5 text-sm font-semibold text-white pointer-events-none transition-opacity duration-300"
                :class="localFilterStatus === 'old' ? 'opacity-100' : 'opacity-0'">
                NAktif
            </span>
        </label>
    </div>
</template>
