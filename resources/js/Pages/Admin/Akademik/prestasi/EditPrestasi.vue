<script setup>
import { Icon } from "@iconify/vue";
import RestartIcon from "@/components/RestartIcon.vue";
import { useForm } from "@inertiajs/vue3";
import InputText from "@/Components/InputText.vue";
import { toast } from "vue3-toastify";
import SearchableSelect from "@/Components/SearchableSelect.vue";

const props = defineProps({
    prestasi: Object,
    siswas: Array,
});

const form = useForm({
    nis: props.prestasi.nis,
    jenis: props.prestasi.jenis,
    tingkat: props.prestasi.tingkat,
    keterangan: props.prestasi.keterangan
});

const resetForm = () => {
    form.reset();
};

const submitForm = () => {
    form.put(route('admin.prestasi.update', props.prestasi.nis), {
        onError: (errors) => {
            const firstError = Object.values(errors)[0];
            if (firstError) {
                toast.error(firstError);
            }
        },
    });
};
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Akademik' },
            { name: 'Prestasi', link: '/admin/prestasi' },
            { name: 'Edit Prestasi' }
        ]" />
        <h2 class="heading2">Edit Prestasi</h2>
        <hr class="mb-5 border-1">
        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <InputText v-model="form.jenis" name="Jenis" />
            <InputText v-model="form.tingkat" name="Tingkat" />
            <!-- <InputSelect v-model="form.jenis_kelamin"
                :options="[{ id: 'Provinsi', nama: 'Provinsi' }, { id: 'Kabupaten', nama: 'Kabupaten' },{ id: 'Kecamatan', nama: 'Kecamatan' }]"
                name="Tingkat" labelKey="nama" valueKey="id" /> -->
            <InputText v-model="form.keterangan" name="keterangan" />
            <SearchableSelect v-model="form.nis" name="Siswa" :options="siswas" label-key="nama_siswa" value-key="nis"
                placeholder="Pilih siswa..." />
            <div class="flex flex-row max-w-3xl">
                <label class="basis-1/3 font-white">.</label>
                <div class="flex-center space-x-3">
                    <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                        <span> Edit Prestasi </span>
                    </button>
                    <button type="button" class="cursor-pointer flex-center button bg-amber-500 hover:bg-amber-600"
                        @click="resetForm">
                        <RestartIcon class="mr-1.5" />
                        <span> Reset </span>
                    </button>
                    <Link :href="route('admin.kelas.index')" class="flex-center button bg-rose-500 hover:bg-rose-600">
                    <Icon icon="mdi:cancel-bold" class="size-6 mr-1.5" />
                    <span> Cancel </span>
                    </Link>
                </div>
            </div>
        </form>
    </div>
</template>
