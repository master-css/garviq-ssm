<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { IconMoon, IconSun } from '@tabler/icons-vue';
import { computed, onBeforeUnmount, ref } from 'vue';

import PreferencesController from '@/actions/App/Http/Controllers/App/Settings/PreferencesController';
import { applyTheme, type Theme } from '@/preferences';
import type { SharedData } from '@/types';

type ResolvedTheme = Exclude<Theme, 'system'>;

const props = withDefaults(
    defineProps<{
        tone?: 'default' | 'sidebar';
    }>(),
    { tone: 'default' },
);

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

const buttonClass = computed((): string => {
    if (props.tone === 'sidebar') {
        return 'flex size-8 items-center justify-center rounded-lg text-sidebar-foreground/65 transition-control hover:bg-sidebar-action-hover hover:text-sidebar-foreground focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-sidebar-ring';
    }

    return 'flex size-8 items-center justify-center rounded-lg border border-border bg-card text-foreground transition-control hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ring';
});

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
        :class="buttonClass"
        @click="toggleTheme"
    >
        <component :is="currentIcon" class="size-4" />
    </button>
</template>
