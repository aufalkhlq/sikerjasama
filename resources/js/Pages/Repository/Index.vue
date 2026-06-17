<template>
    <AppLayout title="Dashboard">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Repository
            </h2>
        </template>

        <h1 class="text-[28px] font-extrabold text-gray-800">
            Repository Data Kerjasama
        </h1>
        <p class="text-gray-500 mt-1">
            Arsip digital dari seluruh kerjasama yang telah selesai dilaksanakan.
        </p>

        <!-- FILTER -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-3">
            <input
                v-model="q"
                type="text"
                placeholder="Cari Berdasarkan judul atau rekanan"
                class="rounded-xl border px-4 py-2"
            />

            <select v-model="year" class="rounded-xl border px-4 py-2">
                <option value="">Semua Tahun</option>
                <option v-for="y in yearOptions" :key="y" :value="String(y)">
                    {{ y }}
                </option>
            </select>

            <select v-model="category" class="rounded-xl border px-4 py-2">
                <option value="">Semua kategori</option>
                <option v-for="c in categoryOptions" :key="c" :value="c">
                    {{ c }}
                </option>
            </select>
        </div>

        <!-- CARDS -->
        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-4">
            <article
                v-for="item in filtered"
                :key="item.id"
                class="relative bg-white border rounded-2xl px-5 py-5 cursor-pointer
           hover:ring-2 hover:ring-blue-400"
                @click="openModal(item.raw)"
            >
                <span class="absolute right-4 top-4 text-xs font-semibold px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">
    {{ item.year }}
</span>

                <span
                    class="inline-block px-3 py-1 text-xs font-semibold rounded-full"
                    :class="badgeClass(item.category)"
                >
    {{ item.category }}
</span>

                <h3 class="mt-3 text-xl font-extrabold text-gray-800">
                    {{ item.title }}
                </h3>

                <p class="text-gray-500 mt-1">
                    {{ item.partner }}
                </p>
            </article>
        </div>

        <!-- MODAL -->
        <RepositoryDetailModal
            v-if="showModal"
            :data="selected"
            @close="showModal = false"
        />
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import RepositoryDetailModal from '@/Pages/Repository/RepositoryDetailModal.vue'
import { ref, computed } from 'vue'

const showModal = ref(false)
const selected = ref(null)

const props = defineProps({
    proposals: Object
})

const mappedData = computed(() => {
    return props.proposals.data.map(item => ({
        id: item.id,
        title: item.name,
        partner: item.partner_name,
        category: item.field_cooperation,
        year: new Date(item.created_at).getFullYear(),
        raw: item // simpan data asli (penting untuk modal)
    }))
})



const q = ref('')
const year = ref('')
const category = ref('')

const yearOptions = computed(() => [
    ...new Set(mappedData.value.map(d => d.year))
])

const categoryOptions = computed(() => [
    ...new Set(mappedData.value.map(d => d.category))
])

const filtered = computed(() => {
    return mappedData.value.filter(d => {
        return (
            (!q.value || d.title.toLowerCase().includes(q.value.toLowerCase())) &&
            (!year.value || String(d.year) === year.value) &&
            (!category.value || d.category === category.value)
        )
    })
})

function badgeClass(cat) {
    return {
        Jasa: 'bg-blue-100 text-blue-700',
        Pendidikan: 'bg-emerald-100 text-emerald-700',
        Riset: 'bg-purple-100 text-purple-700'
    }[cat] || 'bg-gray-100 text-gray-700'
}

function openModal(item) {
    selected.value = item
    showModal.value = true
}
</script>
