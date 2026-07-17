<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Login | TaskForge AI</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <!-- Material Symbols Outlined -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <!-- Theme Configuration -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-surface-variant": "#464555",
                        "error": "#ba1a1a",
                        "secondary-fixed-dim": "#c0c7d6",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f5f2ff",
                        "primary": "#3525cd",
                        "secondary-fixed": "#dce2f3",
                        "on-secondary-fixed-variant": "#404754",
                        "inverse-primary": "#c3c0ff",
                        "tertiary-container": "#a44100",
                        "inverse-surface": "#302f39",
                        "background": "#fcf8ff",
                        "secondary-container": "#dce2f3",
                        "on-tertiary-fixed": "#351000",
                        "outline-variant": "#c7c4d8",
                        "on-secondary-container": "#5e6572",
                        "on-surface": "#1b1b24",
                        "on-primary-fixed": "#0f0069",
                        "on-primary-fixed-variant": "#3323cc",
                        "on-secondary": "#ffffff",
                        "inverse-on-surface": "#f3effc",
                        "tertiary": "#7e3000",
                        "primary-fixed-dim": "#c3c0ff",
                        "outline": "#777587",
                        "on-error": "#ffffff",
                        "on-background": "#1b1b24",
                        "on-tertiary-container": "#ffd2be",
                        "surface-container-highest": "#e4e1ee",
                        "surface-container": "#f0ecf9",
                        "surface-bright": "#fcf8ff",
                        "surface-variant": "#e4e1ee",
                        "surface-dim": "#dcd8e5",
                        "on-primary": "#ffffff",
                        "on-primary-container": "#dad7ff",
                        "surface-container-high": "#eae6f4",
                        "tertiary-fixed": "#ffdbcc",
                        "error-container": "#ffdad6",
                        "secondary": "#585f6c",
                        "surface": "#fcf8ff",
                        "on-error-container": "#93000a",
                        "tertiary-fixed-dim": "#ffb695",
                        "primary-fixed": "#e2dfff",
                        "surface-tint": "#4d44e3",
                        "on-tertiary-fixed-variant": "#7b2f00",
                        "primary-container": "#4f46e5",
                        "on-tertiary": "#ffffff",
                        "on-secondary-fixed": "#151c27"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "2xl": "1rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-mobile": "16px",
                        "margin-desktop": "40px",
                        "xl": "32px",
                        "md": "16px",
                        "xs": "4px",
                        "sm": "8px",
                        "base": "8px",
                        "lg": "24px",
                        "gutter": "24px",
                        "xxl": "48px"
                    },
                    "fontFamily": {
                        "label-md": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "display-lg": ["Plus Jakarta Sans"],
                        "headline-lg-mobile": ["Plus Jakarta Sans"],
                        "headline-sm": ["Plus Jakarta Sans"],
                        "body-sm": ["Plus Jakarta Sans"],
                        "label-sm": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-md": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "label-md": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "600"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "display-lg": ["48px", {
                            "lineHeight": "56px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "600"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.02em",
                            "fontWeight": "600"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "600"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #f8fafc;
            /* Standardized light level 0 from design system */
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .login-card {
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
        }

        .glass-element {
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.8);
        }
    </style>
</head>

<body class="min-h-screen flex flex-col selection:bg-primary-fixed selection:text-on-primary-fixed">
    <!-- Ambient Decorative Elements (Non-intrusive backgrounds) -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div
            class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-surface-container-low rounded-full blur-[120px] opacity-60">
        </div>
        <div
            class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-primary-fixed-dim rounded-full blur-[120px] opacity-40">
        </div>
    </div>
    <!-- Main Content Canvas -->
    <main class="flex-grow flex items-center justify-center p-margin-mobile md:p-margin-desktop relative z-10">
        <!-- Login Container -->
        <div class="w-full max-w-[480px]">
            <!-- Logo Header -->
            <div class="text-center mb-xl">
                <div class="inline-flex items-center justify-center space-x-sm mb-md group">
                    <div
                        class="w-10 h-10 bg-primary-container rounded-lg flex items-center justify-center text-on-primary shadow-lg shadow-primary/20 group-hover:scale-105 transition-transform duration-300">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">borg</span>
                    </div>
                    <span
                        class="font-headline-md text-headline-md text-on-surface tracking-tight font-extrabold">TaskForge
                        AI</span>
                </div>
                <h1 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Welcome Back</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Elevate your productivity with
                    intelligence.</p>
            </div>
            <!-- Login Card -->
            <div
                class="bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-xl md:p-xxl login-card transition-all duration-300 hover:shadow-lg">
                
                @if($errors->any())
                    <div class="mb-4 bg-error-container text-on-error-container p-3 rounded-lg text-sm">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login') }}" class="space-y-lg" method="POST">
                    @csrf
                    <!-- Email Field -->
                    <div class="space-y-xs">
                        <label class="font-label-md text-label-md text-on-surface ml-1" for="email">Email
                            Address</label>
                        <div class="relative group">
                            <span
                                class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-outline group-focus-within:text-primary transition-colors">mail</span>
                            <input
                                class="w-full h-[48px] pl-12 pr-4 bg-surface rounded-lg border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all font-body-md text-body-md text-on-surface placeholder:text-outline/50 outline-none"
                                id="email" name="email" value="{{ old('email') }}" required placeholder="name@company.com" type="email" />
                        </div>
                    </div>
                    <!-- Password Field -->
                    <div class="space-y-xs">
                        <div class="flex justify-between items-center px-1">
                            <label class="font-label-md text-label-md text-on-surface" for="password">Password</label>
                            <a class="font-label-sm text-label-sm text-primary hover:underline transition-all"
                                href="#">Forgot Password?</a>
                        </div>
                        <div class="relative group">
                            <span
                                class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-outline group-focus-within:text-primary transition-colors">lock</span>
                            <input
                                class="w-full h-[48px] pl-12 pr-12 bg-surface rounded-lg border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all font-body-md text-body-md text-on-surface placeholder:text-outline/50 outline-none"
                                id="password" name="password" required placeholder="••••••••" type="password" />
                            <button
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-outline hover:text-on-surface transition-colors"
                                type="button">
                                <span class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>
                    <!-- Remember me checkbox (Optional but good) -->
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-primary focus:ring-primary border-outline-variant rounded">
                        <label for="remember" class="ml-2 block text-sm text-on-surface-variant font-label-md">Remember me</label>
                    </div>
                    <!-- CTA Button -->
                    <button
                        class="w-full h-[48px] bg-primary-container text-on-primary rounded-lg font-label-md text-label-md shadow-md shadow-primary/10 hover:shadow-lg hover:shadow-primary/20 hover:bg-primary transition-all duration-200 active:scale-[0.98] flex items-center justify-center space-x-sm"
                        type="submit">
                        <span>Sign In</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </form>

            </div>
            <!-- Registration Footer -->
            <div class="mt-lg text-center">
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Don't have an account?
                    <a class="font-label-md text-label-md text-primary hover:text-on-primary-fixed-variant transition-colors ml-xs"
                        href="{{ route('register') }}">Sign Up</a>
                </p>
            </div>
        </div>
    </main>
    <!-- Branding Footer (Shared Component Template) -->
    <footer class="w-full relative z-10 py-lg px-margin-mobile md:px-margin-desktop mt-auto">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-md">
            <div class="font-headline-sm text-headline-sm font-bold text-on-surface opacity-30 select-none">TaskForge AI
            </div>
            <div class="flex flex-wrap justify-center gap-x-lg gap-y-sm">
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors duration-200"
                    href="#">Privacy Policy</a>
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors duration-200"
                    href="#">Terms of Service</a>
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors duration-200"
                    href="#">Security</a>
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors duration-200"
                    href="#">Help Center</a>
            </div>
            <div class="font-body-sm text-body-sm text-on-surface-variant opacity-60">
                © 2024 TaskForge AI. All rights reserved.
            </div>
        </div>
    </footer>
    <!-- Simple Micro-interaction Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('focus', () => {
                    input.parentElement.parentElement.classList.add('scale-[1.01]');
                    input.parentElement.parentElement.style.transition = 'all 0.2s ease-out';
                });
                input.addEventListener('blur', () => {
                    input.parentElement.parentElement.classList.remove('scale-[1.01]');
                });
            });

            // Toggle password visibility (Logic only)
            const togglePass = document.querySelector('button[type="button"]');
            const passInput = document.getElementById('password');
            if (togglePass && passInput) {
                togglePass.addEventListener('click', () => {
                    const isPass = passInput.type === 'password';
                    passInput.type = isPass ? 'text' : 'password';
                    togglePass.querySelector('span').innerText = isPass ? 'visibility_off' : 'visibility';
                });
            }
        });
    </script>
</body>

</html>
