<template>
    <aside class="modern-sidebar" :class="{
        collapsed: collapsed,
        'mobile-open': mobileOpen,
        rtl: isRTL,
    }">
        <!-- Sidebar Header -->
        <div class="sidebar-header">
            <div class="logo-container" :class="{ collapsed: collapsed }">
                <div class="logo-icon">
                    <el-icon :size="32">
                        <School />
                    </el-icon>
                </div>
                <transition name="fade">
                    <div v-if="!collapsed" class="logo-text">
                        <h2>نظام إدارة</h2>
                        <p>المدرسة</p>
                    </div>
                </transition>
            </div>

            <button @click="toggleSidebar" class="collapse-btn" :class="{ collapsed: collapsed }">
                <el-icon>
                    <DArrowLeft />
                </el-icon>
            </button>
        </div>

        <!-- Grade Selector -->
        <div v-if="grades.length > 0 && !collapsed" class="grade-selector-container">
            <el-select v-model="selectedGrade" placeholder="اختر المرحلة الدراسية" @change="handleGradeChange"
                size="large" class="grade-selector" popper-class="dark-select-popper">
                <el-option v-for="grade in grades" :key="grade.id" :label="`الصف ${grade.name}`" :value="grade.id">
                    <div class="grade-option">
                        <el-icon>
                            <School />
                        </el-icon>
                        <span>الصف {{ grade.name }}</span>
                    </div>
                </el-option>
            </el-select>
        </div>

        <!-- Main Menu -->
        <div class="sidebar-menu-container">
            <el-menu :default-active="activeMenu" :collapse="collapsed" :collapse-transition="false"
                class="sidebar-menu" unique-opened text-color="#ffffff" active-text-color="#ffffff"
                background-color="#000000">
                <!-- Dashboard -->
                <el-menu-item index="dashboard">
                    <Link :href="route('dashboard')" class="menu-link">
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <House />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">الرئيسية</span>
                        </div>
                    </Link>
                </el-menu-item>

                <!-- Grades Stages -->
                <el-menu-item index="stages">
                    <Link :href="route('stages.index')" class="menu-link">
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <School />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">المراحل الدراسية</span>
                        </div>
                    </Link>
                </el-menu-item>

                <!-- Classrooms -->
                <el-menu-item index="classrooms">
                    <Link :href="route('grades.index')" class="menu-link">
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <Reading />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">الفصول الدراسية</span>
                        </div>
                    </Link>
                </el-menu-item>

                <!-- Sections -->
                <el-menu-item index="sections">
                    <Link :href="route('sections.index')" class="menu-link">
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <Collection />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">الأقسام</span>
                        </div>
                    </Link>
                </el-menu-item>

                <!-- Subjects -->
                <el-menu-item index="subjects">
                    <Link :href="route('subjects.index')" class="menu-link">
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <Notebook />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">المواد الدراسية</span>
                        </div>
                    </Link>
                </el-menu-item>

                <!-- Students Submenu -->
                <el-sub-menu index="students">
                    <template #title>
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <User />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">الطلاب</span>
                        </div>
                    </template>

                    <el-menu-item index="students-create">
                        <Link :href="route('students.create')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>تسجيل طالب</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <!-- <el-menu-item index="students-list">
                        <div class="grade-selector-wrapper">
                            <div class="selector-label">
                                <el-icon>
                                    <User />
                                </el-icon>
                                <span>عرض الطلاب</span>
                            </div>
                            <el-select v-model="selectedGrade" placeholder="اختر الصف" @change="handleGradeChange"
                                size="small" class="inline-grade-select" popper-class="dark-select-popper">
                                <el-option v-for="grade in grades" :key="grade.id" :label="`الصف ${grade.name}`"
                                    :value="grade.id" />
                            </el-select>
                        </div>
                    </el-menu-item> -->

                    <el-menu-item index="students-transfer">
                        <Link :href="route('promotions.create')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>ترقية الطلاب</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="students-management">
                        <Link :href="route('promotions.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>إدارة الترقيات</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="students-graduate">
                        <Link :href="route('graduated.create')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>الخريجون</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="students-graduate-management">
                        <Link :href="route('graduated.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>إدارة الخريجين</span>
                            </div>
                        </Link>
                    </el-menu-item>
                </el-sub-menu>

                <!-- Buses Submenu -->
                <el-sub-menu index="buses">
                    <template #title>
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <Van />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">إدارة المواصلات</span>
                        </div>
                    </template>

                    <el-menu-item index="buses-create">
                        <Link :href="route('buses.create')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>إضافة باص</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="buses-list">
                        <Link :href="route('buses.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>عرض الباصات</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="bus-points">
                        <div class="menu-item-content">
                            <div class="bullet-point"></div>
                            <span>نقاط الوصول</span>
                            <el-tag size="small" type="warning" effect="dark" class="coming-soon">
                                جديد
                            </el-tag>
                        </div>
                    </el-menu-item>
                </el-sub-menu>

                <!-- Users Submenu -->
                <el-sub-menu index="users">
                    <template #title>
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <Avatar />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">إدارة المستخدمين</span>
                        </div>
                    </template>

                    <el-menu-item index="parents-list">
                        <Link :href="route('parents.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>أولياء الأمور</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="teachers-list">
                        <Link :href="route('teachers.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>المعلمين</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="supervisors">
                        <div class="menu-item-content">
                            <div class="bullet-point"></div>
                            <span>المشرفين</span>
                            <el-tag size="small" type="info" effect="dark" class="coming-soon">
                                قريباً
                            </el-tag>
                        </div>
                    </el-menu-item>

                    <el-menu-item index="section-admins">
                        <Link :href="route('section.admins')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>رواد الفصول</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="bus-admins">
                        <Link :href="route('bus.admins')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>مشرفي الباصات</span>
                            </div>
                        </Link>
                    </el-menu-item>
                </el-sub-menu>

                <!-- Attendances Submenu -->
                <el-sub-menu index="attendances">
                    <template #title>
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <Calendar />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">الحضور والغياب</span>
                        </div>
                    </template>

                    <el-menu-item index="student-attendance">
                        <Link :href="route('attendance.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>حضور الطلاب</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="teacher-attendance">
                        <Link :href="route('teacher.attendance')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>حضور المعلمين</span>
                            </div>
                        </Link>
                    </el-menu-item>
                </el-sub-menu>

                <!-- Quizzes Submenu -->
                <!-- <el-sub-menu index="quizzes">
                    <template #title>
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <Tickets />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">الامتحانات</span>
                        </div>
                    </template>

                    <el-menu-item index="quizzes-list">
                        <div class="menu-item-content">
                            <div class="bullet-point"></div>
                            <span>قائمة الامتحانات</span>
                            <el-tag size="small" type="info" effect="dark" class="coming-soon">
                                قريباً
                            </el-tag>
                        </div>
                    </el-menu-item>

                    <el-menu-item index="quizzes-add">
                        <div class="menu-item-content">
                            <div class="bullet-point"></div>
                            <span>إضافة امتحان</span>
                            <el-tag size="small" type="info" effect="dark" class="coming-soon">
                                قريباً
                            </el-tag>
                        </div>
                    </el-menu-item>

                    <el-menu-item index="monthlymarks">
                        <Link :href="route('monthlymarks.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>الدرجات</span>
                            </div>
                        </Link>
                    </el-menu-item>
                </el-sub-menu> -->

                <!-- Grades Marks Submenu -->
                <!-- <el-sub-menu index="grades-marks">
                    <template #title>
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <TrendCharts />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">الدرجات</span>
                        </div>
                    </template>

                    <el-menu-item index="exams-list">
                        <div class="menu-item-content">
                            <div class="bullet-point"></div>
                            <span>الامتحانات</span>
                            <el-tag size="small" type="info" effect="dark" class="coming-soon">
                                قريباً
                            </el-tag>
                        </div>
                    </el-menu-item>

                    <el-menu-item index="grades-marks-list">
                        <Link :href="route('subjects.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>إدخال الدرجات</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="grades-edit">
                        <div class="menu-item-content">
                            <div class="bullet-point"></div>
                            <span>تعديل الدرجات</span>
                            <el-tag size="small" type="info" effect="dark" class="coming-soon">
                                قريباً
                            </el-tag>
                        </div>
                    </el-menu-item>

                    <el-menu-item index="marks-sheet">
                        <Link :href="route('monthlymarks.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>كشف الدرجات</span>
                            </div>
                        </Link>
                    </el-menu-item>
                </el-sub-menu> -->

                <!-- Library Submenu -->
                <el-sub-menu index="library">
                    <template #title>
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <Files />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">المكتبة</span>
                        </div>
                    </template>

                    <el-menu-item index="books">
                        <Link :href="route('library.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>الكتب</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="loans">
                        <div class="menu-item-content">
                            <div class="bullet-point"></div>
                            <span>الإعارات</span>
                            <el-tag size="small" type="info" effect="dark" class="coming-soon">
                                قريباً
                            </el-tag>
                        </div>
                    </el-menu-item>
                </el-sub-menu>

                <!-- Finance Submenu -->
                <el-sub-menu index="finance">
                    <template #title>
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <Coin />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">الإدارة المالية</span>
                        </div>
                    </template>

                    <el-menu-item index="fees">
                        <Link :href="route('fees.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>الرسوم الدراسية</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="invoices">
                        <Link :href="route('Fees_Invoices.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>الفواتير المقطوعة</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="receipt_fees">
                        <Link :href="route('receipt_fees.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>الإيرادات المستلمة</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="processing_fees">
                        <Link :href="route('processing_fees.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>الرسوم المستبعدة</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="expenses">
                        <Link :href="route('expenses.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>سندات الصرف</span>
                            </div>
                        </Link>
                    </el-menu-item>
                </el-sub-menu>

                <!-- controll manage -->
                <el-sub-menu index="controll">
                    <template #title>
                        <div class="menu-item-content">
                            <el-icon :size="20">
                                <Coin />
                            </el-icon>
                            <span v-if="!collapsed">الكنترول</span>
                        </div>
                    </template>

                    <!-- 📊 ادخال الدرجات -->
                    <el-sub-menu index="controll-grades">
                        <template #title>
                            <div class="menu-item-content">
                                <el-icon :size="18">
                                    <Edit />
                                </el-icon>
                                <span v-if="!collapsed">ادخال الدرجات</span>
                            </div>
                        </template>

                        <el-menu-item index="grades-monthly">
                            <Link :href="route('controll.index')" class="menu-link">
                                <span>الدرجات الشهرية</span>
                            </Link>
                        </el-menu-item>

                        <el-menu-item index="classwork-grade">
                            <Link :href="route('classwork.index')" class="menu-link">
                                <span>المحصلة الفصلية</span>
                            </Link>
                        </el-menu-item>

                        <el-menu-item index="degrees-final">
                            <Link :href="route('finaldegrees.index')" class="menu-link">
                                <span>الدرجات الفصلية</span>
                            </Link>
                        </el-menu-item>

                        <el-menu-item index="grades-edit">
                            <Link :href="route('processing_fees.index')" class="menu-link">
                                <span>تعديل درجات الطلاب</span>
                            </Link>
                        </el-menu-item>

                        <el-menu-item index="grades-upload">
                            <Link :href="route('processing_fees.index')" class="menu-link">
                                <span>رفع درجات الطلاب</span>
                            </Link>
                        </el-menu-item>
                    </el-sub-menu>

                    <!-- 📝 الامتحانات -->
                    <el-menu-item index="controll-exams">
                        <Link :href="route('Fees_Invoices.index')" class="menu-link">
                            <el-icon>
                                <Document />
                            </el-icon>
                            <span v-if="!collapsed">الامتحانات</span>
                        </Link>
                    </el-menu-item>

                    <!-- 📅 الجداول -->
                    <el-menu-item index="controll-schedules">
                        <Link :href="route('admin.timetables.index')" class="menu-link">
                            <el-icon>
                                <Calendar />
                            </el-icon>
                            <span v-if="!collapsed">الجداول الدراسية</span>
                        </Link>
                    </el-menu-item>

                    <!-- 🎓 الترفيع -->
                    <el-menu-item index="controll-promotions">
                        <Link :href="route('processing_fees.index')" class="menu-link">
                            <el-icon>
                                <Upload />
                            </el-icon>
                            <span v-if="!collapsed">ترفيع الطلاب</span>
                        </Link>
                    </el-menu-item>
                </el-sub-menu>

                <!-- Academic Management -->
                <el-sub-menu index="academic">
                    <template #title>
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <Timer />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">الإدارة الأكاديمية</span>
                        </div>
                    </template>

                    <el-menu-item index="schedules">
                        <Link :href="route('admin.timetables.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>الجداول الزمنية</span>
                                <el-tag size="small" type="success" effect="dark" class="coming-soon">
                                    محدث
                                </el-tag>
                            </div>
                        </Link>
                    </el-menu-item>
                </el-sub-menu>

                <!-- Reports Submenu -->
                <el-sub-menu index="reports">
                    <template #title>
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <DataAnalysis />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">التقارير</span>
                        </div>
                    </template>

                    <el-menu-item index="registerd-reports">
                        <Link :href="route('finaldegrees.showsubjects')" class="menu-link">
                             <div class="menu-item-content">
                                <div class="bullet-point">

                                </div>
                                    <span>الكشوفات السنوية </span>


                        </div>
                        </Link>
                       
                    </el-menu-item>

                    <el-menu-item index="attendance-reports">
                        <Link :href="route('attendance.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>تقرير الحضور</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="financial-reports">
                        <div class="menu-item-content">
                            <div class="bullet-point"></div>
                            <span>تقرير المالية</span>
                            <el-tag size="small" type="info" effect="dark" class="coming-soon">
                                قريباً
                            </el-tag>
                        </div>
                    </el-menu-item>

                    <el-menu-item index="exam-reports">
                        <div class="menu-item-content">
                            <div class="bullet-point"></div>
                            <span>تقرير الامتحانات</span>
                            <el-tag size="small" type="info" effect="dark" class="coming-soon">
                                قريباً
                            </el-tag>
                        </div>
                    </el-menu-item>
                </el-sub-menu>

                <!-- Settings Submenu -->
                <el-sub-menu index="settings">
                    <template #title>
                        <div class="menu-item-content">
                            <div class="icon-wrapper">
                                <el-icon :size="20">
                                    <Setting />
                                </el-icon>
                            </div>
                            <span v-if="!collapsed" class="menu-title">الإعدادات</span>
                        </div>
                    </template>

                    <el-menu-item index="school-settings">
                        <Link :href="route('settings.index')" class="menu-link">
                            <div class="menu-item-content">
                                <div class="bullet-point"></div>
                                <span>إعدادات المدرسة</span>
                            </div>
                        </Link>
                    </el-menu-item>

                    <el-menu-item index="academic-year">
                        <div class="menu-item-content">
                            <div class="bullet-point"></div>
                            <span>السنة الدراسية</span>
                            <el-tag size="small" type="info" effect="dark" class="coming-soon">
                                قريباً
                            </el-tag>
                        </div>
                    </el-menu-item>

                    <el-menu-item index="permissions">
                        <div class="menu-item-content">
                            <div class="bullet-point"></div>
                            <span>الصلاحيات</span>
                            <el-tag size="small" type="info" effect="dark" class="coming-soon">
                                قريباً
                            </el-tag>
                        </div>
                    </el-menu-item>
                </el-sub-menu>
            </el-menu>
        </div>

        <!-- Sidebar Footer -->
        <div v-if="!collapsed" class="sidebar-footer">
            <div class="user-info">
                <el-avatar :size="40" class="user-avatar">
                    <el-icon>
                        <User />
                    </el-icon>
                </el-avatar>
                <div class="user-details">
                    <p class="user-name">Admin User</p>
                    <p class="user-role">مدير النظام</p>
                </div>
            </div>
            <el-button text class="logout-btn" @click="handleLogout">
                <el-icon>
                    <SwitchButton />
                </el-icon>
                <span>تسجيل الخروج</span>
            </el-button>
        </div>

        <!-- Mobile Overlay -->
        <div v-if="mobileOpen" class="mobile-overlay" @click="closeMobile"></div>
    </aside>
</template>

<script setup>
import { ref } from "vue";
import { Link, router } from "@inertiajs/vue3";
import { ElMessage, ElMessageBox } from "element-plus";
import {
    House,
    School,
    Reading,
    Collection,
    Notebook,
    User,
    Van,
    Avatar,
    Calendar,
    Tickets,
    TrendCharts,
    Files,
    Coin,
    Timer,
    DataAnalysis,
    Setting,
    DArrowLeft,
    SwitchButton,
} from "@element-plus/icons-vue";

const props = defineProps({
    collapsed: {
        type: Boolean,
        default: false,
    },
    grades: {
        type: [Array, Object],
        default: () => [],
    },
});

const emit = defineEmits(["update:collapsed"]);

const mobileOpen = ref(false);
const activeMenu = ref("dashboard");
const selectedGrade = ref("");
const isRTL = ref(true);

const toggleSidebar = () => {
    emit("update:collapsed", !props.collapsed);
};

const closeMobile = () => {
    mobileOpen.value = false;
};

const toggleMobile = () => {
    mobileOpen.value = !mobileOpen.value;
};

const handleGradeChange = (gradeId) => {
    if (gradeId) {
        router.get(route("student.grade", gradeId));
        ElMessage.success(`تم التبديل إلى الصف ${gradeId}`);
    }
};

const handleLogout = () => {
    ElMessageBox.confirm("هل أنت متأكد من تسجيل الخروج؟", "تأكيد", {
        confirmButtonText: "نعم",
        cancelButtonText: "إلغاء",
        type: "warning",
    })
        .then(() => {
            router.post(route("logout"));
            ElMessage.success("تم تسجيل الخروج بنجاح");
        })
        .catch(() => { });
};

defineExpose({
    toggleMobile,
});
</script>

<style scoped>
/* Modern Sidebar Styles - Dark Theme */
.modern-sidebar {
    position: fixed;
    right: 0;
    top: 60px;
    width: 250px;
    height: 100vh;
    background: #000000;
    box-shadow: -2px 0 20px rgba(0, 0, 0, 0.5);
    z-index: 1000;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    overflow-x: hidden;
    border-left: 1px solid rgba(255, 255, 255, 0.1);
}

.modern-sidebar.collapsed {
    width: 80px;
}

.modern-sidebar.rtl {
    right: 0;
    left: auto;
}

/* Sidebar Header */
.sidebar-header {
    padding: 24px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.logo-container {
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.3s;
}

.logo-icon {
    width: 48px;
    height: 48px;
    background: #ffffff;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000000;
    flex-shrink: 0;
}

.logo-text h2 {
    color: #ffffff;
    font-size: 18px;
    font-weight: 700;
    margin: 0;
    line-height: 1.2;
}

.logo-text p {
    color: rgba(255, 255, 255, 0.6);
    font-size: 11px;
    margin: 4px 0 0;
}

.collapse-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.1);
    border: none;
    color: #ffffff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.collapse-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: scale(1.05);
}

.collapse-btn.collapsed .el-icon {
    transform: rotate(180deg);
}

/* Grade Selector */
.grade-selector-container {
    padding: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.grade-selector {
    width: 100%;
}

:deep(.grade-selector .el-input__wrapper) {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: none;
}

:deep(.grade-selector .el-input__inner) {
    color: #ffffff;
}

:deep(.grade-selector .el-input__inner::placeholder) {
    color: rgba(255, 255, 255, 0.5);
}

:deep(.grade-selector .el-input__suffix) {
    color: #ffffff;
}

/* Menu Container */
.sidebar-menu-container {
    flex: 1;
    padding: 16px 12px;
}

.sidebar-menu {
    background: transparent;
    border: none;
}

/* Menu Item Styles */
:deep(.el-menu-item),
:deep(.el-sub-menu__title) {
    height: 48px;
    line-height: 48px;
    color: rgba(255, 255, 255, 0.8);
    border-radius: 10px;
    margin-bottom: 4px;
    transition: all 0.2s;
    background-color: transparent !important;
}

:deep(.el-menu-item:hover),
:deep(.el-sub-menu__title:hover) {
    background: rgba(255, 255, 255, 0.08) !important;
    color: #ffffff;
}

:deep(.el-menu-item.is-active) {
    background: rgba(255, 255, 255, 0.12) !important;
    color: #ffffff;
}

.menu-item-content {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
}

.icon-wrapper {
    width: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.menu-title {
    flex: 1;
    font-size: 14px;
    font-weight: 500;
}

.bullet-point {
    width: 4px;
    height: 4px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 50%;
    margin-left: 8px;
}

.menu-link {
    text-decoration: none;
    color: inherit;
    display: block;
    width: 100%;
}

/* Submenu Styles */
:deep(.el-sub-menu .el-menu-item) {
    padding-left: 52px !important;
    background: rgba(255, 255, 255, 0.03) !important;
    margin: 2px 0;
}

:deep(.el-sub-menu .el-menu-item:hover) {
    background: rgba(255, 255, 255, 0.08) !important;
}

/* Grade Selector in Submenu */
.grade-selector-wrapper {
    width: 100%;
    padding: 4px 0;
}

.selector-label {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
    color: rgba(255, 255, 255, 0.7);
    font-size: 13px;
}

.inline-grade-select {
    width: 100%;
}

:deep(.inline-grade-select .el-input__wrapper) {
    background: rgba(255, 255, 255, 0.05);
    border-color: rgba(255, 255, 255, 0.2);
    box-shadow: none;
}

:deep(.inline-grade-select .el-input__inner) {
    color: #ffffff;
}

/* Coming Soon Badge */
.coming-soon {
    font-size: 10px;
    padding: 2px 8px;
    margin-right: auto;
    font-weight: normal;
}

/* Sidebar Footer */
.sidebar-footer {
    padding: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    margin-top: auto;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}

.user-avatar {
    background: rgba(255, 255, 255, 0.1);
    color: #ffffff;
}

.user-details {
    flex: 1;
}

.user-name {
    color: #ffffff;
    font-size: 14px;
    font-weight: 600;
    margin: 0;
}

.user-role {
    color: rgba(255, 255, 255, 0.6);
    font-size: 11px;
    margin: 2px 0 0;
}

.logout-btn {
    width: 100%;
    color: rgba(255, 255, 255, 0.7);
    justify-content: center;
    gap: 8px;
}

.logout-btn:hover {
    color: #ff6b6b;
    background: rgba(255, 107, 107, 0.1);
}

/* Mobile Overlay */
.mobile-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    z-index: 999;
    display: none;
}

/* Transitions */
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

/* Scrollbar Styling */
.modern-sidebar::-webkit-scrollbar {
    width: 4px;
}

.modern-sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
}

.modern-sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 2px;
}

.modern-sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.3);
}

/* Responsive */
@media (max-width: 768px) {
    .modern-sidebar {
        transform: translateX(100%);
    }

    .modern-sidebar.mobile-open {
        transform: translateX(0);
    }

    .mobile-overlay {
        display: block;
    }
}
</style>

<style>
/* Global styles for dark theme popper */
.dark-select-popper {
    background: #1a1a1a !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
}

.dark-select-popper .el-select-dropdown__item {
    color: #ffffff !important;
}

.dark-select-popper .el-select-dropdown__item:hover {
    background: rgba(255, 255, 255, 0.1) !important;
}

.dark-select-popper .el-select-dropdown__item.selected {
    background: rgba(255, 255, 255, 0.15) !important;
    color: #ffffff !important;
}

.dark-select-popper .el-popper__arrow::before {
    background: #1a1a1a !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
}
</style>
