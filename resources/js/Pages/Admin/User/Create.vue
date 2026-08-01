<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    roles: Array,
});

const form = useForm({

    name: '',

    email: '',

    password: '',

    role: '',

});

const submit = () => {

    form.post(route('user.store'));

};
</script>

<template>

    <Head title="Tambah User" />

    <AdminLayout>

        <div class="max-w-3xl mx-auto">

            <div class="flex items-center justify-between mb-6">

                <div>

                    <h1 class="text-2xl font-bold">
                        Tambah User
                    </h1>

                    <p class="text-gray-500">
                        Tambahkan pengguna baru
                    </p>

                </div>

                <Link
                    :href="route('user.index')"
                    class="text-blue-600"
                >
                    Kembali
                </Link>

            </div>

            <div class="bg-white rounded-xl shadow p-6">

                <form @submit.prevent="submit">

                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Nama
                        </label>

                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full border rounded-lg px-3 py-2"
                        >

                        <div
                            v-if="form.errors.name"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.name }}
                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Email
                        </label>

                        <input
                            v-model="form.email"
                            type="email"
                            class="w-full border rounded-lg px-3 py-2"
                        >

                        <div
                            v-if="form.errors.email"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.email }}
                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Password
                        </label>

                        <input
                            v-model="form.password"
                            type="password"
                            class="w-full border rounded-lg px-3 py-2"
                        >

                        <div
                            v-if="form.errors.password"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.password }}
                        </div>

                    </div>

                    <div class="mb-6">

                        <label class="block mb-2 font-medium">
                            Role
                        </label>

                        <select
                            v-model="form.role"
                            class="w-full border rounded-lg px-3 py-2"
                        >

                            <option value="">
                                -- Pilih Role --
                            </option>

                            <option
                                v-for="role in roles"
                                :key="role.id"
                                :value="role.name"
                            >
                                {{ role.name }}
                            </option>

                        </select>

                        <div
                            v-if="form.errors.role"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.role }}
                        </div>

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
                            :href="route('user.index')"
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