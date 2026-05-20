<template>
    <div v-if="loading" class="text-center py-20">Loading invitation...</div>

    <div v-else-if="invitation" class="min-h-screen bg-gradient-to-br from-pink-50 to-rose-100 py-10">
        <div class="max-w-2xl mx-auto px-4">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="bg-gold-500 h-2"></div>

                <div class="p-8 text-center">
                    <div class="text-6xl mb-4">💒</div>

                    <p class="text-pink-500 uppercase tracking-wider text-sm">You Are Cordially Invited</p>

                    <h1 class="text-5xl font-bold mt-4">{{ invitation.bride_name }}</h1>
                    <div class="text-3xl my-2">&</div>
                    <h1 class="text-5xl font-bold">{{ invitation.groom_name }}</h1>

                    <div class="mt-10 bg-pink-50 rounded-xl p-6">
                        <p class="text-2xl font-bold text-pink-600">{{ formatDate(invitation.wedding_date) }}</p>
                        <p v-if="invitation.wedding_time" class="text-lg mt-1">{{ formatTime(invitation.wedding_time) }}</p>
                    </div>

                    <div v-if="invitation.venue_address" class="mt-8">
                        <div class="text-3xl mb-2">📍</div>
                        <h3 class="font-semibold uppercase text-sm">Venue</h3>
                        <p class="mt-2 whitespace-pre-line">{{ invitation.venue_address }}</p>
                    </div>

                    <div v-if="invitation.map_link" class="mt-6">
                        <a :href="invitation.map_link" target="_blank"
                           class="inline-block bg-pink-600 text-white px-6 py-3 rounded-full hover:bg-pink-700">
                            🗺️ Open in Google Maps
                        </a>
                    </div>

                    <div class="mt-10 pt-6 border-t">
                        <p class="text-gray-500 text-sm">We look forward to celebrating with you!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div v-else class="text-center py-20">
        <h2 class="text-2xl font-bold text-gray-600">Invitation Not Found</h2>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const invitation = ref(null);
const loading = ref(true);

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric', month: 'long', day: 'numeric'
    });
};

const formatTime = (time) => {
    return new Date(`2000-01-01 ${time}`).toLocaleTimeString('en-US', {
        hour: 'numeric', minute: '2-digit'
    });
};

onMounted(async () => {
    try {
        const token = route.params.token;
        const response = await axios.get(`/api/invite/${token}`);
        invitation.value = response.data;
    } catch (error) {
        invitation.value = null;
    } finally {
        loading.value = false;
    }
});
</script>
