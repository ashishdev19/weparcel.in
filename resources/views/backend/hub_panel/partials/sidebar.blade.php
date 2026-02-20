<!-- left sidebar -->
<div class="col-12 nav-left-sidebar sidebar-dark">
    <ul class="navbar-nav">
        <li class="nav-divider">
            {{ __('menus.menu') }}
        </li>
        <li class="nav-item ">
            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                <i class="fa fa-home"></i> {{ __('dashboard.title') }}
            </a>
        </li>
        <li class="nav-item ">
            <a class="nav-link {{ request()->is('hub-panel/parcelhub*') ? 'active' : '' }}" href="{{ route('hub-panel.parcelhub.index') }}">
                <i class="fa fa-box"></i> {{ __('menus.parcel') }}
            </a>
        </li>
        <li class="nav-item ">
            <a class="nav-link {{ request()->is('hub-panel/deliveryman*') ? 'active' : '' }}" href="{{ route('hub-panel.deliveryman.index') }}">
                <i class="fa fa-users"></i> {{ __('menus.deliveryman') }}
            </a>
        </li>
    </ul>
</div>
<!-- end left sidebar --> 