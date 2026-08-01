<script setup>
import PenilaiLayout from '@/Layouts/PenilaiLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

const props = defineProps({
    request: Object,
});

const form = useForm({
    note: '',
});

const approve = () => {

    Swal.fire({
        title: 'Setujui Permohonan?',
        text: 'Permohonan akan berubah menjadi Approved.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Setujui',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#16a34a',
    }).then((result) => {

        if (result.isConfirmed) {

            form.post(
                route(
                    'approval.approve',
                    props.request.id
                ),
                {
                    preserveScroll: true,

                    onSuccess: () => {

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Permohonan berhasil disetujui.',
                            timer: 1500,
                            showConfirmButton: false,
                        });

                    },
                }
            );

        }

    });

};

const revision = () => {

    if (!form.note.trim()) {

        Swal.fire({
            icon: 'warning',
            title: 'Catatan diperlukan',
            text: 'Berikan catatan revisi terlebih dahulu.',
        });

        return;
    }

    Swal.fire({
        title: 'Minta Revisi?',
        text: 'Permohonan akan dikembalikan kepada pemohon.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Minta Revisi',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#ca8a04',
    }).then((result) => {

        if (result.isConfirmed) {

            form.post(
                route(
                    'approval.revision',
                    props.request.id
                ),
                {
                    preserveScroll: true,

                    onSuccess: () => {

                        Swal.fire({
                            icon: 'success',
                            title: 'Revisi Diminta',
                            text: 'Permohonan dikembalikan kepada pemohon.',
                            timer: 1500,
                            showConfirmButton: false,
                        });

                    },
                }
            );

        }

    });

};

const reject = () => {

    if (!form.note.trim()) {

        Swal.fire({
            icon: 'warning',
            title: 'Alasan diperlukan',
            text: 'Berikan alasan penolakan terlebih dahulu.',
        });

        return;
    }

    Swal.fire({
        title: 'Tolak Permohonan?',
        text: 'Permohonan akan berubah menjadi Rejected.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Tolak',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc2626',
    }).then((result) => {

        if (result.isConfirmed) {

            form.post(
                route(
                    'approval.reject',
                    props.request.id
                ),
                {
                    preserveScroll: true,

                    onSuccess: () => {

                        Swal.fire({
                            icon: 'success',
                            title: 'Permohonan Ditolak',
                            timer: 1500,
                            showConfirmButton: false,
                        });

                    },
                }
            );

        }

    });

};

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

const formatDate = (date) => {

    if (!date) {
        return '-';
    }

    return new Date(date).toLocaleString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });

};
</script>

<template>

    <Head title="Review Permohonan" />

    <PenilaiLayout>

        <!-- Header -->

        <div class="flex items-center justify-between mb-6">

            <div>

                <h1 class="text-2xl font-bold text-gray-800">
                    Review Permohonan
                </h1>

                <p class="text-gray-500 mt-1">
                    Periksa data dan dokumen permohonan
                </p>

            </div>

            <Link
                :href="route('approval.index')"
                class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg"
            >
                Kembali
            </Link>

        </div>


        <!-- Informasi Permohonan -->

        <div class="bg-white rounded-xl shadow p-6 mb-6">

            <div class="flex items-center justify-between mb-5">

                <div>

                    <p class="text-sm text-gray-500">
                        Nomor Permohonan
                    </p>

                    <h2 class="text-xl font-bold">
                        {{ request.request_number }}
                    </h2>

                </div>

                <span
                    class="px-4 py-2 rounded-full text-sm font-medium"
                    :class="statusClass(request.status)"
                >
                    {{ statusLabel(request.status) }}
                </span>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Project -->

                <div>

                    <p class="text-sm text-gray-500">
                        Project
                    </p>

                    <p class="font-medium mt-1">
                        {{ request.project?.name ?? '-' }}
                    </p>

                </div>


                <!-- Pemohon -->

                <div>

                    <p class="text-sm text-gray-500">
                        Pemohon
                    </p>

                    <p class="font-medium mt-1">
                        {{ request.pemohon?.name ?? '-' }}
                    </p>

                </div>


                <!-- Judul -->

                <div class="md:col-span-2">

                    <p class="text-sm text-gray-500">
                        Judul Permohonan
                    </p>

                    <p class="font-medium mt-1">
                        {{ request.title }}
                    </p>

                </div>


                <!-- Deskripsi -->

                <div class="md:col-span-2">

                    <p class="text-sm text-gray-500">
                        Deskripsi
                    </p>

                    <div class="mt-2 bg-gray-50 rounded-lg p-4">

                        <p class="whitespace-pre-line text-gray-700">
                            {{ request.description || '-' }}
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <!-- Dokumen -->

<div class="bg-white rounded-xl shadow p-6 mb-6">

    <div class="mb-5">

        <h2 class="text-lg font-bold">
            Dokumen Lampiran
        </h2>

        <p class="text-sm text-gray-500">
            Periksa seluruh dokumen yang diunggah pemohon.
        </p>

    </div>

    <div
        v-if="request.files && request.files.length"
        class="space-y-3"
    >

        <div
            v-for="file in request.files"
            :key="file.id"
            class="flex items-center justify-between border rounded-lg p-4"
        >

            <div class="flex items-center gap-3">

                <div class="text-2xl">
                    📄
                </div>

                <div>

                    <p class="font-medium">
                        {{ file.original_name }}
                    </p>

                    <p class="text-sm text-gray-500">
                        {{ file.mime_type ?? '-' }}
                    </p>

                    <p class="text-xs text-gray-400">
                        {{ file.file_size }} bytes
                    </p>

                </div>

            </div>

            <a
                :href="file.file_url"
                target="_blank"
                rel="noopener noreferrer"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm"
            >
                Lihat Dokumen
            </a>

        </div>

    </div>

    <div
        v-else
        class="text-center py-8 text-gray-500"
    >
        Belum ada dokumen yang diunggah.
    </div>

</div>


        <!-- Form Penilaian -->

        <div
            v-if="request.status === 'submitted'"
            class="bg-white rounded-xl shadow p-6 mb-6"
        >

            <h2 class="text-lg font-bold mb-1">
                Penilaian Permohonan
            </h2>

            <p class="text-sm text-gray-500 mb-5">
                Berikan keputusan terhadap permohonan ini.
            </p>


            <!-- Catatan -->

            <div class="mb-6">

                <label class="block font-medium mb-2">
                    Catatan Penilai
                </label>

                <textarea
                    v-model="form.note"
                    rows="5"
                    placeholder="Masukkan catatan, alasan revisi, atau alasan penolakan..."
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-200"
                ></textarea>

                <div
                    v-if="form.errors.note"
                    class="text-red-500 text-sm mt-1"
                >
                    {{ form.errors.note }}
                </div>

            </div>


            <!-- Tombol -->

            <div class="flex flex-wrap gap-3">

                <button
                    type="button"
                    @click="approve"
                    :disabled="form.processing"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg disabled:opacity-50"
                >
                    ✓ Approve
                </button>


                <button
                    type="button"
                    @click="revision"
                    :disabled="form.processing"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg disabled:opacity-50"
                >
                    ↻ Minta Revisi
                </button>


                <button
                    type="button"
                    @click="reject"
                    :disabled="form.processing"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg disabled:opacity-50"
                >
                    ✕ Reject
                </button>

            </div>

        </div>


        <!-- Histori Approval -->

        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="text-lg font-bold mb-5">
                Histori Penilaian
            </h2>

            <div
                v-if="request.approvals && request.approvals.length"
                class="space-y-4"
            >

                <div
                    v-for="approval in request.approvals"
                    :key="approval.id"
                    class="border-l-4 border-blue-500 bg-gray-50 rounded-r-lg p-4"
                >

                    <div class="flex justify-between">

                        <div>

                            <p class="font-medium">

                                {{ approval.penilai?.name ?? 'Penilai' }}

                            </p>

                            <span
                                class="inline-block mt-1 px-3 py-1 rounded-full text-xs"
                                :class="statusClass(approval.status)"
                            >
                                {{ statusLabel(approval.status) }}
                            </span>

                        </div>

                        <span class="text-sm text-gray-500">

                            {{ formatDate(approval.created_at) }}

                        </span>

                    </div>

                    <p
                        v-if="approval.note"
                        class="mt-3 text-gray-700"
                    >
                        {{ approval.note }}
                    </p>

                </div>

            </div>

            <div
                v-else
                class="text-center py-6 text-gray-500"
            >
                Belum ada histori penilaian.
            </div>

        </div>

    </PenilaiLayout>

</template>