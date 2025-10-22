<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventory')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <link
        href="https://unpkg.com/gridjs/dist/theme/mermaid.min.css"
        rel="stylesheet" />
    <script src="https://unpkg.com/gridjs/dist/gridjs.umd.js"></script>
    <style>
        .logo-zoom {
            width: 180px;
            transform: scale(1.1);
            transition: transform 0.3s ease;
        }

        .logo-zoom:hover {
            transform: scale(1.15);
        }
    </style>

    <style>
        body,
        html {
            height: 100%;
            margin: 0;
        }

        .sidebar {
            height: 100vh;
            /* full height */
            position: fixed;

            top: 0;
            left: 0;
            width: 220px;

            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .content {
            margin-left: 220px;
            transition: margin-left 0.3s ease;
            padding: 10px;
        }

        .content.expanded {
            margin-left: 0;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1100;
            height: 70px;
        }


        .logo-zoom {
            max-width: 150px;
            transition: transform 0.3s ease;
        }


        .person-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;

            background-color: transparent;
            color: #b1b1b1ff !important;
            color: white;
            font-size: 2rem;
            border-color: #b1b1b1ff !important;
            border-width: 2px;

        }

        .main_font {
            font-family: "Inter", -apple-system, system-ui, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-weight: 700;
            font-size: small;

        }

        .gridjs-container,
        .gridjs-container * {
            border-radius: 0 !important;
            font-size: 0.8rem !important;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4 py-2">
        <div class="container-fluid d-flex justify-content-center align-items-center ms-5">
            <h3 class="mb-0 text-dark fw-bold">Inventory</h3>
        </div>

        <div class="d-flex align-items-center">


            <div class="d-flex align-items-center gap-1 row flex-nowrap me-5">
                <!-- Circular Person Icon -->
                <div class="person-icon d-flex justify-content-center align-items-center">
                    <i class="bi bi-person-circle"></i>
                </div>
                <!-- Username -->
                <span class="text-muted" style="font-size: small;">User Name</span>
            </div>


        </div>
    </nav>

    <div class="sidebar" id="sidebar" style="z-index: 9999;">
        <div class="text-center py-5 px-3 pt-2">
            <img class="logo-zoom" src="https://encorecustom.com/cdn/shop/files/Group_41302.svg?v=1702373576&width=600" alt="encore">
        </div>
        <a href="#"><i class="bi bi-speedometer2 mx-2"></i> Dashboard</a>
        <a href="#"><i class="bi bi-basket mx-2"></i> Orders</a>
        <a href="#"><i class="bi bi-box-seam mx-2"></i> Inventory</a>
        <a href="#"><i class="bi bi-credit-card-2-front mx-2"></i> Payments</a>
        <a href="#"><i class="bi bi-people mx-2"></i> Customers</a>
        <a href="#"><i class="bi bi-bar-chart-line mx-2"></i> Reports</a>
        <a href="#"><i class="bi bi-gear mx-2"></i> Settings</a>
    </div>

    <div class="content" id="content">
        @yield('content')
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>

<script>
    new gridjs.Grid({
        columns: [{
                name: "Product",
                formatter: (_, row) => gridjs.html(`
          <div class="d-flex align-items-center gap-2">
            <img src="https://via.placeholder.com/40" class="rounded" alt="product">
            <div>
              <strong>${row.cells[0].data}</strong><br>
              <small class="text-muted">${row.cells[1].data}</small>
            </div>
          </div>
        `)
            },
            "Status",
            "Inventory",
            "Sales Channels",
            "Markets",
            "Category",
            "Vendor"
        ],
        data: [
            [
                "Men's Pro Long Sleeve",
                "Performance Shirt in DezTek Lite",
                gridjs.html('<span class="badge bg-secondary">Draft</span>'),
                "0 In Stock",
                "5",
                "2",
                "Activewear Tops",
                "Encore"
            ],
            [
                "Women’s Performance Tee",
                "Comfort stretch tee",
                gridjs.html('<span class="badge bg-success">Active</span>'),
                "15 In Stock",
                "8",
                "4",
                "Activewear Tops",
                "Pulse"
            ]
        ],
        search: false,
        sort: true,
        pagination: {
            enabled: true,
            limit: 5
        },
        className: {
            table: "table table-striped table-hover align-middle mb-0 rounded-0"
        },
        style: {
            td: {
                "white-space": "nowrap"
            }
        }
    }).render(document.getElementById("productTable"));
</script>

<script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        content.classList.toggle('expanded');
    });
</script>

</html>