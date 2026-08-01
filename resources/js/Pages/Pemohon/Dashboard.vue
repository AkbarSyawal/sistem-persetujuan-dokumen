<script setup>
import AdminLayout from '@/Layouts/PemohonLayout.vue';
import { Head  } from '@inertiajs/vue3';
defineProps({
    projects: Object,
});
</script>

<template>
    <Head title="Dashboard Permohon" />

    <AdminLayout>
        <h1 class="text-2xl font-bold">
            Dashboard Permohon
        </h1>
    </AdminLayout>
</template>