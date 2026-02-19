{{-- resources/views/header-test.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header Test - Navigation Menu</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Navbar Styles */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand {
            color: white !important;
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand i {
            margin-right: 10px;
            font-size: 32px;
        }

        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500;
            padding: 0.7rem 1.5rem !important;
            margin: 0 0.2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-size: 16px;
        }

        .navbar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .navbar-nav .nav-link i {
            margin-right: 8px;
            font-size: 14px;
        }

        /* Dropdown Menu Styles */
        .dropdown-menu {
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            padding: 1rem 0;
            margin-top: 0.8rem;
            min-width: 250px;
            animation: slideDown 0.3s ease;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            padding: 0.8rem 1.8rem;
            color: #333;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .dropdown-item i {
            margin-right: 12px;
            width: 20px;
            color: #667eea;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding-left: 2.3rem;
        }

        .dropdown-item:hover i {
            color: white;
        }

        .dropdown-divider {
            margin: 0.5rem 0;
            border-top: 1px solid rgba(102, 126, 234, 0.2);
        }

        /* Show dropdown on hover for desktop */
        @media (min-width: 992px) {
            .nav-item.dropdown:hover .dropdown-menu {
                display: block;
            }
        }

        /* Auth Buttons */
        .btn-auth {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            margin-left: 10px;
        }

        .btn-auth:hover {
            background: white;
            color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-auth i {
            margin-right: 8px;
        }

        /* Main Content Area (for testing) */
        .test-content {
            padding: 50px 20px;
            text-align: center;
        }

        .test-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 800px;
            margin: 50px auto;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .test-title {
            color: #333;
            font-size: 36px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .test-title i {
            color: #667eea;
            margin-right: 15px;
        }

        .test-text {
            color: #666;
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .menu-info {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            text-align: left;
            border-left: 5px solid #667eea;
        }

        .menu-info h4 {
            color: #333;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .menu-info h4 i {
            color: #667eea;
            margin-right: 10px;
        }

        .menu-info ul {
            list-style: none;
            padding: 0;
        }

        .menu-info li {
            padding: 8px 0;
            color: #555;
            border-bottom: 1px dashed #ddd;
        }

        .menu-info li:last-child {
            border-bottom: none;
        }

        .menu-info strong {
            color: #667eea;
            min-width: 120px;
            display: inline-block;
        }

        .menu-info .badge {
            background: #667eea;
            color: white;
            padding: 5px 10px;
            border-radius: 50px;
            font-size: 12px;
            margin-left: 10px;
        }

        /* Mobile Styles */
        @media (max-width: 991px) {
            .navbar-nav {
                background: rgba(255, 255, 255, 0.1);
                padding: 1rem;
                border-radius: 15px;
                margin-top: 1rem;
            }

            .dropdown-menu {
                background: rgba(255, 255, 255, 0.95);
                margin-left: 1rem;
                margin-top: 0.5rem;
            }

            .btn-auth {
                display: block;
                margin: 10px 0;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- ========== HEADER ONLY ========== -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <!-- Logo / Brand -->
            <a class="navbar-brand" href="#">
                <i class="fas fa-compass"></i>
                TravelSite
            </a>

            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                style="background: rgba(255,255,255,0.2); border: 2px solid white;">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>

            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <!-- HOME (no dropdown) -->
                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>

                    <!-- FLIGHT (WITH DROPDOWN FROM DATABASE - 7 ITEMS) -->
                    @foreach ($navbars->take(5) as $navbar)
                  
                        <li class="nav-item dropdown">
                            <a class="nav-link {{ isset($navbar->flight_menu)  && count($navbar->flight_menu)==0 ? '' : ' dropdown-toggle' }}"
                                href="#" id="flightDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                    
                                <i class="fas fa-plane" ></i> {{$navbar->name}} 
                            </a>
                            
                            <ul class="{{count($navbar->flight_menu) == 0 ? 'd-none' : "dropdown-menu"}}" aria-labelledby="flightDropdown">
                                @foreach ($navbar->flight_menu as  $menu)

                                    
                                <li><a class="dropdown-item" href="/flight-grid"><i class="fas fa-th"></i>{{$menu->name}}</a>
                                </li>
                                @endforeach



                            </ul>
                        </li>
                    @endforeach


                </ul>

                <!-- Auth Buttons -->
                <div class="d-flex">
                    <a href="/login" class="btn-auth">
                        <i class="fas fa-user"></i> Login
                    </a>
                    <a href="/register" class="btn-auth">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <!-- ========== END HEADER ========== -->



    <!-- Bootstrap JS (required for dropdowns) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Simple script to enhance mobile experience -->
    <script>
        // Close dropdowns when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.show').forEach(function(dropdown) {
                    dropdown.classList.remove('show');
                });
            }
        });

        // Handle dropdown toggle on mobile
        document.querySelectorAll('.dropdown-toggle').forEach(function(toggle) {
            toggle.addEventListener('click', function(e) {
                if (window.innerWidth <= 991) {
                    e.preventDefault();
                    let dropdownMenu = this.nextElementSibling;
                    dropdownMenu.classList.toggle('show');
                }
            });
        });
    </script>

</body>

</html>
