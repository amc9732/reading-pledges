<script setup lang="ts">
import { Head, setLayoutProps } from '@inertiajs/vue3';
import SponsorController from '@/actions/App/Http/Controllers/Domain/SponsorController';
import Heading from '@/components/Heading.vue';
import SponsorForm from '@/components/sponsors/SponsorForm.vue';
import { edit, index, show } from '@/routes/sponsors';
import type { Sponsor } from '@/types';

const props = defineProps<{
    sponsor: Sponsor;
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Sponsors', href: index() },
        { title: props.sponsor.name, href: show(props.sponsor.id) },
        { title: 'Edit', href: edit(props.sponsor.id) },
    ],
});
</script>

<template>
    <Head :title="`Edit ${sponsor.name}`" />

    <div class="flex flex-col gap-6 p-4">
        <Heading :title="`Edit ${sponsor.name}`" />
        <SponsorForm
            :form="SponsorController.update.form(sponsor.id)"
            :sponsor="sponsor"
            submit-label="Save"
        />
    </div>
</template>
