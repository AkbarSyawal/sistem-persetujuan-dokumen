<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import Pagination from '@/Components/Pagination.vue';
import Swal from 'sweetalert2';

const props = defineProps({
    projects: Object,
    filters: Object,
});

const search = useForm({
    search: props.filters?.search ?? '',
});

const destroy = (project) => {
    Swal.fire({
        title: 'Hapus Project?',
        text: `Project "${project.name}" akan dihapus.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('projects.destroy', project.id), {
                preserveScroll: true,
                onSuccess: () => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Project berhasil dihapus.',
                        timer: 1500,
                        showConfirmButton: false,
                    });
                },
            });
        }
    });
};

const submitSearch = () => {
    router.get(
        route('projects.index'),
        {
            search: search.search,
        },
        {
            preserveState: true,
            replace: true,
        }
    );
};

const resetSearch = () => {
    search.search = '';

    router.get(
        route('projects.index'),
        {},
        {
            preserveState: true,
            replace: true,
        }
    );
};
</script>

<template>
    <Head title="Master Project" />

    <AdminLayout>

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold">
                    Master Project
                </h1>

                <p class="text-gray-500">
                    Kelola data project
                </p>
            </div>

            <Link
                :href="route('projects.create')"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg"
            >
                + Tambah Project
            </Link>
        </div>

        <div class="bg-white rounded-xl shadow p-4 mb-5">

            <div class="flex gap-3">

                <input
                    v-model="search.search"
                    @keyup.enter="submitSearch"
                    type="text"
                    placeholder="Cari kode atau nama project..."
                    class="border rounded-lg px-4 py-2 flex-1"
                />

                <button
                    @click="submitSearch"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 rounded-lg"
                >
                    Cari
                </button>

                <button
                    @click="resetSearch"
                    class="bg-gray-300 hover:bg-gray-400 px-5 rounded-lg"
                >
                    Reset
                </button>

            </div>

        </div>        

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="px-4 py-3 text-left">No</th>

                        <th class="px-4 py-3 text-left">Kode</th>

                        <th class="px-4 py-3 text-left">Nama Project</th>

                        <th class="px-4 py-3 text-left">Status</th>

                        <th class="px-4 py-3 text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <tr
                        v-for="(project,index) in projects.data"
                        :key="project.id"
                        class="border-t"
                    >

                        <td class="px-4 py-3">
                            {{ index + 1 }}
                        </td>

                        <td class="px-4 py-3">
                            {{ project.code }}
                        </td>

                        <td class="px-4 py-3">
                            {{ project.name }}
                        </td>

                        <td class="px-4 py-3">

                            <span
                                class="px-2 py-1 rounded text-white text-sm"
                                :class="project.status == 'active'
                                    ? 'bg-green-600'
                                    : 'bg-red-600'"
                            >
                                {{ project.status }}
                            </span>

                        </td>

                        <td class="px-4 py-3 text-center">

                            <Link
                                :href="route('projects.edit',project.id)"
                                class="text-blue-600 mr-3"
                            >
                                Edit
                            </Link>

                            <button
                                @click="destroy(project)"
                                class="text-red-600 hover:text-red-800"
                            >
                                Hapus
                            </button>

                        </td>

                    </tr>

                    <tr v-if="projects.data.length==0">

                        <td
                            colspan="5"
                            class="text-center py-6 text-gray-500"
                        >
                            Data project masih kosong.
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>
<Pagination
    :links="projects.links"
/>
    </AdminLayout>

</template>