<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Sponsor } from '@/types';
import type { RouteFormDefinition } from '@/wayfinder';

defineProps<{
    form: RouteFormDefinition<'post'>;
    sponsor?: Sponsor;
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
                :default-value="sponsor?.name"
                required
                placeholder="Sponsor's name"
            />
            <InputError :message="errors.name" />
        </div>

        <div class="grid gap-2">
            <Label for="email">Email (optional)</Label>
            <Input
                id="email"
                name="email"
                type="email"
                :default-value="sponsor?.email ?? ''"
                placeholder="sponsor@example.com"
            />
            <InputError :message="errors.email" />
        </div>

        <div class="grid gap-2">
            <Label for="phone">Phone (optional)</Label>
            <Input
                id="phone"
                name="phone"
                type="tel"
                :default-value="sponsor?.phone ?? ''"
            />
            <InputError :message="errors.phone" />
        </div>

        <Button :disabled="processing">{{ submitLabel }}</Button>
    </Form>
</template>
