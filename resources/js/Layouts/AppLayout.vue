<script setup>
import { ref, computed } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { ElMessage } from 'element-plus'
import Sidebar from './Components/Sidebar.vue'
import Header from './Components/Header.vue'
import Footer from './Components/Footer.vue'

const page = usePage()
const sidebarCollapsed = ref(false)

// Flash Messages
const flash = computed(() => page.props.flash)

// عرض رسائل Flash
if (flash.value?.success) {
    ElMessage.success(flash.value.success)
}
if (flash.value?.error) {
    ElMessage.error(flash.value.error)
}
if (flash.value?.warning) {
    ElMessage.warning(flash.value.warning)
}

// Toggle Sidebar
const toggleSidebar = () => {
    sidebarCollapsed.value = !sidebarCollapsed.value
}
</script>

<template>
    <div class="wrapper" dir="rtl" style="font-family: 'Cairo', sans-serif">
        <Head>
            <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Cairo:200,300,400,600,700,800,900">
        </Head>

        <!-- Header -->
        <Header @toggle-sidebar="toggleSidebar" />

        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <Sidebar :collapsed="sidebarCollapsed" />

                <!-- Main Content -->
                <div class="content-wrapper">
                    <!-- Page Header -->
                    <div class="page-title">
                        <div class="row">
                            <div class="col-sm-6">
                                <h4 class="mb-0">
                                    <slot name="page-title" />
                                </h4>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb pt-0 pr-0 float-left float-sm-right">
                                    <li class="breadcrumb-item">
                                        <Link :href="route('dashboard')" class="default-color">
                                            لوحة التحكم
                                        </Link>
                                    </li>
                                    <li class="breadcrumb-item active">
                                        <slot name="page-title" />
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <!-- Page Content -->
                    <div class="row">
                        <slot />
                    </div>

                    <!-- Footer -->
                    <Footer />
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.wrapper {
    min-height: 100vh;
}

.content-wrapper {
    padding: 20px;
    margin-right: 260px;
    transition: margin 0.3s;
}

.page-title {
    margin-bottom: 30px;
    padding: 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.breadcrumb {
    background: transparent;
    margin: 0;
}
</style>
