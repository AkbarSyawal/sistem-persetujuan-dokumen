<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({

    code: '',

    name: '',

    description: '',

    status: 'active',

});

const submit = () => {

    form.post(route('projects.store'));

};
</script>

<template>

    <Head title="Tambah Project" />

    <AdminLayout>

        <div class="max-w-3xl mx-auto">

            <div class="flex items-center justify-between mb-6">

                <h1 class="text-2xl font-bold">
                    Tambah Project
                </h1>

                <Link
                    :href="route('projects.index')"
                    class="text-blue-600"
                >
                    Kembali
                </Link>

            </div>

            <div class="bg-white rounded-xl shadow p-6">

                <form @submit.prevent="submit">

                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Kode Project
                        </label>

                        <input
                            v-model="form.code"
                            type="text"
                            class="w-full border rounded-lg px-3 py-2"
                        >

                        <div
                            v-if="form.errors.code"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.code }}
                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Nama Project
                        </label>

                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full border rounded-lg px-3 py-2"
                        >

                        <div
                            v-if="form.errors.name"
                            class="text-red-600 text-sm mt-1"
                        >
                            {{ form.errors.name }}
                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Deskripsi
                        </label>

                        <textarea
                            rows="5"
                            v-model="form.description"
                            class="w-full border rounded-lg px-3 py-2"
                        />

                    </div>

                    <div class="mb-6">

                        <label class="block mb-2 font-medium">
                            Status
                        </label>

                        <select
                            v-model="form.status"
                            class="w-full border rounded-lg px-3 py-2"
                        >
                            <option value="active">
                                Active
                            </option>

                            <option value="inactive">
                                Inactive
                            </option>

                        </select>

                    </div>

                    <div class="flex gap-3">

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg"
                        >
                            Simpan
                        </button>

                        <Link
                            :href="route('projects.index')"
                            class="bg-gray-300 px-6 py-2 rounded-lg"
                        >
                            Batal
                        </Link>

                    </div>

                </form>

            </div>

        </div>

    </AdminLayout>

</template>