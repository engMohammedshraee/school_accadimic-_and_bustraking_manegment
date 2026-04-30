<script setup>
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import { Search, Plus, Edit, Delete, View } from '@element-plus/icons-vue'
import { ElMessageBox, ElNotification } from 'element-plus'

// Props from Laravel
const props = defineProps({
    parents: Array
})

// Active tab state
const activeTab = ref('all')

// Search Logic (client‑side for instant filtering)
const search = ref('')
const filterTableData = computed(() =>
    props.parents.filter(
        (data) =>
            !search.value ||
            data.user.name.toLowerCase().includes(search.value.toLowerCase()) ||
            data.user.phone.includes(search.value)
    )
)

// Apply tab filter
const displayedData = computed(() => {
    if (activeTab.value === 'recent') {
        return filterTableData.value.slice(0, 10) // show latest 10 as an example
    }
    return filterTableData.value
})

// Image helper with fallback
const getPhotoUrl = (photoPath) => {
    return photoPath
        ? `/storage/${photoPath}`
        : 'https://ui-avatars.com/api/?name=User&background=random'
}

// Delete handler
const handleDelete = (id, name) => {
    ElMessageBox.confirm(
        `Are you sure you want to delete ${name}?`,
        'تحذير',
        {
            confirmButtonText: 'نعم، احذف',
            cancelButtonText: 'إلغاء',
            type: 'warning',
        }
    ).then(() => {
        router.delete(route('parents.destroy', id), {
            preserveScroll: true,
            onSuccess: () => {
                ElNotification({
                    title: 'Success',
                    message: 'تم الحذف بنجاح',
                    type: 'success',
                })
            },
        })
    })
}
</script>

<template>
    <Head title="أولياء الأمور" />

    <DashboardLayouts>
        <Banner />

        <!-- Soft gradient background with noise -->
        <div
            dir="rtl"
            class="relative min-h-screen overflow-hidden bg-gradient-to-br from-slate-50 via-indigo-50/30 to-purple-50/20 noise-bg"
        >
            <div class="relative p-4 md:p-2">
                <!-- Header -->
                <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-2 gap-4">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-slate-800 tracking-tight">
                            قائمة أولياء الأمور
                        </h1>
                        <p class="text-slate-500 mt-1.5 text-sm md:text-base">
                            إدارة بيانات أولياء الأمور والتواصل معهم بسهولة
                        </p>
                    </div>

                    <Link :href="route('parents.create')">
                        <el-button
                            type="primary"
                            size="large"
                            round
                            class="!rounded-2xl !shadow-lg !shadow-indigo-200/60 hover:!shadow-xl hover:!-translate-y-0.5 transition-all duration-300 !bg-indigo-500 !border-indigo-500 hover:!bg-indigo-600"
                        >
                            <el-icon class="ml-2"><Plus /></el-icon>
                            إضافة ولي أمر جديد
                        </el-button>
                    </Link>
                </header>

                <!-- Glass card container -->
                <div
                    class="backdrop-blur-xl bg-white/70 rounded-3xl shadow-xl shadow-slate-200/50 border border-white/60 p-6 md:p-8 transition-all"
                >
                    <!-- Tabs + Search -->
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                      <div class=" flex d:flex-row justify-between items-start gap-5" >
                              <el-tabs
                            v-model="activeTab"
                            class="soft-tabs flex  gap-2"
                        >
                            <el-tab-pane label="جميع السجلات" name="all" />
                        </el-tabs>
                          <el-tabs
                            v-model="activeTab"
                            class="soft-tabs flex  gap-2"
                        >
                            <el-tab-pane label="المضافون حديثاً" name="recent" />
                        </el-tabs>


                      </div>
                  
                        <el-input
                            v-model="search"
                            placeholder="بحث بالاسم أو رقم الهاتف..."
                            size="large"
                            clearable
                            class="max-w-xs w-full"
                        >
                            <template #prefix>
                                <el-icon><Search /></el-icon>
                            </template>
                        </el-input>
                    </div>

                    <!-- Data Table -->
                    <el-table
                        :data="displayedData"
                        style="width: 100%"
                        highlight-current-row
                        class="soft-table"
                    >
                        <el-table-column prop="id" label="#" width="70" sortable />

                        <el-table-column label="ولي الأمر" min-width="200" sortable-by="user.name">
                            <template #default="scope">
                                <div class="flex items-center gap-4">
                                    <div class="relative">
                                        <el-avatar
                                            :size="48"
                                            :src="getPhotoUrl(scope.row.user.photo)"
                                            class="ring-4 ring-white/80 shadow-md !rounded-full"
                                        >
                                            {{ scope.row.user.name.charAt(1) }}
                                        </el-avatar>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-semibold text-slate-800 text-base">
                                            {{ scope.row.user.name }}
                                        </span>
                                        <span class="text-xs text-slate-400 mt-0.5">
                                            {{ scope.row.user.email }}
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </el-table-column>

                        <el-table-column label="رقم الهاتف" width="180">
                            <template #default="scope">
                                <span
                                    class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-mono bg-slate-100/80 text-slate-700"
                                >
                                    {{ scope.row.user.phone }}
                                </span>
                            </template>
                        </el-table-column>

                        <el-table-column label="العنوان" width="150">
                            <template #default="scope">
                                <span class="text-slate-500">
                                    {{ scope.row.user.address || 'غير محدد' }}
                                </span>
                            </template>
                        </el-table-column>

                        <el-table-column label="الإجراءات" width="200" fixed="right">
                            <template #default="scope">
                                <div class="flex gap-2">
                                    <Link :href="route('parents.edit', scope.row.id)">
                                        <el-tooltip content="تعديل" placement="top">
                                            <el-button
                                                circle
                                                size="small"
                                                class="glass-action-btn !text-indigo-600"
                                            >
                                                <el-icon :size=20><Edit /></el-icon>
                                            </el-button>
                                        </el-tooltip>
                                    </Link>

                                    <Link :href="route('parent.chelderns', scope.row.id)">
                                        <el-tooltip content="عرض الابناء" placement="top">
                                            <el-button
                                                circle
                                                size="small"
                                                class="glass-action-btn !text-sky-600"
                                            >
                                                <el-icon :size=20><View /></el-icon>
                                            </el-button>
                                        </el-tooltip>
                                    </Link>

                                    <el-tooltip content="حذف" placement="top">
                                        <el-button
                                            circle
                                            size="small"
                                            class="glass-action-btn !text-rose-500"
                                            @click="handleDelete(scope.row.id, scope.row.user.name)"
                                        >
                                            <el-icon :size=20><Delete /></el-icon>
                                        </el-button>
                                    </el-tooltip>
                                </div>
                            </template>
                        </el-table-column>

                        <template #empty>
                            <div class="py-16 text-center">
                                <div class="text-5xl mb-4 opacity-30">📭</div>
                                <p class="text-slate-400 text-lg">لا توجد بيانات لعرضها</p>
                                <p class="text-slate-300 text-sm mt-1">جرب تعديل معايير البحث أو التبويب</p>
                            </div>
                        </template>
                    </el-table>

                    <!-- Pagination placeholder (keep existing if any) -->
                    <div v-if="props.parents.links" class="mt-6 flex justify-center">
                        <!-- original pagination -->
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<style scoped>
/* ---------- Noise Texture Background ---------- */
.noise-bg::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
    pointer-events: none;
    z-index: 0;
}

/* ---------- Soft Tabs Override ---------- */
.soft-tabs {
    --el-tabs-header-height: 44px;
    --el-tabs-item-font-size: 15px;
    --el-tabs-item-color: #64748b;
    --el-tabs-item-hover-color: #4f46e5;
    --el-tabs-item-active-color: #4f46e5;
    --el-tabs-underline-color: #4f46e5;
    --el-tabs-underline-height: 3px;
}

:deep(.soft-tabs .el-tabs__item) {
    font-weight: 500;
    padding: 0 20px;
    transition: all 0.2s ease;
    border-radius: 12px 12px 0 0;
}

:deep(.soft-tabs .el-tabs__item.is-active) {
    background: rgba(79, 70, 229, 0.04);
    color: #4f46e5;
}

:deep(.soft-tabs .el-tabs__nav-wrap::after) {
    height: 1px;
    background: rgba(203, 213, 225, 0.5);
}

/* ---------- Soft Table ---------- */
.soft-table {
    --el-table-border-color: transparent;
    --el-table-header-bg-color: transparent;
    --el-table-header-text-color: #475569;
    --el-table-header-font-weight: 600;
    --el-table-row-hover-bg-color: rgba(238, 242, 255, 0.4);
    border-radius: 1rem;
    overflow: hidden;
}

.soft-table :deep(.el-table__header-wrapper) {
    border-bottom: 1px solid rgba(226, 232, 240, 0.6);
}

.soft-table :deep(.el-table__header th) {
    background: transparent;
    font-size: 14px;
    letter-spacing: -0.01em;
}

.soft-table :deep(.el-table__body td) {
    border-bottom: 1px solid rgba(241, 245, 249, 0.8);
}

.soft-table :deep(.el-table__body tr:last-child td) {
    border-bottom: none;
}

.soft-table :deep(.el-table__body tr:hover td) {
    background-color: rgba(238, 242, 255, 0.5) !important;
}

/* ---------- Glass Action Buttons ---------- */
.glass-action-btn {
    --el-button-bg-color: rgba(255, 255, 255, 0.7);
    --el-button-border-color: rgba(203, 213, 225, 0.6);
    --el-button-hover-bg-color: rgba(255, 255, 255, 0.9);
    --el-button-hover-border-color: rgba(148, 163, 184, 0.5);
    --el-button-active-bg-color: rgba(241, 245, 249, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 9999px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02), 0 1px 2px rgba(0, 0, 0, 0.04);
    transition: all 0.2s ease;
}

.glass-action-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.04), 0 2px 4px rgba(0, 0, 0, 0.03);
}

/* ---------- RTL & Component Tweaks ---------- */
:deep(.el-table .cell) {
    text-align: right;
}

:deep(.el-input__wrapper) {
    border-radius: 1rem;
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(226, 232, 240, 0.6);
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
}

:deep(.el-input__wrapper:hover) {
    border-color: rgba(148, 163, 184, 0.5);
}

:deep(.el-input__wrapper.is-focus) {
    border-color: #818cf8;
    box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.15);
}
</style>