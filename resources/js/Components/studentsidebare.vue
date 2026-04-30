<template>
    <!-- student sidebar -->
    <div  dir="rtl" class="sidebar-container side-menu-fixed">
        <!-- شريط التنقل الجانبي -->
        <div class="  h-screen bg-black text-white overflow-y-auto shadow-xl">
            <div class="p-6 ml-3">
                <!-- العلامة التجارية / اللوجو -->
                <div class="flex items-center mb-10">
                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <i class="el-icon-user text-blue-700 text-xl"></i>
                    </div>
                    <h1 class="mr-3 text-xl font-bold text-white">برنامج الشراعي</h1>
                </div>

                <!-- معلومات الطالب -->
                <div class="bg-blue-700/30 rounded-lg p-4 mb-8 border border-blue-600/30">
                    <div class="flex items-center">
                        <el-avatar size="small" src="https://cube.elemecdn.com/3/7c/3ea6beec64369c2642b92c6726f1epng.png"
                            class="ml-3"></el-avatar>
                        <div class="mr-3">
                            <p class="text-sm font-medium">أحمد محمد</p>
                            <p class="text-xs text-blue-200">الصف العاشر - قسم أ</p>
                            <p class="text-xs text-blue-300">رقم الطالب: 2023001</p>
                        </div>
                    </div>
                </div>

                <!-- قائمة التنقل -->
                <nav class="space-y-1">
                    <!-- الصفحة الرئيسية -->
                    <router-link to="/student/dashboard" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-house text-lg"></i>
                            <span class="mr-3">الصفحة الرئيسية</span>
                        </div>
                    </router-link>

                    <!-- عنوان القسم -->
                    <div class="sidebar-title">
                        برنامج الشراعي لإدارة المدارس
                    </div>

                    <!-- الامتحانات - قائمة قابلة للطي -->
                    <div>
                        <button @click="toggleMenu('exams')"
                            class="sidebar-item w-full flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="el-icon-tickets text-lg"></i>
                                <span class="mr-3">الامتحانات</span>
                            </div>
                            <i :class="openMenus.exams ? 'el-icon-arrow-up' : 'el-icon-arrow-down'"
                                class="text-sm transition-transform duration-200"></i>
                        </button>

                        <!-- عناصر القائمة الفرعية -->
                        <transition enter-active-class="transition-all duration-200 ease-out"
                            leave-active-class="transition-all duration-150 ease-in"
                            enter-from-class="transform opacity-0 max-h-0"
                            enter-to-class="transform opacity-100 max-h-48"
                            leave-from-class="transform opacity-100 max-h-48"
                            leave-to-class="transform opacity-0 max-h-0">
                            <div v-show="openMenus.exams" class="space-y-1 mt-1 overflow-hidden">
                                <router-link to="/student/exams/list" class="sidebar-subitem">
                                    الامتحانات القادمة
                                </router-link>
                                <router-link to="/student/exams/previous" class="sidebar-subitem">
                                    الامتحانات السابقة
                                </router-link>
                                <router-link :href="route('students.create')" class="sidebar-subitem">
                                    جدول الامتحانات
                                </router-link>
                                <router-link to="/student/exams/results" class="sidebar-subitem">
                                    نتائج الامتحانات
                                </router-link>
                            </div>
                        </transition>
                    </div>

                    <!-- المواد الدراسية - قائمة قابلة للطي -->
                    <div>
                        <button @click="toggleMenu('subjects')"
                            class="sidebar-item w-full flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="el-icon-notebook-2 text-lg"></i>
                                <span class="mr-3">المواد الدراسية</span>
                            </div>
                            <i :class="openMenus.subjects ? 'el-icon-arrow-up' : 'el-icon-arrow-down'"
                                class="text-sm transition-transform duration-200"></i>
                        </button>

                        <!-- عناصر القائمة الفرعية -->
                        <transition enter-active-class="transition-all duration-200 ease-out"
                            leave-active-class="transition-all duration-150 ease-in"
                            enter-from-class="transform opacity-0 max-h-0"
                            enter-to-class="transform opacity-100 max-h-80"
                            leave-from-class="transform opacity-100 max-h-80"
                            leave-to-class="transform opacity-0 max-h-0">
                            <div v-show="openMenus.subjects" class="space-y-1 mt-1 overflow-hidden">
                                <router-link to="/student/subjects/math" class="sidebar-subitem">
                                    الرياضيات
                                </router-link>
                                <router-link to="/student/subjects/arabic" class="sidebar-subitem">
                                    اللغة العربية
                                </router-link>
                                <router-link to="/student/subjects/english" class="sidebar-subitem">
                                    اللغة الإنجليزية
                                </router-link>
                                <router-link to="/student/subjects/science" class="sidebar-subitem">
                                    العلوم
                                </router-link>
                                <router-link to="/student/subjects/history" class="sidebar-subitem">
                                    التاريخ
                                </router-link>
                            </div>
                        </transition>
                    </div>

                    <!-- دروس اونلاين - قائمة قابلة للطي -->
                    <div>
                        <button @click="toggleMenu('lessons')"
                            class="sidebar-item w-full flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="el-icon-video-play text-lg"></i>
                                <span class="mr-3">دروس أونلاين</span>
                            </div>
                            <i :class="openMenus.lessons ? 'el-icon-arrow-up' : 'el-icon-arrow-down'"
                                class="text-sm transition-transform duration-200"></i>
                        </button>

                        <!-- عناصر القائمة الفرعية -->
                        <transition enter-active-class="transition-all duration-200 ease-out"
                            leave-active-class="transition-all duration-150 ease-in"
                            enter-from-class="transform opacity-0 max-h-0"
                            enter-to-class="transform opacity-100 max-h-40"
                            leave-from-class="transform opacity-100 max-h-40"
                            leave-to-class="transform opacity-0 max-h-0">
                            <div v-show="openMenus.lessons" class="space-y-1 mt-1 overflow-hidden">
                                <router-link to="/student/lessons/live" class="sidebar-subitem">
                                    حصص مباشرة
                                </router-link>
                                <router-link to="/student/lessons/recorded" class="sidebar-subitem">
                                    حصص مسجلة
                                </router-link>
                                <router-link to="/student/lessons/materials" class="sidebar-subitem">
                                    المواد التعليمية
                                </router-link>
                            </div>
                        </transition>
                    </div>

                    <!-- الواجبات والمهام -->
                    <router-link to="/student/assignments" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-document-add text-lg"></i>
                            <span class="mr-3">الواجبات والمهام</span>
                            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full mr-auto">3</span>
                        </div>
                    </router-link>

                    <!-- الحضور والغياب -->
                    <router-link to="/student/attendance" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-check text-lg"></i>
                            <span class="mr-3">الحضور والغياب</span>
                        </div>
                    </router-link>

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
                        <transition enter-active-class="transition-all duration-200 ease-out"
                            leave-active-class="transition-all duration-150 ease-in"
                            enter-from-class="transform opacity-0 max-h-0"
                            enter-to-class="transform opacity-100 max-h-40"
                            leave-from-class="transform opacity-100 max-h-40"
                            leave-to-class="transform opacity-0 max-h-0">
                            <div v-show="openMenus.reports" class="space-y-1 mt-1 overflow-hidden">
                                <router-link to="/student/reports/attendance" class="sidebar-subitem">
                                    تقرير الحضور والغياب
                                </router-link>
                                <router-link to="/student/reports/exams" class="sidebar-subitem">
                                    تقرير الامتحانات
                                </router-link>
                                <router-link to="/student/reports/grades" class="sidebar-subitem">
                                    تقرير الدرجات
                                </router-link>
                            </div>
                        </transition>
                    </div>

                    <!-- الجدول الدراسي -->
                    <router-link to="/student/schedule" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-timer text-lg"></i>
                            <span class="mr-3">الجدول الدراسي</span>
                        </div>
                    </router-link>

                    <!-- الرسائل والإشعارات -->
                    <router-link to="/student/messages" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-message text-lg"></i>
                            <span class="mr-3">الرسائل والإشعارات</span>
                            <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded-full mr-auto">5</span>
                        </div>
                    </router-link>

                    <!-- المكتبة الرقمية -->
                    <router-link to="/student/library" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-reading text-lg"></i>
                            <span class="mr-3">المكتبة الرقمية</span>
                        </div>
                    </router-link>

                    <!-- الملف الشخصي -->
                    <router-link to="/student/profile" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-user-solid text-lg"></i>
                            <span class="mr-3">الملف الشخصي</span>
                        </div>
                    </router-link>
                </nav>

                <!-- إحصائيات سريعة -->
                <div class="mt-12 p-4 bg-red-500 rounded-lg">
                    <p class="text-sm text-center text-blue-200 mb-2">الفصل الدراسي الأول</p>
                    <div class="flex items-center justify-between">
                        <div class="text-center">
                            <p class="text-2xl font-bold">85%</p>
                            <p class="text-xs text-blue-300">الحضور</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold">92%</p>
                            <p class="text-xs text-blue-300">النجاح</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold">15</p>
                            <p class="text-xs text-blue-300">يوم متبقي</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- معلومات إضافية في أسفل الشريط -->
            <div class="border-t border-blue-700 p-4 mt-10">
                <div class="flex items-center">
                    <el-avatar size="small" src="https://cube.elemecdn.com/3/7c/3ea6beec64369c2642b92c6726f1epng.png"
                        class="ml-3"></el-avatar>
                    <div>
                        <p class="text-sm font-medium">أحمد محمد</p>
                        <p class="text-xs text-blue-200">طالب</p>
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
    name: 'StudentSidebar',
    setup() {
        // حالة القوائم المفتوحة
        const openMenus = ref({
            exams: false,
            subjects: false,
            lessons: true,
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
/* تخصيصات CSS - نفس تنسيق المعلم */
.sidebar-container {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.side-menu-fixed {
    position: fixed;
    right: 0;
    top: 60px;
    width: 250px;
    height: calc(100vh - 60px);
    background: #1a1a1a;
    overflow-y: auto;
    transition: width 0.3s;
    z-index: 999;
}

/* عناصر القائمة الرئيسية */
.sidebar-item {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    transition: all 0.2s;
    color: #dbeafe;
}

.sidebar-item:hover {
    color: white;
    background-color: #1d4ed8;
}

/* عناصر القائمة الفرعية */
.sidebar-subitem {
    display: block;
    padding: 0.5rem 2rem;
    border-radius: 0.5rem;
    transition: all 0.2s;
    color: #93c5fd;
    font-size: 0.875rem;
}

.sidebar-subitem:hover {
    color: white;
    background-color: #2563eb;
}

/* عنوان القسم */
.sidebar-title {
    font-size: 0.875rem;
    color: #93c5fd;
    font-weight: 500;
    padding: 0.75rem 1rem;
    margin-top: 1.5rem;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

/* التأكيد على العنصر النشط */
.router-link-active.sidebar-item {
    background-color: #1d4ed8;
    color: white;
    font-weight: 500;
}

.router-link-active.sidebar-subitem {
    background-color: #2563eb;
    color: white;
    font-weight: 500;
}

/* تخصيصات الشريط الجانبي */
.h-screen {
    width: 280px;
    min-width: 280px;
}

/* تخصيصات الـ Dropdown */
.el-dropdown-link {
    display: flex;
    align-items: center;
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

/* تخصيصات البادجات */
.bg-red-500,
.bg-blue-500 {
    font-size: 0.75rem;
    padding: 0.125rem 0.5rem;
}

/* إزالة font-cairo الذي يسبب المشكلة */
/* التأثيرات عند التحويم */
.hover-lift {
    transition: transform 0.2s;
}

.hover-lift:hover {
    transform: translateY(-0.125rem);
}

/* تخصيصات التمرير */
::-webkit-scrollbar {
    width: 6px;
}

::-webkit-scrollbar-track {
    background: #1e3a8a;
}

::-webkit-scrollbar-thumb {
    background: #3b82f6;
    border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
    background: #2563eb;
}
</style>