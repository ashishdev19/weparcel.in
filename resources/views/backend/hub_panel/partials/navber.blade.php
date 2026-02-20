<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 fixed-top" style="height: 64px; z-index: 1040;">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{url('/dashboard')}}">
            <img src="{{ settings()->logo_image }}" class="logo"/>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavHub" aria-controls="navbarNavHub" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNavHub">
            <ul class="navbar-nav align-items-center">
                <!-- Language Dropdown -->
                <li class="nav-item lang">
                    <div class="form-group col-12 pt-1">
                        <div class="dropdown lang-dropdown  changeLocale ">
                            <button class="btn  dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    @if(app()->getLocale() == "en")
                                        <i class="flag-icon flag-icon-us"></i> {{ __('levels.english') }}
                                    @elseif(app()->getLocale() == 'bn')
                                        <i class="flag-icon flag-icon-bd"></i> {{ __('levels.bangla') }}
                                    @elseif(app()->getLocale() == 'in')
                                        <i class="flag-icon flag-icon-in"></i> {{ __('levels.hindi') }}
                                    @elseif(app()->getLocale() == 'ar')
                                        <i class="flag-icon flag-icon-sa"></i> {{ __('levels.arabic') }}
                                    @elseif(app()->getLocale() == 'fr')
                                        <i class="flag-icon flag-icon-fr"></i> {{ __('levels.franch') }}
                                    @elseif(app()->getLocale() == 'es')
                                        <i class="flag-icon flag-icon-es"></i> {{ __('levels.spanish') }}
                                    @elseif(app()->getLocale() == 'zh')
                                        <i class="flag-icon flag-icon-cn"></i> {{ __('levels.chinese') }}
                                    @endif
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item" href="{{ route('setlocalization','en') }}"> <i class="flag-icon flag-icon-us"></i> {{ __('levels.english') }}</a>
                                    <a class="dropdown-item" href="{{ route('setlocalization','bn') }}"> <i class="flag-icon flag-icon-bd"></i> {{ __('levels.bangla') }}</a>
                                    <a class="dropdown-item" href="{{ route('setlocalization','in') }}"> <i class="flag-icon flag-icon-in"></i> {{ __('levels.hindi') }}</a>
                                    <a class="dropdown-item" href="{{ route('setlocalization','ar') }}"> <i class="flag-icon flag-icon-sa"></i> {{ __('levels.arabic') }}</a>
                                    <a class="dropdown-item" href="{{ route('setlocalization','fr') }}"> <i class="flag-icon flag-icon-fr"></i> {{ __('levels.franch') }}</a>
                                    <a class="dropdown-item" href="{{ route('setlocalization','es') }}"> <i class="flag-icon flag-icon-es"></i> {{ __('levels.spanish') }}</a>
                                    <a class="dropdown-item" href="{{ route('setlocalization','zh') }}"> <i class="flag-icon flag-icon-cn"></i> {{ __('levels.chinese') }}</a>
                            </div>
                        </div>
                    </div>
                </li>
                <!-- Notification Bell -->
                <li class="nav-item dropdown mx-2">
                    <a class="nav-link position-relative" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ count($hubNotifications ?? []) }}
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown">
                        <li class="dropdown-header">Notifications</li>
                        @forelse($hubNotifications ?? [] as $notify)
                            <li>
                                <a class="dropdown-item" href="#">{{ $notify['subject'] ?? 'No subject' }}</a>
                            </li>
                        @empty
                            <li><span class="dropdown-item text-muted">No notifications</span></li>
                        @endforelse
                    </ul>
                </li>
                <!-- Profile Dropdown -->
                <li class="nav-item dropdown mx-2">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img src="{{ Auth::user()->image ?? '/default-avatar.png' }}" alt="avatar" class="rounded-circle" width="32" height="32">
                        <span class="ms-2">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="profileDropdown">
                        <li><a class="dropdown-item" href="{{ route('hub-panel.profile.index') }}">Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('hub-panel.profile.change_password') }}">Change Password</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-power-off me-2"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
