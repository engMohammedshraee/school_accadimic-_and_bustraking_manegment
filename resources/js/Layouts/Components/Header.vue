<script setup>
import { ref, computed } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { ElMessageBox } from 'element-plus'
import {
    Search,
    FullScreen,
    Bell,
    Grid,
    User,
    SwitchButton,
    Menu,
    Setting
} from '@element-plus/icons-vue'

const page = usePage()
const emit = defineEmits(['toggle-sidebar'])

const user = computed(() => page.props.auth?.user || page.props.auth?.admin)
const school = computed(() => page.props.school)
const currentLocale = computed(() => {
    return document.documentElement.lang === 'ar' ? 'ar' : 'en'
})

// Toggle Fullscreen
const toggleFullscreen = () => {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen()
    } else {
        document.exitFullscreen()
    }
}

// Logout
const logout = () => {
    ElMessageBox.confirm('هل أنت متأكد من تسجيل الخروج؟', 'تأكيد', {
        confirmButtonText: 'نعم',
        cancelButtonText: 'إلغاء',
        type: 'warning',
    }).then(() => {
        router.post(route('logout'))
    })
}

// Change Language
const changeLanguage = (locale) => {
    window.location.href = `/${locale}${window.location.pathname.substring(3)}`
}
</script>

<template>
    <!-- نفس الـ template السابق بالضبط -->
        <nav class="admin-header navbar navbar-default col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <!-- Logo -->
        <div class="text-left navbar-brand-wrapper">
            <Link :href="route('dashboard')" class="navbar-brand brand-logo">
                <img v-if="school?.logo" :src="school.logo" alt="logo" />
                <img v-else src="/assets/images/logo-dark.png" alt="logo" />
            </Link>
            <Link :href="route('dashboard')" class="navbar-brand brand-logo-mini">
                <img src="/assets/images/logo-icon-dark.png" alt="logo" />
            </Link>
        </div>

        <!-- Left Side -->
        <ul class="nav navbar-nav mr-auto">
            <li class="nav-item">
                <a class="button-toggle-nav" href="javascript:void(0)" @click="emit('toggle-sidebar')">
                    <el-icon :size="20"><Menu /></el-icon>
                </a>
            </li>
            <li class="nav-item">
                <div class="search">
                    <el-input
                        placeholder="بحث..."
                        :prefix-icon="Search"
                        clearable
                    />
                </div>
            </li>
        </ul>

        <!-- Right Side -->
        <ul class="nav navbar-nav ml-auto">
            <!-- Language Switcher -->
            <li class="nav-item">
                <el-dropdown trigger="click" @command="changeLanguage">
                    <span class="el-dropdown-link">
                        {{ currentLocale === 'ar' ? 'العربية' : 'English' }}
                        <img
                            :src="currentLocale === 'ar' ? '/assets/images/flags/EG.png' : '/assets/images/flags/US.png'"
                            alt="flag"
                            style="width: 20px; margin-right: 5px;"
                        />
                    </span>
                    <template #dropdown>
                        <el-dropdown-menu>
                            <el-dropdown-item command="ar">العربية</el-dropdown-item>
                            <el-dropdown-item command="en">English</el-dropdown-item>
                        </el-dropdown-menu>
                    </template>
                </el-dropdown>
            </li>

            <!-- Fullscreen -->
            <li class="nav-item">
                <a href="javascript:void(0)" class="nav-link" @click="toggleFullscreen">
                    <el-icon :size="20"><FullScreen /></el-icon>
                </a>
            </li>

            <!-- Notifications -->
            <li class="nav-item">
                <el-badge :value="5" class="nav-link">
                    <el-icon :size="20"><Bell /></el-icon>
                </el-badge>
            </li>

            <!-- Quick Links -->
            <li class="nav-item">
                <el-dropdown trigger="click">
                    <span class="el-dropdown-link">
                        <el-icon :size="20"><Grid /></el-icon>
                    </span>
                    <template #dropdown>
                        <el-dropdown-menu>
                            <el-dropdown-item>مهمة جديدة</el-dropdown-item>
                            <el-dropdown-item>تعيين مهمة</el-dropdown-item>
                            <el-dropdown-item>إضافة طلب</el-dropdown-item>
                        </el-dropdown-menu>
                    </template>
                </el-dropdown>
            </li>

            <!-- User Menu -->
            <li class="nav-item">
                <el-dropdown trigger="click">
                    <span class="el-dropdown-link user-avatar">
                        <el-avatar :src="user.name || '/assets/images/user_icon.png'" />
                    </span>
                    <template #dropdown>
                        <el-dropdown-menu>
                            <div class="dropdown-header">
                                <div class="media">
                                    <div class="media-body">
                                        <h5>{{ user?.name }}</h5>
                                        <span>{{ user?.email }}</span>
                                    </div>
                                </div>
                            </div>
                            <el-dropdown-item divided>
                                <el-icon><User /></el-icon>
                                الملف الشخصي
                            </el-dropdown-item>
                            <el-dropdown-item>
                                <el-icon><Setting /></el-icon>
                                الإعدادات
                            </el-dropdown-item>
                            <el-dropdown-item divided @click="logout">
                                <el-icon><SwitchButton /></el-icon>
                                تسجيل الخروج
                            </el-dropdown-item>
                        </el-dropdown-menu>
                    </template>
                </el-dropdown>
            </li>
        </ul>
    </nav>
</template>

<style scoped>
/* نفس الـ styles السابقة */
</style>
