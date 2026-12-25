<script setup lang="ts">
import CountdownTimer from '@/components/CountdownTimer.vue';
import PublicAppTemplate from '@/components/PublicAppTemplate.vue';
import { edit, set_update } from '@/routes/game';
import { AnswerInGame, Game } from '@/types';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { computed, onBeforeUnmount, ref } from 'vue';
import AnswersGame from './GameComponents/AnswersGame.vue';
import AnswersManualInputGame from './GameComponents/AnswersManualInputGame.vue';
import HeaderGame from './GameComponents/HeaderGame.vue';
import HintsGame from './GameComponents/HintsGame.vue';
import LikeGame from './GameComponents/LikeGame.vue';
import NavigationBottomButtons from './GameComponents/NavigationBottomButtons.vue';
import QuestionGame from './GameComponents/QuestionGame.vue';
import QuestionIsAi from './GameComponents/QuestionIsAi.vue';
import ResultHeaderGame from './GameComponents/ResultHeaderGame.vue';
import ResultTableGame from './GameComponents/ResultTableGame.vue';
import TmdbImageGame from './GameComponents/TmdbImageGame.vue';

interface Props {
    game: Game;
    answers: AnswerInGame[];
    questionsCount: number;
    currentStep: number;
    error: string;
    message: string;
    correct_answer_id: number | null;
    firstQuestion: boolean;
    countDown: number;
    tmdbImage: boolean;
    show_correct_answer?: boolean;
    chosen_answer_id: number | null;
    quizLikeInfo: {
        liked: boolean;
        count: string;
    };
}

const props = defineProps<Props>();

const timer = ref(0);
const postAnswerInfoTimer = ref(0);

const page = usePage();
const user = page.props.auth.user;
const countDown = ref(props.countDown);
const isErrorMode = computed(() => props.error.length !== 0);
const isMessageMode = computed(() => props.message.length !== 0);
const isAudioMode = computed(() => !!props.game.question?.audio);
const showCorrectAnswerMode = computed(() => props.show_correct_answer);
const isStarted = ref(true);
const postAnswerInfo = computed(
    () =>
        props.game.question?.post_answer_info?.text ||
        props.game.question?.post_answer_info?.image,
);
const showPostAnswerInfo = ref(false);
const postAnswerInfoCountDown = ref(5);

if (props.firstQuestion === true && isAudioMode.value) {
    isStarted.value = false;
}

onBeforeUnmount(() => {
    if (timer.value !== null) {
        clearTimeout(timer.value);
    }
    if (postAnswerInfoTimer.value !== null) {
        clearTimeout(postAnswerInfoTimer.value);
    }
});

type typeForm = {
    answer_id: number | null;
    sort_array: (number | string)[];
    fifty_fifty_hint: boolean;
    can_skip: boolean;
    next: boolean;
    answer_manual_input: string;
    showPostAnswerInfo: boolean;
};

const form = useForm<typeForm>({
    answer_id: null,
    sort_array: props.answers ? props.answers.map((a) => a.id) : [],
    fifty_fifty_hint: false,
    can_skip: false,
    next: false,
    answer_manual_input: '',
    showPostAnswerInfo: false,
});

const completionPrcnt = computed(() => {
    if (props.currentStep === 0) {
        return 0;
    }
    return Math.round((props.currentStep / props.questionsCount) * 100);
});

const correctPrcnt = computed(() => {
    if (props.game.correct_count === 0) {
        return 0;
    }
    return Math.round((props.game.correct_count / props.questionsCount) * 100);
});

const hintsUsed = computed(() => {
    let hintsUsed = 0;
    let hintsAvailable = 0;
    if (props.game.quiz.fifty_fifty_hint) {
        hintsAvailable += 1;
        if (!props.game.fifty_fifty_hint) {
            hintsUsed += 1;
        }
    }
    if (props.game.quiz.can_skip) {
        hintsAvailable += 1;
        if (!props.game.can_skip) {
            hintsUsed += 1;
        }
    }
    return hintsUsed + '/' + hintsAvailable;
});

const setAnswerId = (choserAnswerId: number) => {
    form.answer_id = choserAnswerId;
    if (postAnswerInfo.value) {
        showPostAnswerInfo.value = true;
        clearTimeout(timer.value);
        form.showPostAnswerInfo = true;
        postInfoCountDownTimer();
    } else {
        sendRequest();
    }
};

const postInfoCountDownTimer = () => {
    if (
        postAnswerInfoCountDown.value !== undefined &&
        postAnswerInfoCountDown.value > 0
    ) {
        postAnswerInfoTimer.value = setTimeout(() => {
            postAnswerInfoCountDown.value -= 1;
            postInfoCountDownTimer();
        }, 1000);
    } else {
        sendRequest();
    }
};

const Next = () => {
    form.answer_id = props.chosen_answer_id;
    form.next = true;
    sendRequest();
};

const sendAnswerManualInput = (answerManualInput: string) => {
    form.answer_manual_input = answerManualInput;
    sendRequest();
};

const fiftyFiftyHint = () => {
    form.fifty_fifty_hint = true;
    sendRequest();
};

const skipQuestion = () => {
    form.can_skip = true;
    sendRequest();
};

const sendRequest = () => {
    form.submit(edit(props.game.id), {
        preserveScroll: true,
        preserveState: 'errors',
    });
    clearTimeout(timer.value);
};

const countDownTimer = () => {
    if (countDown.value !== undefined && countDown.value > 0) {
        timer.value = setTimeout(() => {
            countDown.value -= 1;
            countDownTimer();
        }, 1000);
    } else {
        sendRequest();
    }
};

const startAudio = () => {
    axios.get(set_update.url(props.game.id)).then((response) => {
        if (response.data && response.data.status !== undefined) {
            isStarted.value = true;
            countDownTimer();
        }
    });
};

if (
    isErrorMode.value ||
    isMessageMode.value ||
    isStarted.value === false ||
    showCorrectAnswerMode.value
) {
    //
} else {
    countDownTimer();
}
</script>

<template>
    <Head title="Game" />
    <div>
        <PublicAppTemplate>
            <div id="showGame">
                <HeaderGame
                    v-if="isErrorMode === false && isMessageMode === false"
                    :quiz_title="game.quiz.title"
                    :countDown="countDown"
                    :currentStep="currentStep"
                    :questionsCount="questionsCount"
                    :сompletionPrcnt="completionPrcnt"
                />
                <main class="mt-6">
                    <div
                        v-if="isErrorMode === false && isMessageMode === false"
                        class="question"
                    >
                        <div v-if="!showPostAnswerInfo">
                            <QuestionGame
                                v-if="game.question"
                                :question="game.question"
                                :isAudioMode="isAudioMode"
                                :autoPlayAudio="
                                    isErrorMode === false &&
                                    isMessageMode === false
                                "
                                :isStarted="isStarted"
                                @startAudio="startAudio"
                            />
                            <AnswersGame
                                v-if="game.question?.is_manual === false"
                                :answers="answers"
                                :correct_answer_id="correct_answer_id"
                                :showCorrectAnswerMode="showCorrectAnswerMode"
                                :chosen_answer_id="chosen_answer_id"
                                @setAnswerId="setAnswerId"
                            />
                            <AnswersManualInputGame
                                v-else
                                class="mt-4"
                                :answers="answers"
                                :showCorrectAnswerMode="showCorrectAnswerMode"
                                :correct_answer_id="correct_answer_id"
                                @sendAnswerManualInput="sendAnswerManualInput"
                            />
                            <HintsGame
                                v-if="showCorrectAnswerMode === false"
                                :fifty_fifty_hint="game.fifty_fifty_hint"
                                :can_skip="game.can_skip"
                                @fiftyFiftyHint="fiftyFiftyHint()"
                                @skipQuestion="skipQuestion()"
                            />
                        </div>
                        <div
                            v-if="showPostAnswerInfo"
                            class="mt-6 rounded-lg border border-[#dbe0e6] p-4 shadow-sm"
                        >
                            <p
                                v-if="game.question?.post_answer_info?.text"
                                class="whitespace-pre-line"
                            >
                                {{ game.question.post_answer_info.text }}
                            </p>
                            <img
                                v-if="game.question?.post_answer_info?.image"
                                class="mt-2 max-w-full"
                                :src="
                                    '/storage/' +
                                    game.question.post_answer_info.image
                                "
                                alt="Post answer info"
                            />
                            <CountdownTimer class="mt-4" :seconds="5" />
                        </div>
                        <div class="mt-6 flex justify-center gap-4">
                            <button
                                v-if="showCorrectAnswerMode"
                                class="option info"
                                @click="Next"
                            >
                                Next
                            </button>
                        </div>
                        <TmdbImageGame v-if="tmdbImage" />
                        <QuestionIsAi v-if="game.question?.is_ai" />
                    </div>
                    <div v-else>
                        <ResultHeaderGame
                            :quiz_title="game.quiz.title"
                            :user_name="user ? user.name : 'Player'"
                            :isErrorMode="isErrorMode"
                            :correctPrcnt="correctPrcnt"
                        />
                        <div
                            class="rounded-xl border border-[#dbe0e6] shadow-sm"
                        >
                            <ResultTableGame
                                :correctCount="game.correct_count"
                                :questionsCount="questionsCount"
                                :correctPrcnt="correctPrcnt"
                                :timeTaken="game.time_taken"
                                :hintsUsed="hintsUsed"
                                :isErrorMode="isErrorMode"
                            />
                            <LikeGame
                                :quizLikeInfo="quizLikeInfo"
                                :quiz_id="game.quiz.id"
                                :is_authenticated="!!user"
                            />
                        </div>
                        <NavigationBottomButtons :quiz_id="game.quiz.id" />
                    </div>
                </main>
            </div>
        </PublicAppTemplate>
    </div>
</template>
