<script setup>
import PemohonLayout from '@/Layouts/PemohonLayout.vue';
import {
    Head,
    Link,
    useForm,
    router
} from '@inertiajs/vue3';

import Swal from 'sweetalert2';

const props = defineProps({
    request: Object,
    projects: Array,
});

const form = useForm({
    project_id: props.request.project_id,
    title: props.request.title,
    description: props.request.description ?? '',
    files: [],
});


// =====================================================
// FILE BARU
// =====================================================

const handleFiles = (event) => {

    form.files = Array.from(event.target.files);

};


// =====================================================
// HAPUS FILE DARI LIST FILE BARU
// =====================================================

const removeNewFile = (index) => {

    form.files.splice(index, 1);

};


// =====================================================
// HAPUS FILE YANG SUDAH TERSIMPAN
// =====================================================

const deleteExistingFile = (file) => {

    Swal.fire({

        title: 'Hapus dokumen?',

        text: `Dokumen "${file.original_name}" akan dihapus.`,

        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: 'Ya, Hapus',

        cancelButtonText: 'Batal',

    }).then((result) => {

        if (result.isConfirmed) {

            router.delete(
                route(
                    'document-files.destroy',
                    file.id
                ),
                {
                    preserveScroll: true,
                }
            );

        }

    });

};


// =====================================================
// SUBMIT
// =====================================================

const submit = () => {

    form
        .transform((data) => ({
            ...data,

            _method: 'PUT',
        }))
        .post(
            route(
                'document-requests.update',
                props.request.id
            ),
            {
                forceFormData: true,

                preserveScroll: true,
            }
        );

};
</script>


<template>

    <Head title="Edit Permohonan" />

    <PemohonLayout>

        <div class="max-w-4xl mx-auto">


            <!-- HEADER -->

            <div class="flex justify-between items-center mb-6">

                <div>

                    <h1 class="text-2xl font-bold">
                        Edit Permohonan
                    </h1>

                    <p class="text-gray-500">
                        Perbarui data permohonan dan dokumen
                    </p>

                </div>


                <Link
                    :href="route('document-requests.index')"
                    class="text-blue-600 hover:underline"
                >
                    Kembali
                </Link>

            </div>



            <!-- FORM -->

            <div class="bg-white rounded-xl shadow p-6">

                <form
                    @submit.prevent="submit"
                >


                    <!-- =====================================
                         PROJECT
                    ====================================== -->

                    <div class="mb-5">

                        <label class="block font-medium mb-2">
                            Project
                        </label>

                        <select
                            v-model="form.project_id"
                            class="w-full border rounded-lg px-3 py-2"
                        >

                            <option value="">
                                -- Pilih Project --
                            </option>

                            <option
                                v-for="project in projects"
                                :key="project.id"
                                :value="project.id"
                            >

                                {{ project.name }}

                            </option>

                        </select>


                        <div
                            v-if="form.errors.project_id"
                            class="text-red-500 text-sm mt-1"
                        >

                            {{ form.errors.project_id }}

                        </div>

                    </div>



                    <!-- =====================================
                         JUDUL
                    ====================================== -->

                    <div class="mb-5">

                        <label class="block font-medium mb-2">
                            Judul Permohonan
                        </label>

                        <input
                            v-model="form.title"
                            type="text"
                            class="w-full border rounded-lg px-3 py-2"
                        >


                        <div
                            v-if="form.errors.title"
                            class="text-red-500 text-sm mt-1"
                        >

                            {{ form.errors.title }}

                        </div>

                    </div>



                    <!-- =====================================
                         DESKRIPSI
                    ====================================== -->

                    <div class="mb-6">

                        <label class="block font-medium mb-2">
                            Deskripsi
                        </label>

                        <textarea
                            rows="6"
                            v-model="form.description"
                            class="w-full border rounded-lg px-3 py-2"
                        ></textarea>


                        <div
                            v-if="form.errors.description"
                            class="text-red-500 text-sm mt-1"
                        >

                            {{ form.errors.description }}

                        </div>

                    </div>



                    <!-- =====================================
                         DOKUMEN LAMA
                    ====================================== -->

                    <div class="mb-6">

                        <div class="mb-3">

                            <h2 class="text-lg font-bold">
                                Dokumen Terlampir
                            </h2>

                            <p class="text-sm text-gray-500">
                                Dokumen yang sudah tersimpan pada permohonan.
                            </p>

                        </div>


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

                                            {{
                                                (
                                                    file.file_size /
                                                    1024 /
                                                    1024
                                                ).toFixed(2)
                                            }}

                                            MB

                                        </p>

                                    </div>

                                </div>


                                <div class="flex gap-2">


                                    <!-- LIHAT -->

                                    <a
                                        :href="file.file_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm"
                                    >

                                        Lihat

                                    </a>


                                    <!-- HAPUS -->

                                    <button
                                        type="button"
                                        @click="deleteExistingFile(file)"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm"
                                    >

                                        Hapus

                                    </button>

                                </div>

                            </div>

                        </div>


                        <div
                            v-else
                            class="border border-dashed rounded-lg p-6 text-center text-gray-500"
                        >

                            Belum ada dokumen.

                        </div>

                    </div>



                    <!-- =====================================
                         UPLOAD FILE BARU
                    ====================================== -->

                    <div class="mb-6">

                        <label class="block font-medium mb-2">

                            Tambah Dokumen

                        </label>


                        <input
                            type="file"
                            multiple
                            @change="handleFiles"
                            accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                            class="w-full border rounded-lg px-3 py-2"
                        />


                        <p class="text-sm text-gray-500 mt-2">

                            Format:
                            PDF, DOC, DOCX, XLS, XLSX,
                            JPG, JPEG, PNG.

                            Maksimal 10 MB per file.

                        </p>


                        <div
                            v-if="form.errors.files"
                            class="text-red-500 text-sm mt-1"
                        >

                            {{ form.errors.files }}

                        </div>



                        <!-- FILE BARU -->

                        <div
                            v-if="form.files.length"
                            class="mt-4 space-y-2"
                        >

                            <div
                                v-for="(file, index) in form.files"
                                :key="index"
                                class="flex items-center justify-between border rounded-lg p-3"
                            >

                                <div>

                                    <p class="font-medium">

                                        {{ file.name }}

                                    </p>

                                    <p class="text-sm text-gray-500">

                                        {{
                                            (
                                                file.size /
                                                1024 /
                                                1024
                                            ).toFixed(2)
                                        }}

                                        MB

                                    </p>

                                </div>


                                <button
                                    type="button"
                                    @click="removeNewFile(index)"
                                    class="text-red-600 hover:text-red-800"
                                >

                                    Hapus

                                </button>

                            </div>

                        </div>


                        <!-- ERROR FILE -->

                        <div
                            v-for="(error, key) in form.errors"
                            :key="key"
                        >

                            <div
                                v-if="key.startsWith('files.')"
                                class="text-red-500 text-sm mt-1"
                            >

                                {{ error }}

                            </div>

                        </div>

                    </div>



                    <!-- =====================================
                         BUTTON
                    ====================================== -->

                    <div class="flex gap-3">

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg disabled:opacity-50"
                        >

                            {{
                                form.processing
                                    ? 'Menyimpan...'
                                    : 'Update Draft'
                            }}

                        </button>


                        <Link
                            :href="route('document-requests.index')"
                            class="bg-gray-300 hover:bg-gray-400 px-6 py-2 rounded-lg"
                        >

                            Batal

                        </Link>

                    </div>

                </form>

            </div>

        </div>

    </PemohonLayout>

</template>