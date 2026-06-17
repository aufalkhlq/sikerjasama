<template>
    <SummaryStats :items="stats" />

    <div class="pt-5">
        <div class="w-full">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div>
                    <div class="flex justify-between items-center mb-4 px-6 pt-6">
                        <div class="font-bold text-[20px]">Semua Pengajuan Anda</div>
                        <button
                            @click="openModal()"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                        >
                            Buat Pengajuan Baru
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Kerjasama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                            </thead>
                            <tbody v-if="rows.length" class="divide-y divide-gray-200 bg-white">
                            <tr v-for="p in rows" :key="p.id">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ p.name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ formatDate(p.created_at) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><StatusLabel :status="p.status || 'Menunggu Review PIC'" /></td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium flex gap-2 justify-end">
                                    <secondary-button @click="openDetail(p)">Lihat Detail</secondary-button>
                                    <button @click="confirmDelete(p)" class="px-3 py-1 text-sm rounded bg-red-600 text-white hover:bg-red-700">Hapus</button>
                                </td>
                            </tr>
                            </tbody>
                            <tbody v-else>
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada pengajuan.</td>
                                </tr>
                            </tbody>
                        </table>
                        <Pagination v-if="paginator && paginator.data" :data="paginator" @navigate="goToPage" />
                    </div>

                </div>
            </div>
        </div>
    </div>

    <Modal :show="showModal" @close="closeModal" size="xl">
        <template #title>
            <div>
                <h3 class="font-bold text-[20px]">Form Pengajuan Kerjasama Baru</h3>
            </div>
        </template>

        <template #body>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Judul Kerjasama</label>
                    <input v-model="form.title" type="text"
                           class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Bidang Kerjasama</label>
                    <input v-model="form.bidang" type="text"
                           class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                </div>

                <label class="block text-sm font-medium text-gray-700">Sumber Pendanaan</label>

                <div class="rounded-lg border border-gray-200 overflow-hidden">
                    <!-- Row: Universitas -->
                    <div class="flex items-center gap-4 px-4 py-3">
                        <span class="w-3 h-3 rounded-sm bg-blue-600"></span>
                        <div class="min-w-[120px] text-gray-800">Universitas</div>

                        <div class="ml-auto flex items-center gap-2">
                            <span class="text-gray-500">Rp</span>
                            <input
                                v-model.number="form.sumber_univ"
                                type="number"
                                min="0"
                                class="w-56 rounded border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="0"
                            />
                        </div>
                    </div>

                    <hr class="border-gray-200">

                    <!-- Row: Rekanan -->
                    <div class="flex items-center gap-4 px-4 py-3">
                        <span class="w-3 h-3 rounded-sm bg-blue-600"></span>
                        <div class="min-w-[120px] text-gray-800">Rekanan</div>

                        <div class="ml-auto flex items-center gap-2">
                            <span class="text-gray-500">Rp</span>
                            <input
                                v-model.number="form.sumber_rekanan"
                                type="number"
                                min="0"
                                class="w-56 rounded border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="0"
                            />
                        </div>
                    </div>
                </div>

                <!-- Summary: Progress + Label Persentase -->
                <div class="rounded-lg bg-gray-50 border border-gray-200">
                    <!-- progress bar (opsional) -->
                    <div class="h-2 w-full bg-gray-200 rounded-t-lg overflow-hidden">
                        <div
                            class="h-full bg-blue-600"
                            :style="{ width: (pctUniv || 0).toFixed(0) + '%' }"
                        ></div>
                    </div>
                    <div class="px-4 py-3 text-center text-sm text-gray-700">
                        Persentase: Universitas {{ (pctUniv || 0).toFixed(0) }}% |
                        Rekanan {{ (pctRekanan || 0).toFixed(0) }}%
                        <span v-if="total">• Total Rp {{ nf.format(total) }}</span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Deskripsi Singkat</label>
                    <textarea v-model="form.description" class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" rows="5"></textarea>
                </div>

                <div class="flex gap-2">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700">Upload File Proposal (PDF)</label>
                        <input type="file" accept="application/pdf" @change="onFileChange" class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700">Upload File Draft (PKS)</label>
                        <input type="file" accept="application/pdf" @change="onFileChangeDraft" class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">PIC</label>
                    <select class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" disabled>
                        <option :value="currentUserName">{{ currentUserName }}</option>
                    </select>
                </div>

            </div>
        </template>
        <template #footer>
            <button type="button" @click="closeModal" class="px-4 py-2 mr-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                Batal
            </button>

            <primary-button @click="submitForm">Kirim Pengajuan</primary-button>
        </template>
    </Modal>

    <!-- Delete confirmation modal -->
    <Modal :show="showDeleteModal" @close="closeDelete" size="md">
        <template #title>
            <h3 class="font-bold text-[18px]">Konfirmasi Hapus</h3>
        </template>
        <template #body>
            <p class="text-sm text-gray-700">Anda yakin ingin menghapus pengajuan <strong>{{ proposalToDelete?.name }}</strong>? Tindakan ini tidak dapat dibatalkan.</p>
        </template>
        <template #footer>
            <button type="button" @click="closeDelete" class="px-4 py-2 mr-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Batal</button>
            <primary-button @click="performDelete" :disabled="deleting">{{ deleting ? 'Menghapus...' : 'Hapus' }}</primary-button>
        </template>
    </Modal>

    <Modal :show="showDetailModal" @close="closeDetail" size="lg">
        <!-- TITLE -->
        <template #title>
            <h3 class="font-bold text-[18px]">
                Detail Pengajuan
            </h3>
        </template>

        <!-- BODY -->
        <template #body>
            <div class="space-y-6">

                <!-- Timeline -->
                <div>
                    <h4 class="font-semibold mb-4">Linimasa Proses Approval</h4>

                    <div class="space-y-6">

                        <!-- STEP 1 -->
                        <div class="flex gap-3">
                            <div class="w-5 h-5 rounded-full bg-green-500 flex items-center justify-center text-white text-xs">
                                ✓
                            </div>
                            <div>
                                <div class="font-medium">Pengajuan Diterima</div>
                                <div class="text-sm text-gray-500">
                                    01 Agustus 2025
                                </div>
                            </div>
                        </div>

                        <!-- STEP 2 -->
                        <div class="flex gap-3">
                            <div class="w-5 h-5 rounded-full bg-green-500 flex items-center justify-center text-white text-xs">
                                ✓
                            </div>
                            <div>
                                <div class="font-medium">Review Pimpinan</div>
                                <div class="text-sm text-gray-500">
                                    03 Agustus 2025
                                </div>
                            </div>
                        </div>

                        <!-- STEP 3 -->
                        <div class="flex gap-3">
                            <div class="w-5 h-5 rounded-full border-2 border-blue-500"></div>
                            <div>
                                <div class="font-medium text-blue-600">Review PIC</div>
                                <div class="text-sm text-gray-500">
                                    Menunggu
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- NOTE REVISI -->
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                    <div class="font-semibold text-yellow-800 mb-2">
                        Note Revisi
                    </div>
                    <ul class="list-disc list-inside text-sm text-yellow-700 space-y-1">
                        <li>Latar belakang proposal perlu diperjelas</li>
                        <li>Detail anggaran perlu dirinci</li>
                        <li>Timeline pelaksanaan terlalu singkat</li>
                    </ul>

                    <button
                        class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600"
                    >
                        Upload Revisi
                    </button>
                </div>

            </div>
        </template>

        <!-- FOOTER -->
        <template #footer>
            <secondary-button @click="closeDetail">
                Tutup
            </secondary-button>
        </template>
    </Modal>

</template>
<script setup lang="ts">
import Modal from "@/Components/Modal.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import SummaryStats from "@/Pages/Dashboard/SummaryStats.vue";
import StatusLabel from "@/Components/StatusLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import Pagination from '@/Components/Pagination.vue'
import { computed, ref } from 'vue'
import { useForm, usePage, router } from '@inertiajs/vue3';

// Let TypeScript know about the globally-available Ziggy route() helper
declare const route: any

// Accept proposals and optional full status counts from Inertia
const props = defineProps<{ proposals: any, statusCounts?: any }>()
const paginator = computed(() => props.proposals || { data: [] })
const rows = computed(() => paginator.value.data || [])

const showDetailModal = ref(false)
const selectedProposal = ref<any | null>(null)

function openDetail(p: any) {
    selectedProposal.value = p
    showDetailModal.value = true
}

function closeDetail() {
    showDetailModal.value = false
    selectedProposal.value = null
}

// Normalize backend counts (if provided)
const normalizedBackendCounts = computed(() => {
    const c = props.statusCounts as any
    if (!c) return null
    return {
        diajukan: Number(c.diajukan || 0),
        direvisi: Number(c.direvisi || 0),
        disetujui: Number(c.disetujui || 0),
        ditolak: Number(c.ditolak || 0),
        programBerjalan: Number(c.program_berjalan || 0),
        auditKeuangan: Number(c.audit_keuangan || 0),
    }
})

// Replace hard-coded stats with dynamic, status-based counts derived from proposals
const stats = computed(() => {
    // Prefer backend totals when available
    let counts = normalizedBackendCounts.value as any

    if (!counts) {
        counts = {
            diajukan: 0,
            direvisi: 0,
            disetujui: 0,
            ditolak: 0,
            programBerjalan: 0,
            auditKeuangan: 0,
        }

        const list = rows.value as any[]
        for (const p of (list || [])) {
            const rawStatus = (p?.status ?? 'Menunggu Review PIC') as string
            const s = String(rawStatus).trim().toLowerCase()

            if (s.indexOf('menunggu') !== -1 && s.indexOf('review') !== -1 && s.indexOf('pic') !== -1) {
                counts.diajukan++
            } else if (s.indexOf('revisi') !== -1) {
                counts.direvisi++
            } else if (s.indexOf('disetujui') !== -1 || s.indexOf('setuju') !== -1) {
                counts.disetujui++
            } else if (s.indexOf('tolak') !== -1) {
                counts.ditolak++
            } else if (s.indexOf('program') !== -1 && s.indexOf('berjalan') !== -1) {
                counts.programBerjalan++
            } else if (s.indexOf('audit') !== -1 && s.indexOf('keuangan') !== -1) {
                counts.auditKeuangan++
            }
        }
    }

    return [
        { label: 'Diajukan', value: counts.diajukan, icon: 'hourglass_top', bg: 'bg-yellow-50', iconBg: 'bg-yellow-500', accent: 'bg-yellow-500' },
        { label: 'Direvisi', value: counts.direvisi, icon: 'edit', bg: 'bg-blue-50', iconBg: 'bg-blue-500', accent: 'bg-blue-600' },
        { label: 'Disetujui', value: counts.disetujui, icon: 'task_alt', bg: 'bg-green-50', iconBg: 'bg-green-500', accent: 'bg-emerald-600' },
        { label: 'Ditolak', value: counts.ditolak, icon: 'cancel', bg: 'bg-red-50', iconBg: 'bg-red-500', accent: 'bg-rose-600' },
        { label: 'Program Berjalan', value: counts.programBerjalan, icon: 'monitor_heart', bg: 'bg-teal-50', iconBg: 'bg-teal-500', accent: 'bg-teal-600' },
        { label: 'Audit Keuangan', value: counts.auditKeuangan, icon: 'scale', bg: 'bg-purple-50', iconBg: 'bg-purple-500', accent: 'bg-purple-600' },
    ]
})

const showModal = ref(false);
const selectedId = ref(null)

function openModal(item = null) {
    selectedId.value = item;
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    selectedId.value = null;
}

const form = useForm({
    title: '',
    bidang: '',
    sumber_univ: 0,
    sumber_rekanan: 0,
    description: '',
    proposal_file: null as File | null,
    draft_file: null as File | null,
});

const total = computed(() => {
    const u = Number(form.sumber_univ) || 0
    const r = Number(form.sumber_rekanan) || 0
    return u + r
})

const pctUniv = computed(() => total.value ? (Number(form.sumber_univ) / total.value) * 100 : 0)
const pctRekanan = computed(() => total.value ? (Number(form.sumber_rekanan) / total.value) * 100 : 0)

// opsional: format angka rupiah untuk tampil
const nf = new Intl.NumberFormat('id-ID')

function submitForm() {
    form.post(route('cooperation-proposal.store'), {
        forceFormData: true,
        onSuccess: () => {
            closeModal();
            form.reset('title','bidang','sumber_univ','sumber_rekanan','description','proposal_file','draft_file');
        }
    });
}

function onFileChange(e: Event) {
    const target = e.target as HTMLInputElement;
    form.proposal_file = (target.files && target.files[0]) ? target.files[0] : null;
}

function onFileChangeDraft(e: Event) {
    const target = e.target as HTMLInputElement;
    form.draft_file = (target.files && target.files[0]) ? target.files[0] : null;
}

const page: any = usePage();
const currentUserName = computed(() => (page.props?.auth?.user?.name as string) ?? 'User');


// Delete modal state
const showDeleteModal = ref(false)
const proposalToDelete = ref<any | null>(null)
const deleting = ref(false)

function confirmDelete(p: any) {
    proposalToDelete.value = p
    showDeleteModal.value = true
}
function closeDelete() {
    showDeleteModal.value = false
    proposalToDelete.value = null
}
function performDelete() {
    if (!proposalToDelete.value) return
    deleting.value = true
    router.delete(route('cooperation-proposal.destroy', proposalToDelete.value.id), {
        onFinish: () => { deleting.value = false },
        onSuccess: () => { closeDelete() },
    })
}

function goToPage(url: string) {
    if (!url) return
    router.visit(url, { preserveScroll: true, preserveState: true })
}

function formatDate(d: string) {
    if (!d) return '-'
    return new Date(d).toLocaleDateString('id-ID')
}
</script>
