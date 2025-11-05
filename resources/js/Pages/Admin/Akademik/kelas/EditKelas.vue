<script setup>
import { Icon } from "@iconify/vue";
import RestartIcon from "@/components/RestartIcon.vue";
import { useForm } from "@inertiajs/vue3";
import InputText from "@/Components/InputText.vue";
import { toast } from "vue3-toastify";
import SearchableSelect from "../../../../Components/SearchableSelect.vue";

const props = defineProps({
    kelas: Object,
    gurus: Array,
});

const form = useForm({
    nama_kelas: props.kelas.nama_kelas || '',
    id_guru: props.kelas.id_guru || '',
});


const resetForm = () => {
    form.reset();
};


const submitForm = () => {
    form.put(route('admin.kelas.update', props.kelas.id_kelas), {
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
            { name: 'Kelas', link: '/admin/kelas' },
            { name: 'Edit Kelas' }
        ]" />
        <h2 class="text-primary font-bold my-3 text-lg md:text-xl">Edit Kelas</h2>
        <hr class="mb-5 border-1">
        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <InputText v-model="form.nama_kelas" name="Nama Kelas" />
            <SearchableSelect v-model="form.id_guru" :options="gurus" name="Guru" labelKey="nama_guru" valueKey="id_guru" />
            <div class="flex flex-row max-w-3xl">
                <label class="md:basis-1/3"></label>
                <div class="flex-center space-x-3">
                    <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                        <span> Edit Kelas </span>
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
