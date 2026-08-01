<script setup>

import PemohonLayout from '@/Layouts/PemohonLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    request: Object,
});

const statusClass = (status) => {

    return {
        draft: 'bg-gray-500',
        submitted: 'bg-blue-600',
        revision: 'bg-yellow-500',
        approved: 'bg-green-600',
        rejected: 'bg-red-600',
    }[status] ?? 'bg-gray-500';

};

const statusLabel = (status) => {

    return {
        draft: 'Draft',
        submitted: 'Submitted',
        revision: 'Revision',
        approved: 'Approved',
        rejected: 'Rejected',
    }[status] ?? status;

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

<Head title="Riwayat Permohonan" />

<PemohonLayout>

<div class="max-w-5xl mx-auto">

    <!-- HEADER -->

    <div class="flex justify-between items-center mb-6">

        <div>

            <h1 class="text-2xl font-bold">
                Riwayat Permohonan
            </h1>

            <p class="text-gray-500">
                Riwayat penilaian dan perubahan status permohonan.
            </p>

        </div>

        <Link
            :href="route('document-requests.index')"
            class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg"
        >
            Kembali
        </Link>

    </div>


    <!-- INFORMASI PERMOHONAN -->

    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <h2 class="text-lg font-bold mb-5">
            Informasi Permohonan
        </h2>

        <div class="grid md:grid-cols-2 gap-5">

            <div>

                <p class="text-sm text-gray-500">
                    Nomor Permohonan
                </p>

                <p class="font-semibold">
                    {{ request.request_number }}
                </p>

            </div>


            <div>

                <p class="text-sm text-gray-500">
                    Project
                </p>

                <p class="font-semibold">
                    {{ request.project?.name ?? '-' }}
                </p>

            </div>


            <div>

                <p class="text-sm text-gray-500">
                    Judul
                </p>

                <p class="font-semibold">
                    {{ request.title }}
                </p>

            </div>


            <div>

                <p class="text-sm text-gray-500">
                    Status
                </p>

                <span
                    class="inline-block px-3 py-1 rounded text-white text-sm"
                    :class="statusClass(request.status)"
                >
                    {{ statusLabel(request.status) }}
                </span>

            </div>

        </div>

    </div>


    <!-- STATUS TERKINI -->

    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <h2 class="text-lg font-bold mb-5">
            Status Permohonan
        </h2>

        <div class="flex items-center">

            <div
                class="w-4 h-4 rounded-full"
                :class="statusClass(request.status)"
            ></div>

            <div class="ml-4">

                <p class="font-semibold">
                    {{ statusLabel(request.status) }}
                </p>

                <p class="text-sm text-gray-500">
                    Status terakhir permohonan Anda.
                </p>

            </div>

        </div>

    </div>


    <!-- RIWAYAT PENILAIAN -->

    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <div class="mb-5">

            <h2 class="text-lg font-bold">
                Riwayat Penilaian
            </h2>

            <p class="text-sm text-gray-500">
                Riwayat proses penilaian oleh Penilai.
            </p>

        </div>


        <div
            v-if="
                request.approvals &&
                request.approvals.length
            "
            class="space-y-4"
        >

            <div
                v-for="approval in request.approvals"
                :key="approval.id"
                class="border rounded-xl p-5"
            >

                <div class="flex justify-between">

                    <div>

                        <p class="font-semibold">

                            {{
                                approval.penilai?.name
                                ?? 'Penilai'
                            }}

                        </p>

                        <p class="text-sm text-gray-500">

                            {{
                                formatDate(
                                    approval.created_at
                                )
                            }}

                        </p>

                    </div>


                    <span
                        class="px-3 py-1 rounded text-white text-sm"
                        :class="statusClass(approval.status)"
                    >

                        {{
                            statusLabel(
                                approval.status
                            )
                        }}

                    </span>

                </div>


                <div
                    v-if="approval.notes"
                    class="mt-4 bg-gray-50 rounded-lg p-4"
                >

                    <p class="text-sm font-medium mb-1">
                        Catatan Penilai
                    </p>

                    <p class="text-gray-700">
                        {{ approval.notes }}
                    </p>

                </div>

            </div>

        </div>


        <div
            v-else
            class="text-center py-8 text-gray-500"
        >

            Belum ada penilaian.

        </div>

    </div>


    <!-- RIWAYAT PERUBAHAN STATUS -->

    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <div class="mb-5">

            <h2 class="text-lg font-bold">
                Riwayat Revisi & Perubahan Status
            </h2>

            <p class="text-sm text-gray-500">
                Riwayat perubahan status permohonan.
            </p>

        </div>


        <div
            v-if="
                request.logs &&
                request.logs.length
            "
            class="relative"
        >

            <div
                v-for="(log, index) in request.logs"
                :key="log.id"
                class="relative flex gap-4 pb-8"
            >

                <!-- GARIS -->

                <div
                    v-if="
                        index <
                        request.logs.length - 1
                    "
                    class="absolute left-[7px] top-4 bottom-0 w-px bg-gray-300"
                ></div>


                <!-- DOT -->

                <div
                    class="relative z-10 w-4 h-4 rounded-full mt-1"
                    :class="statusClass(log.new_status)"
                ></div>


                <!-- CONTENT -->

                <div class="flex-1">

                    <div class="flex justify-between">

                        <div>

                            <p class="font-semibold">

                                {{
                                    statusLabel(
                                        log.old_status
                                    )
                                }}

                                →

                                {{
                                    statusLabel(
                                        log.new_status
                                    )
                                }}

                            </p>

                            <p class="text-sm text-gray-500">

                                {{
                                    log.user?.name
                                    ?? 'System'
                                }}

                                ·

                                {{
                                    formatDate(
                                        log.created_at
                                    )
                                }}

                            </p>

                        </div>

                    </div>


                    <div
                        v-if="log.description"
                        class="mt-2 bg-gray-50 rounded-lg p-3 text-sm"
                    >

                        {{ log.description }}

                    </div>


                    <!-- KHUSUS REVISI -->

                    <div
                        v-if="
                            log.new_status === 'revision'
                        "
                        class="mt-2 text-sm text-yellow-700"
                    >

                        ⚠ Permohonan membutuhkan
                        perbaikan.

                    </div>


                    <!-- KHUSUS REJECT -->

                    <div
                        v-if="
                            log.new_status === 'rejected'
                        "
                        class="mt-2 text-sm text-red-700"
                    >

                        ✕ Permohonan ditolak.

                    </div>

                </div>

            </div>

        </div>


        <div
            v-else
            class="text-center py-8 text-gray-500"
        >

            Belum ada riwayat perubahan.

        </div>

    </div>


    <!-- DOKUMEN -->

    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="text-lg font-bold mb-5">
            Dokumen
        </h2>

        <div
            v-if="
                request.files &&
                request.files.length
            "
            class="space-y-3"
        >

            <div
                v-for="file in request.files"
                :key="file.id"
                class="flex items-center justify-between border rounded-lg p-4"
            >

                <div>

                    <p class="font-medium">
                        {{ file.original_name }}
                    </p>

                    <p class="text-sm text-gray-500">
                        {{ file.mime_type }}
                    </p>

                </div>

                <a
                    :href="file.file_url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm"
                >
                    Lihat
                </a>

            </div>

        </div>

        <div
            v-else
            class="text-center py-6 text-gray-500"
        >
            Tidak ada dokumen.
        </div>

    </div>

</div>

</PemohonLayout>

</template>