<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import StudentController from '@/actions/App/Http/Controllers/Domain/StudentController';
import Heading from '@/components/Heading.vue';
import StudentForm from '@/components/students/StudentForm.vue';
import { create, index } from '@/routes/students';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Students', href: index() },
            { title: 'Add student', href: create() },
        ],
    },
});
</script>

<template>
    <Head title="Add student" />

    <div class="flex flex-col gap-6 p-4">
        <Heading title="Add student" />
        <StudentForm
            :form="StudentController.store.form()"
            submit-label="Add student"
        />
    </div>
</template>
