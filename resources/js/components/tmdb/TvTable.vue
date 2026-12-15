<script setup lang="ts">
import { Button } from '@/components/ui/button';
const emit = defineEmits(['searchImages']);

interface Props {
    results: Array<{
        id: number;
        original_name: string;
        name: string;
        overview: string;
        poster_path: string | null;
        first_air_date: string;
    }>;
    tmdbImageBaseUrl?: string;
}
defineProps<Props>();

const emitEvent = (tv_id: number) => {
    emit('searchImages', tv_id);
};
</script>

<template>
    <div class="overflow-x-auto">
        <div class="inline-block min-w-full align-middle">
            <div class="rounded-lg border">
                <table class="min-w-full table-auto divide-y">
                    <thead>
                        <tr>
                            <th
                                scope="col"
                                class="p-5 text-left text-sm leading-6 font-semibold capitalize"
                            >
                                Original name
                            </th>
                            <th
                                scope="col"
                                class="p-5 text-left text-sm leading-6 font-semibold capitalize"
                            >
                                Overview
                            </th>
                            <th
                                scope="col"
                                class="p-5 text-left text-sm leading-6 font-semibold capitalize"
                            >
                                Poster
                            </th>
                            <th
                                scope="col"
                                class="p-5 text-left text-sm leading-6 font-semibold capitalize"
                            >
                                Release date
                            </th>
                            <th
                                scope="col"
                                class="p-5 text-left text-sm leading-6 font-semibold capitalize"
                            >
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="tv in results" :key="tv.id">
                            <td class="p-5 text-sm leading-6 font-medium">
                                {{ tv.original_name }} ({{ tv.name }})
                            </td>
                            <td class="p-5 text-sm leading-6 font-medium">
                                {{ tv.overview }}
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex w-24 items-center gap-3">
                                    <img
                                        v-if="tv.poster_path"
                                        :src="tmdbImageBaseUrl + tv.poster_path"
                                        srcset=""
                                    />
                                </div>
                            </td>
                            <td class="p-5 text-sm leading-6 font-medium">
                                {{ tv.first_air_date }}
                            </td>
                            <td class="flex items-center gap-0.5 p-5">
                                <Button
                                    @click="emitEvent(tv.id)"
                                    variant="secondary"
                                    >Get Images</Button
                                >
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
