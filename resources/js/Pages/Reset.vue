<script setup>
import { useForm } from '@inertiajs/vue3';
import loginBg from '../../assets/LoginBg.jpg';
import LoginInput from '../Components/LoginInput.vue';
import { toast } from "vue3-toastify";

const form = useForm({
    username: '',
    password: '',
    password_confirmation: '',
    remember: false,
});

const submitForm = () => {
    form.post('/reset', {
        onFinish: () => form.reset(),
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
    <div class="relative grid grid-cols-1 md:grid-cols-2 min-h-screen">
        <!-- Gambar: background hanya saat < md -->
        <div class="md:relative absolute inset-0 z-0 md:z-auto order-1 md:order-2">
            <img :src="loginBg" alt="Login background"
                class="w-full h-full object-cover md:h-screen md:rounded-tl-[90px]" />
            <div class="absolute inset-0 bg-black/40 md:rounded-tl-[90px]"></div>
        </div>

        <!-- Form -->
        <form @submit.prevent="submitForm"
            class="relative z-10 md:z-auto order-2 md:order-1 flex flex-col m-auto p-6 md:p-8 bg-white w-10/12 max-w-sm md:max-w-md rounded-md">
            <h3 class="text-xl md:text-2xl lg:text-3xl font-bold mb-12">
                Reset Password
            </h3>

            <div class="mb-4">
                <LoginInput v-model="form.username" name="username" label="Username" />
            </div>

            <div class="mb-4">
                <LoginInput v-model="form.password" name="password" type="password" label="Password" />
            </div>

            <div class="mb-4">
                <LoginInput v-model="form.password_confirmation" name="password_confirmation" type="password" label="Confirm password" />
            </div>

            <div class="flex items-start">
                <Link href="/login" class="text-sm text-blue-500 hover:text-blue-600"> Remember password? </Link>
            </div>

            <button type="submit" class="button bg-blue-600 mb-6 mt-4 w-full text-white py-2 rounded"
                :disabled="form.processing">
                <span v-if="form.processing">Reseting password...</span>
                <span v-else>Reset password</span>
            </button>
        </form>
    </div>
</template>
