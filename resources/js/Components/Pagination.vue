<script setup>
import { Icon } from "@iconify/vue";
import { Link } from "@inertiajs/vue3";

defineProps({
    paginator: {
        type: Object,
        required: true,
    }
});
</script>

<template>
    <div class="flex-center justify-between text-primary font-semibold my-3 text-xs md:text-sm lg:text-base">
        <p>Showing {{ paginator.from }} to {{ paginator.to }} of {{ paginator.total }} records</p>
        <div class="flex-center space-x-2">
            <div v-for="(link, index) in paginator.links" :key="index">
                <Link :is="link.url ? Link : 'span'" :href="link.url || ''" :preserve-scroll="true"
                    :class="{
                    'text-slate-300': !link.url,
                    'opacity-80': link.active
                    }">
                    <template v-if="link.label.includes('Previous')">
                        <Icon icon="mdi:greater-than" class="w-5 h-6 rotate-180" />
                    </template>
                    <template v-else-if="link.label.includes('Next')">
                        <Icon icon="mdi:greater-than" class="w-5 h-6" />
                    </template>
                    <template v-else>
                        {{ link.label }}
                    </template>
                </Link>
            </div>
        </div>
    </div>
</template>
