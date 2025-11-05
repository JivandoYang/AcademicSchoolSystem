<script setup>
import { Icon } from "@iconify/vue";
import RestartIcon from "@/components/RestartIcon.vue";
import { useForm } from "@inertiajs/vue3";
import InputText from "@/Components/InputText.vue";
import { toast } from "vue3-toastify";
import InputSelect from "@/Components/InputSelect.vue";

const props = defineProps({
    tahunajaran: Object
});


const form = useForm({
    nama_tahun_ajaran: props.tahunajaran.nama_tahun_ajaran,
    semester: props.tahunajaran.semester,
    status: props.tahunajaran.status,
});

const resetForm = () => {
    form.reset();
};


const submitForm = () => {
    form.put(route('admin.tahunajaran.update', props.tahunajaran.id_tahun_ajaran), {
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
            { name: 'Data Master' },
            { name: 'Tahun Ajaran', link: '/admin/tahunajaran' },
            { name: 'Edit Tahun Ajaran' }
        ]" />
        <h2 class="heading2">Edit Tahun Ajaran</h2>
        <hr class="mb-5 border-1">
        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <InputText v-model="form.nama_tahun_ajaran" name="Tahun Ajaran" />
            <InputSelect v-model="form.semester" :options="[
                { id: 'Ganjil', nama: 'Ganjil' },
                { id: 'Genap', nama: 'Genap' }
            ]" name="Semester" labelKey="nama" valueKey="id" />
            <div class="flex-center flex-row max-w-3xl mt-2">
                <label class="basis-1/3 text-lg text-primary font-semibold">Aktif <span
                        class="font-bold text-red-600">*</span></label>
                <div class="flex-center">
                    <input v-model="form.status" type="checkbox" class="size-5">
                </div>
            </div>
            <div class="flex flex-row max-w-3xl">
                <label class="basis-1/3 font-white">.</label>
                <div class="flex-center space-x-3">
                    <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                        <span> Edit Tahun Ajaran </span>
                    </button>
                    <button type="button" class="cursor-pointer flex-center button bg-amber-500 hover:bg-amber-600"
                        @click="resetForm">
                        <RestartIcon class="mr-1.5" />
                        <span> Reset </span>
                    </button>
                    <Link :href="route('admin.tahunajaran.index')"
                        class="flex-center button bg-rose-500 hover:bg-rose-600">
                    <Icon icon="mdi:cancel-bold" class="size-6 mr-1.5" />
                    <span> Cancel </span>
                    </Link>
                </div>
            </div>
        </form>
    </div>
</template>
