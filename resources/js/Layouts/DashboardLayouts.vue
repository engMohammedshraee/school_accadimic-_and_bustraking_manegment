<script setup>
import { onMounted } from 'vue'
import { initFlowbite } from 'flowbite'
import Navbare  from '@/Components/Navbare.vue';
import admin_Sidebare from '@/Components/admin_Sidebare.vue';
import Teacher_sidebare from '@/Components/Teacher_sidebare.vue';
import Student_sidebare from '@/Components/Student_sidebare.vue';
import parent_sidebare from '@/Components/parent_sidebare.vue';
import { usePage } from '@inertiajs/vue3';

const page=usePage();
const grades=page.props.Grades;
// import Navebare from "../../js/Components/Navebare.vue";
// import admin_Sidebare from "../../js/Components/admin_Sidebare.vue";

// uimport '../WellcomAssets.js'
// initialize components based on data attribute selectors
onMounted(() => {
    initFlowbite();
})
</script>
<template>
    <div class="antialiased bg-white dark:bg-gray-900">
        <Navbare ></Navbare>
        <admin_Sidebare  :grades="grades" class="ml-10" dir="rtl" ></admin_Sidebare>
        <!-- <Teacher_sidebare class="ml-10" dir="rtl"></Teacher_sidebare> -->
         <!-- <parent_sidebare class="ml-10" dir="rtl"></parent_sidebare> -->
        <!-- <Student_sidebare></Student_sidebare>  -->


        <main class="p-4 md:ml-0 pr-64  h-auto pt-20 " dir="">
        <slot/>

        </main>
        <footer>
            welcom
        </footer>
    </div>
</template>
