<script setup>
import { ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import {
    House,
    Document,
    User,
    School,
    Reading,
    Calendar,
    Money,
    DataAnalysis,
    Notebook,
    DocumentCopy,
    TrendCharts,
    Message,
    Files,
    Setting,
    Van,
    Avatar,
    Collection,
    Tickets,
    Timer,
    Coin
} from '@element-plus/icons-vue'
// import { route } from 'vendor/tightenco/ziggy/src/js'
// import { route } from 'vendor/tightenco/ziggy/src/js'

const props = defineProps({
    collapsed: {
        type: Boolean,
        default: false
    },
    grades: {
        type: [Array, Object],
        default: () => []
    }
})

const activeMenu = ref('dashboard')
const selectedGrade = ref('')

// Handle Grade Change
const handleGradeChange = (gradeId) => {
    if (gradeId) {
        router.get(route('student.grade', gradeId))
    }
}

// Menu Items - الروابط الحقيقية من السايد بار القديم
const menuItems = [
    {
        title: 'الصفحة الرئيسية',
        icon: House,
        key: 'dashboard',
        route: 'dashboard'  // ✅ من القديم
    },
    {
        title: 'المراحل الدراسية',
        icon: School,
        key: 'grades',
        route: 'stages.index'  // ✅ من القديم
    },
    {
        title: 'الفصول الدراسية',
        icon: Reading,
        key: 'classrooms',
        route: 'grades.index'
        // ❌ غير موجود في القديم
    },
    {
        title: 'الأقسام',
        icon: Collection,
        key: 'sections',
        route: 'sections.index'  // ✅ من القديم
    },
    {
        title: 'المواد الدراسية',
        icon: Notebook,
        key: 'subjects',
        route: 'subjects.index'  // ✅ من القديم (نفس المراحل)
    },
    {
        title: 'الطلاب',
        icon: User,
        key: 'students',
        children: [
            {
                title: 'تسجيل طالب',
                key: 'students-create',
                route: 'students.create'  // ✅ من القديم
            },
            {
                title: 'عرض الطلاب',
                key: 'students-list',
                hasGradeSelector: true  // ✅ من القديم (selector)
            },
            {
                title: 'ترقية الطلاب',
                key: 'students-transfer',
                route: 'promotions.create'
            },
            {
                title: 'ادارة الترقيات',
                key: 'students-manegment',
                route: 'promotions.index'
            },
            {
                title: 'الخريجون',
                key: 'students-graduate',
                route: 'graduated.create',  // ✅ من القديم

            },
            {
                title: 'الخريجون ادارة ',
                key: 'students-graduatemanegment',
                route: 'graduated.index',  // ✅ من القديم

            }
        ]
    },
    {
        title: 'إدارة المواصلات',
        icon: Van,
        key: 'buses',
        children: [
            {
                title: 'إضافة باص',
                key: 'buses-create',
                route: 'buses.create'  // ✅ من القديم
            },
            {
                title: 'عرض الباصات',
                key: 'buses-list',
                route: 'buses.index'  // ✅ من القديم
            },
            {
                title: 'نقاط الوصول',
                key: 'bus-points'
                // ❌ غير موجود في القديم
            }
        ]
    },
    {
        title: 'إدارة المستخدمين',
        icon: Avatar,
        key: 'users',
        children: [
            {
                title: ' اولياء الامور',
                key: 'parent-create',
                route: 'parents.index'
            },
            {
                title: 'المعلمين',
                key: 'teachers-list',
                route: 'teachers.index'  // ✅ من القديم
            },
            {
                title: 'المشرفين',
                key: 'supervisors'
                // ❌ غير موجود في القديم
            },
            {
                title: 'رواد الفصول',
                key: 'section-admins',
                route: 'section.admins'  // ✅ من القديم
            },
            {
                title: 'مشرفين الباصات',
                key: 'bus-admins',
                route: 'bus.admins'  // ✅ من القديم
            }
        ]
    },
    {
        title: 'أولياء الأمور',
        icon: User,
        key: 'parents',
        children: [
            {
                title: 'قائمة أولياء الأمور',
                key: 'parents-list',
                route:'parents.index'
                // ❌ غير موجود في القديم
            },
            {
                title: 'إضافة ولي أمر',
                key: 'parents-add',
                route:'parents.create'
                // ❌ غير موجود في القديم
            }
        ]
    },
    {
        title: 'الحضور والغياب',
        icon: Calendar,
        key: 'attendances',
        children: [
            {
                title: 'حضور الطلاب',
                key: 'student-attendance',
                route: 'attendance.index'

            },
            {
                title: 'حضور المعلمين',
                key: 'teacher-attendance'
                // ❌ غير موجود في القديم
            }
        ]
    },
    {
        title: 'الامتحانات',
        icon: Tickets,
        key: 'quizzes',
        children: [
            {
                title: 'قائمة الامتحانات',
                key: 'quizzes-list'
                // ❌ غير موجود في القديم
            },
            {
                title: 'إضافة امتحان',
                key: 'quizzes-add'
                // ❌ غير موجود في القديم
            },
            {
                title: 'الدرجات',
                key: 'monthlymarks',
                // route:'monthlymarks.index'
                // ❌ غير موجود في القديم
            }
        ]
    },
    {
        title: 'الدرجات',
        icon: TrendCharts,
        key: 'grades-marks',
        children: [
            {
                title: 'الامتحانات',
                key: 'exams-list'
                // ❌ غير موجود في القديم
            },
            {
                title: 'ادخال الدرجات',
                key: 'grades-marks-list',
                route:'subjects.index'
                // ❌ غير موجود في القديم
            },
            {
                title: 'تعديل الدرجات',
                key: 'grades-edit'
                // ❌ غير موجود في القديم
            },
            {
                title: 'كشف الدرجات',
                 key: 'monthlymarks',
                route:'monthlymarks.index'
                // ❌ غير موجود في القديم
            }
        ]
    },
    {
        title: 'المكتبة',
        icon: Files,
        key: 'library',
        children: [
            {
                title: 'الكتب',
                key: 'books',
                route: 'library.index' 
                // ❌ غير موجود في القديم
            },
            {
                title: 'الإعارات',
                key: 'loans'
                // ❌ غير موجود في القديم
            }
        ]
    },
    {
        title: 'إدارة الحساب',
        icon: User,
        key: 'account'
        // ❌ غير موجود في القديم
    },
    {
        title: 'إدارة المالية',
        icon: Coin,
        key: 'finance',
        children: [
            {
                title: 'الرسوم الدراسية',
                key: 'fees',
                route: 'fees.index'  // ✅ من القديم
                // ❌ غير موجود في القديم
            },
            {
                title: 'الفواتير المقطوعة',
                key: 'invoices',
                route: 'Fees_Invoices.index'
                // ❌ غير موجود في القديم
            },
            {
                title: 'الايرادات المستلمة',
                key: 'receipt_fees',
                route: 'receipt_fees.index'
                // ❌ غير موجود في القديم
            },
            {
                title: 'الرسوم المستبعدة',
                key: 'processing_fees',
                route: 'processing_fees.index'
                // ❌ غير موجود في القديم
            },
            {
                title: ' سندات الصرف',
                key: 'expenses',
                route: 'expenses.index'
                // ❌ غير موجود في القديم
            }
        ]
    },
    {
        title: 'الإدارة الأكاديمية',
        icon: Timer,
        key: 'academic',
        children: [
            {
                title: 'إدارة الجداول الزمنية',
                key: 'schedules'
                // ❌ غير موجود في القديم
            }
        ]
    },
    {
        title: 'الفصول الافتراضية',
        icon: Message,
        key: 'online-classes'
        // ❌ غير موجود في القديم
    },
    {
        title: 'التقارير',
        icon: DataAnalysis,
        key: 'reports',
        children: [
            {
                title: 'تقرير الطلاب',
                key: 'student-reports'
                // ❌ غير موجود في القديم
            },
            {
                title: 'تقرير الحضور',
                key: 'attendance-reports',
                route: 'attendance.index'
                // ❌ غير موجود في القديم
            },
            {
                title: 'تقرير المالية',
                key: 'financial-reports'
                // ❌ غير موجود في القديم
            },
            {
                title: 'تقرير الامتحانات',
                key: 'exam-reports'
                // ❌ غير موجود في القديم
            }
        ]
    },
    {
        title: 'الإعدادات',
        icon: Setting,
        key: 'settings',
        children: [
            {
                title: 'إعدادات المدرسة',
                key: 'school-settings',
                route: 'settings.index'
                // ❌ غير موجود في القديم
            },
            {
                title: 'السنة الدراسية',
                key: 'academic-year'
                // ❌ غير موجود في القديم
            },
            {
                title: 'الصلاحيات',
                key: 'permissions'
                // ❌ غير موجود في القديم
            }
        ]
    }
]

// Handle menu click
const handleMenuClick = (item) => {
    activeMenu.value = item.key

    // إذا كان له route، استخدم Inertia
    if (item.route) {
        router.get(route(item.route))
    }
    // وإلا لا تفعل شيء (مثل #)
}
</script>

<template>
    <aside class="right-0">
        <div class="side-menu-fixed" :class="{ 'collapsed': collapsed }">
            <el-menu :default-active="activeMenu" class="sidebar-menu right-0" :collapse="collapsed">
                <template v-for="item in menuItems" :key="item.key">
                    <!-- Menu Item with Children (SubMenu) -->
                    <el-sub-menu v-if="item.children" :index="item.key">
                        <template #title>
                            <el-icon>
                                <component :is="item.icon" />
                            </el-icon>
                            <span>{{ item.title }}</span>
                        </template>

                        <el-menu-item v-for="child in item.children" :key="child.key" :index="child.key">
                            <!-- Grade Selector for Students -->
                            <div v-if="child.hasGradeSelector" class="grade-selector-wrapper">
                                <el-select v-model="selectedGrade" placeholder="عرض الطلاب.."
                                    @change="handleGradeChange" class="grade-select" size="small">
                                    <el-option v-for="grade in grades" :key="grade.id" :label="`الصف ${grade.name}`"
                                        :value="grade.id" />
                                </el-select>
                            </div>

                            <!-- Regular Menu Item with Route -->
                            <Link v-else-if="child.route" :href="route(child.route)" class="menu-child-link">
                                {{ child.title }}
                            </Link>

                            <!-- Menu Item without route (مثل #) -->
                            <span v-else @click.prevent="handleMenuClick(child)" class="menu-child-link">
                                {{ child.title }}
                            </span>
                        </el-menu-item>
                    </el-sub-menu>

                    <!-- Menu Item without Children -->
                    <el-menu-item v-else :index="item.key">
                        <Link v-if="item.route" :href="route(item.route)" class="menu-item-link">
                            <el-icon>
                                <component :is="item.icon" />
                            </el-icon>
                            <span>{{ item.title }}</span>
                        </Link>

                        <div v-else @click.prevent="handleMenuClick(item)" class="menu-item-link">
                            <el-icon>
                                <component :is="item.icon" />
                            </el-icon>
                            <span>{{ item.title }}</span>
                        </div>
                    </el-menu-item>
                </template>
            </el-menu>
        </div>

    </aside>

</template>

<style scoped>
.side-menu-fixed {
    position: fixed;
    right: 0;
    top: 60px;
    width: 220px;
    height: calc(100vh - 60px);
    background: #1a1a1a;
    /* ✅ خلفية سوداء */
    overflow-y: auto;
    transition: width 0.3s;
    z-index: 999;
}

.side-menu-fixed.collapsed {
    width: 64px;
}

.sidebar-menu {
    border: none;
    background: #1a1a1a;
    /* ✅ خلفية سوداء */
}

.menu-item-link,
.menu-child-link {
    display: flex;
    align-items: center;
    width: 100%;
    color: inherit;
    text-decoration: none;
    gap: 10px;
    font-size: 15px;
    /* ✅ زيادة حجم الخط */
}

.menu-child-link {
    cursor: pointer;
}

/* Grade Selector */
.grade-selector-wrapper {
    width: 100%;
    padding: 5px 0;
}

.grade-select {
    width: 100%;
}

:deep(.grade-select .el-input__wrapper) {
    background: #0d0d0d;
    /* ✅ خلفية أغمق للـ select */
    border: 1px solid #333;
    box-shadow: none;
}

:deep(.grade-select .el-input__inner) {
    color: white;
    font-size: 14px;
    /* ✅ زيادة حجم الخط */
}

:deep(.grade-select .el-input__wrapper:hover) {
    border-color: #3498db;
}

:deep(.grade-select .el-select__caret) {
    color: rgba(255, 255, 255, 0.6);
}

/* Menu Styles */
:deep(.el-menu-item),
:deep(.el-sub-menu__title) {
    color: rgba(255, 255, 255, 0.9);
    /* ✅ نص أوضح */
    padding-left: 20px !important;
    font-size: 15px;
    /* ✅ زيادة حجم الخط */
    min-height: 50px;
    /* ✅ زيادة ارتفاع العناصر */
    background-color: #1a1a1a !important;
    /* ✅ خلفية سوداء دائماً */
}

/* Icon Size */
:deep(.el-menu-item .el-icon),
:deep(.el-sub-menu__title .el-icon) {
    font-size: 20px;
    /* ✅ زيادة حجم الأيقونات */
    margin-left: 10px;
}

:deep(.el-menu-item:hover),
:deep(.el-menu-item.is-active),
:deep(.el-sub-menu__title:hover) {
    background-color: #0d0d0d !important;
    /* ✅ أغمق عند الـ hover */
    color: white !important;
}

:deep(.el-sub-menu .el-menu-item) {
    background-color: #0d0d0d !important;
    /* ✅ خلفية أغمق للقوائم الفرعية */
    padding-left: 50px !important;
    min-height: 48px;
    font-size: 14px;
    /* ✅ حجم خط القوائم الفرعية */
}

:deep(.el-sub-menu .el-menu-item:hover) {
    background-color: #000000 !important;
    /* ✅ أسود تماماً عند الـ hover */
}

:deep(.el-sub-menu__icon-arrow) {
    color: rgba(255, 255, 255, 0.6);
    font-size: 14px;
}

/* Active Menu Item */
:deep(.el-menu-item.is-active) {
    background-color: #3498db !important;
    /* ✅ لون مميز للعنصر النشط */
    color: white !important;
}

/* Custom Scrollbar */
.side-menu-fixed::-webkit-scrollbar {
    width: 6px;
}

.side-menu-fixed::-webkit-scrollbar-track {
    background: #0d0d0d;
}

.side-menu-fixed::-webkit-scrollbar-thumb {
    background: #333;
    border-radius: 3px;
}

.side-menu-fixed::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Responsive */
@media (max-width: 768px) {
    .side-menu-fixed {
        transform: translateX(-100%);
    }

    .side-menu-fixed:not(.collapsed) {
        transform: translateX(0);
    }
}
</style>
