import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "@/stores/auth";
import type { UserRole } from "@/types/models";

declare module "vue-router" {
  interface RouteMeta {
    requiresAuth?: boolean;
    guestOnly?: boolean;
    roles?: UserRole[];
  }
}

const LoginView = () => import("@/views/LoginView.vue");
const AppLayout = () => import("@/layouts/AppLayout.vue");
const DashboardView = () => import("@/views/DashboardView.vue");
const ProjectsView = () => import("@/views/ProjectsView.vue");
const ProjectDetailView = () => import("@/views/ProjectDetailView.vue");

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: "/login",
      name: "login",
      component: LoginView,
      meta: { guestOnly: true },
    },
    {
      path: "/",
      component: AppLayout,
      meta: { requiresAuth: true },
      children: [
        { path: "", name: "dashboard", component: DashboardView },
        { path: "projects", name: "projects", component: ProjectsView },
        {
          path: "projects/:id",
          name: "project-detail",
          component: ProjectDetailView,
          props: (route) => ({ id: Number(route.params.id) }),
        },
      ],
    },
    { path: "/:pathMatch(.*)*", redirect: "/" },
  ],
});

router.beforeEach(async (to) => {
  const auth = useAuthStore();

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return { name: "login", query: { redirect: to.fullPath } };
  }

  if (auth.isAuthenticated && auth.user === null) {
    try {
      await auth.fetchUser();
    } catch {
      auth.clear();
      return { name: "login" };
    }
  }

  if (to.meta.guestOnly && auth.isAuthenticated) {
    return { name: "dashboard" };
  }

  if (
    to.meta.roles &&
    auth.user &&
    !to.meta.roles.includes(auth.user.role.value)
  ) {
    return { name: "dashboard" };
  }
});

export default router;
