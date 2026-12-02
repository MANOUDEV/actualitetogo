<script setup>
import { ref, onMounted } from 'vue';
import moment from 'moment';
import { useStore } from 'vuex';

const store = useStore();
const loading = ref(true);
const publicationsPopularsData = ref({});
const publicationsPopularsMessage = ref(null);
const empty = ref(2);

const truncateWords = (text, limit = 8) => {
    if (!text) return '';

    const words = text.trim().split(/\s+/);

    return words.length > limit
        ? words.slice(0, limit).join(' ') + '...'
        : text;
};

const getResults = async () => {
  loading.value = true;
  await store.dispatch('articlesPopulars/articlesPopularsDataRequest', {});

  const status = store.getters['articlesPopulars/getInfosArticlesPopularsStatus'];
  const message = store.getters['articlesPopulars/getInfosArticlesPopularsMessage'];
  const data = store.getters['articlesPopulars/getInfosArticlesPopularsData'];

  if (status === 'success') {
    publicationsPopularsData.value = data;
    empty.value = 0;
  } else {
    publicationsPopularsMessage.value = message;
    empty.value = status === 'empty' ? 1 : 3;
  }
  loading.value = false;
};

const article = (slug) => {
  window.location = `/${slug}`;
};


const categoryh = (slug) => {
  window.location = `/${slug}`;
};

const author = (slug) => {
  window.location = `/authors/${slug}`;
};


const getImage = (slug) => slug;

onMounted(() => {
  getResults();
});
</script>
<template>
  <article class="popular-post" v-for="info in publicationsPopularsData" :key="info.id">
    <img :src="getImage(info.cover_media.file_url)" :alt="info.title">
    <div>
      <span v-for="category in info.categories" :key="category.id" @click="categoryh(category.slug)" style="cursor: pointer">{{ category.name }}  &nbsp; </span>
      <h4 @click="article(info.slug)" style="cursor: pointer"  v-html="truncateWords(info.short_title, 8)"></h4>
      <small>
        <span @click="author(info.author.slug)" style="cursor: pointer"> {{ info.author.author_name }} </span> · {{ moment(info.published_at).format("DD/MM/YYYY") }}
      </small>
    </div>
  </article>
</template>
