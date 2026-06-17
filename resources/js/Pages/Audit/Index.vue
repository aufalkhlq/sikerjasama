<template>
    <AppLayout title="Dashboard">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Proposal yang Ditugaskan untuk Anda
            </h2>
        </template>

        <div class="py-0">
            <div class="w-full">
                <div class="bg-white overflow-hidden shadow-xl">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Proposal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asal Rekanan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Laporan</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="proposal in props.proposals.data" :key="proposal.id">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ proposal.name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ proposal.partner_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ proposal.created_at }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <primary-button @click="openModal(proposal)">Periksa</primary-button>
                            </td>
                        </tr>
                        </tbody>
                    </table>

                    <div
                        v-if="props.proposals?.links?.length"
                        class="px-6 py-4 border-t border-gray-100 flex flex-wrap gap-2 justify-end bg-white"
                    >
                        <Link
                            v-for="link in props.proposals.links"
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
        </div>
        <Modal :show="showModal" @close="closeModal" size="2xl">
            <template #title>
                <div>
                    <h3 class="font-bold text-[20px]">Konfirmasi Pencairan Dana</h3>
                    <small>Riset Bersama Energi Terbarukan</small>
                </div>
            </template>
            <template #body>
                <div>
                    <div class="border w-full p-3">
                        <h5>File Laporan Keuangan: Laporan_Keuangan_Magang.pdf</h5>
                        <primary-button @click="downloadFile" class="w-full my-3">
                            Lihat File dan Unduh
                        </primary-button>
                    </div>
                </div>
                <div class="mt-3">
                    <label class="font-medium">Catatan untuk Keuangan (opsional)</label>
                    <textarea
                        rows="4"
                        class="w-full border-gray-300 rounded-md shadow-sm mt-1"
                        placeholder="Masukkan catatan jika diperlukan..."
                    ></textarea>
                </div>
            </template>
            <template #footer>
                <secondary-button class="mr-2" @click="closeModal()">Batal</secondary-button>
                <success-button @click="submit()">Setujui Laporan</success-button>
            </template>
        </Modal>

    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, reactive, computed } from 'vue'
import { router } from '@inertiajs/vue3';
import PrimaryButton from "@/Components/PrimaryButton.vue";
import StatusLabel from "@/Components/StatusLabel.vue";

import Modal from '@/Components/Modal.vue'
import SecondaryButton from "@/Components/SecondaryButton.vue";
import SuccessButton from "@/Components/SuccessButton.vue";
import {Link} from "@inertiajs/vue3";

const showModal = ref(false);
const selectedId = ref(null)

function openModal(item = null) {
    selectedId.value = item;
    showModal.value = true;
}
const selectedProposal = computed(() => selectedId.value || {});
const props = defineProps({
    proposals: Object
});


function downloadFile() {
    if (!selectedProposal.value.file_pendukung) {
        alert("File tidak tersedia.");
        return;
    }

    window.open(`/download/file-pendukung/${selectedProposal.value.id}`, '_blank');
}

function submit() {
    if (!selectedProposal.value.id) {
        alert("Proposal tidak valid.");
        return;
    }

    router.post(`/audit/proposals/${selectedProposal.value.id}/approve`, {}, {
        onSuccess: () => {
            closeModal();
        }
    });
}

function closeModal() {
    showModal.value = false;
    selectedId.value = null;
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

