<script setup>
import { Icon } from "@iconify/vue";
import RestartIcon from "@/components/RestartIcon.vue";
import { useForm } from "@inertiajs/vue3";
import InputText from "@/Components/InputText.vue";
import { toast } from "vue3-toastify";
import { ref, computed } from "vue";
import PhoneInput from "@/Components/PhoneInput.vue";

const { guru } = defineProps({
    guru: {
        type: Object,
        required: true
    }
});

const form = useForm({
    nik: guru.nik,
    nama_guru: guru.nama_guru,
    kode_nama: guru.kode_nama,
    no_telp: guru.no_telp,
    isKPL: guru.isKPL === 1,
    nama_gambar: guru.nama_gambar,
    path_gambar: null,
});

const previewUrl = ref(null);

const handleFileUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.path_gambar = file;
        form.nama_gambar = file.name;
        previewUrl.value = URL.createObjectURL(file);
    }
};

const displayImage = computed(() => {
    return previewUrl.value
        ? previewUrl.value
        : guru.path_gambar
            ? `/storage/${guru.path_gambar}`
            : null;
});

const resetForm = () => {
    form.reset();
    previewUrl.value = null;
};

const submitForm = () => {
    form.post(route('admin.guru.update', guru.id_guru), {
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
            { name: 'Guru', link: '/admin/guru' },
            { name: 'Edit Guru' }
        ]" />
        <h2 class="heading2">Edit Guru</h2>
        <hr class="mb-5 border-1">
        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <InputText v-model="form.nik" name="NIK" />
            <InputText v-model="form.nama_guru" name="Nama Guru" />
            <InputText v-model="form.kode_nama" name="Kode Guru" />
            <PhoneInput v-model="form.no_telp" name="No Telepon" placeholder="isi nomor telp..." />
            <div class="flex-center flex-row max-w-3xl mt-2">
                <label class="basis-1/3 text-lg text-primary font-semibold">Kepala Sekolah<span
                        class="font-bold text-red-600">*</span></label>
                <div class="flex-center">
                    <input v-model="form.isKPL" type="checkbox" class="size-5" id="isKPL" name="isKPL">
                </div>
            </div>
            <div class="flex flex-col md:flex-row max-w-3xl">
                <label for="fileInput" class="basis-1/3 text-lg text-primary font-semibold mt-1">
                    Foto Guru <span class="font-bold text-red-600">*</span>
                </label>
                <div class="basis-2/3">
                    <div class="flex-center relative group ">
                        <input type="file" id="fileInput" @change="handleFileUpload"
                            class="absolute w-[0.1px] h-[0.1px] opacity-0 overflow-hidden">
                        <label for="fileInput"
                            class="flex-center cursor-pointer button bg-green-500 group-hover:bg-green-600 flex max-w-40">
                            <Icon icon="mdi:file-outline" class="size-6 mr-1.5" />
                            Upload Foto
                        </label>
                        <span v-if="form.path_gambar" class="ml-3 text-xs">Selected file: {{ form.path_gambar.name }}</span>
                    </div>
                    <span class="text-uploadformat text-xs font-medium"> Format file harus jpg, jpeg, dan png.</span>
                    <div v-if="displayImage" class="mt-3">
                        <img :src="displayImage" alt="Preview" class="w-32 h-32 object-cover rounded shadow" />
                    </div>
                </div>
            </div>
            <div class="flex flex-row max-w-3xl">
                <label class="md:basis-1/3"></label>
                <div class="flex-center space-x-3">
                    <button v-on:click="submitForm" type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                        <span> Edit Guru </span>
                    </button>
                    <button type="button" class="cursor-pointer flex-center button bg-amber-500 hover:bg-amber-600"
                        @click="resetForm">
                        <RestartIcon class="mr-1.5" />
                        <span> Reset </span>
                    </button>
                    <Link :href="route('admin.guru.index')" class="flex-center button bg-rose-500 hover:bg-rose-600">
                    <Icon icon="mdi:cancel-bold" class="size-6 mr-1.5" />
                    <span> Cancel </span>
                    </Link>
                </div>
            </div>
        </form>
    </div>
</template>