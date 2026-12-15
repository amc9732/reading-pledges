<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import OptionSelect from '@/components/OptionSelect.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Option } from '@/types';
import type { RouteFormDefinition } from '@/wayfinder';

defineProps<{
    form: RouteFormDefinition<'post'>;
    students: Option[];
    values: {
        student_id: number | null;
        read_on: string;
        minutes?: number;
        note?: string | null;
    };
    submitLabel: string;
}>();
</script>

<template>
    <Form
        v-bind="form"
        class="max-w-xl space-y-6"
        v-slot="{ errors, processing }"
    >
        <div class="grid gap-2">
            <Label for="student_id">Student</Label>
            <OptionSelect
                id="student_id"
                name="student_id"
                :options="students"
                :default-value="values.student_id"
                placeholder="Choose a student"
            />
            <InputError :message="errors.student_id" />
        </div>

        <div class="grid gap-2">
            <Label for="read_on">Date</Label>
            <Input
                id="read_on"
                name="read_on"
                type="date"
                required
                :default-value="values.read_on"
            />
            <InputError :message="errors.read_on" />
        </div>

        <div class="grid gap-2">
            <Label for="minutes">Minutes read</Label>
            <Input
                id="minutes"
                name="minutes"
                type="number"
                min="1"
                max="1440"
                step="1"
                required
                :default-value="values.minutes"
                placeholder="e.g. 30"
            />
            <InputError :message="errors.minutes" />
        </div>

        <div class="grid gap-2">
            <Label for="note">Note (optional)</Label>
            <Input
                id="note"
                name="note"
                :default-value="values.note ?? ''"
                placeholder="e.g. Charlotte's Web, ch. 3–5"
            />
            <InputError :message="errors.note" />
        </div>

        <Button :disabled="processing">{{ submitLabel }}</Button>
    </Form>
</template>
