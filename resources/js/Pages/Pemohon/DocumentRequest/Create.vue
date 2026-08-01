<script setup>
import PemohonLayout from '@/Layouts/PemohonLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    projects: Array
});

const form = useForm({
    project_id: '',
    title: '',
    description: '',
    files: [],
});

const handleFiles = (event) => {
    form.files = Array.from(event.target.files);
};

const removeFile = (index) => {
    form.files.splice(index, 1);
};

const submit = () => {
    form.post(route('document-requests.store'), {
        forceFormData: true,
        preserveScroll: true,
    });
};
</script>

<template>

    <Head title="Permohonan Baru" />

    <PemohonLayout>

        <div class="max-w-4xl mx-auto">

            <!-- HEADER -->

            <div class="flex justify-between items-center mb-6">

                <div>
                    <h1 class="text-2xl font-bold">
                        Permohonan Baru
                    </h1>

                    <p class="text-gray-500">
                        Buat permohonan dokumen baru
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

            <div class="bg-white p-6 rounded-xl shadow">

                <form @submit.prevent="submit">


                    <!-- PROJECT -->

                    <div class="mb-5">

                        <label class="block mb-2 font-medium">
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


                    <!-- JUDUL -->

                    <div class="mb-5">

                        <label class="block mb-2 font-medium">
                            Judul Permohonan
                        </label>

                        <input
                            v-model="form.title"
                            type="text"
                            class="w-full border rounded-lg px-3 py-2"
                            placeholder="Masukkan judul permohonan"
                        />

                        <div
                            v-if="form.errors.title"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.title }}
                        </div>

                    </div>


                    <!-- DESKRIPSI -->

                    <div class="mb-5">

                        <label class="block mb-2 font-medium">
                            Deskripsi
                        </label>

                        <textarea
                            v-model="form.description"
                            rows="6"
                            class="w-full border rounded-lg px-3 py-2"
                            placeholder="Jelaskan permohonan dokumen..."
                        ></textarea>

                        <div
                            v-if="form.errors.description"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.description }}
                        </div>

                    </div>


                    <!-- DOCUMENT -->

                    <div class="mb-6">

                        <label class="block mb-2 font-medium">
                            Dokumen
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
                            PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG.
                            Maksimal 10 MB per file.
                        </p>

                        <div
                            v-if="form.errors.files"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.files }}
                        </div>


                        <!-- LIST FILE -->

                        <div
                            v-if="form.files.length"
                            class="mt-4 space-y-2"
                        >

                            <div
                                v-for="(file, index) in form.files"
                                :key="index"
                                class="flex items-center justify-between border rounded-lg px-4 py-3"
                            >

                                <div>

                                    <p class="font-medium">
                                        {{ file.name }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        {{
                                            (file.size / 1024 / 1024)
                                                .toFixed(2)
                                        }}
                                        MB
                                    </p>

                                </div>

                                <button
                                    type="button"
                                    @click="removeFile(index)"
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


                    <!-- BUTTON -->

                    <div class="flex gap-3">

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg disabled:opacity-50"
                        >

                            {{
                                form.processing
                                    ? 'Menyimpan...'
                                    : 'Simpan Draft'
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