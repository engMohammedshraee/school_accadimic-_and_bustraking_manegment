<script lang="ts" setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Dropdown from "@/Components/Dropdown.vue";
// import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from "vue";
import { Minus, Plus } from "@element-plus/icons-vue";
import { Head, Link } from "@inertiajs/vue3";
// import { route } from "vendor/tightenco/ziggy/src/js";
const props = defineProps({
  // students: Object,
  // parents: Object,
  // buses: Object,
  usersdata: Object
});



const percentage = ref<number>(70);
const duration = computed(() => Math.floor(percentage.value / 10));

const increase = () => {
  percentage.value += 10;
  if (percentage.value > 100) {
    percentage.value = 100;
  }
};
const decrease = () => {
  percentage.value -= 10;
  if (percentage.value < 0) {
    percentage.value = 0;
  }
};
const controllerType = ref<'select' | 'button'>('select')
const value = ref(new Date())
</script>



<template>

  <Head title="الصفحة الرئيسية" />
  <DashboardLayouts>


    <div class="antialiased bg-gray-50 dark:bg-gray-900">
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <!-- عدد الطلاب -->
        <Link :href="route('students.index')">
          <div class="bg-blue-500 rounded-xl shadow-lg overflow-hidden relative p-6">
            <div class="relative z-10 flex items-center justify-between">
              <div>
                <h3 class="text-3xl font-bold text-white mb-2">
                  {{ props.usersdata.students_count || 0 }}
                </h3>
                <p class="text-blue-100 text-2xl font-semibold uppercase">
                  عدد الطلاب
                </p>
              </div>
              <div class="text-white opacity-90">
                <el-icon size="40" class="text-10xl">
                  <Avatar />
                </el-icon>
              </div>
            </div>
            <!-- موجات خلفية -->
            <div class="absolute top-0 right-0 w-32 h-32 transform translate-x-8 -translate-y-8 opacity-20">
              <div class="absolute w-24 h-24 bg-white rounded-full"></div>
            </div>
          </div>

        </Link>


        <!-- عدد المدرسين -->
        <Link :href="route('teachers.create')">
          <div class="bg-red-500 rounded-xl shadow-lg overflow-hidden relative p-6">
            <div class="relative z-10 flex items-center justify-between">
              <div>
                <h3 class="text-3xl font-bold text-white mb-2">
                  {{ props.usersdata.teachers_count || 0 }}
                </h3>
                <p class="text-red-100 text-2xl font-semibold uppercase">
                  عدد المدرسين
                </p>
              </div>
              <div class="text-white opacity-90">
                <el-icon size="40" class="text-10xl">
                  <Avatar />
                </el-icon>
              </div>
            </div>
            <!-- موجات خلفية -->
            <div class="absolute top-0 right-0 w-32 h-32 transform translate-x-8 -translate-y-8 opacity-20">
              <div class="absolute w-24 h-24 bg-white rounded-full"></div>
            </div>
          </div>
        </Link>


        <Link> <!-- عدد أولياء الأمور -->
          <div class="bg-indigo-500 rounded-xl shadow-lg overflow-hidden relative p-6">
            <div class="relative z-10 flex items-center justify-between">
              <div class="text-white opacity-90">
                <el-icon size="40" class="text-10xl">
                  <UserFilled />
                </el-icon>
              </div>
              <div class="text-right">
                <h3 class="text-3xl font-bold text-white mb-2">{{ props.usersdata.guardians_count || 5 }}</h3>
                <p class="text-indigo-100 text-2xl font-semibold uppercase">
                  عدد أولياء الأمور
                </p>
              </div>
            </div>
            <!-- موجات خلفية -->
            <div class="absolute top-0 left-0 w-32 h-32 transform -translate-x-8 -translate-y-8 opacity-20">
              <div class="absolute w-24 h-24 bg-white rounded-full"></div>
            </div>
          </div>
        </Link>



        <!-- عدد الباصات -->
        <Link :href="route('buses.create')">
          <div class="bg-green-500 rounded-xl shadow-lg overflow-hidden relative p-6">
            <div class="relative z-10 flex items-center justify-between">
              <div class="text-white opacity-90">
                <el-icon size="40" class="text-10xl">
                  <Monitor />
                </el-icon>
              </div>
              <div class="text-right">
                <h3 class="text-3xl font-bold text-white mb-2">
                  {{ props.usersdata.buses_count || 0 }}
                </h3>
                <p class="text-green-100 text-2xl font-semibold uppercase">
                  عدد الباصات
                </p>
              </div>
            </div>
            <!-- موجات خلفية -->
            <div class="absolute top-0 left-0 w-32 h-32 transform -translate-x-8 -translate-y-8 opacity-20">
              <div class="absolute w-24 h-24 bg-white rounded-full"></div>
            </div>
          </div>
        </Link>



        <Link :href="route('grades.create')">
          <!--عدد الصفوف-->
          <div class="bg-indigo-500 rounded-xl shadow-lg overflow-hidden relative p-6">
            <div class="relative z-10 flex items-center justify-between">
              <div class="text-white opacity-90">
                <el-icon size="40" class="text-10xl">
                  <UserFilled />
                </el-icon>
              </div>
              <div class="text-right">
                <h3 class="text-3xl font-bold text-white mb-2">{{ props.usersdata.grades_count || 0 }}</h3>
                <p class="text-indigo-100 text-2xl font-semibold uppercase">
                  عدد الصفوف
                </p>
              </div>
            </div>
            <!-- موجات خلفية -->
            <div class="absolute top-0 left-0 w-32 h-32 transform -translate-x-8 -translate-y-8 opacity-20">
              <div class="absolute w-24 h-24 bg-white rounded-full"></div>
            </div>
          </div>
        </Link>


      </div>
      <div class="demo-progress">
        <el-progress :percentage="percentage" :stroke-width="15" striped />
        <el-progress :percentage="percentage" :stroke-width="15" status="warning" striped striped-flow />
        <el-progress :percentage="percentage" :stroke-width="15" status="success" striped striped-flow :duration="10" />
        <el-progress :percentage="percentage" :stroke-width="15" status="exception" striped striped-flow
          :duration="duration" />
        <el-button-group>
          <el-button :icon="Minus" @click="decrease" />
          <el-button :icon="Plus" @click="increase" />
        </el-button-group>
      </div>
      <el-tabs type="border-card" class="demo-tabs">
        <el-tab-pane>
          <template #label>
            <span class="custom-tabs-label">
              <el-icon>
                <calendar />
              </el-icon>
              <span>Route</span>
            </span>
          </template>
          Route
        </el-tab-pane>
        <el-tab-pane label="الطلاب">
          <!-- عدد الطلاب -->
          <Link :href="route('students.create')">
            <div class="bg-blue-500 rounded-xl shadow-lg overflow-hidden relative p-6">
              <div class="relative z-10 flex items-center justify-between">
                <div>
                  <h3 class="text-3xl font-bold text-white mb-2">
                    {{ props.usersdata.students_count || 0 }}
                  </h3>
                  <p class="text-blue-100 text-2xl font-semibold uppercase">
                    عدد الطلاب
                  </p>
                </div>
                <div class="text-white opacity-90">
                  <el-icon size="40" class="text-10xl">
                    <Avatar />
                  </el-icon>
                </div>
              </div>
              <!-- موجات خلفية -->
              <div class="absolute top-0 right-0 w-32 h-32 transform translate-x-8 -translate-y-8 opacity-20">
                <div class="absolute w-24 h-24 bg-white rounded-full"></div>
              </div>
            </div>

          </Link>
        </el-tab-pane>
        <el-tab-pane label="المعلمون">المعلمون</el-tab-pane>
        <el-tab-pane label="الاداريون">الاداريون</el-tab-pane>
      </el-tabs>



      <el-radio-group v-model="controllerType">
        <el-radio-button label="select" value="select" />
        <el-radio-button label="button" value="button" />
      </el-radio-group>

      <el-calendar v-model="value" :controller-type="controllerType" />
    </div>
  
  </DashboardLayouts>

</template>
<style scoped>
.demo-progress .el-progress--line {
  margin-bottom: 15px;
  max-width: 600px;
}

.demo-tabs>.el-tabs__content {
  padding: 32px;
  color: #6b778c;
  font-size: 32px;
  font-weight: 600;
}

.demo-tabs .custom-tabs-label .el-icon {
  vertical-align: middle;
}

.demo-tabs .custom-tabs-label span {
  vertical-align: middle;
  margin-left: 4px;
}
</style>
