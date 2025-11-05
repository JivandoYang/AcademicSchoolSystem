<script setup>
import { useForm } from '@inertiajs/vue3'
import InputSelect from '@/Components/InputSelect.vue'
import InputText from '@/Components/InputText.vue'
import { toast } from 'vue3-toastify'
import RestartIcon from '@/Components/RestartIcon.vue'

const props = defineProps({
    presensi: Object,
    siswa: Object,       // jika mau ditampilkan
    kelas: Object,
    mapel: Object,
})

const statusOptions = [
    { id: 'hadir', name: 'Hadir' },
    { id: 'izin', name: 'Izin' },
    { id: 'sakit', name: 'Sakit' },
    { id: 'alfa', name: 'Alfa' }
]

const form = useForm({
    id_mapel_siswa_guru: props.presensi.id_mapel_siswa_guru, // ⬅️ ini tambahan penting
    status: props.presensi.status ?? 'hadir',
    tanggal: props.presensi.tanggal,
    keterangan: props.presensi.keterangan ?? ''
})

const resetForm = () => form.reset()

const submitForm = () => {
    form.put(route('admin.presensi.update', props.presensi.id_presensi), {
        onError: (errors) => {
            const firstError = Object.values(errors)[0]
            if (firstError) toast.error(firstError)
        },
    })
}
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Akademik' },
            { name: 'Presensi', link: '/admin/presensi' },
            { name: 'Edit Presensi' }
        ]" />

        <h2 class="heading2">Edit Presensi - {{ presensi.nama_siswa ?? 'Siswa' }} | {{ presensi.kode_nama }}</h2>
        <hr class="mb-5 border-1">

        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <InputText v-model="form.tanggal" type="date" name="Tanggal" />
            <InputSelect
                v-model="form.status"
                name="Status"
                :options="statusOptions"
                labelKey="name"
                valueKey="id"
            />
            <InputText v-model="form.keterangan" name="Keterangan" placeholder="Opsional" />

            <div class="flex flex-row max-w-3xl">
                <div class="md:basis-1/3"></div>
                <div class="flex-center space-x-3">
                    <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                        <span> Edit Presensi </span>
                    </button>
                    <button type="button" class="cursor-pointer flex-center button bg-amber-500 hover:bg-amber-600"
                        @click="resetForm">
                        <RestartIcon class="mr-1.5" />
                        <span> Reset </span>
                    </button>
                    <Link :href="route('admin.presensi.detail', { id_kelas: presensi.id_kelas, id_mapel: presensi.id_mapel })" class="flex-center button bg-rose-500 hover:bg-rose-600">
                        <Icon icon="mdi:cancel-bold" class="size-6 mr-1.5" />
                        <span> Cancel </span>
                    </Link>
                </div>
            </div>
        </form>
    </div>
</template>

