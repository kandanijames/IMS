<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
            /* --- Numbers inside cards --- */
            .card .card-body .stat-value,
            .card .card-body h5,
            .card .card-body p {
                white-space: nowrap;   /* keep value in one line */
                font-weight: bold;
                font-size: 1.4rem;
                color: #333;
            }

            /* Ensure card grows to fit content */
            .card {
                min-width: max-content; 
            }


        body{ padding: 12px; }
        .cart-table td, .cart-table th{ vertical-align: middle; }
        #barcode { font-size: 1.25rem; }
    </style>
    <style>
        body {
            font-size: 0.875rem;
        }

        .feather {
            width: 16px;
            height: 16px;
            vertical-align: text-bottom;
        }

        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
        }

        @media (max-width: 767.98px) {
            .sidebar {
                top: 5rem;
            }
        }

        .sidebar-sticky {
            position: relative;
            top: 0;
            height: calc(100vh - 48px);
            padding-top: .5rem;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .navbar-brand {
            padding-top: .75rem;
            padding-bottom: .75rem;
            font-size: 1rem;
            background-color: rgba(0, 0, 0, .25);
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .25);
        }

        .navbar .navbar-toggler {
            top: .25rem;
            right: 1rem;
        }

        .navbar .form-control {
            padding: .75rem 1rem;
            border-width: 0;
            border-radius: 0;
        }

        .form-control-dark {
            color: #fff;
            background-color: rgba(255, 255, 255, .1);
            border-color: rgba(255, 255, 255, .1);
        }

        .form-control-dark:focus {
            border-color: transparent;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, .25);
        }

        .content {
            margin-left: 250px;
            padding: 20px;
        }
    </style>
    <script>
    // Update current date & time every second
    function updateTime() {
        const now = new Date();
        document.getElementById("current-time").textContent = now.toLocaleString([], {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
    }
    setInterval(updateTime, 1000);
    updateTime();
</script>
<style>
    /* Make shop name and time responsive on smaller screens */
    @media (max-width: 768px) {
        .navbar .d-flex.flex-grow-1 {
            font-size: 0.85rem;
            flex-direction: column;
            gap: 2px;
        }
    }
</style>
</head>

<body>
    <nav class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">
            <h6>Welcome, <?= $firstname; ?> </h6>
        </a>
        <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!--<input class="form-control form-control-dark w-100" type="text" placeholder="Search" aria-label="Search">-->
        <!-- Center: Shop Name + Current Date & Time -->
        <div class="d-flex flex-grow-1 justify-content-center text-white align-items-center">
            <span class="me-3 fw-bold">POS/INVOICE SYSTEM</span>
            <span id="current-time" class="fw-bold"></span>
        </div>
        <div class="navbar-nav">
            <div class="nav-item text-nowrap">
                <a class="nav-link px-3" href="<?= site_url('cashier/logout'); ?>" class="btn btn-danger">Sign out</a>
            </div>
        </div>
    </nav>