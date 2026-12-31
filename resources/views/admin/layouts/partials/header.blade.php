<!-- Nav header start -->
<div class="nav-header">
    <a href="{{ route('dashboard') }}" class="brand-logo">
        <img class="logo-compact" src="{{ asset('admin/images/logo.png') }}" alt="Point of Visual">
        <img class="brand-title" src="{{ asset('admin/images/logo.png') }}" alt="Point of Visual">
    </a>

    <div class="nav-control">
        <div class="hamburger">
            <span class="line"></span><span class="line"></span><span class="line"></span>
        </div>
    </div>
</div>
<!-- Nav header end -->

<!-- Header start -->
<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
                <div class="header-left">
                    <span class="d-none d-md-inline font-weight-bold">Point of Visual Admin</span>
                </div>

                <ul class="navbar-nav header-right">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.contact-messages.index') }}" title="Contact messages">
                            <i class="mdi mdi-email-outline"></i>
                        </a>
                    </li>
                    <li class="nav-item dropdown header-profile">
                        <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                            <i class="mdi mdi-account"></i>
                            <span class="d-none d-md-inline ml-1">{{ auth()->user()->name }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                <i class="icon-user"></i><span class="ml-2">Profile</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="icon-key"></i><span class="ml-2">Logout</span>
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>
<!-- Header end -->
