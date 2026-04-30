<script setup>
import DashboardLayout from '@/Layouts/DashboardLayouts.vue';
const props = defineProps({
    fees_invoices: Array,
});

</script>
<template>
    <DashboardLayout>
        <div dir="rtl" class="">
            <h1 class="text-2xl font-bold ">Fees Invoices</h1>
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="  text-right">
                        <th class="border-b">{قم الفاتورة} </th>
                        <th class="border-b"> اسم الطالب</th>
                        <th class="border-b">المبلغ</th>
                        <th class="border-b">نوع الرسوم</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="invoice in fees_invoices" :key="invoice.id">
                        <td class=" border-b">{{ invoice.id }}</td>
                        <td class=" border-b">{{ invoice.student.user.name }}</td>
                        <td class=" border-b">{{ invoice.amount }}</td>
                        <td class=" border-b">{{ invoice.description }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </DashboardLayout>
</template>