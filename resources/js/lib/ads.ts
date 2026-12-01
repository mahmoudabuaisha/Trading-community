import { ref, watch } from 'vue'
import { request } from '../data/http'
import { useAuthStore } from '../stores/auth'

/**
 * Google AdSense placements. The server decides who sees ads (never
 * subscribers or staff) and which ad unit fills each place.
 */
export type AdPlace = 'home' | 'sidebar' | 'content' | 'lists'

export const ads = ref<{ show: boolean; client: string | null; slots: Partial<Record<AdPlace, string>> }>({
    show: false,
    client: null,
    slots: {},
})

declare global {
    interface Window {
        adsbygoogle?: unknown[]
    }
}

/** Load Google's ad script once (the page may already carry it). */
export function ensureAdScript(client: string): void {
    if (document.querySelector('script[src*="adsbygoogle.js"]')) return
    const script = document.createElement('script')
    script.async = true
    script.crossOrigin = 'anonymous'
    script.src = `https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=${encodeURIComponent(client)}`
    document.head.appendChild(script)
}

export async function loadAds(): Promise<void> {
    try {
        ads.value = await request('GET', '/ads')
        if (ads.value.show && ads.value.client) ensureAdScript(ads.value.client)
    } catch {
        ads.value = { show: false, client: null, slots: {} }
    }
}

/** Check again whenever someone signs in or out, or their subscription changes. */
export function installAds(): void {
    const auth = useAuthStore()
    void loadAds()
    watch(
        () => `${auth.user?.id ?? 0}:${auth.user?.isPremium ?? false}:${auth.user?.role ?? ''}`,
        () => void loadAds(),
    )
}
