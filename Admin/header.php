<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - My Studio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --brown: #8B4513;
            --bronze: #CD7F32;
            --ivory: #FFFFF0;
            --beige: #F5F5DC;
        }
        body {
            background-color: var(--ivory);
            color: var(--brown);
            margin: 0;
            padding: 0;
        }
        .sidebar {
            background: linear-gradient(180deg, var(--brown), var(--bronze));
            min-height: 100vh;
            width: 250px;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        .sidebar.collapsed {
            transform: translateX(-100%);
        }
        .sidebar .sidebar-header {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8) !important;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 4px;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1) !important;
            color: white !important;
        }
        .sidebar .nav-link.active {
            background-color: var(--ivory) !important;
            color: var(--brown) !important;
        }
        .sidebar .nav-link.text-danger {
            color: #ff6b6b !important;
        }
        .sidebar .nav-link.text-danger:hover {
            background-color: rgba(255,0,0,0.1) !important;
            color: #ff5252 !important;
        }
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        .sidebar.collapsed + .flex-fill .main-content {
            margin-left: 0;
        }
        .btn-primary {
            background-color: var(--bronze);
            border-color: var(--bronze);
        }
        .btn-primary:hover {
            background-color: var(--brown);
            border-color: var(--brown);
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0 !important;
            }
            .mobile-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0,0,0,0.5);
                z-index: 999;
                display: none;
            }
            .mobile-overlay.show {
                display: block;
            }
        }
    </style>
</head>
<body>
