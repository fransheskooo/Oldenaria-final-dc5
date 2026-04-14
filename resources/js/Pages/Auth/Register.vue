<template>
    <Head title="Register" />
    <section class="space-y-6 rounded-[2rem] border border-white/10 bg-slate-950/85 p-8 shadow-2xl shadow-slate-950/60 backdrop-blur-xl">
        <div class="text-center">
            <h1 class="text-3xl font-semibold text-white">Create your account</h1>
            <p class="mt-2 text-slate-400">Join the hotel management system today.</p>
        </div>
        <form @submit.prevent="submit" class="space-y-6">
            <div class="space-y-2">
                <label for="name" class="block text-sm font-medium text-slate-300">Name</label>
                <input v-model="form.name" type="text" id="name" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20" />
                <p v-if="form.errors.name" class="text-sm text-rose-400">{{ form.errors.name }}</p>
            </div>
            <div class="space-y-2">
                <label for="email" class="block text-sm font-medium text-slate-300">Email</label>
                <input v-model="form.email" type="email" id="email" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20" />
                <p v-if="form.errors.email" class="text-sm text-rose-400">{{ form.errors.email }}</p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label for="password" class="block text-sm font-medium text-slate-300">Password</label>
                    <input v-model="form.password" type="password" id="password" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20" />
                    <p v-if="form.errors.password" class="text-sm text-rose-400">{{ form.errors.password }}</p>
                </div>
                <div class="space-y-2">
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-300">Confirm Password</label>
                    <input v-model="form.password_confirmation" type="password" id="password_confirmation" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20" />
                    <p v-if="form.errors.password_confirmation" class="text-sm text-rose-400">{{ form.errors.password_confirmation }}</p>
                </div>
            </div>
            <button type="submit" :disabled="form.processing" class="w-full rounded-full bg-gradient-to-r from-yellow-500 to-amber-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-yellow-500/30 transition hover:from-yellow-600 hover:to-amber-700 disabled:opacity-50">
                {{ form.processing ? 'Creating account...' : 'Register' }}
            </button>
            <div class="text-center">
                <Link href="/login" class="text-sm text-amber-400 hover:text-amber-300 transition">Already have an account? Login</Link>
            </div>
        </form>
    </section>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register');
};
</script>

<script>
import { h } from 'vue';
import GuestLayout from '../../Layouts/GuestLayout.vue';

export const layout = (page) => h(GuestLayout, null, { default: () => page });
</script>
