<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { formatCents } from '@/lib/money';
import { create, index, show } from '@/routes/sponsors';
import type { SponsorWithTotals } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Sponsors', href: index() }],
    },
});

defineProps<{
    sponsors: SponsorWithTotals[];
}>();
</script>

<template>
    <Head title="Sponsors" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex items-start justify-between gap-4">
            <Heading
                title="Sponsors"
                description="People pledging money for reading"
            />
            <Button as-child>
                <Link :href="create()">Add sponsor</Link>
            </Button>
        </div>

        <p v-if="sponsors.length === 0" class="text-sm text-muted-foreground">
            No sponsors yet.
        </p>

        <div v-else class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="px-4 py-2 font-medium">Name</th>
                        <th class="px-4 py-2 font-medium">Email</th>
                        <th class="px-4 py-2 text-right font-medium">
                            Pledges
                        </th>
                        <th class="px-4 py-2 text-right font-medium">Owes</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="sponsor in sponsors"
                        :key="sponsor.id"
                        class="border-t"
                    >
                        <td class="px-4 py-2">
                            <Link
                                :href="show(sponsor.id)"
                                class="font-medium hover:underline"
                                >{{ sponsor.name }}</Link
                            >
                        </td>
                        <td class="px-4 py-2">{{ sponsor.email ?? 'â€”' }}</td>
                        <td class="px-4 py-2 text-right tabular-nums">
                            {{ sponsor.pledges_count }}
                        </td>
                        <td class="px-4 py-2 text-right tabular-nums">
                            {{ formatCents(sponsor.owed_cents) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
