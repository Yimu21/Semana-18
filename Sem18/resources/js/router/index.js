import { createRouter, createWebHistory } from 'vue-router';
import ProductList from '../components/ProductList.vue'; // Tu tabla y formulario

const routes = [
    {
        path: '/',
        name: 'home',
        component: ProductList
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

export default router;