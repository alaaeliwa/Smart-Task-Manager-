<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>TaskForge AI - Forge Your Future</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&amp;family=JetBrains+Mono:wght@400;500&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&amp;display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-variant": "#f1f5f9",
                        "surface-bright": "#ffffff",
                        "surface-dim": "#f8fafc",
                        "primary-fixed-dim": "#8b5cf6",
                        "on-tertiary-fixed": "#2c1700",
                        "on-primary": "#ffffff",
                        "surface-container-highest": "#e2e8f0",
                        "on-background": "#0f172a",
                        "on-secondary": "#ffffff",
                        "surface-container": "#f8fafc",
                        "secondary": "#0d9488",
                        "tertiary": "#ca8a04",
                        "primary-container": "#ede9fe",
                        "surface-container-high": "#f1f5f9",
                        "outline": "#94a3b8",
                        "surface-tint": "#8b5cf6",
                        "surface-container-lowest": "#ffffff",
                        "on-surface": "#0f172a",
                        "surface": "#ffffff",
                        "on-secondary-container": "#134e4a",
                        "on-error-container": "#7f1d1d",
                        "tertiary-fixed-dim": "#ca8a04",
                        "on-tertiary": "#ffffff",
                        "primary-fixed": "#ddd6fe",
                        "primary": "#8b5cf6",
                        "error-container": "#fee2e2",
                        "secondary-container": "#ccfbf1",
                        "tertiary-container": "#fef9c3",
                        "secondary-fixed-dim": "#0d9488",
                        "error": "#ef4444",
                        "on-secondary-fixed-variant": "#134e4a",
                        "outline-variant": "#e2e8f0",
                        "on-primary-fixed-variant": "#5b21b6",
                        "secondary-fixed": "#99f6e4",
                        "on-tertiary-container": "#713f12",
                        "on-error": "#ffffff",
                        "inverse-primary": "#c4b5fd",
                        "tertiary-fixed": "#fef08a",
                        "on-tertiary-fixed-variant": "#713f12",
                        "inverse-on-surface": "#f8fafc",
                        "inverse-surface": "#0f172a",
                        "surface-container-low": "#f8fafc",
                        "on-surface-variant": "#475569",
                        "on-secondary-fixed": "#134e4a",
                        "background": "#ffffff",
                        "on-primary-container": "#4c1d95",
                        "on-primary-fixed": "#1e1b4b"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "container-max": "1440px",
                        "margin-mobile": "16px",
                        "unit": "4px",
                        "margin-desktop": "32px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "body-lg": ["Inter"],
                        "label-md": ["JetBrains Mono"],
                        "label-sm": ["JetBrains Mono"],
                        "headline-lg": ["Geist"],
                        "code-block": ["JetBrains Mono"],
                        "body-md": ["Inter"],
                        "body-sm": ["Inter"],
                        "headline-md": ["Geist"],
                        "headline-xl": ["Geist"]
                    },
                    "fontSize": {
                        "body-lg": ["18px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "1",
                            "fontWeight": "500"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "1",
                            "fontWeight": "500"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "1.2",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "600"
                        }],
                        "code-block": ["14px", {
                            "lineHeight": "1.7",
                            "fontWeight": "400"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "1.5",
                            "fontWeight": "400"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "1.5",
                            "fontWeight": "400"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "1.3",
                            "fontWeight": "600"
                        }],
                        "headline-xl": ["48px", {
                            "lineHeight": "1.1",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #ffffff;
            color: #0f172a;
            overflow-x: hidden;
        }

        .glass-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .glass-card:hover {
            border-color: #8b5cf6;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
        }

        .nav-blur {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        /* Hero text gradient */
        .text-gradient {
            background: linear-gradient(135deg, #6d28d9 0%, #8b5cf6 50%, #0d9488 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>

<body class="selection:bg-primary-container selection:text-on-primary-container bg-white text-on-surface">
    <!-- TopAppBar Navigation -->
    <header class="fixed top-0 left-0 w-full z-50 nav-blur border-b border-outline-variant">
        <div
            class="max-w-container-max mx-auto h-20 flex justify-between items-center px-margin-mobile md:px-margin-desktop">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-white"
                        style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                </div>
                <span class="font-headline-md text-headline-md font-bold tracking-tight text-on-surface">TaskForge
                    AI</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}"
                    class="hidden sm:block text-on-surface-variant hover:text-primary transition-colors font-label-md">Log
                    In</a>
                <a href="{{ route('register') }}"
                    class="bg-primary text-white px-6 py-2 rounded-lg font-label-md font-bold hover:opacity-90 transition-all active:scale-95 shadow-sm shadow-primary/20">Get
                    Started</a>
            </div>
        </div>
    </header>
    <main class="pt-8">
        <!-- Hero Section -->
        <section class="relative min-h-[660px] flex items-center justify-center overflow-hidden bg-surface-dim">
            <div class="absolute inset-0 opacity-40 pointer-events-none"
                style="background-image: radial-gradient(#e2e8f0 1px, transparent 1px); background-size: 24px 24px;">
            </div>
            <div class="relative z-10 max-w-4xl mx-auto text-center px-margin-mobile pt-2">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 border border-primary/20 text-primary font-label-sm mb-8">
                    <span class="material-symbols-outlined text-[14px]"
                        style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                    <span>Transform Your Ideas Into Action With AI</span>
                </div>
                <h1
                    class="font-headline-xl text-headline-xl md:text-[64px] mb-6 leading-[1.1] tracking-tight text-on-surface">
                    Forge Your Future with <br />
                    <span class="text-gradient">AI-Driven Productivity</span>
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant mb-10 max-w-2xl mx-auto">
                    The ultimate developer suite that seamlessly bridges task management, high-level project roadmaps,
                    and a persistent knowledge vault powered by LLMs.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <button
                        class="w-full sm:w-auto bg-primary text-white px-8 py-4 rounded-xl font-headline-md font-bold hover:shadow-xl hover:shadow-primary/20 transition-all active:scale-95">
                        Start Building Smarter
                    </button>
                    <button
                        class="w-full sm:w-auto glass-card text-on-surface px-8 py-4 rounded-xl font-headline-md font-medium flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">play_circle</span>
                        Watch Demo
                    </button>
                </div>
                <!-- Hero Visual - Dashboard Preview -->
                <div class="mt-2 relative group max-w-5xl mx-auto">
                    <div
                        class="absolute -inset-4 bg-gradient-to-r from-primary to-secondary opacity-10 blur-3xl rounded-full group-hover:opacity-20 transition-opacity">
                    </div>
                </div>
            </div>
        </section>
        <!-- Features Section -->
        <section class="py-24 bg-white">
            <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
                <div class="text-center mb-16">
                    <h2 class="font-headline-lg text-headline-lg mb-4 text-on-surface">Master Your Workflow</h2>
                    <p class="font-body-md text-on-surface-variant max-w-xl mx-auto">The three core pillars designed to
                        keep high-velocity developers in flow state.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                    <!-- Feature 1 -->
                    <div class="glass-card p-8 rounded-2xl flex flex-col items-start gap-6">
                        <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary"
                                style="font-variation-settings: 'FILL' 1;">assignment</span>
                        </div>
                        <div>
                            <h3 class="font-headline-md text-headline-md mb-3 text-on-surface">Smart Task Management
                            </h3>
                            <p class="font-body-sm text-on-surface-variant">Intelligent sorting and prioritization that
                                learns your coding habits. Never miss a deadline or lose a sub-task in the abyss again.
                            </p>
                        </div>
                    </div>
                    <!-- Feature 2 -->
                    <div class="glass-card p-8 rounded-2xl flex flex-col items-start gap-6 relative">
                        <div class="absolute top-4 right-4">
                            <span class="material-symbols-outlined text-secondary text-[20px]">verified</span>
                        </div>
                        <div class="w-12 h-12 rounded-lg bg-secondary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-secondary"
                                style="font-variation-settings: 'FILL' 1;">auto_graph</span>
                        </div>
                        <div>
                            <h3 class="font-headline-md text-headline-md mb-3 text-on-surface">AI Project Roadmaps</h3>
                            <p class="font-body-sm text-on-surface-variant">Generate complex technical milestones from
                                simple natural language prompts. TaskForge maps the dependencies so you don't have to.
                            </p>
                        </div>
                    </div>
                    <!-- Feature 3 -->
                    <div class="glass-card p-8 rounded-2xl flex flex-col items-start gap-6">
                        <div class="w-12 h-12 rounded-lg bg-tertiary/10 flex items-center justify-center">
                            <span class="material-symbols-outlined text-tertiary"
                                style="font-variation-settings: 'FILL' 1;">menu_book</span>
                        </div>
                        <div>
                            <h3 class="font-headline-md text-headline-md mb-3 text-on-surface">Knowledge Vault</h3>
                            <p class="font-body-sm text-on-surface-variant">Store snippets, documentation, and logic.
                                Our AI indexes everything, making your entire codebase and documentation searchable
                                through chat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
    <!-- Footer -->
    <footer class="py-12 bg-white border-t border-outline-variant">
        <div
            class="max-w-container-max mx-auto px-margin-mobile flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-surface-container-highest rounded flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-[18px]"
                        style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                </div>
                <span class="font-headline-md text-headline-md font-bold text-on-surface">TaskForge AI</span>
            </div>

            <p class="font-label-sm text-outline">© 2024 TaskForge AI. All rights reserved.</p>
        </div>
    </footer>
    <script>
        // Simple entrance animations for cards and text
        document.addEventListener('DOMContentLoaded', () => {
            const observerOptions = {
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('opacity-100', 'translate-y-0');
                        entry.target.classList.remove('opacity-0', 'translate-y-10');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.glass-card').forEach(card => {
                card.classList.add('transition-all', 'duration-700', 'opacity-0', 'translate-y-10');
                observer.observe(card);
            });
        });
    </script>
</body>

</html>
