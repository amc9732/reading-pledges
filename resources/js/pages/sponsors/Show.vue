<script setup lang="ts">
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import SponsorController from '@/actions/App/Http/Controllers/Domain/SponsorController';
import ConfirmDelete from '@/components/ConfirmDelete.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { edit, index, show } from '@/routes/sponsors';
import type { Sponsor } from '@/types';

const props = defineProps<{
    sponsor: Sponsor;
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
                        .join(' · ') || undefined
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
    </div>
</template>
