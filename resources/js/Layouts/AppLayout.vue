<template>
    <div class="min-h-screen bg-slate-950 text-slate-100">
        <div class="bg-slate-900/90 border-b border-slate-800 backdrop-blur-md fixed inset-x-0 top-0 z-40 shadow-2xl">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-3xl bg-gradient-to-br from-indigo-500 to-purple-500 text-lg font-bold text-white shadow-lg shadow-indigo-500/20">L</div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.36em] text-slate-400">Library system</p>
                        <h1 class="text-xl font-semibold text-white">Inertia Library</h1>
                    </div>
                </div>
                <nav class="flex flex-wrap items-center gap-3 text-sm text-slate-300">
                    <Link href="/" class="rounded-2xl px-4 py-2 transition hover:bg-slate-800 hover:text-white">Home</Link>
                    <Link href="/books" class="rounded-2xl px-4 py-2 transition hover:bg-slate-800 hover:text-white">Books</Link>
                    <Link href="/borrowings" class="rounded-2xl px-4 py-2 transition hover:bg-slate-800 hover:text-white">Borrowings</Link>
                </nav>
            </div>
        </div>

        <main class="pt-28">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <slot />
            </div>
        </main>

        <footer class="border-t border-slate-900 bg-slate-950/90 py-6 text-center text-sm text-slate-500 mt-16">
            Built with Laravel 12, Vue 3, and Inertia.js.
        </footer>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>
