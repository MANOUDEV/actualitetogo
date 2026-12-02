<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useStore } from 'vuex';
import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';
import PuzzleCaptchaModal from '@/components/captcha/PuzzleCaptchaModal.vue'

const store = useStore();
const loading = ref(false);
const email = ref(null);
const website = ref(null);
const form_time = ref(Math.floor(Date.now() / 1000));
const newsLettersErrors = ref({});
const newsLettersMessage = ref(null);

const showCaptcha = ref(false)

const handleSubmit = () => {

    /**
     * On n'envoie PAS directement.
     */
    showCaptcha.value = true
}

let interval = null;

onMounted(() => {
    interval = setInterval(() => {
        form_time.value = Math.floor(Date.now() / 1000);
    }, 1000);
});

onUnmounted(() => {
    clearInterval(interval);
});

const saveNewsletter = async (captchaToken) => {
    loading.value = true;
    newsLettersErrors.value = [];
    newsLettersMessage.value = null;

    await store.dispatch('newsletter/newsletterRequest', { email: email.value, website: website.value, form_time: form_time.value,  captcha_token: captchaToken, });

    const status = store.getters['newsletter/getNewsletterStatus'];
    const message = store.getters['newsletter/getNewsletterMessage'];
    const errors = store.getters['newsletter/getNewsletterErrors'];

    if (status === 'success') {

        loading.value = false

        Swal.fire({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            },
            icon: 'success',
            title: message
        })


        email.value = null

    } else {

        loading.value = false

        if (status === 'failed') {

            newsLettersErrors.value = errors;
            newsLettersMessage.value = message;

            Swal.fire({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                },
                icon: 'error',
                title: message
            })

        } else {
            Swal.fire({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                },
                icon: 'error',
                title: message
            })
            newsLettersMessage.value = message;
            newsLettersErrors.value = [];
        }
    }
    loading.value = false;
};

</script>
<template>
    <form class="input-group mt-2" @submit.prevent="handleSubmit">
        <input v-if="newsLettersErrors.email" required type="email" name="email" v-model="email"
            class="form-control is-invalid" placeholder="Entrez votre email " />
        <input v-else required type="email" name="email" v-model="email" class="form-control "
            placeholder="Entrez votre email " />
        <!-- 🕵️ Bot trap (caché) -->
        <input type="text" v-model="website" name="website" style="display:none">
        <!-- ⏱️ Timestamp -->

        <input type="hidden" v-model="form_time" name="form_time">
        <button type="submit" class="btn btn-primary m-0"  v-if="!loading"><i
                class="bi bi-send"></i></button>
        <button type="button" class="btn btn-primary m-0 muted" v-else>
            <i style="color: #fff" class="fa fa-spinner fa-1x fa-spin fa-fw"></i>
            <span class="sr-only">Loading...</span>
        </button>
    </form>
    <div v-if="newsLettersErrors.email">
        <div v-for="errorEmail in newsLettersErrors.email" :key="errorEmail" class="form-text mt-2 text-white">
            {{ errorEmail }}
        </div>
    </div>
    <small v-else class="form-text mt-2 text-white">
        En vous abonnant, vous acceptez notre politique de confidentialité.
    </small>
     <PuzzleCaptchaModal
        v-model="showCaptcha"
        @success="saveNewsletter"
    />
    
</template>
