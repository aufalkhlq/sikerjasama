<script setup>
import { Link, usePage } from '@inertiajs/vue3'

const props = defineProps({
    open: { type: Boolean, default: true },
    menuState: { type: Object, default: () => ({}) },
    user: { type: Object, required: true }
})

const emit = defineEmits(['toggle-menu'])
function toggle(name) { emit('toggle-menu', name) }

const page = usePage()
const isActive = (path) => page.url.startsWith(path)
const activeClasses = 'bg-blue-600 text-white'
const normalClasses = 'text-gray-300 hover:bg-gray-700 hover:text-white'
const subNormal = 'text-gray-400 hover:bg-gray-700 hover:text-white'

function toArray(val) {
    if (Array.isArray(val)) return val
    if (val && typeof val === 'object') {
        // Inertia paginated collections sometimes have 'data'
        if (Array.isArray(val.data)) return val.data
        return Object.values(val)
    }
    return []
}

const rawMenus = toArray(page.props.menus)
const menus = rawMenus.filter(m => m && typeof m === 'object' && m.key)
</script>

<template>
    <aside class="fixed top-0 left-0 h-full bg-gray-800 text-white w-64 border-r border-gray-700 flex-col z-30 transition-transform duration-300 shadow-lg" :class="{ 'flex': open, 'hidden': !open }">
        <!-- Brand -->
        <a href="/" class="flex items-center justify-center h-16 bg-gray-900 text-white text-lg font-bold tracking-wider">
            <span>Portal</span>
        </a>

        <!-- User Panel -->
        <div class="flex items-center p-4 border-b border-gray-700">
            <img src="/mockup/default.jpg" alt="User" class="h-10 w-10 rounded-full mr-3" />
            <div>
                <p class="font-semibold truncate max-w-[9rem]">{{ user?.name }}</p>
                <span class="text-xs text-green-400">● Online</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 mt-4 px-2">
            <ul class="space-y-2">
                <template v-for="m in menus" :key="m.key">
                    <!-- Parent with children (group) -->
                    <li v-if="m.children && Array.isArray(m.children) && m.children.length" class="relative">
                        <a
                            href="#"
                            @click.prevent="toggle(m.key)"
                            class="flex items-center justify-between w-full px-3 py-2 rounded text-gray-300 hover:bg-gray-700 hover:text-white transition"
                        >
                            <div class="flex items-center">
                                <span v-if="m.icon" class="material-icons mr-3">{{ m.icon }}</span>
                                <span>{{ m.name }}</span>
                            </div>
                            <span
                                class="material-icons text-xs transform transition-transform"
                                :class="{ 'rotate-90': menuState[m.key] }"
                            >chevron_left</span>
                        </a>

                        <ul class="pl-6 mt-1 space-y-1" :class="{ 'hidden': !menuState[m.key] }">
                            <li v-for="c in m.children" :key="c.key">
                                <Link
                                    v-if="c.route"
                                    :href="route(c.route)"
                                    class="block px-3 py-2 rounded transition"
                                    :class="c.route && isActive('/' + c.route.replace('.index','')) ? activeClasses : subNormal"
                                >
                                    {{ c.name }}
                                </Link>
                            </li>
                        </ul>
                    </li>

                    <!-- Single menu item -->
                    <li v-else>
                        <Link
                            v-if="m.route"
                            :href="route(m.route)"
                            class="flex items-center px-3 py-2 rounded transition"
                            :class="m.route && isActive('/' + m.route.replace('.index','')) ? activeClasses : normalClasses"
                        >
                            <span v-if="m.icon" class="material-icons mr-3">{{ m.icon }}</span>{{ m.name }}
                        </Link>
                        <!-- If no route (pure group without children) skip rendering link -->
                    </li>
                </template>
            </ul>
        </nav>
    </aside>
</template>
