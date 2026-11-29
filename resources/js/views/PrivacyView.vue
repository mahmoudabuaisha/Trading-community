<script setup lang="ts">
import { computed } from 'vue'
import AuthScene from '../components/AuthScene.vue'
import { cycleLocale, locale, messages, t } from '../i18n'

/** The privacy policy: open to everyone, required by Google AdSense and Google sign-in. */
const sections = computed(() => messages.value.privacyPolicy.sections)
</script>

<template>
    <main class="auth-page legal-page">
        <AuthScene />
        <header class="auth-topbar">
            <button type="button" class="chip-btn" :aria-label="t('nav.switchLang')" @click="cycleLocale()">
                {{ locale.toUpperCase() }}
            </button>
        </header>
        <article class="legal">
            <h1>{{ t('privacyPolicy.title') }}</h1>
            <p class="hint">{{ t('privacyPolicy.updated') }}</p>
            <p>{{ t('privacyPolicy.intro') }}</p>
            <section v-for="section in sections" :key="section.head">
                <h2>{{ section.head }}</h2>
                <p v-for="(line, index) in section.body" :key="index">{{ line }}</p>
            </section>
            <RouterLink :to="{ name: 'auth' }" class="btn btn--outline">{{ t('privacyPolicy.back') }}</RouterLink>
        </article>
    </main>
</template>
