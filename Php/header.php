<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Studio - Self Portrait Studio</title>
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
            padding-top: 56px; /* Reduced padding for smaller navbar */
        }
        .navbar {
            background-color: var(--brown) !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            height: 56px;
        }
        .navbar-brand {
            font-size: 1.1rem;
        }
        .nav-link {
            font-size: 0.9rem;
            padding: 0.5rem 0.75rem;
        }
        .btn-primary {
            background-color: var(--bronze);
            border-color: var(--bronze);
        }
        .btn-primary:hover {
            background-color: var(--brown);
            border-color: var(--brown);
        }
        .card {
            border-color: var(--beige);
        }
        .card-header {
            background-color: var(--beige);
        }
    </style>
</head>
<body>
<?php
?>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #8B4513 !important;">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-camera"></i> My Studio
            </a>
            <div class="d-flex align-items-center">
                <ul class="navbar-nav d-flex flex-row me-3">
                    <li class="nav-item"><a class="nav-link fw-semibold" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="packages.php">Packages</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="faqs.php">FAQs</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="contact.php">Contact</a></li>
                </ul>
                <div class="d-flex">
                    <a class="btn btn-outline-light btn-sm me-2" href="login.php">Login</a>
                    <a class="btn btn-light btn-sm" href="register.php">Register</a>
                </div>
            </div>
        </div>
    </nav>
