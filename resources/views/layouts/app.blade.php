<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel AJAX CRUD With Shimmer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        background: #f8f9fa;
    }

    .product-image-preview {
        width: 70px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }



    .shimmer-table-card {
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        padding: 18px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }

    .shimmer-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        gap: 12px;
    }

    .shimmer-table-head-row,
    .shimmer-table-row {
        display: grid;
        grid-template-columns: 40px 80px 1.2fr 1.2fr 90px 90px 140px;
        gap: 14px;
        align-items: center;
    }

    .shimmer-table-head-row {
        padding: 12px 0;
        border-bottom: 1px solid #edf2f7;
        margin-bottom: 8px;
    }

    .shimmer-table-row {
        padding: 14px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .shimmer-table-row:last-child {
        border-bottom: none;
    }

    .shimmer-line {
        position: relative;
        overflow: hidden;
        background: linear-gradient(90deg, #eef2f7 25%, #f8fafc 50%, #eef2f7 75%);
        background-size: 200% 100%;
        animation: shimmerMove 1.4s infinite linear;
        border-radius: 10px;
    }

    .shimmer-line::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.45) 50%,
                rgba(255, 255, 255, 0) 100%);
        transform: translateX(-100%);
        animation: shimmerGlow 1.4s infinite;
    }

    .shimmer-title {
        width: 180px;
        height: 22px;
        border-radius: 8px;
    }

    .shimmer-header-btn {
        width: 90px;
        height: 34px;
        border-radius: 10px;
    }

    .shimmer-th {
        height: 14px;
        border-radius: 6px;
        opacity: 0.9;
    }

    .shimmer-cell {
        height: 18px;
    }

    .shimmer-img-box {
        width: 68px;
        height: 52px;
        border-radius: 12px;
    }

    .shimmer-btn {
        width: 62px;
        height: 30px;
        border-radius: 8px;
    }

    .shimmer-action-group {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .sm {
        width: 70%;
    }

    .md {
        width: 90%;
    }

    .lg {
        width: 100%;
    }

    .img {
        width: 60px;
    }

    .badge {
        width: 70px;
        height: 24px;
        border-radius: 999px;
    }

    @keyframes shimmerMove {
        0% {
            background-position: 200% 0;
        }

        100% {
            background-position: -200% 0;
        }
    }

    @keyframes shimmerGlow {
        0% {
            transform: translateX(-100%);
        }

        100% {
            transform: translateX(100%);
        }
    }
    </style>
</head>

<body>
    <div class="container py-4">
        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    @stack('scripts')
</body>

</html>