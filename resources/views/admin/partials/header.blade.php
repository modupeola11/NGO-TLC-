<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard | TKP Forms</title>
        <link rel="icon" href="images/tkp_logo.png" type="image/png" />
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="admin/css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark" style="background-color: black">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="/">
                <img src="images/tkp_logo.png" height="40px" width="40px" />TKP Admin</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
             <span style="color: white">
             <!-- <img src="images/tkp_logo.png" height="30px" width="30px" /> -->
             <span style="font-size: 10px">TKP Forms | Dashboard | Mission Forms | Join Us</span>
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
                        <li><a class="dropdown-item" href="/user/profile">Settings</a></li>
                        <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <div class="dropdown-item">
                                        <a  href="{{ route('logout') }}"  class="dropdown-item"  onclick="event.preventDefault();
                                                    this.closest('form').submit(); " role="button">
                                            Logout
                                        </a>
                                </div>
				            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav" style="background-color: black">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="/" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon" style="color: white"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">Participants</div>
                            <a class="nav-link collapsed" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Participants
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="layout-static.html" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">All</a>
                                    <a class="nav-link" href="/tim" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">Teachers in Mission</a>
                                    <a class="nav-link" href="/bim" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">Bankers in Mission</a>
                                    <a class="nav-link" href="retired" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">Retired but Not Tired</a>
                                    <a class="nav-link" href="student" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">Students in Mission</a>
                                    <a class="nav-link" href="tentmaker" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">Tentmakers Institute</a>
                                    <a class="nav-link" href="festival" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">Festival of Mercy</a>
                                    <a class="nav-link" href="/mee" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">Missionary Exposure & Experience</a>
                                    <a class="nav-link" href="/campus" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">Campus Evangelism & Missions<br>Secretaries Summit</a>
                                    <a class="nav-link" href="/tlc" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">Touching Lives at Christmas</a>
                                    <a class="nav-link" href="/ilr" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">Touching Lives at Christmas<br>International Leadership Retreat</a>
                                    
                                </nav>
                            </div>
                        
                            <a class="nav-link" href="/joinus" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Join Us Form
                            </a>

                            <a class="nav-link" href="/users" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Users
                            </a>

                            <a class="nav-link" href="/tlccenter" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                TLC Centers
                            </a>

                            <a class="nav-link" href="/tlc_leader" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                TLC Leaders Section
                            </a>

                            <a class="nav-link" href="/email" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Emails
                            </a>

                            <a class="nav-link" href="/sms" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                SMS
                            </a>

                            <a class="nav-link" href="/participant" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Participant Quick Access
                            </a>
                            <a class="nav-link" href="/program" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Programs
                            </a>
                            <a class="nav-link" href="/user/profile" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Update Profile
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <div class="dropdown-item">
                                        <a  href="{{ route('logout') }}"  class="nav-link" style="color: white; font-size: 14px; font-weight: 600; font-family: calibri" onclick="event.preventDefault();
                                                    this.closest('form').submit(); " role="button">
                                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                            Logout
                                        </a>
                                </div>
				            </form>
                    </div>
                </nav>
            </div>