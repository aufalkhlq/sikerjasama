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
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="proposal in props.proposals.data" :key="proposal.id">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ proposal.name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ proposal.partner_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <status-label :status="proposal.status"></status-label>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <primary-button @click="openModal(proposal)">Lihat Status</primary-button>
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
        <Modal :show="showModal" @close="closeModal" size="3xl">
            <template #title>
                <div>
                    <h3 class="font-bold text-[20px]">Status Pencairan: </h3>
                    <small>Audit Keuangan Magang</small>
                </div>
            </template>
            <template #body>
                <!-- Detail Rekening Penerima -->
                <div class="border rounded-lg p-4 mb-6">
                    <h3 class="font-semibold text-lg mb-3">Detail Rekening Penerima</h3>

                    <div class="grid grid-cols-3 gap-4 text-sm">
                        <div>
                            <div class="text-gray-500">Bank</div>
                            <div class="font-semibold">Bank Mandiri</div>
                        </div>

                        <div>
                            <div class="text-gray-500">Nomor Rekening</div>
                            <div class="font-semibold">123-00-0789123-4</div>
                        </div>

                        <div>
                            <div class="text-gray-500">Atas Nama</div>
                            <div class="font-semibold">PT. WASKITA KARYA (PERSERO) TBK</div>
                        </div>
                    </div>
                </div>

                <!-- Linimasa Proses -->
                <div>
                    <h3 class="font-semibold text-lg mb-3">Linimasa Proses Pencairan Dana</h3>

                    <div class="space-y-6">

                        <!-- Step 1 (Done) -->
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-green-500 text-white flex items-center justify-center text-sm">
                                ✓
                            </div>
                            <div>
                                <div class="font-semibold">Laporan Keuangan Disetujui PIC Departemen</div>
                                <div class="text-gray-500 text-sm">16 Sep 2025</div>
                            </div>
                        </div>

                        <!-- Step 2 (Done with Buttons) -->
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-green-500 text-white flex items-center justify-center text-sm">
                                ✓
                            </div>

                            <div class="w-full">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-semibold">Virtual Account dan Fakthur diajukan</div>
                                        <div class="text-gray-500 text-sm">17 Sep 2025</div>
                                    </div>

                                    <div class="flex gap-2">
                                        <button class="px-3 py-1 text-xs rounded bg-gray-200 hover:bg-gray-300" @click="openVaModal">
                                            📄 Kirim VA/FP ke rekanan
                                        </button>
                                        <button class="px-3 py-1 text-xs rounded bg-gray-200 hover:bg-gray-300" @click="openTransferModal">
                                            🧾 Kirim bukti Transfer ke rekanan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3 (In Progress) -->
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full border-2 border-blue-500 text-blue-500 flex items-center justify-center text-sm">
                                •
                            </div>
                            <div>
                                <div class="font-semibold">Proses Pencairan Dana / Proses pembayaran</div>
                                <div class="text-gray-500 text-sm">18 Sep 2025</div>
                            </div>
                        </div>

                        <!-- Step 4 (Pending / Not Yet Done) -->
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full border-2 border-gray-300 text-gray-400 flex items-center justify-center text-sm">
                                ○
                            </div>
                            <div>
                                <div class="font-semibold">Dana Telah Ditransfer / Pembayaran telah diterima</div>
                            </div>
                        </div>

                    </div>
                </div>

            </template>
            <template #footer>
                <secondary-button class="mr-2" @click="closeModal()">Tutup</secondary-button>
            </template>
        </Modal>

        <Modal :show="showVaModal" @close="closeVaModal" size="lg">
            <template #title>
                <h3 class="font-bold text-lg">Informasi Pembayaran</h3>
            </template>

            <template #body>
                <div class="space-y-4 text-sm">
                    <form @submit.prevent="submitVa">
                        <div>
                            <label class="block text-gray-600 mb-1">Nomor Virtual Account</label>
                            <input
                                v-model="vaForm.no_va"
                                type="text"
                                placeholder="VA Numeric"
                                class="w-full rounded border px-3 py-2"
                            />
                        </div>

                        <div class="mt-4">
                            <label class="block text-gray-600 mb-1">Faktur Pajak</label>
                            <label
                                class="inline-flex items-center gap-2 px-4 py-2 rounded bg-amber-400 text-white cursor-pointer"
                            >
                                <span class="material-icons text-sm">upload</span>
                                Upload Faktur
                                <input type="file" class="hidden" @change="onFileChangeVa" />
                            </label>
                            <span class="ml-2 text-gray-400">
                                {{ vaForm.file_faktur_pajak_1 ? vaForm.file_faktur_pajak_1.name : 'Belum ada file' }}
                            </span>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <secondary-button class="mr-2" @click.prevent="closeVaModal">Batal</secondary-button>
                            <primary-button type="submit">Informasikan Rekanan</primary-button>
                        </div>
                    </form>

                    <div>
                        <h4 class="font-semibold mb-1">Panduan Pembayaran</h4>
                        <ol class="list-decimal list-inside text-gray-600">
                            <li>Tutorial</li>
                            <li>Tutorial</li>
                            <li>Tutorial</li>
                        </ol>
                    </div>
                </div>
            </template>

            <template #footer>
                <!-- footer kosong karena tombol ada di dalam form -->
            </template>
        </Modal>

        <Modal :show="showTransferModal" @close="closeTransferModal" size="lg">
            <template #title>
                <h3 class="font-bold text-lg">Informasi Pencairan Dana</h3>
            </template>

            <template #body>
                <form @submit.prevent="submitTransfer" class="space-y-4 text-sm">
                    <div>
                        <label class="block text-gray-600 mb-1">Bukti Transfer</label>
                        <label
                            class="inline-flex items-center gap-2 px-4 py-2 rounded bg-amber-400 text-white cursor-pointer"
                        >
                            <span class="material-icons text-sm">upload</span>
                            Upload Bukti
                            <input type="file" class="hidden" @change="onFileChangeBukti" />
                        </label>
                        <span class="ml-2 text-gray-400">
                            {{ transferForm.file_bukti_tf ? transferForm.file_bukti_tf.name : 'Belum ada file' }}
                        </span>
                    </div>

                    <div>
                        <label class="block text-gray-600 mb-1">Faktur Pajak</label>
                        <label
                            class="inline-flex items-center gap-2 px-4 py-2 rounded bg-amber-400 text-white cursor-pointer"
                        >
                            <span class="material-icons text-sm">upload</span>
                            Upload Faktur
                            <input type="file" class="hidden" @change="onFileChangeFaktur2" />
                        </label>
                        <span class="ml-2 text-gray-400">
                            {{ transferForm.file_faktur_pajak_2 ? transferForm.file_faktur_pajak_2.name : 'Belum ada file' }}
                        </span>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <secondary-button class="mr-2" @click.prevent="closeTransferModal">Batal</secondary-button>
                        <primary-button type="submit">Informasikan Rekanan</primary-button>
                    </div>
                </form>
            </template>

            <template #footer>
                <!-- footer kosong karena tombol ada di dalam form -->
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

const showVaModal = ref(false)
const showTransferModal = ref(false)

function openVaModal() {
    showVaModal.value = true
}

function closeVaModal() {
    showVaModal.value = false
}

function openTransferModal() {
    showTransferModal.value = true
}

function closeTransferModal() {
    showTransferModal.value = false
}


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

const vaForm = reactive({
    no_va: '',
    file_faktur_pajak_1: null,
});

const transferForm = reactive({
    file_bukti_tf: null,
    file_faktur_pajak_2: null,
});

function onFileChangeVa(event) {
    vaForm.file_faktur_pajak_1 = event.target.files[0] || null;
}

function onFileChangeBukti(event) {
    transferForm.file_bukti_tf = event.target.files[0] || null;
}

function onFileChangeFaktur2(event) {
    transferForm.file_faktur_pajak_2 = event.target.files[0] || null;
}

function submitVa() {
    if (!selectedProposal.value.id) {
        alert('Proposal tidak valid.');
        return;
    }

    const formData = new FormData();
    formData.append('no_va', vaForm.no_va || '');
    if (vaForm.file_faktur_pajak_1) {
        formData.append('file_faktur_pajak_1', vaForm.file_faktur_pajak_1);
    }

    router.post(`/payment/${selectedProposal.value.id}/save-va`, formData, {
        forceFormData: true,
        onSuccess: () => {
            closeVaModal();
        },
    });
}

function submitTransfer() {
    if (!selectedProposal.value.id) {
        alert('Proposal tidak valid.');
        return;
    }

    const formData = new FormData();
    if (transferForm.file_bukti_tf) {
        formData.append('file_bukti_tf', transferForm.file_bukti_tf);
    }
    if (transferForm.file_faktur_pajak_2) {
        formData.append('file_faktur_pajak_2', transferForm.file_faktur_pajak_2);
    }

    router.post(`/payment/${selectedProposal.value.id}/save-transfer`, formData, {
        forceFormData: true,
        onSuccess: () => {
            closeTransferModal();
        },
    });
}
</script>
