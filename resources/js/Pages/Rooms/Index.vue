<template>
    <div class="space-y-8 pb-12">
        <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-slate-950/50 backdrop-blur-xl">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Rooms</p>
                    <h1 class="text-3xl font-semibold text-white">Hotel Rooms</h1>
                    <p class="mt-2 text-slate-400">Browse and manage the rooms in your hotel with ease.</p>
                </div>
                <Link href="/rooms/create" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-yellow-500 to-amber-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-yellow-500/30 transition hover:from-yellow-600 hover:to-amber-700">Add Room</Link>
            </div>
        </section>

        <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-950/80 shadow-2xl shadow-slate-950/60">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-800 text-sm">
                    <thead class="bg-slate-900/95 text-slate-400">
                        <tr>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Room Number</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Type</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Capacity</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Price/Night</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Status</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 bg-slate-950">
                        <tr v-for="room in rooms" :key="room.id" class="transition hover:bg-slate-900/80">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ room.room_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ room.type }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ room.capacity }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">${{ room.price_per_night }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span :class="statusClass(room.status)">{{ room.status }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-200">
                                <Link :href="`/rooms/${room.id}`" class="mr-3 rounded-full border border-slate-800 bg-white/5 px-3 py-1 transition hover:border-indigo-500 hover:text-indigo-300">View</Link>
                                <Link :href="`/rooms/${room.id}/edit`" class="rounded-full border border-slate-800 bg-white/5 px-3 py-1 transition hover:border-purple-500 hover:text-purple-300">Edit</Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    rooms: Array,
});

const statusClass = (status) => {
    if (status === 'available') return 'inline-flex items-center rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-200';
    if (status === 'occupied') return 'inline-flex items-center rounded-full border border-rose-500/20 bg-rose-500/10 px-3 py-1 text-xs font-semibold text-rose-200';
    return 'inline-flex items-center rounded-full border border-yellow-500/30 bg-yellow-500/15 px-3 py-1 text-xs font-semibold text-yellow-200 shadow-sm shadow-yellow-500/20';
};
</script>

<script>
import { h } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';

export const layout = (page) => h(AppLayout, null, { default: () => page });
</script>
