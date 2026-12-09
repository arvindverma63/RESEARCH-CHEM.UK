@extends('layouts.app')

@section('title', 'Contact Research-Chem.uk – Orders, COAs & Support (UK)')
@section('meta_description', 'Get in touch with Research-Chem.uk for inquiries regarding research compounds, batch documentation, or laboratory orders.')

@section('json_ld')
@php
    // ContactPage + BreadcrumbList, with the organisation's ContactPoint. Values match the details shown on this page
    // and the OnlineStore node on the homepage / About page (same @id).
    $contactSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'ContactPage',
                '@id' => route('contact') . '#webpage',
                'url' => route('contact'),
                'name' => 'Contact Research-Chem.uk',
                'isPartOf' => ['@id' => url('/') . '/#website'],
                'about' => ['@id' => url('/') . '/#organization'],
                'mainEntity' => ['@id' => url('/') . '/#organization'],
                'breadcrumb' => ['@id' => route('contact') . '#breadcrumb'],
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => route('contact') . '#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contact', 'item' => route('contact')],
                ],
            ],
            [
                '@type' => 'OnlineStore',
                '@id' => url('/') . '/#organization',
                'name' => 'Research-Chem.uk',
                'url' => url('/'),
                'email' => 'info@research-chem.uk',
                'telephone' => '+447500769344',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => '4 Grove Avenue, Llanfoist',
                    'addressLocality' => 'Abergavenny',
                    'postalCode' => 'NP7 9NB',
                    'addressCountry' => 'GB',
                ],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'contactType' => 'customer service',
                    'email' => 'info@research-chem.uk',
                    'telephone' => '+447500769344',
                    'areaServed' => 'GB',
                    'availableLanguage' => 'English',
                    'hoursAvailable' => [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                        'opens' => '09:00',
                        'closes' => '17:00',
                    ],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">
@json($contactSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT)
</script>
@endsection

@section('content')
<!-- Header Banner -->
<div class="bg-slate-50 border-b border-slate-200 py-10 lg:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-500 mb-4 font-sans">
            <a href="{{ route('home') }}" class="hover:text-blue-700 transition-colors">Home</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-slate-800 font-medium">Contact</span>
        </nav>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-3" style="font-family: var(--font-heading);">
            Contact Research-Chem.uk
        </h1>
        <p class="text-base text-slate-600 max-w-2xl leading-relaxed font-sans">
            Have questions regarding compound specifications, <a href="{{ route('coa') }}" class="text-blue-700 hover:underline">batch COAs</a>, order status or <a href="{{ route('legal.shipping-policy') }}" class="text-blue-700 hover:underline">delivery</a>? Send us a message and our team will respond within 24 business hours.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16"
     x-data="{
        sending: false,
        sent: false,
        errorMsg: '',
        captchaNum1: '{{ $captcha['num1'] ?? '?' }}',
        captchaOp: '{{ $captcha['op'] ?? '+' }}',
        captchaNum2: '{{ $captcha['num2'] ?? '?' }}',
        captchaToken: '{{ $captcha['token'] ?? '' }}',
        captchaAnswer: '',
        refreshingCaptcha: false,
        async refreshCaptcha() {
            this.refreshingCaptcha = true;
            try {
                const res = await fetch('{{ route('contact.captcha') }}', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.token) {
                    this.applyCaptcha(data);
                }
            } catch (err) {
                // Keep current challenge if request fails
            } finally {
                this.refreshingCaptcha = false;
            }
        },
        applyCaptcha(data) {
            this.captchaNum1 = data.num1;
            this.captchaOp = data.op;
            this.captchaNum2 = data.num2;
            this.captchaToken = data.token;
            this.captchaAnswer = '';
        },
        async submitForm(e) {
            this.sending = true;
            this.errorMsg = '';
            const formData = new FormData(e.target);
            try {
                const res = await fetch('{{ route('contact.submit') }}', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    this.sent = true;
                    e.target.reset();
                    this.refreshCaptcha();
                } else {
                    this.errorMsg = data.message || 'Something went wrong. Please try again.';
                    if (data.new_captcha) {
                        this.applyCaptcha(data.new_captcha);
                    } else {
                        this.refreshCaptcha();
                    }
                }
            } catch(err) {
                this.errorMsg = 'Network error. Please try again or email us directly.';
            } finally {
                this.sending = false;
            }
        }
     }">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

        <!-- ── Contact Information Column ── -->
        <div class="lg:col-span-1 space-y-6">
            <div class="p-6 rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white mb-4" style="background-color: #0052a3;">
                    <i data-lucide="map-pin" class="w-5 h-5"></i>
                </div>
                <h2 class="text-base font-bold text-slate-900 mb-2" style="font-family: var(--font-heading);">
                    Business Address
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed font-sans">
                    4 Grove Avenue, Llanfoist<br>
                    Abergavenny, NP7 9NB<br>
                    United Kingdom
                </p>
            </div>

            <div class="p-6 rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white mb-4" style="background-color: #0052a3;">
                    <i data-lucide="mail" class="w-5 h-5"></i>
                </div>
                <h2 class="text-base font-bold text-slate-900 mb-2" style="font-family: var(--font-heading);">
                    Direct Email
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed font-sans mb-2">
                    For orders, batch documentation and technical inquiries:
                </p>
                <a href="mailto:info@research-chem.uk" class="text-sm font-bold text-blue-700 hover:underline">
                    info@research-chem.uk
                </a>
            </div>

            <div class="p-6 rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white mb-4" style="background-color: #0052a3;">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                </div>
                <h2 class="text-base font-bold text-slate-900 mb-2" style="font-family: var(--font-heading);">
                    Telephone
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed font-sans mb-2">
                    Available during operating hours for order and dispatch queries:
                </p>
                <a href="tel:+447500769344" class="text-sm font-bold text-blue-700 hover:underline">
                    +44 7500 769344
                </a>
            </div>

            <div class="p-6 rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white mb-4" style="background-color: #0052a3;">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
                <h2 class="text-base font-bold text-slate-900 mb-2" style="font-family: var(--font-heading);">
                    Operating Hours
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed font-sans">
                    Monday &ndash; Friday: 09:00 &ndash; 17:00 (UK time)<br>
                    Weekends &amp; UK Holidays: Closed
                </p>
            </div>

            <div class="p-6 rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white mb-4" style="background-color: #0052a3;">
                    <i data-lucide="share-2" class="w-5 h-5"></i>
                </div>
                <h2 class="text-base font-bold text-slate-900 mb-2" style="font-family: var(--font-heading);">
                    Connect With Us
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed font-sans mb-4">
                    Follow Research-Chem.uk for batch updates and product announcements:
                </p>
                <ul class="space-y-3">
                    <li>
                        <a href="https://www.instagram.com/researchchem.uk/"
                           target="_blank" rel="noopener noreferrer me"
                           aria-label="Follow Research-Chem.uk on Instagram"
                           class="flex items-center gap-3 text-sm font-bold text-blue-700 hover:underline">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                                <path d="M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.41.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.42.36 1.06.41 2.23.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41-.56-.22-.96-.48-1.38-.9-.42-.42-.68-.82-.9-1.38-.16-.42-.36-1.06-.41-2.23-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.16 1.06-.36 2.23-.41 1.27-.06 1.65-.07 4.85-.07M12 0C8.74 0 8.33.01 7.05.07 5.78.13 4.9.33 4.14.63c-.79.3-1.46.72-2.13 1.38C1.35 2.68.93 3.35.63 4.14.33 4.9.13 5.78.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.06 1.27.26 2.15.56 2.91.3.79.72 1.46 1.38 2.13.67.66 1.34 1.08 2.13 1.38.76.3 1.64.5 2.91.56C8.33 23.99 8.74 24 12 24s3.67-.01 4.95-.07c1.27-.06 2.15-.26 2.91-.56.79-.3 1.46-.72 2.13-1.38.66-.67 1.08-1.34 1.38-2.13.3-.76.5-1.64.56-2.91.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.06-1.27-.26-2.15-.56-2.91-.3-.79-.72-1.46-1.38-2.13C21.32 1.35 20.65.93 19.86.63 19.1.33 18.22.13 16.95.07 15.67.01 15.26 0 12 0Z"/>
                                <path d="M12 5.84a6.16 6.16 0 1 0 0 12.32 6.16 6.16 0 0 0 0-12.32ZM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z"/>
                                <circle cx="18.41" cy="5.59" r="1.44"/>
                            </svg>
                            <span>@@researchchem.uk</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.facebook.com/researchchemcouk"
                           target="_blank" rel="noopener noreferrer me"
                           aria-label="Follow Research-Chem.uk on Facebook"
                           class="flex items-center gap-3 text-sm font-bold text-blue-700 hover:underline">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                                <path d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.09 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.79-4.69 4.53-4.69 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.96.93-1.96 1.89v2.25h3.33l-.53 3.49h-2.8V24C19.61 23.09 24 18.1 24 12.07Z"/>
                            </svg>
                            <span>researchchemcouk</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://x.com/researchchemuk2"
                           target="_blank" rel="noopener noreferrer me"
                           aria-label="Follow Research-Chem.uk on X (formerly Twitter)"
                           class="flex items-center gap-3 text-sm font-bold text-blue-700 hover:underline">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                                <path d="M18.9 1.15h3.68l-8.04 9.19L24 22.85h-7.41l-5.8-7.58-6.64 7.58H.46l8.6-9.83L0 1.15h7.59l5.24 6.93 6.07-6.93Zm-1.29 19.5h2.04L6.48 3.24H4.3l13.31 17.41Z"/>
                            </svg>
                            <span>@@researchchemuk2</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://t.me/researchchemukpeptide"
                           target="_blank" rel="noopener noreferrer me"
                           aria-label="Join Research-Chem.uk on Telegram"
                           class="flex items-center gap-3 text-sm font-bold text-blue-700 hover:underline">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                                <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                            </svg>
                            <span>t.me/researchchemukpeptide</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.youtube.com/@Researchchemuk"
                           target="_blank" rel="noopener noreferrer me"
                           aria-label="Watch Research-Chem.uk on YouTube"
                           class="flex items-center gap-3 text-sm font-bold text-blue-700 hover:underline">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                            <span>@@Researchchemuk</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- ── Contact Form Column ── -->
        <div class="lg:col-span-2">
            <div class="p-8 sm:p-10 rounded-2xl border border-slate-200 bg-white shadow-lg">
                <h2 class="text-2xl font-bold text-slate-900 mb-2" style="font-family: var(--font-heading);">
                    Send an Inquiry
                </h2>
                <p class="text-sm text-slate-500 mb-8 font-sans">
                    Fill in the form below and we will get back to you promptly. Many questions are already answered in our <a href="{{ route('faq') }}" class="text-blue-700 hover:underline">FAQ</a>, <a href="{{ route('legal.shipping-policy') }}" class="text-blue-700 hover:underline">Shipping Policy</a> and <a href="{{ route('legal.refund-policy') }}" class="text-blue-700 hover:underline">Refund Policy</a>.
                </p>

                {{-- Shown after a non-JavaScript submission (the controller redirects back with this message). --}}
                @if(session('success'))
                    <div class="p-5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 mb-6">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5"></i>
                        <p class="text-sm font-semibold">{{ session('success') }}</p>
                    </div>
                @endif

                <!-- Success Alert -->
                <div x-show="sent" x-cloak class="p-5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 mb-6">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5"></i>
                    <div>
                        <h3 class="font-bold text-sm">Message Sent Successfully</h3>
                        <p class="text-xs text-emerald-700 mt-1">Thank you for your enquiry. A member of our team will review your message and reply via email shortly.</p>
                    </div>
                </div>

                <!-- Error Alert -->
                <div x-show="errorMsg" x-cloak class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold mb-6 flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                    <span x-text="errorMsg"></span>
                </div>

                <form method="POST" action="{{ route('contact.submit') }}" @submit.prevent="submitForm($event)" class="space-y-6">
                    @csrf
                    <!-- Honeypot Bot Traps -->
                    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <input type="text" name="honeypot" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                Your Name
                            </label>
                            <input type="text" id="name" name="name" required
                                   class="w-full px-4 py-3 rounded-lg border border-slate-300 text-slate-900 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition-all placeholder:text-slate-400"
                                   placeholder="Dr. Alex Morgan">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                Email Address <span class="text-rose-500">*</span>
                            </label>
                            <input type="email" id="email" name="email" required
                                   class="w-full px-4 py-3 rounded-lg border border-slate-300 text-slate-900 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition-all placeholder:text-slate-400"
                                   placeholder="alex.morgan@lab.co.uk">
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Subject
                        </label>
                        <input type="text" id="subject" name="subject"
                               class="w-full px-4 py-3 rounded-lg border border-slate-300 text-slate-900 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition-all placeholder:text-slate-400"
                               placeholder="e.g. Batch COA Request / Bulk Lab Pricing">
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Message <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="message" name="message" rows="5" required
                                  class="w-full px-4 py-3 rounded-lg border border-slate-300 text-slate-900 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition-all placeholder:text-slate-400"
                                  placeholder="Please provide details of your inquiry, batch number, or requested compounds..."></textarea>
                    </div>

                    <!-- ── CAPTCHA Verification ── -->
                    @if (($captchaDriver ?? 'math') === 'turnstile' && !empty($turnstileSiteKey))
                        <div class="my-2 p-4 rounded-xl border border-slate-200 bg-slate-50/70">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                Security Verification <span class="text-rose-500">*</span>
                            </label>
                            <div class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}"></div>
                        </div>
                        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                    @elseif (($captchaDriver ?? 'math') === 'recaptcha' && !empty($recaptchaSiteKey))
                        <div class="my-2 p-4 rounded-xl border border-slate-200 bg-slate-50/70">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                Security Verification <span class="text-rose-500">*</span>
                            </label>
                            <div class="g-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}"></div>
                        </div>
                        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                    @else
                        <!-- Built-in Math Challenge -->
                        <div class="p-4 sm:p-5 rounded-xl border border-slate-200 bg-slate-50/80">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-md bg-blue-100 text-blue-700 flex items-center justify-center">
                                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                    </div>
                                    <label for="captcha_answer" class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                                        Security Verification <span class="text-rose-500">*</span>
                                    </label>
                                </div>
                                <button type="button"
                                        @click="refreshCaptcha()"
                                        :disabled="refreshingCaptcha"
                                        title="Get a new question"
                                        class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-500 hover:text-blue-700 disabled:opacity-50 transition-colors">
                                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5" :class="{'animate-spin': refreshingCaptcha}"></i>
                                    <span>New question</span>
                                </button>
                            </div>

                            <p class="text-xs text-slate-500 mb-3">
                                Please solve this simple calculation to verify you are human:
                            </p>

                            <div class="flex flex-wrap items-center gap-3">
                                <!-- Equation badge -->
                                <div class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-300 rounded-lg font-mono text-base font-extrabold text-slate-900 shadow-2xs select-none">
                                    <span class="w-7 h-7 flex items-center justify-center rounded bg-blue-50 text-blue-700 font-bold" x-text="captchaNum1">{{ $captcha['num1'] ?? '?' }}</span>
                                    <span class="text-slate-400 font-bold" x-text="captchaOp">{{ $captcha['op'] ?? '+' }}</span>
                                    <span class="w-7 h-7 flex items-center justify-center rounded bg-blue-50 text-blue-700 font-bold" x-text="captchaNum2">{{ $captcha['num2'] ?? '?' }}</span>
                                    <span class="text-slate-400 font-bold">=</span>
                                </div>

                                <!-- User answer input -->
                                <div class="w-24 sm:w-28">
                                    <input type="text"
                                           id="captcha_answer"
                                           name="captcha_answer"
                                           x-model="captchaAnswer"
                                           required
                                           inputmode="numeric"
                                           pattern="[0-9]*"
                                           autocomplete="off"
                                           placeholder="?"
                                           class="w-full text-center px-3 py-2 text-base font-bold font-mono rounded-lg border border-slate-300 bg-white text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition-all placeholder:text-slate-300">
                                </div>

                                <!-- Hidden signed token -->
                                <input type="hidden" name="captcha_token" :value="captchaToken">
                            </div>

                            @error('captcha')
                                <p class="text-rose-600 text-xs mt-2 font-medium">{{ $message }}</p>
                            @enderror

                            <div class="flex items-center gap-1.5 text-[11px] text-slate-400 mt-2.5">
                                <i data-lucide="lock" class="w-3 h-3 text-slate-400"></i>
                                <span>Automated spam protection active</span>
                            </div>
                        </div>
                    @endif

                    <div>
                        <button type="submit"
                                aria-label="Send message"
                                :aria-label="sending ? 'Sending message' : 'Send message'"
                                :disabled="sending"
                                class="inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-lg text-sm font-bold text-white bg-blue-700 hover:bg-blue-800 disabled:opacity-50 transition-all shadow-md hover:shadow-lg"
                                style="font-family: var(--font-heading);">
                            <template x-if="!sending">
                                <span class="flex items-center gap-2">
                                    <i data-lucide="send" class="w-4 h-4"></i>
                                    <span>Send Message</span>
                                </span>
                            </template>
                            <template x-if="sending">
                                <span class="flex items-center gap-2">
                                    <span class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                                    <span>Sending...</span>
                                </span>
                            </template>
                        </button>
                        <p class="text-xs text-slate-500 mt-3 font-sans">
                            We use your details only to reply to your enquiry. See our <a href="{{ route('legal.privacy-policy') }}" class="text-blue-700 hover:underline">Privacy Policy</a>.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
