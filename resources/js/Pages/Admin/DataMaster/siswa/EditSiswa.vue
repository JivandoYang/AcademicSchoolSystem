<script setup>
import { Icon } from "@iconify/vue";
import RestartIcon from "@/components/RestartIcon.vue";
import { useForm } from "@inertiajs/vue3";
import InputText from "@/Components/InputText.vue";
import { toast } from "vue3-toastify";
import InputSelect from "@/Components/InputSelect.vue";
import SearchableSelect from "@/Components/SearchableSelect.vue";
import { ref, computed } from "vue";
import PhoneInput from "@/Components/PhoneInput.vue";

const props = defineProps({
    siswa: {
        type: Object,
        required: true
    },
    orangtuas: Array,
    kelass: Array
});

const AgamaList = [
    { id: 'Islam', agama: 'Islam' },
    { id: 'Kristen', agama: 'Kristen' },
    { id: 'Katolik', agama: 'Katolik' },
    { id: 'Buddha', agama: 'Buddha' },
];

// State untuk form
const form = useForm({
    id_ortu: props.siswa.id_ortu,
    id_kelas: props.siswa.id_kelas,
    nama_siswa: props.siswa.nama_siswa,
    nis: props.siswa.nis,
    nisn: props.siswa.nisn,
    jenis_kelamin: props.siswa.jenis_kelamin,
    agama: props.siswa.agama,
    no_telp: props.siswa.no_telp,
    nama_gambar: props.siswa.nama_gambar,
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
        : props.siswa.path_gambar
            ? `/storage/${props.siswa.path_gambar}`
            : null;
});

const resetForm = () => {
    form.reset();
    previewUrl.value = null;
};

// Simpan form
const submitForm = () => {
    // console.log(form.data())
    form.post(route('admin.siswa.update', props.siswa.nis), {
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
            { name: 'Siswa', link: '/admin/siswa' },
            { name: 'Edit Siswa' }
        ]" />
        <h2 class="heading2">Edit Siswa</h2>
        <hr class="mb-5 border-1">
        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <InputText v-model="form.nis" name="NIS" type="number" />
            <InputText v-model="form.nisn" name="NISN" type="text"/>
            <InputText v-model="form.nama_siswa" name="Nama Siswa" />
            <InputSelect v-model="form.jenis_kelamin"
                :options="[{ id: 'Laki', nama: 'Laki-laki' }, { id: 'Perempuan', nama: 'Perempuan' }]" name="Jenis Kelamin"
                labelKey="nama" valueKey="id" />
            <InputSelect v-model="form.agama" :options="AgamaList" name="Agama" labelKey="agama" valueKey="id" />
            <PhoneInput v-model="form.no_telp" name="No Telepon" placeholder="isi nomor telp..." />
            <SearchableSelect v-model="form.id_ortu" :options="orangtuas" name="Orang Tua" labelKey="nama_ayah"
                valueKey="id_ortu" />
            <InputSelect v-model="form.id_kelas" :options="kelass" name="Kelas" labelKey="nama_kelas" valueKey="id_kelas" />
            <div class="flex max-w-3xl">
                <label for="fileInput" class="basis-1/3 md:text-lg text-primary font-semibold mt-1">
                    Foto Siswa <span class="font-bold text-red-600">*</span>
                </label>
                <div class="basis-2/3">
                    <div class="flex-center relative group ">
                        <input type="file" id="fileInput" @input="handleFileUpload"
                            class="absolute w-[0.1px] h-[0.1px] opacity-0 overflow-hidden">
                        <label for="fileInput"
                            class="cursor-pointer button bg-green-500 group-hover:bg-green-600 flex max-w-40">
                            <Icon icon="mdi:file-outline" class="size-6 mr-1.5" />
                            <span> Upload Foto </span>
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
                    <button v-on:click="submitForm" type="submit"
                        class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                        <span> Edit Siswa </span>
                    </button>
                    <button type="button" class="cursor-pointer flex-center button bg-amber-500 hover:bg-amber-600"
                        @click="resetForm">
                        <RestartIcon class="mr-1.5" />
                        <span> Reset </span>
                    </button>
                    <Link :href="route('admin.siswa.index')" class="flex-center button bg-rose-500 hover:bg-rose-600">
                    <Icon icon="mdi:cancel-bold" class="size-6 mr-1.5" />
                    <span> Cancel </span>
                    </Link>
                </div>
            </div>
        </form>
    </div>
</template>
