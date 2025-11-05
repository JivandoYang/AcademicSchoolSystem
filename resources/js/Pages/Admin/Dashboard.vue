<script setup>
import { ref, computed, watch } from 'vue';
import PresensiChart from '@/Components/PresensiChart.vue';
import NilaiKelas from '@/Components/NilaiKelas.vue';

const props = defineProps({
    counts: Array,
    presensiChart: Array, // Format: [{ id, label, data: [{ kelas, labels, data }] }]
    nilaiChart: Array     // Format: [{ id, label, data: [{ kelas, labels, data }] }]
});

// Selected filters
const selectedTahunAjaranPresensi = ref('');
const selectedKelas = ref('');

const selectedTahunAjaranNilai = ref('');
const selectedKelasNilai = ref('');

// === PRESENSI ===
const presensiDataBySelectedTahun = computed(() => {
    return props.presensiChart.find(item => item.id === selectedTahunAjaranPresensi.value)?.data || [];
});

const tahunAjaranPresensiOptions = computed(() => props.presensiChart);

const kelasOptions = computed(() => presensiDataBySelectedTahun.value.map(item => item.kelas));

const filteredPresensi = computed(() => {
    return presensiDataBySelectedTahun.value.find(item => item.kelas === selectedKelas.value);
});

const hasPresensi = computed(() => filteredPresensi.value?.labels?.length > 0);

// === NILAI ===
const nilaiDataBySelectedTahun = computed(() => {
    return props.nilaiChart.find(item => item.id === selectedTahunAjaranNilai.value)?.data || [];
});

const tahunAjaranNilaiOptions = computed(() => props.nilaiChart);

const kelasGroupOptions = computed(() => {
    const kelasSet = new Set(nilaiDataBySelectedTahun.value.map(item => item.kelas));
    const options = [];

    if ([...kelasSet].some(nama => nama.includes('10'))) {
        options.push({ label: 'Kelas 10', keyword: '10' });
    }
    if ([...kelasSet].some(nama => nama.includes('11'))) {
        options.push({ label: 'Kelas 11', keyword: '11' });
    }
    if ([...kelasSet].some(nama => nama.includes('12'))) {
        options.push({ label: 'Kelas 12', keyword: '12' });
    }

    return options;
});

const filteredNilaiChart = computed(() => {
    if (!selectedKelasNilai.value) return nilaiDataBySelectedTahun.value;
    return nilaiDataBySelectedTahun.value.filter(item => item.kelas.includes(selectedKelasNilai.value));
});

// === Auto Set Default Values ===
watch(tahunAjaranPresensiOptions, (options) => {
    if (options.length && !selectedTahunAjaranPresensi.value) {
        selectedTahunAjaranPresensi.value = options[0].id;
    }
}, { immediate: true });

watch(presensiDataBySelectedTahun, (data) => {
    if (data.length && !selectedKelas.value) {
        selectedKelas.value = data[0].kelas;
    }
}, { immediate: true });

watch(tahunAjaranNilaiOptions, (options) => {
    if (options.length && !selectedTahunAjaranNilai.value) {
        selectedTahunAjaranNilai.value = options[0].id;
    }
}, { immediate: true });

watch(kelasGroupOptions, (options) => {
    if (options.length && !selectedKelasNilai.value) {
        selectedKelasNilai.value = options[0].keyword;
    }
}, { immediate: true });

// ICON STYLES
const styles = [
    { icon: 'ic:baseline-people', icon_color: '#4379EE', color: 'bg-[#E5E4FF]' },
    { icon: 'mdi:google-classroom', icon_color: '#FEC53D', color: 'bg-[#FFF3D6]' },
    { icon: 'mdi:teacher', icon_color: '#4AD991', color: 'bg-[#D9F7E8]' },
    { icon: 'ri:admin-fill', icon_color: '#FF9871', color: 'bg-[#FFDED1]' },
];
</script>

<template>
    <div>
        <!-- Kartu jumlah -->
        <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-4">
            <div v-for="(item, index) in counts" :key="index"
                class="flex justify-between items-center py-2.5 px-4 bg-white rounded-md">
                <div class="mr-4">
                    <span class="text-[#817B7B] font-semibold text-sm">
                        Total {{ item.label }}
                    </span>
                    <h3 class="font-bold text-xl lg:text-2xl">{{ item.value }}</h3>
                </div>
                <div class="p-2.5 lg:p-3 rounded-lg" :class="`${styles[index].color}`">
                    <Icon :icon="styles[index].icon" :style="{ color: styles[index].icon_color }"
                        class="size-6 lg:size-7" />
                </div>
            </div>
        </div>

        <!-- Grafik Presensi -->
        <div class="w-full bg-white rounded-md px-4 py-3 mt-4">
            <div v-if="kelasOptions.length">
                <div class="flex justify-between items-center mb-4 gap-2 flex-wrap">
                    <div class="flex items-center gap-2">
                        <p class="font-semibold text-base">Presensi Kelas</p>
                    </div>
                    <div>
                        <select v-model="selectedTahunAjaranPresensi"
                            class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:outline-none focus:ring focus:border-blue-300 mr-2">
                            <option v-for="opt in props.presensiChart" :key="opt.id" :value="opt.id">
                                {{ opt.label }}
                            </option>
                        </select>
                        <select v-if="kelasOptions.length >= 1" v-model="selectedKelas"
                            class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:outline-none focus:ring focus:border-blue-300">
                            <option v-for="kelas in kelasOptions" :key="kelas" :value="kelas">
                                {{ kelas }}
                            </option>
                        </select>
                    </div>
                </div>
                <div>
                    <PresensiChart v-if="hasPresensi" :dataPresensi="[filteredPresensi]" />
                    <p v-else class="text-gray-500 text-sm">Data presensi tidak tersedia untuk kelas ini.</p>
                </div>
            </div>
            <div v-else class="bg-white overflow-hidden sm:rounded-lg p-6 text-center text-gray-500">
                Tidak ada data kelas yang memiliki data presensi.
            </div>
        </div>

        <!-- Grafik Nilai -->
        <div class="w-full bg-white rounded-md px-4 py-3 mt-4">
            <div v-if="props.nilaiChart && props.nilaiChart.length > 0">
                <div class="flex justify-between items-center mb-4 gap-2 flex-wrap">
                    <div class="flex items-center gap-2">
                        <p class="font-semibold text-base">Nilai Kelas</p>
                    </div>
                    <div>
                        <select v-model="selectedTahunAjaranNilai"
                            class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:outline-none focus:ring focus:border-blue-300 mr-2">
                            <option v-for="opt in props.nilaiChart" :key="opt.id" :value="opt.id">
                                {{ opt.label }}
                            </option>
                        </select>
                        <select v-if="kelasGroupOptions.length >= 1" v-model="selectedKelasNilai"
                            class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:outline-none focus:ring focus:border-blue-300">
                            <option v-for="opt in kelasGroupOptions" :key="opt.keyword" :value="opt.keyword">
                                {{ opt.label }}
                            </option>
                        </select>
                    </div>
                </div>
                <div class="bg-white sm:rounded-lg">
                    <NilaiKelas :chartData="filteredNilaiChart" />
                </div>
            </div>
            <div v-else class="bg-white overflow-hidden sm:rounded-lg p-6 text-center text-gray-500">
                Tidak ada data nilai untuk ditampilkan saat ini.
            </div>
        </div>
    </div>
</template>
