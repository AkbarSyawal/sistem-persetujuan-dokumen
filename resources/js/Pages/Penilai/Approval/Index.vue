<script setup>
import PenilaiLayout from '@/Layouts/PenilaiLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
    requests: Object,
    filters: {
        type: Object,
        default: () => ({
            search: '',
        }),
    },
});

const search = ref(props.filters.search);

let timeout = null;

watch(search, (value) => {

    clearTimeout(timeout);

    timeout = setTimeout(() => {

        router.get(
            route('approval.index'),
            {
                search: value,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            }
        );

    }, 500);

});

const statusLabel = (status) => {
    const labels = {
        draft: 'Draft',
        submitted: 'Menunggu Penilaian',
        revision: 'Revisi',
        approved: 'Disetujui',
        rejected: 'Ditolak',
    };

    return labels[status] ?? status;
};

const statusClass = (status) => {
    const classes = {
        draft: 'bg-gray-100 text-gray-700',
        submitted: 'bg-blue-100 text-blue-700',
        revision: 'bg-yellow-100 text-yellow-700',
        approved: 'bg-green-100 text-green-700',
        rejected: 'bg-red-100 text-red-700',
    };

    return classes[status] ?? 'bg-gray-100 text-gray-700';
};
</script>

<template>

    <Head title="Permohonan Masuk" />

    <PenilaiLayout>

<div class="flex items-center justify-between mb-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Permohonan Masuk
        </h1>

        <p class="text-gray-500 mt-1">
            Daftar permohonan dokumen yang menunggu penilaian
        </p>
    </div>

    <input
        v-model="search"
        type="text"
        placeholder="Cari No. Permohonan / Judul..."
        class="border rounded-lg px-4 py-2 w-80"
    />

</div>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="px-4 py-3 text-left">
                            No
                        </th>

                        <th class="px-4 py-3 text-left">
                            No. Permohonan
                        </th>

                        <th class="px-4 py-3 text-left">
                            Project
                        </th>

                        <th class="px-4 py-3 text-left">
                            Pemohon
                        </th>

                        <th class="px-4 py-3 text-left">
                            Judul
                        </th>

                        <th class="px-4 py-3 text-left">
                            Status
                        </th>

                        <th class="px-4 py-3 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr
                        v-for="(request, index) in requests.data"
                        :key="request.id"
                        class="border-t hover:bg-gray-50"
                    >

                        <td class="px-4 py-3">
                            {{ index + 1 }}
                        </td>

                        <td class="px-4 py-3 font-medium">
                            {{ request.request_number }}
                        </td>

                        <td class="px-4 py-3">
                            {{ request.project?.name ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            {{ request.pemohon?.name ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            {{ request.title }}
                        </td>

                        <td class="px-4 py-3">

                            <span
                                class="px-3 py-1 rounded-full text-xs font-medium"
                                :class="statusClass(request.status)"
                            >
                                {{ statusLabel(request.status) }}
                            </span>

                        </td>

                        <td class="px-4 py-3 text-center">

                            <Link
                                :href="route(
                                    'approval.show',
                                    request.id
                                )"
                                class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm"
                            >
                                Review
                            </Link>

                        </td>

                    </tr>

                    <tr v-if="requests.data.length === 0">

                        <td
                            colspan="7"
                            class="text-center py-10 text-gray-500"
                        >

                            <div class="text-4xl mb-2">
                                📄
                            </div>

                            Belum ada permohonan yang perlu dinilai.

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

        <!-- Pagination -->

        <div
            v-if="requests.links && requests.links.length > 3"
            class="flex justify-center gap-1 mt-6"
        >

            <template
                v-for="(link, index) in requests.links"
                :key="index"
            >

                <Link
                    v-if="link.url"
                    :href="link.url"
                    class="px-3 py-2 rounded-lg border text-sm"
                    :class="link.active
                        ? 'bg-blue-600 text-white border-blue-600'
                        : 'bg-white text-gray-700 hover:bg-gray-50'"
                    v-html="link.label"
                />

                <span
                    v-else
                    class="px-3 py-2 rounded-lg border text-sm text-gray-400"
                    v-html="link.label"
                />

            </template>

        </div>
<Pagination
    :links="requests.links"
/>
    </PenilaiLayout>

</template>