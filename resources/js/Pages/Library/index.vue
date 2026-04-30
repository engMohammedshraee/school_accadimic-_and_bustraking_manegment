<script setup>
import { ref, computed, onMounted } from "vue";
import { Head, useForm, router } from "@inertiajs/vue3";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Banner from "@/Components/Banner.vue";

const props = defineProps({
    books: {
        type: Array,
        default: () => [],
    },
});

// State
const searchQuery = ref("");
const stageFilter = ref("");
const gradeFilter = ref("");
const currentPage = ref(1);
const pageSize = ref(10);
const showDeleteModal = ref(false);
const showPreviewModal = ref(false);
const selectedBook = ref(null);
const previewBook = ref(null);

// Computed Properties
const uniqueStages = computed(() => {
    const stages = props.books.map((book) => book.stage?.id).filter(Boolean);
    return [...new Set(stages)].length;
});

const uniqueSections = computed(() => {
    const sections = props.books
        .map((book) => book.section?.id)
        .filter(Boolean);
    return [...new Set(sections)].length;
});

const uniqueTeachers = computed(() => {
    const teachers = props.books
        .map((book) => book.teacher?.id)
        .filter(Boolean);
    return [...new Set(teachers)].length;
});

const uniqueStageList = computed(() => {
    const stages = props.books
        .map((book) => book.stage)
        .filter((stage) => stage)
        .filter(
            (stage, index, self) =>
                self.findIndex((s) => s.id === stage.id) === index,
        );
    return stages;
});

const uniqueGradeList = computed(() => {
    const grades = props.books
        .map((book) => book.grade)
        .filter((grade) => grade)
        .filter(
            (grade, index, self) =>
                self.findIndex((g) => g.id === grade.id) === index,
        );
    return grades;
});

const filteredBooks = computed(() => {
    let filtered = props.books;

    // Apply search filter
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        filtered = filtered.filter(
            (book) =>
                book.title.toLowerCase().includes(query) ||
                book.file_name.toLowerCase().includes(query) ||
                book.teacher?.user?.name?.toLowerCase().includes(query),
        );
    }

    // Apply stage filter
    if (stageFilter.value) {
        filtered = filtered.filter(
            (book) => book.stage?.id == stageFilter.value,
        );
    }

    // Apply grade filter
    if (gradeFilter.value) {
        filtered = filtered.filter(
            (book) => book.grade?.id == gradeFilter.value,
        );
    }

    return filtered;
});

const paginatedBooks = computed(() => {
    const start = (currentPage.value - 1) * pageSize.value;
    const end = start + pageSize.value;
    return filteredBooks.value.slice(start, end);
});

const totalPages = computed(() => {
    return Math.ceil(filteredBooks.value.length / pageSize.value);
});

const visiblePages = computed(() => {
    const pages = [];
    const maxVisible = 5;

    if (totalPages.value <= maxVisible) {
        for (let i = 1; i <= totalPages.value; i++) {
            pages.push(i);
        }
    } else {
        const half = Math.floor(maxVisible / 2);
        let start = Math.max(1, currentPage.value - half);
        let end = Math.min(totalPages.value, start + maxVisible - 1);

        if (end - start + 1 < maxVisible) {
            start = Math.max(1, end - maxVisible + 1);
        }

        for (let i = start; i <= end; i++) {
            pages.push(i);
        }
    }

    return pages;
});

// Methods
const confirmDelete = (book) => {
    selectedBook.value = book;
    showDeleteModal.value = true;
};

const deleteBook = () => {
    if (selectedBook.value) {
        router.delete(route("library.destroy", selectedBook.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                showDeleteModal.value = false;
                selectedBook.value = null;
            },
        });
    }
};

const viewFile = (book) => {
    previewBook.value = book;
    showPreviewModal.value = true;
};

const getFileUrl = (book) => {
    // افترض أن الملفات مخزنة في مسار storage
    return `/storage/uploads/${book.file_name}`;
};

const getFileExtension = (filename) => {
    if (!filename) return "غير معروف";
    return filename.split(".").pop().toUpperCase();
};

// Reset page when filters change
const resetPagination = () => {
    currentPage.value = 1;
};

// Watch filters
watch([searchQuery, stageFilter, gradeFilter], resetPagination);

// Import watch if not available
import { watch } from "vue";
</script>

<template>

    <Head title="المكتبة" />
    <DashboardLayouts>
        <Banner></Banner>
        <div dir="rtl">
            <!-- Header -->
            <div class="bg-white shadow">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">
                                مكتبة الملفات
                            </h2>
                            <p class="mt-2 text-sm text-gray-600">
                                إدارة وتنظيم جميع الملفات والمستندات الدراسية
                            </p>
                        </div>
                        <div class="flex space-x-3 rtl:space-x-reverse">
                            <a :href="route('library.create')"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                إضافة ملف جديد
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white overflow-hidden shadow rounded-lg">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="mr-5 flex-1">
                                        <dt class="text-sm font-medium text-gray-500 truncate">
                                            إجمالي الملفات
                                        </dt>
                                        <dd class="text-2xl font-semibold text-gray-900">
                                            {{ books.length }}
                                        </dd>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow rounded-lg">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 14l9-5-9-5-9 5 9 5z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="mr-5 flex-1">
                                        <dt class="text-sm font-medium text-gray-500 truncate">
                                            عدد المراحل
                                        </dt>
                                        <dd class="text-2xl font-semibold text-gray-900">
                                            {{ uniqueStages }}
                                        </dd>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow rounded-lg">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="mr-5 flex-1">
                                        <dt class="text-sm font-medium text-gray-500 truncate">
                                            عدد الشعب
                                        </dt>
                                        <dd class="text-2xl font-semibold text-gray-900">
                                            {{ uniqueSections }}
                                        </dd>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow rounded-lg">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="mr-5 flex-1">
                                        <dt class="text-sm font-medium text-gray-500 truncate">
                                            عدد المدرسين
                                        </dt>
                                        <dd class="text-2xl font-semibold text-gray-900">
                                            {{ uniqueTeachers }}
                                        </dd>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Search and Filters -->
                    <div class="mb-6 bg-white shadow rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <!-- Search -->
                            <div class="md:col-span-2">
                                <div class="relative">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <input v-model="searchQuery" type="search"
                                        class="block w-full pr-10 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                        placeholder="ابحث عن ملف..." />
                                </div>
                            </div>

                            <!-- Stage Filter -->
                            <div>
                                <select v-model="stageFilter"
                                    class="block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <option value="">جميع المراحل</option>
                                    <option v-for="stage in uniqueStageList" :key="stage.id" :value="stage.id">
                                        {{ stage.name }}
                                    </option>
                                </select>
                            </div>

                            <!-- Grade Filter -->
                            <div>
                                <select v-model="gradeFilter"
                                    class="block w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <option value="">جميع الصفوف</option>
                                    <option v-for="grade in uniqueGradeList" :key="grade.id" :value="grade.id">
                                        {{ grade.name }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Books Table -->
                    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                        <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                قائمة الملفات
                            </h3>
                            <div class="text-sm text-gray-500">
                                عرض {{ filteredBooks.length }} من
                                {{ books.length }} ملف
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col"
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            #
                                        </th>
                                        <th scope="col"
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            اسم الملف
                                        </th>
                                        <th scope="col"
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            المعلم
                                        </th>
                                        <th scope="col"
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            المرحلة
                                        </th>
                                        <th scope="col"
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            الصف
                                        </th>
                                        <th scope="col"
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            الشعبة
                                        </th>
                                        <th scope="col"
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            العمليات
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="(book, index) in filteredBooks" :key="book.id"
                                        class="hover:bg-gray-50 transition-colors duration-150">
                                        <!-- Index -->
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-center">
                                            {{ index + 1 }}
                                        </td>

                                        <!-- File Name with Icon -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div class="relative">
                                                    <img  class="w-14 h-14 rounded-2xl border-4 border-white dark:border-gray-800 shadow-lg"
                                                        :src="book.file_name
                                                                ? '/storage/' +
                                                                book.file_name
                                                                : '/images/default-avatar.png'
                                                            " alt="صورة الطالب" />
                                                </div>
      
                                                <div class="text-right">
                                                  
                                                   
                                                      <div class="text-sm font-medium text-gray-900">
                                                         <a :href="'/storage/' + book.file_name" >{{ book.title }}</a><br>
                                                         <a :href="'/storage/' + book.file_name" download >تحميل</a> 

                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Teacher -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div v-if="book.teacher" class="flex items-center justify-end">
                                                <div class="text-right ml-3">
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{
                                                            book.teacher.user
                                                                ?.name ||
                                                            "غير محدد"
                                                        }}
                                                    </div>
                                                    <div class="text-xs text-gray-500">
                                                        {{
                                                            book.teacher.user
                                                                ?.email || ""
                                                        }}
                                                    </div>
                                                </div>
                                                <div
                                                    class="flex-shrink-0 h-8 w-8 bg-purple-100 rounded-full flex items-center justify-center">
                                                    <svg class="h-4 w-4 text-purple-600" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div v-else class="text-sm text-gray-400 text-center">
                                                بدون معلم
                                            </div>
                                        </td>

                                        <!-- Stage -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div v-if="book.stage" class="flex items-center justify-end">
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    {{ book.stage.name }}
                                                </span>
                                            </div>
                                            <div v-else class="text-sm text-gray-400">
                                                -
                                            </div>
                                        </td>

                                        <!-- Grade -->
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                            {{ book.grade?.name || "-" }}
                                        </td>

                                        <!-- Section -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div v-if="book.section" class="flex items-center justify-end">
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    {{ book.section.name }}
                                                </span>
                                            </div>
                                            <div v-else class="text-sm text-gray-400">
                                                -
                                            </div>
                                        </td>

                                        <!-- Actions -->
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center justify-end space-x-3 rtl:space-x-reverse">
                                                <!-- View/Download Button -->
                                                <button @click="viewFile(book)"
                                                    class="text-blue-600 hover:text-blue-900">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </button>

                                                <!-- Edit Button -->
                                                <a :href="route(
                                                    'library.edit',
                                                    book.id,
                                                )
                                                    " class="text-green-600 hover:text-green-900">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </a>

                                                <!-- Delete Button -->
                                                <button @click="confirmDelete(book)"
                                                    class="text-red-600 hover:text-red-900">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Empty State -->
                        <div v-if="filteredBooks.length === 0" class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">
                                لا توجد ملفات
                            </h3>
                            <!-- <p class="mt-1 text-sm text-gray-500">
                                {{ searchQuery || stageFilter || gradeFilter ? 'لم يتم العثور على ملفات تطابق معاي البحث :'ابدأ بإضافة ملف جديد' }}
                            </p> -->
                            <div class="mt-6">
                                <a :href="route('library.create')"
                                    class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    إضافة ملف جديد
                                </a>
                            </div>
                        </div>

                        <!-- Pagination -->
                        <div v-if="filteredBooks.length > 0"
                            class="px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                            <div class="flex-1 flex justify-between sm:hidden">
                                <button @click="
                                    currentPage = Math.max(
                                        1,
                                        currentPage - 1,
                                    )
                                    " :disabled="currentPage === 1"
                                    class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                                    السابق
                                </button>
                                <button @click="
                                    currentPage = Math.min(
                                        totalPages,
                                        currentPage + 1,
                                    )
                                    " :disabled="currentPage === totalPages"
                                    class="mr-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                                    التالي
                                </button>
                            </div>
                            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-700">
                                        عرض
                                        <span class="font-medium">{{
                                            (currentPage - 1) * pageSize + 1
                                            }}</span>
                                        إلى
                                        <span class="font-medium">{{
                                            Math.min(
                                                currentPage * pageSize,
                                                filteredBooks.length,
                                            )
                                        }}</span>
                                        من
                                        <span class="font-medium">{{
                                            filteredBooks.length
                                            }}</span>
                                        نتيجة
                                    </p>
                                </div>
                                <div>
                                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px"
                                        aria-label="Pagination">
                                        <button @click="
                                            currentPage = Math.max(
                                                1,
                                                currentPage - 1,
                                            )
                                            " :disabled="currentPage === 1"
                                            class="relative inline-flex items-center px-2 py-2 rounded-r-lg border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>

                                        <template v-for="page in visiblePages" :key="page">
                                            <button @click="currentPage = page" :class="currentPage === page
                                                    ? 'z-10 bg-blue-50 border-blue-500 text-blue-600'
                                                    : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
                                                "
                                                class="relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                                {{ page }}
                                            </button>
                                        </template>

                                        <button @click="
                                            currentPage = Math.min(
                                                totalPages,
                                                currentPage + 1,
                                            )
                                            " :disabled="currentPage === totalPages
                                                "
                                            class="relative inline-flex items-center px-2 py-2 rounded-l-lg border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 19l-7-7 7-7" />
                                            </svg>
                                        </button>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div v-if="showDeleteModal" class="fixed z-10 inset-0 overflow-y-auto">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <div
                        class="inline-block align-bottom bg-white rounded-lg text-right overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div
                                    class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:mt-0 sm:mr-4 sm:text-right">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        تأكيد الحذف
                                    </h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500">
                                            هل أنت متأكد من رغبتك في حذف الملف
                                            <span class="font-semibold">"{{
                                                selectedBook?.title
                                            }}"</span>؟
                                            <br />
                                            هذا الإجراء لا يمكن التراجع عنه.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button @click="deleteBook" type="button"
                                class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                                حذف
                            </button>
                            <button @click="showDeleteModal = false" type="button"
                                class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                إلغاء
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- File Preview Modal -->
            <div v-if="showPreviewModal" class="fixed z-10 inset-0 overflow-y-auto">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                        @click="showPreviewModal = false"></div>

                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <div
                        class="inline-block align-bottom bg-white rounded-lg text-right overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">
                                    {{ previewBook?.title }}
                                </h3>
                                <button @click="showPreviewModal = false" class="text-gray-400 hover:text-gray-500">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="mt-4">
                                <!-- File Preview Content -->
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600">
                                        {{ previewBook?.file_name }}
                                    </p>
                                    <div class="mt-6">
                                        <a :href="route(
                                            'downloadAttachment',
                                            previewBook.id,
                                        )
                                            "
                                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                            تحميل الملف
                                        </a>
                                    </div>
                                </div>

                                <!-- File Info -->
                                <div class="mt-6 grid grid-cols-2 gap-4">
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <p class="text-sm text-gray-500">
                                            نوع الملف
                                        </p>
                                        <p class="text-sm font-medium text-gray-900">
                                            {{
                                                getFileExtension(
                                                    previewBook?.file_name,
                                                )
                                            }}
                                        </p>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <p class="text-sm text-gray-500">
                                            المعلم
                                        </p>
                                        <!-- <p class="text-sm font-medium text-gray-900">
                                            {{ previewBook?.teacher?.user?.name
                                                || 'غير
                                            محدد' }}
                                        </p> -->
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <p class="text-sm text-gray-500">
                                            المرحلة
                                        </p>
                                        <p class="text-sm font-medium text-gray-900">
                                            {{
                                                previewBook?.stage?.name || "-"
                                            }}
                                        </p>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <p class="text-sm text-gray-500">
                                            الصف والشعبة
                                        </p>
                                        <p class="text-sm font-medium text-gray-900">
                                            {{
                                                previewBook?.grade?.name || "-"
                                            }}
                                            -
                                            {{
                                                previewBook?.section?.name ||
                                                "-"
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button @click="showPreviewModal = false" type="button"
                                class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                إغلاق
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<style scoped>
/* Custom styles */
.hover\:bg-gray-50:hover {
    background-color: #f9fafb;
}

.transition-colors {
    transition-property: background-color, border-color, color, fill, stroke;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}

.max-w-xs {
    max-width: 20rem;
}

/* Responsive table */
@media (max-width: 640px) {
    .overflow-x-auto {
        -webkit-overflow-scrolling: touch;
    }
}
</style>
