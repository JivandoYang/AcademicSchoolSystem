<script setup>
import { Icon } from "@iconify/vue";
import RestartIcon from "@/components/RestartIcon.vue";
import InputSelect from "@/Components/InputSelect.vue";
import { useForm, router } from "@inertiajs/vue3";
import { watch } from "vue";
import { toast } from "vue3-toastify";

const props = defineProps({
    mapelSiswaGuru: Object,
    mapelOptions: Array,
    guruOptions: Array,
    selectedMapel: [String, Number],
});

const form = useForm({
    nis: props.mapelSiswaGuru.nis,
    id_kelas: props.mapelSiswaGuru.kelas.id_kelas,
    id_mapel: props.selectedMapel !== '' ? props.selectedMapel : props.mapelSiswaGuru.mapel.id_mapel,
    id_guru: props.mapelSiswaGuru.guru.id_guru,
});

// 🔁 Kirim ke controller saat id_mapel berubah
watch(() => form.id_mapel, (newMapel) => {
    form.id_guru = null;  // reset dulu supaya gak salah pilih guru lama
    router.get(route('admin.mengajar.edit', props.mapelSiswaGuru.id_mapel_siswa_guru), {
        id_mapel: newMapel,
    }, {
        preserveState: true,
        replace: true,
    });
});

// const resetForm = () => {
//     form.reset();
// };

const resetForm = () => {
    form.reset({
        id_mapel: props.mapelSiswaGuru.mapel.id_mapel,
        id_guru: props.mapelSiswaGuru.guru.id_guru,
    });
};

const submitForm = () => {
    form.put(route('admin.mengajar.update', props.mapelSiswaGuru.id_mapel_siswa_guru), {
        onError: (errors) => {
            const firstError = Object.values(errors)[0];
            if (firstError) toast.error(firstError);
        },
    });
};
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Kurikulum' },
            { name: 'Mengajar', link: '/admin/mengajar' },
            { name: 'Edit Mengajar' }
        ]" />
        <h2 class="heading2">Edit Data Mengajar</h2>
        <hr class="mb-5 border-1" />

        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <InputSelect v-model="form.id_mapel" :options="mapelOptions" name="Mata Pelajaran" labelKey="nama_pelajaran"
                valueKey="id_mapel" />
            <InputSelect v-model="form.id_guru" :options="guruOptions" name="Guru Pengampu" labelKey="nama_guru"
                valueKey="id_guru" :key="form.id_mapel" />
            <div class="flex flex-row max-w-3xl">
                <label class="basis-1/3 font-white">.</label>
                <div class="flex-center space-x-3">
                    <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                        <span> Edit Ajaran </span>
                    </button>
                    <button type="button" class="cursor-pointer flex-center button bg-amber-500 hover:bg-amber-600"
                        @click="resetForm">
                        <RestartIcon class="mr-1.5" />
                        <span> Reset </span>
                    </button>
                    <Link :href="route('admin.mengajar.index')"
                        class="flex-center button bg-rose-500 hover:bg-rose-600">
                    <Icon icon="mdi:cancel-bold" class="size-6 mr-1.5" />
                    <span> Cancel </span>
                    </Link>
                </div>
            </div>
        </form>
    </div>
</template>
