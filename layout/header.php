<!DOCTYPE html>
<html>
<head>
    <title>Simple Blog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body.theme-dark {
        background-color: #0d1117;
        color: #e8eef4;
    }

    body.theme-light {
        background-color: #f8fafc;
        color: #0f172a;
    }

    body.theme-dark .container,
    body.theme-dark .navbar,
    body.theme-dark .card,
    body.theme-dark .table,
    body.theme-dark .bg-light {
        color: #e8eef4 !important;
    }

    body.theme-light .container,
    body.theme-light .card,
    body.theme-light .table,
    body.theme-light .bg-light {
        color: #0f172a !important;
    }

    body.theme-dark .navbar,
    body.theme-dark .bg-dark {
        background-color: #111827 !important;
        border-color: #111827 !important;
    }

    body.theme-light .navbar {
        background-color: #ffffff !important;
        border-bottom: 1px solid #d1d5db !important;
    }

    body.theme-dark .navbar-brand,
    body.theme-dark .navbar a,
    body.theme-dark .navbar button {
        color: #e8eef4 !important;
    }

    body.theme-light .navbar-brand,
    body.theme-light .navbar a,
    body.theme-light .navbar button {
        color: #0f172a !important;
    }

    body.theme-dark .card,
    body.theme-dark .bg-light,
    body.theme-dark .table {
        background-color: #1f2937 !important;
        border-color: #374151 !important;
    }

    body.theme-light .card,
    body.theme-light .bg-light,
    body.theme-light .table {
        background-color: #ffffff !important;
        border-color: #d1d5db !important;
    }

    body.theme-dark .btn-primary {
        background-color: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
    }

    body.theme-light .btn-primary {
        background-color: #3b82f6 !important;
        border-color: #3b82f6 !important;
        color: #ffffff !important;
    }

    body.theme-dark .btn-light {
        background-color: #1f2937 !important;
        border-color: #1f2937 !important;
        color: #0f172a !important;
    }

    body.theme-light .btn-light {
        background-color: #e2e8f0 !important;
        border-color: #e2e8f0 !important;
        color: #0f172a !important;
    }

    body.theme-dark .btn-warning {
        background-color: #1f2937 !important;
        border-color: #1f2937 !important;
        color: #ffffff !important;
    }
    body.theme-light .btn-warning {
        background-color: #e2e8f0 !important;
        border-color: #e2e8f0 !important;
        color: #0f172a !important;
    }

    body.theme-dark .text-muted {
        color: #94a3b8 !important;
    }

    body.theme-light .text-muted {
        color: #6b7280 !important;
    }

    /* Override text-bg-dark for theme responsiveness */
    body.theme-dark .text-bg-dark {
        --bs-bg-opacity: 1;
        background-color: #1f2937 !important;
        color: #e8eef4 !important;
    }

    body.theme-light .text-bg-dark {
        --bs-bg-opacity: 1;
        background-color: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #d1d5db !important;
    }

    body.theme-dark .shadow-sm {
        box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .5) !important;
    }

    body.theme-light .shadow-sm {
        box-shadow: 0 .125rem .25rem rgba(15, 23, 42, .08) !important;
    }

    .theme-toggle-btn {
        min-width: 120px;
    }

    /* Navbar button animations */
    .navbar .btn {
        transition: all 0.3s ease-in-out;
    }

    body.theme-dark .navbar .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.15) !important;
    }

    body.theme-light .navbar .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
    }

    body.theme-dark .btn-light:hover {
        background-color: #e8eef4 !important;
        color: #0f172a !important;
    }

    body.theme-light .btn-light:hover {
        background-color: #cbd5e1 !important;
        color: #0f172a !important;
    }

    body.theme-dark .btn-warning:hover {
        background-color: #f59e0b !important;
        border-color: #f59e0b !important;
        color: #0f172a !important;
    }

    body.theme-light .btn-warning:hover {
        background-color: #fca311 !important;
        border-color: #fca311 !important;
        color: #0f172a !important;
    }

    body.theme-dark .btn-outline-light:hover {
        background-color: rgba(232, 238, 244, 0.1) !important;
    }

    body.theme-light .btn-outline-dark:hover {
        background-color: rgba(15, 23, 42, 0.1) !important;
    }

    /* Primary button animations */
    .btn-primary {
        transition: all 0.3s ease-in-out;
    }

    body.theme-dark .btn-primary:hover {
        background-color: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3) !important;
    }

    body.theme-light .btn-primary:hover {
        background-color: #2563eb !important;
        border-color: #2563eb !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3) !important;
    }
</style>
</head>
<body class="theme-dark">

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a href="/blogspots/index.php" class="navbar-brand">
            Simple Blog
        </a>

        <div>
            <a href="/blogspots/index.php" class="btn btn-light btn-sm">
                Home
            </a>
            <a href="/blogspots/posts/index.php" class="btn btn-light btn-sm">
                Artikel
            </a>

            <a href="/blogspots/categories/index.php" class="btn btn-warning btn-sm">
                Kategori
            </a>

            <button id="theme-toggle" class="btn btn-outline-light btn-sm theme-toggle-btn ms-2" type="button">
                🌙 Gelap
            </button>
        </div>
    </div>
</nav>

<div class="container mt-4">