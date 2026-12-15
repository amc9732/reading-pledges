<script setup lang="ts">
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import StudentController from '@/actions/App/Http/Controllers/Domain/StudentController';
import ConfirmDelete from '@/components/ConfirmDelete.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { edit, index, show } from '@/routes/students';
import type { StudentWithMinutes } from '@/types';

const props = defineProps<{
    student: StudentWithMinutes;
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Students', href: index() },
        { title: props.student.name, href: show(props.student.id) },
    ],
});
</script>

<template>
    <Head :title="student.name" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex items-start justify-between gap-4">
            <Heading
                :title="student.name"
                :description="
                    student.grade ? `Grade ${student.grade}` : undefined
                "
            />
            <div class="flex gap-2">
                <Button variant="outline" size="sm" as-child>
                    <Link :href="edit(student.id)">Edit</Link>
                </Button>
                <ConfirmDelete
                    :form="StudentController.destroy.form(student.id)"
                    label="Delete"
                    :title="`Delete ${student.name}?`"
                    description="This also deletes the student's pledges and reading logs. It cannot be undone."
                />
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl border p-4">
                <p class="text-sm text-muted-foreground">Minutes read</p>
                <p class="text-2xl font-semibold tabular-nums">
                    {{ student.minutes }}
                </p>
            </div>
        </div>
    </div>
</template>
