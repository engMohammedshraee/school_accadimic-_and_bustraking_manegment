<script setup>
import { useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import GradeInput from '@/Components/GradeInput.vue';

const props = defineProps({
    students: Array,
});

const grades = {};
props.students.forEach(student => {
    grades[student.id] = {
        student_id: student.id,
        written: null,
        oral: null,
        homework: null,
        attendance: null,
    };
});

const form = useForm({
    month_number: null,
    academic_year: '',
    term: '',
    teacher_id: null,
    stage_id: null,
    grade_id: null,
    section_id: null,
    grades: [],
});

const submit = () => {
    form.grades = Object.values(grades);

    form.post(route('monthlymarks.store'), {
        preserveState: true,
        preserveScroll: true,
    });
};

/**
 * 🔥 أهم دالة: ربط student.id بـ index في validation
 */
const getGradeError = (studentId, field) => {
    const index = form.grades.findIndex(
        g => g.student_id === studentId
    );

    if (index === -1) return null;

    return form.errors[`grades.${index}.${field}`] ?? null;
};
const filteredStudents = computed(() => props.students);
</script>

<template>
    <div class="p-6 bg-white rounded-lg shadow">

        <!-- Global Errors -->
        <div
            v-if="Object.keys(form.errors).length"
            class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg"
        >
            <ul class="list-disc list-inside text-red-700 space-y-1">
                <li v-for="(error, key) in form.errors" :key="key">
                    {{ error }}
                </li>
            </ul>
        </div>

        <form @submit.prevent="submit">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-sm">
                        <th class="p-3">الطالب</th>
                        <th class="p-3">تحريري</th>
                        <th class="p-3">شفهي</th>
                        <th class="p-3">واجب</th>
                        <th class="p-3">مواظبة</th>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="student in filteredStudents"
                        :key="student.id"
                        class="border-b hover:bg-gray-50"
                    >
                        <!-- Student -->
                        <td class="p-3 font-medium">
                            {{ student.user?.name }}
                        </td>

                        <!-- Written -->
                        <td class="p-3">
                            <GradeInput
                                v-model="grades[student.id].written"
                                :min="0"
                                :max="100"
                                :error="getGradeError(student.id, 'written')"
                            />
                        </td>

                        <!-- Oral -->
                        <td class="p-3">
                            <GradeInput
                                v-model="grades[student.id].oral"
                                :min="0"
                                :max="100"
                                :error="getGradeError(student.id, 'oral')"
                            />
                        </td>

                        <!-- Homework -->
                        <td class="p-3">
                            <GradeInput
                                v-model="grades[student.id].homework"
                                :min="0"
                                :max="100"
                                :error="getGradeError(student.id, 'homework')"
                            />
                        </td>

                        <!-- Attendance -->
                        <td class="p-3">
                            <GradeInput
                                v-model="grades[student.id].attendance"
                                :min="0"
                                :max="100"
                                :error="getGradeError(student.id, 'attendance')"
                            />
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-6 flex justify-end">
                <button
                    type="submit"
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                    :disabled="form.processing"
                >
                    حفظ الدرجات
                </button>
            </div>
        </form>
    </div>
</template>
