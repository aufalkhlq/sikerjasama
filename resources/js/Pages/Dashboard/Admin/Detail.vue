<!-- ProposalReview.vue -->
<template>
    <AppLayout title="Dashboard">
        <div class="w-full">
            <!-- Header -->
            <h1 class="text-2xl md:text-[26px] font-extrabold text-gray-800">
                Pemeriksaan Kelengkapan Proposal
            </h1>
            <p class="text-gray-500 mt-1">
                Review proposal dari:
                <span class="font-semibold text-gray-800">{{ proposal.name }}</span>
                oleh <span class="text-gray-700">PT. Teknologi Maju</span>.
            </p>

            <!-- Card -->
            <div class="mt-4 bg-white rounded-xl border border-gray-200 p-5">
                <!-- Dokumen -->
                <h3 class="font-semibold text-gray-800 mb-2">Dokumen Proposal</h3>
                <a
                    :href="fileUrl"
                    target="_blank"
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-emerald-100 text-emerald-800 font-semibold hover:bg-emerald-200"
                >
                    <span class="material-icons text-base">insert_drive_file</span>
                    Lihat Proposal
                </a>

                <!-- Checklist -->
                <h3 class="font-semibold text-gray-800 mt-6 mb-2">Parameter Kelengkapan</h3>
                <div class="space-y-3">
                    <label
                        v-for="(item, i) in checklist"
                        :key="i"
                        class="flex items-center gap-3 border rounded-lg px-4 py-3 text-gray-700 hover:bg-gray-50"
                    >
                        <input
                            v-model="item.checked"
                            type="checkbox"
                            class="h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        />
                        <span>{{ item.label }}</span>
                    </label>
                </div>

                <!-- Notes -->
                <h3 class="font-semibold text-gray-800 mt-6 mb-2">Note untuk Revisi (Opsional)</h3>
                <textarea
                    v-model="note"
                    rows="4"
                    placeholder="Tulis catatan revisi di sini…"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 placeholder-gray-400"
                />

                <!-- Footer actions -->
                <div class="mt-5 flex sm:flex-row justify-end gap-3">
                    <primary-button @click="onRevisi">Revisi</primary-button>
                    <success-button @click="openModal(proposal.id)">Pilih Departemen</success-button>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <Modal :show="showModal" @close="closeModal">
            <template #title>
                <h3 class="font-bold text-[20px]">Konfirmasi Pemilihan Department</h3>
            </template>

            <template #body>
                <p class="text-sm">
                    Silakan pilih departemen yang relevan dengan proposal ini. Proposal akan diteruskan kepada Kepala Departemen terpilih untuk di-review lebih lanjut.
                </p>

                <div class="my-3">
                    <label class="font-semibold text-sm">Pilih Departemen</label>
                    <select v-model="selectedDept" class="w-full border rounded-lg px-3 py-2 mt-1">
                        <option value="">-- pilih departemen tujuan --</option>
                        <option v-for="d in departments" :value="d.id" :key="d.id">
                            {{ d.name }}
                        </option>
                    </select>
                </div>
            </template>

            <template #footer>
                <button
                    type="button"
                    @click="closeModal"
                    class="px-4 py-2 mr-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300"
                >
                    Batal
                </button>

                <primary-button @click="submitFinal">Konfirmasi & Kirim</primary-button>
            </template>
        </Modal>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { reactive, ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SuccessButton from "@/Components/SuccessButton.vue";
import Modal from "@/Components/Modal.vue";

const props = defineProps({
    proposal: Object,
    departments: Array,
    kelengkapan: Array
});

// ===========================
// Modal Handling
// ===========================
const showModal = ref(false);
const selectedDept = ref("");

function openModal() {
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
}

// ===========================
// File URL
// ===========================
const fileUrl = computed(() => {
    return props.proposal?.proposal_file
        ? `/storage/${props.proposal.proposal_file}`
        : '#'
});

// ===========================
// Checklist
// ===========================
const DEFAULT_CHECKLIST = [
    'Latar Belakang',
    'Penjelasan Legalitas',
    'Rencana Kegiatan',
    'Rencana Anggaran',
    'Output yang Diharapkan'
];

// generate checklist berdasarkan data backend
const checklist = reactive(
    DEFAULT_CHECKLIST.map(label => {
        const exist = props.kelengkapan?.find(k => k.label === label);
        return {
            label,
            checked: exist ? exist.checked : false
        }
    })
);

// ===========================
// Notes
// ===========================
const note = ref('');

// ===========================
// Revisi Handler
// ===========================
function onRevisi() {
    alert('Mengirim revisi.\nCatatan: ' + (note.value || '-'))
}

// ===========================
// Final Submit
// ===========================
function submitFinal() {
    if (!selectedDept.value) {
        alert("Harap pilih departemen terlebih dahulu.");
        return;
    }

    router.post('/dashboard/save-kelengkapan', {
        proposal_id: props.proposal.id,
        department_id: selectedDept.value,
        checklist: checklist,
        note: note.value
    }, {
        onSuccess: () => {
            closeModal();
        }
    });
}
</script>
