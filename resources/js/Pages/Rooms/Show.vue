<template>
    <div class="space-y-8 pb-12">
        <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-2xl shadow-slate-950/50 backdrop-blur-xl">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Room details</p>
                    <h1 class="text-3xl font-semibold text-white">{{ room.room_number }}</h1>
                </div>
                <Link href="/rooms" class="inline-flex items-center justify-center rounded-full border border-slate-800 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:bg-white/10">Back to Rooms</Link>
            </div>
        </section>

        <section class="rounded-[2rem] border border-white/10 bg-slate-950/85 p-8 shadow-2xl shadow-slate-950/60">
            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-3xl border border-slate-800 bg-slate-900/80 p-6">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-400">Type</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ room.type }}</p>
                </div>
                <div class="rounded-3xl border border-slate-800 bg-slate-900/80 p-6">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-400">Capacity</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ room.capacity }}</p>
                </div>
                <div class="rounded-3xl border border-slate-800 bg-slate-900/80 p-6">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-400">Price per Night</p>
                    <p class="mt-2 text-lg font-semibold text-white">${{ room.price_per_night }}</p>
                </div>
                <div class="rounded-3xl border border-slate-800 bg-slate-900/80 p-6">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-400">Status</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ room.status }}</p>
                </div>
            </div>
            <div v-if="room.description" class="mt-6 rounded-3xl border border-slate-800 bg-slate-900/80 p-6">
                <p class="text-sm uppercase tracking-[0.24em] text-slate-400">Description</p>
                <p class="mt-2 text-white">{{ room.description }}</p>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    room: Object,
});
</script>

<script>
import { h } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';

export const layout = (page) => h(AppLayout, null, { default: () => page });
</script>
