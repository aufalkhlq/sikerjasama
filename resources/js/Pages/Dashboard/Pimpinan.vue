<script setup>
import { reactive, computed } from "vue";
import { router, Link } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";

const props = defineProps({
    proposals: { type: Object, default: () => ({ data: [] }) }, // paginator
    statusCounts: { type: Object, default: () => ({}) },
    dosens: { type: Object, default: () => ({ data: [], links: [] }) }, // paginator
});

// daftar dosen untuk dropdown PIC
const dosenList = computed(() => props.dosens?.data ?? []);

// dari backend: tiap dosen minimal punya { id, name, load }
const picOptions = computed(() =>
    dosenList.value.map((d) => ({
        value: d.id,
        label: d.name,
    }))
);

const state = reactive({
    selections: {},
    loadingRow: null,
    confirm: {
        open: false,
        target: null,
    },
});

const openConfirm = (p) => {
    if (!state.selections[p.id]) return;
    state.confirm.open = true;
    state.confirm.target = p;
};

const selectedPicLabel = computed(() => {
    const p = state.confirm.target;
    if (!p) return '';
    const val = state.selections[p.id];
    const found = picOptions.value.find(o => o.value === val);
    return found ? found.label : '';
});

const performAssign = async () => {
    const p = state.confirm.target;
    if (!p || !state.selections[p.id]) return;
    state.loadingRow = p.id;
    try {
        await router.post(
            `/cooperation-proposal/${p.id}/assign-pic`,
            { pic: state.selections[p.id] },
            { preserveScroll: true }
        );
    } finally {
        state.loadingRow = null;
        state.confirm.open = false;
        state.confirm.target = null;
    }
};

const closeConfirm = () => {
    state.confirm.open = false;
    state.confirm.target = null;
};
</script>

<template>
    <AppLayout title="Dashboard">
        <div class="mx-auto">
            <!-- ROW: judul kiri/kanan sejajar -->
            <div class="grid grid-cols-12 items-end gap-6">
                <h2 class="col-span-12 lg:col-span-8 text-2xl font-semibold text-gray-900">
                    Daftar Proposal untuk Direview
                </h2>
                <h2
                    class="col-span-12 lg:col-span-4 text-2xl font-semibold text-gray-900 lg:text-left mt-2 lg:mt-0"
                >
                    Ringkasan Beban Kerja PIC
                </h2>
            </div>

            <!-- ROW: kartu kiri/kanan -->
            <div class="mt-3 grid grid-cols-12 gap-6">
                <!-- LEFT (8/12) -->
                <section class="col-span-12 lg:col-span-8">
                    <div class="rounded-[10px] border border-gray-200 bg-white shadow-sm">
                        <div class="overflow-hidden">
                            <table class="w-full divide-y divide-gray-100">
                                <thead class="bg-gray-50">
                                <tr
                                    class="text-left text-xs font-semibold uppercase text-gray-500"
                                >
                                    <th class="px-6 py-3">Judul Proposal</th>
                                    <th class="px-6 py-3">Asal Rekanan</th>
                                    <th class="px-6 py-3">Tugaskan PIC</th>
                                    <th class="px-6 py-3 text-right">Aksi</th>
                                </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                <tr v-if="!proposals?.data?.length">
                                    <td
                                        colspan="4"
                                        class="px-6 py-10 text-center text-gray-500"
                                    >
                                        Belum ada proposal menunggu review.
                                    </td>
                                </tr>

                                <tr
                                    v-for="p in proposals.data"
                                    :key="p.id"
                                    class="hover:bg-gray-50 transition-colors"
                                >
                                    <td class="px-6 py-4">
                                        <div class="flex items-start gap-3 min-w-0">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24"
                                                fill="currentColor"
                                                class="w-5 h-5 text-blue-600 mt-0.5 shrink-0"
                                            >
                                                <path
                                                    d="M19.5 3.75h-15a.75.75 0 0 0-.75.75v15a.75.75 0 0 0 .75.75h15a.75.75 0 0 0 .75-.75v-15a.75.75 0 0 0-.75-.75Zm-9 1.5v13.5H6V5.25h4.5Zm1.5 0H18v13.5h-6V5.25Z"
                                                />
                                            </svg>
                                            <a
                                                :href="p.show_url ?? '#'"
                                                class="text-blue-700 hover:text-blue-800 font-medium truncate"
                                                :title="p.title"
                                            >
                                                {{ p.name }}
                                            </a>
                                        </div>
                                    </td>

                                    <!-- partner_name dari backend -->
                                    <td class="px-6 py-4 text-gray-700">
                                        {{ p.partner_name }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <select
                                            v-model="state.selections[p.id]"
                                            class="w-full rounded-xl border-gray-300 bg-white text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        >
                                            <option value="" disabled>
                                                -- pilih PIC --
                                            </option>
                                            <option
                                                v-for="opt in picOptions"
                                                :key="opt.value"
                                                :value="opt.value"
                                            >
                                                {{ opt.label }}
                                            </option>
                                        </select>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <button
                                            :disabled="!state.selections[p.id] || state.loadingRow === p.id"
                                            @click="openConfirm(p)"
                                            class="inline-flex items-center rounded-xl bg-blue-600 px-4 py-2 text-white font-medium hover:bg-blue-700 disabled:opacity-60"
                                        >
                                            <svg
                                                v-if="state.loadingRow === p.id"
                                                class="mr-2 h-4 w-4 animate-spin"
                                                xmlns="http://www.w3.org/2000/svg"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                            >
                                                <circle
                                                    class="opacity-25"
                                                    cx="12"
                                                    cy="12"
                                                    r="10"
                                                    stroke="currentColor"
                                                    stroke-width="4"
                                                />
                                                <path
                                                    class="opacity-75"
                                                    fill="currentColor"
                                                    d="M4 12a8 8 0 018-8v4a4 4 0 0 0-4 4H4z"
                                                />
                                            </svg>
                                            Tugaskan
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div v-if="proposals?.links?.length" class="px-6 py-4 border-t border-gray-100 flex flex-wrap gap-2 justify-end">
                            <Link
                                v-for="link in proposals.links"
                                :key="link.label"
                                :href="link.url || '#'"
                                v-html="link.label"
                                class="px-3 py-1 rounded text-sm"
                                :class="[
                                    link.active
                                        ? 'bg-blue-600 text-white'
                                        : 'bg-white text-gray-700 border border-gray-200',
                                    !link.url ? 'opacity-50 cursor-default' : 'hover:bg-gray-100'
                                ]"
                            />
                        </div>
                    </div>
                </section>

                <!-- RIGHT (4/12) -->
                <aside class="col-span-12 lg:col-span-4">
                    <div class="rounded-[10px] border border-gray-200 bg-white shadow-sm">
                        <ul class="divide-y divide-gray-100">
                            <!-- gunakan dosens + load, dengan default 0 -->
                            <li
                                v-for="d in dosenList"
                                :key="d.id"
                                class="px-6 py-4 flex items-center justify-between"
                            >
                                <span class="text-gray-800">
                                    {{ d.name }}
                                </span>
                                <span
                                    class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-emerald-700 text-sm font-medium"
                                >
                                    {{ d.plotted_proposals_count ?? 0 }} Kerjasama
                                </span>
                            </li>

                            <li v-if="!dosenList.length" class="px-6 py-8">
                                <p class="text-center text-gray-500">
                                    Belum ada data beban kerja dosen.
                                </p>
                            </li>
                        </ul>

                        <!-- pagination untuk dosens -->
                        <div
                            v-if="props.dosens?.links?.length"
                            class="px-6 py-4 border-t border-gray-100 flex flex-wrap gap-2 justify-end"
                        >
                            <Link
                                v-for="link in props.dosens.links"
                                :key="link.label"
                                :href="link.url || '#'"
                                v-html="link.label"
                                class="px-3 py-1 rounded text-sm"
                                :class="[
            link.active
                ? 'bg-blue-600 text-white'
                : 'bg-white text-gray-700 border border-gray-200',
            !link.url ? 'opacity-50 cursor-default' : 'hover:bg-gray-100'
        ]"
                            />
                        </div>
                    </div>
                </aside>
            </div>
        </div>

        <!-- Confirmation Modal -->
        <div v-if="state.confirm.open" class="fixed inset-0 z-50 flex items-center justify-center">
            <div class="absolute inset-0 bg-black/40" @click="closeConfirm"></div>
            <div class="relative w-full max-w-md rounded-xl bg-white shadow-lg p-6 space-y-4">
                <h3 class="text-lg font-semibold text-gray-800">Konfirmasi Penugasan</h3>
                <p class="text-gray-600">
                    Apakah Anda yakin ingin menugaskan proposal ini kepada
                    <span class="font-medium text-gray-900">{{ selectedPicLabel }}</span>?
                </p>
                <div class="flex justify-end gap-3 mt-4">
                    <button
                        type="button"
                        class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
                        @click="closeConfirm"
                    >Batal</button>
                    <button
                        type="button"
                        class="px-4 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 disabled:opacity-60 inline-flex items-center"
                        :disabled="state.loadingRow === state.confirm.target?.id"
                        @click="performAssign"
                    >
                        <svg
                            v-if="state.loadingRow === state.confirm.target?.id"
                            class="mr-2 h-4 w-4 animate-spin"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="currentColor"
                                stroke-width="4"
                            />
                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8v4a4 4 0 0 0-4 4H4z"
                            />
                        </svg>
                        Ya, Tugaskan
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
