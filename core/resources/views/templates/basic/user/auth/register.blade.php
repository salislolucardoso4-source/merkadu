@extends($activeTemplate.'layouts.master')
@section('content')
@php
    $register_content = getContent('register_page.content', true);
@endphp

<section class="mediru-auth-section">
    <div class="container">
        <div class="mediru-auth-card">
            <div class="row no-gutters">
                {{-- Left Brand Showcase Panel --}}
                <div class="col-lg-5 mediru-auth-visual d-flex flex-column justify-content-center">
                    <div class="mediru-auth-visual-bg" style="background-image: url('{{ asset('assets/images/frontend/banners_top/horti_sayuran.jpg') }}');"></div>
                    <div class="mediru-auth-visual-overlay"></div>

                    <div class="mediru-auth-visual-inner text-center">
                        <div class="mediru-auth-brand-wrap">
                            <a href="{{ route('home') }}" class="mediru-auth-brand-pill">
                                <img src="{{ asset('assets/images/logoIcon/logo.png') }}?v={{ @filemtime(base_path('../assets/images/logoIcon/logo.png')) }}" alt="{{ $general->sitename }}">
                            </a>
                            <span class="mediru-auth-badge">
                                <i class="las la-seedling"></i> @lang('MEDIRU Official')
                            </span>
                        </div>

                        <h2 class="mediru-auth-heading">
                            {{ __(@$register_content->data_values->title ?: 'Join Merkadu Digital Rural') }}
                        </h2>
                        <p class="mediru-auth-subtext">
                            {{ __(str_ireplace('Visermart', $general->sitename, @$register_content->data_values->description ?: 'Shop fresh horticulture, livestock, and authentic local rural products directly from trusted producers.')) }}
                        </p>

                        <div class="mediru-auth-perks text-left">
                            <div class="mediru-perk-item">
                                <span class="mediru-perk-icon"><i class="las la-leaf"></i></span>
                                <div>
                                    <strong>@lang('Fresh & Authentic')</strong>
                                    <span>@lang('Direct from rural farmers & local artisans')</span>
                                </div>
                            </div>
                            <div class="mediru-perk-item">
                                <span class="mediru-perk-icon"><i class="las la-shipping-fast"></i></span>
                                <div>
                                    <strong>@lang('Fast & Reliable Delivery')</strong>
                                    <span>@lang('Track your orders easily anytime')</span>
                                </div>
                            </div>
                            <div class="mediru-perk-item">
                                <span class="mediru-perk-icon"><i class="las la-shield-alt"></i></span>
                                <div>
                                    <strong>@lang('Safe & Transparent')</strong>
                                    <span>@lang('Trusted local marketplace for everyone')</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Sign Up Form Panel --}}
                <div class="col-lg-7 mediru-auth-form-panel">
                    <div class="mediru-form-header">
                        <h3 class="mediru-form-title">@lang('Create An Account')</h3>
                        <p class="mediru-form-subtitle">@lang('Fill in your details below to start shopping local products.')</p>
                    </div>

                    <form action="{{ route('user.register') }}" method="POST" class="mediru-signup-form">
                        @csrf

                        <div class="row mediru-row-tight">
                            <div class="col-md-6">
                                <div class="mediru-field">
                                    <label for="firstname">@lang('First Name') <span class="text-danger">*</span></label>
                                    <div class="mediru-input-wrap">
                                        <i class="las la-user mediru-input-icon"></i>
                                        <input id="firstname" type="text" name="firstname" value="{{ old('firstname') }}" placeholder="@lang('First Name')" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mediru-field">
                                    <label for="lastname">@lang('Last Name') <span class="text-danger">*</span></label>
                                    <div class="mediru-input-wrap">
                                        <i class="las la-user mediru-input-icon"></i>
                                        <input id="lastname" type="text" name="lastname" value="{{ old('lastname') }}" placeholder="@lang('Last Name')" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mediru-field">
                                    <label for="username">@lang('Username') <span class="text-danger">*</span></label>
                                    <div class="mediru-input-wrap">
                                        <i class="las la-at mediru-input-icon"></i>
                                        <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="@lang('Enter Your Username')" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mediru-field">
                                    <label for="email">@lang('Email') <span class="text-danger">*</span></label>
                                    <div class="mediru-input-wrap">
                                        <i class="las la-envelope mediru-input-icon"></i>
                                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mediru-field">
                                    <label for="mobile">@lang('Mobile') <span class="text-danger">*</span></label>
                                    <div class="mediru-phone-group">
                                        <select name="country_code" class="mediru-country-select">
                                            <option value="670" data-country="Timor-Leste" data-code="TL" selected>+670</option>
                                        </select>
                                        <input id="mobile" type="text" name="mobile" value="{{ old('mobile') }}" placeholder="@lang('Your Phone Number')" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mediru-field">
                                    <label for="country">@lang('Country')</label>
                                    <div class="mediru-input-wrap">
                                        <i class="las la-globe mediru-input-icon"></i>
                                        <input id="country" type="text" name="country" value="Timor-Leste" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mediru-field">
                                    <label for="password">@lang('Password') <span class="text-danger">*</span></label>
                                    <div class="mediru-input-wrap">
                                        <i class="las la-lock mediru-input-icon"></i>
                                        <input id="password" type="password" name="password" placeholder="@lang('Enter Your Password')" required autocomplete="new-password">
                                        <button type="button" class="mediru-pass-toggle" data-target="#password" aria-label="Toggle Password">
                                            <i class="las la-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mediru-field">
                                    <label for="password-confirm">@lang('Confirm Password') <span class="text-danger">*</span></label>
                                    <div class="mediru-input-wrap">
                                        <i class="las la-shield-alt mediru-input-icon"></i>
                                        <input id="password-confirm" type="password" name="password_confirmation" placeholder="@lang('Confirm Password')" required autocomplete="new-password">
                                        <button type="button" class="mediru-pass-toggle" data-target="#password-confirm" aria-label="Toggle Confirm Password">
                                            <i class="las la-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @php $captcha = getCustomCaptcha('register captcha') @endphp
                        @if($captcha)
                        <div class="mediru-field mt-1">
                            <label for="captcha">@lang('Captcha') <span class="text-danger">*</span></label>
                            <div class="mediru-captcha-box">
                                <div class="mediru-input-wrap">
                                    <i class="las la-key mediru-input-icon"></i>
                                    <input id="captcha" type="text" name="captcha" autocomplete="off" placeholder="@lang('Enter The Code Below')" required>
                                </div>
                                <div class="mediru-captcha-code">
                                    {!! $captcha !!}
                                </div>
                            </div>
                        </div>
                        @endif

                        <button type="submit" id="recaptcha" class="mediru-submit-btn">
                            <span>@lang('Sign Up')</span>
                            <i class="las la-arrow-right"></i>
                        </button>

                        <div class="mediru-auth-switch">
                            <span>@lang('Already have an account?')</span>
                            <a href="{{ route('user.login') }}">@lang('Login')</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('style')
<style>
    .mediru-auth-section {
        padding: 24px 0 36px;
        background: linear-gradient(180deg, #f1f5f9 0%, #e2e8f0 100%);
    }

    .mediru-auth-card {
        max-width: 1020px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.11);
        border: 1px solid rgba(15, 23, 42, 0.06);
    }

    /* Left Brand Panel */
    .mediru-auth-visual {
        position: relative;
        padding: 34px 28px !important;
        color: #ffffff;
        overflow: hidden;
    }

    .mediru-auth-brand-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .mediru-auth-visual-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        transform: scale(1.04);
    }

    .mediru-auth-visual-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(155deg, rgba(12, 53, 93, 0.92) 0%, rgba(21, 101, 168, 0.88) 52%, rgba(22, 101, 52, 0.9) 100%);
    }

    .mediru-auth-visual-inner,
    .mediru-auth-visual-footer {
        position: relative;
        z-index: 2;
    }

    .mediru-auth-brand-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        padding: 8px 16px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16);
        margin-bottom: 0;
    }

    .mediru-auth-brand-pill img {
        height: 44px;
        width: auto;
        object-fit: contain;
    }

    .mediru-auth-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #fef08a;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 0;
    }

    .mediru-auth-heading {
        color: #ffffff !important;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 8px;
    }

    .mediru-auth-subtext {
        color: rgba(255, 255, 255, 0.85);
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 18px;
    }

    .mediru-auth-perks {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .mediru-perk-item {
        display: flex;
        align-items: center;
        gap: 11px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 12px;
        padding: 9px 12px;
    }

    .mediru-perk-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: linear-gradient(135deg, #f97316, #ea580c);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
        box-shadow: 0 5px 12px rgba(234, 88, 12, 0.35);
    }

    .mediru-perk-item strong {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.2;
    }

    .mediru-perk-item span {
        font-size: 11.5px;
        color: rgba(255, 255, 255, 0.8);
    }

    .mediru-auth-visual-footer {
        margin-top: 18px;
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.16);
        font-size: 12px;
        color: rgba(255, 255, 255, 0.72);
    }

    /* Right Form Panel */
    .mediru-auth-form-panel {
        padding: 28px 32px !important;
        background: #ffffff;
    }

    .mediru-row-tight {
        margin-left: -8px;
        margin-right: -8px;
    }

    .mediru-row-tight > [class*="col-"] {
        padding-left: 8px;
        padding-right: 8px;
    }

    .mediru-form-header {
        margin-bottom: 16px;
    }

    .mediru-form-title {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }

    .mediru-form-subtitle {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 0;
    }

    .mediru-field {
        margin-bottom: 12px;
    }

    .mediru-field label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 4px;
    }

    .mediru-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .mediru-input-icon {
        position: absolute;
        left: 12px;
        font-size: 16px;
        color: #94a3b8;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .mediru-input-wrap input {
        width: 100%;
        min-width: 0;
        height: 40px;
        padding: 8px 36px 8px 36px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        font-size: 13.5px;
        color: #0f172a;
        transition: all 0.2s ease;
        outline: none;
    }

    .mediru-input-wrap input:focus {
        background: #ffffff;
        border-color: #f97316;
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.14);
    }

    .mediru-input-wrap:focus-within .mediru-input-icon {
        color: #f97316;
    }

    .mediru-input-wrap input[readonly] {
        background: #f1f5f9;
        color: #475569;
        cursor: not-allowed;
    }

    .mediru-pass-toggle {
        position: absolute;
        right: 10px;
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 16px;
        padding: 4px;
        cursor: pointer;
        line-height: 1;
    }

    .mediru-pass-toggle:hover {
        color: #0f172a;
    }

    /* Phone + Country Code */
    .mediru-phone-group {
        display: flex;
        align-items: stretch;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        overflow: hidden;
        transition: all 0.2s ease;
        height: 40px;
        width: 100%;
    }

    .mediru-phone-group:focus-within {
        background: #ffffff;
        border-color: #f97316;
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.14);
    }

    .mediru-country-select {
        border: none !important;
        border-right: 1.5px solid #e2e8f0 !important;
        background: #f1f5f9 !important;
        color: #0f172a !important;
        font-size: 12.5px;
        font-weight: 600;
        padding: 0 6px;
        width: 86px;
        flex-shrink: 0;
        outline: none;
        cursor: pointer;
    }

    .mediru-phone-group input {
        flex: 1;
        min-width: 0;
        width: 100%;
        border: none !important;
        background: transparent !important;
        padding: 8px 10px;
        font-size: 13.5px;
        color: #0f172a;
        outline: none;
        height: 100%;
    }

    .mediru-captcha-box {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 10px;
    }

    .mediru-captcha-code {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .mediru-captcha-code .captcha {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        width: auto !important;
        min-width: 190px !important;
        max-width: 100% !important;
        height: auto !important;
        min-height: 42px !important;
        padding: 8px 16px !important;
        margin: 0 !important;
        border-radius: 10px !important;
        background: #0f172a !important;
        border: 1.5px solid #cbd5e1 !important;
        overflow: visible !important;
        letter-spacing: normal !important;
        line-height: 1.2 !important;
        font-family: 'Henny Penny', cursive !important;
    }

    .mediru-captcha-code .captcha span {
        float: none !important;
        display: inline-block !important;
        font-size: 22px !important;
        line-height: 1.1 !important;
        padding: 2px 3px !important;
        color: #fb923c !important;
        user-select: none;
    }

    @media (max-width: 575px) {
        .mediru-captcha-box {
            grid-template-columns: 1fr;
        }
        .mediru-captcha-code .captcha {
            width: 100% !important;
        }
    }

    /* Submit CTA */
    .mediru-submit-btn {
        width: 100%;
        height: 44px;
        margin-top: 6px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: #ffffff;
        font-size: 14.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(234, 88, 12, 0.3);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .mediru-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(234, 88, 12, 0.4);
    }

    .mediru-auth-switch {
        margin-top: 14px;
        text-align: center;
        font-size: 13.5px;
        color: #64748b;
    }

    .mediru-auth-switch a {
        color: #ea580c;
        font-weight: 700;
        margin-left: 4px;
        text-decoration: none;
    }

    .mediru-auth-switch a:hover {
        text-decoration: underline;
    }

    @media (max-width: 991px) {
        .mediru-auth-section {
            padding: 18px 0 28px;
        }
        .mediru-auth-visual {
            padding: 24px 20px;
        }
        .mediru-auth-form-panel {
            padding: 24px 20px;
        }
    }
</style>
@endpush

@push('script')
<script>
    'use strict';

    (function($) {
        @if($country_code)
            $('select[name=country_code] option[data-code={{ $country_code }}]').prop('selected', true);
        @endif

        function syncCountry() {
            var country = $('select[name=country_code] option:selected').data('country');
            if (country) {
                $('input[name=country]').val(country);
            }
        }
        syncCountry();

        $('select[name=country_code]').on('change', syncCountry);

        // Password visibility toggle
        $('.mediru-pass-toggle').on('click', function() {
            var $input = $($(this).data('target'));
            var $icon = $(this).find('i');
            if ($input.attr('type') === 'password') {
                $input.attr('type', 'text');
                $icon.removeClass('la-eye').addClass('la-eye-slash');
            } else {
                $input.attr('type', 'password');
                $icon.removeClass('la-eye-slash').addClass('la-eye');
            }
        });
    })(jQuery);
</script>
@endpush
