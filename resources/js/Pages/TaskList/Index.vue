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
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Dana</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="proposal in props.proposals.data" :key="proposal.id">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ proposal.name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ proposal.partner_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp.{{ proposal.total }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <status-label :status="proposal.status"></status-label>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <primary-button
                                    @click="openModal(proposal)"
                                    :disabled="isDisabled(proposal)"
                                    :class="isDisabled(proposal) ? 'opacity-50 cursor-not-allowed' : ''"
                                >Proses Pencairan</primary-button>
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
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- LEFT -->
                    <section>
                        <h3 class="font-semibold text-gray-800 mb-2">Detail Proposal:</h3>

                        <dl class="text-sm mb-3">
                            <div class="flex gap-2 mb-1">
                                <dt class="text-gray-600 min-w-[80px]">Rekanan:</dt>
                                <dd class="text-gray-800 font-medium">{{ selectedProposal.partner_name }}</dd>
                            </div>
                            <div class="flex gap-2 mb-4">
                                <dt class="text-gray-600 min-w-[80px]">Proposal:</dt>
                                <dd>
                                    <a :href="'storage/'+selectedProposal.proposal_file" target="_blank" class="text-blue-600 hover:underline">
                                        Lihat Dokumen
                                    </a>
                                </dd>
                            </div>
                        </dl>

                        <!-- Rincian Pendanaan -->
                        <div class="rounded-xl bg-blue-50 border border-blue-100 p-4 mb-5">
                            <h4 class="font-semibold text-gray-800 mb-2">Rincian Pendanaan:</h4>

                            <div class="text-sm space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-700">Universitas:</span>
                                    <span class="font-medium text-gray-800">Rp {{ selectedProposal.university }}</span>
                                </div>
                                <div class="flex justify-between pb-2 border-b">
                                    <span class="text-gray-700">Rekanan:</span>
                                    <span class="font-medium text-gray-800">Rp {{ selectedProposal.rekanan }}</span>
                                </div>
                                <div class="flex justify-between pt-1">
                                    <span class="font-semibold text-gray-800">Total:</span>
                                    <span class="font-bold text-gray-900">Rp {{ selectedProposal.total }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Upload File -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dokumen Pendukung Pencairan:</label>
                            <div class="flex items-center gap-3">
                                <label
                                    class="inline-flex text-[12px] text-white items-center gap-2 px-3 py-2 rounded-lg bg-amber-400 font-semibold cursor-pointer hover:bg-amber-300"
                                >
                                    <span class="material-icons text-base">upload</span>
                                    Pilih File
                                    <input type="file" class="hidden" @change="handleFileUpload" />
                                </label>
                                <span
                                    v-if="!filePendukung"
                                    class="text-gray-400 text-sm"
                                >
    Belum ada file
</span>
                                <span
                                    v-else
                                    class="text-gray-700 text-sm truncate max-w-[200px]"
                                >
    {{ filePendukung.name }}
</span>
                            </div>

                            <a href="#" class="mt-2 inline-flex items-center text-blue-600 text-sm">
                                <span class="material-icons mr-1 text-base">description</span>
                                Template.xls
                            </a>
                        </div>

                        <!-- Notes -->
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Catatan untuk Bagian Keuangan (Opsional)
                            </label>
                            <textarea v-model="noteKeuangan"
                                rows="3"
                                placeholder="Keterangan"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 placeholder-gray-400"
                            ></textarea>
                        </div>
                    </section>

                    <!-- RIGHT -->
                    <section>
                        <h3 class="font-semibold text-gray-800 mb-2">Input Timeline Kegiatan:</h3>

                        <!-- LIST KEGIATAN -->
                        <div v-if="kegiatanList.length" class="mb-3">
                            <div
                                v-for="k in kegiatanList"
                                :key="k.id"
                                class="flex items-start justify-between gap-3 border rounded-lg px-3 py-2 mb-2"
                            >
                                <div>
                                    <div class="font-semibold text-gray-800">{{ k.nama }}</div>
                                    <div class="text-sm text-gray-500">
                                        {{ fmt(k.mulai) }} - {{ fmt(k.selesai) }}
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    class="text-red-500 hover:text-red-600"
                                    @click="removeKegiatan(k.id)"
                                    aria-label="Hapus"
                                    title="Hapus"
                                >
                                    <span class="material-icons text-base">delete</span>
                                </button>
                            </div>
                        </div>
                        <p v-else class="text-gray-400 text-sm mb-2">Belum ada kegiatan ditambahkan.</p>

                        <!-- FORM TAMBAH -->
                        <div class="rounded-xl border border-gray-200 bg-white p-4">
                            <input
                                v-model.trim="kegiatanForm.nama"
                                type="text"
                                placeholder="Nama Kegiatan"
                                class="w-full mb-3 rounded-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 placeholder-gray-400"
                            />

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                <input
                                    v-model="kegiatanForm.mulai"
                                    type="date"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-blue-100 focus:border-blue-400"
                                    placeholder="Tanggal Mulai"
                                />
                                <input
                                    v-model="kegiatanForm.selesai"
                                    type="date"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-blue-100 focus:border-blue-400"
                                    placeholder="Tanggal Selesai"
                                />
                            </div>

                            <button
                                type="button"
                                class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 text-white font-semibold py-2.5 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
                                :disabled="!canAdd"
                                @click="addKegiatan"
                            >
                                <span class="text-lg leading-none">+</span>
                                Tambah Kegiatan
                            </button>
                        </div>
                    </section>
                </div>
            </template>
            <template #footer>
                <secondary-button class="mr-2" @click="closeModal()">Batal</secondary-button>
                <success-button @click="submitPencairan()">Kirim Konfirmasi ke Keuangan</success-button>
            </template>
        </Modal>

        <Modal :show="showErrorModal" @close="closeErrorModal" size="md">
            <template #title>
                <div class="flex items-center gap-2 text-red-600">
                    <span class="material-icons">error</span>
                    <h3 class="font-bold text-lg">Terjadi Kesalahan</h3>
                </div>
            </template>

            <template #body>
                <ul class="list-disc list-inside text-sm text-gray-700 space-y-1">
                    <li v-for="(msg, index) in errorMessages" :key="index">
                        {{ msg }}
                    </li>
                </ul>
            </template>

            <template #footer>
                <secondary-button @click="closeErrorModal">
                    Tutup
                </secondary-button>
            </template>
        </Modal>

    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, reactive, computed, watch } from 'vue'
import { router, usePage } from '@inertiajs/vue3';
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

function isDisabled(proposal) {
    return proposal.status === 'proses di keuangan'
}


const page = usePage()

const showErrorModal = ref(false)
const errorMessages = ref([])

// pantau error dari server
watch(
    () => page.props.errors,
    (errors) => {
        if (errors && Object.keys(errors).length > 0) {
            errorMessages.value = Object.values(errors)
            showErrorModal.value = true
        }
    },
    { immediate: true }
)

function closeErrorModal() {
    showErrorModal.value = false
    errorMessages.value = []
}

const filePendukung = ref(null);
const noteKeuangan = ref('');

function handleFileUpload(e) {
    filePendukung.value = e.target.files[0];
}

function submitPencairan() {
    const formData = new FormData();

    formData.append('proposal_id', selectedProposal.value.id);
    formData.append('note_keuangan', noteKeuangan.value);
    formData.append('file_pendukung', filePendukung.value);

    // timeline kegiatan
    kegiatanList.value.forEach((k, index) => {
        formData.append(`kegiatan[${index}][judul]`, k.nama);
        formData.append(`kegiatan[${index}][start_date]`, k.mulai);
        formData.append(`kegiatan[${index}][end_date]`, k.selesai);
    });

    router.post('/proposal/pencairan', formData, {
        forceFormData: true,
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

