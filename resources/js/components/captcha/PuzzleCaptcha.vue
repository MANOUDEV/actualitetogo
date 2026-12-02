<script setup>
import {
    computed,
    onUnmounted,
    ref,
} from 'vue'

const props = defineProps({
    challenge: {
        type: Object,
        required: true,
    },

    disabled: {
        type: Boolean,
        default: false,
    },

    error: {
        type: Boolean,
        default: false,
    },
})

const emit = defineEmits([
    'verify',
])

const puzzleStage = ref(null)
const sliderTrack = ref(null)

const positionX = ref(0)
const dragging = ref(false)
const stageWidth = ref(0)

const imageWidth = computed(() =>
    props.challenge?.image?.width || 600
)

const imageHeight = computed(() =>
    props.challenge?.image?.height || 340
)

const pieceWidth = computed(() =>
    props.challenge?.piece?.width || 76
)

const pieceHeight = computed(() =>
    props.challenge?.piece?.height || 76
)

const piecePadding = computed(() =>
    props.challenge?.piece?.padding || 16
)

const pieceY = computed(() =>
    props.challenge?.piece?.y || 0
)

const sliderMin = computed(() =>
    props.challenge?.slider?.min || 0
)

const sliderMax = computed(() =>
    props.challenge?.slider?.max || 1
)

const scaleRatio = computed(() => {
    if (!stageWidth.value) {
        return 1
    }

    return (
        stageWidth.value /
        imageWidth.value
    )
})

const pieceDisplayWidth = computed(() =>
    (
        pieceWidth.value +
        (piecePadding.value * 2)
    ) * scaleRatio.value
)

const pieceDisplayHeight = computed(() =>
    (
        pieceHeight.value +
        (piecePadding.value * 2)
    ) * scaleRatio.value
)

const pieceDisplayX = computed(() =>
    (
        positionX.value -
        piecePadding.value
    ) * scaleRatio.value
)

const pieceDisplayY = computed(() =>
    (
        pieceY.value -
        piecePadding.value
    ) * scaleRatio.value
)

const progressPercent = computed(() => {
    const range =
        sliderMax.value -
        sliderMin.value

    if (range <= 0) {
        return 0
    }

    return (
        (
            positionX.value -
            sliderMin.value
        ) / range
    ) * 100
})

function updateStageSize() {
    if (!puzzleStage.value) {
        return
    }

    stageWidth.value =
        puzzleStage.value.clientWidth
}

function handleBackgroundLoad() {
    updateStageSize()
}

function startDrag(event) {
    if (props.disabled) {
        return
    }

    event.preventDefault()

    dragging.value = true

    sliderTrack.value?.setPointerCapture(
        event.pointerId
    )

    updatePositionFromPointer(event)
}

function moveDrag(event) {
    if (
        !dragging.value ||
        props.disabled
    ) {
        return
    }

    updatePositionFromPointer(event)
}

function endDrag(event) {
    if (!dragging.value) {
        return
    }

    dragging.value = false

    updatePositionFromPointer(event)

    if (
        sliderTrack.value?.hasPointerCapture(
            event.pointerId
        )
    ) {
        sliderTrack.value.releasePointerCapture(
            event.pointerId
        )
    }

    emit('verify', {
        challengeId:
            props.challenge.challenge_id,

        positionX:
            Math.round(
                positionX.value
            ),
    })
}

function cancelDrag() {
    dragging.value = false
}

function updatePositionFromPointer(event) {
    if (!sliderTrack.value) {
        return
    }

    const rect =
        sliderTrack.value.getBoundingClientRect()

    let percent =
        (
            event.clientX -
            rect.left
        ) / rect.width

    percent = Math.max(
        0,
        Math.min(1, percent)
    )

    positionX.value = Math.round(
        sliderMin.value +
        (
            percent *
            (
                sliderMax.value -
                sliderMin.value
            )
        )
    )
}

function reset() {
    positionX.value =
        sliderMin.value
}

function handleResize() {
    updateStageSize()
}

window.addEventListener(
    'resize',
    handleResize
)

onUnmounted(() => {
    window.removeEventListener(
        'resize',
        handleResize
    )
})

defineExpose({
    reset,
})
</script>

<style scoped>
.puzzle-captcha {
    user-select: none;
}

.puzzle-piece {
    z-index: 5;

    pointer-events: none;

    filter:
        drop-shadow(
            0 6px 8px
            rgba(0, 0, 0, 0.25)
        );

    transition:
        left 0.05s linear;
}

.puzzle-piece-error {
    animation:
        puzzleShake
        0.35s ease-in-out;
}

.puzzle-slider-track {
    height: 50px;

    cursor: pointer;

    touch-action: none;

    background:
        var(
            --bs-secondary-bg,
            #e9ecef
        );
}

.puzzle-slider-progress {
    background:
        rgba(
            var(
                --bs-primary-rgb,
                13, 110, 253
            ),
            0.18
        );
}

.puzzle-slider-button {
    width: 50px;
    height: 50px;

    transform:
        translate(-50%, -50%);

    color:
        var(
            --bs-primary,
            #0d6efd
        );

    background:
        var(
            --bs-body-bg,
            #ffffff
        );

    border:
        1px solid
        rgba(0, 0, 0, 0.08);
}

.puzzle-slider-disabled {
    pointer-events: none;

    opacity: 0.65;
}

@keyframes puzzleShake {
    0%,
    100% {
        transform:
            translateX(0);
    }

    25% {
        transform:
            translateX(-8px);
    }

    75% {
        transform:
            translateX(8px);
    }
}

@media (max-width: 576px) {
    .puzzle-slider-track {
        height: 46px;
    }

    .puzzle-slider-button {
        width: 46px;
        height: 46px;
    }
}
</style>
<template>
    <div class="puzzle-captcha w-100">
        <div
            ref="puzzleStage"
            class="position-relative w-100 overflow-hidden rounded-4 shadow-sm bg-light"
            :style="{
                aspectRatio: `${imageWidth} / ${imageHeight}`,
            }"
        >
            <img
                :src="challenge.background_image"
                class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
                draggable="false"
                @load="handleBackgroundLoad"
            >

            <img
                :src="challenge.piece_image"
                class="position-absolute puzzle-piece"
                :class="{
                    'puzzle-piece-error': error,
                }"
                :style="{
                    width: `${pieceDisplayWidth}px`,
                    height: `${pieceDisplayHeight}px`,
                    left: `${pieceDisplayX}px`,
                    top: `${pieceDisplayY}px`,
                }"
                draggable="false"
            >
        </div>

        <div
            class="d-flex align-items-center justify-content-center gap-2 mt-3 text-secondary small"
        >
            <i class="bi bi-hand-index-thumb"></i>

            <span>
                Faites glisser la pièce jusqu'à la zone manquante.
            </span>
        </div>

        <div
            ref="sliderTrack"
            class="puzzle-slider-track position-relative mt-3 rounded-pill"
            :class="{
                'puzzle-slider-disabled': disabled,
            }"
            @pointerdown="startDrag"
            @pointermove="moveDrag"
            @pointerup="endDrag"
            @pointercancel="cancelDrag"
        >
            <div
                class="puzzle-slider-progress position-absolute top-0 start-0 h-100 rounded-pill"
                :style="{
                    width: `${progressPercent}%`,
                }"
            ></div>

            <div
                class="puzzle-slider-button position-absolute top-50 translate-middle-y rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                :style="{
                    left: `${progressPercent}%`,
                }"
            >
                <i class="bi bi-arrows-move"></i>
            </div>
        </div>

        <div
            v-if="disabled"
            class="d-flex justify-content-center align-items-center gap-2 mt-3 text-primary small"
        >
            <div
                class="spinner-border spinner-border-sm"
            ></div>

            Vérification en cours...
        </div>
    </div>
</template>
