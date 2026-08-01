<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    project: Object,
});

const form = useForm({
    code: props.project.code,
    name: props.project.name,
    description: props.project.description,
    status: props.project.status,
});

const submit = () => {
    form.put(route('projects.update', props.project.id));
};
</script>

<template>
    <Head title="Edit Project" />

    <AdminLayout>
        <div class="max-w-3xl mx-auto">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold">
                        Edit Project
                    </h1>
                    <p class="text-gray-500">
                        Ubah data project
                    </p>
                </div>

                <Link
                    :href="route('projects.index')"
                    class="text-blue-600 hover:underline"
                >
                    Kembali
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow p-6">

                <form @submit.prevent="submit">

                    <!-- Kode -->
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">
                            Kode Project
                        </label>

                        <input
                            v-model="form.code"
                            type="text"
                            class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                        >

                        <div
                            v-if="form.errors.code"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.code }}
                        </div>
                    </div>

                    <!-- Nama -->
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">
                            Nama Project
                        </label>

                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                        >

                        <div
                            v-if="form.errors.name"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.name }}
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">
                            Deskripsi
                        </label>

                        <textarea
                            v-model="form.description"
                            rows="5"
                            class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                        ></textarea>

                        <div
                            v-if="form.errors.description"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.description }}
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <label class="block mb-2 font-medium">
                            Status
                        </label>

                        <select
                            v-model="form.status"
                            class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                        >
                            <option value="active">
                                Active
                            </option>

                            <option value="inactive">
                                Inactive
                            </option>
                        </select>

                        <div
                            v-if="form.errors.status"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.status }}
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-3">

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg disabled:opacity-50"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Update Project' }}
                        </button>

                        <Link
                            :href="route('projects.index')"
                            class="bg-gray-300 hover:bg-gray-400 px-6 py-2 rounded-lg"
                        >
                            Batal
                        </Link>

                    </div>

                </form>

            </div>

        </div>
    </AdminLayout>
</template>