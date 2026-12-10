@extends('admin.layouts.master')

@section('body-class', 'layout-fixed sidebar-expand-lg bg-body-tertiary')

@section('content')
    <div class="app-wrapper">
        @include('admin.partials.topnav')
        @include('admin.partials.sidenav')

        <main class="app-main">
            @include('admin.partials.breadcrumb')

            <div class="app-content">
                <div class="container-fluid">
                    @yield('panel')
                </div>
            </div>
        </main>

        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline text-muted small">
                MEDIRU <strong>v1.1</strong> Design by GATD
            </div>
            <strong class="text-muted small">
                &copy; {{ date('Y') }} <a href="{{ url('/') }}" class="text-decoration-none">{{ $general->sitename }}</a>.
            </strong>
        </footer>
    </div>
@endsection
