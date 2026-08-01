<script setup>
import { Link } from '@inertiajs/vue3'

import Dropdown from '@/Components/Dropdown.vue'
import DropdownLink from '@/Components/DropdownLink.vue'
defineProps({
    projects: Object,
});
</script>

<template>
    <div class="min-h-screen bg-gray-100 flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-slate-800 text-white flex flex-col">

            <div class="p-6 text-2xl font-bold border-b border-slate-700">
                SIPPD
            </div>

            <nav class="flex-1 p-4 space-y-2">

                <Link
                    :href="route('penilai.dashboard')"
                    class="block rounded-lg px-4 py-3 hover:bg-slate-700"
                >
                    Dashboard
                </Link>

                <Link
                    :href="route('approval.index')"
                    class="block rounded-lg px-4 py-3 hover:bg-slate-700"
                >
                    Permohonan Masuk
                </Link>      
                
                <Link
                    :href="route('approval.history')"
                    class="block rounded-lg px-4 py-3 hover:bg-slate-700"
                >
                    Histori Penilaian
                </Link>                       

            </nav>

        </aside>

        <!-- Content -->
        <div class="flex-1 flex flex-col">

            <!-- Navbar -->
            <nav class="bg-white border-b shadow-sm">

                <div class="flex justify-between items-center px-6 h-16">

                    <div>

                        <h1 class="font-semibold text-lg">
                            Sistem Informasi Persetujuan Dokumen
                        </h1>

                    </div>

                    <div class="flex items-center">

                        <Dropdown align="right" width="48">

                            <template #trigger>

                                <button
                                    class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-medium text-gray-600 hover:text-gray-800"
                                >

                                    {{ $page.props.auth.user.name }}

                                    <svg
                                        class="ml-2 h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 011.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>

                                </button>

                            </template>

                            <template #content>

                                <div class="px-4 py-3 border-b">

                                    <div class="font-semibold">
                                        {{ $page.props.auth.user.name }}
                                    </div>

                                    <div class="text-sm text-gray-500">
                                        {{ $page.props.auth.user.email }}
                                    </div>

                                </div>

                                <DropdownLink :href="route('profile.edit')">
                                    Profile
                                </DropdownLink>

                                <DropdownLink
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                >
                                    Logout
                                </DropdownLink>

                            </template>

                        </Dropdown>

                    </div>

                </div>

            </nav>

            <!-- Page Content -->
            <main class="flex-1 p-6">

                <slot />

            </main>

        </div>

    </div>
</template>