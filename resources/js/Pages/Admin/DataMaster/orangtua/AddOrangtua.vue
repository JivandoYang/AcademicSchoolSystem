<script setup>
import { Icon } from "@iconify/vue";
import RestartIcon from "@/components/RestartIcon.vue";
import { useForm } from "@inertiajs/vue3";
import InputText from "@/Components/InputText.vue";
import PhoneInput from "@/Components/PhoneInput.vue";
import { toast } from "vue3-toastify";

const form = useForm({
    nama_ayah: null,
    nama_ibu: null,
    alamat: null,
    no_telp: null,
});

const resetForm = () => {
    form.reset();
};

const submitForm = () => {
    console.log(form.data())
    form.post(route('admin.orangtua.store'), {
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
            { name: 'Add Orangtua' }
        ]" />
        <h2 class="heading2">Add Orangtua</h2>
        <hr class="mb-5 border-1">
        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <InputText v-model="form.nama_ayah" name="Nama Ayah" />
            <InputText v-model="form.nama_ibu" name="Nama Ibu" />
            <InputText v-model="form.alamat" name="Alamat" />
            <PhoneInput v-model="form.no_telp" name="No Telp" placeholder="isi nomor telp..." />
            <div class="flex flex-row max-w-3xl">
                <label class="md:basis-1/3"></label>
                <div class="flex-center space-x-3">
                    <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="typcn:plus" class="size-6 mr-1.5" />
                        <span> Add Orangtua </span>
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
