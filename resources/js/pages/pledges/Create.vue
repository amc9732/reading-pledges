<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import PledgeController from '@/actions/App/Http/Controllers/Domain/PledgeController';
import Heading from '@/components/Heading.vue';
import PledgeForm from '@/components/pledges/PledgeForm.vue';
import { create } from '@/routes/pledges';
import { create as createSponsor } from '@/routes/sponsors';
import { create as createStudent } from '@/routes/students';
import type { Option } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Add pledge', href: create() }],
    },
});

defineProps<{
    students: Option[];
    sponsors: Option[];
    defaults: { student_id: number | null; sponsor_id: number | null };
}>();
</script>

<template>
    <Head title="Add pledge" />

    <div class="flex flex-col gap-6 p-4">
        <Heading
            title="Add pledge"
            description="A sponsor promises an amount for every minute a student reads"
        />

        <p
            v-if="students.length === 0 || sponsors.length === 0"
            class="text-sm text-muted-foreground"
        >
            You need at least one
            <Link :href="createStudent()" class="underline">student</Link>
            and one
            <Link :href="createSponsor()" class="underline">sponsor</Link>
            before adding a pledge.
        </p>

        <PledgeForm
            v-else
            :form="PledgeController.store.form()"
            :students="students"
            :sponsors="sponsors"
            :values="defaults"
            submit-label="Add pledge"
        />
    </div>
</template>
