
<script setup>
import { ref, watch, onUnmounted } from 'vue'

import PuzzleCaptcha from './PuzzleCaptcha.vue'
import captchaService from '../../services/captchaService'

const props = defineProps({
    modelValue: {
        type: Boolean,
        default: false,
    },
})

const emit = defineEmits([
    'update:modelValue',
    'success',
    'error',
])

const puzzleRef = ref(null)

const challenge = ref(null)
const loading = ref(false)
const verifying = ref(false)
const success = ref(false)
const hasError = ref(false)
const errorMessage = ref('')

let closeTimer = null

async function loadChallenge() {
    if (loading.value || verifying.value) {
        return
    }

    loading.value = true
    challenge.value = null
    hasError.value = false
    errorMessage.value = ''
    success.value = false

    try {
        challenge.value =
            await captchaService.getChallenge()
    } catch (error) {
        hasError.value = true
        errorMessage.value = error.message

        emit('error', error)
    } finally {
        loading.value = false
    }
}

async function verifyPuzzle({
    challengeId,
    positionX,
}) {
    if (verifying.value) {
        return
    }

    verifying.value = true
    hasError.value = false
    errorMessage.value = ''

    try {
        const result =
            await captchaService.verifyChallenge({
                challenge_id: challengeId,
                position_x: positionX,
            })

        if (!result.success || !result.captcha_token) {
            throw new Error(
                result.message ||
                'La vérification du CAPTCHA a échoué.'
            )
        }

        success.value = true

        closeTimer = window.setTimeout(() => {
            emit(
                'success',
                result.captcha_token
            )

            close()
        }, 900)
    } catch (error) {
        hasError.value = true
        errorMessage.value = error.message

        puzzleRef.value?.reset()

        emit('error', error)

        if (error.status === 429) {
            closeTimer = window.setTimeout(() => {
                loadChallenge()
            }, 1000)
        }
    } finally {
        verifying.value = false
    }
}

function close() {
    if (
        loading.value ||
        verifying.value
    ) {
        return
    }

    emit(
        'update:modelValue',
        false
    )
}

function handleKeydown(event) {
    if (
        event.key === 'Escape' &&
        props.modelValue &&
        !loading.value &&
        !verifying.value
    ) {
        close()
    }
}

watch(
    () => props.modelValue,
    (isOpen) => {
        if (isOpen) {
            document.body.style.overflow = 'hidden'

            loadChallenge()
        } else {
            document.body.style.overflow = ''

            challenge.value = null
            errorMessage.value = ''
            hasError.value = false
            success.value = false

            if (closeTimer) {
                clearTimeout(closeTimer)
                closeTimer = null
            }
        }
    }
)

watch(
    () => props.modelValue,
    (isOpen) => {
        if (isOpen) {
            window.addEventListener(
                'keydown',
                handleKeydown
            )
        } else {
            window.removeEventListener(
                'keydown',
                handleKeydown
            )
        }
    },
    {
        immediate: true,
    }
)

onUnmounted(() => {
    // Restaurer le défilement de la page.
    document.body.style.overflow = ''

    // Supprimer l'écouteur clavier.
    window.removeEventListener(
        'keydown',
        handleKeydown
    )

    // Annuler le timer éventuel.
    if (closeTimer) {
        clearTimeout(closeTimer)
        closeTimer = null
    }
})


</script>

<style scoped>
.captcha-backdrop {
    z-index: 99999;

    background: rgba(
        15,
        23,
        42,
        0.70
    );

    backdrop-filter: blur(5px);
}

.captcha-modal-container {
    max-width: 620px;
}

.captcha-icon {
    width: 44px;
    height: 44px;

    flex-shrink: 0;

    color: var(
        --bs-primary,
        #0d6efd
    );

    background: rgba(
        var(
            --bs-primary-rgb,
            13, 110, 253
        ),
        0.12
    );
}

.captcha-success-icon {
    font-size: 5rem;

    animation:
        successPop
        0.5s ease;
}

.captcha-modal-enter-active,
.captcha-modal-leave-active {
    transition: opacity 0.25s ease;
}

.captcha-modal-enter-from,
.captcha-modal-leave-to {
    opacity: 0;
}

.captcha-modal-enter-active
.captcha-modal-container {
    animation:
        modalOpen
        0.3s ease;
}

@keyframes modalOpen {
    from {
        transform:
            translateY(20px)
            scale(0.97);

        opacity: 0;
    }

    to {
        transform:
            translateY(0)
            scale(1);

        opacity: 1;
    }
}

@keyframes successPop {
    from {
        transform: scale(0.5);
        opacity: 0;
    }

    to {
        transform: scale(1);
        opacity: 1;
    }
}

@media (max-width: 576px) {
    .captcha-backdrop {
        padding: 0.75rem !important;
    }
}
</style>
<template>
    <Teleport to="body">
        <Transition name="captcha-modal">
            <div
                v-if="modelValue"
                class="captcha-backdrop position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-3"
                role="dialog"
                aria-modal="true"
            >
                <div class="captcha-modal-container w-100">
                    <div class="bg-body rounded-4 shadow-lg overflow-hidden">
                        <!-- HEADER -->
                        <div
                            class="d-flex align-items-start justify-content-between gap-3 p-4 pb-2"
                        >
                            <div>
                                <div
                                    class="d-flex align-items-center gap-2"
                                >
                                    <div
                                        class="captcha-icon rounded-circle d-flex align-items-center justify-content-center"
                                    >
                                        <i class="bi bi-shield-lock-fill"></i>
                                    </div>

                                    <h5 class="fw-bold mb-0">
                                        Vérification de sécurité
                                    </h5>
                                </div>

                                <p
                                    class="text-secondary small mb-0 mt-2"
                                >
                                    Faites glisser la pièce du puzzle
                                    jusqu'à l'emplacement manquant.
                                </p>
                            </div>

                            <button
                                type="button"
                                class="btn-close"
                                aria-label="Fermer"
                                :disabled="loading || verifying"
                                @click="close"
                            ></button>
                        </div>

                        <!-- BODY -->
                        <div class="p-4 pt-3">
                            <!-- LOADING -->
                            <div
                                v-if="loading"
                                class="text-center py-5"
                            >
                                <div
                                    class="spinner-border text-primary"
                                    role="status"
                                ></div>

                                <p
                                    class="text-secondary mt-3 mb-0"
                                >
                                    Génération du CAPTCHA...
                                </p>
                            </div>

                            <!-- SUCCESS -->
                            <div
                                v-else-if="success"
                                class="text-center py-5"
                            >
                                <i
                                    class="bi bi-check-circle-fill text-success captcha-success-icon"
                                ></i>

                                <h5 class="fw-bold mt-3">
                                    Vérification réussie
                                </h5>

                                <p class="text-secondary mb-0">
                                    Vous pouvez maintenant continuer.
                                </p>
                            </div>

                            <!-- PUZZLE -->
                            <template v-else-if="challenge">
                                <PuzzleCaptcha
                                    ref="puzzleRef"
                                    :challenge="challenge"
                                    :disabled="verifying"
                                    :error="hasError"
                                    @verify="verifyPuzzle"
                                />

                                <div
                                    v-if="errorMessage"
                                    class="alert alert-danger d-flex align-items-center gap-2 mt-3 mb-0"
                                >
                                    <i class="bi bi-x-circle-fill"></i>

                                    <div>
                                        {{ errorMessage }}
                                    </div>
                                </div>
                            </template>

                            <!-- ERREUR CHARGEMENT -->
                            <div
                                v-else-if="errorMessage"
                                class="alert alert-danger mb-0"
                            >
                                {{ errorMessage }}
                            </div>
                        </div>

                        <!-- FOOTER -->
                        <div
                            class="d-flex justify-content-between align-items-center gap-3 p-4 pt-0"
                        >
                            <small class="text-secondary">
                                <i
                                    class="bi bi-shield-check me-1"
                                ></i>

                                Vérification sécurisée
                            </small>

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                :disabled="loading || verifying"
                                @click="loadChallenge"
                            >
                                <i
                                    class="bi bi-arrow-clockwise me-1"
                                ></i>

                                Nouveau puzzle
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
