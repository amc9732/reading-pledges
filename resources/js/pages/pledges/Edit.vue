<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PledgeController from '@/actions/App/Http/Controllers/Domain/PledgeController';
import ConfirmDelete from '@/components/ConfirmDelete.vue';
import Heading from '@/components/Heading.vue';
import PledgeForm from '@/components/pledges/PledgeForm.vue';
import type { Option, Pledge } from '@/types';

defineProps<{
    pledge: Pledge;
    students: Option[];
    sponsors: Option[];
}>();
</script>

<template>
    <Head title="Edit pledge" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex max-w-xl items-start justify-between gap-4">
            <Heading title="Edit pledge" />
            <ConfirmDelete
                :form="PledgeController.destroy.form(pledge.id)"
                label="Delete"
                title="Delete this pledge?"
                description="The sponsor will no longer owe anything for this student."
            />
        </div>
        <PledgeForm
            :form="PledgeController.update.form(pledge.id)"
            :students="students"
            :sponsors="sponsors"
            :values="pledge"
            submit-label="Save"
        />
    </div>
</template>
