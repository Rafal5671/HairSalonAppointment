import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "@/stores/auth";

const routes = [
  { path: "/", component: () => import("@/views/HomeView.vue") },
  { path: "/login", component: () => import("@/views/LoginView.vue") },
  { path: "/register", component: () => import("@/views/RegisterView.vue") },
  {
    path: "/book",
    component: () => import("@/views/BookingView.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/my-bookings",
    component: () => import("@/views/MyBookingsView.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/admin",
    component: () => import("@/views/admin/AdminLayout.vue"),
    meta: { requiresAuth: true, requiresAdmin: true },
    children: [
      { path: "", component: () => import("@/views/admin/DashboardView.vue") },
      {
        path: "bookings",
        component: () => import("@/views/admin/BookingsView.vue"),
      },
      {
        path: "services",
        component: () => import("@/views/admin/ServicesView.vue"),
      },
      { path: "staff", component: () => import("@/views/admin/StaffView.vue") },
      { path: "users", component: () => import("@/views/admin/UsersView.vue") },
    ],
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to) => {
  const auth = useAuthStore();
  if (to.meta.requiresAuth && !auth.isLoggedIn) return "/login";
  if (to.meta.requiresAdmin && !auth.isAdmin) return "/";
});

export default router;
