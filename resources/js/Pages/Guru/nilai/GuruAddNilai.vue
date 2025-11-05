<script setup>
import { useForm } from '@inertiajs/vue3'
import InputText from '@/Components/InputText.vue'
import { watch } from 'vue'
import { toast } from 'vue3-toastify'
import Breadcrumbs from '@/Components/Breadcrumbs.vue'
import { Icon } from "@iconify/vue"

const props = defineProps({
    nilaiOptions: Array,
    kelas: Object,
    mapel: Object
})

const form = useForm({
    nilai_data: props.nilaiOptions.map(item => ({
        id_nilai: item.id_nilai,
        nilai_tugas: item.nilai_tugas,
        nilai_harian: item.nilai_harian,
        nilai_uts: item.nilai_uts,
        nilai_uas: item.nilai_uas
    }))
})

watch(
    () => props.nilaiOptions,
    (newNilai) => {
        form.nilai_data = newNilai.map(item => ({
            id_nilai: item.id_nilai,
            nilai_tugas: item.nilai_tugas,
            nilai_harian: item.nilai_harian,
            nilai_uts: item.nilai_uts,
            nilai_uas: item.nilai_uas
        }))
    },
    { immediate: true }
)

const submitForm = () => {
    form.put(route('guru.nilai.update'), {
        onError: (errors) => {
            const firstError = Object.values(errors)[0]
            if (firstError) {
                toast.error(firstError)
            }
        },
    })
}
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Akademik' },
            { name: 'Nilai', link: '/guru/nilai' },
            { name: 'Set Nilai' }
        ]" />

        <h2 class="heading2">Set Nilai Kelas {{ kelas.nama_kelas }} - {{ mapel.kode_nama }}</h2>

        <form @submit.prevent="submitForm">
            <div class="flex justify-end text-right mb-4">
                <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                    <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                    <span> Set Nilai </span>
                </button>
            </div>

            <div class="relative overflow-x-auto max-h-[506px] overflow-y-auto mt-4">
                <table class="w-full text-sm font-inter border-collapse border-spacing-0">
                    <thead class="sticky top-0 z-20 border-b border-tborder bg-bgtheader">
                        <tr>
                            <th colspan="6" class="absolute top-0 left-0 w-full h-[1px] bg-[#d1d5db] z-0"></th>
                        </tr>
                        <tr>
                            <th class="thead-text w-13">No</th>
                            <th class="thead-text">Nama Siswa</th>
                            <th class="thead-text w-32">NT</th>
                            <th class="thead-text w-32">NH</th>
                            <th class="thead-text w-32">UTS</th>
                            <th class="thead-text w-32">UAS</th>
                            <th colspan="6" class="absolute bottom-0 left-0 h-[0.5px] w-full bg-tborder z-0"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in nilaiOptions" :key="item.id_nilai" class="border-b text-center bg-white">
                            <td class="tbody-text w-13">{{ index + 1 }}</td>
                            <td class="tbody-text">{{ item.mapel_siswa_guru?.siswa?.nama_siswa ?? '-' }}</td>
                            <td class="tbody-text w-32">
                                <InputText v-model="form.nilai_data[index].nilai_tugas" type="number" min="0" max="100"
                                    :showLabel="false" name="nilai_tugas" />
                            </td>
                            <td class="tbody-text w-32">
                                <InputText v-model="form.nilai_data[index].nilai_harian" type="number" min="0" max="100"
                                    :showLabel="false" name="nilai_harian" />
                            </td>
                            <td class="tbody-text w-32">
                                <InputText v-model="form.nilai_data[index].nilai_uts" type="number" min="0" max="100"
                                    :showLabel="false" name="nilai_uts" />
                            </td>
                            <td class="tbody-text w-32">
                                <InputText v-model="form.nilai_data[index].nilai_uas" type="number" min="0" max="100"
                                    :showLabel="false" name="nilai_uas" />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</template>
