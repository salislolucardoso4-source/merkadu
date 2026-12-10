<!--begin::Sidebar-->
<aside class="app-sidebar mediru-sidebar-orange shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <img src="{{ asset('assets/images/logoIcon/logo.png') }}?v={{ @filemtime(base_path('../assets/images/logoIcon/logo.png')) }}"
                 alt="{{ $general->sitename }}"
                 class="brand-image">
        </a>
    </div>
    <!--end::Sidebar Brand-->

    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ menuActive('admin.dashboard') }}">
                        <i class="nav-icon las la-home"></i>
                        <p>@lang('Dashboard')</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.header-sliders.index') }}" class="nav-link {{ menuActive('admin.header-sliders.*') }}">
                        <i class="nav-icon las la-images"></i>
                        <p>@lang('Header Sliders')</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.chat.index') }}" class="nav-link {{ menuActive('admin.chat.*') }}">
                        <i class="nav-icon las la-comments"></i>
                        <p>
                            @lang('Customer Chat')
                            @if(!empty($unread_chat_count) && $unread_chat_count > 0)
                                <span class="nav-badge badge text-bg-danger">{{ $unread_chat_count }}</span>
                            @endif
                        </p>
                    </a>
                </li>

                {{-- Customers --}}
                @php $customersActive = menuActive('admin.users*'); @endphp
                <li class="nav-item {{ $customersActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $customersActive }}">
                        <i class="nav-icon las la-users"></i>
                        <p>
                            @lang('Customers')
                            @if($banned_users_count > 0 || $email_unverified_users_count > 0 || $sms_unverified_users_count > 0)
                                <span class="nav-badge badge text-bg-warning me-3">!</span>
                            @endif
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.users.all') }}" class="nav-link {{ menuActive('admin.users.all') }}">
                                <i class="nav-icon las la-user-friends"></i>
                                <p>@lang('All Customer')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users.active') }}" class="nav-link {{ menuActive('admin.users.active') }}">
                                <i class="nav-icon las la-user-check"></i>
                                <p>@lang('Active Customers')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users.banned') }}" class="nav-link {{ menuActive('admin.users.banned') }}">
                                <i class="nav-icon las la-user-times"></i>
                                <p>
                                    @lang('Banned Customers')
                                    @if($banned_users_count)
                                        <span class="nav-badge badge text-bg-danger">{{ $banned_users_count }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users.emailUnverified') }}" class="nav-link {{ menuActive('admin.users.emailUnverified') }}">
                                <i class="nav-icon las la-user-alt-slash"></i>
                                <p>
                                    @lang('Email Unverified')
                                    @if($email_unverified_users_count)
                                        <span class="nav-badge badge text-bg-warning">{{ $email_unverified_users_count }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users.smsUnverified') }}" class="nav-link {{ menuActive('admin.users.smsUnverified') }}">
                                <i class="nav-icon las la-user-alt-slash"></i>
                                <p>
                                    @lang('SMS Unverified')
                                    @if($sms_unverified_users_count)
                                        <span class="nav-badge badge text-bg-warning">{{ $sms_unverified_users_count }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users.login.history') }}" class="nav-link {{ menuActive('admin.users.login.history') }}">
                                <i class="nav-icon las la-history"></i>
                                <p>@lang('Login History')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users.email.all') }}" class="nav-link {{ menuActive('admin.users.email.all') }}">
                                <i class="nav-icon las la-envelope"></i>
                                <p>@lang('Send Email')</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Product --}}
                @php $productActive = menuActive(['admin.product*', 'admin.category.*', 'admin.subcategory.*', 'admin.attributes*', 'admin.brand.*']); @endphp
                <li class="nav-item {{ $productActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $productActive }}">
                        <i class="nav-icon la la-product-hunt"></i>
                        <p>
                            @lang('Product')
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.category.all') }}" class="nav-link {{ menuActive('admin.category.*') }}">
                                <i class="nav-icon las la-align-left"></i>
                                <p>@lang('Categories')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.brand.all') }}" class="nav-link {{ menuActive('admin.brand.*') }}">
                                <i class="nav-icon la la-tags"></i>
                                <p>@lang('Brands')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.attributes') }}" class="nav-link {{ menuActive('admin.attributes*') }}">
                                <i class="nav-icon la la-palette"></i>
                                <p>@lang('Attribute Types')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.all') }}" class="nav-link {{ menuActive('admin.products.*') }}">
                                <i class="nav-icon las la-tshirt"></i>
                                <p>@lang('Products')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.product.reviews') }}" class="nav-link {{ menuActive('admin.product.review*') }}">
                                <i class="nav-icon las la-star"></i>
                                <p>@lang('Product Reviews')</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Promotion --}}
                @php $promoActive = menuActive(['admin.coupon*', 'admin.offer.*', 'admin.subscriber.*']); @endphp
                <li class="nav-item {{ $promoActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $promoActive }}">
                        <i class="nav-icon la la-bullhorn"></i>
                        <p>
                            @lang('Promotion')
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.coupon.index') }}" class="nav-link {{ menuActive('admin.coupon*') }}">
                                <i class="nav-icon lab la-contao"></i>
                                <p>@lang('Coupons')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.offer.index') }}" class="nav-link {{ menuActive('admin.offer*') }}">
                                <i class="nav-icon la la-fire-alt"></i>
                                <p>@lang('Offers')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.subscriber.index') }}" class="nav-link {{ menuActive('admin.subscriber.index') }}">
                                <i class="nav-icon la la-thumbs-up"></i>
                                <p>@lang('Subscribers')</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Payments --}}
                @php $paymentsActive = menuActive(['admin.deposit.pending', 'admin.deposit.approved', 'admin.deposit.successful', 'admin.deposit.rejected', 'admin.deposit.list*', 'admin.deposit.search']); @endphp
                <li class="nav-item {{ $paymentsActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $paymentsActive }}">
                        <i class="nav-icon las la-credit-card"></i>
                        <p>
                            @lang('Payments')
                            @if(0 < $pending_deposits_count)
                                <span class="nav-badge badge text-bg-danger me-3">{{ $pending_deposits_count }}</span>
                            @endif
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.deposit.list') }}" class="nav-link {{ menuActive('admin.deposit.list') }}">
                                <i class="nav-icon las la-list-ul"></i>
                                <p>@lang('All Payments')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.deposit.pending') }}" class="nav-link {{ menuActive('admin.deposit.pending') }}">
                                <i class="nav-icon las la-pause-circle"></i>
                                <p>
                                    @lang('Pending Payments')
                                    @if($pending_deposits_count)
                                        <span class="nav-badge badge text-bg-danger">{{ $pending_deposits_count }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.deposit.approved') }}" class="nav-link {{ menuActive('admin.deposit.approved') }}">
                                <i class="nav-icon las la-check-circle"></i>
                                <p>@lang('Approved Payments')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.deposit.successful') }}" class="nav-link {{ menuActive('admin.deposit.successful') }}">
                                <i class="nav-icon las la-check-double"></i>
                                <p>@lang('Successful Payments')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.deposit.rejected') }}" class="nav-link {{ menuActive('admin.deposit.rejected') }}">
                                <i class="nav-icon las la-times-circle"></i>
                                <p>@lang('Rejected Payments')</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Orders --}}
                @php $ordersActive = menuActive('admin.order*'); @endphp
                <li class="nav-item {{ $ordersActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $ordersActive }}">
                        <i class="nav-icon las la-money-bill"></i>
                        <p>
                            @lang('Orders')
                            @if($pending_orders_count > 0 || $processing_orders_count || $dispatched_orders_count > 0)
                                <span class="nav-badge badge text-bg-primary me-3">
                                    {{ $pending_orders_count + $processing_orders_count + $dispatched_orders_count }}
                                </span>
                            @endif
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.order.index') }}" class="nav-link {{ menuActive('admin.order.index') }}">
                                <i class="nav-icon las la-list-ol"></i>
                                <p>@lang('All Orders')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.order.to_deliver') }}" class="nav-link {{ menuActive('admin.order.to_deliver') }}">
                                <i class="nav-icon las la-pause-circle"></i>
                                <p>
                                    @lang('Pending Orders')
                                    @if($pending_orders_count > 0)
                                        <span class="nav-badge badge text-bg-warning">{{ $pending_orders_count }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.order.on_processing') }}" class="nav-link {{ menuActive('admin.order.on_processing') }}">
                                <i class="nav-icon las la-spinner"></i>
                                <p>
                                    @lang('Processing Orders')
                                    @if($processing_orders_count > 0)
                                        <span class="nav-badge badge text-bg-info">{{ $processing_orders_count }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.order.dispatched') }}" class="nav-link {{ menuActive('admin.order.dispatched') }}">
                                <i class="nav-icon las la-shopping-basket"></i>
                                <p>
                                    @lang('Dispatched Orders')
                                    @if($dispatched_orders_count > 0)
                                        <span class="nav-badge badge text-bg-primary">{{ $dispatched_orders_count }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.order.delivered') }}" class="nav-link {{ menuActive('admin.order.delivered') }}">
                                <i class="nav-icon las la-check-circle"></i>
                                <p>@lang('Delivered Orders')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.order.canceled') }}" class="nav-link {{ menuActive('admin.order.canceled') }}">
                                <i class="nav-icon las la-times-circle"></i>
                                <p>@lang('Canceled Orders')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.order.cod') }}" class="nav-link {{ menuActive('admin.order.cod') }}">
                                <i class="nav-icon las la-hand-holding-usd"></i>
                                <p><abbr data-bs-toggle="tooltip" title="@lang('Cash On Delivery')">{{ @$deposit->gateway->name ?? trans('COD') }}</abbr> @lang('Orders')</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Support Ticket --}}
                @php $ticketActive = menuActive('admin.ticket*'); @endphp
                <li class="nav-item {{ $ticketActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $ticketActive }}">
                        <i class="nav-icon la la-ticket"></i>
                        <p>
                            @lang('Support Ticket')
                            @if(0 < $pending_ticket_count)
                                <span class="nav-badge badge text-bg-danger me-3">{{ $pending_ticket_count }}</span>
                            @endif
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.ticket') }}" class="nav-link {{ menuActive('admin.ticket') }}">
                                <i class="nav-icon las la-list"></i>
                                <p>@lang('All Ticket')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.ticket.pending') }}" class="nav-link {{ menuActive('admin.ticket.pending') }}">
                                <i class="nav-icon las la-pause-circle"></i>
                                <p>
                                    @lang('Pending Ticket')
                                    @if($pending_ticket_count)
                                        <span class="nav-badge badge text-bg-danger">{{ $pending_ticket_count }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.ticket.closed') }}" class="nav-link {{ menuActive('admin.ticket.closed') }}">
                                <i class="nav-icon las la-times-circle"></i>
                                <p>@lang('Closed Ticket')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.ticket.answered') }}" class="nav-link {{ menuActive('admin.ticket.answered') }}">
                                <i class="nav-icon las la-reply"></i>
                                <p>@lang('Answered Ticket')</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Report --}}
                @php $reportActive = menuActive('admin.report*'); @endphp
                <li class="nav-item {{ $reportActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $reportActive }}">
                        <i class="nav-icon la la-list"></i>
                        <p>
                            @lang('Report')
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.report.transaction') }}" class="nav-link {{ menuActive(['admin.report.transaction*']) }}">
                                <i class="nav-icon las la-money-check"></i>
                                <p>@lang('Transaction Log')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.report.order') }}" class="nav-link {{ menuActive('admin.report.order*') }}">
                                <i class="nav-icon las la-cart-arrow-down"></i>
                                <p>@lang('Order Log')</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header">@lang('Store Front')</li>

                @php
                    $sectionsActive = menuActive('admin.frontend.sections*');
                    $lastSegment = collect(request()->segments())->last();
                @endphp
                <li class="nav-item {{ $sectionsActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $sectionsActive }}">
                        <i class="nav-icon la la-html5"></i>
                        <p>
                            @lang('Manage Contents')
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @foreach(getPageSections(true) as $k => $secs)
                            @if($secs['builder'])
                                <li class="nav-item">
                                    <a href="{{ route('admin.frontend.sections', $k) }}" class="nav-link @if($lastSegment == $k) active @endif">
                                        <i class="nav-icon las la-dot-circle"></i>
                                        <p>{{ $secs['name'] }}</p>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.seo') }}" class="nav-link {{ menuActive('admin.seo') }}">
                        <i class="nav-icon las la-globe"></i>
                        <p>@lang('SEO')</p>
                    </a>
                </li>

                <li class="nav-header">@lang('System')</li>

                @php $gatewayActive = menuActive(['admin.deposit.manual.*', 'admin.deposit.gateway.*']); @endphp
                <li class="nav-item {{ $gatewayActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $gatewayActive }}">
                        <i class="nav-icon la la-paypal"></i>
                        <p>
                            @lang('Gateways')
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.deposit.gateway.index') }}" class="nav-link {{ menuActive('admin.deposit.gateway.*') }}">
                                <i class="nav-icon lab la-amazon-pay"></i>
                                <p>@lang('Automatic Gateways')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.deposit.manual.index') }}" class="nav-link {{ menuActive('admin.deposit.manual.*') }}">
                                <i class="nav-icon las la-money-bill"></i>
                                <p>@lang('Manual Gateways')</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.shipping-methods.all') }}" class="nav-link {{ menuActive('admin.shipping-methods*') }}">
                        <i class="nav-icon fas fa-shipping-fast"></i>
                        <p>@lang('Shipping Methods')</p>
                    </a>
                </li>

                @php $settingsActive = menuActive(['admin.setting*', 'admin.language*', 'admin.plugin*']); @endphp
                <li class="nav-item {{ $settingsActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $settingsActive }}">
                        <i class="nav-icon la la-tools"></i>
                        <p>
                            @lang('Settings')
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.setting.index') }}" class="nav-link {{ menuActive('admin.setting.index') }}">
                                <i class="nav-icon las la-life-ring"></i>
                                <p>@lang('General')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.setting.logo-icon') }}" class="nav-link {{ menuActive('admin.setting.logo-icon') }}">
                                <i class="nav-icon las la-images"></i>
                                <p>@lang('Logos & Favicon')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.language-manage') }}" class="nav-link {{ menuActive(['admin.language-manage', 'admin.language-key']) }}">
                                <i class="nav-icon las la-language"></i>
                                <p>@lang('Language')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.plugin.index') }}" class="nav-link {{ menuActive('admin.plugin.index') }}">
                                <i class="nav-icon las la-cogs"></i>
                                <p>@lang('Plugins')</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header">@lang('Notification')</li>

                @php $emailActive = menuActive(['admin.email_template*', 'admin.email-template*']); @endphp
                <li class="nav-item {{ $emailActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $emailActive }}">
                        <i class="nav-icon la la-envelope-o"></i>
                        <p>
                            @lang('Email')
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.email_template.global') }}" class="nav-link {{ menuActive('admin.email_template.global') }}">
                                <i class="nav-icon las la-envelope-open-text"></i>
                                <p>@lang('Global Template')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.email-template.index') }}" class="nav-link {{ menuActive(['admin.email-template.index', 'admin.email-template.edit']) }}">
                                <i class="nav-icon las la-envelope-open"></i>
                                <p>@lang('Email Templates')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.email-template.setting') }}" class="nav-link {{ menuActive('admin.email-template.setting') }}">
                                <i class="nav-icon las la-at"></i>
                                <p>@lang('Email Configure')</p>
                            </a>
                        </li>
                    </ul>
                </li>

                @php $smsActive = menuActive('admin.sms-template*'); @endphp
                <li class="nav-item {{ $smsActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $smsActive }}">
                        <i class="nav-icon la la-mobile"></i>
                        <p>
                            @lang('SMS')
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.sms-template.global') }}" class="nav-link {{ menuActive('admin.sms-template.global') }}">
                                <i class="nav-icon las la-database"></i>
                                <p>@lang('API Setting')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.sms-template.index') }}" class="nav-link {{ menuActive(['admin.sms-template.index', 'admin.sms-template.edit']) }}">
                                <i class="nav-icon las la-sms"></i>
                                <p>@lang('SMS Templates')</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header">@lang('Others')</li>

                <li class="nav-item">
                    <a href="{{ route('clear-cache') }}" class="nav-link {{ menuActive('clear-cache') }}">
                        <i class="nav-icon las la-history"></i>
                        <p>@lang('Clear Cache')</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->
