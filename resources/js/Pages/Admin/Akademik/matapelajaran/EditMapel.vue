<script setup>
import { ref, onMounted, watch } from 'vue'
import { Icon } from "@iconify/vue"
import RestartIcon from "@/components/RestartIcon.vue"
import { useForm } from "@inertiajs/vue3"
import InputText from "@/Components/InputText.vue"
import { toast } from "vue3-toastify"

const props = defineProps({
    mapel: Object,
    gurus: Array,
})

// Tingkat dropdown
const dropdownOpen = ref(false)

const tingkatOptions = [
    '10','10 IPA','10 IPS','11','12'
]


// Form state
const form = useForm({
    id_mapel: props.mapel.id_mapel,
    nama_pelajaran: props.mapel.nama_pelajaran,
    kode_nama: props.mapel.kode_nama,
    tingkat: props.mapel.tingkat,
    tingkatArray: [], // baru
    guru_ids: props.mapel.guru_ids || [],
    status: props.mapel.status,
})

// Konversi string tingkat ke array saat edit
onMounted(() => {
    if (form.tingkat) {
        form.tingkatArray = form.tingkat.split(',').map(t => t.trim())
    }
})

// Sinkronisasi array ke string tingkat
watch(() => form.tingkatArray, (val) => {
    const ordered = [...val].sort((a, b) => {
        return tingkatOptions.indexOf(a) - tingkatOptions.indexOf(b)
    })
    form.tingkat = ordered.join(',')
})

const resetForm = () => {
    form.reset()
    dropdownOpen.value = false
}

const submitForm = () => {
    form.put(route('admin.matapelajaran.update', form.id_mapel), {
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
            { name: 'Matapelajaran', link: '/admin/matapelajaran' },
            { name: 'Edit Matapelajaran' }
        ]" />
        <h2 class="heading2">Edit Matapelajaran</h2>
        <hr class="mb-5 border-1" />

        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <InputText v-model="form.nama_pelajaran" name="Nama Matapelajaran" />
            <InputText v-model="form.kode_nama" name="Kode Mapel" />
            <div class="flex flex-col md:flex-row md:items-start gap-2 md:gap-0 max-w-3xl relative z-30">
                <label class="basis-1/3 md:text-lg text-primary font-semibold">
                    Tingkat <span class="font-bold text-red-600">*</span>
                </label>
                <div class="basis-2/3 relative">
                    <div class="w-full border rounded-sm px-3 py-1.5 bg-white cursor-pointer"
                        @click="dropdownOpen = !dropdownOpen">
                        <span v-if="!form.tingkatArray.length" class="text-gray-400">Pilih Tingkat</span>
                        <span v-else>{{ form.tingkat }}</span>
                        <Icon icon="mdi:chevron-down"
                            class="absolute right-3 top-1/2 -translate-y-1/2 size-4 text-gray-500" />
                    </div>
                    <div v-show="dropdownOpen"
                        class="absolute z-10 bg-white border rounded mt-1 w-full max-h-48 overflow-y-auto">
                        <label v-for="option in tingkatOptions" :key="option"
                            class="flex items-center px-3 py-1.5 hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox" :value="option" v-model="form.tingkatArray" class="mr-2" />
                            {{ option }}
                        </label>
                    </div>
                </div>
            </div>
            <div class="flex-center flex-row max-w-3xl mt-2">
                <label class="basis-1/3 text-lg text-primary font-semibold">Wajib? <span
                        class="font-bold text-red-600">*</span></label>
                <div class="flex-center">
                    <input v-model="form.status" type="checkbox" class="size-5">
                </div>
            </div>
            <div class="flex flex-col md:flex-row md:items-start max-w-3xl">
                <span class="basis-1/3 text-lg text-primary font-semibold">
                    Pilih Guru <span class="font-bold text-red-600">*</span>
                </span>
                <div class="basis-2/3 relative overflow-x-auto max-h-[300px] overflow-y-auto">
                    <table class="w-full text-sm font-inter border-collapse border-spacing-0">
                        <thead class="sticky top-0 z-20 border-b border-tborder bg-bgtheader">
                            <tr>
                                <th colspan="8" class="absolute top-0 left-0 w-full h-[1px] bg-[#d1d5db] z-0"></th>
                            </tr>
                            <tr>
                                <th class="thead-text w-12">#</th>
                                <th class="thead-text">Nama Guru</th>
                                <th colspan="8" class="absolute bottom-0 left-0 h-[0.5px] w-full bg-tborder z-0"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="guru in props.gurus" :key="guru.id_guru">
                                <td class="border border-gray-300 p-2 text-center">
                                    <input type="checkbox" :value="guru.id_guru" v-model="form.guru_ids"
                                        class="w-5 h-5" />
                                </td>
                                <td class="border border-gray-300 p-2">
                                    {{ guru.nama_guru }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="flex flex-row max-w-3xl">
                <label class="md:basis-1/3"></label>
                <div class="flex-center space-x-3">
                    <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                        <span>Edit Matapelajaran</span>
                    </button>
                    <button type="button" class="cursor-pointer flex-center button bg-amber-500 hover:bg-amber-600"
                        @click="resetForm">
                        <RestartIcon class="mr-1.5" />
                        <span>Reset</span>
                    </button>
                    <Link :href="route('admin.matapelajaran.index')"
                        class="flex-center button bg-rose-500 hover:bg-rose-600">
                    <Icon icon="mdi:cancel-bold" class="size-6 mr-1.5" />
                    <span>Cancel</span>
                    </Link>
                </div>
            </div>
        </form>
    </div>
</template>
