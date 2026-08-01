<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>

    <div
        v-if="links.length > 3"
        class="flex justify-center items-center gap-2 mt-6"
    >

        <template
            v-for="(link, index) in links"
            :key="index"
        >

            <Link
                v-if="link.url"
                :href="link.url"
                v-html="link.label"
                class="px-4 py-2 rounded-lg border text-sm transition"
                :class="link.active
                    ? 'bg-blue-600 text-white border-blue-600'
                    : 'bg-white hover:bg-gray-100 text-gray-700'"
            />

            <span
                v-else
                v-html="link.label"
                class="px-4 py-2 rounded-lg border text-gray-400 text-sm cursor-not-allowed"
            />

        </template>

    </div>

</template>