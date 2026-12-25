<script setup lang="ts">
import DropFile from '@/components/DropFile.vue';
import InputError from '@/components/InputError.vue';
import LogTable from '@/components/log/LogTable.vue';
import Overlay from '@/components/Overlay.vue';
import QuizzesSearch from '@/components/QuizzesSearch.vue';
import ShowMessage from '@/components/ShowMessage.vue';
import Tiptap from '@/components/Tiptap.vue';
import SearchImage from '@/components/tmdb/SearchImage.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Switch } from '@/components/ui/switch';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import AppLayout from '@/layouts/AppLayout.vue';
import FormAnswers from '@/pages/Question/QuestionFormComponents/FormAnswers.vue';
import { index, store, update } from '@/routes/question';
import {
    Quiz,
    type aiQuestionText,
    type Answer,
    type BreadcrumbItem,
    type Log,
    type PostAnswerInfo,
    type Question,
} from '@/types';
import { Head, useForm } from '@inertiajs/vue3';
import { CircleX, InfoIcon } from '@lucide/vue';
import { computed, ref } from 'vue';
import FormPostAnswerInfo from './QuestionFormComponents/FormPostAnswerInfo.vue';
import GenerateQuestion from './QuestionFormComponents/GenerateQuestion.vue';

interface Props {
    question?: { data: object };
    message?: string;
    is_ai_available: boolean;
    is_tmdb_available: boolean;
    logs?: { data: Log[] };
}

const props = defineProps<Props>();

const question = props.question?.data as Question;
const isEditMode = computed(() => !!props.question);

type questionForm = {
    id: number | null;
    question: string;
    uploaded_image: File | null;
    uploaded_audio: File | null;
    tmdb_image: string;
    image: string;
    audio: string;
    post_answer_info: PostAnswerInfo;
    post_answer_image: File | null;
    quizzes: Quiz[];
    answer_images: File[];
    answers: Answer[];
    is_ai: boolean;
    is_manual: boolean;
};

const form = useForm<questionForm>({
    id: question?.id || null,
    question: question?.question || '',
    uploaded_image: null,
    uploaded_audio: null,
    tmdb_image: '',
    image: question?.image || '',
    audio: question?.audio || '',
    post_answer_info: question?.post_answer_info ?? { text: '', image: '' },
    post_answer_image: null,
    quizzes: question?.quizzes || [],
    answer_images: [],
    answers: question?.answers || [],
    is_ai: question?.is_ai || false,
    is_manual: question?.is_manual || false,
});

const answers = ref<Answer[]>(question?.answers || []);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Question List',
        href: index().url,
    },
];
if (isEditMode.value) {
    breadcrumbs.push({
        title: question.id.toString(),
        href: '/question/' + question.id + '/edit',
    });
} else {
    breadcrumbs.push({
        title: 'Create',
        href: '/create',
    });
}

const submitText = computed(() => {
    if (isEditMode.value) {
        return form.processing ? 'Updating...' : 'Update';
    } else {
        return form.processing ? 'Creating...' : 'Create';
    }
});

const submit = () => {
    if (isEditMode.value) {
        form.transform((data) => ({
            ...data,
            answers: JSON.stringify(answers.value),
            quizzes: form.quizzes.map((quiz) => quiz.id),
        })).post(update(question.id).url, {
            preserveScroll: true,
            preserveState: 'errors',
            onSuccess: () => form.reset(),
        });
    } else {
        form.transform((data) => ({
            ...data,
            answers: JSON.stringify(answers.value),
            quizzes: form.quizzes.map((quiz) => quiz.id),
        })).post(store().url, {
            preserveScroll: true,
            preserveState: 'errors',
            onSuccess: () => form.reset(),
        });
    }
};

const getEventFile = (e: Event): File | false => {
    const files = (e.target as HTMLInputElement).files;
    if (!files || !files[0]) {
        return false;
    }
    return files[0];
};
const setUploadedImage = (e: Event) => {
    const file = getEventFile(e);
    if (file) {
        form.uploaded_image = file;
    }
};
const setUploadedAudio = (e: Event) => {
    const file = getEventFile(e);
    if (file) {
        form.uploaded_audio = file;
    }
};
const setPostAnswerInfo = (value: PostAnswerInfo) => {
    form.post_answer_info = value;
    if (!value.image) {
        form.post_answer_image = null;
    }
};
const setPostAnswerImage = (file: File) => {
    form.post_answer_image = file;
};
const setUploadedAnswerImage = (data: {
    file?: File;
    index: number;
    tmdb_image?: string;
}) => {
    if (data.file) {
        form.answer_images.push(data.file);
        answers.value[data.index].image = data.file.name;
        answers.value[data.index].tmdb_image = '';
    } else if (data.tmdb_image) {
        answers.value[data.index].image = '';
        answers.value[data.index].tmdb_image = data.tmdb_image;
    }
};
const deleteImage = () => {
    form.image = '';
    form.uploaded_image = null;
    form.tmdb_image = '';
    question.image = '';
};
const deleteAudio = () => {
    form.audio = '';
    form.uploaded_audio = null;
    question.audio = '';
};
const deleteImageAnswer = (i: number) => {
    answers.value[i].image = '';
    answers.value[i].tmdb_image = '';
};
const deleteAnswer = (i: number) => {
    answers.value.splice(i, 1);
};
const addToFormAnswers = (answer: Answer) => {
    answers.value.push(answer);
};

const childFormAnswers = ref<InstanceType<typeof FormAnswers> | null>(null);

const useGenerateQuestion = (questionText: aiQuestionText) => {
    form.question = questionText.text;
    form.is_ai = true;
    const child = childFormAnswers.value;
    if (child) {
        answers.value = [];
        questionText.answers.forEach((answer) => {
            answers.value.push({
                id: child.generateRandomString(10),
                text: answer.answer,
                is_correct: answer.is_correct,
                image: '',
            });
        });
    }
};

const setImageFromTmdb = (file_path: string) => {
    form.tmdb_image = file_path;
};

const addToQuizzes = (searchedQuiz: Quiz) => {
    if (form.quizzes.some((quiz) => quiz.id === searchedQuiz.id) === false) {
        form.quizzes.push(searchedQuiz);
    }
};
const filterQuizzes = (searchedQuiz: Quiz) => {
    form.quizzes = form.quizzes.filter((quiz) => quiz.id !== searchedQuiz.id);
};
</script>

<template>
    <Head :title="isEditMode ? 'Update Question' : 'Create Question'" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container mx-auto p-4">
            <div class="mb-4 flex items-center justify-between">
                <h1 v-if="isEditMode" class="text-2xl font-bold">
                    Update Question
                </h1>
                <h1 v-else class="text-2xl font-bold">Create Question</h1>
            </div>
            <div class="mb-6 rounded-lg p-4 shadow">
                <div>
                    <ShowMessage class="mb-4" :message="props.message" />
                    <SearchImage
                        v-if="is_tmdb_available"
                        @set-image-from-tmdb="setImageFromTmdb"
                        class="mb-4"
                    ></SearchImage>
                    <GenerateQuestion
                        v-if="props.is_ai_available"
                        class="mb-4"
                        @use-generate-question="useGenerateQuestion"
                    ></GenerateQuestion>
                    <div class="mb-4 max-w-screen-sm">
                        <Label>Question</Label>
                        <tiptap
                            class="mt-1"
                            v-model="form.question"
                            :active-buttons="[
                                'bold',
                                'italic',
                                'strike',
                                'code',
                                'blockquote',
                                'bulletList',
                                'orderedList',
                                'undo',
                                'redo',
                            ]"
                        />
                        <InputError
                            class="mt-2"
                            :message="form.errors.question"
                        />
                    </div>
                    <div class="mb-4 md:w-sm">
                        <Label>Image</Label>
                        <div class="relative inline-block">
                            <img
                                v-if="question && question.image"
                                class="mt-1"
                                :src="'/storage/' + question.image"
                                srcset=""
                            />
                            <div
                                v-if="form && form.tmdb_image"
                                class="relative"
                            >
                                <div class="mb-4">
                                    <img :src="form.tmdb_image" srcset="" />
                                </div>
                            </div>
                            <div
                                class="absolute top-3 right-3"
                                v-if="
                                    (question && question.image) ||
                                    form.tmdb_image
                                "
                            >
                                <Button
                                    variant="destructive"
                                    @click="deleteImage"
                                >
                                    <CircleX />
                                </Button>
                            </div>
                        </div>
                        <div class="mt-2 md:w-sm">
                            <Overlay :isBlur="form.tmdb_image !== ''">
                                <DropFile
                                    id="question-image"
                                    class="mt-2"
                                    @input="setUploadedImage"
                                />
                            </Overlay>
                            <InputError
                                class="mt-2"
                                :message="form.errors.image"
                            />
                        </div>
                    </div>
                    <div class="mb-4">
                        <Label for="audio">Audio</Label>
                        <audio
                            v-if="question && question.audio"
                            class="mt-1"
                            ref="audio"
                            controls
                            :src="'/storage/' + question.audio"
                        />
                        <div class="mt-2" v-if="question && question.audio">
                            <Button variant="destructive" @click="deleteAudio"
                                >Delete Audio</Button
                            >
                        </div>
                        <div class="mt-2 md:w-sm">
                            <Input
                                class="mt-1 block"
                                id="audio"
                                type="file"
                                @input="setUploadedAudio"
                            />
                            <InputError
                                class="mt-2"
                                :message="form.errors.audio"
                            />
                        </div>
                    </div>
                    <div class="mb-4 rounded-xl border p-6">
                        <FormPostAnswerInfo
                            :model-value="form.post_answer_info"
                            :errors="form.errors"
                            @update:model-value="setPostAnswerInfo"
                            @set-image="setPostAnswerImage"
                        />
                    </div>
                    <div class="mb-4 space-y-2 md:w-sm">
                        <QuizzesSearch
                            @add-to-quizzes="addToQuizzes"
                            @filter-quizzes="filterQuizzes"
                            :quizzes="form.quizzes"
                        />
                    </div>
                    <div class="mb-4">
                        <Label for="is_ai">Is AI</Label><br />
                        <Switch id="is_ai" v-model="form.is_ai" />
                        <InputError class="mt-2" :message="form.errors.is_ai" />
                    </div>
                    <div class="mb-4">
                        <div class="flex flex-wrap">
                            <Label for="is_manual" class="mr-2"
                                >Manual input</Label
                            >
                            <TooltipProvider>
                                <Tooltip>
                                    <TooltipTrigger as-child>
                                        <Button
                                            variant="outline"
                                            size="icon"
                                            class="rounded-full"
                                        >
                                            <InfoIcon />
                                        </Button>
                                    </TooltipTrigger>
                                    <TooltipContent>
                                        <p>
                                            If enabled, players manually input
                                            the answers.
                                        </p>
                                    </TooltipContent>
                                </Tooltip>
                            </TooltipProvider>
                        </div>
                        <br />
                        <Switch id="is_manual" v-model="form.is_manual" />
                        <InputError
                            class="mt-2"
                            :message="form.errors.is_manual"
                        />
                    </div>
                    <div class="mb-4">
                        <form-answers
                            ref="childFormAnswers"
                            :answers="answers"
                            :is_manual="form.is_manual"
                            :errors="form.errors.answers"
                            @add-to-form-answers="addToFormAnswers"
                            @set-answer-image="setUploadedAnswerImage"
                            @delete-answer="deleteAnswer"
                            @delete-image-answer="deleteImageAnswer"
                        ></form-answers>
                    </div>
                    <Button
                        @click="submit"
                        :disabled="form.processing"
                        size="lg"
                    >
                        {{ submitText }}
                    </Button>
                </div>
            </div>

            <LogTable
                v-if="logs && logs.data"
                :items="logs.data"
                class="mb-4"
            />
        </div>
    </AppLayout>
</template>
