<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import StatCard from '@/components/StatCard.vue';
import { Button } from '@/components/ui/button';
import { formatCents, formatRate } from '@/lib/money';
import { dashboard } from '@/routes';
import { create as createLog } from '@/routes/reading-logs';
import {
    create as createStudent,
    show as showStudent,
} from '@/routes/students';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

defineProps<{
    stats: {
        students: number;
        sponsors: number;
        minutes: number;
        cents_per_minute: number;
        owed_cents: number;
    };
    topReaders: {
        id: number;
        name: string;
        minutes: number;
        owed_cents: number;
    }[];
}>();
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex items-start justify-between gap-4">
            <Heading
                title="Read-a-thon"
                description="How your readers are doing"
            />
            <Button v-if="stats.students > 0" as-child>
                <Link :href="createLog()">Log reading</Link>
            </Button>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <StatCard
                label="Students"
                :value="stats.students"
                :hint="`${stats.sponsors} sponsors`"
            />
            <StatCard label="Minutes read" :value="stats.minutes" />
            <StatCard
                label="Pledged per minute"
                :value="formatRate(stats.cents_per_minute)"
                hint="All pledges combined, before caps"
            />
            <StatCard
                label="Raised so far"
                :value="formatCents(stats.owed_cents)"
                hint="Owed by sponsors, after caps"
            />
        </div>

        <section class="flex flex-col gap-3">
            <Heading variant="small" title="Top readers" />

            <p
                v-if="stats.students === 0"
                class="text-sm text-muted-foreground"
            >
                <Link :href="createStudent()" class="underline"
                    >Add a student</Link
                >
                to get started.
            </p>
            <p
                v-else-if="topReaders.length === 0"
                class="text-sm text-muted-foreground"
            >
                No reading logged yet.
            </p>

            <div v-else class="overflow-x-auto rounded-xl border">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-left text-muted-foreground">
                        <tr>
                            <th class="px-4 py-2 font-medium">#</th>
                            <th class="px-4 py-2 font-medium">Student</th>
                            <th class="px-4 py-2 text-right font-medium">
                                Minutes
                            </th>
                            <th class="px-4 py-2 text-right font-medium">
                                Raised
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(reader, i) in topReaders"
                            :key="reader.id"
                            class="border-t"
                        >
                            <td
                                class="px-4 py-2 text-muted-foreground tabular-nums"
                            >
                                {{ i + 1 }}
                            </td>
                            <td class="px-4 py-2">
                                <Link
                                    :href="showStudent(reader.id)"
                                    class="font-medium hover:underline"
                                    >{{ reader.name }}</Link
                                >
                            </td>
                            <td class="px-4 py-2 text-right tabular-nums">
                                {{ reader.minutes }}
                            </td>
                            <td class="px-4 py-2 text-right tabular-nums">
                                {{ formatCents(reader.owed_cents) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
