<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Modal from '@/Components/Modal.vue';
import ReviewRekananModal from './Partials/ReviewRekananModal.vue';

const props = defineProps({
    list_agency: {
        type: Object,
        default: () => ({ data: [], links: [] }),
    },
    dosen: {
        type: Array,
        default: () => [],
    },
});

// shortcut
const agencies = computed(() => props.list_agency.data ?? []);

// state modal
const showModal = ref(false);
const selectedAgency = ref(null);

// TODO: nanti ganti dengan data dari backend kalau sudah siap
const internalPics = computed(() =>
    (props.dosen || []).map((d) => ({
        id: d.id,
        name: d.name,
        // pilih field yg kamu punya di tabel users
        department: d.department ?? d.functional_position ?? '',
    }))
);

// buka / tutup modal
const openReview = (agency) => {
    selectedAgency.value = agency;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    selectedAgency.value = null;
};

// helper format tanggal
const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
};

// handler approve / reject dari modal (sementara console.log, nanti bisa router.post)
const handleApprove = (payload) => {
    if (!payload?.agency?.id) return;
    router.patch(
        route('pengajuan-rekanan.review', payload.agency.id),
        {
            status: 'verified',
            status_note: payload.note ?? null,
            pics: payload.selected_pics ?? [],
        },
        {
            preserveScroll: true,
            onSuccess: closeModal,
        }
    );
};

const handleReject = (payload) => {
    if (!payload?.agency?.id) return;
    router.patch(
        route('pengajuan-rekanan.review', payload.agency.id),
        {
            status: 'rejected',
            status_note: payload.note ?? null,
        },
        {
            preserveScroll: true,
            onSuccess: closeModal,
        }
    );
};
</script>

<template>
    <AppLayout title="Pengajuan Rekanan">
        <div class="w-full">
            <div class="bg-white overflow-hidden shadow-xl rounded-lg">
                <div class="flex justify-between items-center mb-4 px-6 pt-6">
                    <div class="font-bold text-[20px]">
                        Review Pengajuan Akun Rekanan Baru
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            >
                                Nama Institusi
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            >
                                Nama PIC Pengaju
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            >
                                Tanggal Pengajuan
                            </th>
                            <th
                                class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider text-right"
                            >
                                Aksi
                            </th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-if="!agencies.length">
                            <td
                                colspan="4"
                                class="px-6 py-8 text-center text-gray-500"
                            >
                                Belum ada pengajuan rekanan.
                            </td>
                        </tr>

                        <tr
                            v-for="agency in agencies"
                            :key="agency.id"
                            class="hover:bg-gray-50"
                        >
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ agency.name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ agency.creator?.name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ formatDate(agency.created_at) }}
                            </td>
                            <td
                                class="px-6 py-4 text-sm text-right text-gray-700"
                            >
                                <button
                                    type="button"
                                    class="inline-flex items-center rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700"
                                    @click="openReview(agency)"
                                >
                                    Review
                                </button>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div
                    v-if="list_agency?.links?.length"
                    class="px-6 py-4 border-t border-gray-100 flex flex-wrap gap-2 justify-end bg-white"
                >
                    <Link
                        v-for="link in list_agency.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        v-html="link.label"
                        class="px-3 py-1 rounded text-sm"
                        :class="[
                            link.active
                                ? 'bg-blue-600 text-white'
                                : 'bg-white text-gray-700 border border-gray-200',
                            !link.url
                                ? 'opacity-50 cursor-default'
                                : 'hover:bg-gray-100',
                        ]"
                    />
                </div>
            </div>
        </div>

        <!-- MODAL pakai komponen Modal milikmu -->
        <Modal :show="showModal" @close="closeModal" size="4xl">
            <template #title>
                <span class="font-bold !text-[20px]">Review &amp; Verifikasi Pengajuan Rekanan</span>
            </template>

            <template #body>
                <ReviewRekananModal
                    v-if="selectedAgency"
                    :agency="selectedAgency"
                    :internal-pics="internalPics"
                    @close="closeModal"
                    @approve="handleApprove"
                    @reject="handleReject"
                />
            </template>
        </Modal>
    </AppLayout>
</template>
