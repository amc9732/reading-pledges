<script setup lang="ts">
import { Head, setLayoutProps } from '@inertiajs/vue3';
import StudentController from '@/actions/App/Http/Controllers/Domain/StudentController';
import Heading from '@/components/Heading.vue';
import StudentForm from '@/components/students/StudentForm.vue';
import { edit, index, show } from '@/routes/students';
import type { Student } from '@/types';

const props = defineProps<{
    student: Student;
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Students', href: index() },
        { title: props.student.name, href: show(props.student.id) },
        { title: 'Edit', href: edit(props.student.id) },
    ],
});
</script>

<template>
    <Head :title="`Edit ${student.name}`" />

    <div class="flex flex-col gap-6 p-4">
        <Heading :title="`Edit ${student.name}`" />
        <StudentForm
            :form="StudentController.update.form(student.id)"
            :student="student"
            submit-label="Save"
        />
    </div>
</template>
