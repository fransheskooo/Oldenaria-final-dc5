<template>
    <div class="space-y-8 pb-12">
        <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-2xl shadow-slate-950/50 backdrop-blur-xl">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Create book</p>
                    <h1 class="text-3xl font-semibold text-white">Add a new title</h1>
                </div>
                <p class="max-w-xl text-sm text-slate-400">Add books to your inventory with quantity tracking and ISBN details.</p>
            </div>
        </section>

        <section class="rounded-[2rem] border border-white/10 bg-slate-950/85 p-8 shadow-2xl shadow-slate-950/60">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="title" class="block text-sm font-medium text-slate-300">Title</label>
                        <input v-model="form.title" type="text" id="title" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20" />
                        <p v-if="form.errors.title" class="text-sm text-rose-400">{{ form.errors.title }}</p>
                    </div>
                    <div class="space-y-2">
                        <label for="author" class="block text-sm font-medium text-slate-300">Author</label>
                        <input v-model="form.author" type="text" id="author" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20" />
                        <p v-if="form.errors.author" class="text-sm text-rose-400">{{ form.errors.author }}</p>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="isbn" class="block text-sm font-medium text-slate-300">ISBN</label>
                        <input v-model="form.isbn" type="text" id="isbn" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20" />
                        <p v-if="form.errors.isbn" class="text-sm text-rose-400">{{ form.errors.isbn }}</p>
                    </div>
                    <div class="space-y-2">
                        <label for="total_copies" class="block text-sm font-medium text-slate-300">Total Copies</label>
                        <input v-model="form.total_copies" type="number" id="total_copies" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20" />
                        <p v-if="form.errors.total_copies" class="text-sm text-rose-400">{{ form.errors.total_copies }}</p>
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <Link href="/books" class="inline-flex items-center justify-center rounded-full border border-slate-800 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:bg-white/10">Back to list</Link>
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30 transition hover:from-indigo-400 hover:to-purple-400">Create Book</button>
                </div>
            </form>
        </section>
    </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    author: '',
    isbn: '',
    total_copies: 1,
});

const submit = () => {
    form.post('/books');
};
</script>

<script>
import { h } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';

export const layout = (page) => h(AppLayout, null, { default: () => page });
</script>
