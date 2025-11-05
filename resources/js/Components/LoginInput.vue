<script setup>
const model = defineModel({
    type: null,
})

defineProps({
    name: {
        type: String,
        required: true,
    },
    type: {
        type: String,
        default: "text",
    },
})
</script>

<template>
    <div class="relative z-0 w-full mb-10 group">
        <input
            :type="type"
            :name="name"
            :id="name"
            v-model="model"
            class="block pt-3 pb-1.5 px-0 w-full text-lg text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-blue-600 peer"
            placeholder=""
        />
        <label
            :for="name"
            class="absolute text-lg text-gray-500 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6"
        >
            {{ name }}
        </label>
    </div>
</template>
