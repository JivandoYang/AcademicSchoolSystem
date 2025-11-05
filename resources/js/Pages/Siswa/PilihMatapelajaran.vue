<script setup>
import { useForm } from '@inertiajs/vue3';
import { computed, onMounted } from 'vue';
import { toast } from 'vue3-toastify';

const props = defineProps({
    mapels: Array,
    terpilihMapelIds: Array, // <- tambahan
});

// Filter berdasarkan status
const matpelWajib = computed(() =>
    props.mapels.filter(m => m.status === 1)
);

const matpelOptional = computed(() =>
    props.mapels.filter(m => m.status === 0)
);

const form = useForm({
    matpel_ids: [],
});

onMounted(() => {
    const wajib = matpelWajib.value.map(m => m.id_mapel);
    form.matpel_ids = [...wajib, ...props.terpilihMapelIds];
});

const submitForm = () => {
    const totalMapel = form.matpel_ids.length;
    if (totalMapel < 20) {
        toast.error(`Jumlah mata pelajaran kurang dari 20. Sekarang: ${totalMapel}`);
        return;
    }
    if (totalMapel > 20) {
        toast.error(`Jumlah mata pelajaran melebihi 20. Sekarang: ${totalMapel}`);
        return;
    }
    form.post(route('siswa.storemapel'), {
        onError: (errors) => {
            const firstError = Object.values(errors)[0];
            if (firstError) toast.error(firstError);
        },
    });
};
</script>


<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full">
        <Breadcrumbs :trail="[
            { name: 'Pilih Mata pelajaran' }
        ]" />
        <h2 class="text-primary font-bold my-3 text-xl">Pilih Matapelajaran</h2>
        <!-- Tombol Submit -->
        <hr class="my-2.5 md:my-4 border-1">
        <div class="mb-2">
            <button @click="submitForm" :disabled="form.processing || props.terpilihMapelIds.length > 0"
                class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark self-start px-4 py-2 rounded" 
                :class="{ 'opacity-80': form.processing || props.terpilihMapelIds.length > 0 }">
                {{ props.terpilihMapelIds.length > 0
                    ? 'Anda sudah memilih mata pelajaran'
                    : (form.processing ? 'Menyimpan...' : 'Simpan Pilihan') }}
            </button>
        </div>
        <div class="flex flex-col md:flex-row gap-3 w-full">
            <!-- Matpel Wajib -->
            <div :class="['w-full', matpelOptional.length !== 0 ? 'md:w-1/2' : '']">
                <h5 class="font-bold mb-2 text-primary text-sm">Mata Pelajaran Wajib</h5>
                <table class="w-full text-sm border border-tborder font-inter">
                    <thead class="text-sm text-theadtext uppercase border-b border-tborder bg-bgtheader">
                        <tr>
                            <th class="p-3 border-r border-tborder w-10">No</th>
                            <th class="p-3 border-r border-tborder">Nama Mapel</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(mapel, i) in matpelWajib" :key="mapel.id_mapel" class="hover:bg-gray-50">
                            <td class="p-3 border-r border-tborder text-center">
                                {{ i + 1 }}
                            </td>
                            <td class="p-3 border-r border-tborder">{{ mapel.nama_pelajaran }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Matpel Pilihan -->
            <div v-show="matpelOptional.length != 0" class="w-full md:max-w-1/2">
                <h5 class="font-bold mb-2 text-primary text-sm">Mata Pelajaran Optional</h5>
                <table class="w-full text-sm border border-tborder font-inter">
                    <thead class="text-sm text-theadtext uppercase border-b border-tborder bg-bgtheader">
                        <tr>
                            <th class="p-3 border-r border-tborder w-10">#</th>
                            <th class="p-3 border-r border-tborder">Nama Mapel</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(mapel, i) in matpelOptional" :key="mapel.id_mapel">
                            <td class="p-3 border-r border-tborder text-center">
                                <input type="checkbox" :value="mapel.id_mapel" v-model="form.matpel_ids"
                                    :disabled="props.terpilihMapelIds.length > 0">
                            </td>
                            <td class="p-3 border-r border-tborder">{{ mapel.nama_pelajaran }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>