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
            <div class="rounded-lg border border-gray-300">
                <table class="min-w-full table-auto divide-y divide-gray-300">
                    <thead>
                        <tr class="bg-gray-50">
                            <th
                                scope="col"
                                class="p-5 text-left text-sm leading-6 font-semibold text-gray-900 capitalize"
                            >
                                Original name
                            </th>
                            <th
                                scope="col"
                                class="p-5 text-left text-sm leading-6 font-semibold text-gray-900 capitalize"
                            >
                                Overview
                            </th>
                            <th
                                scope="col"
                                class="p-5 text-left text-sm leading-6 font-semibold text-gray-900 capitalize"
                            >
                                Poster
                            </th>
                            <th
                                scope="col"
                                class="p-5 text-left text-sm leading-6 font-semibold text-gray-900 capitalize"
                            >
                                Release date
                            </th>
                            <th
                                scope="col"
                                class="p-5 text-left text-sm leading-6 font-semibold text-gray-900 capitalize"
                            >
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-300">
                        <tr
                            v-for="tv in results"
                            :key="tv.id"
                            class="bg-white transition-all duration-500 hover:bg-gray-50"
                        >
                            <td
                                class="p-5 text-sm leading-6 font-medium text-gray-900"
                            >
                                {{ tv.original_name }} ({{ tv.name }})
                            </td>
                            <td
                                class="p-5 text-sm leading-6 font-medium text-gray-900"
                            >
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
                            <td
                                class="p-5 text-sm leading-6 font-medium text-gray-900"
                            >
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
