<header class="header_area">
    <div class="main_menu">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">
                <!-- Brand and toggle get grouped for better mobile display -->
                <a class="navbar-brand" href="/assets/guest/index.html">
                    <h3 class=" text-purple mb-0 pb-0">Monitor<span class="text-blue">Edu</span>System</h3>
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse offset" id="navbarSupportedContent">
                    <ul class="nav navbar-nav menu_nav justify-content-end pb-4 pb-lg-0">
                        <li class="nav-item {{ request()->is('/') || request()->is('home') ? 'active' : '' }}">
                            <a class="nav-link py-1 py-lg-0" href="/">Home</a>
                        </li>
                        <li class="nav-item {{ request()->is('cctv') ? 'active' : '' }}">
                            <a class="nav-link py-1 py-lg-0" href="/cctv">CCTV</a>
                        </li>
                        <li class="nav-item {{ request()->is('about') ? 'active' : '' }}">
                            <a class="nav-link py-1 py-lg-0" href="/about">About</a>
                        </li>
                        <li class="nav-item {{ request()->is('services') ? 'active' : '' }}">
                            <a class="nav-link py-1 py-lg-0" href="/services">Services</a>
                        </li>
                        <li class="nav-item {{ request()->is('contact') ? 'active' : '' }}">
                            <a class="nav-link py-1 py-lg-0" href="/contact">Contact</a>
                        </li>
                        @auth
                            <li class="nav-item d-lg-none">
                                @if (Auth::user()->role === 'admin')
                                    <a class="nav-link py-1 py-lg-0 text-purple" href="/admin"><i
                                            class="fa fa-th-large"></i>&ensp;Dashboard</a>
                                @elseif (Auth::user()->role === 'student')
                                    <a class="nav-link py-1 py-lg-0 text-purple" href="/student"><i
                                            class="fa fa-th-large"></i>&ensp;Dashboard</a>
                                @elseif (Auth::user()->role === 'teacher')
                                    <a class="nav-link py-1 py-lg-0 text-purple" href="/teacher"><i
                                            class="fa fa-th-large"></i>&ensp;Dashboard</a>
                                @endif
                            </li>
                        @else
                            <li class="nav-item d-lg-none">
                                <a class="nav-link py-1 py-lg-0 text-purple" href="/login"><i
                                        class="fa fa-sign-in"></i>&ensp;Login</a>
                            </li>
                        @endauth

                        @auth
                            <li class="nav-item d-none d-lg-block">
                                @if (Auth::user()->role === 'admin')
                                    <a class="primary_btn my-4 btn-navbar" href="/admin"><span
                                            class="fs-large">Dashboard</span></a>
                                @elseif (Auth::user()->role === 'student')
                                    <a class="primary_btn my-4 btn-navbar" href="/student"><span
                                            class="fs-large">Dashboard</span></a>
                                @elseif (Auth::user()->role === 'teacher')
                                    <a class="primary_btn my-4 btn-navbar" href="/teacher"><span
                                            class="fs-large">Dashboard</span></a>
                                @endif
                            </li>
                        @else
                            <li class="nav-item d-none d-lg-block">
                                <a class="primary_btn my-4 btn-navbar" href="/login"><span
                                        class="fs-large">Login</span></a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</header>
