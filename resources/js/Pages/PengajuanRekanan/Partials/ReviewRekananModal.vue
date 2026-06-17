<script setup>
import { ref, computed, watch } from 'vue';
import SecondaryButton from "@/Components/SecondaryButton.vue";
import DangerButton from "@/Components/DangerButton.vue";
import SuccessButton from "@/Components/SuccessButton.vue";

const props = defineProps({
    agency: { type: Object, default: null },
    internalPics: { type: Array, default: () => [] },
});

const emit = defineEmits(['close', 'approve', 'reject']);

const picSearch = ref('');
const selectedInternalPicIds = ref([]);
const approvalNote = ref('');

// reset setiap kali agency berubah
watch(
    () => props.agency,
    () => {
        selectedInternalPicIds.value = [];
        picSearch.value = '';
        approvalNote.value = '';
    },
    { immediate: true }
);

const filteredInternalPics = computed(() => {
    const keyword = picSearch.value.toLowerCase();
    if (!keyword) return props.internalPics;

    return props.internalPics.filter((pic) =>
        (pic.name ?? '').toLowerCase().includes(keyword) ||
        (pic.department ?? '').toLowerCase().includes(keyword)
    );
});

const approve = () => {
    emit('approve', {
        agency: props.agency,
        selected_pics: selectedInternalPicIds.value,
        note: approvalNote.value,
    });
};

const reject = () => {
    emit('reject', {
        agency: props.agency,
        note: approvalNote.value,
    });
};

const close = () => emit('close');

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
};
</script>

<template>
    <div class="space-y-6">
        <div class="grid grid-cols-12 gap-6">
            <!-- Kiri: Data Pengajuan -->
            <section class="col-span-12 md:col-span-6 space-y-4">
                <h3 class="font-semibold text-gray-900">
                    Data Pengajuan
                </h3>

                <!-- blok detail seperti contoh -->
                <div class="border border-gray-200 rounded-xl bg-gray-50/60">
                    <div
                        class="flex px-4 py-2 text-sm border-b border-gray-200 last:border-b-0"
                    >
                        <div class="w-40 font-semibold text-gray-600">
                            Nama PIC
                        </div>
                        <div class="flex-1 text-gray-900">
                            {{ agency?.creator?.name ?? '-' }}
                        </div>
                    </div>

                    <div
                        class="flex px-4 py-2 text-sm border-b border-gray-200 last:border-b-0"
                    >
                        <div class="w-40 font-semibold text-gray-600">
                            Email
                        </div>
                        <div class="flex-1 text-gray-900">
                            {{ agency?.creator?.email ?? '-' }}
                        </div>
                    </div>

                    <div
                        class="flex px-4 py-2 text-sm border-b border-gray-200 last:border-b-0"
                    >
                        <div class="w-40 font-semibold text-gray-600">
                            No. WA
                        </div>
                        <div class="flex-1 text-gray-900">
                            {{ agency?.creator?.no_wa ?? '-' }}
                        </div>
                    </div>

                    <div
                        class="flex px-4 py-2 text-sm border-b border-gray-200 last:border-b-0"
                    >
                        <div class="w-40 font-semibold text-gray-600">
                            Institusi
                        </div>
                        <div class="flex-1 text-gray-900">
                            {{ agency?.name ?? '-' }}
                        </div>
                    </div>

                    <div
                        class="flex px-4 py-2 text-sm border-b border-gray-200 last:border-b-0"
                    >
                        <div class="w-40 font-semibold text-gray-600">
                            NPWP
                        </div>
                        <div class="flex-1 text-gray-900">
                            {{ agency?.npwp ?? '-' }}
                        </div>
                    </div>

                    <div
                        class="flex px-4 py-2 text-sm border-b border-gray-200 last:border-b-0"
                    >
                        <div class="w-40 font-semibold text-gray-600">
                            NIB
                        </div>
                        <div class="flex-1 text-gray-900">
                            {{ agency?.nib ?? '-' }}
                        </div>
                    </div>

                    <div
                        class="flex px-4 py-2 text-sm border-b border-gray-200 last:border-b-0"
                    >
                        <div class="w-40 font-semibold text-gray-600">
                            Alamat Legal
                        </div>
                        <div class="flex-1 text-gray-900">
                            {{ agency?.address ?? '-' }}
                        </div>
                    </div>

                    <div class="flex px-4 py-2 text-sm">
                        <div class="w-40 font-semibold text-gray-600">
                            Tanggal Pengajuan
                        </div>
                        <div class="flex-1 text-gray-900">
                            {{ formatDate(agency?.created_at) }}
                        </div>
                    </div>
                </div>

                <!-- Dokumen -->
                <div class="mt-4">
                    <div class="font-semibold text-gray-900 mb-2">
                        Dokumen Terunggah
                    </div>
                    <div class="flex flex-wrap gap-4 text-sm">
                        <a
                            v-if="agency?.scan_npwp"
                            :href="'storage/'+agency.scan_npwp"
                            target="_blank"
                            class="inline-flex items-center gap-1 text-blue-600"
                        >
                            <span class="material-icons mr-1 !text-[16px]">
file_open
</span>
                            <span>Scan NPWP</span>
                        </a>
                        <a
                            v-if="agency?.scan_nib"
                            :href="'storage/'+agency.scan_nib"
                            target="_blank"
                            class="inline-flex items-center gap-1 text-blue-600"
                        >
                            <span class="material-icons mr-1 !text-[16px]">
file_open
</span>
                            <span>Scan NIB</span>
                        </a>
                        <a
                            v-if="agency?.scan_akta"
                            :href="'storage/'+agency.scan_akta"
                            target="_blank"
                            class="inline-flex items-center gap-1 text-blue-600"
                        >
                            <span class="material-icons mr-1 !text-[16px]">
file_open
</span>
                            <span>Akta Pendirian</span>
                        </a>
                        <span
                            v-if="
                                !agency?.scan_npwp &&
                                !agency?.scan_nib &&
                                !agency?.scan_akta
                            "
                            class="text-gray-500"
                        >
                            Tidak ada dokumen terunggah.
                        </span>
                    </div>
                </div>
            </section>

            <!-- Kanan: Penunjukan PIC Internal & catatan -->
            <section class="col-span-12 md:col-span-6 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="text-xl">👥</span>
                    <h3 class="font-semibold text-gray-900">
                        Penunjukan PIC Internal
                    </h3>
                </div>

                <!-- Search PIC -->
                <div class="relative">
                    <input
                        v-model="picSearch"
                        type="text"
                        placeholder="cari PIC"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 pr-9 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    />
                    <span
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"
                    >
                        🔍
                    </span>
                </div>

                <!-- List PIC internal -->
                <div
                    class="border border-gray-200 rounded-xl max-h-64 overflow-y-auto divide-y bg-white"
                >
                    <label
                        v-for="pic in filteredInternalPics"
                        :key="pic.id"
                        class="flex items-center gap-3 px-4 py-2 text-sm cursor-pointer hover:bg-gray-50"
                    >
                        <input
                            v-model="selectedInternalPicIds"
                            :value="pic.id"
                            type="checkbox"
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        />
                        <div class="flex flex-col">
                            <span class="text-gray-800">
                                {{ pic.name }}
                            </span>
                            <span
                                class="text-xs text-gray-500"
                                v-if="pic.department"
                            >
                                ({{ pic.department }})
                            </span>
                        </div>
                    </label>
                    <div
                        v-if="!filteredInternalPics.length"
                        class="px-4 py-3 text-center text-gray-500 text-sm"
                    >
                        Tidak ada PIC ditemukan.
                    </div>
                </div>

                <!-- Catatan persetujuan -->
                <div class="mt-4">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-lg">💬</span>
                        <span class="font-semibold text-gray-900">
                            Catatan Persetujuan (Opsional)
                        </span>
                    </div>
                    <textarea
                        v-model="approvalNote"
                        rows="3"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Tuliskan catatan persetujuan atau pertimbangan jika diperlukan..."
                    ></textarea>
                </div>
            </section>
        </div>

        <!-- Footer tombol -->
        <div
            class="pt-4 mt-2 border-t border-gray-200 flex justify-between items-center"
        >
            <secondary-button @click="close" type="button">Tutup</secondary-button>

            <div class="flex gap-3">
                <danger-button @click="reject" type="button">Tolak pengajuan</danger-button>
                <success-button @click="approve" type="button"> Setujui & Verifikasi </success-button>
            </div>
        </div>
    </div>
</template>
