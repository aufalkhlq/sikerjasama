<template>
    <AppLayout title="Dashboard">
        <div>
            <div class="w-full">
                <section>
                    <h2 class="text-2xl md:text-[26px] font-extrabold text-gray-800 mb-3">
                        Daftar Kerjasama Berjalan
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <ProgressCard
                            v-for="p in berjalan"
                            :key="p.id"
                            :title="p.title"
                            :partner="p.partner"
                            :progress="p.progress"
                            @open="openModal(p)"
                        />
                    </div>
                </section>

                <!-- SECTION 2 -->
                <section class="mt-4">
                    <h2 class="text-2xl md:text-[26px] font-extrabold text-gray-800 mb-3">
                        Daftar Kerjasama Lapor Keuangan
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <FinanceCard
                            v-for="f in selesai"
                            :key="f.id"
                            :title="f.title"
                            :partner="f.partner"
                            :progress="100"
                            @lapor="openFinanceModal(f)"
                        />
                    </div>
                </section>
            </div>
        </div>
        <ProgressModal
            v-if="showModal"
            :data="selected"
            @close="showModal = false"
        />
        <FinanceReportModal
            v-if="showFinanceModal"
            :data="selectedFinance"
            @close="showFinanceModal = false"
        />
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import FinanceCard from '@/Components/FinanceCard.vue'
import ProgressCard from '@/Components/ProgressCard.vue'
import ProgressModal from '@/Pages/Cooperation/ProgressModal.vue'
import FinanceReportModal from '@/Pages/Cooperation/FinanceReportModal.vue'

const showModal = ref(false)
const selected = ref(null)

const showFinanceModal = ref(false)
const selectedFinance = ref(null)

const page = usePage()

// gunakan langsung field progress dari backend; fallback ke 0 jika tidak ada
const berjalan = computed(() => {
    const items = page.props.berjalan || []
    return items.map(item => ({
        ...item,
        progress: item.progress ?? 0,
    }))
})

// kerjasama yang sudah 100% progress -> lapor keuangan
const selesai = computed(() => page.props.selesai || [])

function openModal(item) {
    selected.value = item
    showModal.value = true
}

function openFinanceModal(item) {
    selectedFinance.value = item
    showFinanceModal.value = true
}

</script>
