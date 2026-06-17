<script setup>
import { Link, Head } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  roles: Object,
})
</script>

<template>
  <AppLayout title="Role Management">
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Role Management</h2>
    </template>

    <div class="space-y-4">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Roles</h1>
        <Link :href="route('roles.create')" class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Create Role</Link>
      </div>

      <div class="bg-white shadow rounded overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Permissions</th>
              <th class="px-4 py-2"></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="role in roles.data" :key="role.id">
              <td class="px-4 py-2">{{ role.name }}</td>
              <td class="px-4 py-2 text-sm text-gray-500">{{ role.permissions_count }}</td>
              <td class="px-4 py-2 text-right space-x-2">
                <Link :href="route('roles.edit', role.id)" class="px-2 py-1 bg-amber-500 text-white rounded hover:bg-amber-600">Edit</Link>
                <Link as="button" method="delete" :href="route('roles.destroy', role.id)" class="px-2 py-1 bg-rose-600 text-white rounded hover:bg-rose-700" preserve-scroll>Delete</Link>
              </td>
            </tr>
          </tbody>
        </table>

        <div class="p-3 flex flex-wrap gap-2">
          <template v-for="link in roles.links" :key="link.url + link.label">
            <Link v-if="link.url" :href="link.url" preserve-scroll class="px-2 py-1 border rounded" :class="{ 'bg-blue-600 text-white': link.active }" v-html="link.label" />
            <span v-else class="px-2 py-1 text-gray-400" v-html="link.label" />
          </template>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
