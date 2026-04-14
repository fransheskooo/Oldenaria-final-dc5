<template>
    <div class="min-h-screen bg-slate-950 text-slate-100">
        <Head title="Hotel Reservation System" />

        <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-slate-900 via-amber-900 to-slate-800 px-6 py-16 shadow-2xl sm:px-10">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(245,158,11,0.35),_transparent_40%)]" />
            <div class="relative max-w-5xl mx-auto grid gap-10 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
                <div class="space-y-6">
                    <p class="inline-flex rounded-full bg-white/10 px-4 py-1 text-sm uppercase tracking-[0.24em] text-slate-300">Luxury hotel system</p>
                    <h1 class="text-4xl font-semibold tracking-tight text-white sm:text-5xl">Manage rooms, reservations, and guest check-ins faster.</h1>
                    <p class="max-w-2xl text-lg text-slate-300">A clean Inertia.js dashboard with room management, booking workflows, availability tracking, and API integration—all in a single modern application.</p>
                    <div class="flex flex-wrap gap-3">
                        <Link href="/rooms" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-yellow-500 to-amber-600 px-6 py-3 text-sm font-semibold text-white transition hover:from-yellow-600 hover:to-amber-700 shadow-lg shadow-yellow-500/25">Browse Rooms</Link>
                        <Link href="/reservations" class="inline-flex items-center justify-center rounded-full border border-amber-500/30 bg-amber-500/10 px-6 py-3 text-sm font-semibold text-amber-200 transition hover:bg-amber-500/20 hover:border-amber-400/50">View Reservations</Link>
                        <Link href="/register" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-yellow-500 to-amber-600 px-6 py-3 text-sm font-semibold text-white transition hover:from-yellow-600 hover:to-amber-700 shadow-lg shadow-yellow-500/25">Register</Link>
                        <Link href="/login" class="inline-flex items-center justify-center rounded-full border border-white/30 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-200 transition hover:border-white/50 hover:bg-white/10">Login</Link>
                    </div>
                </div>
                <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-8 shadow-xl backdrop-blur-xl">
                    <div class="space-y-4">
                        <div class="rounded-3xl bg-slate-900/80 p-6">
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-400">Quick overview</p>
                            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                                <div class="rounded-3xl bg-slate-950/90 p-4">
                                    <p class="text-sm text-slate-400">Rooms</p>
                                    <p class="mt-2 text-3xl font-semibold text-white">{{ roomsCount }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-950/90 p-4">
                                    <p class="text-sm text-slate-400">Reservations</p>
                                    <p class="mt-2 text-3xl font-semibold text-white">{{ reservationsCount }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-3xl bg-slate-950/90 p-6">
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-400">API demo</p>
                            <button @click="fetchRooms" class="mt-4 inline-flex items-center justify-center rounded-full bg-gradient-to-r from-yellow-500 to-amber-600 px-5 py-3 text-sm font-semibold text-white transition hover:from-yellow-600 hover:to-amber-700 shadow-lg shadow-yellow-500/25">Fetch rooms via API</button>
                            <div v-if="apiRooms.length" class="mt-4 space-y-2">
                                <p class="text-sm text-slate-400">Available rooms:</p>
                                <ul class="space-y-2 text-sm text-slate-200">
                                    <li v-for="room in apiRooms" :key="room.id">{{ room.room_number }} - {{ room.type }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-6 py-16 lg:grid-cols-3">
            <article class="rounded-3xl border border-white/10 bg-slate-900/80 p-6 shadow-xl">
                <h2 class="text-xl font-semibold text-white">Room Management</h2>
                <p class="mt-3 text-slate-400">Create, edit, and inspect rooms with a polished CRUD workflow.</p>
            </article>
            <article class="rounded-3xl border border-white/10 bg-slate-900/80 p-6 shadow-xl">
                <h2 class="text-xl font-semibold text-white">Reservation Flow</h2>
                <p class="mt-3 text-slate-400">Track reservations, check-ins, check-outs, and availability in a clean interface.</p>
            </article>
            <article class="rounded-3xl border border-white/10 bg-slate-900/80 p-6 shadow-xl">
                <h2 class="text-xl font-semibold text-white">API Ready</h2>
                <p class="mt-3 text-slate-400">Consume the public `/api/rooms` endpoint using Axios for live data.</p>
            </article>
        </section>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';
import { ref } from 'vue';

const apiRooms = ref([]);
const roomsCount = 12;
const reservationsCount = 7;

const fetchRooms = async () => {
    try {
        const response = await axios.get('/api/rooms');
        apiRooms.value = response.data;
    } catch (error) {
        console.error(error);
    }
};
</script>

<script>
import { h } from 'vue';
import AppLayout from '../Layouts/AppLayout.vue';

export const layout = (page) => h(AppLayout, null, { default: () => page });
</script>
