import { createRouter, createWebHistory } from 'vue-router';
import InvitationList from '../pages/InvitationList.vue';
import CreateInvitation from '../pages/CreateInvitation.vue';
import EditInvitation from '../pages/EditInvitation.vue';
import PublicInvitation from '../pages/PublicInvitation.vue';

const routes = [
    { path: '/', component: InvitationList },
    { path: '/create', component: CreateInvitation },
    { path: '/edit/:id', component: EditInvitation },
    { path: '/invite/:token', component: PublicInvitation },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
