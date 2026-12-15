<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import Heading from '@/components/Heading.vue';
import { formatCents } from '@/lib/money';
import { progress } from '@/routes';
import {
    create as createStudent,
    show as showStudent,
} from '@/routes/students';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Progress', href: progress() }],
    },
});

const props = defineProps<{
    students: {
        rank: number;
        id: number;
        name: string;
        grade: string | null;
        minutes: number;
        raised_cents: number;
    }[];
    totals: {
        minutes: number;
        raised_cents: number;
    };
}>();

// Bars are scaled to the top reader (rows arrive sorted by minutes).
const topMinutes = computed(() => props.students[0]?.minutes ?? 0);

const barWidth = (minutes: number) =>
    topMinutes.value === 0 ? '0%' : `${(minutes / topMinutes.value) * 100}%`;
</script>

<template>
    <Head title="Progress" />

    <div class="flex flex-col gap-6 p-4">
        <Heading
            title="Progress"
            description="Minutes read and money raised by each student"
        />

        <p v-if="students.length === 0" class="text-sm text-muted-foreground">
            No students yet.
            <Link :href="createStudent()" class="underline">Add a student</Link>
            to start tracking progress.
        </p>

        <div v-else class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="w-12 px-4 py-2 font-medium">#</th>
                        <th class="px-4 py-2 font-medium">Student</th>
                        <th class="px-4 py-2 font-medium">Grade</th>
                        <th class="px-4 py-2 font-medium">Minutes read</th>
                        <th class="px-4 py-2 text-right font-medium">
                            Money raised
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="student in students"
                        :key="student.id"
                        class="border-t"
                    >
                        <td
                            class="px-4 py-2 text-muted-foreground tabular-nums"
                        >
                            {{ student.rank }}
                        </td>
                        <td class="px-4 py-2">
                            <Link
                                :href="showStudent(student.id)"
                                class="font-medium hover:underline"
                                >{{ student.name }}</Link
                            >
                        </td>
                        <td class="px-4 py-2">{{ student.grade ?? '—' }}</td>
                        <td class="px-4 py-2">
                            <div class="flex items-center gap-3">
                                <span class="w-12 text-right tabular-nums">{{
                                    student.minutes
                                }}</span>
                                <div
                                    class="h-2 min-w-24 flex-1 overflow-hidden rounded-full bg-muted"
                                    aria-hidden="true"
                                >
                                    <div
                                        class="h-full rounded-full bg-primary"
                                        :style="{
                                            width: barWidth(student.minutes),
                                        }"
                                    />
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-2 text-right tabular-nums">
                            {{ formatCents(student.raised_cents) }}
                        </td>
                    </tr>
                </tbody>
                <tfoot class="border-t bg-muted/50 font-medium">
                    <tr>
                        <td class="px-4 py-2" colspan="3">Total</td>
                        <td class="px-4 py-2">
                            <span
                                class="inline-block w-12 text-right tabular-nums"
                                >{{ totals.minutes }}</span
                            >
                        </td>
                        <td class="px-4 py-2 text-right tabular-nums">
                            {{ formatCents(totals.raised_cents) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</template>
