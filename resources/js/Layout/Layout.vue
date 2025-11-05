<script setup>
import { usePage } from '@inertiajs/vue3';
import { watch } from 'vue';
import { toast } from 'vue3-toastify';

</script>

<template>
    <div>
        <Head title="home"></Head>
        <header>
            <nav>
                <Link :href="route('home')">Home</Link>
                <Link href="/about">About</Link>
            </nav>
        </header>
        <main class="p-4">
            <slot></slot>
        </main>
    </div>
</template>