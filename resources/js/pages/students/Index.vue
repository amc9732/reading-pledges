<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { formatCents } from '@/lib/money';
import { create, index, show } from '@/routes/students';
import type { StudentWithTotals } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Students', href: index() }],
    },
});

defineProps<{
    students: StudentWithTotals[];
}>();
</script>

<template>
    <Head title="Students" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex items-start justify-between gap-4">
            <Heading
                title="Students"
                description="Readers in your read-a-thon"
            />
            <Button as-child>
                <Link :href="create()">Add student</Link>
            </Button>
        </div>

        <p v-if="students.length === 0" class="text-sm text-muted-foreground">
            No students yet. Add your first reader to get started.
        </p>

        <div v-else class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="px-4 py-2 font-medium">Name</th>
                        <th class="px-4 py-2 font-medium">Grade</th>
                        <th class="px-4 py-2 text-right font-medium">
                            Minutes read
                        </th>
                        <th class="px-4 py-2 text-right font-medium">Raised</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="student in students"
                        :key="student.id"
                        class="border-t"
                    >
                        <td class="px-4 py-2">
                            <Link
                                :href="show(student.id)"
                                class="font-medium hover:underline"
                                >{{ student.name }}</Link
                            >
                        </td>
                        <td class="px-4 py-2">{{ student.grade ?? 'â€”' }}</td>
                        <td class="px-4 py-2 text-right tabular-nums">
                            {{ student.minutes }}
                        </td>
                        <td class="px-4 py-2 text-right tabular-nums">
                            {{ formatCents(student.owed_cents) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
