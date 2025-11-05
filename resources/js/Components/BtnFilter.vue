<script setup>
import { ref } from "vue";
import { Icon } from "@iconify/vue";

const props = defineProps({
    options: {
        type: Array,
        default: () => []
    },
    selectedValue: {
        type: Array,
        default: () => []
    }
});

const emit = defineEmits(["update:selectedValue"]);
const isOpen = ref(false);

const toggleSelection = (kelas) => {
    const selected = [...props.selectedValue];
    const index = selected.indexOf(kelas);
    if (index > -1) {
        selected.splice(index, 1);
    } else {
        selected.push(kelas);
    }
    emit("update:selectedValue", selected);
};

const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
};
</script>

<template>
    <div class="relative overflow-visible">
        <button class="flex-center button bg-btnpurple hover:bg-btnpurpledark pr-3 cursor-pointer"
            @click="toggleDropdown">
            <span> Kelas </span>
            <Icon icon="mdi:filter" class="size-6 ml-1.5" />
        </button>
        <div v-if="isOpen" class="absolute top-full right-0 mt-2 px-3 py-2 space-y-3 z-10 min-w-[120px] bg-white rounded-md border border-tborder shadow-lg font-medium">
            <label v-for="(kelas, index) in options" :key="kelas" class="flex-center justify-between text-sm">
                <input type="checkbox" :id="`kelas-${index}`" :name="`kelas-${index}`" :value="kelas" class="size-4"
                    :checked="selectedValue.includes(kelas)" @change="toggleSelection(kelas)" />
                <span>{{ kelas }}</span>
            </label>
        </div>
    </div>
</template>
