<script setup>
import { Icon } from "@iconify/vue";
import RestartIcon from "@/components/RestartIcon.vue";
import { useForm } from "@inertiajs/vue3";
import InputText from "@/Components/InputText.vue";
import { toast } from "vue3-toastify";

const { jeniskemampuan } = defineProps({
    jeniskemampuan: {
        type: Object,
        required: true
    }
});

const form = useForm({
    nama_kemampuan: jeniskemampuan.nama_kemampuan,
});

const resetForm = () => {
    form.reset();
};

const submitForm = () => {
    form.put(route('admin.jeniskemampuan.update', jeniskemampuan.id_kemampuan), {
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
            { name: 'Jenis Kemampuan', link: '/admin/jeniskemampuan' },
            { name: 'Edit Jenis Kemampuan' }
        ]" />
        <h2 class="heading2">Edit jenis kemampuan</h2>
        <hr class="mb-5 border-1">
        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <InputText v-model="form.nama_kemampuan" name="Nama Kemampuan" />
            <div class="flex flex-row max-w-3xl">
                <label class="basis-1/3 font-white">.</label>
                <div class="flex-center space-x-3">
                    <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                        <span> Edit kemampuan </span>
                    </button>
                    <button type="button" class="cursor-pointer flex-center button bg-amber-500 hover:bg-amber-600"
                        @click="resetForm">
                        <RestartIcon class="mr-1.5" />
                        <span> Reset </span>
                    </button>
                    <Link :href="route('admin.jeniskemampuan.index')"
                        class="flex-center button bg-rose-500 hover:bg-rose-600">
                    <Icon icon="mdi:cancel-bold" class="size-6 mr-1.5" />
                    <span> Cancel </span>
                    </Link>
                </div>
            </div>
        </form>
    </div>
</template>
