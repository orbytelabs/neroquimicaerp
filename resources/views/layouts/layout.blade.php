@php use App\Models\Routes; @endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <!-- Tell the browser to be responsive to screen width -->
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta
            name="keywords"
            content="wrappixel, admin dashboard, html css dashboard, web dashboard, bootstrap 5 admin, bootstrap 5, css3 dashboard, bootstrap 5 dashboard, material admin bootstrap 5 dashboard, frontend, responsive bootstrap 5 admin template, material design, material dashboard bootstrap 5 dashboard template"
        />
        <meta name="description" content="MaterialPro is powerful and clean admin dashboard template, inpired from Google's Material Design" />
        <meta name="robots" content="noindex,nofollow" />
        <title>{{ config('app.name') }}</title>
        <!-- Favicon icon -->
        <link rel="icon" type="image/png" sizes="16x16" href="/images/favicon.png" />
        <link rel="stylesheet" href="js/libs/apexcharts/dist/apexcharts.css" />
        <!-- Custom CSS -->
        <link href="/css/style.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link href="/js/extra-libs/toastr/dist/build/toastr.min.css" rel="stylesheet">

        <style>
            .pull-left{float:left!important;}
            .pull-right{float:right!important;}
            
            .modal{
                z-index: 1041 !important;
            }
            
            .table-responsive{
                width: 100% !important;
            }


            .select2.select2-container.select2-container--default{
                width: 100% !important;
            }

            .select2.select2-container.select2-container--default .select2-selection.select2-selection--single{
                height: 36px !important;
                padding-top: 3px !important;
            }

            .select2-search.select2-search--inline .select2-search__field{
                height: 24px !important;
            }

            .mini-sidebar .light-logo{
                max-width: 50% !important;
                margin-left: 25% !important;
            }

            .mini-sidebar .expand-logo .light-logo{
                max-width: 60% !important;
                margin-left: 20px !important;
            }

            .sidebar-nav ul .sidebar-item .sidebar-link{
                white-space: initial !important;
            }

            .sidebar-nav ul .sidebar-item .sidebar-link .hide-menu{
                white-space: initial !important;
            }

            .notification-popup{
                display: none;
                position: fixed;
                right: 10px;
                top: 80px;
                background-color: white;
                /* padding: 10px; */
                /* border-color: #8d2b2b; */
                border-radius: 9px;
                min-height: 40px;
                min-width: 200px;
                box-shadow: 1px 1px 7px 2px rgb(0 0 0 / 10%);
            }
        </style>
        @stack('css')
    </head>
    <body>
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <div class="preloader">
            <svg class="tea lds-ripple" width="37" height="48" viewbox="0 0 37 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M27.0819 17H3.02508C1.91076 17 1.01376 17.9059 1.0485 19.0197C1.15761 22.5177 1.49703 29.7374 2.5 34C4.07125 40.6778 7.18553 44.8868 8.44856 46.3845C8.79051 46.79 9.29799 47 9.82843 47H20.0218C20.639 47 21.2193 46.7159 21.5659 46.2052C22.6765 44.5687 25.2312 40.4282 27.5 34C28.9757 29.8188 29.084 22.4043 29.0441 18.9156C29.0319 17.8436 28.1539 17 27.0819 17Z"
                    stroke="#1e88e5"
                    stroke-width="2"
                ></path>
                <path d="M29 23.5C29 23.5 34.5 20.5 35.5 25.4999C36.0986 28.4926 34.2033 31.5383 32 32.8713C29.4555 34.4108 28 34 28 34" stroke="#1e88e5" stroke-width="2"></path>
                <path
                    id="teabag"
                    fill="#1e88e5"
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M16 25V17H14V25H12C10.3431 25 9 26.3431 9 28V34C9 35.6569 10.3431 37 12 37H18C19.6569 37 21 35.6569 21 34V28C21 26.3431 19.6569 25 18 25H16ZM11 28C11 27.4477 11.4477 27 12 27H18C18.5523 27 19 27.4477 19 28V34C19 34.5523 18.5523 35 18 35H12C11.4477 35 11 34.5523 11 34V28Z"
                ></path>
                <path id="steamL" d="M17 1C17 1 17 4.5 14 6.5C11 8.5 11 12 11 12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#1e88e5"></path>
                <path id="steamR" d="M21 6C21 6 21 8.22727 19 9.5C17 10.7727 17 13 17 13" stroke="#1e88e5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </div>
        <!-- ============================================================== -->
        <!-- Main wrapper - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <div id="main-wrapper">
            <!-- ============================================================== -->
            <!-- Topbar header - style you can find in pages.scss -->
            <!-- ============================================================== -->
            <header class="topbar">
                <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                    <div class="navbar-header">
                        <!-- This is for the sidebar toggle which is visible on mobile only -->
                        <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i class="ti-menu ti-close"></i></a>
                        <!-- ============================================================== -->
                        <!-- Logo -->
                        <!-- ============================================================== -->
                        <a class="navbar-brand" href="{{Route('home')}}">
                            <!-- Logo icon -->
                            <b class="logo-icon">
                                <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                                <!-- Dark Logo icon -->
                                <img src="/images/logo-icon.png" alt="homepage" class="dark-logo" />
                                <!-- Light Logo icon -->
                                <img src="/images/logo-light-icon.png" alt="homepage" class="light-logo" style="max-width: 60%; margin-left: 40px;" />
                            </b>
                            <!--End Logo icon -->
                            <!-- Logo text -->
                            <span class="logo-text">
                                <!-- dark Logo text -->
                                <img src="/images/logo-text.png" alt="homepage" class="dark-logo" />
                                <!-- Light Logo text -->
                            </span>
                        </a>
                        <!-- ============================================================== -->
                        <!-- End Logo -->
                        <!-- ============================================================== -->
                        <!-- ============================================================== -->
                        <!-- Toggle which is visible on mobile only -->
                        <!-- ============================================================== -->
                        <a
                            class="topbartoggler d-block d-md-none waves-effect waves-light"
                            href="javascript:void(0)"
                            data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent"
                            aria-controls="navbarSupportedContent"
                            aria-expanded="false"
                            aria-label="Toggle navigation"
                        >
                            <i class="ti-more"></i>
                        </a>
                    </div>
                    <!-- ============================================================== -->
                    <!-- End Logo -->
                    <!-- ============================================================== -->
                    <div class="navbar-collapse collapse" id="navbarSupportedContent">
                        <!-- ============================================================== -->
                        <!-- toggle and nav items -->
                        <!-- ============================================================== -->
                        <ul class="navbar-nav me-auto">
                            <!-- This is  -->
                            <li class="nav-item">
                                <a class="nav-link sidebartoggler d-none d-md-block waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a>
                            </li>
                            <!-- ============================================================== -->
                            <!-- Search -->
                            <!-- ============================================================== -->
                            <li class="nav-item d-none d-md-block search-box">
                                <a class="nav-link d-none d-md-block waves-effect waves-dark" href="javascript:void(0)"><i class="ti-search"></i></a>
                                <form class="app-search">
                                    <input type="text" class="form-control" placeholder="Search & enter" />
                                    <a class="srh-btn"><i class="ti-close"></i></a>
                                </form>
                            </li>
                            <!-- ============================================================== -->
                            <!-- Mega Menu -->
                            <!-- ============================================================== -->
                            <li class="nav-item dropdown mega-dropdown">
                                <a class="nav-link dropdown-toggle waves-effect waves-dark" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="mdi mdi-view-grid"></i></a>
                                <div class="dropdown-menu dropdown-menu-animate-up">
                                    <div class="mega-dropdown-menu row">
                                        <div class="col-lg-3 col-xl-2 mb-4">
                                            <h4 class="mb-3">CAROUSEL</h4>
                                            <!-- CAROUSEL -->
                                            <div id="carouselExampleControls" class="carousel slide carousel-dark" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active"><img class="d-block img-fluid" src="/images/big/img1.jpg" alt="First slide" /></div>
                                                    <div class="carousel-item"><img class="d-block img-fluid" src="/images/big/img2.jpg" alt="Second slide" /></div>
                                                    <div class="carousel-item"><img class="d-block img-fluid" src="/images/big/img3.jpg" alt="Third slide" /></div>
                                                </div>
                                                <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Previous</span>
                                                </a>
                                                <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-bs-slide="next">
                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Next</span>
                                                </a>
                                            </div>
                                            <!-- End CAROUSEL -->
                                        </div>
                                        <div class="col-lg-3 mb-4">
                                            <h4 class="mb-3">ACCORDION</h4>
                                            <!-- Accordian -->
                                            <div class="accordion accordion-flush" id="accordionFlushExample">
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header" id="flush-headingOne">
                                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                                            Accordion Item #1
                                                        </button>
                                                    </h2>
                                                    <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                                        <div class="accordion-body">Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid.</div>
                                                    </div>
                                                </div>
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header" id="flush-headingTwo">
                                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                                            Accordion Item #2
                                                        </button>
                                                    </h2>
                                                    <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                                        <div class="accordion-body">Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid.</div>
                                                    </div>
                                                </div>
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header" id="flush-headingThree">
                                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                                            Accordion Item #3
                                                        </button>
                                                    </h2>
                                                    <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                                        <div class="accordion-body">Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid.</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mb-4">
                                            <h4 class="mb-3">CONTACT US</h4>
                                            <!-- Contact -->
                                            <form>
                                                <div class="mb-3 form-floating">
                                                    <input type="text" class="form-control" id="exampleInputname1" placeholder="Enter Name" />
                                                    <label>Enter Name</label>
                                                </div>
                                                <div class="mb-3 form-floating">
                                                    <input type="email" class="form-control" placeholder="Enter email" />
                                                    <label>Enter Email address</label>
                                                </div>
                                                <div class="mb-3 form-floating">
                                                    <textarea class="form-control" id="exampleTextarea" rows="3" placeholder="Message"></textarea>
                                                    <label>Enter Message</label>
                                                </div>
                                                <button type="submit" class="btn px-4 rounded-pill btn-info">Submit</button>
                                            </form>
                                        </div>
                                        <div class="col-lg-3 col-xlg-4 mb-4">
                                            <h4 class="mb-3">List style</h4>
                                            <!-- List style -->
                                            <ul class="list-style-none">
                                                <li>
                                                    <a href="#" class="font-weight-medium"><i data-feather="check-circle" class="feather-sm text-success me-2"></i> You can give link</a>
                                                </li>
                                                <li>
                                                    <a href="#" class="font-weight-medium"><i data-feather="check-circle" class="feather-sm text-success me-2"></i> Give link</a>
                                                </li>
                                                <li>
                                                    <a href="#" class="font-weight-medium"><i data-feather="check-circle" class="feather-sm text-success me-2"></i> Another Give link</a>
                                                </li>
                                                <li>
                                                    <a href="#" class="font-weight-medium"><i data-feather="check-circle" class="feather-sm text-success me-2"></i> Forth link</a>
                                                </li>
                                                <li>
                                                    <a href="#" class="font-weight-medium"><i data-feather="check-circle" class="feather-sm text-success me-2"></i> Another fifth link</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <!-- ============================================================== -->
                            <!-- End Mega Menu -->
                            <!-- ============================================================== -->
                        </ul>
                        <!-- ============================================================== -->
                        <!-- Right side toggle and nav items -->
                        <!-- ============================================================== -->
                        <ul class="navbar-nav">
                            <!-- ============================================================== -->
                            <!-- Comment -->
                            <!-- ============================================================== -->
                            <li class="nav-item dropdown">
                                <a onclick="readAllNotifications();" class="nav-link dropdown-toggle waves-effect waves-dark" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="mdi mdi-message"></i>
                                    <div class="notify" id="notification-alert">
                                    <!-- <span class="heartbit"></span> 
                                    <span class="point"></span> -->
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end mailbox dropdown-menu-animate-up">
                                    <ul class="list-style-none">
                                        <li>
                                            <div class="border-bottom rounded-top py-3 px-4">
                                                <div class="mb-0 font-weight-medium fs-4">Notificações</div>
                                            </div>
                                        </li>
                                        <li>
                                            <div id="notification-body" class="message-center notifications position-relative" style="height: 230px;">
                                               
                                            </div>
                                        </li>
                                        <li>
                                            <a class="nav-link border-top text-center text-dark pt-3" href="{{route('notifications.index')}}"> <strong>Ver todas notificações </strong> <i class="fa fa-angle-right"></i> </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <!-- ============================================================== -->
                            <!-- End Comment -->
                            <!-- ============================================================== -->
                            <!-- ============================================================== -->
                            <!-- Profile -->
                            <!-- ============================================================== -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle waves-effect waves-dark" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <img src="/images/users/{{(Auth::user()->user_img ? Auth::user()->user_img : '1.jpg')}}" alt="user" width="30" class="profile-pic rounded-circle" />
                                </a>
                                <div class="dropdown-menu dropdown-menu-end user-dd animated flipInY">
                                    <div class="d-flex no-block align-items-center p-3 bg-info text-white mb-2">
                                        <div class=""><img src="/images/users/{{(Auth::user()->user_img ? Auth::user()->user_img : '1.jpg')}}" alt="user" class="rounded-circle" width="60" /></div>
                                        <div class="ms-2">
                                            <h4 class="mb-0 text-white">{{Auth::user()->user_f_name}} {{Auth::user()->user_s_name}}</h4>
                                            <p class="mb-0">{{Auth::user()->user_email}}</p>
                                        </div>
                                    </div>
                                    <a class="dropdown-item" href="{{route('user_profile.index')}}"><i data-feather="user" class="feather-sm text-info me-1 ms-1"></i> Meu Perfil</a>
                                    <!-- <a class="dropdown-item" href="#"><i data-feather="credit-card" class="feather-sm text-info me-1 ms-1"></i> </a> -->
                                    <!-- <a class="dropdown-item" href="#"><i data-feather="mail" class="feather-sm text-success me-1 ms-1"></i> Inbox</a> -->
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#"><i data-feather="settings" class="feather-sm text-warning me-1 ms-1"></i> Configurações</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{Route('logout')}}"><i data-feather="log-out" class="feather-sm text-danger me-1 ms-1"></i> Sair</a>
                                    <!-- <div class="dropdown-divider"></div> -->
                                    <!-- <div class="pl-4 p-2"><a href="#" class="btn d-block w-100 btn-info rounded-pill">View Profile</a></div> -->
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
                <div class="notification-popup" id="notification-popup">
                    
                </div>
            </header>
            <!-- ============================================================== -->
            <!-- End Topbar header -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Left Sidebar - style you can find in sidebar.scss  -->
            <!-- ============================================================== -->
            <aside class="left-sidebar">
                <!-- Sidebar scroll-->
                <div class="scroll-sidebar">
                    <!-- User profile -->
                    <div class="user-profile position-relative" style="background-color: #1e88e5;">
                        <!-- User profile image -->
                        <!-- User profile text-->
                        <div class="profile-text">
                            <a href="#" class=" w-100 text-white d-block position-relative" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">{{ Auth::user()->user_f_name . ' ' . Auth::user()->user_s_name}}</a>
                        </div>
                    </div>
                    <!-- End User profile text-->
                    <!-- Sidebar navigation-->
                    <nav class="sidebar-nav">
                        <ul id="sidebarnav">
                            <li class="sidebar-item @if (Route::has('home')) selected @endif">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="/home" aria-expanded="false">
                                    <i class="mdi mdi-home"></i>
                                    <span class="hide-menu">Home</span>
                                </a>
                            </li>
                            <li class="nav-small-cap">
                                <i class="mdi mdi-dots-horizontal"></i>
                                <span class="hide-menu">Pessoal</span>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                    <i class="mdi mdi-star"></i>
                                    <span class="hide-menu">Acessos Rápidos </span>
                                </a>
                                <ul aria-expanded="false" class="collapse first-level">
                                    <li class="sidebar-item">
                                        <a href="{{route('home')}}" class="sidebar-link">
                                            <i class="mdi mdi-adjust"></i>
                                            <span class="hide-menu"> Dashboard </span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-small-cap">
                                <i class="mdi mdi-dots-horizontal"></i>
                                <span class="hide-menu">Apps</span>
                            </li>
                           

                            <li class="nav-small-cap">
                                <i class="mdi mdi-dots-horizontal"></i>
                                <span class="hide-menu">Gerência</span>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('users.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-account"></i>
                                    <span class="hide-menu">Usuários</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('bank_accounts.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-bank"></i>
                                    <span class="hide-menu">Contas</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('clients.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-account-circle"></i>
                                    <span class="hide-menu">Clientes</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('cost_center.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-clipboard"></i>
                                    <span class="hide-menu">Centro de Custo</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('providers.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-account"></i>
                                    <span class="hide-menu">Fornecedores</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('stocks.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-archive"></i>
                                    <span class="hide-menu">Estoques</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('department.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-briefcase"></i>
                                    <span class="hide-menu">Setores</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                    <i class="mdi mdi-engine"></i>
                                    <span class="hide-menu">Produtos </span>
                                </a>
                                <ul aria-expanded="false" class="collapse first-level">
                                    <li class="sidebar-item">
                                        <a href="{{route('products.index')}}" class="sidebar-link">
                                            <span class="hide-menu"> Cadastrar </span>
                                        </a>
                                    </li>

                                    <li class="sidebar-item">
                                        <a href="{{route('product_composition.create')}}" class="sidebar-link">
                                            <span class="hide-menu"> Composição </span>
                                        </a>
                                    </li>

                                    <li class="sidebar-item">
                                        <a href="{{route('product_category.index')}}" class="sidebar-link">
                                            <span class="hide-menu"> Categoria </span>
                                        </a>
                                    </li>

                                    <li class="sidebar-item">
                                        <a href="{{route('product_type.index')}}" class="sidebar-link">
                                            <span class="hide-menu"> Tipo </span>
                                        </a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="{{route('stock_request.create')}}" class="sidebar-link">
                                            <span class="hide-menu"> Solicitação de produto </span>
                                        </a>
                                    </li>

                                    <li class="sidebar-item">
                                        <a href="{{route('stock_request.indexrequest')}}" class="sidebar-link">
                                            <span class="hide-menu"> Aprovar solicitação de produtos </span>
                                        </a>
                                    </li>

                                    <li class="sidebar-item">
                                        <a href="{{route('purchase_request.index')}}" class="sidebar-link">
                                            <span class="hide-menu"> Solicitação de Compra </span>
                                        </a>
                                    </li>
                                    

                                    <li class="sidebar-item">
                                        <a href="{{route('purchase_request.indexToApprove')}}" class="sidebar-link">
                                            <span class="hide-menu"> Aprovar Solicitação de Compra </span>
                                        </a>
                                    </li>

                                    <li class="sidebar-item">
                                        <a href="{{route('purchase_budget.index')}}" class="sidebar-link">
                                            <span class="hide-menu"> Orçamento de Compra </span>
                                        </a>
                                    </li>

                                    <li class="sidebar-item">
                                        <a href="{{route('purchase_budget.indexApprove')}}" class="sidebar-link">
                                            <span class="hide-menu"> Aprovar Orçamento </span>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('purchase_order.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-briefcase"></i>
                                    <span class="hide-menu">Ordem de compra</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('contracts.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-briefcase"></i>
                                    <span class="hide-menu">Contratos</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('quotations.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-briefcase"></i>
                                    <span class="hide-menu">Ordem de venda</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('sales.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-briefcase"></i>
                                    <span class="hide-menu">Gerenciar vendas</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('sales.indexNFSingle')}}" aria-expanded="false">
                                    <i class="mdi mdi-briefcase"></i>
                                    <span class="hide-menu">Nota Fiscal Avulsa</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('sales.indexNFServices')}}" aria-expanded="false">
                                    <i class="mdi mdi-briefcase"></i>
                                    <span class="hide-menu">Nota Fiscal de Serviço</span>
                                </a>
                            </li>

                            <!-- 
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('purchase_request.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-ballot"></i>
                                    <span class="hide-menu">Solicitação de Compra</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('purchase_request.indexToApprove')}}" aria-expanded="false">
                                    <i class="mdi mdi-ballot"></i>
                                    <span class="hide-menu">Aprovar Solicitação de Compra</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('purchase_request.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-ballot"></i>
                                    <span class="hide-menu">Orçamento de Compra</span>
                                </a>
                            </li> -->
                            
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('shippings.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-car"></i>
                                    <span class="hide-menu">Transportadoras</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('purchase_reason.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-ballot"></i>
                                    <span class="hide-menu">Motivos de Compra</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('production.create')}}" aria-expanded="false">
                                    <i class="mdi mdi-briefcase"></i>
                                    <span class="hide-menu">Solicitar Produção</span>
                                </a>
                            </li>


                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('production.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-briefcase"></i>
                                    <span class="hide-menu">Produções</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('tippings.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-briefcase"></i>
                                    <span class="hide-menu">Tombamento</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('product_patrimony.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-briefcase"></i>
                                    <span class="hide-menu">Produtos Patrimoniados</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('sped.create')}}" aria-expanded="false">
                                    <i class="mdi mdi-briefcase"></i>
                                    <span class="hide-menu">Gerar SPED</span>
                                </a>
                            </li>

                            <li class="nav-small-cap">
                                <i class="mdi mdi-dots-horizontal"></i>
                                <span class="hide-menu">Configurações</span>
                            </li>
                            
                            <li class="sidebar-item">
                                <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                    <i class="mdi mdi-email"></i>
                                    <span class="hide-menu">Modelos de Email </span>
                                </a>
                                <ul aria-expanded="false" class="collapse first-level">
                                    <li class="sidebar-item">
                                        <a href="{{route('mailModels.edit', '1')}}" class="sidebar-link">
                                            <span class="hide-menu"> Cadastro </span>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('system_config.index')}}" aria-expanded="false">
                                    <i class="mdi mdi-cogs"></i>
                                    <span class="hide-menu">Sistema</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                    <!-- End Sidebar navigation -->
                </div>
                <!-- End Sidebar scroll-->
                <!-- Bottom points-->
                <div class="sidebar-footer">
                    <!-- item-->
                    <a href="" class="link" data-bs-toggle="tooltip" data-bs-placement="top" title="Settings"><i class="ti-settings"></i></a>
                    <!-- item-->
                    <a href="https://mail.google.com/mail" target="_blank" class="link" data-bs-toggle="tooltip" data-bs-placement="top" title="Email"><i class="mdi mdi-gmail"></i></a>
                    <!-- item-->
                    <a href="{{Route('logout')}}" class="link" data-bs-toggle="tooltip" data-bs-placement="top" title="Logout"><i class="mdi mdi-power"></i></a>
                </div>
                <!-- End Bottom points-->
            </aside>
            <!-- ============================================================== -->
            <!-- End Left Sidebar - style you can find in sidebar.scss  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Page wrapper  -->
            <!-- ============================================================== -->
            {{url('/');}}
            <div class="page-wrapper">
                <div class="row page-titles">
                    <div class="col-md-5 col-12 align-self-center">
                        <h3 class="text-themecolor mb-0">{{(Route::getCurrentRoute()->getName() == 'home' || !isset(Routes::where('route',Route::getCurrentRoute()->getName())->first()->route_group)) ? 'Home' : Routes::where('route',Route::getCurrentRoute()->getName())->first()->route_group}}</h3>
                        <ol class="breadcrumb mb-0 p-0 bg-transparent">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <?php $link = ''; ?>
                            @foreach (explode('/', Request::url()) as $index => $part )
                                @if($index > 2 && !is_numeric($part) && $part != 'home')
                                    <?php $link = $link . '/' . $part ?>
                                    <li class="breadcrumb-item"><a href="{{($loop->last)? '' : $link}}">{{ucfirst($part)}}</a></li>
                                @endif
                            @endforeach
                        </ol>
                    </div>
                </div>
                @yield('content')
                <!-- ============================================================== -->
                <!-- footer -->
                <!-- ============================================================== -->
                <footer class="footer">
                    All Rights Reserved by Sasoftwares.
                </footer>
                <!-- ============================================================== -->
                <!-- End footer -->
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Page wrapper  -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Wrapper -->
        <!-- ============================================================== -->
        <div class="chat-windows"></div>
        @stack('scripts')
        <script>
            $.ajax({
                url : "{{route('menu.generateMenu')}}",
                type : 'get',
                contentType: false,
                // cache: false,
                processData: false,
                async: false,
            })
            .done(function(msg){
                // chamar função de acerto.
                // successmsg("Menu carregado com sucesso!!!");
                console.log(msg['full']);
                if (typeof msg['full'] === 'undefined') {
                    $('#sidebarnav').html(msg);
                    item = document.getElementById(window.location.href.toString())
                    // item.classList.add("selected");
                }
            })
            .fail(function(jqXHR, textStatus, msg){
                // chamar função de erro
                $('.preloader').hide()
                errormsg();
            });            
        </script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="{{ asset('js/general.js') }}"></script>
        <script src="{{url('/js/extra-libs/toastr/dist/build/toastr.min.js')}}"></script>
        <script src="{{url('/js/extra-libs/toastr/toastr-init.js')}}"></script>
        <script src="{{url('/js/notification-toast.js')}}"></script>
        <script src="https://cdn.datatables.net/rowreorder/1.3.1/js/dataTables.rowReorder.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.4.0/js/dataTables.responsive.min.js"></script>
    </body>
</html>
