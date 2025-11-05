<script setup>
import { Icon } from "@iconify/vue";
import RestartIcon from "@/components/RestartIcon.vue";
import { useForm } from "@inertiajs/vue3";
import InputText from "@/Components/InputText.vue";
import InputSelect from "@/Components/InputSelect.vue";
import { toast } from "vue3-toastify";

const props = defineProps({
    user: Object
});

const form = useForm({
    username: props.user.username,
    password: null,
    password_confirmation: null,
    role: props.user.role,
});

const resetForm = () => {
    form.reset();
};

const submitForm = () => {
    form.put(route('admin.user.update', props.user.id_user), {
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
            { name: 'User', link: '/admin/user' },
            { name: 'Edit User' }
        ]" />
        <h2 class="heading2">Edit User</h2>
        <hr class="mb-5 border-1">
        <form @submit.prevent="submitForm" class="space-y-5 text-tcontent">
            <InputText v-model="form.username" name="Username" />
            <InputText v-model="form.password" name="Password" type="password" />
            <InputText v-model="form.password_confirmation" name="Konfirmasi Password" type="password" />
            <InputSelect v-model="form.role" :options="[
                { id: 'admin', nama: 'Admin' },
                { id: 'guru', nama: 'Guru' },
                { id: 'siswa', nama: 'Siswa' }
            ]" name="Role" labelKey="nama" valueKey="id" />

            <div class="flex flex-row max-w-3xl">
                <label class="md:basis-1/3"></label>
                <div class="flex-center space-x-3">
                    <button type="submit" class="cursor-pointer flex-center button bg-btnblue hover:bg-btnbluedark">
                        <Icon icon="mdi:pencil" class="size-6 mr-1.5" />
                        <span> Edit User </span>
                    </button>
                    <button type="button" class="cursor-pointer flex-center button bg-amber-500 hover:bg-amber-600"
                        @click="resetForm">
                        <RestartIcon class="mr-1.5" />
                        <span> Reset </span>
                    </button>
                    <Link :href="route('admin.user.index')" class="flex-center button bg-rose-500 hover:bg-rose-600">
                    <Icon icon="mdi:cancel-bold" class="size-6 mr-1.5" />
                    <span> Cancel </span>
                    </Link>
                </div>
            </div>
        </form>
    </div>
</template>