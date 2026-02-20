@include('backend.partials.header')
@if (Auth::user()->user_type == \App\Enums\UserType::MERCHANT)
    @include('backend.merchant_panel.partials.navber')
    <div class="d-flex" style="min-height: 100vh;">
    @include('backend.merchant_panel.partials.sidebar')
        <main class="flex-grow-1 dashboard-ecommerce">
            <div class="main-content">
                @yield('maincontent')
            </div>
        </main>
    </div>
@elseif (Auth::user()->user_type == \App\Enums\UserType::HUB)
    @include('backend.hub_panel.partials.navber')
    <div class="d-flex" style="min-height: 100vh;">
        @include('backend.hub_panel.partials.sidebar')
        <main class="flex-grow-1 dashboard-ecommerce">
            <div class="main-content">
                @yield('maincontent')
            </div>
        </main>
    </div>
@else
    @include('backend.partials.navber')
    @include('backend.partials.sidebar')
    <main class="dashboard-ecommerce">
      <div class="main-content">
        @yield('maincontent')
      </div>
    </main>
@endif
@include('backend.partials.dynamic-modal')
@include('backend.partials.footer_text')
@include('backend.partials.footer')
