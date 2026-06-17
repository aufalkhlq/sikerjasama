<script setup>
import { computed } from 'vue'

const props = defineProps({
    status: {
        type: String,
        required: true
    }
})

// daftar warna dan style per status
const styles = {
    'menunggu review pic': 'bg-yellow-100 text-yellow-700 border-yellow-300',
    'review administrasi': 'bg-yellow-100 text-yellow-700 border-yellow-300',
    'unverified': 'bg-yellow-100 text-yellow-700 border-yellow-300',
    'revisi': 'bg-blue-100 text-blue-700 border-blue-300',
    'program berjalan': 'bg-teal-100 text-teal-700 border-teal-300',
    'ditolak': 'bg-red-100 text-red-700 border-red-300',
    'canceled': 'bg-red-100 text-red-700 border-red-300',
    'audit keuangan': 'bg-purple-100 text-purple-700 border-purple-300',
    'selesai': 'bg-gray-200 text-gray-700 border-gray-300',
    'verified': 'bg-gray-200 text-gray-700 border-gray-300',
    'proses di keuangan': 'bg-teal-100 text-teal-700 border-teal-300',
    'rejected' : 'bg-red-100 text-red-700 border-red-300'
}

// Normalisasi ke lowercase biar cocok dengan key di atas
const normalizedStatus = computed(() => props.status?.toLowerCase().trim() || 'menunggu review pic')

// Fungsi untuk ubah jadi Title Case
const displayStatus = computed(() =>
    normalizedStatus.value
        .split(' ')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ')
)
</script>

<template>
  <span
      class="inline-block px-3 py-1 text-[12px] font-medium rounded-full border text-center"
      :class="styles[normalizedStatus] || 'bg-gray-100 text-gray-700 border-gray-200'"
  >
    {{ displayStatus }}
  </span>
</template>
