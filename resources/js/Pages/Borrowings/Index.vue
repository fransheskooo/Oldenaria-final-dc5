<template>
    <div class="space-y-8 pb-12">
        <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-2xl shadow-slate-950/50 backdrop-blur-xl">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Borrowings</p>
                    <h1 class="text-3xl font-semibold text-white">Active loans</h1>
                </div>
                <p class="max-w-xl text-sm text-slate-400">Manage current checkouts and returns in one smooth dashboard.</p>
            </div>
        </section>

        <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-950/85 shadow-2xl shadow-slate-950/60">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-800 text-sm">
                    <thead class="bg-slate-900/95 text-slate-400">
                        <tr>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Book</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">User</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Borrowed At</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Due Date</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Status</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 bg-slate-950">
                        <tr v-for="borrowing in borrowings" :key="borrowing.id" class="transition hover:bg-slate-900/80">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ borrowing.book.title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ borrowing.user.name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ borrowing.borrowed_at }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ borrowing.due_date }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span :class="statusClass(borrowing.status)">{{ borrowing.status }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-200">
                                <Link :href="`/borrowings/${borrowing.id}`" class="mr-3 rounded-full border border-slate-800 bg-white/5 px-3 py-1 transition hover:border-indigo-500 hover:text-indigo-300">View</Link>
                                <button v-if="borrowing.status === 'borrowed'" @click="returnBook(borrowing)" class="rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-emerald-200 transition hover:bg-emerald-500/15">Return</button>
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
    borrowings: Array,
});

const returnBook = (borrowing) => {
    if (confirm('Are you sure you want to return this book?')) {
        router.post(`/borrowings/${borrowing.id}/return`);
    }
};

const statusClass = (status) => {
    if (status === 'returned') return 'inline-flex items-center rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-200';
    if (status === 'overdue') return 'inline-flex items-center rounded-full border border-rose-500/20 bg-rose-500/10 px-3 py-1 text-xs font-semibold text-rose-200';
    return 'inline-flex items-center rounded-full border border-sky-500/20 bg-sky-500/10 px-3 py-1 text-xs font-semibold text-sky-200';
};
</script>

<script>
import { h } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';

export const layout = (page) => h(AppLayout, null, { default: () => page });
</script>
