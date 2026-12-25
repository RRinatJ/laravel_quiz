<script setup lang="ts">
import { computed, onBeforeUnmount, ref, watch } from 'vue';

interface Props {
    seconds: number;
    showTimer: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    showTimer: false,
});

const emit = defineEmits<{
    complete: [];
}>();

const remaining = ref(Math.max(0, Math.ceil(props.seconds)));
let timer: ReturnType<typeof setInterval> | null = null;

const clearTimer = () => {
    if (timer) {
        clearInterval(timer);
        timer = null;
    }
};

const startTimer = () => {
    clearTimer();
    remaining.value = Math.max(0, Math.ceil(props.seconds));

    if (remaining.value === 0) {
        emit('complete');
        return;
    }

    timer = setInterval(() => {
        if (remaining.value <= 1) {
            remaining.value = 0;
            clearTimer();
            emit('complete');
            return;
        }

        remaining.value -= 1;
    }, 1000);
};

watch(
    () => props.seconds,
    () => startTimer(),
    { immediate: true },
);

onBeforeUnmount(clearTimer);

const display = computed(() => {
    const minutes = Math.floor(remaining.value / 60);
    const secs = remaining.value % 60;
    return `${String(minutes).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
});

const progress = computed(() => {
    const total = Math.max(1, Math.ceil(props.seconds));
    return Math.max(0, Math.min(100, (remaining.value / total) * 100));
});

const isLow = computed(() => remaining.value > 0 && remaining.value <= 5);
</script>

<template>
    <div
        class="mx-auto w-full max-w-xs rounded-2xl border border-border bg-card px-4 py-4 text-card-foreground shadow-sm sm:max-w-sm sm:px-6"
        role="timer"
        aria-live="polite"
        :aria-label="`Time remaining ${display}`"
    >
        <p
            v-if="showTimer"
            class="text-center text-xs font-medium tracking-[0.2em] text-muted-foreground uppercase"
        >
            Time left
        </p>
        <div v-if="showTimer" class="mt-2 flex items-center justify-center">
            <span
                :key="remaining"
                class="countdown-digit text-4xl font-bold tabular-nums sm:text-5xl"
                :class="isLow ? 'text-destructive' : 'text-foreground'"
            >
                {{ display }}
            </span>
        </div>
        <div class="mt-4 h-2 overflow-hidden rounded-full bg-muted">
            <div
                class="h-full rounded-full transition-[width] duration-1000 ease-linear"
                :class="isLow ? 'bg-destructive' : 'bg-primary'"
                :style="{ width: `${progress}%` }"
            ></div>
        </div>
    </div>
</template>

<style scoped>
.countdown-digit {
    animation: countdown-pop 280ms ease-out;
}

@keyframes countdown-pop {
    0% {
        transform: scale(1.15);
        opacity: 0.55;
    }

    100% {
        transform: scale(1);
        opacity: 1;
    }
}
</style>
