<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AppLayout from "@/Layouts/AppLayout.vue";

const props = defineProps({
  mode: String,
  role: Object,
  permissions: Array,
  selected: Array,
})

// Group permissions by menu key (second token)
const grouped = {}
props.permissions.forEach(p => {
  const parts = p.name.split(' ')
  if (parts.length < 2) return
  const action = parts[0]
  const key = parts.slice(1).join(' ') // in case menu key had spaces
  grouped[key] = grouped[key] || { key, items: [] }
  grouped[key].items.push({ full: p.name, action })
})

const form = useForm({
  name: props.role?.name || '',
  permissions: props.selected || [],
})

function togglePermission(full) {
  if (form.permissions.includes(full)) {
    form.permissions = form.permissions.filter(x => x !== full)
  } else {
    form.permissions.push(full)
  }
}

function submit() {
  if (props.mode === 'create') {
    form.post(route('roles.store'))
  } else {
    form.put(route('roles.update', props.role.id))
  }
}
</script>

<template>
    <AppLayout title="Role Management">
  <Head :title="(mode === 'create' ? 'Create' : 'Edit') + ' Role'" />
  <div class="space-y-6 max-w-4xl">
    <div class="flex justify-between items-center">
      <h1 class="text-2xl font-semibold">{{ mode === 'create' ? 'Create Role' : 'Edit Role' }}</h1>
      <Link :href="route('roles.index')" class="text-sm text-blue-600 hover:underline">Back</Link>
    </div>

    <div class="bg-white p-6 rounded shadow space-y-4">
      <div>
        <label class="block text-sm font-medium mb-1">Name</label>
        <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring" />
        <div v-if="form.errors.name" class="text-sm text-rose-600 mt-1">{{ form.errors.name }}</div>
      </div>

      <div>
        <h2 class="text-lg font-medium mb-2">Permissions</h2>
        <div class="space-y-4">
          <div v-for="group in Object.values(grouped)" :key="group.key" class="border rounded">
            <div class="px-3 py-2 bg-gray-100 font-semibold flex justify-between items-center">
              <span>{{ group.key }}</span>
              <div class="space-x-2">
                <button type="button" class="text-xs text-blue-600" @click="group.items.forEach(i => { if(!form.permissions.includes(i.full)) form.permissions.push(i.full) })">All</button>
                <button type="button" class="text-xs text-amber-600" @click="group.items.forEach(i => { form.permissions = form.permissions.filter(x => x !== i.full) })">None</button>
              </div>
            </div>
            <div class="grid md:grid-cols-4 sm:grid-cols-2 gap-2 p-3 text-sm">
              <label v-for="perm in group.items" :key="perm.full" class="flex items-center gap-2">
                <input type="checkbox" :value="perm.full" :checked="form.permissions.includes(perm.full)" @change="togglePermission(perm.full)" />
                <span class="capitalize">{{ perm.action }}</span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <div class="flex justify-end gap-3">
        <Link :href="route('roles.index')" class="px-4 py-2 rounded border">Cancel</Link>
        <button @click.prevent="submit" :disabled="form.processing" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50">
          {{ form.processing ? 'Saving...' : 'Save' }}
        </button>
      </div>
    </div>
  </div>
    </AppLayout>
</template>

