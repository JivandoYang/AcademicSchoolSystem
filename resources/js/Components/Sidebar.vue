<script setup>
import { ref, watch } from "vue";
import { Icon } from "@iconify/vue";
import sidebarLinks from "@/data/sidebarLinks.json";

const props = defineProps({
    isOpen: Boolean,
    role: String,
    currentUrl: String,
});

const openDropdown = ref({});
const menu = ref([]);

watch(() => props.role, (newRole) => {
    menu.value = sidebarLinks[newRole] ?? [];
}, { immediate: true });

const toggleDropdown = (category) => {
    openDropdown.value[category] = !openDropdown.value[category];
};
</script>

<template>
    <div class="h-full font-poppins z-30 transition-all bg-white duration-300 sm:relative absolute overflow-hidden"
        :class="[props.isOpen ? 'w-52' : 'w-0']">
        <nav class="py-4 px-2.5">
            <ul class="text-base pt-1">
                <template v-for="(item) in menu" :key="item.link || item.category">
                    <!-- Menu Utama -->
                    <li v-if="!item.category" class="text-primary mb-5">
                        <div :class="[
                            'flex-center cursor-pointer pl-4 rounded-md transition-all duration-200',
                            currentUrl.startsWith(item.link)
                                ? 'bg-primary text-white'
                                : 'hover:bg-primary hover:text-white'
                        ]">
                            <div class="flex-center flex-1">
                                <Icon v-if="item.icon" :icon="item.icon" class="size-6 mr-1.5" />
                                <Link :href="item.link" class="flex-1 block py-3 font-bold whitespace-nowrap">
                                {{ item.name }}
                                </Link>
                            </div>
                        </div>
                    </li>

                    <!-- Menu dengan Category -->
                    <li v-else class="text-primary mb-5 rounded-md"
                        :class="openDropdown[item.category] ? 'bg-primary text-white' : 'text-primary hover:bg-primary hover:text-white'">
                        <div class="overflow-hidden">
                            <div class="flex-center justify-between cursor-pointer w-full py-3 px-4"
                                @click="toggleDropdown(item.category)">
                                <div class="flex">
                                    <Icon v-if="item.icon" :icon="item.icon" class="size-6 mr-1.5" />
                                    <p class="font-bold whitespace-nowrap">{{ item.category }}</p>
                                </div>
                                <Icon icon="bxs:up-arrow" class="size-3 -mr-2 transition-transform duration-300"
                                    :class="{ 'rotate-180': openDropdown[item.category] }" />
                            </div>
                        </div>
                        <div v-show="openDropdown[item.category]" class="transition-all duration-300">
                            <ul class="font-semibold pb-1.5 rounded-md rounded-t-none bg-primary">
                                <li v-for="link in item.links" :key="link.link" class="duration-200 cursor-pointer"
                                    :class="currentUrl.startsWith(link.link)
                                        ? 'text-white'
                                        : 'text-nonactive hover:text-white'">
                                    <Link :href="link.link" class="px-4 py-3 flex-center">
                                    <span class="ml-2 mr-3 text-xl leading-none align-middle">•</span>
                                    <p class="whitespace-nowrap">{{ link.name }}</p>
                                    </Link>
                                </li>
                            </ul>
                        </div>
                    </li>
                </template>
                <!-- Logout -->
                <li class="text-primary mb-5">
                    <div
                        class="flex-center cursor-pointer pl-4 rounded-md text-primary hover:bg-primary hover:text-white transition-all duration-200">
                        <div class="flex-center">
                            <Icon icon="mdi:logout" class="size-6 mr-1.5" />
                            <Link href="/logout" method="post" class="flex-1 text-start font-bold py-3 cursor-pointer">
                            Logout
                            </Link>
                        </div>
                    </div>
                </li>
            </ul>
        </nav>
    </div>
</template>
