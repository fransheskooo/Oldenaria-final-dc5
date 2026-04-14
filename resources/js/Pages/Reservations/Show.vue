<template>
    <div class="space-y-8 pb-12">
        <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-2xl shadow-slate-950/50 backdrop-blur-xl">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Reservations</p>
                    <h1 class="text-3xl font-semibold text-white">Reservation Details</h1>
                </div>
                <div class="flex space-x-4">
                    <Link :href="`/reservations/${reservation.id}/edit`" class="rounded-full border border-slate-700 bg-slate-800 px-4 py-2 text-slate-300 transition hover:bg-slate-700">Edit</Link>
                    <Link href="/reservations" class="rounded-full border border-slate-700 bg-slate-800 px-4 py-2 text-slate-300 transition hover:bg-slate-700">Back</Link>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
            <section class="rounded-[2rem] border border-white/10 bg-slate-950/85 p-8 shadow-2xl shadow-slate-950/60">
                <h2 class="mb-6 text-xl font-semibold text-white">Guest Information</h2>
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Name:</span>
                        <span class="text-white">{{ reservation.guest_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Email:</span>
                        <span class="text-white">{{ reservation.guest_email }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Phone:</span>
                        <span class="text-white">{{ reservation.guest_phone }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Number of Guests:</span>
                        <span class="text-white">{{ reservation.number_of_guests }}</span>
                    </div>
                </div>
            </section>

            <section class="rounded-[2rem] border border-white/10 bg-slate-950/85 p-8 shadow-2xl shadow-slate-950/60">
                <h2 class="mb-6 text-xl font-semibold text-white">Booking Details</h2>
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Room:</span>
                        <span class="text-white">{{ reservation.room.room_number }} - {{ reservation.room.type }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Check-in:</span>
                        <span class="text-white">{{ reservation.check_in_date }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Check-out:</span>
                        <span class="text-white">{{ reservation.check_out_date }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Total Price:</span>
                        <span class="text-white">${{ reservation.total_price }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Status:</span>
                        <span :class="statusClass(reservation.status)">{{ reservation.status }}</span>
                    </div>
                </div>
            </section>

            <section v-if="reservation.special_requests" class="rounded-[2rem] border border-white/10 bg-slate-950/85 p-8 shadow-2xl shadow-slate-950/60 lg:col-span-2">
                <h2 class="mb-6 text-xl font-semibold text-white">Special Requests</h2>
                <p class="text-slate-300">{{ reservation.special_requests }}</p>
            </section>

            <section class="rounded-[2rem] border border-white/10 bg-slate-950/85 p-8 shadow-2xl shadow-slate-950/60 lg:col-span-2">
                <h2 class="mb-6 text-xl font-semibold text-white">Actions</h2>
                <div class="flex space-x-4">
                    <button v-if="reservation.status === 'confirmed'" @click="checkIn" class="rounded-full bg-gradient-to-r from-yellow-500 to-amber-600 px-6 py-2 text-white transition hover:from-yellow-600 hover:to-amber-700 shadow-lg shadow-yellow-500/25">Check-in</button>
                    <button v-if="reservation.status === 'checked_in'" @click="checkOut" class="rounded-full bg-gradient-to-r from-rose-600 to-red-600 px-6 py-2 text-white transition hover:from-rose-700 hover:to-red-700">Check-out</button>
                </div>
            </section>
        </div>
    </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    reservation: Object,
});

const checkIn = () => {
    if (confirm('Confirm check-in for this reservation?')) {
        router.post(`/reservations/${props.reservation.id}/check-in`);
    }
};

const checkOut = () => {
    if (confirm('Confirm check-out for this reservation?')) {
        router.post(`/reservations/${props.reservation.id}/check-out`);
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
