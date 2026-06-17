<template>
    <AppLayout title="Dashboard">
        <div class="pb-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Konfirmasi Penyelesaian Kerjasama
            </h2>
            <p>Berikut adalah daftar kerjasama yang tekah selesai dan menunggu konfirmasi akhir Anda untuk dipublishkan ke repository</p>
        </div>
        <div class="py-0">
            <div class="w-full">
                <div class="bg-white overflow-hidden shadow-xl">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Proposal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rekanan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pic Bertugas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl. Laporan Final</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="proposal in proposals" :key="proposal.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ proposal.name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ proposal.creator?.name || '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ proposal.pic?.name || '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <!-- gunakan updated_at sebagai contoh tanggal laporan final -->
                                {{ fmt(proposal.updated_at) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <primary-button @click="openModal(proposal)">Review & Konfirmasi</primary-button>
                            </td>
                        </tr>
                        <tr v-if="!proposals.length">
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                Tidak ada kerjasama yang menunggu publikasi.
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <Modal :show="showModal" @close="closeModal" size="2xl">
            <template #title>
                <div>
                    <h3 class="font-bold text-[20px]">Review Akhir & Publikasi Repository</h3>
                    <small v-if="selectedProposal">{{ selectedProposal.name }}</small>
                </div>
            </template>
            <template #body>
                <div class="max-w-3xl mx-auto space-y-4 text-sm text-slate-800">
                    <!-- Ringkasan Proyek -->
                    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm" v-if="selectedProposal">
                        <h2 class="text-base font-semibold text-slate-900 mb-4">Ringkasan Proyek</h2>

                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-2 gap-x-8">
                            <div class="flex flex-col">
                                <dt class="text-xs font-medium text-slate-500">Rekanan</dt>
                                <dd class="text-sm font-medium text-slate-900">
                                    {{ selectedProposal.creator?.name || '-' }}
                                </dd>
                            </div>

                            <div class="flex flex-col">
                                <dt class="text-xs font-medium text-slate-500">PIC</dt>
                                <dd class="text-sm font-medium text-slate-900">
                                    {{ selectedProposal.pic?.name || '-' }}
                                </dd>
                            </div>

                            <div class="flex flex-col hidden">
                                <dt class="text-xs font-medium text-slate-500">Periode</dt>
                                <dd class="text-sm font-medium text-slate-900">
                                    {{ fmt(selectedProposal.created_at) }} – {{ fmt(selectedProposal.updated_at) }}
                                </dd>
                            </div>

                            <div class="flex flex-col">
                                <dt class="text-xs font-medium text-slate-500">Total Dana</dt>
                                <dd class="text-sm font-semibold text-slate-900">
                                    {{ selectedProposal.total ?? '-' }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Dokumen Final -->
                    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                        <h2 class="text-base font-semibold text-slate-900 mb-4">Dokumen Final</h2>

                        <ul class="space-y-2">
                            <!-- Proposal Awal -->
                            <li class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex h-7 w-7 items-center justify-center rounded-md bg-slate-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-600" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M4 3a2 2 0 00-2 2v10.5A1.5 1.5 0 003.5 17h13a1.5 1.5 0 001.5-1.5V7.414a2 2 0 00-.586-1.414l-3.414-3.414A2 2 0 0012.586 2H4zm8 1.5V7h3.5L12 4.5z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm text-slate-800">Proposal Awal</span>
                                </div>
                                <a v-if="selectedProposal?.proposal_file"
                                   :href="selectedProposal.proposal_file"
                                   target="_blank"
                                   class="text-sm font-medium text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                                    Lihat Dokumen
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M12.293 3.293a1 1 0 011.414 0L18 7.586a1 1 0 01-1.414 1.414L14 6.414V15a1 1 0 11-2 0V6.414L9.414 9A1 1 0 018 7.586l4.293-4.293z" />
                                    </svg>
                                </a>
                                <span v-else class="text-xs text-slate-400">Tidak ada dokumen</span>
                            </li>

                            <!-- Laporan Keuangan Final -->
                            <li class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex h-7 w-7 items-center justify-center rounded-md bg-slate-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-600" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M4 3a2 2 0 00-2 2v10.5A1.5 1.5 0 003.5 17h13a1.5 1.5 0 001.5-1.5V7.414a2 2 0 00-.586-1.414l-3.414-3.414A2 2 0 0012.586 2H4zm8 1.5V7h3.5L12 4.5z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm text-slate-800">Laporan Keuangan Final</span>
                                </div>
                                <a v-if="selectedProposal?.file_pendukung"
                                   :href="selectedProposal.file_pendukung"
                                   target="_blank"
                                   class="text-sm font-medium text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                                    Lihat Dokumen
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M12.293 3.293a1 1 0 011.414 0L18 7.586a1 1 0 01-1.414 1.414L14 6.414V15a1 1 0 11-2 0V6.414L9.414 9A1 1 0 018 7.586l4.293-4.293z" />
                                    </svg>
                                </a>
                                <span v-else class="text-xs text-slate-400">Tidak ada dokumen</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Checkbox Pernyataan -->
                    <label class="flex items-start gap-2 text-xs text-slate-700">
                        <input type="checkbox" class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span>
            Saya menyatakan kerjasama ini telah selesai sepenuhnya, laporan keuangan telah diperiksa, dan seluruh
            data dapat dipublikasikan ke repository data kerjasama.
        </span>
                    </label>
                </div>
            </template>
            <template #footer>
                <secondary-button class="mr-2" @click="closeModal()">Batal</secondary-button>
                <primary-button :disabled="!selectedProposal" @click="submitPublish">
                    Konfirmasi & Terbitkan
                </primary-button>
            </template>
        </Modal>

    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, reactive, computed } from 'vue'
import PrimaryButton from "@/Components/PrimaryButton.vue";
import StatusLabel from "@/Components/StatusLabel.vue";

import Modal from '@/Components/Modal.vue'
import SecondaryButton from "@/Components/SecondaryButton.vue";
import SuccessButton from "@/Components/SuccessButton.vue";
import { router } from '@inertiajs/vue3'

const props = defineProps({
    proposals: {
        type: Array,
        default: () => []
    }
})

const showModal = ref(false);
const selectedProposal = ref(null)

function openModal(item = null) {
    selectedProposal.value = item;
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    selectedProposal.value = null;
}

function submitPublish() {
    if (!selectedProposal.value) return;

    router.post(route('publish-cooperation.publish', selectedProposal.value.id), {}, {
        onSuccess: () => {
            closeModal();
        },
    });
}


const kegiatanForm = reactive({
    nama: '',
    mulai: '',
    selesai: ''
})

const kegiatanList = ref([
    // contoh data awal:
    // { id: 1, nama: 'Brainstormin', mulai: '2025-11-01', selesai: '2025-11-02' },
])

const canAdd = computed(() => {
    const { nama, mulai, selesai } = kegiatanForm
    if (!nama || !mulai || !selesai) return false
    return new Date(mulai) <= new Date(selesai)
})

function addKegiatan () {
    if (!canAdd.value) return
    kegiatanList.value.push({
        id: Date.now(),
        nama: kegiatanForm.nama.trim(),
        mulai: kegiatanForm.mulai,
        selesai: kegiatanForm.selesai
    })
    // urutkan berdasarkan tanggal mulai
    kegiatanList.value.sort((a, b) => new Date(a.mulai) - new Date(b.mulai))
    // reset form
    kegiatanForm.nama = ''
    kegiatanForm.mulai = ''
    kegiatanForm.selesai = ''
}

function removeKegiatan (id) {
    kegiatanList.value = kegiatanList.value.filter(k => k.id !== id)
}

function fmt(dateStr) {
    if (!dateStr) return ''
    return new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })
        .format(new Date(dateStr))
}
</script>
