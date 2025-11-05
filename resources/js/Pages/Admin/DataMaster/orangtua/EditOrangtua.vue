<script setup>
import { Icon } from "@iconify/vue";
import RestartIcon from "@/components/RestartIcon.vue";
import { useForm } from "@inertiajs/vue3";
import InputText from "@/Components/InputText.vue";
import { toast } from "vue3-toastify";
import PhoneInput from "@/Components/PhoneInput.vue";

const props = defineProps({
    orangtua: Object
});

const form = useForm({
    nama_ayah: props.orangtua.nama_ayah,
    nama_ibu: props.orangtua.nama_ibu,
    alamat: props.orangtua.alamat,
    no_telp: props.orangtua.no_telp,
});

const resetForm = () => {
    form.reset();
};

const submitForm = () => {
    form.put(route('admin.orangtua.update', props.orangtua.id_ortu), {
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
            { name: 'Orangtua', link: '/admin/orangtua' },
            { name: 'Edit Orangtua' }
        ]" />
        <h2 class="heading2">Edit Orangtua</h2>
        <hr class="mb-5 border-1">
        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <InputText v-model="form.nama_ayah" name="Nama Ayah" />
            <InputText v-model="form.nama_ibu" name="Nama Ibu" />
            <InputText v-model="form.alamat" name="Alamat" />
            <PhoneInput v-model="form.no_telp" name="No Telepon" placeholder="isi nomor telp..." />
            <div class="flex flex-row max-w-3xl">
                <label class="md:basis-1/3"></label>
                <div class="flex-center space-x-3">
                    <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                        <span> Edit Orangtua </span>
                    </button>
                    <button type="button" class="cursor-pointer flex-center button bg-amber-500 hover:bg-amber-600"
                        @click="resetForm">
                        <RestartIcon class="mr-1.5" />
                        <span> Reset </span>
                    </button>
                    <Link :href="route('admin.orangtua.index')"
                        class="flex-center button bg-rose-500 hover:bg-rose-600">
                    <Icon icon="mdi:cancel-bold" class="size-6 mr-1.5" />
                    <span> Cancel </span>
                    </Link>
                </div>
            </div>
        </form>
    </div>
</template>