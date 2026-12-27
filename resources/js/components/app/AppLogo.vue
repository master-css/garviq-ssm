<script setup lang="ts">
import { computed } from 'vue';

const markPath =
    'M103 82L102 83L95 83L94 84L90 84L89 85L82 86L60 95L41 108L28 121L16 139L9 157L9 160L7 165L7 170L6 171L6 194L7 195L7 200L8 201L9 208L13 220L18 230L30 247L43 259L55 267L65 272L80 277L90 278L91 279L118 279L119 278L128 277L140 273L154 266L168 256L182 241L193 222L198 207L199 197L200 196L200 173L199 172L198 173L110 173L110 197L111 198L171 198L172 199L171 200L171 203L168 212L159 227L147 239L132 248L130 248L124 251L116 252L115 253L94 253L93 252L89 252L88 251L85 251L79 249L67 243L60 238L49 227L43 218L39 210L36 201L36 198L35 197L35 193L34 192L34 172L35 171L35 166L36 165L36 162L38 156L47 140L59 127L67 121L83 113L93 111L94 110L98 110L99 109L109 109L110 108L114 108L115 109L129 110L144 115L156 122L167 132L169 131L187 113L187 112L175 101L166 95L151 88L145 86L142 86L141 85L138 85L137 84L126 83L125 82Z';

const props = withDefaults(
    defineProps<{
        /** `full` is the GarvIQ logo image, `mark` the GarvIQ G alone. */
        variant?: 'full' | 'mark';
        /** For a surface that is navy in every theme (the sidebar): always the light logo and mark. */
        onDark?: boolean;
    }>(),
    { variant: 'full', onDark: false },
);

const rootClass = computed((): string => {
    if (props.onDark) {
        return 'inline-flex shrink-0 items-center leading-none text-sidebar-foreground';
    }

    return 'inline-flex shrink-0 items-center leading-none text-foreground';
});

const lightLogoClass = computed((): string => {
    if (props.onDark) {
        return 'hidden';
    }

    return 'dark:hidden';
});

const darkLogoClass = computed((): string => {
    if (props.onDark) {
        return 'block';
    }

    return 'hidden dark:block';
});
</script>

<template>
    <span
        :class="rootClass"
        role="img"
        aria-label="GarvIQ"
        data-testid="app-logo"
    >
        <template v-if="variant === 'full'">
            <img
                src="/images/logo.svg"
                alt=""
                :class="['h-[1.5em] w-auto', lightLogoClass]"
            />
            <img
                src="/images/logo-dark.svg"
                alt=""
                :class="['h-[1.5em] w-auto', darkLogoClass]"
            />
        </template>
        <svg
            v-else
            viewBox="6 82 195 198"
            class="h-[1.15em] w-auto shrink-0"
            aria-hidden="true"
        >
            <path :d="markPath" fill="currentColor" fill-rule="evenodd" />
        </svg>
    </span>
</template>
