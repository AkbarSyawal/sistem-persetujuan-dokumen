<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import Pagination from '@/Components/Pagination.vue';
import { ref, watch } from 'vue';

const props = defineProps({
    users: Object,
    filters: Object,
});

const search = ref(props.filters.search ?? '');

watch(search, (value) => {
    router.get(
        route('user.index'),
        {
            search: value,
        },
        {
            preserveState: true,
            replace: true,
        }
    );
});

const destroy = (user) => {
    Swal.fire({
        title: 'Hapus User?',
        text: `User "${user.name}" akan dihapus.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('user.destroy', user.id), {
                preserveScroll: true,

                onSuccess: () => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'User berhasil dihapus.',
                        timer: 1500,
                        showConfirmButton: false,
                    });
                },
            });
        }
    });
};
</script>

<template>
    <Head title="Master User" />

    <AdminLayout>

        <div class="flex justify-between items-center mb-6">

            <div>

                <h1 class="text-2xl font-bold">
                    Master User
                </h1>

                <p class="text-gray-500">
                    Kelola data pengguna
                </p>

            </div>

            <div class="flex gap-3">

                <input
                    v-model="search"
                    type="text"
                    placeholder="Cari nama atau email..."
                    class="border rounded-lg px-4 py-2 w-72"
                />

                <Link
                    :href="route('user.create')"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg"
                >
                    + Tambah User
                </Link>

            </div>

        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Role</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <tr
                        v-for="(user,index) in users.data"
                        :key="user.id"
                        class="border-t"
                    >

                        <td class="px-4 py-3">
                            {{ index + 1 }}
                        </td>

                        <td class="px-4 py-3">
                            {{ user.name }}
                        </td>

                        <td class="px-4 py-3">
                            {{ user.email }}
                        </td>

                        <td class="px-4 py-3">

                            <span
                                v-if="user.roles.length"
                                class="px-2 py-1 rounded text-xs bg-blue-100 text-blue-700"
                            >
                                {{ user.roles[0].name }}
                            </span>

                        </td>

                        <td class="px-4 py-3 text-center">

                            <Link
                                :href="route('user.edit', user.id)"
                                class="text-blue-600 mr-3"
                            >
                                Edit
                            </Link>

                            <button
                                @click="destroy(user)"
                                class="text-red-600"
                            >
                                Hapus
                            </button>

                        </td>

                    </tr>

                    <tr v-if="users.data.length==0">

                        <td
                            colspan="5"
                            class="text-center py-6 text-gray-500"
                        >
                            Data user masih kosong.
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>
<Pagination
    :links="users.links"
/>
    </AdminLayout>

</template>