<script setup lang="ts">
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import StudentController from '@/actions/App/Http/Controllers/Domain/StudentController';
import ConfirmDelete from '@/components/ConfirmDelete.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { formatCents, formatRate } from '@/lib/money';
import { create as createPledge, edit as editPledge } from '@/routes/pledges';
import { show as showSponsor } from '@/routes/sponsors';
import { edit, index, show } from '@/routes/students';
import type { StudentPledge, StudentWithMinutes } from '@/types';

const props = defineProps<{
    student: StudentWithMinutes;
    pledges: StudentPledge[];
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

        <section class="flex flex-col gap-3">
            <div class="flex items-center justify-between gap-4">
                <Heading variant="small" title="Pledges" />
                <Button size="sm" variant="outline" as-child>
                    <Link
                        :href="createPledge({ query: { student: student.id } })"
                        >Add pledge</Link
                    >
                </Button>
            </div>
            <p
                v-if="pledges.length === 0"
                class="text-sm text-muted-foreground"
            >
                No pledges for this student yet.
            </p>
            <div v-else class="overflow-x-auto rounded-xl border">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-left text-muted-foreground">
                        <tr>
                            <th class="px-4 py-2 font-medium">Sponsor</th>
                            <th class="px-4 py-2 font-medium">Rate</th>
                            <th class="px-4 py-2 font-medium">Cap</th>
                            <th class="px-4 py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="pledge in pledges"
                            :key="pledge.id"
                            class="border-t"
                        >
                            <td class="px-4 py-2">
                                <Link
                                    :href="showSponsor(pledge.sponsor.id)"
                                    class="hover:underline"
                                    >{{ pledge.sponsor.name }}</Link
                                >
                            </td>
                            <td class="px-4 py-2 tabular-nums">
                                {{ formatRate(pledge.cents_per_minute) }}
                            </td>
                            <td class="px-4 py-2 tabular-nums">
                                {{
                                    pledge.max_cents === null
                                        ? 'No cap'
                                        : formatCents(pledge.max_cents)
                                }}
                            </td>
                            <td class="px-4 py-2 text-right">
                                <Link
                                    :href="editPledge(pledge.id)"
                                    class="text-muted-foreground hover:underline"
                                    >Edit</Link
                                >
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
