<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import ReadingLogController from '@/actions/App/Http/Controllers/Domain/ReadingLogController';
import Heading from '@/components/Heading.vue';
import ReadingLogForm from '@/components/reading-logs/ReadingLogForm.vue';
import { create } from '@/routes/reading-logs';
import { create as createStudent } from '@/routes/students';
import type { Option } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Log reading', href: create() }],
    },
});

defineProps<{
    students: Option[];
    defaults: { student_id: number | null; read_on: string };
}>();
</script>

<template>
    <Head title="Log reading" />

    <div class="flex flex-col gap-6 p-4">
        <Heading title="Log reading" />

        <p v-if="students.length === 0" class="text-sm text-muted-foreground">
            <Link :href="createStudent()" class="underline">Add a student</Link>
            before logging reading.
        </p>

        <ReadingLogForm
            v-else
            :form="ReadingLogController.store.form()"
            :students="students"
            :values="defaults"
            submit-label="Log reading"
        />
    </div>
</template>
