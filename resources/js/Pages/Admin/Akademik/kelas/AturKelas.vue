<script setup>
import { ref, watch, computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';

const props = defineProps({
    tahunAjaranOptions: Array,
    kelasOptions: Array,
    kelasTujuanOptions: Array,
    selected: Object
});

const selectedTahunAjaran = ref(props.selected.id_tahun_ajaran);
const selectedKelas = ref(props.selected.id_kelas);
const selectedSiswa = ref([]);
const selectedKelasTujuan = ref(props.selected.id_kelas_tujuan);
const form = useForm({
    nis_list: [],
    id_kelas_baru: null
});

const namaKelasAwal = computed(() => {
    const kelas = props.kelasOptions.find(k => k.id_kelas === selectedKelas.value);
    return kelas ? kelas.nama_kelas : '-';
});

const namaKelasTujuan = computed(() => {
    const kelas = props.kelasTujuanOptions.find(k => k.id_kelas === selectedKelasTujuan.value);
    return kelas ? kelas.nama_kelas : '-';
});

// Computed properties untuk siswa
const siswaDiKelasAwal = computed(() => {
    if (!selectedKelas.value) return [];
    const kelas = props.kelasOptions.find(k => k.id_kelas === selectedKelas.value);
    return kelas?.siswa || [];
});

const siswaDiKelasTujuan = computed(() => {
    if (!selectedKelasTujuan.value) return [];
    const kelas = props.kelasTujuanOptions.find(k => k.id_kelas === selectedKelasTujuan.value);
    return kelas?.siswa || [];
});

// Watch untuk reload data
watch(selectedKelasTujuan, (newVal) => {
    router.get(route('admin.aturkelas.index'), {
        id_tahun_ajaran: selectedTahunAjaran.value,
        id_kelas: selectedKelas.value,
        id_kelas_tujuan: newVal
    }, {
        preserveState: true,
        replace: true
    });
});

watch([selectedTahunAjaran, selectedKelas], ([newTahun, newKelas]) => {
    router.get(route('admin.aturkelas.index'), {
        id_tahun_ajaran: newTahun,
        id_kelas: newKelas
    }, {
        preserveState: true,
        replace: true
    });
}, { deep: true });

// Submit form update
const submitUpdate = () => {
    form.nis_list = selectedSiswa.value;
    form.id_kelas_baru = selectedKelasTujuan.value;
    form.put(route('admin.aturkelas.update'), {
        preserveScroll: true,
        onSuccess: () => {
            selectedSiswa.value = [];
            form.reset();
            router.reload();
        }
    });
};

// Select all siswa
const selectAll = (e) => {
    if (e.target.checked) {
        selectedSiswa.value = siswaDiKelasAwal.value.map(s => s.nis);
    } else {
        selectedSiswa.value = [];
    }
};
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Akademik' },
            { name: 'Atur Kelas' }
        ]" />
        <h2 class="heading2">Atur Kelas</h2>
        <hr class="mb-5 border-1">
        <div>
            <div class="flex flex-col md:flex-row gap-3 mb-5">
                <div class="flex-center space-x-2">
                    <div>
                        <select v-model="selectedTahunAjaran"
                            class="p-2 bg-bgtheader border border-tborder rounded appearance-none text-sm">
                            <option value="">Pilih Tahun Ajaran</option>
                            <option v-for="ta in tahunAjaranOptions" :value="ta.id_tahun_ajaran"
                                :key="ta.id_tahun_ajaran">
                                {{ ta.nama_tahun_ajaran }} ({{ ta.semester }})
                            </option>
                        </select>
                        <p class="text-uploadformat text-xs font-medium mt-1.5">Tahun Ajaran</p>
                    </div>
                    <div>
                        <select v-model="selectedKelas" :disabled="!selectedTahunAjaran"
                            class="p-2 bg-bgtheader border border-tborder rounded w-full appearance-none text-sm">
                            <option value="">Pilih Kelas</option>
                            <option v-for="kelas in kelasOptions" :value="kelas.id_kelas" :key="kelas.id_kelas">
                                {{ kelas.nama_kelas }}
                            </option>
                        </select>
                        <p class="text-uploadformat text-xs font-medium mt-1.5">Kelas Awal</p>
                    </div>
                </div>
                <span class="text-[#605E5E] font-semibold text-xs md:mt-3">Pindah Ke</span>
                <div>
                    <select v-model="selectedKelasTujuan"
                        class="p-2 bg-bgtheader border border-tborder rounded appearance-none text-sm">
                        <option value="">Pilih Kelas Tujuan</option>
                        <option v-for="kelas in kelasTujuanOptions" :value="kelas.id_kelas" :key="kelas.id_kelas">
                            {{ kelas.nama_kelas }}
                        </option>
                    </select>
                    <p class="text-uploadformat text-xs font-medium mt-1.5">Kelas Tujuan</p>
                </div>
            </div>
            <div class="flex flex-col md:flex-row gap-3 w-full">
                <div class="w-full md:max-w-1/2 max-h-96">
                    <h5 class="font-bold my-2 text-[#605E5E] text-sm">
                        Siswa di Kelas Awal : {{ namaKelasAwal }}
                    </h5>
                    <table class="w-full text-sm border border-tborder font-inter">
                        <thead
                            class="text-sm text-theadtext uppercase text-center border-b border-tborder bg-bgtheader">
                            <tr>
                                <th class="p-3 border-r border-tborder w-10">
                                    <input type="checkbox" @change="selectAll">
                                </th>
                                <th class="p-3 border-r border-tborder">NIS</th>
                                <th class="p-3 border-r border-tborder">Nama Siswa</th>
                            </tr>
                        </thead>
                        <tbody v-if="siswaDiKelasAwal.length">
                            <tr v-for="siswa in siswaDiKelasAwal" :key="siswa.nis" class="hover:bg-gray-50">
                                <td class="p-3 border-r border-tborder">
                                    <input type="checkbox" v-model="selectedSiswa" :value="siswa.nis">
                                </td>
                                <td class="p-3 border-r border-tborder w-16 text-center">{{ siswa.nis }}</td>
                                <td class="p-3 border-r border-tborder">{{ siswa.nama_siswa }}</td>
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <td colspan="3" class="p-3 border-r border-tborder font-semibold text-center">
                                    Tidak ada siswa</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="w-full md:max-w-1/2 max-h-96">
                    <h5 class="font-bold my-2 text-[#605E5E] text-sm">
                        Siswa di Kelas Tujuan : {{ namaKelasTujuan }}
                    </h5>
                    <table class="w-full text-sm border border-tborder font-inter">
                        <thead class="text-sm text-theadtext uppercase border-b border-tborder bg-bgtheader">
                            <tr>
                                <th class="p-3 border-r border-tborder">NIS</th>
                                <th class="p-3 border-r border-tborder">Nama Siswa</th>
                            </tr>
                        </thead>
                        <tbody v-if="siswaDiKelasTujuan.length">
                            <tr v-for="siswa in siswaDiKelasTujuan" :key="siswa.nis">
                                <td class="p-3 border-r border-tborder w-16 text-center">{{ siswa.nis }}</td>
                                <td class="p-3 border-r border-tborder">{{ siswa.nama_siswa }}</td>
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <td colspan="2" class="p-3 border-r border-tborder font-semibold text-center">
                                    Tidak ada siswa</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="flex-center space-x-3 items-end mt-4">
            <div v-if="selectedSiswa.length">
                <button @click="submitUpdate" :disabled="form.processing || !selectedKelasTujuan"
                    class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark"
                    :class="{ 'opacity-50': form.processing || !selectedKelasTujuan }">
                    <Icon icon="mdi:check-bold" class="size-6 mr-1.5" />
                    {{ form.processing ? 'Memproses...' : 'Atur Kelas' }}
                </button>
            </div>
        </div>
    </div>
</template>