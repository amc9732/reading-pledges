<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Student } from '@/types';
import type { RouteFormDefinition } from '@/wayfinder';

defineProps<{
    form: RouteFormDefinition<'get' | 'post'>;
    student?: Student;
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
            <Label for="name">Name</Label>
            <Input
                id="name"
                name="name"
                :default-value="student?.name"
                required
                placeholder="Student's name"
            />
            <InputError :message="errors.name" />
        </div>

        <div class="grid gap-2">
            <Label for="grade">Grade (optional)</Label>
            <Input
                id="grade"
                name="grade"
                :default-value="student?.grade ?? ''"
                placeholder="e.g. 3"
            />
            <InputError :message="errors.grade" />
        </div>

        <Button :disabled="processing">{{ submitLabel }}</Button>
    </Form>
</template>
