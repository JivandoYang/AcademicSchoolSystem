<script setup>
import { useForm } from '@inertiajs/vue3';
import loginBg from '../../assets/LoginBg.jpg';
import LoginInput from '../Components/LoginInput.vue';
import { toast } from "vue3-toastify";

const form = useForm({
    username: '',
    password: '',
    remember: false,
});

const submitForm = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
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
                Welcome To SIA Witama Senior High School
            </h3>

            <div class="mb-4">
                <LoginInput v-model="form.username" name="username" label="Username"/>
            </div>

            <div class="mb-4">
                <LoginInput v-model="form.password" name="password" type="password" label="Password"/>
            </div>

            <div class="flex justify-between">
                <div class="flex items-center">
                    <input id="remember" type="checkbox" v-model="form.remember"
                        class="w-4 h-4 border border-gray-300 rounded-sm bg-gray-50" />
                    <label for="remember" class="ms-2 text-sm">Remember me</label>
                </div>
                <Link href="/reset" class="text-sm text-blue-500 hover:text-blue-600"> Forgot password? </Link>
            </div>

            <button type="submit" class="button bg-blue-600 mb-6 mt-4 w-full text-white py-2 rounded"
                :disabled="form.processing">
                <span v-if="form.processing">Logging in...</span>
                <span v-else>Login</span>
            </button>
        </form>
    </div>
</template>
