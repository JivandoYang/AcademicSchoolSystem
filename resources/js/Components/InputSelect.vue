<script setup>
import { computed } from 'vue'
import { Icon } from "@iconify/vue";

const model = defineModel({ type: null, required: true })

const props = defineProps({
    options: {
        type: Array,
        required: true,
    },
    name: {
        type: String,
        required: true,
    },
    labelKey: {
        type: String,
        required: true,
    },
    valueKey: {
        type: String,
        required: true,
    },
    showLabel: {
        type: Boolean,
        default: true,
    },
})

const safeName = computed(() => props.name.toLowerCase().replace(/\s+/g, '_'))
</script>

<template>
    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-0" :class="showLabel ? 'max-w-3xl' : 'w-full'">
        <label v-if="showLabel" :for="safeName" class="basis-1/3 md:text-lg text-primary font-semibold">
            {{ name }} <span class="font-bold text-red-600">*</span>
        </label>
        <div :class="['relative', showLabel ? 'basis-2/3' : 'basis-full']">
            <select :id="safeName" :name="safeName" v-model="model" required
                class="appearance-none bg-white border rounded-sm w-full py-1.5 px-3 pr-10">
                <option value="" disabled selected>Pilih {{ name }}</option>
                <option v-for="option in options" :key="option[valueKey]" :value="option[valueKey]">
                    {{ option[labelKey] }}
                </option>
            </select>
            <Icon icon="mdi:chevron-down"
                class="absolute right-3 size-4 top-1/2 -translate-y-1/2 pointer-events-none z-10" />
        </div>
    </div>
</template>
