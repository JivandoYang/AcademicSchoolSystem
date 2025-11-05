<script setup>
import { computed } from 'vue'

const model = defineModel({ type: null, required: true })

const props = defineProps({
    name: {
        type: String,
        required: true,
    },
    type: {
        type: String,
        default: "text",
    },
    placeholder:{
        type: String,
        default: "",
    },
    showLabel: {
        type: Boolean,
        default: true,
    },
    nullable: {
        type: Boolean,
        default: false
    }
})

const safeName = computed(() => props.name.toLowerCase().replace(/\s+/g, '_'))
</script>

<template>
    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-0" :class="showLabel ? 'max-w-3xl' : 'w-full'">
        <label v-if="showLabel" :for="safeName" class="w-full md:basis-1/3 md:text-lg text-primary font-semibold">
            {{ name }} <span class="font-bold text-red-600">*</span>
        </label>
        <input :required="!nullable" :type="type" :name="safeName" :id="safeName" v-model="model" :placeholder="placeholder" :class="[
            showLabel ? 'w-full md:basis-2/3' : 'w-full', 'border rounded-sm py-1.5 px-3'
        ]" />
    </div>
</template>
