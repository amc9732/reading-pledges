<script setup lang="ts">
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import SponsorController from '@/actions/App/Http/Controllers/Domain/SponsorController';
import ConfirmDelete from '@/components/ConfirmDelete.vue';
import Heading from '@/components/Heading.vue';
import StatCard from '@/components/StatCard.vue';
import { Button } from '@/components/ui/button';
import { formatCents, formatRate } from '@/lib/money';
import { create as createPledge, edit as editPledge } from '@/routes/pledges';
import { edit, index, show } from '@/routes/sponsors';
import { show as showStudent } from '@/routes/students';
import type { Sponsor, SponsorPledge } from '@/types';

const props = defineProps<{
    sponsor: Sponsor & { owed_cents: number };
    pledges: SponsorPledge[];
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Sponsors', href: index() },
        { title: props.sponsor.name, href: show(props.sponsor.id) },
    ],
});
</script>

<template>
    <Head :title="sponsor.name" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex items-start justify-between gap-4">
            <Heading
                :title="sponsor.name"
                :description="
                    [sponsor.email, sponsor.phone]
                        .filter(Boolean)
                        .join(' Â· ') || undefined
                "
            />
            <div class="flex gap-2">
                <Button variant="outline" size="sm" as-child>
                    <Link :href="edit(sponsor.id)">Edit</Link>
                </Button>
                <ConfirmDelete
                    :form="SponsorController.destroy.form(sponsor.id)"
                    label="Delete"
                    :title="`Delete ${sponsor.name}?`"
                    description="This also deletes the sponsor's pledges. It cannot be undone."
                />
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <StatCard
                label="Owes in total"
                :value="formatCents(sponsor.owed_cents)"
                hint="Across all pledges, after caps"
            />
            <StatCard label="Students sponsored" :value="pledges.length" />
        </div>

        <section class="flex flex-col gap-3">
            <div class="flex items-center justify-between gap-4">
                <Heading variant="small" title="Pledges" />
                <Button size="sm" variant="outline" as-child>
                    <Link
                        :href="createPledge({ query: { sponsor: sponsor.id } })"
                        >Add pledge</Link
                    >
                </Button>
            </div>
            <p
                v-if="pledges.length === 0"
                class="text-sm text-muted-foreground"
            >
                This sponsor hasn't pledged yet.
            </p>
            <div v-else class="overflow-x-auto rounded-xl border">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-left text-muted-foreground">
                        <tr>
                            <th class="px-4 py-2 font-medium">Student</th>
                            <th class="px-4 py-2 font-medium">Rate</th>
                            <th class="px-4 py-2 font-medium">Cap</th>
                            <th class="px-4 py-2 text-right font-medium">
                                Minutes
                            </th>
                            <th class="px-4 py-2 text-right font-medium">
                                Owed
                            </th>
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
                                    :href="showStudent(pledge.student.id)"
                                    class="hover:underline"
                                    >{{ pledge.student.name }}</Link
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
                            <td class="px-4 py-2 text-right tabular-nums">
                                {{ pledge.minutes }}
                            </td>
                            <td class="px-4 py-2 text-right tabular-nums">
                                {{ formatCents(pledge.owed_cents) }}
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
