<script setup>
import { ref } from 'vue'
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
    CreditCard,
    Message,
    Files,
    Setting
} from '@element-plus/icons-vue'

const props = defineProps({
    collapsed: {
        type: Boolean,
        default: false
    }
})

const activeMenu = ref('dashboard')

// Menu Items - جميع القوائم جاهزة
const menuItems = [
    {
        title: 'لوحة التحكم',
        icon: House,
        key: 'dashboard'
    },
    {
        title: 'المراحل الدراسية',
        icon: School,
        key: 'grades'
    },
    {
        title: 'الفصول الدراسية',
        icon: Reading,
        key: 'classrooms'
    },
    {
        title: 'الأقسام',
        icon: DocumentCopy,
        key: 'sections'
    },
    {
        title: 'المواد الدراسية',
        icon: Notebook,
        key: 'subjects'
    },
    {
        title: 'الطلاب',
        icon: User,
        key: 'students',
        children: [
            { title: 'قائمة الطلاب', key: 'students-list' },
            { title: 'إضافة طالب', key: 'students-add' },
            { title: 'ترقية طلاب', key: 'students-promotion' },
            { title: 'تخرج طلاب', key: 'students-graduate' }
        ]
    },
    {
        title: 'المعلمين',
        icon: User,
        key: 'teachers',
        children: [
            { title: 'قائمة المعلمين', key: 'teachers-list' },
            { title: 'إضافة معلم', key: 'teachers-add' }
        ]
    },
    {
        title: 'أولياء الأمور',
        icon: User,
        key: 'parents',
        children: [
            { title: 'قائمة أولياء الأمور', key: 'parents-list' },
            { title: 'إضافة ولي أمر', key: 'parents-add' }
        ]
    },
    {
        title: 'الحضور والغياب',
        icon: Calendar,
        key: 'attendances',
        children: [
            { title: 'حضور الطلاب', key: 'student-attendance' },
            { title: 'حضور المعلمين', key: 'teacher-attendance' }
        ]
    },
    {
        title: 'الامتحانات',
        icon: Document,
        key: 'quizzes',
        children: [
            { title: 'قائمة الامتحانات', key: 'quizzes-list' },
            { title: 'إضافة امتحان', key: 'quizzes-add' },
            { title: 'الأسئلة', key: 'questions' }
        ]
    },
    {
        title: 'الدرجات',
        icon: TrendCharts,
        key: 'grades-marks',
        children: [
            { title: 'إدخال الدرجات', key: 'grades-entry' },
            { title: 'عرض الدرجات', key: 'grades-view' }
        ]
    },
    {
        title: 'المكتبة',
        icon: Files,
        key: 'library',
        children: [
            { title: 'الكتب', key: 'books' },
            { title: 'الإعارات', key: 'loans' }
        ]
    },
    {
        title: 'الحسابات',
        icon: Money,
        key: 'accounting',
        children: [
            { title: 'الرسوم الدراسية', key: 'fees' },
            { title: 'الفواتير', key: 'invoices' },
            { title: 'المدفوعات', key: 'payments' },
            { title: 'المصروفات', key: 'expenses' }
        ]
    },
    {
        title: 'الفصول الافتراضية',
        icon: Message,
        key: 'online-classes'
    },
    {
        title: 'التقارير',
        icon: DataAnalysis,
        key: 'reports',
        children: [
            { title: 'تقرير الطلاب', key: 'student-reports' },
            { title: 'تقرير الحضور', key: 'attendance-reports' },
            { title: 'تقرير المالية', key: 'financial-reports' },
            { title: 'تقرير الامتحانات', key: 'exam-reports' }
        ]
    },
    {
        title: 'الإعدادات',
        icon: Setting,
        key: 'settings',
        children: [
            { title: 'إعدادات المدرسة', key: 'school-settings' },
            { title: 'السنة الدراسية', key: 'academic-year' },
            { title: 'الصلاحيات', key: 'permissions' }
        ]
    }
]

// Handle menu click
const handleMenuClick = (item) => {
    activeMenu.value = item.key
    console.log('تم النقر على:', item.title)
}
</script>

<template>
    <div class="side-menu-fixed" :class="{ 'collapsed': collapsed }">
        <el-menu
            :default-active="activeMenu"
            class="sidebar-menu"
            :collapse="collapsed"
        >
            <template v-for="item in menuItems" :key="item.key">
                <!-- Menu Item with Children (SubMenu) -->
                <el-sub-menu v-if="item.children" :index="item.key">
                    <template #title>
                        <el-icon><component :is="item.icon" /></el-icon>
                        <span>{{ item.title }}</span>
                    </template>

                    <el-menu-item
                        v-for="child in item.children"
                        :key="child.key"
                        :index="child.key"
                        @click.prevent="handleMenuClick(child)"
                    >
                        <span>{{ child.title }}</span>
                    </el-menu-item>
                </el-sub-menu>

                <!-- Menu Item without Children -->
                <el-menu-item
                    v-else
                    :index="item.key"
                    @click.prevent="handleMenuClick(item)"
                >
                    <el-icon><component :is="item.icon" /></el-icon>
                    <span>{{ item.title }}</span>
                </el-menu-item>
            </template>
        </el-menu>
    </div>
</template>

<style scoped>
.side-menu-fixed {
    position: fixed;
    right: 0;
    top: 60px;
    width: 260px;
    height: calc(100vh - 60px);
    background: #2c3e50;
    overflow-y: auto;
    transition: width 0.3s;
    z-index: 999;
}

.side-menu-fixed.collapsed {
    width: 64px;
}

.sidebar-menu {
    border: none;
    background: #2c3e50;
}

.menu-link {
    display: flex;
    align-items: center;
    width: 100%;
    color: inherit;
    text-decoration: none;
}

:deep(.el-menu-item),
:deep(.el-sub-menu__title) {
    color: rgba(255, 255, 255, 0.8);
}

:deep(.el-menu-item:hover),
:deep(.el-menu-item.is-active),
:deep(.el-sub-menu__title:hover) {
    background-color: #1a252f !important;
    color: white !important;
}

:deep(.el-sub-menu .el-menu-item) {
    background-color: #1e2d3d;
    padding-right: 50px !important;
}

:deep(.el-sub-menu .el-menu-item:hover) {
    background-color: #151f2b !important;
}

/* Custom Scrollbar */
.side-menu-fixed::-webkit-scrollbar {
    width: 6px;
}

.side-menu-fixed::-webkit-scrollbar-track {
    background: #1a252f;
}

.side-menu-fixed::-webkit-scrollbar-thumb {
    background: #34495e;
    border-radius: 3px;
}

.side-menu-fixed::-webkit-scrollbar-thumb:hover {
    background: #4a6278;
}
</style>
