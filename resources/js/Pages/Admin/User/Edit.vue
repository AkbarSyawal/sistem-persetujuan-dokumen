<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    user: Object,
    roles: Array,
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    password: '',
    role: props.user.roles.length ? props.user.roles[0].name : '',
});

const submit = () => {
    form.put(route('user.update', props.user.id));
};
</script>

<template>
    <Head title="Edit User" />

    <AdminLayout>

        <div class="max-w-3xl mx-auto">

            <div class="flex items-center justify-between mb-6">

                <div>
                    <h1 class="text-2xl font-bold">
                        Edit User
                    </h1>

                    <p class="text-gray-500">
                        Perbarui data pengguna
                    </p>
                </div>

                <Link
                    :href="route('user.index')"
                    class="text-blue-600 hover:underline"
                >
                    Kembali
                </Link>

            </div>

            <div class="bg-white rounded-xl shadow p-6">

                <form @submit.prevent="submit">

                    <!-- Nama -->
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">
                            Nama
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

                    <!-- Email -->
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">
                            Email
                        </label>

                        <input
                            v-model="form.email"
                            type="email"
                            class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                        >

                        <div
                            v-if="form.errors.email"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.email }}
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">
                            Password Baru
                        </label>

                        <input
                            v-model="form.password"
                            type="password"
                            class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                            placeholder="Kosongkan jika tidak ingin mengubah password"
                        >

                        <p class="text-xs text-gray-500 mt-1">
                            Kosongkan password jika tidak ingin menggantinya.
                        </p>

                        <div
                            v-if="form.errors.password"
                            class="text-red-500 text-sm mt-1"
                        >
                            {{ form.errors.password }}
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="mb-6">
                        <label class="block mb-2 font-medium">
                            Role
                        </label>

                        <select
                            v-model="form.role"
                            class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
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

                    <!-- Tombol -->
                    <div class="flex gap-3">

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg disabled:opacity-50"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Update User' }}
                        </button>

                        <Link
                            :href="route('user.index')"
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