<template>
    <div>
        <!-- Navigation Bar -->
        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 py-3">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-rose-950">💒 Wedding Invites</h1>
                    <div class="space-x-4">
                        <router-link to="/" class="text-gray-700 hover:text-pink-600">Dashboard</router-link>
                        <router-link to="/create" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-rose-700">
                            + New Invitation
                        </router-link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="container mx-auto px-4 py-8">
            <router-view />
        </div>
    </div>
</template>

<script setup>
import { RouterLink, RouterView } from 'vue-router';
</script>
