<template>
    <!-- parent sidebar -->
    <div dir="rtl" class="sidebar-container side-menu-fixed">
        <!-- شريط التنقل الجانبي -->
        <div class="h-screen bg-black text-white overflow-y-auto shadow-xl">
            <div class="">
                <!-- العلامة التجارية / اللوجو -->
                <!-- <div class="flex items-center mb-10">
                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <i class="el-icon-user-solid  text-xl"></i>
                    </div>
                    <h1 class="mr-3 text-xl font-bold text-white">برنامج الشراعي</h1>
                </div> -->

                <!-- معلومات ولي الأمر -->
                <!-- <div class=" rounded-lg p-4 mb-8 border border-green-600/30">
                    <div class="flex items-center">
                        <el-avatar size="small" src="https://cube.elemecdn.com/0/88/03b0d39583f48206768a7534e55bcpng.png"
                            class="ml-3"></el-avatar>
                        <div class="mr-3">
                            <p class="text-sm font-medium">محمد أحمد</p>
                            <p class="text-xs text-green-200">ولي أمر</p>
                            <p class="text-xs text-green-300">رقم ولي الأمر: 2023001</p>
                        </div>
                    </div>
                </div> -->

                <!-- قائمة التنقل -->
                <nav class="space-y-1">
                    <!-- الصفحة الرئيسية -->
                    <router-link to="/parent/dashboard" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-house text-lg"></i>
                            <span class="mr-3">الرئيسية</span>
                        </div>
                    </router-link>

                    <!-- عنوان القسم -->
                    <div class="sidebar-title">
                        برنامج الشراعي لإدارة المدارس
                    </div>

                    <!-- الأبناء - قائمة قابلة للطي -->
                    <div>
                        <button @click="toggleMenu('children')"
                            class="sidebar-item w-full flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="el-icon-user text-lg"></i>
                                <span class="mr-3">الأبناء</span>
                            </div>
                            <i :class="openMenus.children ? 'el-icon-arrow-up' : 'el-icon-arrow-down'"
                                class="text-sm transition-transform duration-200"></i>
                        </button>

                        <!-- عناصر القائمة الفرعية -->
                        <transition enter-active-class="transition-all duration-200 ease-out"
                            leave-active-class="transition-all duration-150 ease-in"
                            enter-from-class="transform opacity-0 max-h-0"
                            enter-to-class="transform opacity-100 max-h-64"
                            leave-from-class="transform opacity-100 max-h-64"
                            leave-to-class="transform opacity-0 max-h-0">
                            <div v-show="openMenus.children" class="space-y-1 mt-1 overflow-hidden">
                                <router-link to="/parent/children/ahmed" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-user mr-2 text-sm"></i>
                                        أحمد محمد - الصف العاشر
                                    </div>
                                </router-link>
                                <router-link to="/parent/children/sara" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-user mr-2 text-sm"></i>
                                        سارة محمد - الصف التاسع
                                    </div>
                                </router-link>
                                <router-link to="/parent/children/ali" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-user mr-2 text-sm"></i>
                                        علي محمد - الصف الثامن
                                    </div>
                                </router-link>
                                <router-link to="/parent/children/all" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-collection mr-2 text-sm"></i>
                                        جميع الأبناء
                                    </div>
                                </router-link>
                            </div>
                        </transition>
                    </div>

                    <!-- الحضور والغياب - قائمة قابلة للطي -->
                    <div>
                        <button @click="toggleMenu('attendance')"
                            class="sidebar-item w-full flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="el-icon-check text-lg"></i>
                                <span class="mr-3">الحضور والغياب</span>
                            </div>
                            <i :class="openMenus.attendance ? 'el-icon-arrow-up' : 'el-icon-arrow-down'"
                                class="text-sm transition-transform duration-200"></i>
                        </button>

                        <!-- عناصر القائمة الفرعية -->
                        <transition enter-active-class="transition-all duration-200 ease-out"
                            leave-active-class="transition-all duration-150 ease-in"
                            enter-from-class="transform opacity-0 max-h-0"
                            enter-to-class="transform opacity-100 max-h-64"
                            leave-from-class="transform opacity-100 max-h-64"
                            leave-to-class="transform opacity-0 max-h-0">
                            <div v-show="openMenus.attendance" class="space-y-1 mt-1 overflow-hidden">
                                <a :href="route('mychildren.create')" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-date mr-2 text-sm"></i>
                                        تقرير الحضور اليومي
                                    </div>
                                </a>
                                <router-link to="/parent/attendance/monthly" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-calendar mr-2 text-sm"></i>
                                        تقرير الحضور الشهري
                                    </div>
                                </router-link>
                                <router-link to="/parent/attendance/semester" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-timer mr-2 text-sm"></i>
                                        تقرير الحضور الفصلي
                                    </div>
                                </router-link>
                                <router-link to="/parent/attendance/absence" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-warning mr-2 text-sm"></i>
                                        حالات الغياب
                                    </div>
                                </router-link>
                            </div>
                        </transition>
                    </div>

                    <!-- النتائج والتقارير - قائمة قابلة للطي -->
                    <div>
                        <button @click="toggleMenu('results')"
                            class="sidebar-item w-full flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="el-icon-document-checked text-lg"></i>
                                <span class="mr-3">النتائج والتقارير</span>
                            </div>
                            <i :class="openMenus.results ? 'el-icon-arrow-up' : 'el-icon-arrow-down'"
                                class="text-sm transition-transform duration-200"></i>
                        </button>

                        <!-- عناصر القائمة الفرعية -->
                        <transition enter-active-class="transition-all duration-200 ease-out"
                            leave-active-class="transition-all duration-150 ease-in"
                            enter-from-class="transform opacity-0 max-h-0"
                            enter-to-class="transform opacity-100 max-h-80"
                            leave-from-class="transform opacity-100 max-h-80"
                            leave-to-class="transform opacity-0 max-h-0">
                            <div v-show="openMenus.results" class="space-y-1 mt-1 overflow-hidden">
                                <router-link to="/parent/results/exams" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-tickets mr-2 text-sm"></i>
                                        نتائج الامتحانات
                                    </div>
                                </router-link>
                                <router-link to="/parent/results/quizzes" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-edit mr-2 text-sm"></i>
                                        نتائج الاختبارات القصيرة
                                    </div>
                                </router-link>
                                <router-link to="/parent/results/semester1" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-data-analysis mr-2 text-sm"></i>
                                        التقرير الفصلي الأول
                                    </div>
                                </router-link>
                                <router-link to="/parent/results/semester2" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-data-analysis mr-2 text-sm"></i>
                                        التقرير الفصلي الثاني
                                    </div>
                                </router-link>
                                <router-link to="/parent/results/annual" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-data-line mr-2 text-sm"></i>
                                        التقرير السنوي
                                    </div>
                                </router-link>
                                <router-link to="/parent/results/comparison" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-trend-charts mr-2 text-sm"></i>
                                        مقارنة النتائج
                                    </div>
                                </router-link>
                            </div>
                        </transition>
                    </div>

                    <!-- الأمور المالية - قائمة قابلة للطي -->
                    <div>
                        <button @click="toggleMenu('financial')"
                            class="sidebar-item w-full flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="el-icon-money text-lg"></i>
                                <span class="mr-3">الأمور المالية</span>
                            </div>
                            <i :class="openMenus.financial ? 'el-icon-arrow-up' : 'el-icon-arrow-down'"
                                class="text-sm transition-transform duration-200"></i>
                        </button>

                        <!-- عناصر القائمة الفرعية -->
                        <transition enter-active-class="transition-all duration-200 ease-out"
                            leave-active-class="transition-all duration-150 ease-in"
                            enter-from-class="transform opacity-0 max-h-0"
                            enter-to-class="transform opacity-100 max-h-64"
                            leave-from-class="transform opacity-100 max-h-64"
                            leave-to-class="transform opacity-0 max-h-0">
                            <div v-show="openMenus.financial" class="space-y-1 mt-1 overflow-hidden">
                                <router-link to="/parent/financial/invoices" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-document mr-2 text-sm"></i>
                                        الفواتير والرسوم
                                    </div>
                                </router-link>
                                <router-link to="/parent/financial/payments" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-success mr-2 text-sm"></i>
                                        سجل المدفوعات
                                    </div>
                                </router-link>
                                <router-link to="/parent/financial/pending" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-warning-outline mr-2 text-sm"></i>
                                        المدفوعات المعلقة
                                        <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded-full mr-auto">2</span>
                                    </div>
                                </router-link>
                                <router-link to="/parent/financial/statements" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-document-copy mr-2 text-sm"></i>
                                        كشف الحساب
                                    </div>
                                </router-link>
                            </div>
                        </transition>
                    </div>

                    <!-- الجدول الدراسي -->
                    <router-link to="/parent/schedule" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-timer text-lg"></i>
                            <span class="mr-3">الجدول الدراسي</span>
                        </div>
                    </router-link>

                    <!-- الواجبات والمهام -->
                    <router-link to="/parent/assignments" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-document-add text-lg"></i>
                            <span class="mr-3">الواجبات والمهام</span>
                            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full mr-auto">4</span>
                        </div>
                    </router-link>

                    <!-- التواصل مع المدرسة -->
                    <div>
                        <button @click="toggleMenu('communication')"
                            class="sidebar-item w-full flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="el-icon-chat-line-square text-lg"></i>
                                <span class="mr-3">التواصل مع المدرسة</span>
                            </div>
                            <i :class="openMenus.communication ? 'el-icon-arrow-up' : 'el-icon-arrow-down'"
                                class="text-sm transition-transform duration-200"></i>
                        </button>

                        <!-- عناصر القائمة الفرعية -->
                        <transition enter-active-class="transition-all duration-200 ease-out"
                            leave-active-class="transition-all duration-150 ease-in"
                            enter-from-class="transform opacity-0 max-h-0"
                            enter-to-class="transform opacity-100 max-h-48"
                            leave-from-class="transform opacity-100 max-h-48"
                            leave-to-class="transform opacity-0 max-h-0">
                            <div v-show="openMenus.communication" class="space-y-1 mt-1 overflow-hidden">
                                <router-link to="/parent/communication/teachers" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-user mr-2 text-sm"></i>
                                        التواصل مع المعلمين
                                    </div>
                                </router-link>
                                <router-link to="/parent/communication/administration" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-office-building mr-2 text-sm"></i>
                                        التواصل مع الإدارة
                                    </div>
                                </router-link>
                                <router-link to="/parent/communication/messages" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-message mr-2 text-sm"></i>
                                        الرسائل
                                        <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded-full mr-auto">3</span>
                                    </div>
                                </router-link>
                                <router-link to="/parent/communication/notifications" class="sidebar-subitem">
                                    <div class="flex items-center">
                                        <i class="el-icon-bell mr-2 text-sm"></i>
                                        الإشعارات
                                    </div>
                                </router-link>
                            </div>
                        </transition>
                    </div>

                    <!-- الأنشطة والفعاليات -->
                    <router-link to="/parent/activities" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-video-play text-lg"></i>
                            <span class="mr-3">الأنشطة والفعاليات</span>
                        </div>
                    </router-link>

                    <!-- المواعيد المهمة -->
                    <router-link to="/parent/important-dates" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-date text-lg"></i>
                            <span class="mr-3">المواعيد المهمة</span>
                        </div>
                    </router-link>

                    <!-- الملف الشخصي -->
                    <router-link to="/parent/profile" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-user-solid text-lg"></i>
                            <span class="mr-3">الملف الشخصي</span>
                        </div>
                    </router-link>

                    <!-- الإعدادات -->
                    <router-link to="/parent/settings" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-setting text-lg"></i>
                            <span class="mr-3">الإعدادات</span>
                        </div>
                    </router-link>
                </nav>

                <!-- إحصائيات سريعة -->
                <div class="mt-12 p-4 bg-green-700/20 rounded-lg">
                    <p class="text-sm text-center text-green-200 mb-2">ملخص عام</p>
                    <div class="flex items-center justify-between">
                        <div class="text-center">
                            <p class="text-2xl font-bold">95%</p>
                            <p class="text-xs text-green-300">متوسط الحضور</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold">88%</p>
                            <p class="text-xs text-green-300">متوسط النجاح</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold">2</p>
                            <p class="text-xs text-green-300">واجبات جديدة</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- معلومات إضافية في أسفل الشريط -->
            <div class="border-t border-green-700 p-4 mt-10">
                <div class="flex items-center">
                    <el-avatar size="small" src="https://cube.elemecdn.com/0/88/03b0d39583f48206768a7534e55bcpng.png"
                        class="ml-3"></el-avatar>
                    <div>
                        <p class="text-sm font-medium">محمد أحمد</p>
                        <p class="text-xs text-green-200">ولي أمر</p>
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
    name: 'ParentSidebar',
    setup() {
        // حالة القوائم المفتوحة
        const openMenus = ref({
            children: true,
            attendance: false,
            results: false,
            financial: true,
            communication: false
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
/* تخصيصات CSS - نفس تنسيق الطالب */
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
}

.sidebar-item:hover {
    color: white;
    background-color: #059669;
}

/* عناصر القائمة الفرعية */
.sidebar-subitem {
    display: block;
    padding: 0.5rem 2rem;
    border-radius: 0.5rem;
    transition: all 0.2s;
    font-size: 0.875rem;
}

.sidebar-subitem:hover {
    color: white;
    background-color: #10b981;
}

/* عنوان القسم */
.sidebar-title {
    font-size: 0.875rem;
    color: #a7f3d0;
    font-weight: 500;
    padding: 0.75rem 1rem;
    margin-top: 1.5rem;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

/* التأكيد على العنصر النشط */
.router-link-active.sidebar-item {
    color: white;
    font-weight: 500;
}

.router-link-active.sidebar-subitem {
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
.bg-blue-500,
.bg-yellow-500 {
    font-size: 0.75rem;
    padding: 0.125rem 0.5rem;
}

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
    background: #064e3b;
}

::-webkit-scrollbar-thumb {
    background: #10b981;
    border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
    background: #059669;
}
</style>