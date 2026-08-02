<!-- resources/js/Pages/Teacher/GradeEntry.vue -->
<template>
  <div class="grade-entry">
    <!-- Header with Semantic UI elements -->
    <div class="ui stackable grid">
      <div class="sixteen wide column">
        <div class="ui segment">
          <h2 class="ui header">
            <i class="clipboard outline icon"></i>
            <div class="content">
              Grade Entry
              <div class="sub header">
                {{ assignment.subject.name }} - {{ assignment.grade.name }} 
                {{ assignment.section.name }} (Term {{ currentTerm }})
              </div>
            </div>
          </h2>
          
          <div class="ui divider"></div>
          
          <!-- Info cards -->
          <div class="ui three statistics">
            <div class="statistic">
              <div class="value">
                {{ students.length }}
              </div>
              <div class="label">
                Total Students
              </div>
            </div>
            <div class="statistic">
              <div class="value">
                {{ academicYear }}
              </div>
              <div class="label">
                Academic Year
              </div>
            </div>
            <div class="statistic">
              <div class="value">
                <i class="clock outline icon"></i> {{ totalEntered }}/{{ totalFields }}
              </div>
              <div class="label">
                Grades Entered
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Month tabs -->
    <div class="ui top attached tabular menu">
      <a 
        v-for="month in months" 
        :key="month"
        class="item"
        :class="{ active: activeMonth === month }"
        @click="activeMonth = month"
      >
        <i class="calendar alternate outline icon"></i>
        Month {{ month }}
      </a>
    </div>

    <!-- Grade entry table -->
    <div class="ui attached segment">
      <form @submit.prevent="submitGrades">
        <table class="ui celled structured table">
          <thead>
            <tr>
              <th>Student Name</th>
              <th class="center aligned">Written (40%)</th>
              <th class="center aligned">Oral (20%)</th>
              <th class="center aligned">Homework (20%)</th>
              <th class="center aligned">Attendance (20%)</th>
              <th class="center aligned">Total</th>
              <th class="center aligned">Status</th>
              <th class="center aligned">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="student in students" :key="student.id">
              <td>
                <div class="ui relaxed list">
                  <div class="item">
                    <i class="user circle icon"></i>
                    <div class="content">
                      <div class="header">{{ student.user.name }}</div>
                      <div class="description">ID: {{ student.student_number }}</div>
                    </div>
                  </div>
                </div>
              </td>
              <td class="center aligned">
                <div class="ui input">
                  <input 
                    type="number" 
                    v-model.number="grades[student.id][activeMonth].written"
                    @input="calculateTotal(student.id, activeMonth)"
                    :min="0" 
                    :max="100"
                    step="0.5"
                    class="center aligned"
                    style="width: 80px"
                  >
                </div>
              </td>
              <td class="center aligned">
                <div class="ui input">
                  <input 
                    type="number" 
                    v-model.number="grades[student.id][activeMonth].oral"
                    @input="calculateTotal(student.id, activeMonth)"
                    :min="0" 
                    :max="100"
                    step="0.5"
                    class="center aligned"
                    style="width: 80px"
                  >
                </div>
              </td>
              <td class="center aligned">
                <div class="ui input">
                  <input 
                    type="number" 
                    v-model.number="grades[student.id][activeMonth].homework"
                    @input="calculateTotal(student.id, activeMonth)"
                    :min="0" 
                    :max="100"
                    step="0.5"
                    class="center aligned"
                    style="width: 80px"
                  >
                </div>
              </td>
              <td class="center aligned">
                <div class="ui input">
                  <input 
                    type="number" 
                    v-model.number="grades[student.id][activeMonth].attendance"
                    @input="calculateTotal(student.id, activeMonth)"
                    :min="0" 
                    :max="100"
                    step="0.5"
                    class="center aligned"
                    style="width: 80px"
                  >
                </div>
              </td>
              <td class="center aligned positive">
                <div class="ui statistic">
                  <div class="value">
                    {{ getTotal(student.id, activeMonth) }}
                  </div>
                </div>
              </td>
              <td class="center aligned">
                <div v-if="getGradeStatus(student.id, activeMonth) === 'approved'" class="ui green label">
                  <i class="check circle icon"></i> Approved
                </div>
                <div v-else-if="getGradeStatus(student.id, activeMonth) === 'submitted'" class="ui yellow label">
                  <i class="hourglass half icon"></i> Submitted
                </div>
                <div v-else-if="getGradeStatus(student.id, activeMonth) === 'rejected'" class="ui red label">
                  <i class="exclamation circle icon"></i> Rejected
                </div>
                <div v-else class="ui grey label">
                  <i class="pencil alternate icon"></i> Draft
                </div>
              </td>
              <td class="center aligned">
                <button 
                  v-if="canEdit(student.id, activeMonth)"
                  type="button" 
                  class="ui compact icon button"
                  @click="saveSingleGrade(student.id, activeMonth)"
                  :class="{ loading: saving[student.id + '-' + activeMonth] }"
                >
                  <i class="save icon"></i>
                </button>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Form actions -->
        <div class="ui divider"></div>
        
        <div class="ui grid">
          <div class="eight wide column">
            <button 
              type="submit" 
              class="ui primary button"
              :class="{ loading: submitting }"
              :disabled="submitting"
            >
              <i class="save icon"></i> Save as Draft
            </button>
            <button 
              type="button" 
              class="ui positive button"
              @click="submitForApproval"
              :class="{ loading: submittingApproval }"
              :disabled="submittingApproval"
            >
              <i class="paper plane icon"></i> Submit for Approval
            </button>
          </div>
          <div class="eight wide column right aligned">
            <div class="ui message">
              <i class="info circle icon"></i>
              <strong>Note:</strong> Grades cannot be edited after approval
            </div>
          </div>
        </div>
      </form>
    </div>

    <!-- Success modal -->
    <div class="ui basic modal" :class="{ active: showSuccessModal }">
      <div class="ui icon header">
        <i class="check circle outline icon"></i>
        Success!
      </div>
      <div class="content">
        <p>{{ successMessage }}</p>
      </div>
      <div class="actions">
        <div class="ui green ok inverted button" @click="showSuccessModal = false">
          <i class="checkmark icon"></i> Continue
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  assignment: Object,
  students: Array,
  existingGrades: Object,
  currentTerm: Number,
  academicYear: String,
  months: Array
})

const activeMonth = ref(props.months[0])
const grades = ref({})
const saving = ref({})
const submitting = ref(false)
const submittingApproval = ref(false)
const showSuccessModal = ref(false)
const successMessage = ref('')

// Initialize grades data structure
onMounted(() => {
  props.students.forEach(student => {
    grades.value[student.id] = {}
    props.months.forEach(month => {
      const existing = props.existingGrades[student.id]?.find(g => g.month_number === month)
      if (existing) {
        grades.value[student.id][month] = {
          written: existing.written,
          oral: existing.oral,
          homework: existing.homework,
          attendance: existing.attendance,
          total: existing.total,
          status: existing.status
        }
      } else {
        grades.value[student.id][month] = {
          written: 0,
          oral: 0,
          homework: 0,
          attendance: 0,
          total: 0,
          status: 'draft'
        }
      }
    })
  })
})

const totalEntered = computed(() => {
  let count = 0
  props.students.forEach(student => {
    props.months.forEach(month => {
      const grade = grades.value[student.id]?.[month]
      if (grade && (grade.written > 0 || grade.oral > 0 || grade.homework > 0 || grade.attendance > 0)) {
        count++
      }
    })
  })
  return count
})

const totalFields = props.students.length * props.months.length

const calculateTotal = (studentId, month) => {
  const grade = grades.value[studentId][month]
  grade.total = (grade.written * 0.4) + (grade.oral * 0.2) + 
                (grade.homework * 0.2) + (grade.attendance * 0.2)
  grade.total = Math.round(grade.total * 100) / 100
}

const getTotal = (studentId, month) => {
  return grades.value[studentId]?.[month]?.total?.toFixed(2) || '0.00'
}

const getGradeStatus = (studentId, month) => {
  return grades.value[studentId]?.[month]?.status || 'draft'
}

const canEdit = (studentId, month) => {
  const status = getGradeStatus(studentId, month)
  return status !== 'approved'
}

const saveSingleGrade = async (studentId, month) => {
  const key = `${studentId}-${month}`
  saving.value[key] = true
  
  try {
    await router.post(`/teacher/assignments/${props.assignment.id}/grades/single`, {
      student_id: studentId,
      month_number: month,
      written: grades.value[studentId][month].written,
      oral: grades.value[studentId][month].oral,
      homework: grades.value[studentId][month].homework,
      attendance: grades.value[studentId][month].attendance,
      term_id: props.currentTerm
    }, {
      preserveScroll: true,
      onSuccess: () => {
        grades.value[studentId][month].status = 'draft'
        showSuccess('Grade saved successfully')
      }
    })
  } finally {
    saving.value[key] = false
  }
}

const submitGrades = () => {
  const allGrades = []
  
  props.students.forEach(student => {
    props.months.forEach(month => {
      const grade = grades.value[student.id][month]
      allGrades.push({
        student_id: student.id,
        month_number: month,
        written: grade.written,
        oral: grade.oral,
        homework: grade.homework,
        attendance: grade.attendance,
        notes: grade.notes
      })
    })
  })
  
  submitting.value = true
  
  router.post(`/teacher/assignments/${props.assignment.id}/grades`, {
    grades: allGrades,
    term_id: props.currentTerm,
    status: 'draft'
  }, {
    preserveScroll: true,
    onSuccess: () => {
      showSuccess('All grades saved as draft successfully')
    },
    onFinish: () => {
      submitting.value = false
    }
  })
}

const submitForApproval = () => {
  if (confirm('Are you sure you want to submit these grades for approval? You cannot edit after submission.')) {
    const allGrades = []
    
    props.students.forEach(student => {
      props.months.forEach(month => {
        const grade = grades.value[student.id][month]
        allGrades.push({
          student_id: student.id,
          month_number: month,
          written: grade.written,
          oral: grade.oral,
          homework: grade.homework,
          attendance: grade.attendance
        })
      })
    })
    
    submittingApproval.value = true
    
    router.post(`/teacher/assignments/${props.assignment.id}/grades`, {
      grades: allGrades,
      term_id: props.currentTerm,
      status: 'submitted'
    }, {
      preserveScroll: true,
      onSuccess: () => {
        showSuccess('Grades submitted for approval successfully')
        props.students.forEach(student => {
          props.months.forEach(month => {
            grades.value[student.id][month].status = 'submitted'
          })
        })
      },
      onFinish: () => {
        submittingApproval.value = false
      }
    })
  }
}

const showSuccess = (message) => {
  successMessage.value = message
  showSuccessModal.value = true
  setTimeout(() => {
    showSuccessModal.value = false
  }, 2000)
}
</script>

<style scoped>
.grade-entry {
  padding: 20px;
}

.ui.statistic .value {
  font-size: 1.5rem !important;
}

input.center-aligned {
  text-align: center;
}

.positive {
  background: #f8fafc;
}
</style>