<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ReadingLogController from '@/actions/App/Http/Controllers/Domain/ReadingLogController';
import ConfirmDelete from '@/components/ConfirmDelete.vue';
import Heading from '@/components/Heading.vue';
import ReadingLogForm from '@/components/reading-logs/ReadingLogForm.vue';
import type { EditableReadingLog, Option } from '@/types';

defineProps<{
    log: EditableReadingLog;
    students: Option[];
}>();
</script>

<template>
    <Head title="Edit reading log" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex max-w-xl items-start justify-between gap-4">
            <Heading title="Edit reading log" />
            <ConfirmDelete
                :form="ReadingLogController.destroy.form(log.id)"
                label="Delete"
                title="Delete this reading log?"
                description="These minutes will no longer count toward the student's pledges."
            />
        </div>
        <ReadingLogForm
            :form="ReadingLogController.update.form(log.id)"
            :students="students"
            :values="log"
            submit-label="Save"
        />
    </div>
</template>
