<script setup>

import PenilaiLayout from '@/Layouts/PenilaiLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
    approvals: Object,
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
            route('approval.history'),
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

const actionLabel = (action) => {

    const labels = {
        approved: 'Disetujui',
        revision: 'Revisi',
        rejected: 'Ditolak',
    };

    return labels[action] ?? action ?? '-';
};

const actionClass = (action) => {

    const classes = {
        approved: 'bg-green-100 text-green-700',
        revision: 'bg-yellow-100 text-yellow-700',
        rejected: 'bg-red-100 text-red-700',
    };

    return classes[action]
        ?? 'bg-gray-100 text-gray-700';
};

const formatDate = (date) => {

    if (!date) {
        return '-';
    }

    return new Date(date).toLocaleString(
        'id-ID',
        {
            dateStyle: 'medium',
            timeStyle: 'short'
        }
    );
};

</script>

<template>

    <Head title="Histori Penilaian" />

    <PenilaiLayout>

        <!-- HEADER -->

<div class="flex items-center justify-between mb-6">

    <div>

        <h1 class="text-2xl font-bold text-gray-800">
            Histori Penilaian
        </h1>

        <p class="text-gray-500 mt-1">
            Riwayat seluruh penilaian permohonan dokumen.
        </p>

    </div>

    <div class="flex items-center gap-3">

        <input
            v-model="search"
            type="text"
            placeholder="Cari No. Permohonan / Judul..."
            class="border rounded-lg px-4 py-2 w-80"
        />

        <Link
            :href="route('approval.index')"
            class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg"
        >
            Permohonan Masuk
        </Link>

    </div>

</div>


        <!-- TABLE -->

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
                            Penilai
                        </th>

                        <th class="px-4 py-3 text-left">
                            Hasil
                        </th>

                        <th class="px-4 py-3 text-left">
                            Tanggal
                        </th>

                        <th class="px-4 py-3 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <tr
                        v-for="(approval, index) in approvals.data"
                        :key="approval.id"
                        class="border-t hover:bg-gray-50"
                    >

                        <!-- NO -->

                        <td class="px-4 py-3">

                            {{
                                (approvals.current_page - 1)
                                * approvals.per_page
                                + index
                                + 1
                            }}

                        </td>


                        <!-- NOMOR PERMOHONAN -->

                        <td class="px-4 py-3 font-medium">

                            {{
                                approval.document_request
                                    ?.request_number ?? '-'
                            }}

                        </td>


                        <!-- PROJECT -->

                        <td class="px-4 py-3">

                            {{
                                approval.document_request
                                    ?.project?.name ?? '-'
                            }}

                        </td>


                        <!-- PEMOHON -->

                        <td class="px-4 py-3">

                            {{
                                approval.document_request
                                    ?.pemohon?.name ?? '-'
                            }}

                        </td>


                        <!-- JUDUL -->

                        <td class="px-4 py-3">

                            {{
                                approval.document_request
                                    ?.title ?? '-'
                            }}

                        </td>


                        <!-- PENILAI -->

                        <td class="px-4 py-3">

                            {{
                                approval.penilai?.name ?? '-'
                            }}

                        </td>


                        <!-- STATUS -->

                        <td class="px-4 py-3">

                            <span
                                class="px-3 py-1 rounded-full text-xs font-medium"
                                :class="actionClass(approval.action)"
                            >
                                {{ actionLabel(approval.action) }}
                            </span>

                        </td>


                        <!-- TANGGAL -->

                        <td class="px-4 py-3 text-sm text-gray-500">

                            {{
                                formatDate(
                                    approval.created_at
                                )
                            }}

                        </td>


                        <!-- AKSI -->

                        <td class="px-4 py-3 text-center">

                            <Link
                                :href="route(
                                    'approval.show',
                                    approval.document_request_id
                                )"
                                class="text-blue-600 hover:underline"
                            >
                                Lihat
                            </Link>

                        </td>

                    </tr>


                    <!-- EMPTY -->

                    <tr
                        v-if="approvals.data.length === 0"
                    >

                        <td
                            colspan="9"
                            class="text-center py-10 text-gray-500"
                        >

                            <div class="text-4xl mb-2">
                                📋
                            </div>

                            Belum ada histori penilaian.

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->

        <Pagination
            :links="approvals.links"
        />

    </PenilaiLayout>

</template>