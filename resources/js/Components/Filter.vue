<script setup>
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { Icon } from "@iconify/vue";

const props = defineProps({
    options1: Array,      // mapel options: { id_mapel, nama_pelajaran }
    options2: Array,      // kelas options: { nama_kelas }
    nama1: String,
    nama2: String,
    filters: Object,
    routes: String,
    withSearch: {
        type: Boolean,
        default: false
    },
    searchPlaceholder: {
        type: String,
        default: 'Search...'
    },
    withStatusToggle: {
        type: Boolean,
        default: false
    }
});

const filterModel1 = ref([]);
const filterModel2 = ref([]);
const searchModel = ref('');
const localFilterStatus = ref(props.filters?.filter_status ?? 'new');
const isOpen = ref(false);
const lastParams = ref({});

// Initialize filterModel1 & filterModel2 from props.filters
// filterModel1 untuk id_mapel, filterModel2 untuk nama_kelas
if (props.filters) {
    if (props.filters.id_mapel) {
        filterModel1.value = props.filters.id_mapel.split(',');
    }
    if (props.filters.nama_kelas) {
        filterModel2.value = props.filters.nama_kelas.split(',');
    }
}

const toggleFilter = () => {
    localFilterStatus.value = localFilterStatus.value === 'old' ? 'new' : 'old';
};

const applyFilter = debounce(() => {
    const currentParams = {};

    if (filterModel1.value.length) {
        currentParams.id_mapel = filterModel1.value.join(',');
    }
    if (filterModel2.value.length) {
        currentParams.nama_kelas = filterModel2.value.join(',');  // ganti key jadi nama_kelas
    }
    if (props.withSearch && searchModel.value.trim()) {
        currentParams.search = searchModel.value.trim();
    }

    currentParams.filter_status = localFilterStatus.value;

    const currentJSON = JSON.stringify(currentParams);
    const lastJSON = JSON.stringify(lastParams.value);

    if (currentJSON === lastJSON) return;

    lastParams.value = currentParams;

    router.get(route(props.routes), currentParams, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}, 700);

watch([filterModel1, filterModel2, searchModel, localFilterStatus], applyFilter);

const toggle = () => {
    isOpen.value = !isOpen.value;
};
</script>

<template>
    <div class="flex-center gap-2">
        <input v-if="withSearch" id="search" name="search" type="search"
            class="h-full border rounded pl-2 py-1 text-sm" :placeholder="searchPlaceholder"
            v-model="searchModel" />

        <div class="relative inline-block text-left">
            <button @click="toggle" type="button"
                class="cursor-pointer flex-center button bg-btnpurple hover:bg-btnpurpledark">
                <span>Filter Data</span>
                <Icon icon="mdi:filter" class="size-6 ml-1.5" />
            </button>

            <div v-show="isOpen"
                class="absolute z-30 sm:right-0 sm:left-auto mt-2 w-72 p-4 bg-white border border-gray-300 rounded shadow-lg space-y-4">

                <!-- Filter 1 (Mapel) -->
                <div v-if="options1 && options1.length > 0">
                    <h3 class="font-semibold text-sm mb-1">{{ nama1 }}</h3>
                    <div class="flex flex-col gap-1 max-h-48 overflow-auto">
                        <label v-for="(option, index) in options1" :key="`${nama1}-${index}`">
                            <input type="checkbox" :name="`${nama1}-${index}`" :id="`${nama1}-${index}`"
                                :value="option.id_mapel" v-model="filterModel1" />
                            <span class="ml-1 text-sm">{{ option.nama_pelajaran }}</span>
                        </label>
                    </div>
                </div>

                <!-- Filter 2 (Kelas) -->
                <div v-if="options2 && options2.length > 0">
                    <h3 class="font-semibold text-sm mb-1">{{ nama2 }}</h3>
                    <div class="flex flex-col gap-1 max-h-32 overflow-auto">
                        <label v-for="(option, index) in options2" :key="`${nama2}-${index}`">
                            <input :name="`${nama2}-${index}`" :id="`${nama2}-${index}`" type="checkbox"
                                :value="option.nama_kelas" v-model="filterModel2" />
                            <span class="ml-1 text-sm">{{ option.nama_kelas }}</span>
                        </label>
                    </div>
                </div>

                <div v-if="withStatusToggle">
                    <h3 class="font-semibold text-sm mb-1">Status Data</h3>
                    <label class="relative inline-flex items-center cursor-pointer w-20 h-8 select-none">
                        <input type="checkbox" class="sr-only peer" :checked="localFilterStatus === 'new'" @change="toggleFilter" />
                
                        <div class="w-full h-full bg-red-500 rounded-full peer-checked:bg-blue-600 relative
                                    after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                                    after:bg-white after:rounded-full after:h-7 after:w-7 after:transition-all
                                    peer-checked:after:translate-x-12"></div>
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
            </div>
        </div>
    </div>
</template>
