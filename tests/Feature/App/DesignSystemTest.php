<?php

declare(strict_types=1);

test('the shared tokens match the design system', function () {
    $styles = file_get_contents(resource_path('css/app.css'));
    $buttons = file_get_contents(resource_path('js/components/ui/button/index.ts'));

    expect($styles)
        ->toContain('--brand-navy: #0e1f3d;')
        ->toContain('--brand-gold: #d9a11e;')
        ->toContain('--brand-ivory: #faf8f3;')
        ->toContain('--brand-royal: #24467a;')
        ->toContain('--brand-25: #f2f7ff;')
        ->toContain('--brand-900: #262e89;')
        ->toContain('--background: #faf8f3;')
        ->toContain('--primary: #f4e4b8;')
        ->toContain('--primary-foreground: #3a2b05;')
        ->toContain('--primary-hover: #ebcf8a;')
        ->toContain('--primary-strong: #24467a;')
        ->toContain('--primary-subtle: #e9f0fb;')
        ->toContain('--primary-text: #24467a;')
        ->toContain('--ring: #d9a11e;')
        ->toContain('--sidebar-primary: #24467a;')
        ->toContain('--success-subtle: #dcefe2;')
        ->toContain('--success-text: #2b6a44;')
        ->toContain('--color-primary-strong: var(--primary-strong);')
        ->toContain('--foreground: #0e1f3d;')
        ->toContain('--border: #e4dfd2;')
        ->toContain('--border-strong: #d3ccba;')
        ->toContain('--sidebar: #f5f1e7;')
        ->toContain('--success: #3f8a5b;')
        ->toContain('--color-success: var(--success);')
        ->toContain('--destructive-text: #8a1c11;')
        ->toContain('--color-destructive-text: var(--destructive-text);')
        ->toContain('--critical: #f6b3a6;')
        ->toContain('--critical-hover: #ee9382;')
        ->toContain('--color-critical: var(--critical);')
        ->toContain('--color-brand-gold: var(--brand-gold);')
        ->toContain("'Inter', ui-sans-serif")
        ->toContain("'Outfit', ui-sans-serif")
        ->toContain('--font-heading: var(--font-heading);')
        ->toContain('--radius: 0.5rem;')
        ->toContain('--text-sm: 14px;')
        ->toContain('--rating: #b07c0c;')
        ->toContain('--rating: #e1b03a;')
        ->toContain('--color-rating: var(--rating);');

    expect($styles)->not->toContain('#fa5d19');

    expect(file_get_contents(resource_path('views/app.blade.php')))
        ->toContain('family=Inter:wght@400..700&family=Outfit:wght@400;500;600;700');

    expect(file_get_contents(resource_path('js/components/ui/badge/index.ts')))
        ->toContain('bg-success-subtle text-success-text');

    expect(file_get_contents(resource_path('js/components/ui/switch/Switch.vue')))
        ->toContain('data-[state=checked]:bg-success')
        ->not->toContain('bg-primary-strong');

    expect(file_get_contents(resource_path('js/components/app/command-palette/CommandPaletteItem.vue')))
        ->toContain('bg-primary-subtle')
        ->not->toContain('success');

    expect($buttons)
        ->toContain('bg-primary-strong text-primary-strong-foreground hover:bg-primary-text-hover')
        ->toContain('dark:bg-primary dark:text-primary-foreground dark:hover:bg-primary-hover')
        ->toContain('bg-critical text-foreground hover:bg-critical-hover')
        ->toContain('"default": "h-8 px-3"')
        ->toContain('"lg": "h-10 gap-2 px-4"');
});

test('post pages use the full-width design while retaining the composer', function () {
    $posts = file_get_contents(resource_path('js/pages/app/publish/Index.vue'));
    $tabs = file_get_contents(resource_path('js/components/app/publish/PublishTabs.vue'));
    $layout = file_get_contents(resource_path('js/layouts/AppSidebarLayout.vue'));

    expect($posts)
        ->toContain('<AppLayout full-width>')
        ->toContain('data-testid="posts-scroll"')
        ->toContain('<PublishTabs')
        ->toContain('<PostComposerDialog');

    expect($tabs)->toContain('data-testid="posts-tabs"');

    expect($layout)
        ->toContain('<SidebarProvider v-model:open="sidebarOpen"')
        ->toContain('<GlobalPostComposer />');
});
