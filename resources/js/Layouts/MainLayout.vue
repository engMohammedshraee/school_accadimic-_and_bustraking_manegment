<!-- resources/js/Layouts/MainLayout.vue -->
<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-indigo-50">
    <!-- Sidebar -->
    <aside 
      :class="[
        'fixed top-0 right-0 z-40 w-72 h-screen transition-transform',
        sidebarOpen ? 'translate-x-0' : 'translate-x-full',
        'bg-white/80 backdrop-blur-xl shadow-2xl border-l border-gray-200'
      ]"
    >
      <div class="flex flex-col h-full">
        <!-- Logo -->
        <div class="p-6 border-b border-gray-200">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 flex items-center justify-center">
              <span class="text-white font-bold text-xl">E</span>
            </div>
            <div>
              <h1 class="font-bold text-xl gradient-text">نظام رؤيتي</h1>
              <p class="text-xs text-gray-500">نظام إدارة المدارس</p>
            </div>
          </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-1">
          <router-link
            v-for="item in menuItems"
            :key="item.path"
            :href="item.path"
            class="flex items-center gap-3 px-4 py-3 text-gray-700 rounded-xl hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200 group"
            :class="{ 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg': $page.url === item.path }"
          >
            <el-icon class="text-xl"><component :is="item.icon" /></el-icon>
            <span class="font-medium">{{ item.name }}</span>
          </router-link>
        </nav>

        <!-- User Footer -->
        <div class="p-4 border-t border-gray-200">
          <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50">
            <el-avatar :size="40" class="bg-gradient-to-r from-blue-600 to-indigo-600">
              {{ user?.name?.charAt(0) || 'U' }}
            </el-avatar>
            <div class="flex-1">
              <p class="font-semibold text-gray-800">{{ user?.name }}</p>
              <p class="text-xs text-gray-500">{{ user?.role }}</p>
            </div>
            <el-button text @click="logout">
              <el-icon><SwitchButton /></el-icon>
            </el-button>
          </div>
        </div>
      </div>
    </aside>

    <!-- Mobile Toggle -->
    <button
      @click="sidebarOpen = !sidebarOpen"
      class="fixed top-4 right-4 z-50 p-2 rounded-lg bg-white shadow-lg lg:hidden"
    >
      <el-icon><Menu /></el-icon>
    </button>

    <!-- Main Content -->
    <div :class="['transition-all duration-300', sidebarOpen ? 'lg:mr-72' : '']">
      <!-- Header -->
      <header class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-30">
        <div class="flex justify-between items-center px-6 py-4">
          <div class="flex items-center gap-4">
            <el-breadcrumb separator="/" class="hidden md:block">
              <el-breadcrumb-item :to="{ path: '/' }">الرئيسية</el-breadcrumb-item>
              <el-breadcrumb-item v-if="pageTitle">{{ pageTitle }}</el-breadcrumb-item>
            </el-breadcrumb>
          </div>

          <div class="flex items-center gap-4">
            <!-- Notifications -->
            <el-badge :value="notifications.length" :hidden="!notifications.length">
              <el-button circle @click="showNotifications">
                <el-icon :size="20"><Bell /></el-icon>
              </el-button>
            </el-badge>

            <!-- User Menu -->
            <el-dropdown @command="handleCommand">
              <div class="flex items-center gap-2 cursor-pointer hover:bg-gray-100 rounded-lg px-3 py-2 transition">
                <el-avatar :size="32" class="bg-gradient-to-r from-blue-600 to-indigo-600">
                  {{ user?.name?.charAt(0) || 'U' }}
                </el-avatar>
                <span class="hidden md:inline text-gray-700">{{ user?.name }}</span>
                <el-icon class="hidden md:inline"><ArrowDown /></el-icon>
              </div>
              <template #dropdown>
                <el-dropdown-menu>
                  <el-dropdown-item command="profile">الملف الشخصي</el-dropdown-item>
                  <el-dropdown-item command="settings">الإعدادات</el-dropdown-item>
                  <el-dropdown-item divided command="logout">تسجيل الخروج</el-dropdown-item>
                </el-dropdown-menu>
              </template>
            </el-dropdown>
          </div>
        </div>
      </header>

      <!-- Page Content -->
      <main class="p-6">
        <slot />
      </main>
    </div>

    <!-- Notification Drawer -->
    <el-drawer
      v-model="notificationDrawer"
      title="الإشعارات"
      direction="rtl"
      size="400px"
    >
      <div class="space-y-3">
        <div
          v-for="notif in notifications"
          :key="notif.id"
          class="p-4 rounded-xl bg-gray-50 hover:bg-gray-100 transition cursor-pointer"
          @click="markAsRead(notif.id)"
        >
          <div class="flex gap-3">
            <div class="flex-shrink-0">
              <el-badge :is-dot="!notif.read_at" />
            </div>
            <div>
              <p class="font-medium text-gray-800">{{ notif.data.title }}</p>
              <p class="text-sm text-gray-500 mt-1">{{ notif.data.message }}</p>
              <span class="text-xs text-gray-400 mt-2 block">{{ formatDate(notif.created_at) }}</span>
            </div>
          </div>
        </div>
        <div v-if="!notifications.length" class="text-center py-8">
          <el-empty description="لا توجد إشعارات" />
        </div>
      </div>
    </el-drawer>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import { 
  Bell, ArrowDown, Menu, SwitchButton, 
  School, Document, Medal, User, Setting 
} from '@element-plus/icons-vue';
import { ElMessage } from 'element-plus';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const sidebarOpen = ref(false);
const notificationDrawer = ref(false);
const notifications = ref([]);

const pageTitle = computed(() => {
  const path = page.url;
  if (path.includes('monthly-grades')) return 'الدرجات الشهرية';
  if (path.includes('final-exams')) return 'الامتحانات النهائية';
  if (path.includes('term-results')) return 'النتائج النهائية';
  return '';
});

const menuItems = computed(() => {
  const role = user.value?.role;
  const items = [
    { path: '/dashboard', name: 'لوحة التحكم', icon: School },
  ];
  
  if (role === 'teacher' || role === 'admin') {
    items.push(
      { path: '/monthly-grades', name: 'الدرجات الشهرية', icon: Document },
      { path: '/final-exams', name: 'الامتحانات النهائية', icon: Medal }
    );
  }
  
  if (role === 'admin') {
    items.push({ path: '/term-results', name: 'النتائج النهائية', icon: Medal });
  }
  
  if (role === 'student') {
    items.push({ path: '/term-results/report-card', name: 'بطاقة التقارير', icon: Document });
  }
  
  return items;
});

const showNotifications = () => {
  notificationDrawer.value = true;
};

const markAsRead = (id) => {
  router.post(`/notifications/${id}/read`, {}, {
    onSuccess: () => {
      notifications.value = notifications.value.filter(n => n.id !== id);
    }
  });
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('ar-EG');
};

const handleCommand = (command) => {
  if (command === 'logout') {
    router.post('/logout');
  }
};

const logout = () => {
  router.post('/logout');
};
</script>