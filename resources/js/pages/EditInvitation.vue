<template>
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-6">Edit Invitation</h2>

        <div v-if="loading">Loading...</div>

        <form v-else @submit.prevent="updateInvitation">
            <div class="space-y-4">
                <div>
                    <label class="block font-medium mb-1">👰 Bride Name</label>
                    <input type="text" v-model="invitation.bride_name" required
                           class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block font-medium mb-1">🤵 Groom Name</label>
                    <input type="text" v-model="invitation.groom_name" required
                           class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block font-medium mb-1">📅 Wedding Date</label>
                    <input type="date" v-model="invitation.wedding_date" required
                           class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block font-medium mb-1">⏰ Wedding Time</label>
                    <input type="time" v-model="invitation.wedding_time"
                           class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block font-medium mb-1">📍 Venue Address</label>
                    <textarea v-model="invitation.venue_address" rows="3"
                              class="w-full border rounded-lg px-4 py-2"></textarea>
                </div>

                <div>
                    <label class="block font-medium mb-1">🗺️ Google Maps Link</label>
                    <input type="url" v-model="invitation.map_link"
                           class="w-full border rounded-lg px-4 py-2">
                </div>

                <button type="submit" class="w-full bg-pink-600 text-white py-3 rounded-lg hover:bg-pink-700">
                    💾 Update Invitation
                </button>
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();
const invitation = ref(null);
const loading = ref(true);

onMounted(async () => {
    const id = route.params.id;
    const response = await axios.get(`/api/wedding-invitations/${id}`);
    invitation.value = response.data;
    loading.value = false;
});

const updateInvitation = async () => {
    await axios.put(`/api/wedding-invitations/${invitation.value.id}`, invitation.value);
    alert('Updated!');
    router.push('/');
};
</script>
