<template>
    <div class="min-h-screen bg-slate-950 text-slate-100">
        <Head title="Library Management" />

        <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-slate-900 via-indigo-900 to-slate-800 px-6 py-16 shadow-2xl sm:px-10">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(99,102,241,0.35),_transparent_40%)]" />
            <div class="relative max-w-5xl mx-auto grid gap-10 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
                <div class="space-y-6">
                    <p class="inline-flex rounded-full bg-white/10 px-4 py-1 text-sm uppercase tracking-[0.24em] text-slate-300">Modern library system</p>
                    <h1 class="text-4xl font-semibold tracking-tight text-white sm:text-5xl">Manage books, borrowings, and returns faster.</h1>
                    <p class="max-w-2xl text-lg text-slate-300">A clean Inertia.js dashboard with book management, borrowing workflows, overdue fines, and API integration—all in a single modern application.</p>
                    <div class="flex flex-wrap gap-3">
                        <Link href="/books" class="inline-flex items-center justify-center rounded-full bg-indigo-500 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-400">Browse Books</Link>
                        <Link href="/borrowings" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10">View Borrowings</Link>
                    </div>
                </div>
                <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-8 shadow-xl backdrop-blur-xl">
                    <div class="space-y-4">
                        <div class="rounded-3xl bg-slate-900/80 p-6">
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-400">Quick overview</p>
                            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                                <div class="rounded-3xl bg-slate-950/90 p-4">
                                    <p class="text-sm text-slate-400">Books</p>
                                    <p class="mt-2 text-3xl font-semibold text-white">{{ booksCount }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-950/90 p-4">
                                    <p class="text-sm text-slate-400">Borrowings</p>
                                    <p class="mt-2 text-3xl font-semibold text-white">{{ borrowingsCount }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-3xl bg-slate-950/90 p-6">
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-400">API demo</p>
                            <button @click="fetchBooks" class="mt-4 inline-flex items-center justify-center rounded-full bg-indigo-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-400">Fetch books via API</button>
                            <div v-if="apiBooks.length" class="mt-4 space-y-2">
                                <p class="text-sm text-slate-400">Latest books:</p>
                                <ul class="space-y-2 text-sm text-slate-200">
                                    <li v-for="book in apiBooks" :key="book.id">{{ book.title }} by {{ book.author }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-6 py-16 lg:grid-cols-3">
            <article class="rounded-3xl border border-white/10 bg-slate-900/80 p-6 shadow-xl">
                <h2 class="text-xl font-semibold text-white">Book Management</h2>
                <p class="mt-3 text-slate-400">Create, edit, and inspect books with a polished CRUD workflow.</p>
            </article>
            <article class="rounded-3xl border border-white/10 bg-slate-900/80 p-6 shadow-xl">
                <h2 class="text-xl font-semibold text-white">Borrowing Flow</h2>
                <p class="mt-3 text-slate-400">Track borrowings, returns, and overdue status in a clean interface.</p>
            </article>
            <article class="rounded-3xl border border-white/10 bg-slate-900/80 p-6 shadow-xl">
                <h2 class="text-xl font-semibold text-white">API Ready</h2>
                <p class="mt-3 text-slate-400">Consume the public `/api/books` endpoint using Axios for live data.</p>
            </article>
        </section>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';
import { ref } from 'vue';

const apiBooks = ref([]);
const booksCount = 12;
const borrowingsCount = 7;

const fetchBooks = async () => {
    try {
        const response = await axios.get('/api/books');
        apiBooks.value = response.data;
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
