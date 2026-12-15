<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { centsToDollarInput, dollarsToCents } from '@/lib/money';
import type { Option } from '@/types';
import type { RouteFormDefinition } from '@/wayfinder';

const props = defineProps<{
    form: RouteFormDefinition<'post'>;
    students: Option[];
    sponsors: Option[];
    values: {
        student_id: number | null;
        sponsor_id: number | null;
        cents_per_minute?: number;
        max_cents?: number | null;
    };
    submitLabel: string;
}>();

const asString = (id: number | null) => (id === null ? undefined : String(id));

// The cap is typed in dollars; the server stores cents.
function transform(data: Record<string, unknown>) {
    const { max_dollars: maxDollars, ...rest } = data;

    return { ...rest, max_cents: dollarsToCents(maxDollars) } as Record<
        string,
        string | number | null
    >;
}

const capDefault = centsToDollarInput(props.values.max_cents ?? null);
</script>

<template>
    <Form
        v-bind="form"
        :transform="transform"
        class="max-w-xl space-y-6"
        v-slot="{ errors, processing }"
    >
        <div class="grid gap-2">
            <Label for="student_id">Student</Label>
            <Select
                name="student_id"
                :default-value="asString(values.student_id)"
                required
            >
                <SelectTrigger id="student_id" class="w-full">
                    <SelectValue placeholder="Choose a student" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem
                        v-for="student in students"
                        :key="student.id"
                        :value="String(student.id)"
                    >
                        {{ student.name }}
                    </SelectItem>
                </SelectContent>
            </Select>
            <InputError :message="errors.student_id" />
        </div>

        <div class="grid gap-2">
            <Label for="sponsor_id">Sponsor</Label>
            <Select
                name="sponsor_id"
                :default-value="asString(values.sponsor_id)"
                required
            >
                <SelectTrigger id="sponsor_id" class="w-full">
                    <SelectValue placeholder="Choose a sponsor" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem
                        v-for="sponsor in sponsors"
                        :key="sponsor.id"
                        :value="String(sponsor.id)"
                    >
                        {{ sponsor.name }}
                    </SelectItem>
                </SelectContent>
            </Select>
            <InputError :message="errors.sponsor_id" />
        </div>

        <div class="grid gap-2">
            <Label for="cents_per_minute">Cents per minute</Label>
            <Input
                id="cents_per_minute"
                name="cents_per_minute"
                type="number"
                min="1"
                step="1"
                required
                :default-value="values.cents_per_minute"
                placeholder="e.g. 5"
            />
            <InputError :message="errors.cents_per_minute" />
        </div>

        <div class="grid gap-2">
            <Label for="max_dollars">Maximum in dollars (optional)</Label>
            <Input
                id="max_dollars"
                name="max_dollars"
                type="number"
                min="0.01"
                step="0.01"
                :default-value="capDefault"
                placeholder="No cap"
            />
            <p class="text-xs text-muted-foreground">
                The sponsor never owes more than this, however long the student
                reads.
            </p>
            <InputError :message="errors.max_cents" />
        </div>

        <Button :disabled="processing">{{ submitLabel }}</Button>
    </Form>
</template>
