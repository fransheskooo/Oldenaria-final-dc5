<template>
    <div class="space-y-8 pb-12">
        <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-2xl shadow-slate-950/50 backdrop-blur-xl">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Book details</p>
                    <h1 class="text-3xl font-semibold text-white">{{ book.title }}</h1>
                </div>
                <Link href="/books" class="inline-flex items-center justify-center rounded-full border border-slate-800 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:bg-white/10">Back to Books</Link>
            </div>
        </section>

        <section class="rounded-[2rem] border border-white/10 bg-slate-950/85 p-8 shadow-2xl shadow-slate-950/60">
            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-3xl border border-slate-800 bg-slate-900/80 p-6">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-400">Author</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ book.author }}</p>
                </div>
                <div class="rounded-3xl border border-slate-800 bg-slate-900/80 p-6">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-400">ISBN</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ book.isbn }}</p>
                </div>
                <div class="rounded-3xl border border-slate-800 bg-slate-900/80 p-6">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-400">Total copies</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ book.total_copies }}</p>
                </div>
                <div class="rounded-3xl border border-slate-800 bg-slate-900/80 p-6">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-400">Available copies</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ book.available_copies }}</p>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    book: Object,
});
</script>

<script>
import { h } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';

export const layout = (page) => h(AppLayout, null, { default: () => page });
</script>
