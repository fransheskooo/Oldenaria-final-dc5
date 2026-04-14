<template>
    <div class="space-y-8 pb-12">
        <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-2xl shadow-slate-950/50 backdrop-blur-xl">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Edit Room</p>
                    <h1 class="text-3xl font-semibold text-white">Update room details</h1>
                </div>
                <p class="max-w-xl text-sm text-slate-400">Modify the room record and save the latest inventory data.</p>
            </div>
        </section>

        <section class="rounded-[2rem] border border-white/10 bg-slate-950/85 p-8 shadow-2xl shadow-slate-950/60">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="room_number" class="block text-sm font-medium text-slate-300">Room Number</label>
                        <input v-model="form.room_number" type="text" id="room_number" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20" />
                        <p v-if="form.errors.room_number" class="text-sm text-rose-400">{{ form.errors.room_number }}</p>
                    </div>
                    <div class="space-y-2">
                        <label for="type" class="block text-sm font-medium text-slate-300">Type</label>
                        <select v-model="form.type" id="type" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20">
                            <option value="Single">Single</option>
                            <option value="Double">Double</option>
                            <option value="Suite">Suite</option>
                        </select>
                        <p v-if="form.errors.type" class="text-sm text-rose-400">{{ form.errors.type }}</p>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="capacity" class="block text-sm font-medium text-slate-300">Capacity</label>
                        <input v-model="form.capacity" type="number" id="capacity" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20" />
                        <p v-if="form.errors.capacity" class="text-sm text-rose-400">{{ form.errors.capacity }}</p>
                    </div>
                    <div class="space-y-2">
                        <label for="price_per_night" class="block text-sm font-medium text-slate-300">Price per Night</label>
                        <input v-model="form.price_per_night" type="number" step="0.01" id="price_per_night" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20" />
                        <p v-if="form.errors.price_per_night" class="text-sm text-rose-400">{{ form.errors.price_per_night }}</p>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="status" class="block text-sm font-medium text-slate-300">Status</label>
                    <select v-model="form.status" id="status" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20">
                        <option value="available">Available</option>
                        <option value="occupied">Occupied</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                    <p v-if="form.errors.status" class="text-sm text-rose-400">{{ form.errors.status }}</p>
                </div>

                <div class="space-y-2">
                    <label for="description" class="block text-sm font-medium text-slate-300">Description</label>
                    <textarea v-model="form.description" id="description" rows="3" class="w-full rounded-3xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/20"></textarea>
                    <p v-if="form.errors.description" class="text-sm text-rose-400">{{ form.errors.description }}</p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <Link href="/rooms" class="inline-flex items-center justify-center rounded-full border border-slate-800 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:bg-white/10">Cancel</Link>
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-yellow-500 to-amber-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-yellow-500/30 transition hover:from-yellow-600 hover:to-amber-700">Update Room</button>
                </div>
            </form>
        </section>
    </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    room: Object,
});

const form = useForm({
    room_number: props.room.room_number,
    type: props.room.type,
    capacity: props.room.capacity,
    price_per_night: props.room.price_per_night,
    status: props.room.status,
    description: props.room.description,
});

const submit = () => {
    form.put(`/rooms/${props.room.id}`);
};
</script>

<script>
import { h } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';

export const layout = (page) => h(AppLayout, null, { default: () => page });
</script>
