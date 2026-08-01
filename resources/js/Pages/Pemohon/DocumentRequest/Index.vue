<script setup>
import PemohonLayout from '@/Layouts/PemohonLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import Swal from 'sweetalert2';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
    requests: Object,
    filters: {
        type: Object,
        default: () => ({
            search: '',
        }),
    },
});

const search = ref(props.filters.search);

let timeout = null;

watch(search, (value) => {

    clearTimeout(timeout);

    timeout = setTimeout(() => {

        router.get(
            route('document-requests.index'),
            {
                search: value,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            }
        );

    }, 500);

});

const destroy = (request) => {
    Swal.fire({
        title: 'Hapus Draft?',
        text: request.title,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('document-requests.destroy', request.id));
        }
    });
};

const submitRequest = (request) => {
    Swal.fire({
        title: 'Submit Permohonan?',
        text: 'Setelah dikirim Anda tidak bisa mengubah draft.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Submit',
    }).then((result) => {
        if (result.isConfirmed) {
            router.post(route('document-requests.submit', request.id));
        }
    });
};
</script>

<template>

    <Head title="Permohonan Dokumen" />

    <PemohonLayout>

<div class="flex justify-between items-center mb-6">

    <div>

        <h1 class="text-2xl font-bold">
            Permohonan Dokumen
        </h1>

        <p class="text-gray-500">
            Kelola permohonan dokumen
        </p>

    </div>

    <div class="flex items-center gap-3">

        <input
            v-model="search"
            type="text"
            placeholder="Cari No Permohonan / Judul..."
            class="border rounded-lg px-4 py-2 w-72"
        />

        <Link
            :href="route('document-requests.create')"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg"
        >
            + Permohonan Baru
        </Link>

    </div>

</div>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">No Permohonan</th>
                        <th class="px-4 py-3">Project</th>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <tr
                        v-for="(request,index) in requests.data"
                        :key="request.id"
                        class="border-t"
                    >

                        <td class="px-4 py-3">
                            {{ index+1 }}
                        </td>

                        <td class="px-4 py-3">
                            {{ request.request_number }}
                        </td>

                        <td class="px-4 py-3">
                            {{ request.project.name }}
                        </td>

                        <td class="px-4 py-3">
                            {{ request.title }}
                        </td>

                        <td class="px-4 py-3">

                            <span
                                class="px-2 py-1 rounded text-white text-sm"
                                :class="{
                                    'bg-gray-500':request.status=='draft',
                                    'bg-blue-600':request.status=='submitted',
                                    'bg-yellow-500':request.status=='revision',
                                    'bg-green-600':request.status=='approved',
                                    'bg-red-600':request.status=='rejected'
                                }"
                            >
                                {{ request.status }}
                            </span>

                        </td>

                        <td class="px-4 py-3 text-center">

                            <Link
                                v-if="
                                request.status === 'approved'"                            
                                :href="route(
                                    'document-requests.history',
                                    request.id
                                )"
                                class="text-purple-600 mr-3"
                            >
                                Riwayat
                            </Link>                            

                            <template v-if="
                                request.status === 'draft' ||
                                request.status === 'revision' ||
                                request.status === 'rejected'">

                                <Link
                                    :href="route('document-requests.edit',request.id)"
                                    class="text-blue-600 mr-3"
                                >
                                    Edit
                                </Link>

                                <button
                                v-if="
                                request.status === 'draft' ||
                                request.status === 'revision' "
                                    @click="submitRequest(request)"
                                    class="text-green-600 mr-3"
                                >
                                    Submit
                                </button>

                                <button
                                v-if="
                                request.status === 'draft' ||
                                request.status === 'rejected'"                                
                                    @click="destroy(request)"
                                    class="text-red-600"
                                >
                                    Hapus
                                </button>

                            </template>



                        </td>

                    </tr>

                </tbody>

            </table>

        </div>
<Pagination
    :links="requests.links"
/>
    </PemohonLayout>

</template>