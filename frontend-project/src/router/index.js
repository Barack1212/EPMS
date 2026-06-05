import { createRouter, createWebHistory } from 'vue-router';
import api from '../services/api';

const routes = [
    {
        path: '/login',
        name: 'Login',
        component: () => import('../views/Login.vue'),
        meta: { guestOnly: true }
    },
    {
        path: '/register',
        name: 'Register',
        component: () => import('../views/Register.vue'),
        meta: { guestOnly: true }
    },
    {
        path: '/',
        component: () => import('../components/MainLayout.vue'),
        meta: { requiresAuth: true },
        children: [
            {
                path: '',
                name: 'Dashboard',
                component: () => import('../views/Dashboard.vue')
            },
            {
                path: 'employees',
                name: 'Employees',
                component: () => import('../views/Employees.vue')
            },
            {
                path: 'departments',
                name: 'Departments',
                component: () => import('../views/Departments.vue')
            },
            {
                path: 'salaries',
                name: 'Salaries',
                component: () => import('../views/Salaries.vue')
            },
            {
                path: 'reports',
                name: 'Reports',
                component: () => import('../views/Reports.vue')
            }
        ]
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach(async (to, from, next) => {
    try {
        const response = await api.get('?route=check-auth');
        const isAuthenticated = response.data.authenticated;

        if (to.meta.requiresAuth && !isAuthenticated) {
            next('/login');
        } else if (to.meta.guestOnly && isAuthenticated) {
            next('/');
        } else {
            next();
        }
    } catch (error) {
        if (to.meta.requiresAuth) {
            next('/login');
        } else {
            next();
        }
    }
});

export default router;
