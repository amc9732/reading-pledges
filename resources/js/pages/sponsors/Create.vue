<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import SponsorController from '@/actions/App/Http/Controllers/Domain/SponsorController';
import Heading from '@/components/Heading.vue';
import SponsorForm from '@/components/sponsors/SponsorForm.vue';
import { create, index } from '@/routes/sponsors';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Sponsors', href: index() },
            { title: 'Add sponsor', href: create() },
        ],
    },
});
</script>

<template>
    <Head title="Add sponsor" />

    <div class="flex flex-col gap-6 p-4">
        <Heading title="Add sponsor" />
        <SponsorForm
            :form="SponsorController.store.form()"
            submit-label="Add sponsor"
        />
    </div>
</template>
