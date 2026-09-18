import { createRouter, createWebHistory } from 'vue-router'
import {
  Main, PostPage, LoginPage,
  ForgotPasswordPage, RegistrationPage,
  AnalyticsPage, DashboardPage, PostCreatePage
} from '@/pages'
import { DashboardLayout, PostLayout } from '@/layouts'
import { DashboardIcon, AnalyticsIcon, PostsIcon } from "@/components/UI/icons.js";

const routes = [
  { name: 'Забыли пароль', path: '/forgot-password', component: ForgotPasswordPage, meta: { requiresAuth: false } },
  { name: 'Авторизация', path: '/login', component: LoginPage, meta: { requiresAuth: false } },
  { name: 'Добро пожаловать', path: '/', component: Main },
  { name: 'Регистрация', path: '/registration', component: RegistrationPage, meta: { requiresAuth: false } },
  {
    path: '/dashboard',
    component: DashboardLayout,
    meta: { requiresAuth: true },
    children: [
      {
        name: 'Панель управления',
        path: '', // Относительный путь
        component: DashboardPage,
        meta: {
          breadcrumb: 'Главный экран',
          icon: DashboardIcon,
          requiresAuth: true
        }
      },
      {
        path: 'posts', // Относительный путь
        component: PostLayout,
        meta: {
          requiresAuth: true,
          icon: PostsIcon
        },
        children: [
          {
            name: 'Список постов',
            path: '', // Относительный путь - будет /dashboard/posts
            component: PostPage,
            meta: {
              breadcrumb: 'Список постов',
              requiresAuth: true
            }
          },
          {
            name: 'Создание поста',
            path: 'create', // Относительный путь - будет /dashboard/posts/create
            component: PostCreatePage,
            meta: {
              breadcrumb: 'Создание поста',
              requiresAuth: true
            }
          },
        ]
      },
      {
        name: 'Аналитика',
        path: 'analytics', // Относительный путь
        component: AnalyticsPage,
        meta: {
          breadcrumb: 'Аналитика',
          icon: AnalyticsIcon,
          requiresAuth: true
        }
      }
    ]
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})

export default router
