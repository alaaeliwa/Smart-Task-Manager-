<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'TaskFroge AI')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <!-- Material Symbols Outlined -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary-fixed": "#181445",
                        "outline-variant": "#c7c4d7",
                        "surface-container-highest": "#e0e3e5",
                        "primary-fixed": "#e1e0ff",
                        "secondary-fixed-dim": "#c4c1fb",
                        "tertiary-fixed": "#ffdcc5",
                        "surface": "#f7f9fb",
                        "on-secondary-container": "#514f81",
                        "on-tertiary-container": "#fffbff",
                        "secondary-fixed": "#e3dfff",
                        "secondary-container": "#c7c3fe",
                        "inverse-surface": "#2d3133",
                        "secondary": "#5b598c",
                        "on-secondary": "#ffffff",
                        "on-primary-fixed-variant": "#2f2ebe",
                        "surface-container": "#eceef0",
                        "on-primary": "#ffffff",
                        "primary-fixed-dim": "#c0c1ff",
                        "on-error": "#ffffff",
                        "primary": "#4648d4",
                        "on-background": "#191c1e",
                        "surface-container-high": "#e6e8ea",
                        "error-container": "#ffdad6",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-fixed": "#301400",
                        "inverse-primary": "#c0c1ff",
                        "primary-container": "#6063ee",
                        "tertiary-container": "#b55d00",
                        "background": "#f7f9fb",
                        "error": "#ba1a1a",
                        "surface-bright": "#f7f9fb",
                        "tertiary": "#904900",
                        "outline": "#767586",
                        "on-tertiary-fixed-variant": "#703700",
                        "surface-dim": "#d8dadc",
                        "inverse-on-surface": "#eff1f3",
                        "on-primary-fixed": "#07006c",
                        "surface-container-low": "#f2f4f6",
                        "on-surface": "#191c1e",
                        "on-error-container": "#93000a",
                        "on-primary-container": "#fffbff",
                        "on-surface-variant": "#464554"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "component_gap": "1rem",
                        "gutter": "1.5rem",
                        "sidebar_width": "260px",
                        "container_padding": "2rem",
                        "stack_sm": "0.5rem"
                    },
                    "fontFamily": {
                        "body-base": ["Plus Jakarta Sans"],
                        "label-bold": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "body-sm": ["Plus Jakarta Sans"],
                        "label-md": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "body-base": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "label-bold": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "600"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "body-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "400"
                        }],
                        "label-md": ["13px", {
                            "lineHeight": "18px",
                            "fontWeight": "500"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f7f9fb;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .sidebar-item-active {
            background-color: #6063ee;
            color: #fffbff;
            border-radius: 0.5rem;
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body class="overflow-hidden flex">
    <x-sidebar />
    @yield('topnav')
    @yield('content')
    <!-- Micro-interaction Script -->
    <script>
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('mousedown', () => {
                button.classList.add('scale-95');
            });
            button.addEventListener('mouseup', () => {
                button.classList.remove('scale-95');
            });
            button.addEventListener('mouseleave', () => {
                button.classList.remove('scale-95');
            });
        });
    </script>
</body>

</html>
