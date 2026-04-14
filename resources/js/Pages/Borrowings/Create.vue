<template>
    <div class="space-y-8 pb-12">
        <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-2xl shadow-slate-950/50 backdrop-blur-xl">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Borrow a book</p>
                    <h1 class="text-3xl font-semibold text-white">Checkout a new title</h1>
                </div>
                <p class="max-w-xl text-sm text-slate-400">Select an available book and add it to the active borrowings list.</p>
            </div>
        </section>

        <section class="rounded-[2rem] border border-white/10 bg-slate-950/85 p-8 shadow-2xl shadow-slate-950/60">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="space-y-3">
                    <label for="book_id" class="block text-sm font-medium text-slate-300">Choose a book</label>
                    <select v-model="form.book_id" id="book_id" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                        <option value="" disabled>Select a book</option>
                        <option v-for="book in books" :key="book.id" :value="book.id">{{ book.title }} by {{ book.author }} ({{ book.available_copies }} available)</option>
                    </select>
                    <p v-if="form.errors.book_id" class="text-sm text-rose-400">{{ form.errors.book_id }}</p>
                </div>

                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30 transition hover:from-indigo-400 hover:to-purple-400">Borrow Book</button>
            </form>
        </section>
    </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    books: Array,
});

const form = useForm({
    book_id: '',
});

const submit = () => {
    form.post('/borrowings');
};
</script>
