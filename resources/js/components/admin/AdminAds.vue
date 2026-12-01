<script setup lang="ts">
import { BadgeDollarSign, Save } from 'lucide-vue-next'
import { onMounted, reactive, ref } from 'vue'
import { ApiError, request } from '../../data/http'
import { t } from '../../i18n'
import { loadAds, type AdPlace } from '../../lib/ads'
import { useUiStore } from '../../stores/ui'

/** Switch Google ads on and give each place its ad unit (made in AdSense). */
const ui = useUiStore()
const PLACES: AdPlace[] = ['home', 'sidebar', 'content', 'lists']
const client = ref<string | null>(null)
const form = reactive({
    enabled: false,
    slots: { home: '', sidebar: '', content: '', lists: '' } as Record<AdPlace, string>,
})
const errors = ref<Record<string, string[]>>({})
const saving = ref(false)
const loaded = ref(false)

type Payload = { enabled: boolean; slots: Record<AdPlace, string>; client: string | null }
function apply(data: Payload): void {
    client.value = data.client
    form.enabled = data.enabled
    Object.assign(form.slots, data.slots)
}

onMounted(async () => {
    try {
        apply(await request<Payload>('GET', '/admin/ads'))
    } catch (error) {
        ui.failure(error)
    } finally {
        loaded.value = true
    }
})

async function save(): Promise<void> {
    saving.value = true
    errors.value = {}
    try {
        const slots = Object.fromEntries(PLACES.map((place) => [place, form.slots[place].replace(/\D/g, '')]))
        apply(await request<Payload>('PUT', '/admin/ads', { enabled: form.enabled, slots }))
        await loadAds()
        ui.success(t('admin.adsSaved'))
    } catch (error) {
        if (error instanceof ApiError && error.status === 422) errors.value = error.errors
        else ui.failure(error)
    } finally {
        saving.value = false
    }
}
</script>

<template>
    <form v-if="loaded" class="panel stack" @submit.prevent="save">
        <div class="section-head">
            <div>
                <h3>{{ t('admin.adsHead') }}</h3>
                <p>{{ t('admin.adsSub') }}</p>
            </div>
            <BadgeDollarSign :size="18" class="gold" aria-hidden="true" />
        </div>
        <p class="copy-status" :class="{ 'copy-status--off': !client }">
            {{ client ? t('admin.adsClient', { id: client }) : t('admin.adsNoClient') }}
        </p>
        <label class="setting-row">
            <span>
                <b>{{ t('admin.adsEnabled') }}</b>
                <small>{{ t('admin.adsEnabledHint') }}</small>
            </span>
            <input v-model="form.enabled" type="checkbox" class="switch" :disabled="!client" />
        </label>
        <div class="form-grid form-grid--two">
            <label v-for="place in PLACES" :key="place" class="field">
                <span>{{ t(`admin.adsPlaces.${place}`) }}</span>
                <input
                    v-model="form.slots[place]"
                    class="input"
                    dir="ltr"
                    inputmode="numeric"
                    maxlength="20"
                    :placeholder="t('admin.adsSlotPh')"
                />
                <small v-if="errors[`slots.${place}`]" class="field__error">{{ errors[`slots.${place}`][0] }}</small>
                <small v-else class="hint">{{ t(`admin.adsPlaceHints.${place}`) }}</small>
            </label>
        </div>
        <p class="hint">{{ t('admin.adsHow') }}</p>
        <div class="actions">
            <button type="submit" class="btn" :disabled="saving || !client">
                <Save :size="15" aria-hidden="true" /> {{ t('common.save') }}
            </button>
        </div>
    </form>
</template>
