<script setup lang="ts">
import { computed, nextTick, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { t } from '../i18n'
import { ads, type AdPlace } from '../lib/ads'

/**
 * One ad, framed like the rest of the platform and labelled as an ad. It
 * reserves its space so the page does not jump, and asks Google for a fresh
 * ad on each page the member opens.
 */
const props = defineProps<{ place: AdPlace }>()
const route = useRoute()
const slot = computed(() => (ads.value.show ? ads.value.slots[props.place] : undefined))
/** A new key per page, so each page gets its own ad request. */
const key = computed(() => `${props.place}:${route.fullPath}`)

async function fill(): Promise<void> {
    if (!slot.value) return
    await nextTick()
    try {
        ;(window.adsbygoogle = window.adsbygoogle || []).push({})
    } catch {
        /* blocked by an ad blocker, or already filled */
    }
}
onMounted(fill)
watch([key, slot], fill)
</script>

<template>
    <aside v-if="slot" class="ad-slot" :class="`ad-slot--${place}`" :aria-label="t('ads.label')">
        <span class="ad-slot__label">{{ t('ads.label') }}</span>
        <ins
            :key="key"
            class="adsbygoogle ad-slot__unit"
            style="display: block"
            :data-ad-client="ads.client ?? undefined"
            :data-ad-slot="slot"
            :data-ad-format="place === 'sidebar' ? 'rectangle' : 'auto'"
            data-full-width-responsive="true"
        />
    </aside>
</template>
