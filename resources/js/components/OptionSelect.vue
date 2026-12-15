<script setup lang="ts">
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import type { Option } from '@/types';

const props = defineProps<{
    id: string;
    name: string;
    options: Option[];
    defaultValue?: number | null;
    placeholder?: string;
}>();

const initial =
    props.defaultValue === null || props.defaultValue === undefined
        ? undefined
        : String(props.defaultValue);
</script>

<template>
    <Select :name="name" :default-value="initial" required>
        <SelectTrigger :id="id" class="w-full">
            <SelectValue :placeholder="placeholder" />
        </SelectTrigger>
        <SelectContent>
            <SelectItem
                v-for="option in options"
                :key="option.id"
                :value="String(option.id)"
            >
                {{ option.name }}
            </SelectItem>
        </SelectContent>
    </Select>
</template>
