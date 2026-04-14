<template>
    <div class="space-y-8 pb-12">
        <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-2xl shadow-slate-950/50 backdrop-blur-xl">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Reservations</p>
                    <h1 class="text-3xl font-semibold text-white">New booking</h1>
                </div>
                <p class="max-w-xl text-sm text-slate-400">Create a new reservation for a guest.</p>
            </div>
        </section>

        <section class="rounded-[2rem] border border-white/10 bg-slate-950/85 p-8 shadow-2xl shadow-slate-950/60">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="room_id" class="block text-sm font-medium text-slate-300">Room</label>
                        <select v-model="form.room_id" id="room_id" class="mt-1 block w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-white shadow-sm focus:border-yellow-500 focus:ring-yellow-500">
                            <option value="">Select a room</option>
                            <option v-for="room in rooms" :key="room.id" :value="room.id" :disabled="!room.is_available">
                                {{ room.room_number }} - {{ room.type }} ({{ room.is_available ? 'Available' : 'Occupied' }})
                            </option>
                        </select>
                        <div v-if="form.errors.room_id" class="mt-1 text-sm text-rose-400">{{ form.errors.room_id }}</div>
                    </div>

                    <div>
                        <label for="guest_name" class="block text-sm font-medium text-slate-300">Guest Name</label>
                        <input v-model="form.guest_name" type="text" id="guest_name" class="mt-1 block w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-white shadow-sm focus:border-yellow-500 focus:ring-yellow-500" />
                        <div v-if="form.errors.guest_name" class="mt-1 text-sm text-rose-400">{{ form.errors.guest_name }}</div>
                    </div>

                    <div>
                        <label for="guest_email" class="block text-sm font-medium text-slate-300">Guest Email</label>
                        <input v-model="form.guest_email" type="email" id="guest_email" class="mt-1 block w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-white shadow-sm focus:border-yellow-500 focus:ring-yellow-500" />
                        <div v-if="form.errors.guest_email" class="mt-1 text-sm text-rose-400">{{ form.errors.guest_email }}</div>
                    </div>

                    <div>
                        <label for="guest_phone" class="block text-sm font-medium text-slate-300">Guest Phone</label>
                        <input v-model="form.guest_phone" type="tel" id="guest_phone" class="mt-1 block w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-white shadow-sm focus:border-yellow-500 focus:ring-yellow-500" />
                        <div v-if="form.errors.guest_phone" class="mt-1 text-sm text-rose-400">{{ form.errors.guest_phone }}</div>
                    </div>

                    <div>
                        <label for="check_in_date" class="block text-sm font-medium text-slate-300">Check-in Date</label>
                        <input v-model="form.check_in_date" type="date" id="check_in_date" class="mt-1 block w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-white shadow-sm focus:border-yellow-500 focus:ring-yellow-500" />
                        <div v-if="form.errors.check_in_date" class="mt-1 text-sm text-rose-400">{{ form.errors.check_in_date }}</div>
                    </div>

                    <div>
                        <label for="check_out_date" class="block text-sm font-medium text-slate-300">Check-out Date</label>
                        <input v-model="form.check_out_date" type="date" id="check_out_date" class="mt-1 block w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-white shadow-sm focus:border-yellow-500 focus:ring-yellow-500" />
                        <div v-if="form.errors.check_out_date" class="mt-1 text-sm text-rose-400">{{ form.errors.check_out_date }}</div>
                    </div>

                    <div>
                        <label for="number_of_guests" class="block text-sm font-medium text-slate-300">Number of Guests</label>
                        <input v-model="form.number_of_guests" type="number" id="number_of_guests" min="1" class="mt-1 block w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-white shadow-sm focus:border-yellow-500 focus:ring-yellow-500" />
                        <div v-if="form.errors.number_of_guests" class="mt-1 text-sm text-rose-400">{{ form.errors.number_of_guests }}</div>
                    </div>

                    <div>
                        <label for="special_requests" class="block text-sm font-medium text-slate-300">Special Requests</label>
                        <textarea v-model="form.special_requests" id="special_requests" rows="3" class="mt-1 block w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-white shadow-sm focus:border-yellow-500 focus:ring-yellow-500"></textarea>
                        <div v-if="form.errors.special_requests" class="mt-1 text-sm text-rose-400">{{ form.errors.special_requests }}</div>
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <Link href="/reservations" class="rounded-full border border-slate-700 bg-slate-800 px-6 py-2 text-slate-300 transition hover:bg-slate-700">Cancel</Link>
                    <button type="submit" :disabled="form.processing" class="rounded-full bg-gradient-to-r from-yellow-500 to-amber-600 px-6 py-2 text-white transition hover:from-yellow-600 hover:to-amber-700 disabled:opacity-50 shadow-lg shadow-yellow-500/25">
                        Create Reservation
                    </button>
                </div>
            </form>
        </section>
    </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    rooms: Array,
});

const form = useForm({
    room_id: '',
    guest_name: '',
    guest_email: '',
    guest_phone: '',
    check_in_date: '',
    check_out_date: '',
    number_of_guests: 1,
    special_requests: '',
});

const submit = () => {
    form.post('/reservations', {
        onSuccess: () => {
            // Redirect handled by Inertia
        },
    });
};
</script>

<script>
import { h } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';

export const layout = (page) => h(AppLayout, null, { default: () => page });
</script>
