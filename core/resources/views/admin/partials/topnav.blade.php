<!--begin::Header-->
<nav class="app-header navbar navbar-expand bg-body border-bottom">
    <div class="container-fluid">
        <!--begin::Start Navbar Links-->
        <ul class="navbar-nav align-items-center">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" title="@lang('Toggle Sidebar')">
                    <i class="bi bi-list fs-5"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block">
                <a href="{{ url('/') }}" target="_blank" class="nav-link fw-semibold text-primary">
                    <i class="bi bi-shop me-1"></i> @lang('Visit Store')
                </a>
            </li>
        </ul>
        <!--end::Start Navbar Links-->

        <!-- Quick Menu Search -->
        <div class="lte-search-wrapper position-relative d-none d-lg-block ms-3 flex-grow-1" style="max-width: 340px;">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="search" id="lte-navbar-search" class="form-control bg-light border-start-0" placeholder="@lang('Search menu')..." autocomplete="off">
            </div>
            <div id="lte-search-results" class="dropdown-menu show w-100 shadow-sm border mt-1 d-none" style="max-height: 320px; overflow-y: auto;"></div>
        </div>

        <!--begin::End Navbar Links-->
        <ul class="navbar-nav ms-auto align-items-center gap-1">
            <!-- Fullscreen Toggle -->
            <li class="nav-item">
                <a class="nav-link" href="#" data-lte-toggle="fullscreen" title="@lang('Fullscreen')">
                    <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                    <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none;"></i>
                </a>
            </li>

            <!-- Language Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    @if (session('lang') == 'en')
                        @php $default = $language->where('code', 'en')->first(); @endphp
                        @if($default)
                            <img src="{{ getImage('assets/images/lang/' . $default['icon'], '64x64') }}" alt="@lang('image')" class="rounded-circle" style="width: 22px; height: 22px; object-fit: cover;">
                        @endif
                        <span class="d-none d-md-inline small fw-medium">@lang('English')</span>
                    @else
                        @php $lang = $language->where('code', session('lang'))->first(); @endphp
                        @if($lang)
                            <img src="{{ getImage('assets/images/lang/' . $lang['icon'], '64x64') }}" alt="@lang('country')" class="rounded-circle" style="width: 22px; height: 22px; object-fit: cover;">
                            <span class="d-none d-md-inline small fw-medium">{{ __($lang->name) }}</span>
                        @endif
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    @foreach ($language as $lang)
                        @if ($lang->code == request()->session()->get('lang'))
                            @continue
                        @endif
                        <li>
                            <a href="{{ route('lang', $lang->code) }}" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                <img src="{{ getImage('assets/images/lang/' . $lang['icon'], '64x64') }}" alt="" class="rounded-circle" style="width: 18px; height: 18px; object-fit: cover;">
                                <span>{{ __($lang->name) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>

            <!-- Admin User Dropdown -->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ getAvatar('assets/admin/images/profile/' . auth()->guard('admin')->user()->image) }}"
                         class="user-image rounded-circle shadow-sm"
                         alt="@lang('image')"
                         style="width: 30px; height: 30px; object-fit: cover;">
                    <span class="d-none d-md-inline fw-semibold small">{{ auth()->guard('admin')->user()->username }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 py-2" style="min-width: 200px;">
                    <li class="px-3 py-2 border-bottom mb-1">
                        <div class="fw-semibold small text-body">{{ auth()->guard('admin')->user()->name ?? auth()->guard('admin')->user()->username }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Administrator</div>
                    </li>
                    @if(Route::has('admin.profile'))
                        <li>
                            <a href="{{ route('admin.profile') }}" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                <i class="bi bi-person-circle text-primary"></i>
                                <span>@lang('Profile')</span>
                            </a>
                        </li>
                    @endif
                    @if(Route::has('admin.password'))
                        <li>
                            <a href="{{ route('admin.password') }}" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                <i class="bi bi-key text-warning"></i>
                                <span>@lang('Password')</span>
                            </a>
                        </li>
                    @endif
                    @if(Route::has('admin.logout'))
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a href="{{ route('admin.logout') }}" class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>@lang('Logout')</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </li>
        </ul>
        <!--end::End Navbar Links-->
    </div>
</nav>
<!--end::Header-->
