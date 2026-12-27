<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { IconMoon, IconSun } from '@tabler/icons-vue';
import { computed, onBeforeUnmount, ref } from 'vue';

import PreferencesController from '@/actions/App/Http/Controllers/App/Settings/PreferencesController';
import { applyTheme, type Theme } from '@/preferences';
import type { SharedData } from '@/types';

type ResolvedTheme = Exclude<Theme, 'system'>;

const page = usePage<SharedData>();

const colorScheme = window.matchMedia('(prefers-color-scheme: dark)');
const systemPrefersDark = ref(colorScheme.matches);

const syncColorScheme = (): void => {
    systemPrefersDark.value = colorScheme.matches;
};

colorScheme.addEventListener('change', syncColorScheme);

onBeforeUnmount(() => {
    colorScheme.removeEventListener('change', syncColorScheme);
});

const current = computed<ResolvedTheme>(() => {
    const theme = page.props.auth.user?.theme;

    if (theme === 'dark') {
        return 'dark';
    }

    if (theme === 'light') {
        return 'light';
    }

    return systemPrefersDark.value ? 'dark' : 'light';
});

const currentIcon = computed(() =>
    current.value === 'dark' ? IconMoon : IconSun,
);

const nextTheme = computed<ResolvedTheme>(() =>
    current.value === 'dark' ? 'light' : 'dark',
);

const toggleTheme = (): void => {
    const theme = nextTheme.value;

    applyTheme(theme);
    router.patch(
        PreferencesController.update.url(),
        { theme },
        { preserveScroll: true, preserveState: true },
    );
};
</script>

<template>
    <button
        type="button"
        :aria-label="$t(`settings.preferences.theme.${nextTheme}`)"
        :title="$t(`settings.preferences.theme.${nextTheme}`)"
        data-testid="theme-toggle"
        class="flex size-8 items-center justify-center rounded-lg border border-border bg-card text-foreground transition-control hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ring"
        @click="toggleTheme"
    >
        <component :is="currentIcon" class="size-4" />
    </button>
</template>
