<?php
$_current_user = \Request::get('_current_user');
$CurrentUrl = url()->current();
?>
<!DOCTYPE html>
<html lang="en" data-sidebar="default">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" />
        <title>{{ config('global.site_name') }} | Admin</title>
        <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('') }}admin-assets/assets/img/favicon/apple-touch-icon.png" />
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('') }}admin-assets/assets/img/favicon/favicon-32x32.png" />
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('') }}admin-assets/assets/img/favicon/favicon-16x16.png" />
        <link rel="manifest" href="{{ asset('') }}admin-assets/assets/img/favicon/site.webmanifest" />
        <link rel="mask-icon" href="{{ asset('') }}admin-assets/assets/img/favicon/safari-pinned-tab.svg" color="#ac772b" />
        <meta name="msapplication-TileColor" content="#da532c" />
        <meta name="theme-color" content="#ffffff" />
        
        <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('') }}admin/images/favicon/apple-icon-57x57.png">
        <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('') }}admin/images/favicon/apple-icon-60x60.png">
        <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('') }}admin/images/favicon/apple-icon-72x72.png">
        <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('') }}admin/images/favicon/apple-icon-76x76.png">
        <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('') }}admin/images/favicon/apple-icon-114x114.png">
        <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('') }}admin/images/favicon/apple-icon-120x120.png">
        <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('') }}admin/images/favicon/apple-icon-144x144.png">
        <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('') }}admin/images/favicon/apple-icon-152x152.png">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('') }}admin/images/favicon/apple-icon-180x180.png">
        <link rel="icon" type="image/png" sizes="192x192"  href="{{ asset('') }}admin/images/favicon/android-icon-192x192.png">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('') }}admin/images/favicon/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('') }}admin/images/favicon/favicon-96x96.png">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('') }}admin/images/favicon/favicon-16x16.png">
        <link rel="manifest" href="{{ asset('') }}admin/images/favicon/manifest.json">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="{{ asset('') }}admin/images/favicon/ms-icon-144x144.png">
        <meta name="theme-color" content="#ffffff">
        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        
        <link rel="stylesheet" href="{{ asset('') }}admin/libs/sweetalert2/sweetalert2.min.css">
        <link href="{{ asset('') }}admin/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('') }}admin/libs/simplebar/simplebar.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('') }}admin/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('') }}admin/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('') }}admin/css/app.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ asset('') }}admin/css/custom.css" rel="stylesheet" type="text/css" />
        
          <!-- DataTables -->
        <link href="{{asset('')}}admin/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css">
    
        <!-- Responsive datatable examples -->
        <link href="{{asset('')}}admin/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css">

        <!-- END GLOBAL MANDATORY STYLES -->

        <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM STYLES -->
        @yield('header')
        <!-- END PAGE LEVEL PLUGINS/CUSTOM STYLES -->
    </head>

    <!-- <body class="default-sidebar"> -->

    <body>
        
        
       <div id="layout-wrapper">

    <!-- Start topbar -->
    <header id="page-topbar">
        <div class="navbar-header">
    
            <!-- Start Navbar-Brand -->
            <div class="navbar-logo-box">
                <a href="" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ asset('') }}admin/images/logo-sm.png" alt="logo-sm-dark" height="30">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('') }}admin/images/logo-admin.png" alt="logo-dark" height="50">
                    </span>
                </a>
                
                <!--<button type="button" class="btn btn-icon top-icon sidebar-btn" id="sidebar-btn" aria-label="Toggle navigation"><i class="mdi mdi-menu-open align-middle fs-17"></i></button>-->
                <!--<button type="button" class="btn btn-icon top-icon sidebar-horizontal-btn d-none" aria-label="Toggle navigation"><i class="mdi mdi-menu align-middle fs-17"></i></button>-->
            </div>
    
            <!-- Start menu -->
            <div class="d-flex justify-content-end menu-sm px-4 ms-auto">
                <!--<div class="d-flex align-items-center gap-2">-->
                <!--    <div class="dropdown d-none d-lg-block">-->
                <!--        <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-bs-toggle="dropdown" aria-expanded="false">Apps</button>-->
                <!--        <div class="dropdown-menu dropdown-menu-start dropdown-menu-animated">-->
                <!--            <a href="#!" class="dropdown-item">-->
                <!--                <span class="dropdown-content"><i class="mdi mdi-briefcase-outline me-2 text-muted fs-15 align-middle"></i>Inventory Manager</span>-->
                <!--            </a>-->
                <!--            <div class="dropdown-submenu">-->
                <!--                <a href="#!" class="dropdown-item">-->
                <!--                    <span class="dropdown-content"><i class="mdi mdi-file-check-outline me-2 text-muted fs-15 align-middle"></i>Project manager</span>-->
                <!--                    <div class="dropdown-addon"><i class="mdi mdi-chevron-right align-middle"></i></div>-->
                <!--                </a>-->
                <!--                <div class="dropdown-submenu-menu dropdown-submenu-end">-->
                <!--                    <a href="#!" class="dropdown-item"><i class="dropdown-bullet"></i> <span class="dropdown-content">Create project</span> </a>-->
                <!--                    <a href="#!" class="dropdown-item"><i class="dropdown-bullet"></i> <span class="dropdown-content">Delete project</span> </a>-->
                <!--                    <a href="#!" class="dropdown-item"><i class="dropdown-bullet"></i> <span class="dropdown-content">Ongoing project</span> </a>-->
                <!--                    <a href="#!" class="dropdown-item"><i class="dropdown-bullet"></i> <span class="dropdown-content">Completed project</span> </a>-->
                <!--                    <a href="#!" class="dropdown-item"><i class="dropdown-bullet"></i> <span class="dropdown-content">Urgent project</span></a>-->
                <!--                </div>-->
                <!--            </div>-->
                <!--            <div class="dropdown-submenu">-->
                <!--                <a href="#!" class="dropdown-item">-->
                <!--                    <span class="dropdown-content"><i class="mdi mdi-clipboard-check-outline me-2 text-muted fs-15 align-middle"></i>Task manager</span>-->
                <!--                    <div class="dropdown-addon"><i class="mdi mdi-chevron-right align-middle"></i></div>-->
                <!--                </a>-->
                <!--                <div class="dropdown-submenu-menu dropdown-submenu-end">-->
                <!--                    <a href="#!" class="dropdown-item"><i class="dropdown-bullet"></i> <span class="dropdown-content">Show task</span> </a>-->
                <!--                    <a href="#!" class="dropdown-item"><i class="dropdown-bullet"></i> <span class="dropdown-content">Assign task</span> </a>-->
                <!--                    <a href="#!" class="dropdown-item"><i class="dropdown-bullet"></i> <span class="dropdown-content">Assign member</span> </a>-->
                <!--                    <a href="#!" class="dropdown-item"><i class="dropdown-bullet"></i> <span class="dropdown-content">Completed task</span> </a>-->
                <!--                    <a href="#!" class="dropdown-item"><i class="dropdown-bullet"></i> <span class="dropdown-content">Urgent task</span></a>-->
                <!--                </div>-->
                <!--            </div>-->
                <!--            <a href="#!" class="dropdown-item">-->
                <!--                <span class="dropdown-content"><i class="mdi mdi-file-document-remove-outline me-2 text-muted fs-15 align-middle"></i>Invoice</span>-->
                <!--            </a>-->
                <!--            <a href="#!" class="dropdown-item">-->
                <!--                <span class="dropdown-content"><i class="mdi mdi-account-outline me-2 text-muted fs-15 align-middle"></i>My Account</span>-->
                <!--            </a>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--    <div class="dropdown d-none d-lg-block">-->
                <!--        <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-bs-toggle="dropdown" aria-expanded="false">Features</button>-->
                <!--        <div class="dropdown-menu dropdown-menu-start dropdown-menu-lg-widest dropdown-menu-widest dropdown-menu-animated px-5 py-6">-->
                <!--            <div class="dropdown-row gap-6 justify-content-center">-->
                <!--                <div class="dropdown-col text-center bg-light rounded">-->
                <!--                    <img src="assets/images/apps/ecommrece/product-2.png" alt="Image" class="img-fluid rounded-2 object-fit-cover">-->
                <!--                </div>-->
                <!--                <div class="dropdown-col">-->
                <!--                    <div class="d-flex align-items-center gap-3 mb-6">-->
                <!--                        <div class="avatar avatar-sm border bg-transparent shadow">-->
                <!--                            <i data-eva="file-text-outline" class="size-5"></i>-->
                <!--                        </div>-->
                <!--                        <div>-->
                <!--                            <a href="#!" class="mb-1 text-body fw-semibold d-block">Invoice</a>-->
                <!--                            <p class="text-muted mb-0">Manage your invoice from here</p>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                    <div class="d-flex align-items-center gap-3 mb-6">-->
                <!--                        <div class="avatar avatar-sm border bg-transparent shadow">-->
                <!--                            <i data-eva="shopping-cart-outline" class="size-5"></i>-->
                <!--                        </div>-->
                <!--                        <div>-->
                <!--                            <a href="#!" class="mb-1 text-body fw-semibold d-block">Orders</a>-->
                <!--                            <p class="text-muted mb-0">Track and manage all orders</p>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                    <div class="d-flex align-items-center gap-3 mb-6">-->
                <!--                        <div class="avatar avatar-sm border bg-transparent shadow">-->
                <!--                            <i data-eva="people-outline" class="size-5"></i>-->
                <!--                        </div>-->
                <!--                        <div>-->
                <!--                            <a href="#!" class="mb-1 text-body fw-semibold d-block">Customers</a>-->
                <!--                            <p class="text-muted mb-0">View customer information</p>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                    <div class="d-flex align-items-center gap-3 mb-6">-->
                <!--                        <div class="avatar avatar-sm border bg-transparent shadow">-->
                <!--                            <i data-eva="bar-chart-outline" class="size-5"></i>-->
                <!--                        </div>-->
                <!--                        <div>-->
                <!--                            <a href="#!" class="mb-1 text-body fw-semibold d-block">Analytics</a>-->
                <!--                            <p class="text-muted mb-0">View performance and stats</p>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                    <div class="d-flex align-items-center gap-3">-->
                <!--                        <div class="avatar avatar-sm border bg-transparent shadow">-->
                <!--                            <i data-eva="settings-outline" class="size-5"></i>-->
                <!--                        </div>-->
                <!--                        <div>-->
                <!--                            <a href="#!" class="mb-1 text-body fw-semibold d-block">Settings</a>-->
                <!--                            <p class="text-muted mb-0">Manage preferences and options</p>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                </div>-->
                <!--                <div class="dropdown-col">-->
                <!--                    <div class="d-flex align-items-center gap-3 mb-6">-->
                <!--                        <div class="avatar avatar-sm border bg-transparent shadow">-->
                <!--                            <i data-eva="pie-chart-outline" class="size-5"></i>-->
                <!--                        </div>-->
                <!--                        <div>-->
                <!--                            <a href="#!" class="mb-1 text-body fw-semibold d-block">Sales Reports</a>-->
                <!--                            <p class="text-muted mb-0">View monthly and yearly stats</p>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                    <div class="d-flex align-items-center gap-3 mb-6">-->
                <!--                        <div class="avatar avatar-sm border bg-transparent shadow">-->
                <!--                            <i data-eva="volume-up-outline" class="size-5"></i>-->
                <!--                        </div>-->
                <!--                        <div>-->
                <!--                            <a href="#!" class="mb-1 text-body fw-semibold d-block">Marketing</a>-->
                <!--                            <p class="text-muted mb-0">Campaign performance overview</p>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                    <div class="d-flex align-items-center gap-3 mb-6">-->
                <!--                        <div class="avatar avatar-sm border bg-transparent shadow">-->
                <!--                            <i data-eva="cloud-download-outline" class="size-5"></i>-->
                <!--                        </div>-->
                <!--                        <div>-->
                <!--                            <a href="#!" class="mb-1 text-body fw-semibold d-block">Data Exports</a>-->
                <!--                            <p class="text-muted mb-0">Download CSV or PDF reports</p>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                    <div class="contact-widget p-4 position-relative overflow-hidden rounded-2 bg-dark mt-14">-->
                <!--                        <a href="#!" class="mb-1 d-block text-white fs-15">Contact Us</a>-->
                <!--                        <p class="mb-0 text-white">Let's start a new project</p>-->
                <!--                    </div>-->
                <!--                </div>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
                <div class="d-flex align-items-center gap-3">
                    
                    <!-- Start Activities -->
                    
                    
                    <!-- Start Notifications -->
                    <!--<div class="dropdown d-inline-block">-->
                    <!--    <button type="button" class="btn btn-icon top-icon" id="page-header-notifications-dropdown" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">-->
                    <!--        <i class="mdi mdi-bell-ring-outline fs-17"></i>-->
                    <!--    </button>-->
                    <!--    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-md dropdown-menu-end dropdown-menu-animated p-0 " aria-labelledby="page-header-notifications-dropdown">-->
                    <!--        <div class="p-4 border-bottom">-->
                    <!--            <div class="row align-items-center">-->
                    <!--                <div class="col">-->
                    <!--                    <h6 class="m-0"> <i class="mdi mdi-bell-ring-outline me-1 fs-15"></i> Notifications </h6>-->
                    <!--                </div>-->
                    <!--                <div class="col-auto">-->
                    <!--                    <a href="#!" class="badge bg-info-subtle text-info"> 8+</a>-->
                    <!--                </div>-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--        <div data-simplebar style="max-height: 230px;">-->
                    <!--            <a href="#!" class="text-reset notification-item">-->
                    <!--                <div class="d-flex">-->
                    <!--                    <div class="avatar avatar-xs avatar-label-primary me-3">-->
                    <!--                        <span class="rounded fs-16">-->
                    <!--                            <i class="mdi mdi-file-document-outline"></i>-->
                    <!--                        </span>-->
                    <!--                    </div>-->
                    <!--                    <div class="flex-1">-->
                    <!--                        <h6 class="mb-1">New report has been recived</h6>-->
                    <!--                        <p class="mb-0 fs-12 text-muted"><i class="mdi mdi-clock-outline"></i> 3 min ago</p>-->
                    <!--                    </div>-->
                    <!--                    <i class="mdi mdi-chevron-right align-middle ms-2"></i>-->
                    <!--                </div>-->
                    <!--            </a>-->
                    <!--            <a href="#!" class="text-reset notification-item">-->
                    <!--                <div class="d-flex">-->
                    <!--                    <div class="avatar avatar-xs avatar-label-success me-3">-->
                    <!--                        <span class="rounded fs-16">-->
                    <!--                            <i class="mdi mdi-cart-variant"></i>-->
                    <!--                        </span>-->
                    <!--                    </div>-->
                    <!--                    <div class="flex-1">-->
                    <!--                        <h6 class="mb-1">Last order was completed</h6>-->
                    <!--                        <p class="mb-0 fs-12 text-muted"><i class="mdi mdi-clock-outline"></i> 1 hour ago</p>-->
                    <!--                    </div>-->
                    <!--                    <i class="mdi mdi-chevron-right align-middle ms-2"></i>-->
                    <!--                </div>-->
                    <!--            </a>-->
                    <!--            <a href="#!" class="text-reset notification-item">-->
                    <!--                <div class="d-flex">-->
                    <!--                    <div class="avatar avatar-xs avatar-label-danger me-3">-->
                    <!--                        <span class="rounded fs-16">-->
                    <!--                            <i class="mdi mdi-account-group"></i>-->
                    <!--                        </span>-->
                    <!--                    </div>-->
                    <!--                    <div class="flex-1">-->
                    <!--                        <h6 class="mb-1">Completed meeting canceled</h6>-->
                    <!--                        <p class="mb-0 fs-12 text-muted"><i class="mdi mdi-clock-outline"></i> 5 hour ago</p>-->
                    <!--                    </div>-->
                    <!--                    <i class="mdi mdi-chevron-right align-middle ms-2"></i>-->
                    <!--                </div>-->
                    <!--            </a>-->
                    <!--            <a href="#!" class="text-reset notification-item">-->
                    <!--                <div class="d-flex">-->
                    <!--                    <div class="avatar avatar-xs avatar-label-warning me-3">-->
                    <!--                        <span class="rounded fs-16">-->
                    <!--                            <i class="mdi mdi-send-outline"></i>-->
                    <!--                        </span>-->
                    <!--                    </div>-->
                    <!--                    <div class="flex-1">-->
                    <!--                        <h6 class="mb-1">New feedback received</h6>-->
                    <!--                        <p class="mb-0 fs-12 text-muted"><i class="mdi mdi-clock-outline"></i> 6 hour ago</p>-->
                    <!--                    </div>-->
                    <!--                    <i class="mdi mdi-chevron-right align-middle ms-2"></i>-->
                    <!--                </div>-->
                    <!--            </a>-->
                    <!--            <a href="#!" class="text-reset notification-item">-->
                    <!--                <div class="d-flex">-->
                    <!--                    <div class="avatar avatar-xs avatar-label-secondary me-3">-->
                    <!--                        <span class="rounded fs-16">-->
                    <!--                            <i class="mdi mdi-download-box"></i>-->
                    <!--                        </span>-->
                    <!--                    </div>-->
                    <!--                    <div class="flex-1">-->
                    <!--                        <h6 class="mb-1">New update was available</h6>-->
                    <!--                        <p class="mb-0 fs-12 text-muted"><i class="mdi mdi-clock-outline"></i> 1 day ago</p>-->
                    <!--                    </div>-->
                    <!--                    <i class="mdi mdi-chevron-right align-middle ms-2"></i>-->
                    <!--                </div>-->
                    <!--            </a>-->
                    <!--            <a href="#!" class="text-reset notification-item">-->
                    <!--                <div class="d-flex">-->
                    <!--                    <div class="avatar avatar-xs avatar-label-info me-3">-->
                    <!--                        <span class="rounded fs-16">-->
                    <!--                            <i class="mdi mdi-hexagram-outline"></i>-->
                    <!--                        </span>-->
                    <!--                    </div>-->
                    <!--                    <div class="flex-1">-->
                    <!--                        <h6 class="mb-1">Your password was changed</h6>-->
                    <!--                        <p class="mb-0 fs-12 text-muted"><i class="mdi mdi-clock-outline"></i> 2 day ago</p>-->
                    <!--                    </div>-->
                    <!--                    <i class="mdi mdi-chevron-right align-middle ms-2"></i>-->
                    <!--                </div>-->
                    <!--            </a>-->
                    <!--        </div>-->
                    <!--        <div class="p-2 border-top">-->
                    <!--            <div class="d-grid">-->
                    <!--                <a class="btn btn-sm btn-link font-size-14 text-center" href="javascript:void(0)">-->
                    <!--                    <i class="mdi mdi-arrow-right-circle me-1"></i> View More..-->
                    <!--                </a>-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <!-- Start Profile -->
                    <div class="dropdown d-inline-block ps-3 ms-2 border-start admin-user-info">
                        <button type="button" aria-label="profile" class="btn btn-sm p-0" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="avatar avatar-xs p-1 d-inline-block">
                                <img src="{{ asset('') }}admin/images/avatar-9.png" alt="Admin" class="img-fluid">
                            </span>
                            <span class="d-none d-xl-inline-block ms-1 fw-semibold fs-14 admin-name">Admin</span>
                            <i class="mdi mdi-chevron-down align-middle fs-16 d-none d-xl-inline-block"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end dropdown-menu-animated overflow-hidden py-0">
                            <a href="{{ url('admin/change_password') }}" class="dropdown-item">
                                <span class="dropdown-content"><i class="mdi mdi-key me-2 text-muted fs-15 align-middle"></i>Change Password</span>
                            </a>
                            <a href="{{ url('admin/logout') }}" class="dropdown-item">
                                <span class="dropdown-content"><i class="mdi mdi-logout me-2 text-muted fs-15 align-middle"></i>Signout</span>
                            </a>
                            
                            <!--<div class="card-footer card-footer-bordered rounded-0 border-top text-end"><a href="#!" class="btn btn-label-danger">Signout</a></div>-->
                        </div>
                    </div>
                </div>
            </div>
            <!-- End menu -->
        </div>
    </header>
    <!-- End topbar -->
    <!-- ========== Left Sidebar Start ========== -->
    <div class="sidebar-left">
    
        <div class="sidebar-slide h-100" data-simplebar>
    
            <!--- Sidebar-menu -->
             <div id="sidebar-menu">
                <ul class="left-menu list-unstyled" id="side-menu">

                    {{-- Dashboard --}}
                    @if (GetUserPermissions("dashboard_view"))
                    <li class="{{ preg_match('/admin\/dashboard/', $CurrentUrl) ? 'mm-active' : '' }}">
                        <a href="{{ url('admin/dashboard') }}">
                            <i data-eva="compass-outline"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    @endif


                    {{-- Admin Users --}}
                    @if (GetUserPermissions("admin_users_view"))
                    <?php $patterns = ['admin\/admin_users','admin\/admin_user_designation']; ?>
                    <li class="{{ preg_match('/'.implode('|',$patterns).'/', $CurrentUrl) ? 'mm-active' : '' }}">
                        <a href="javascript:void(0);" class="has-arrow">
                            <i class="far fa-user-circle"></i>
                            <span>Admin Users</span>
                        </a>
                        <ul class="sub-menu">
                            <li><a href="{{ url('admin/admin_users') }}">Admin User</a></li>
                        </ul>
                    </li>
                    @endif


                    {{-- Customers --}}
                    @if (GetUserPermissions("customers_view"))
                    <?php $patterns = ['admin\/customers']; ?>
                    <li class="{{ preg_match('/'.implode('|',$patterns).'/', $CurrentUrl) ? 'mm-active' : '' }}">
                        <a href="javascript:void(0);" class="has-arrow">
                            <i class="far fa-user"></i>
                            <span>Customers</span>
                        </a>
                        <ul class="sub-menu">
                            <li><a href="{{ url('admin/customers') }}">Customers List</a></li>
                        </ul>
                    </li>
                    @endif


                    {{-- Vendors --}}
                    @if (GetUserPermissions("vendor_view") || GetUserPermissions("vendor_earning"))
                    <?php $patterns = ['admin\/vendors','admin\/earnings']; ?>
                    <li class="{{ preg_match('/'.implode('|',$patterns).'/', $CurrentUrl) ? 'mm-active' : '' }}">
                        <a href="javascript:void(0);" class="has-arrow">
                            <i class="far fa-building"></i>
                            <span>Resturants</span>
                        </a>
                        <ul class="sub-menu">
                            @if(GetUserPermissions("vendor_view"))
                            <li><a href="{{ url('admin/vendors') }}">Resturants List</a></li>
                            @endif

                            @if(GetUserPermissions("vendor_earning"))
                            <li><a href="{{ url('admin/earnings') }}">E-Commerce Earnings</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif


                    {{-- Products --}}
                    @if (GetUserPermissions("products_view"))
                    <?php $patterns = ['admin\/product']; ?>
                    <li class="{{ preg_match('/'.implode('|',$patterns).'/', $CurrentUrl) ? 'mm-active' : '' }} d-none">
                        <a href="javascript:void(0);" class="has-arrow">
                            <i class="far fa-square"></i>
                            <span>Products</span>
                        </a>
                        <ul class="sub-menu">
                            <li><a href="{{ url('admin/products') }}">Products</a></li>
                        </ul>
                    </li>
                    @endif


                    {{-- Orders --}}
                    @if (GetUserPermissions("orders_view"))
                    <?php $patterns = ['admin\/orders']; ?>
                    <li class="{{ preg_match('/'.implode('|',$patterns).'/', $CurrentUrl) ? 'mm-active' : '' }}">
                        <a href="{{ url('admin/orders') }}">
                            <i data-eva="grid-outline"></i>
                            <span>Orders</span>
                        </a>
                    </li>
                    @endif


                    {{-- Masters --}}
                    @if (GetUserPermissions("masters_view"))
                    <?php $patterns = [
                        'admin\/product_master','admin\/category','admin\/product_attribute',
                        'admin\/bank','admin\/country','admin\/cities','admin\/areas','admin\/product_features','admin\/attribute_values'
                    ]; ?>
                    <li class="{{ preg_match('/'.implode('|',$patterns).'/', $CurrentUrl) ? 'mm-active' : '' }}">
                        <a href="javascript:void(0);" class="has-arrow">
                            <i data-eva="cube-outline"></i>
                            <span>Masters</span>
                        </a>
                        <ul class="sub-menu">

                            <li><a href="{{ url('admin/bank') }}">Bank</a></li>
                            <li><a href="{{ url('admin/country') }}">Country</a></li>
                            <li><a href="{{ url('admin/cities') }}">Cities</a></li>
                            <li><a href="{{ url('admin/areas') }}">Areas</a></li>
                            <li><a href="{{ url('admin/product_features') }}">Product Features</a></li>
                            <li><a href="{{ url('admin/category') }}">Product Categories</a></li>
                            <li><a href="{{ url('admin/product_attribute') }}">Product Attributes</a></li>
                        </ul>
                    </li>
                    @endif


                    {{-- Reports --}}
                    @if (GetUserPermissions("reports_view"))
                    <?php $patterns = ['admin\/report']; ?>
                    <li class="{{ preg_match('/'.implode('|',$patterns).'/', $CurrentUrl) ? 'mm-active' : '' }}">
                        <a href="javascript:void(0);" class="has-arrow">
                            <i data-eva="file-text-outline"></i>
                            <span>Reports</span>
                        </a>
                        <ul class="sub-menu">
                            <li><a href="{{ url('admin/report/customers') }}">Customers</a></li>
                            <li><a href="{{ url('admin/report/vendors') }}">Vendors</a></li>
                            <li><a href="{{ url('admin/report/orders') }}">Order Report</a></li>
                            <li><a href="{{ url('admin/report/commission') }}">Commission Report</a></li>
                        </ul>
                    </li>
                    @endif


                    {{-- Ratings --}}
                    @if (GetUserPermissions("rating_view"))
                    <?php $patterns = ['admin\/rating']; ?>
                    <li class="{{ preg_match('/'.implode('|',$patterns).'/', $CurrentUrl) ? 'mm-active' : '' }}">
                        <a href="{{ url('admin/rating') }}">
                            <i class="far fa-star"></i>
                            <span>Ratings</span>
                        </a>
                    </li>
                    @endif
                    


                    {{-- Banners --}}
                    @if (GetUserPermissions("banners_view"))
                    <?php $patterns = ['admin\/banners','admin\/special_offers','admin\/gift_section']; ?>
                    <li class="{{ preg_match('/'.implode('|',$patterns).'/', $CurrentUrl) ? 'mm-active' : '' }} d-none">
                        <a href="javascript:void(0);" class="has-arrow">
                            <i class="far fa-images"></i>
                            <span>Banners</span>
                        </a>
                        <ul class="sub-menu">
                            <li><a href="{{ url('admin/banners') }}">App Banners</a></li>
                            <li><a href="{{ url('admin/special_offers') }}">Special Offer Banners</a></li>
                            <li><a href="{{ url('admin/gift_section') }}">Gift Section</a></li>
                        </ul>
                    </li>
                    @endif


                    {{-- Pages --}}
                    @if (GetUserPermissions("cms_pages_view") || GetUserPermissions("faq_view") || GetUserPermissions("settings_view"))
                    <?php $patterns = ['admin\/cms_pages','admin\/faq','admin\/settings','admin\/contactusqueries']; ?>
                    <li class="{{ preg_match('/'.implode('|',$patterns).'/', $CurrentUrl) ? 'mm-active' : '' }}">
                        <a href="javascript:void(0);" class="has-arrow">
                            <i class="far fa-file"></i>
                            <span>Pages</span>
                        </a>
                        <ul class="sub-menu">
                            <li><a href="{{ url('admin/cms_pages') }}">CMS Pages</a></li>
                            <li><a href="{{ url('admin/faq') }}">FAQ</a></li>
                            <li><a href="{{ url('admin/contactusqueries') }}">Contact Queries</a></li>
                            <li><a href="{{ url('admin/settings') }}">Settings</a></li>
                        </ul>
                    </li>
                    @endif
                    @if (GetUserPermissions("rating_view"))
                    <?php $patterns = ['admin\/notifications']; ?>
                    <li class="{{ preg_match('/'.implode('|',$patterns).'/', $CurrentUrl) ? 'mm-active' : '' }}">
                        <a href="{{ url('admin/notifications') }}">
                            <i class="far fa-bell"></i>
                            <span>Notification</span>
                        </a>
                    </li>
                    @endif

                </ul>
            </div>

            <!-- Sidebar -->
        </div>
    </div>
    <!-- Left Sidebar End -->
    <div class="sidebar-backdrop" id="sidebar-backdrop"></div>
    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">{{ $page_heading ?? '' }}</h4>
                            <nav aria-label="breadcrumb" class="page-title-right">
                                <ol class="breadcrumb border-0">
                                    <li class="breadcrumb-item">
                                        <a href="#!">
                                            <i class="mdi mdi-home-outline fs-18 lh-1"></i>
                                            <span class="visually-hidden">Home</span>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active"><a href="#!">{{ $page_heading ?? '' }}</a></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
            </div><!-- container-fluid -->
            
            @yield('content')
        </div><!-- End Page-content -->
        
        

        <!-- Begin Footer -->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-12">
                        <script>document.write(new Date().getFullYear())</script> © Etai.
                    </div>
                </div>
            </div>
        </footer>
        <!-- END Footer -->
        <!-- Begin scroll top -->
          <div class="progress-wrap" id="progress-scroll">
            <svg class="progress-circle" width="100%" height="100%" viewBox="-1 -1 102 102">
              <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
            </svg>
          </div>
        <!-- END scroll top -->
    </div><!-- end main content-->

</div><!-- END layout-wrapper -->



       
    <!-- Bootstrap bundle js -->
    <script src="{{ asset('') }}admin/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <!-- Layouts main js -->
    <script src="{{ asset('') }}admin/libs/jquery/jquery.min.js"></script>
    
    <!-- Metimenu js -->
    <script src="{{ asset('') }}admin/libs/metismenu/metisMenu.min.js"></script>
    
    <!-- simplebar js -->
    <script src="{{ asset('') }}admin/libs/simplebar/simplebar.min.js"></script>
    
    <script src="{{ asset('') }}admin/libs/eva-icons/eva.min.js"></script>
    
    <!-- Scroll Top init -->
    <script src="{{ asset('') }}admin/js/scroll-top.init.js"></script>
    <!-- select2 -->
    <script src="{{ asset('') }}admin/libs/select2/js/select2.min.js"></script>
    
    <!-- Sweet Alerts js -->
    <script src="{{ asset('') }}admin/libs/sweetalert2/sweetalert2.min.js"></script>
    
    
    
    <!-- Progress js -->
    <script src="{{ asset('') }}admin/js/progress-bar.js"></script>
    
    <!-- dashboard init -->
    <!-- <script src="{{ asset('admin-assets/assets/js/app.js') }}"></script> -->
    
    <!-- Required datatable js -->
    <script src="{{asset('')}}admin/libs/datatables.net/js/dataTables.min.js"></script>
    <script src="{{asset('')}}admin/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Responsive examples -->
    <script src="{{asset('')}}admin/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="{{asset('')}}admin/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js"></script>
    <script src="{{asset('')}}admin/js/data/datatables-base.init.js"></script>
    
    <!-- form select init -->
<script src="{{asset('')}}admin/js/forms/form-select2.init.js"></script>
    
    <!-- App js -->
    <script src="{{ asset('') }}admin/js/app.js"></script>
    <script src="{{ asset('') }}js/app.js"></script>
       <script type="text/javascript">
       
        document.querySelectorAll('.table-responsive').forEach(el => {
            el.style.overflow = 'visible';
        });
        
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll("input").forEach(input => {
                input.setAttribute("autocomplete", "new-password");
            });
        });

            jQuery(function() {
                //App2.init();
                App.init({
                    site_url: '{{ url('/') }}',
                    base_url: '{{ url('/') }}',
                    site_name: '{{ config('global.site_name') }}',
                });
                App.toast([]);

                App.initTreeView();
            });
          

       


            // Handle record delete
            $('body').off('click', '[data-role="unlink"]');
            $('body').on('click', '[data-role="unlink"]', function(e) {
                e.preventDefault();
                var msg = $(this).data('message') || 'Are you sure that you want to delete this record?';
                var href = $(this).attr('href');

                App.confirm('Confirm Delete', msg, function() {
                    var ajxReq = $.ajax({
                        url: href,
                        type: 'DELETE',
                        dataType: 'json',
                        data: {
                            "_token": "{{ csrf_token() }}",
                        },
                        success: function(res) {
                            if (res['status'] == 1) {
                                App.alert(res['message'] || 'Deleted successfully', 'Success!');
                                setTimeout(function() {
                                    window.location.reload();
                                }, 1500);

                            } else {
                                App.alert(res['message'] || 'Unable to delete the record.',
                                    'Failed!');
                            }
                        },
                        error: function(jqXhr, textStatus, errorMessage) {

                        }
                    });
                });

            });

            $('body').off('click', '[data-role="approve"]');
            $('body').on('click', '[data-role="approve"]', function(e) {
                e.preventDefault();
                var msg = $(this).data('message') || 'Are you sure that you want to approve this record?';
                var href = $(this).attr('href');
                var title = $(this).data('title') || 'Confirm Approve';

                App.confirm(title, msg, function() {
                    var ajxReq = $.ajax({
                        url: href,
                        type: 'GET',
                        dataType: 'json',
                        data: {
                            "_token": "{{ csrf_token() }}",
                        },
                        success: function(res) {
                            if (res['status'] == 1) {
                                App.alert(res['message'] || 'Approved successfully', 'Success!');
                                setTimeout(function() {
                                    window.location.reload();
                                }, 1500);

                            } else {
                                App.alert(res['message'] || 'Unable to approve the record.',
                                    'Failed!');
                            }
                        },
                        error: function(jqXhr, textStatus, errorMessage) {

                        }
                    });
                });

            });
            $('body').off('click', '[data-role="reject"]');
            $('body').on('click', '[data-role="reject"]', function(e) {
                e.preventDefault();
                var msg = $(this).data('message') || 'Are you sure that you want to reject this record?';
                var href = $(this).attr('href');
                var title = $(this).data('title') || 'Confirm Reject';

                App.confirm(title, msg, function() {
                    var ajxReq = $.ajax({
                        url: href,
                        type: 'GET',
                        dataType: 'json',
                        data: {
                            "_token": "{{ csrf_token() }}",
                        },
                        success: function(res) {
                            if (res['status'] == 1) {
                                App.alert(res['message'] || 'Rejected successfully', 'Success!');
                                setTimeout(function() {
                                    window.location.reload();
                                }, 1500);

                            } else {
                                App.alert(res['message'] || 'Unable to reject the record.',
                                    'Failed!');
                            }
                        },
                        error: function(jqXhr, textStatus, errorMessage) {

                        }
                    });
                });

            });

            $(document).on('change', '.custom-file-input', function() {
                var file = $(this)[0].files[0].name;
                $(this).next('.custom-file-label').html(file);
            });

            $('body').off('click', '[data-role="verify"]');
            $('body').on('click', '[data-role="verify"]', function(e) {
                e.preventDefault();
                var href = $(this).attr('url');

                $.ajax({
                    url: href,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function(res) {
                        if (res['status'] == 1) {
                            App.alert(res['message'] || 'Verified successfully', 'Success!');
                            setTimeout(function() {
                                window.location.reload();
                            }, 1500);

                        } else {
                            App.alert(res['message'] || 'Unable to verify the record.', 'Failed!');
                        }
                    },
                    error: function(jqXhr, textStatus, errorMessage) {

                    }
                });

            });
            $(".change_status").change(function() {
                status = 0;
                if (this.checked) {
                    status = 1;
                }

                $.ajax({
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: $(this).data('url'),
                    data: {
                        "id": $(this).data('id'),
                        'status': status,
                        "_token": "{{ csrf_token() }}"
                    },
                    timeout: 600000,
                    dataType: 'json',
                    success: function(res) {
                        App.loading(false);

                        if (res['status'] == 0) {
                            var m = res['message']
                            App.alert(m, 'Oops!');
                            setTimeout(function() {
                                window.location.reload();
                            }, 1500);
                        } else {
                            App.alert(res['message']);
                        }
                    },
                    error: function(e) {
                        App.alert(e.responseText, 'Oops!');
                    }
                });
            });
            $(document).on('keyup', 'input[type="text"],textarea', function() {
                _name = $(this).attr("name");
                _type = $(this).attr("type");
                if (_name == "email" || _name == "r_email" || _name == "password" || _type == "email" || _type ==
                    "password" || $(this).hasClass("no-caps")) {
                    return false;
                }
                txt = $(this).val();
                //$(this).val(txt.substr(0,1).toUpperCase()+txt.substr(1));
            });
            // Load Provinces on Country Change
            $('body').off('change', '[data-role="country-change"]');
            $('body').on('change', '[data-role="country-change"]', function() {
                var $t = $(this);
                var $dialcode = $('#'+ $t.data('input-dial-code'));
                var $state = $('#'+ $t.data('input-state'));

                if ( $dialcode.length > 0 ) {
                    var code = $t.find('option:selected').data('phone-code');
                    console.log(code)
                    if ( code == '' ) {
                        $dialcode.val('');
                    } else {
                        $dialcode.val(code);
                    }
                }

                if ( $state.length > 0 ) {

                    var id   = $t.val();
                    var html = '<option value="">Select</option>';
                    $state.html(html);
                    $state.trigger('change');

                    if ( id != '' ) {
                        $.ajax({
                            type: "POST",
                            enctype: 'multipart/form-data',
                            url: "{{url('admin/states/get_by_country')}}",
                            data: {
                                "id": id,
                                "_token": "{{ csrf_token() }}"
                            },
                            timeout: 600000,
                            dataType: 'json',
                            success: function(res) {
                                for (var i=0; i < res['states'].length; i++) {
                                    html += '<option value="'+ res['states'][i]['id'] +'">'+ res['states'][i]['name'] +'</option>';
                                    if ( i == res['states'].length-1 ) {
                                        $state.html(html);
                                    // $('.selectpicker').selectpicker('refresh')
                                    }
                                }
                            }
                        });
                    }
                }
            });
            $('body').off('change', '[data-role="state-change"]');
            $('body').on('change', '[data-role="state-change"]', function() {
                var $t = $(this);
                var $city = $('#'+ $t.data('input-city'));

                if ( $city.length > 0 ) {
                    var id   = $t.val();
                    var html = '<option value="">Select</option>';

                    $city.html(html);
                    if ( id != '' ) {
                        $.ajax({
                            type: "POST",
                            enctype: 'multipart/form-data',
                            url: "{{url('admin/cities/get_by_state')}}",
                            data: {
                                "id": id,
                                "_token": "{{ csrf_token() }}"
                            },
                            timeout: 600000,
                            dataType: 'json',
                            success: function(res) {
                                for (var i=0; i < res['cities'].length; i++) {
                                html += '<option value="'+ res['cities'][i]['id'] +'">'+ res['cities'][i]['name'] +'</option>';
                                if ( i == res['cities'].length-1 ) {
                                    $city.html(html);
                                // $('.selectpicker').selectpicker('refresh')
                                }
                            }
                            }
                        });
                    }

                }
            });
            $('body').off('change', '[data-role="country-change"]');
            $('body').on('change', '[data-role="country-change"]', function() {
                var $t = $(this);
                var $city = $('#'+ $t.data('input-city'));

                if ( $city.length > 0 ) {
                    var id   = $t.val();
                    var html = '<option value="">Select</option>';

                    $city.html(html);
                    if ( id != '' ) {
                        $.ajax({
                            type: "POST",
                            enctype: 'multipart/form-data',
                            url: "{{url('admin/cities/get_by_country')}}",
                            data: {
                                "id": id,
                                "_token": "{{ csrf_token() }}"
                            },
                            timeout: 600000,
                            dataType: 'json',
                            success: function(res) {
                                for (var i=0; i < res['cities'].length; i++) {
                                html += '<option value="'+ res['cities'][i]['id'] +'">'+ res['cities'][i]['name'] +'</option>';
                                if ( i == res['cities'].length-1 ) {
                                    $city.html(html);
                                // $('.selectpicker').selectpicker('refresh')
                                }
                            }
                            }
                        });
                    }

                }
            });
            $('body').off('change', '[data-role="vendor-change"]');
            $('body').on('change', '[data-role="vendor-change"]', function() {
                var $t = $(this);
                var $city = $('#'+ $t.data('input-store'));

                if ( $city.length > 0 ) {
                    var id   = $t.val();
                    var html = '<option value="">Select</option>';

                    $city.html(html);
                    if ( id != '' ) {
                        $.ajax({
                            type: "POST",
                            enctype: 'multipart/form-data',
                            url: "{{url('admin/store/get_by_vendor')}}",
                            data: {
                                "id": id,
                                "_token": "{{ csrf_token() }}"
                            },
                            timeout: 600000,
                            dataType: 'json',
                            success: function(res) {
                                for (var i=0; i < res['stores'].length; i++) {
                                html += '<option value="'+ res['stores'][i]['id'] +'">'+ res['stores'][i]['store_name'] +'</option>';
                                if ( i == res['stores'].length-1 ) {
                                    $city.html(html);
                                   // $('.selectpicker').selectpicker('refresh')
                                }
                            }
                            }
                        });
                    }

                }
            });
            $('body').off('click', '[data-role="change_password"]');
            $('body').on('click', '[data-role="change_password"]', function(e) {
                var userid = $(this).attr('userid');
                $('#userid').val(userid);
                $('#changepassword').modal('show');
            });




        





            
        </script>
         
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                var logoutLinks = document.querySelectorAll('.logout-link');


                logoutLinks.forEach(function(logoutLink) {
                    logoutLink.addEventListener('click', function(event) {

                        event.preventDefault();


                        Swal.fire({
                            title: 'Are you sure?',
                            text: "You are about to log out.",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, log me out!'
                        }).then((result) => {

                            if (result.isConfirmed) {
                                window.location.href = logoutLink.getAttribute('href');
                            }
                        });
                    });
                });
            });
        </script>
        
        @yield('script')
    </body>
</html>
