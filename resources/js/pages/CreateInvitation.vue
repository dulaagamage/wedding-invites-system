<template>
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-6">Create Wedding Invitation</h2>

        <form @submit.prevent="createInvitation">
            <div class="space-y-4">
                <div>
                    <label class="block font-medium mb-1">👰 Bride Name *</label>
                    <input type="text" v-model="form.bride_name" required
                           class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block font-medium mb-1">🤵 Groom Name *</label>
                    <input type="text" v-model="form.groom_name" required
                           class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block font-medium mb-1">📅 Wedding Date *</label>
                    <input type="date" v-model="form.wedding_date" required
                           class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block font-medium mb-1">⏰ Wedding Time</label>
                    <input type="time" v-model="form.wedding_time"
                           class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block font-medium mb-1">📍 Venue Address</label>
                    <textarea v-model="form.venue_address" rows="3"
                              class="w-full border rou  nded-lg px-4 py-2"></textarea>
                </div>

                <div>
                    <label class="block font-medium mb-1">🗺️ Google Maps Link</label>
                    <input type="url" v-model="form.map_link"
                           class="w-full border rounded-lg px-4 py-2">
                </div>

                <button type="submit"
                        class="w-full bg-rose-800 text-white py-3 rounded-lg hover:bg-rose-700">
                     Create Invitation 
                </button>
            </div>
        </form>

        <!-- Success Popup -->
        <div v-if="showSuccess" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
            <div class="bg-white rounded-lg p-6 max-w-md">
                <h3 class="text-xl font-bold mb-4">✅ Invitation Created!</h3>
                <p class="mb-2">Share this link:</p>
                <div class="flex gap-2 mb-4">
                    <input type="text" :value="publicLink" readonly class="border rounded px-3 py-2 flex-1 text-sm">
                    <button @click="copyLink" class="bg-gray-800 text-white px-4 rounded">Copy</button>
                </div>
                <button @click="closeSuccess" class="w-full bg-pink-600 text-white py-2 rounded">Done</button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const showSuccess = ref(false);
const publicLink = ref('');

const form = reactive({
    bride_name: '',
    groom_name: '',
    wedding_date: '',
    wedding_time: '',
    venue_address: '',
    map_link: ''
});

const createInvitation = async () => {
    const response = await axios.post('/api/wedding-invitations', form);
    publicLink.value = response.data.public_link;
    showSuccess.value = true;

    // Reset form
    Object.keys(form).forEach(key => form[key] = '');
};

const copyLink = () => {
    navigator.clipboard.writeText(publicLink.value);
    alert('Copied!');
};

const closeSuccess = () => {
    showSuccess.value = false;
    router.push('/');
};
</script>
