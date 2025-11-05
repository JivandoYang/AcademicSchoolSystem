<script setup>
import { Icon } from "@iconify/vue";
import RestartIcon from "@/components/RestartIcon.vue";
import { useForm } from "@inertiajs/vue3";
import InputText from "@/Components/InputText.vue";
import { toast } from "vue3-toastify";
import SearchableSelect from "@/Components/SearchableSelect.vue";

const props = defineProps({
    tryout: Object,
    siswas: Array,
    jeniskemampuans: Array,
});

const form = useForm({
    nis: props.tryout.nis,
    periode: props.tryout.periode,
    jenis_kemampuan: props.tryout.jenis_kemampuan.map(item => ({
        id_kemampuan: item.id_kemampuan,
        nilai: item.nilai
    }))
});

const resetForm = () => {
    form.reset();
};

const submitForm = () => {
    form.put(route('admin.tryout.update', props.tryout.id_tryout), {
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
            { name: 'Tryout', link: '/admin/tryout' },
            { name: 'Edit Tryout' }
        ]" />
        <h2 class="heading2">Edit Tryout</h2>
        <hr class="mb-5 border-1">
        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <SearchableSelect v-model="form.nis" name="Siswa" :options="siswas" label-key="nama_siswa" value-key="nis" placeholder="Pilih siswa..." />
            <InputText v-model="form.periode" type="number" name="Periode" min="1" max="3" />
            <div class="flex flex-col md:flex-row md:items-start max-w-3xl">
                <span class="basis-1/3 text-lg text-primary font-semibold">
                    Nilai Kemampuan <span class="font-bold text-red-600">*</span>
                </span>
                <table class="table-auto basis-2/3 border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-300 p-2">Jenis Kemampuan</th>
                            <th class="border border-gray-300 p-2">Nilai (0-100)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in form.jenis_kemampuan" :key="item.id_kemampuan">
                            <td class="border border-gray-300 p-2">
                                {{jeniskemampuans.find(j => j.id_kemampuan === item.id_kemampuan)?.nama_kemampuan}}
                            </td>
                            <td class="border border-gray-300 p-2">
                                <input type="number" v-model="item.nilai" min="0" max="900" step="0.01"
                                    class="border rounded-sm w-full py-1.5 px-3" required />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-row max-w-3xl">
                <label class="basis-1/3 font-white">.</label>
                <div class="flex-center space-x-3">
                    <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                        <span> Edit Tryout </span>
                    </button>
                    <button type="button" class="cursor-pointer flex-center button bg-amber-500 hover:bg-amber-600"
                        @click="resetForm">
                        <RestartIcon class="mr-1.5" />
                        <span> Reset </span>
                    </button>
                    <Link :href="route('admin.tryout.index')" class="flex-center button bg-rose-500 hover:bg-rose-600">
                    <Icon icon="mdi:cancel-bold" class="size-6 mr-1.5" />
                    <span> Cancel </span>
                    </Link>
                </div>
            </div>
        </form>
    </div>
</template>