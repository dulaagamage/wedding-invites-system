<template>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-4">Your Wedding Invitations</h2>

        <div v-if="loading" class="text-center py-8">Loading...</div>

        <div v-else-if="invitations.length === 0" class="text-center py-8 text-gray-500">
            No invitations yet. Click "New Invitation" to create one!
        </div>

        <div v-else class="space-y-4">
            <div v-for="invite in invitations" :key="invite.id" class="border rounded-lg p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-xl font-semibold">
                            {{ invite.bride_name }} 💍 {{ invite.groom_name }}
                        </h3>
                        <p class="text-gray-600 mt-1"> {{ invite.wedding_date }}</p>

                        <!-- Link Box -->
                        <div class="mt-3 bg-gray-50 rounded p-2">
                            <div class="flex gap-2">
                                <input type="text" :value="getPublicLink(invite.token)"
                                       :id="'link' + invite.id" readonly
                                       class="flex-1 border rounded px-2 py-1 text-sm">
                                <button @click="copyLink(invite.id)"
                                        class="bg-gray-800 text-white px-3 py-1 rounded text-sm">
                                    Copy Link
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <router-link :to="'/edit/' + invite.id"
                                     class="text-blue-600 hover:text-blue-800">Edit</router-link>
                        <button @click="deleteInvite(invite.id)"
                                class="text-red-600 hover:text-red-800">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const invitations = ref([]);
const loading = ref(true);

const fetchInvitations = async () => {
    const response = await axios.get('/api/wedding-invitations');
    invitations.value = response.data;
    loading.value = false;
};

const deleteInvite = async (id) => {
    if (confirm('Delete this invitation?')) {
        await axios.delete(`/api/wedding-invitations/${id}`);
        fetchInvitations();
        alert('Deleted!');
    }
};

const getPublicLink = (token) => {
    return window.location.origin + '/invite/' + token;
};

const copyLink = (id) => {
    const input = document.getElementById(`link${id}`);
    input.select();
    document.execCommand('copy');
    alert('Link copied!');
};

onMounted(fetchInvitations);
</script>
