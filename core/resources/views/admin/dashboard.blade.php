@extends('admin.layouts.app')

@section('panel')
    @if(@json_decode($general->sys_version)->message)
    <div class="row mb-3">
        @foreach(json_decode($general->sys_version)->message as $msg)
        <div class="col-12">
            <div class="alert alert-primary alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
                <i class="bi bi-bell-fill me-2 fs-5"></i>
                <div>@php echo $msg; @endphp</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Row 1: Primary KPI Small Boxes (AdminLTE v4) --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="small-box text-bg-primary shadow-sm rounded-3 mb-0">
                <div class="inner">
                    <h3>{{ $widget['all_orders'] }}</h3>
                    <p>@lang('All Order')</p>
                </div>
                <i class="small-box-icon bi bi-cart-check"></i>
                <a href="{{ route('admin.order.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    @lang('View All') <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="small-box text-bg-success shadow-sm rounded-3 mb-0">
                <div class="inner">
                    <h3>{{ $general->cur_sym }}{{ getAmount($payment['total_deposit_amount'], 2) }}</h3>
                    <p>@lang('Total Sale')</p>
                </div>
                <i class="small-box-icon bi bi-cash-stack"></i>
                <a href="{{ route('admin.deposit.list') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    @lang('View All') <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="small-box text-bg-info shadow-sm rounded-3 mb-0">
                <div class="inner">
                    <h3>{{ $widget['total_product'] }}</h3>
                    <p>@lang('Total Product')</p>
                </div>
                <i class="small-box-icon bi bi-box-seam"></i>
                <a href="{{ route('admin.products.all') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                    @lang('View All') <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="small-box text-bg-dark shadow-sm rounded-3 mb-0">
                <div class="inner">
                    <h3>{{ $widget['total_users'] }}</h3>
                    <p>@lang('Total Customer')</p>
                </div>
                <i class="small-box-icon bi bi-people"></i>
                <a href="{{ route('admin.users.all') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    @lang('View All') <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="small-box text-bg-warning shadow-sm rounded-3 mb-0">
                <div class="inner">
                    <h3>{{ $widget['verified_users'] }}</h3>
                    <p>@lang('Active Customers')</p>
                </div>
                <i class="small-box-icon bi bi-person-check"></i>
                <a href="{{ route('admin.users.active') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                    @lang('View All') <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="small-box text-bg-danger shadow-sm rounded-3 mb-0">
                <div class="inner">
                    <h3>{{ $widget['total_subscribers'] }}</h3>
                    <p>@lang('Total Subscriber')</p>
                </div>
                <i class="small-box-icon bi bi-envelope-heart"></i>
                <a href="{{ route('admin.subscriber.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    @lang('View All') <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Row 2: Sales Period Info Boxes (AdminLTE v4) --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="info-box shadow-sm rounded-3 mb-0">
                <span class="info-box-icon text-bg-primary shadow-sm rounded-3">
                    <i class="bi bi-calendar-week"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted small">@lang('Sale Amount In Last 7 Days')</span>
                    <span class="info-box-number fs-4 fw-bold">{{ $general->cur_sym }}{{ getAmount($widget['last_seven_days'], 2) }}</span>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="info-box shadow-sm rounded-3 mb-0">
                <span class="info-box-icon text-bg-success shadow-sm rounded-3">
                    <i class="bi bi-calendar2-range"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted small">@lang('Sale Amount In Last 15 Days')</span>
                    <span class="info-box-number fs-4 fw-bold">{{ $general->cur_sym }}{{ getAmount($widget['last_fifteen_days'], 2) }}</span>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-12">
            <div class="info-box shadow-sm rounded-3 mb-0">
                <span class="info-box-icon text-bg-warning shadow-sm rounded-3">
                    <i class="bi bi-calendar3"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted small">@lang('Sale Amount In Last 30 Days')</span>
                    <span class="info-box-number fs-4 fw-bold">{{ $general->cur_sym }}{{ getAmount($widget['last_thirty_days'], 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 3: Monthly Sales Chart & Top Selling Products --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-6 col-lg-12">
            <div class="card card-outline card-primary shadow-sm h-100">
                <div class="card-header">
                    <h3 class="card-title fw-semibold mb-0">
                        <i class="bi bi-bar-chart-line me-2 text-primary"></i>@lang('Monthly Sales Report')
                    </h3>
                </div>
                <div class="card-body">
                    <div id="apex-bar-chart"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-lg-12">
            <div class="card card-outline card-success shadow-sm h-100">
                <div class="card-header">
                    <h3 class="card-title fw-semibold mb-0">
                        <i class="bi bi-trophy me-2 text-success"></i>@lang('Top Selling Products')
                    </h3>
                </div>
                <div class="card-body">
                    @forelse ($widget['top_selling_products'] as $item)
                        @php
                            if($item->offer && $item->offer->activeOffer){
                                $discount = calculateDiscount($item->offer->activeOffer->amount, $item->offer->activeOffer->discount_type, $item->base_price);
                            } else {
                                $discount = 0;
                            }
                        @endphp
                        <div class="d-flex align-items-start gap-3 pb-3 mb-3 border-bottom">
                            <a href="{{ route('product.details', [$item->id, slug($item->name)]) }}"
                               data-bs-toggle="tooltip" data-bs-placement="bottom" title="@lang('View As Customer')"
                               class="flex-shrink-0">
                                <img src="{{ getImage(imagePath()['product']['path']. '/thumb_'. @$item->main_image, imagePath()['product']['size']) }}"
                                     alt="image" class="rounded border" style="width: 64px; height: 64px; object-fit: cover;">
                            </a>
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <a href="{{ route('admin.products.edit', [$item->id, slug($item->name)]) }}"
                                       data-bs-toggle="tooltip" data-bs-placement="top" title="@lang('Edit')"
                                       class="fw-semibold text-decoration-none text-primary">
                                        {{ __($item->name) }}
                                    </a>
                                    <span class="badge text-bg-success rounded-pill flex-shrink-0">
                                        {{ $item->total }} @lang('sales')
                                    </span>
                                </div>
                                <p class="text-muted small mb-1 mt-1">{{ __(shortDescription($item->summary, 100)) }}</p>
                                <div class="fw-bold small">
                                    @if($discount > 0)
                                        <del class="text-muted me-2">{{ $general->cur_sym }}{{ getAmount($item->base_price, 2) }}</del>
                                        <span class="text-success">{{ $general->cur_sym }}{{ getAmount($item->base_price - $discount, 2) }}</span>
                                    @else
                                        <span>{{ $general->cur_sym }}{{ getAmount($item->base_price, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4 mb-0">@lang('No Data Found')</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Row 4: Latest Customers & Latest Orders --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-6 col-lg-12">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title fw-semibold mb-0">
                        <i class="bi bi-people me-2 text-primary"></i>@lang('Latest Customers')
                    </h3>
                    <a href="{{ route('admin.users.all') }}" class="btn btn-sm btn-outline-primary ms-auto">@lang('View All')</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>@lang('User')</th>
                                    <th>@lang('Username')</th>
                                    <th>@lang('Email')</th>
                                    <th class="text-center">@lang('Order')</th>
                                    <th class="text-end">@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestUser as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <a href="{{ getAvatar('assets/images/user/profile/'. $user->image) }}" class="image-popup">
                                                <img src="{{ getAvatar('assets/images/user/profile/'. $user->image) }}" alt="@lang('image')" class="rounded-circle border" style="width: 34px; height: 34px; object-fit: cover;">
                                            </a>
                                            <span class="fw-medium small">{{ $user->fullname }}</span>
                                        </div>
                                    </td>
                                    <td><a href="{{ route('admin.users.detail', $user->id) }}" class="text-decoration-none">{{ $user->username }}</a></td>
                                    <td class="small text-muted">{{ $user->email }}</td>
                                    <td class="text-center"><span class="badge text-bg-light border">{{ $user->orders->count() }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.users.detail', $user->id) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="@lang('Details')">
                                            <i class="las la-desktop"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td class="text-muted text-center py-4" colspan="5">@lang('Customer Not Found')</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-lg-12">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title fw-semibold mb-0">
                        <i class="bi bi-bag-check me-2 text-success"></i>@lang('Latest Orders')
                    </h3>
                    <a href="{{ route('admin.order.index') }}" class="btn btn-sm btn-outline-success ms-auto">@lang('View All')</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>@lang('Customer')</th>
                                    <th>@lang('Order Id')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Shipping')</th>
                                    <th class="text-end">@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recent_orders as $order)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <a href="{{ getAvatar('assets/images/user/profile/'. $order->user->image) }}" class="image-popup">
                                                <img src="{{ getAvatar('assets/images/user/profile/'. $order->user->image) }}" alt="image" class="rounded-circle border" style="width: 34px; height: 34px; object-fit: cover;">
                                            </a>
                                            <span class="fw-medium small">{{ $order->user->fullname }}</span>
                                        </div>
                                    </td>
                                    <td><span class="badge text-bg-secondary">{{ $order->order_number }}</span></td>
                                    <td class="fw-semibold">{{ $order->amount }}</td>
                                    <td class="small text-muted">{{ $order->shipping_charge }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.order.details', $order->id) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="@lang('Details')">
                                            <i class="las la-desktop"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-muted text-center py-4">@lang('No Order Yet')</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 5: Login Analytics Charts --}}
    <div class="row g-3">
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header">
                    <h3 class="card-title fw-semibold mb-0">@lang('Login By Browser')</h3>
                </div>
                <div class="card-body">
                    <canvas id="userBrowserChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header">
                    <h3 class="card-title fw-semibold mb-0">@lang('Login By OS')</h3>
                </div>
                <div class="card-body">
                    <canvas id="userOsChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header">
                    <h3 class="card-title fw-semibold mb-0">@lang('Login By Country')</h3>
                </div>
                <div class="card-body">
                    <canvas id="userCountryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('assets/admin/js/vendor/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/vendor/chart.js.2.8.0.js') }}"></script>
    <script>
        "use strict";
        (function($){
            $('.image-popup').magnificPopup({
                type: 'image'
            });
        })(jQuery);

        var options = {
            series: [{
                name: 'Total Sale',
                data: @json($report['deposit_month_amount']->flatten())
            }],
            colors: ['#0d6efd'],
            chart: {
                type: 'bar',
                height: 360,
                fontFamily: 'Plus Jakarta Sans, sans-serif',
                toolbar: { show: false }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '48%',
                    borderRadius: 6,
                    endingShape: 'rounded'
                },
            },
            dataLabels: { enabled: false },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: @json($report['months']->flatten()),
            },
            yaxis: {
                title: {
                    text: "{{ $general->cur_sym }}",
                    style: { color: '#64748b' }
                }
            },
            grid: {
                borderColor: '#e2e8f0',
                strokeDashArray: 4,
                xaxis: { lines: { show: false } },
                yaxis: { lines: { show: true } },
            },
            fill: { opacity: 1 },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "{{ $general->cur_sym }}" + val + " ";
                    }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#apex-bar-chart"), options);
        chart.render();

        var palette = [
            '#0d6efd', '#198754', '#ffc107', '#dc3545', '#0dcaf0', '#6610f2',
            '#fd7e14', '#20c997', '#6f42c1', '#d63384', '#45aaf2', '#2ed573',
            '#ff7675', '#6c5ce7', '#ffa62b', '#05dfd7', '#1e90ff', '#eccc68'
        ];

        function buildDoughnut(canvasId, labels, data) {
            var ctx = document.getElementById(canvasId);
            if (!ctx) return;
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: palette,
                        borderWidth: 0
                    }]
                },
                options: {
                    aspectRatio: 1,
                    responsive: true,
                    maintainAspectRatio: true,
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                }
            });
        }

        buildDoughnut('userBrowserChart', @json($chart['user_browser_counter']->keys()), {{ $chart['user_browser_counter']->flatten() }});
        buildDoughnut('userOsChart', @json($chart['user_os_counter']->keys()), {{ $chart['user_os_counter']->flatten() }});
        buildDoughnut('userCountryChart', @json($chart['user_country_counter']->keys()), {{ $chart['user_country_counter']->flatten() }});
    </script>
@endpush
