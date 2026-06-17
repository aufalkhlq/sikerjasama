<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Rekanan from "@/Pages/Dashboard/Rekanan.vue";

const props = defineProps({
    proposals: { type: Object, default: () => ({ data: [] }) },
    statusCounts: { type: Object, default: () => null }
});
</script>

<template>
    <AppLayout title="Dashboard">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>
        </template>

        <div>
           <Rekanan :proposals="props.proposals" :status-counts="props.statusCounts" />
        </div>
    </AppLayout>
</template>
