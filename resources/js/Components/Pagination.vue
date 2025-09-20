<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    links: {
        type: Array,
        required: true
    }
})
</script>

<template>
  <div v-show="links.length > 3">
    <!-- Mobile -->
    <div class="flex flex-wrap my-8">
      <template v-for="(link, key) in links" :key="key">
        <div
          v-if="link.url === null"
          :key="`${key}-disabled`"
          class="mr-1 mb-1 px-3 py-2 text-sm leading-4 rounded-md"
          v-html="link.label"
        />
        <Link
          v-else
          :key="key"
          class="mr-1 disabled:text-gray-300 mb-1 px-3 py-2 hover:text-white text-sm leading-4 rounded-md hover:bg-white dark:hover:bg-gray-700"
          :class="{ 'bg-gray-50 dark:bg-gray-700 text-white': link.active }"
          :href="link.url"
          :preserve-state="true"
          :preserve-scroll="true"
          :replace="true"
        >
          <span class="" v-html="link.label"></span>
        </Link>
      </template>
    </div>
  </div>
</template>