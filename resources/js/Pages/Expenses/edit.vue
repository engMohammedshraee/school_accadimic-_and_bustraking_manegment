<template>
    <DashboardLayouts>
        <Banner></Banner>

    <div dir="rtl" class="min-h-screen bg-gradient-to-br from-gray-50 to-amber-50/20 p-4 md:p-6">
        <div class="max-w-6xl mx-auto">
            
            <!-- Header -->
            <div class="mb-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <Link 
                                :href="route('expenses.index')"
                                class="p-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors"
                            >
                                <el-icon :size="20" class="text-gray-600">
                                    <ArrowRight />
                                </el-icon>
                            </Link>
                            <div class="p-2 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl shadow-md">
                                <el-icon :size="24" color="white">
                                    <EditPen />
                                </el-icon>
                            </div>
                            <div>
                                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 bg-gradient-to-r from-gray-900 to-amber-700 bg-clip-text text-transparent">
                                    تعديل سند صرف
                                </h1>
                                <p class="text-gray-600 mt-1 text-sm md:text-base">تعديل بيانات سند الصرف المالي</p>
                            </div>
                        </div>
                        
                        <div class="mt-3 flex items-center gap-3">
                            <div v-if="expenses" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-gray-100 to-gray-200 rounded-xl">
                                <span class="text-sm font-medium text-gray-600">رقم السند:</span>
                                <span class="text-sm font-bold text-gray-900">#{{ expenses.id }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <div class="text-sm text-gray-600 bg-white/80 backdrop-blur-sm px-4 py-2 rounded-xl border border-gray-200">
                            <span class="font-bold text-red-600">{{ formatCurrency(expenses?.amount || 0) }}</span>
                        </div>
                        <div class="text-sm text-gray-600 bg-white/80 backdrop-blur-sm px-4 py-2 rounded-xl border border-gray-200">
                            <span class="font-bold text-blue-600">{{ expenses?.student?.user?.name || 'غير محدد' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Student Info -->
                <div class="bg-gradient-to-r from-white to-blue-50 rounded-2xl shadow-lg p-6 mb-6 border border-blue-200">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg">
                                <el-icon :size="20" color="white">
                                    <User />
                                </el-icon>
                            </div>
                            <h3 class="text-lg font-bold text-blue-900">معلومات الطالب</h3>
                        </div>
                        <span class="text-sm font-medium text-gray-500">رقم الطالب: {{ expenses?.student?.id }}</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Student Card -->
                        <div class="flex items-center gap-3 p-4 bg-white rounded-xl border border-blue-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                                <span class="text-white font-bold text-lg">
                                    {{ getInitials(expenses?.student?.user?.name) }}
                                </span>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-gray-900">{{ expenses?.student?.user?.name }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ expenses?.student?.email || 'لا يوجد بريد' }}</p>
                            </div>
                        </div>
                        
                        <!-- Grade Info -->
                        <div class="p-4 bg-white rounded-xl border border-blue-100">
                            <p class="text-sm text-gray-500 mb-2">الصف الدراسي</p>
                            <p class="text-sm font-bold text-gray-900">{{ expenses?.student?.grade?.name || 'غير محدد' }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ expenses?.student?.classroom?.name || 'غير محدد' }}</p>
                        </div>
                        
                        <!-- Transaction Info -->
                        <div class="p-4 bg-white rounded-xl border border-blue-100">
                            <p class="text-sm text-gray-500 mb-2">معلومات المعاملة</p>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-gray-600">تاريخ الإنشاء:</span>
                                <span class="text-xs text-gray-500">{{ formatDate(expenses?.created_at) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-600">آخر تحديث:</span>
                                <span class="text-xs text-gray-500">{{ formatDate(expenses?.updated_at) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Steps -->
                <div class="bg-white rounded-2xl shadow-md p-4 mb-6 border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-bold">1</span>
                            </div>
                            <span class="text-sm font-medium text-emerald-700">بيانات السند</span>
                        </div>
                        
                        <div class="h-1 w-8 bg-gray-200 rounded-full"></div>
                        
                        <div class="flex items-center gap-2">
                            <div :class="['w-8 h-8 rounded-full flex items-center justify-center', 
                                        form.isDirty ? 'bg-gradient-to-r from-amber-500 to-orange-500' : 'bg-gray-200']">
                                <span :class="['text-sm font-bold', form.isDirty ? 'text-white' : 'text-gray-500']">2</span>
                            </div>
                            <span :class="['text-sm font-medium', form.isDirty ? 'text-amber-700' : 'text-gray-500']">التأكيد</span>
                        </div>
                        
                        <div class="h-1 w-8 bg-gray-200 rounded-full"></div>
                        
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold text-gray-500">3</span>
                            </div>
                            <span class="text-sm font-medium text-gray-500">الإنجاز</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Form -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Changes Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">ملخص التعديلات</h3>
                        
                        <!-- Original Values -->
                        <div class="mb-6">
                            <h4 class="text-sm font-medium text-gray-500 mb-3">القيم الأصلية:</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                                    <span class="text-sm text-gray-600">المبلغ</span>
                                    <span class="font-medium text-gray-900">{{ formatCurrency(originalValues.amount) }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                                    <span class="text-sm text-gray-600">التاريخ</span>
                                    <span class="text-sm text-gray-900">{{ formatDate(originalValues.date) }}</span>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600 block mb-1">الوصف</span>
                                    <p class="text-sm text-gray-900 line-clamp-3">{{ originalValues.description || 'لا يوجد وصف' }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- New Values -->
                        <div class="mb-6">
                            <h4 class="text-sm font-medium text-emerald-600 mb-3">القيم الجديدة:</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                                    <span class="text-sm text-gray-600">المبلغ</span>
                                    <span :class="['font-medium', hasAmountChanged ? 'text-emerald-700' : 'text-gray-900']">
                                        {{ formatCurrency(form.amount) }}
                                        <span v-if="hasAmountChanged" class="text-xs">
                                            ({{ amountDifference > 0 ? '↑' : '↓' }} {{ formatCurrency(Math.abs(amountDifference)) }})
                                        </span>
                                    </span>
                                </div>
                                
                                <div class="flex justify-between items-center pb-2 border-b border-gray-100">
                                    <span class="text-sm text-gray-600">التاريخ</span>
                                    <span :class="['text-sm', hasDateChanged ? 'text-emerald-700' : 'text-gray-900']">
                                        {{ formatDate(form.date) }}
                                    </span>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600 block mb-1">الوصف</span>
                                    <p :class="['text-sm line-clamp-3', hasDescriptionChanged ? 'text-emerald-700' : 'text-gray-900']">
                                        {{ form.description || 'لا يوجد وصف' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Changes Impact -->
                        <div v-if="hasChanges" class="p-4 bg-gradient-to-r from-emerald-50 to-green-50 rounded-lg border border-emerald-200">
                            <h4 class="text-sm font-semibold text-emerald-800 mb-2">تأثير التعديلات:</h4>
                            <ul class="space-y-1 text-sm text-emerald-700">
                                <li v-if="hasAmountChanged" class="flex items-center gap-2">
                                    <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                                    <span>تعديل المبلغ</span>
                                </li>
                                <li v-if="hasDateChanged" class="flex items-center gap-2">
                                    <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                                    <span>تغيير التاريخ</span>
                                </li>
                                <li v-if="hasDescriptionChanged" class="flex items-center gap-2">
                                    <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                                    <span>تحديث الوصف</span>
                                </li>
                            </ul>
                            <div class="mt-3 pt-3 border-t border-emerald-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-emerald-800">التغيير في المبلغ:</span>
                                    <span :class="['text-sm font-bold', amountDifference > 0 ? 'text-red-600' : 'text-emerald-600']">
                                        {{ amountDifference > 0 ? '+' : '' }}{{ formatCurrency(amountDifference) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- No Changes -->
                        <div v-else class="text-center py-4 text-gray-500">
                            <el-icon :size="24" class="text-gray-400 mb-2">
                                <Document />
                            </el-icon>
                            <p class="text-sm">لم تقم بإجراء أي تعديلات</p>
                        </div>
                    </div>
                </div>
                
                <!-- Form Section -->
                <div class="lg:col-span-2">
                    <form @submit.prevent="submitForm">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                            <!-- Form Header -->
                            <div class="px-6 py-4 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-amber-200">
                                <div class="flex items-center gap-3">
                                    <el-icon :size="20" class="text-amber-600">
                                        <EditPen />
                                    </el-icon>
                                    <h3 class="text-lg font-semibold text-amber-900">تعديل بيانات السند</h3>
                                </div>
                            </div>
                            
                            <!-- Form Content -->
                            <div class="p-6">
                                <div class="space-y-6">
                                    <!-- Amount Section -->
                                    <div class="bg-gradient-to-r from-red-50 to-orange-50 rounded-xl p-5 border border-red-200">
                                        <div class="flex items-center gap-3 mb-4">
                                            <el-icon :size="20" class="text-red-600">
                                                <Money />
                                            </el-icon>
                                            <h4 class="text-lg font-bold text-red-900">المبلغ المالي</h4>
                                        </div>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <!-- Amount -->
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-3">
                                                    <span class="flex items-center gap-2">
                                                        <el-icon :size="18" class="text-gray-500">
                                                            <Coin />
                                                        </el-icon>
                                                        مبلغ الصرف (ر.س)
                                                    </span>
                                                </label>
                                                <div class="relative">
                                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                                        <span class="text-gray-500 font-medium">ر.س</span>
                                                    </div>
                                                    <input
                                                        type="number"
                                                        v-model="form.amount"
                                                        required
                                                        min="0"
                                                        step="0.01"
                                                        placeholder="0.00"
                                                        :class="['w-full pr-16 pl-4 py-3 bg-white border-2 rounded-xl focus:ring-2 focus:ring-red-200 transition-all duration-300',
                                                                 form.errors.amount ? 'border-red-300 focus:border-red-500' : 'border-gray-200 focus:border-red-500']"
                                                    />
                                                    
                                                    <!-- Amount Change Indicator -->
                                                    <div v-if="hasAmountChanged" class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                                        <span :class="['text-xs font-bold px-2 py-1 rounded-full', 
                                                                   amountDifference > 0 ? 'bg-red-100 text-red-800' : 'bg-emerald-100 text-emerald-800']">
                                                            {{ amountDifference > 0 ? 'زيادة' : 'نقصان' }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <p v-if="form.errors.amount" class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                                    <el-icon :size="16">
                                                        <Warning />
                                                    </el-icon>
                                                    {{ form.errors.amount }}
                                                </p>
                                                <div class="mt-2 text-sm text-gray-500">
                                                    المبلغ الأصلي: <span class="font-medium">{{ formatCurrency(originalValues.amount) }}</span>
                                                </div>
                                            </div>

                                            <!-- Date -->
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-3">
                                                    <span class="flex items-center gap-2">
                                                        <el-icon :size="18" class="text-gray-500">
                                                            <Calendar />
                                                        </el-icon>
                                                        تاريخ السند
                                                    </span>
                                                </label>
                                                <input
                                                    type="date"
                                                    v-model="form.date"
                                                    required
                                                    :class="['w-full px-4 py-3 bg-white border-2 rounded-xl focus:ring-2 focus:ring-red-200 transition-all duration-300',
                                                             form.errors.date ? 'border-red-300 focus:border-red-500' : 'border-gray-200 focus:border-red-500']"
                                                />
                                                <p v-if="form.errors.date" class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                                    <el-icon :size="16">
                                                        <Warning />
                                                    </el-icon>
                                                    {{ form.errors.date }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Description Section -->
                                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-5 border border-gray-200">
                                        <div class="flex items-center gap-3 mb-4">
                                            <el-icon :size="20" class="text-gray-600">
                                                <Document />
                                            </el-icon>
                                            <h4 class="text-lg font-bold text-gray-900">وصف السند</h4>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                                <span class="flex items-center gap-2">
                                                    <el-icon :size="18" class="text-gray-500">
                                                        <Edit />
                                                    </el-icon>
                                                    الوصف التفصيلي
                                                </span>
                                            </label>
                                            <div class="relative">
                                                <textarea
                                                    v-model="form.description"
                                                    rows="4"
                                                    placeholder="أدخل وصفاً مفصلاً لسبب الصرف..."
                                                    :maxlength="500"
                                                    :class="['w-full px-4 py-3 bg-white border-2 rounded-xl focus:ring-2 focus:ring-red-200 transition-all duration-300 resize-none',
                                                             form.errors.description ? 'border-red-300 focus:border-red-500' : 'border-gray-200 focus:border-red-500']"
                                                ></textarea>
                                                <div class="absolute bottom-2 left-2 text-xs text-gray-400">
                                                    {{ form.description?.length || 0 }}/500
                                                </div>
                                            </div>
                                            <p v-if="form.errors.description" class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                                <el-icon :size="16">
                                                    <Warning />
                                                </el-icon>
                                                {{ form.errors.description }}
                                            </p>
                                            
                                            <!-- Quick Descriptions -->
                                            <div class="mt-4">
                                                <p class="text-sm text-gray-600 mb-2">أوصاف شائعة:</p>
                                                <div class="flex flex-wrap gap-2">
                                                    <button
                                                        type="button"
                                                        v-for="desc in commonDescriptions"
                                                        :key="desc"
                                                        @click="form.description = desc"
                                                        class="text-xs px-3 py-2 bg-red-50 text-red-800 rounded-lg hover:bg-red-100 transition-colors duration-200 border border-red-100"
                                                    >
                                                        {{ desc }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Impact Summary -->
                                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-5 border border-blue-200">
                                        <div class="flex items-center gap-3 mb-4">
                                            <el-icon :size="20" class="text-blue-600">
                                                <Scale />
                                            </el-icon>
                                            <h4 class="text-lg font-bold text-blue-900">تأثير التعديل</h4>
                                        </div>
                                        
                                        <div class="bg-white rounded-lg p-4 border border-blue-100">
                                            <div class="space-y-4">
                                                <!-- Amount Comparison -->
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div class="p-3 rounded border border-blue-100">
                                                        <p class="text-xs text-gray-500 mb-1">قبل التعديل</p>
                                                        <p class="text-sm font-bold text-gray-900">{{ formatCurrency(originalValues.amount) }}</p>
                                                    </div>
                                                    <div class="p-3 rounded border" :class="hasAmountChanged ? 'border-emerald-200 bg-emerald-50' : 'border-blue-100'">
                                                        <p class="text-xs text-gray-500 mb-1">بعد التعديل</p>
                                                        <p class="text-sm font-bold" :class="hasAmountChanged ? 'text-emerald-600' : 'text-gray-900'">
                                                            {{ formatCurrency(form.amount) }}
                                                        </p>
                                                    </div>
                                                </div>
                                                
                                                <!-- Difference -->
                                                <div class="pt-4 border-t border-blue-200">
                                                    <div class="flex justify-between items-center">
                                                        <span class="text-sm font-medium text-blue-800">الفرق في المبلغ:</span>
                                                        <span :class="['text-lg font-bold', 
                                                                   amountDifference === 0 ? 'text-gray-600' : 
                                                                   amountDifference > 0 ? 'text-red-600' : 'text-emerald-600']">
                                                            {{ amountDifference > 0 ? '+' : '' }}{{ formatCurrency(amountDifference) }}
                                                        </span>
                                                    </div>
                                                    <p v-if="amountDifference !== 0" class="text-xs text-gray-500 mt-2">
                                                        {{ amountDifference > 0 ? 
                                                            'سيزيد مبلغ الصرف بهذا المبلغ' : 
                                                            'ستقل قيمة الصرف بهذا المبلغ' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Form Actions -->
                                <div class="mt-8 pt-6 border-t border-gray-200">
                                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            <div v-if="form.processing" class="flex items-center gap-2 text-sm text-gray-600">
                                                <div class="w-4 h-4 border-2 border-red-500 border-t-transparent rounded-full animate-spin"></div>
                                                جاري حفظ التعديلات...
                                            </div>
                                            
                                            <div v-if="form.recentlySuccessful" class="flex items-center gap-2 text-sm text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg">
                                                <el-icon :size="16">
                                                    <CircleCheck />
                                                </el-icon>
                                                تم حفظ التعديلات بنجاح!
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center gap-3">
                                            <button
                                                type="button"
                                                @click="confirmDelete"
                                                class="px-4 py-2.5 text-sm font-medium text-red-700 bg-red-50 border border-red-200 rounded-xl hover:bg-red-100 hover:shadow-md transition-all duration-300 flex items-center gap-2"
                                            >
                                                <el-icon :size="16">
                                                    <Delete />
                                                </el-icon>
                                                حذف السند
                                            </button>
                                            
                                            <button
                                                type="button"
                                                @click="resetForm"
                                                :disabled="!hasChanges || form.processing"
                                                :class="['px-4 py-2.5 text-sm font-medium rounded-xl border transition-all duration-300',
                                                         !hasChanges || form.processing 
                                                         ? 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed'
                                                         : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50 hover:shadow-md']"
                                            >
                                                إعادة تعيين
                                            </button>
                                            
                                            <button
                                                type="submit"
                                                :disabled="form.processing || !hasChanges"
                                                :class="['px-5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 flex items-center gap-2',
                                                         form.processing || !hasChanges
                                                         ? 'bg-gradient-to-r from-gray-400 to-gray-500 text-white cursor-not-allowed'
                                                         : 'bg-gradient-to-r from-red-500 to-orange-500 text-white hover:from-red-600 hover:to-orange-600 hover:shadow-lg']"
                                            >
                                                <el-icon v-if="form.processing" :size="18" class="animate-spin">
                                                    <Loading />
                                                </el-icon>
                                                <el-icon v-else :size="18">
                                                    <CircleCheck />
                                                </el-icon>
                                                {{ form.processing ? 'جاري الحفظ...' : 'حفظ التعديلات' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="p-2 bg-gradient-to-r from-red-500 to-pink-500 rounded-lg">
                            <el-icon :size="24" color="white">
                                <Warning />
                            </el-icon>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">تأكيد الحذف</h3>
                            <p class="text-sm text-gray-600">هل أنت متأكد من حذف هذا السند؟</p>
                        </div>
                    </div>
                    
                    <div class="bg-red-50 rounded-xl p-4 mb-6 border border-red-200">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">رقم السند:</span>
                                <span class="text-sm font-bold text-gray-900">#{{ expenses?.id }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">الطالب:</span>
                                <span class="text-sm font-bold text-gray-900">{{ expenses?.student?.user?.name || 'غير محدد' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">المبلغ:</span>
                                <span class="text-sm font-bold text-red-700">{{ formatCurrency(expenses?.amount || 0) }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <p class="text-sm text-red-600 mb-6">
                        ⚠️ تحذير: هذا الإجراء لا يمكن التراجع عنه. سيتم حذف السند ومعالجة الحساب المرتبط به.
                    </p>
                    
                    <div class="flex items-center justify-end gap-3">
                        <button
                            @click="showDeleteModal = false"
                            class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-all duration-300"
                        >
                            إلغاء
                        </button>
                        
                        <button
                            @click="deleteExpense"
                            :disabled="deleting"
                            :class="['px-5 py-2.5 text-sm font-medium text-white rounded-xl transition-all duration-300 flex items-center gap-2',
                                     deleting 
                                     ? 'bg-gradient-to-r from-red-400 to-pink-400 cursor-not-allowed'
                                     : 'bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 hover:shadow-lg']"
                        >
                            <el-icon v-if="deleting" :size="18" class="animate-spin">
                                <Loading />
                            </el-icon>
                            <el-icon v-else :size="18">
                                <Delete />
                            </el-icon>
                            {{ deleting ? 'جاري الحذف...' : 'نعم، احذف السند' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </DashboardLayouts>

</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Link, useForm, router } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'
// import { 
//     EditPen, ArrowRight, User, Money, Coin, Calendar, Edit,
//     Document, Warning, CircleCheck, Loading, Delete,
//     Document as DocIcon
// } from '@element-plus/icons-vue'

const props = defineProps({
    expenses: {
        type: Object,
        default: () => ({})
    }
})

// State
const showDeleteModal = ref(false)
const deleting = ref(false)

// Store original values
const originalValues = ref({
    amount: props.expenses?.amount || 0,
    date: props.expenses?.date || '',
    description: props.expenses?.description || ''
})

// Initialize form
const form = useForm({
    amount: originalValues.value.amount,
    date: originalValues.value.date,
    description: originalValues.value.description
})

// Common descriptions
const commonDescriptions = [
    'رسوم التسجيل والنشاط',
    'شراء كتب ومقررات دراسية',
    'مصاريف الرحلات التعليمية',
    'رسوم الاختبارات والتقييم',
    'مصاريف الأنشطة الرياضية',
    'تجهيزات معمل وحاسوب',
    'مصاريف صيانة وتجهيزات',
    'مكافآت وتحفيزات طلابية'
]

// Computed properties
const hasAmountChanged = computed(() => {
    return parseFloat(form.amount) !== parseFloat(originalValues.value.amount)
})

const hasDateChanged = computed(() => {
    return form.date !== originalValues.value.date
})

const hasDescriptionChanged = computed(() => {
    return form.description !== originalValues.value.description
})

const hasChanges = computed(() => {
    return hasAmountChanged.value || hasDateChanged.value || hasDescriptionChanged.value
})

const amountDifference = computed(() => {
    const newAmount = parseFloat(form.amount) || 0
    const originalAmount = parseFloat(originalValues.value.amount) || 0
    return newAmount - originalAmount
})

// Methods
const formatCurrency = (amount) => {
    if (!amount && amount !== 0) return '0.00 ر.س'
    return new Intl.NumberFormat('ar-SA', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount) + ' ر.س'
}

const formatDate = (date) => {
    if (!date) return '--'
    const d = new Date(date)
    return d.toLocaleDateString('ar-SA')
}

const getInitials = (name) => {
    if (!name) return '?'
    return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2)
}

const resetForm = () => {
    form.amount = originalValues.value.amount
    form.date = originalValues.value.date
    form.description = originalValues.value.description
}

const submitForm = () => {
    if (!hasChanges.value) return
    
    form.put(route('expenses.update', props.expenses?.id), {
        preserveScroll: true,
        onSuccess: () => {
            // Update original values after successful update
            originalValues.value = {
                amount: form.amount,
                date: form.date,
                description: form.description
            }
        }
    })
}

const confirmDelete = () => {
    showDeleteModal.value = true
}

const deleteExpense = () => {
    if (!props.expenses?.id) return
    
    deleting.value = true
    
    router.delete(route('expenses.destroy', props.expenses.id), {
        preserveScroll: false,
        onSuccess: () => {
            showDeleteModal.value = false
            deleting.value = false
        },
        onError: () => {
            deleting.value = false
        }
    })
}

// Lifecycle
onMounted(() => {
    console.log('Expense data for edit:', props.expenses)
})
</script>

<style scoped>
/* تحسين responsive */
@media (max-width: 768px) {
    .grid-cols-1 {
        grid-template-columns: 1fr;
    }
    
    .lg\:grid-cols-3 {
        grid-template-columns: 1fr;
    }
    
    .md\:grid-cols-2 {
        grid-template-columns: 1fr;
    }
    
    .lg\:grid-cols-2 {
        grid-template-columns: 1fr;
    }
}

/* منع scroll أفقي */
body {
    overflow-x: hidden;
}

/* تحسين مظهر الخطوط المقطوعة */
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* تأثيرات التحويم */
button:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

/* تنسيق العناصر في الأجهزة الصغيرة */
@media (max-width: 640px) {
    .flex-col {
        flex-direction: column;
        align-items: stretch;
    }
    
    .gap-3 {
        gap: 0.75rem;
    }
    
    .p-6 {
        padding: 1rem;
    }
}
</style>