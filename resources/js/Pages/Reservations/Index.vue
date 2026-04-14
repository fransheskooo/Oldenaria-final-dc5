<template>
    <div class="space-y-8 pb-12">
        <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-2xl shadow-slate-950/50 backdrop-blur-xl">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Reservations</p>
                    <h1 class="text-3xl font-semibold text-white">Active bookings</h1>
                </div>
                <p class="max-w-xl text-sm text-slate-400">Manage current reservations and handle check-ins and check-outs.</p>
            </div>
        </section>

        <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-950/85 shadow-2xl shadow-slate-950/60">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-800 text-sm">
                    <thead class="bg-slate-900/95 text-slate-400">
                        <tr>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Room</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Guest</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Check-in</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Check-out</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Status</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 bg-slate-950">
                        <tr v-for="reservation in reservations" :key="reservation.id" class="transition hover:bg-slate-900/80">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ reservation.room.room_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ reservation.guest_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ reservation.check_in_date }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ reservation.check_out_date }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span :class="statusClass(reservation.status)">{{ reservation.status }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-200">
                                <Link :href="`/reservations/${reservation.id}`" class="mr-3 rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1 text-amber-200 transition hover:bg-amber-500/20 hover:border-amber-400/50">View</Link>
                                <button v-if="reservation.status === 'confirmed'" @click="checkIn(reservation)" class="mr-3 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-emerald-200 transition hover:bg-emerald-500/15">Check-in</button>
                                <button v-if="reservation.status === 'checked_in'" @click="checkOut(reservation)" class="rounded-full border border-rose-500/20 bg-rose-500/10 px-3 py-1 text-rose-200 transition hover:bg-rose-500/15">Check-out</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    reservations: Array,
});

const checkIn = (reservation) => {
    if (confirm('Confirm check-in for this reservation?')) {
        router.post(`/reservations/${reservation.id}/check-in`);
    }
};

const checkOut = (reservation) => {
    if (confirm('Confirm check-out for this reservation?')) {
        router.post(`/reservations/${reservation.id}/check-out`);
    }
};

const statusClass = (status) => {
    if (status === 'confirmed') return 'inline-flex items-center rounded-full border border-sky-500/20 bg-sky-500/10 px-3 py-1 text-xs font-semibold text-sky-200';
    if (status === 'checked_in') return 'inline-flex items-center rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-200';
    if (status === 'checked_out') return 'inline-flex items-center rounded-full border border-slate-500/20 bg-slate-500/10 px-3 py-1 text-xs font-semibold text-slate-200';
    return 'inline-flex items-center rounded-full border border-rose-500/20 bg-rose-500/10 px-3 py-1 text-xs font-semibold text-rose-200';
};
</script>

<script>
import { h } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';

export const layout = (page) => h(AppLayout, null, { default: () => page });
</script>
