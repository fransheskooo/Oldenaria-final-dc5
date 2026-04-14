<template>
    <div class="space-y-8 pb-12">
        <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-slate-950/50 backdrop-blur-xl">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Books</p>
                    <h1 class="text-3xl font-semibold text-white">Library Catalog</h1>
                    <p class="mt-2 text-slate-400">Browse and manage the books in your collection with ease.</p>
                </div>
                <Link href="/books/create" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30 transition hover:from-indigo-400 hover:to-purple-400">Add Book</Link>
            </div>
        </section>

        <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-950/80 shadow-2xl shadow-slate-950/60">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-800 text-sm">
                    <thead class="bg-slate-900/95 text-slate-400">
                        <tr>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Title</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Author</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">ISBN</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Available</th>
                            <th class="px-6 py-4 text-left uppercase tracking-[0.16em]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 bg-slate-950">
                        <tr v-for="book in books" :key="book.id" class="transition hover:bg-slate-900/80">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ book.title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ book.author }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ book.isbn }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">{{ book.available_copies }} / {{ book.total_copies }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-200">
                                <Link :href="`/books/${book.id}`" class="mr-4 rounded-full border border-slate-800 bg-white/5 px-3 py-1 transition hover:border-indigo-500 hover:text-indigo-300">View</Link>
                                <Link :href="`/books/${book.id}/edit`" class="rounded-full border border-slate-800 bg-white/5 px-3 py-1 transition hover:border-purple-500 hover:text-purple-300">Edit</Link>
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
    books: Array,
});
</script>

<script>
import { h } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';

export const layout = (page) => h(AppLayout, null, { default: () => page });
</script>
