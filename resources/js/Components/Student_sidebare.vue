<template>
    <!-- student sidebar -->
    <div dir="rtl" class="sidebar-container side-menu-fixed">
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
                        <el-avatar size="small"
                            src="https://cube.elemecdn.com/3/7c/3ea6beec64369c2642b92c6726f1epng.png"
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
                    <!-- <router-link to="/student/dashboard" class="sidebar-item">
                        <div class="flex items-center">
                            <i class="el-icon-house text-lg"></i>
                            <span class="mr-3">الصفحة الرئيسية</span>
                        </div>
                    </router-link> -->
                    <LINk :href="route('student.dashboard')">DASBORAD</LINk>
                    <a :href="route('student.dashboard')">Dashboard</a>
                </nav>
            </div>

        </div>
    </div>
</template>

<script setup>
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