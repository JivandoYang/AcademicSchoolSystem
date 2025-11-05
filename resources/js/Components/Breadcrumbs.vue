<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    trail: {
        type: Array,
        required: true
    }
});
</script>

<template>
    <template v-for="(crumb, index) in trail" :key="index">
        <Link v-if="crumb.link" :href="crumb.link" class="cursor-pointer text-primary font-semibold text-xs md:text-sm">
        {{ crumb.name }}
        </Link>
        <span v-else class="cursor-pointer text-primary font-semibold text-xs md:text-sm">
            {{ crumb.name }}
        </span>
        <span v-if="index < trail.length - 1" class="text-primary font-semibold text-sm">
            /
        </span>
    </template>
</template>
