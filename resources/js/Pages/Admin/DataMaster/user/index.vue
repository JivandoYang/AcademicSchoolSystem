<script setup>
import { Icon } from "@iconify/vue";
import { ref } from "vue";
import Pagination from "@/Components/Pagination.vue";
import Search from "@/Components/Search.vue";

const props = defineProps({
    users: Object,
    searchterm: String
})
const search = ref(props.searchterm);
</script>

<template>
    <div class="py-4 px-6 bg-white rounded-md font-poppins w-full min-w-1/2 max-w-full">
        <Breadcrumbs :trail="[
            { name: 'Data Master' },
            { name: 'User' }
        ]" />
        <h2 class="heading2">Tabel User</h2>
        <div class="flex flex-wrap gap-2 md:justify-end">
            <Search v-model="search" :placeholder="'Cari User...'" :routes="'admin.user.index'" />
            <Link :href="route('admin.user.create')" class="flex-center button bg-btnblue hover:bg-btnbluedark">
            <Icon icon="typcn:plus" class="size-6 mr-1.5" />
            <span> Add User </span>
            </Link>
        </div>
        <div class="relative overflow-x-auto mt-2 mb-4 sm:mt-4">
            <table class="w-full text-sm border border-tborder font-inter border-collapse">
                <thead class="text-sm text-theadtext uppercase border-tborder bg-bgtheader">
                    <tr>
                        <th class="thead-text w-13">No</th>
                        <th class="thead-text">Pemilik</th>
                        <th class="thead-text">Username</th>
                        <th class="thead-text">Role</th>
                        <th class="thead-text">Aksi</th>
                    </tr>
                </thead>
                <tbody v-if="users.data.length" class="text-tcontent">
                    <tr v-for="(user, index) in users.data" :key="index">
                        <td class="tbody-text w-13">{{ users.from + index }}</td>
                        <td class="tbody-text">
                            {{ user.siswa?.nama_siswa || user.guru?.nama_guru || '-' }}
                        </td>
                        <td class="tbody-text">{{ user.username }}</td>
                        <td class="tbody-text capitalize">{{ user.role }}</td>
                        <td class="tbody-text">
                            <Link :href="route('admin.user.edit', user.id_user)"
                                class="button2 inline-flex bg-amber-500 mr-1">
                            <Icon icon="mdi:pencil" class="size-6" />
                            </Link>
                            <DeleteButton :key="user.id_user" :id="user.id_user" :routes="'admin.user.destroy'" />
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td colspan="5" class="text-center font-semibold text-tcontent p-4 text-sm md:text-base">Tidak
                            ada user</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination :paginator="users" />
    </div>
</template>