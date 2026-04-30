<template>
    <!-- teacher side bare-->
    <div class="sidebar-container side-menu-fixed">
        <!-- شريط التنقل الجانبي -->
        <div class="h-screen bg-gradient-to-b from-blue-900 to-blue-800 text-white overflow-y-auto shadow-xl">
            <div class="p-6">
                <!-- العلامة التجارية / اللوجو -->
                <div class="flex items-center mb-10">
                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <i class="el-icon-school text-blue-700 text-xl"></i>
                    </div>
                    <h1 class="mr-3 text-xl font-bold text-white">برنامج الشراعي</h1>
                </div>

                <!-- قائمة التنقل -->
                <nav class="space-y-1">
                    <!-- الصفحة الرئيسية -->
                    <a :href="route('teacher_dashboard.index')" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-house text-lg"></i>
                            <span class="mr-3">الصفحة الرئيسية</span>
                        </div>
                    </a>
                      <a :href="route('library.index')" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-house text-lg"></i>
                            <span class="mr-3">المكتبة</span>
                        </div>
                    </a>
                      <a :href="route('teacher_dashboard.index')" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-house text-lg"></i>
                            <span class="mr-3">الصفحة الرئيسية</span>
                        </div>
                    </a>

               

                    <!-- الاقسام -->
                    <!-- <router-link to="/sections" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-office-building text-lg"></i>
                            <span class="mr-3">الأقسام</span>
                        </div>
                    </router-link> -->

                    <!-- الطلاب -->
                    <!-- <router-link to="/students" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-user text-lg"></i>
                            <span class="mr-3">الطلاب</span>
                        </div>
                    </router-link> -->

                    <!-- الاختبارات - قائمة قابلة للطي -->
                    <div>
                        <!-- <button @click="toggleMenu('exams')"
                            class="sidebar-item w-full flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="el-icon-tickets text-lg"></i>
                                <span class="mr-3">الاختبارات</span>
                            </div>
                            <i :class="openMenus.exams ? 'el-icon-arrow-up' : 'el-icon-arrow-down'"
                                class="text-sm transition-transform duration-200"></i>
                        </button> -->

                        <!-- عناصر القائمة الفرعية -->
                        <!-- <transition enter-active-class="transition-all duration-200 ease-out"
                            leave-active-class="transition-all duration-150 ease-in"
                            enter-from-class="transform opacity-0 max-h-0"
                            enter-to-class="transform opacity-100 max-h-40"
                            leave-from-class="transform opacity-100 max-h-40"
                            leave-to-class="transform opacity-0 max-h-0">
                            <div v-show="openMenus.exams" class="space-y-1 mt-1 overflow-hidden">
                                <router-link to="/exams/list" class="sidebar-subitem">
                                    قائمة الاختبارات
                                </router-link>
                                <router-link to="/exams/questions" class="sidebar-subitem">
                                    قائمة الأسئلة
                                </router-link>
                            </div>
                        </transition> -->
                    </div>

                    <!-- دروس اونلاين - قائمة قابلة للطي -->
                    <div>
                        <!-- <button @click="toggleMenu('online')"
                            class="sidebar-item w-full flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="el-icon-video-play text-lg"></i>
                                <span class="mr-3">دروس أونلاين</span>
                            </div>
                            <i :class="openMenus.online ? 'el-icon-arrow-up' : 'el-icon-arrow-down'"
                                class="text-sm transition-transform duration-200"></i>
                        </button> -->

                        <!-- عناصر القائمة الفرعية -->
                        <!-- <transition enter-active-class="transition-all duration-200 ease-out"
                            leave-active-class="transition-all duration-150 ease-in"
                            enter-from-class="transform opacity-0 max-h-0"
                            enter-to-class="transform opacity-100 max-h-32"
                            leave-from-class="transform opacity-100 max-h-32"
                            leave-to-class="transform opacity-0 max-h-0">
                            <div v-show="openMenus.online" class="space-y-1 mt-1 overflow-hidden">
                                <router-link to="/online-classes/zoom" class="sidebar-subitem">
                                    حصص أونلاين مع زوم
                                </router-link>
                            </div>
                        </transition> -->
                    </div>

                    <!-- التقارير - قائمة قابلة للطي -->
                    <div>
                        <button @click="toggleMenu('reports')"
                            class="sidebar-item w-full flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="el-icon-document text-lg"></i>
                                <span class="mr-3">التقارير</span>
                            </div>
                            <i :class="openMenus.reports ? 'el-icon-arrow-up' : 'el-icon-arrow-down'"
                                class="text-sm transition-transform duration-200"></i>
                        </button>

                        <!-- عناصر القائمة الفرعية -->
                        <!-- <transition enter-active-class="transition-all duration-200 ease-out"
                            leave-active-class="transition-all duration-150 ease-in"
                            enter-from-class="transform opacity-0 max-h-0"
                            enter-to-class="transform opacity-100 max-h-32"
                            leave-from-class="transform opacity-100 max-h-32"
                            leave-to-class="transform opacity-0 max-h-0">
                            <div v-show="openMenus.reports" class="space-y-1 mt-1 overflow-hidden">
                                <router-link to="/reports/attendance" class="sidebar-subitem">
                                    تقرير الحضور والغياب
                                </router-link>
                                <router-link to="/reports/exams" class="sidebar-subitem">
                                    تقرير الامتحانات
                                </router-link>
                            </div>
                        </transition> -->
                    </div>

                    <!-- الملف الشخصي -->
                    <!-- <router-link to="/profile" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-user-solid text-lg"></i>
                            <span class="mr-3">الملف الشخصي</span>
                        </div>
                    </router-link> -->
                </nav>
            </div>

            <!-- معلومات المستخدم في أسفل الشريط -->
            <div class="border-t border-blue-700 p-4 mt-10">
                <div class="flex items-center">
                    <el-avatar size="small" src="https://cube.elemecdn.com/0/88/03b0d39583f48206768a7534e55bcpng.png"
                        class="ml-3"></el-avatar>
                    <div>
                        <p class="text-sm font-medium">اسم المستخدم</p>
                        <p class="text-xs text-blue-200">مدير النظام</p>
                    </div>
                    <el-dropdown trigger="click" class="mr-auto" @command="handleCommand">
                        <span class="el-dropdown-link cursor-pointer">
                            <i class="el-icon-more text-lg"></i>
                        </span>
                        <template #dropdown>
                            <el-dropdown-menu>
                                <el-dropdown-item command="settings">
                                    <i class="el-icon-setting mr-2"></i>
                                    الإعدادات
                                </el-dropdown-item>
                                <el-dropdown-item command="logout" divided>
                                    <i class="el-icon-switch-button mr-2"></i>
                                    تسجيل الخروج
                                </el-dropdown-item>
                            </el-dropdown-menu>
                        </template>
                    </el-dropdown>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref } from 'vue'

export default {
    name: 'SidebarMenu',
    setup() {
        // حالة القوائم المفتوحة
        const openMenus = ref({
            exams: false,
            online: true,
            reports: false
        })

        // تبديل فتح/إغلاق القائمة
        const toggleMenu = (menu) => {
            openMenus.value[menu] = !openMenus.value[menu]
        }

        // معالجة أوامر القائمة المنسدلة
        const handleCommand = (command) => {
            if (command === 'logout') {
                console.log('تسجيل الخروج')
                // إضافة منطق تسجيل الخروج هنا
            } else if (command === 'settings') {
                console.log('فتح الإعدادات')
                // إضافة منطق فتح الإعدادات هنا
            }
        }

        return {
            openMenus,
            toggleMenu,
            handleCommand
        }
    }
}
</script>

<style scoped>
/* تخصيصات CSS */
.sidebar-container {
    font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.side-menu-fixed {
    position: fixed;
    right: 0;
    top: 60px;
    width: 250px;
    height: calc(100vh - 60px);
    background: #1a1a1a;
    /* ✅ خلفية سوداء */
    overflow-y: auto;
    transition: width 0.3s;
    z-index: 999;
}

/* عناصر القائمة الرئيسية */
.sidebar-item {
    @apply flex items-center px-4 py-3 rounded-lg transition-all duration-200 text-blue-100 hover:text-white hover:bg-blue-700;
}

/* عناصر القائمة الفرعية */
.sidebar-subitem {
    @apply block py-2 px-8 rounded-lg transition-all duration-200 text-blue-200 hover:text-white hover:bg-blue-600 text-sm;
}

/* عنوان القسم */
.sidebar-title {
    @apply text-sm text-blue-300 font-medium px-4 py-3 mt-6 mb-2 uppercase tracking-wider;
}

/* التأكيد على العنصر النشط */
.router-link-active.sidebar-item {
    @apply bg-blue-700 text-white font-medium;
}

.router-link-active.sidebar-subitem {
    @apply bg-blue-600 text-white font-medium;
}

/* تخصيصات الشريط الجانبي */
.h-screen {
    width: 280px;
    min-width: 280px;
}

/* تخصيصات الـ Dropdown */
.el-dropdown-link {
    @apply flex items-center;
}

/* تخصيصات العناصر العربية */
[dir="rtl"] .el-dropdown-menu__item {
    text-align: right;
    flex-direction: row-reverse;
}

[dir="rtl"] .el-icon {
    margin-right: 0;
    margin-left: 8px;
}

/* التأثيرات عند التحويم */
.hover-lift {
    @apply transition-transform duration-200;
}

.hover-lift:hover {
    @apply transform -translate-y-0.5;
}
</style>