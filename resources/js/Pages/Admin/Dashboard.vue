<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head  } from '@inertiajs/vue3';
defineProps({
    projects: Object,
});
</script>

<template>
    <Head title="Dashboard Admin" />

    <AdminLayout>
        <h1 class="text-2xl font-bold">
            Dashboard Admin
        </h1>
    </AdminLayout>
</template>