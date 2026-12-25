<script setup lang="ts">
import DropFile from '@/components/DropFile.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { type PostAnswerInfo } from '@/types';
import { computed, ref } from 'vue';

interface Props {
    modelValue: PostAnswerInfo;
    errors?: Record<string, string>;
}

const props = defineProps<Props>();

const emit = defineEmits(['update:modelValue', 'setImage']);

const text = computed({
    get: () => props.modelValue.text ?? '',
    set: (value: string) =>
        emit('update:modelValue', { ...props.modelValue, text: value }),
});

const selectedFileName = ref('');

const setUploadedImage = (e: Event) => {
    const files = (e.target as HTMLInputElement).files;
    const file = files?.[0];
    if (file) {
        selectedFileName.value = file.name;
        emit('setImage', file);
    }
};

const deleteImage = () => {
    selectedFileName.value = '';
    emit('update:modelValue', { ...props.modelValue, image: '' });
};
</script>

<template>
    <div>
        <Label for="post_answer_info_text">Post answer info</Label>
        <p class="mt-1 text-sm text-muted-foreground">
            Optional text and image shown after a player answers this question.
        </p>
        <div class="mt-2 max-w-screen-sm space-y-4">
            <div>
                <Input
                    id="post_answer_info_text"
                    v-model="text"
                    placeholder="Additional text"
                />
                <InputError
                    class="mt-2"
                    :message="errors?.['post_answer_info.text']"
                />
            </div>
            <div class="md:w-sm">
                <div v-if="modelValue.image || selectedFileName">
                    <img
                        v-if="modelValue.image"
                        class="mt-1"
                        :src="'/storage/' + modelValue.image"
                        alt="Post answer info"
                    />
                    <p v-if="selectedFileName" class="mt-1 text-sm">
                        {{ selectedFileName }}
                    </p>
                    <Button
                        class="mt-2"
                        variant="destructive"
                        @click="deleteImage"
                    >
                        Delete Image
                    </Button>
                </div>
                <DropFile
                    id="post_answer_info_image"
                    class="mt-2"
                    @input="setUploadedImage"
                />
                <InputError
                    class="mt-2"
                    :message="
                        errors?.['post_answer_info.image'] ??
                        errors?.post_answer_image
                    "
                />
            </div>
        </div>
    </div>
</template>
