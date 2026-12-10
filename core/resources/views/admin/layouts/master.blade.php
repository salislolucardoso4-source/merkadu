<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __($general->sitename($page_title) ?? '') }}</title>

    <!-- Site Favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logoIcon/favicon.png') }}?v={{ @filemtime(base_path('../assets/images/logoIcon/favicon.png')) }}">

    <!-- Modern Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    <!-- Bootstrap Icons & OverlayScrollbars (AdminLTE v4 peers) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2/styles/overlayscrollbars.min.css">

    <!-- FontAwesome 5 & Line Awesome (existing icons) -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/line-awesome.min.css') }}">

    @stack('style-lib')

    <!-- Vendor Plugins CSS -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/vendor/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/vendor/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/vendor/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/vendor/datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/magnific-popup.css') }}">

    <!-- ViserMart utility classes (loaded before AdminLTE v4) -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/app.css') }}">

    <!-- AdminLTE v4 (includes Bootstrap 5) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4/dist/css/adminlte.min.css">

    <!-- Custom AdminLTE v4 MEDIRU Theme & BS4->BS5 Compatibility Bridge -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/adminlte4-mediru.css') }}?v={{ file_exists(base_path('../assets/admin/css/adminlte4-mediru.css')) ? filemtime(base_path('../assets/admin/css/adminlte4-mediru.css')) : time() }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/custom.css') }}">
    @stack('style')
</head>
<body class="@yield('body-class', '')">

@yield('content')

<!-- jQuery (loaded before Bootstrap 5 so BS5 attaches jQuery plugin bridges like .modal('show')) -->
<script src="{{ asset('assets/admin/js/vendor/jquery-3.5.1.min.js') }}"></script>

<!-- OverlayScrollbars, Bootstrap 5 Bundle (with Popper), and AdminLTE v4 -->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4/dist/js/adminlte.min.js" crossorigin="anonymous"></script>

<!-- Existing Vendor Scripts -->
<script src="{{ asset('assets/admin/js/vendor/jquery.slimscroll.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/vendor/jquery.nice-select.min.js') }}"></script>

@include('admin.partials.notify')
@stack('script-lib')

<script src="{{ asset('assets/admin/js/nicEdit.js') }}"></script>
<script src="{{ asset('assets/admin/js/vendor/select2.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/vendor/datatables.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/app.js') }}"></script>

<script>
    (function($) {
        "use strict";

        // Load nicEdit
        if (typeof bkLib !== 'undefined') {
            bkLib.onDomLoaded(function() {
                $(".nicEdit").each(function(index) {
                    $(this).attr("id", "nicEditor" + index);
                    new nicEditor({ fullPanel: true }).panelInstance('nicEditor' + index, { hasPanel: true });
                });
            });
        }

        // OverlayScrollbars for AdminLTE v4 Sidebar
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarWrapper = document.querySelector('.sidebar-wrapper');
            if (sidebarWrapper && typeof OverlayScrollbarsGlobal !== 'undefined' && OverlayScrollbarsGlobal.OverlayScrollbars) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: 'os-theme-light',
                        autoHide: 'leave',
                        clickScroll: true,
                    },
                });
            }

            // Initialize Bootstrap 5 Tooltips
            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
                    new bootstrap.Tooltip(el);
                });
            }
        });

        // AdminLTE v4 Quick Sidebar Menu Search
        $("#lte-navbar-search").on("input", function() {
            var q = $(this).val().trim().toLowerCase();
            var $results = $("#lte-search-results");
            $results.empty();
            if (!q.length) {
                $results.addClass("d-none");
                return;
            }
            var matches = [];
            $(".sidebar-menu a.nav-link").each(function() {
                var href = $(this).attr("href");
                if (!href || href === "#" || href.indexOf("javascript:") === 0) return;
                var label = $(this).find("p").first().text().replace(/\s+/g, " ").trim();
                if (label.toLowerCase().indexOf(q) !== -1) {
                    matches.push({ href: href, label: label });
                }
            });
            if (matches.length) {
                matches.slice(0, 12).forEach(function(item) {
                    $results.append('<a href="' + item.href + '" class="dropdown-item py-2"><i class="las la-arrow-right me-2 text-primary"></i>' + item.label + '</a>');
                });
            } else {
                $results.append('<span class="dropdown-item-text text-muted small">No menu found</span>');
            }
            $results.removeClass("d-none");
        });

        $(document).on("click", function(e) {
            if (!$(e.target).closest(".lte-search-wrapper").length) {
                $("#lte-search-results").addClass("d-none");
            }
        });
    })(jQuery);
</script>

@stack('script')
</body>
</html>
