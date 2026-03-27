<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard | Megcart</title>
        <link rel="icon" href="/asset/images/logo1.png" type="image/png" />
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="admin/css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark" style="background-color: #222227">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="/">
                <!-- <img src="images/tkp_logo.png" height="40px" width="40px" /> -->
                Megcart System</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
             <span style="color: white">
             <!-- <img src="images/tkp_logo.png" height="30px" width="30px" /> -->
             <span style="font-size: 10px">Megcart Dashboard</span>
            </span>
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group" style="visibility: hidden">
                    <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
                </div>
            </form> 
            <Navbar>
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="/user/profile"></a></li>
                        <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li>
                            <div class="dropdown-item">
                                    <a  href="/admin/logout"  class="dropdown-item">
                                        Logout
                                    </a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion " id="sidenavAccordion" style="background-color: #222227">
                    <div class="sb-sidenav-menu">
                        <div class="nav" style="background-color: #222227">

                            <a class="nav-link" href="/admin/dashboard" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon" style="color: white"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <hr style="border: 1px solid white">

                            <a class="nav-link" href="/admin/category" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fa fa-list-alt"></i></div>
                                Categories
                            </a>
                            <a class="nav-link" href="/admin/product" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fas fa-gift"></i></div>
                                Products
                            </a>

                            <a class="nav-link" href="/admin/order" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fas fa-store-alt"></i></div>
                                orders
                            </a>

                            <a class="nav-link" href="/admin/cart" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fa fa-shopping-cart"></i></div>
                                Carts
                            </a>

                            <a class="nav-link" href="/admin/user" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="far fa-user-circle"></i></div>
                                Users
                            </a>

                            <hr style="border: 1px solid white">

                            <a class="nav-link" href="/admin/banner" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fa fa-image"></i></div>
                                Banner Tab
                            </a>

                            <!-- <hr style="border: 1px solid white">
			                <a class="nav-link" href="/user/profile" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fa fa-gear"></i></div>
                                Profile settings
                            </a> -->

                            <hr style="border: 1px solid white">
                                <div class="dropdown-item">
                                        <a  href="/admin/logout"  class="nav-link" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">                                            <div class="sb-nav-link-icon"><i class="fa fa-sign-out"></i></div>
                                            Logout
                                        </a>
                                </div>
                            <hr style="border: 1px solid white">
                    </div>
                </nav>
            </div>