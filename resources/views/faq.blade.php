@extends('layouts.app')

@section('title', 'FAQ — Frequently Asked Questions | Research-Chem.uk')
@section('meta_description', 'Answers to common questions about our research peptides and SARMs — purity, storage, shipping, ordering and payment.')

@push('head')
<style>
    .faq-item details > summary { list-style: none; }
    .faq-item details > summary::-webkit-details-marker { display: none; }
    .faq-item details[open] .faq-icon-plus  { display: none; }
    .faq-item details:not([open]) .faq-icon-minus { display: none; }
    .faq-item details[open] summary { background-color: #f8fafc; }
</style>
@endpush

@section('content')

{{-- Hero --}}
<div class="text-white py-14 lg:py-20" style="background-color: #0052a3;">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-blue-200 mb-4 font-sans">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
            <i data-lucide="chevron-right" class="w-3 h-3 text-blue-300"></i>
            <span class="text-white font-medium">FAQ</span>
        </nav>
        <span class="text-xs font-mono font-bold tracking-widest text-blue-200 uppercase mb-2 block">Help Centre</span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4" style="font-family: var(--font-heading);">
            Questions, Answered
        </h1>
        <p class="text-base sm:text-lg text-blue-100/90 leading-relaxed font-sans">
            Purity, storage, shipping and ordering.
            Still stuck? <a href="{{ route('contact') }}" class="underline hover:text-white text-blue-200">Contact us</a>.
        </p>
    </div>
</div>

{{-- FAQ Body --}}
<div class="bg-white py-14 lg:py-20" x-data="faqPage()">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Search --}}
        <div class="relative mb-8">
            <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"></i>
            <input type="text" x-model="search" placeholder="Search questions…"
                   class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent font-sans">
        </div>

        {{-- Category Tabs --}}
        <div class="flex flex-wrap gap-2 mb-10">
            <template x-for="cat in categories" :key="cat">
                <button @click="active = cat"
                        :class="active === cat
                            ? 'text-white shadow-sm'
                            : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        :style="active === cat ? 'background-color: #0052a3;' : ''"
                        class="px-4 py-1.5 rounded-full text-xs font-semibold transition-colors font-sans"
                        x-text="cat">
                </button>
            </template>
        </div>

        {{-- FAQ Groups --}}
        <template x-for="group in filteredGroups()" :key="group.category">
            <div class="mb-10">
                <h2 class="text-xs font-mono font-bold uppercase tracking-widest text-slate-400 mb-4 pb-2 border-b border-slate-100"
                    x-text="group.category"></h2>
                <div class="space-y-2">
                    <template x-for="(item, idx) in group.items" :key="idx">
                        <div class="faq-item border border-slate-200 rounded-lg overflow-hidden">
                            <details>
                                <summary class="flex items-center justify-between gap-4 px-5 py-4 cursor-pointer select-none hover:bg-slate-50 transition-colors">
                                    <span class="font-semibold text-sm text-slate-800 font-sans" x-text="item.q"></span>
                                    <span class="shrink-0 text-slate-400">
                                        <svg class="faq-icon-plus w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                        <svg class="faq-icon-minus w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/></svg>
                                    </span>
                                </summary>
                                <div class="px-5 pb-5 pt-2 text-sm text-slate-600 leading-relaxed border-t border-slate-100 font-sans" x-html="item.a"></div>
                            </details>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        {{-- No results --}}
        <div x-show="filteredGroups().length === 0" x-cloak class="text-center py-12 text-slate-400 text-sm font-sans">
            No results for "<span x-text="search" class="font-semibold text-slate-600"></span>". Try a different keyword.
        </div>

    </div>
</div>

{{-- Still need help CTA --}}
<div class="bg-slate-50 border-t border-slate-200 py-14">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4" style="background-color: #e8f0fb;">
            <i data-lucide="help-circle" class="w-6 h-6" style="color: #0052a3;"></i>
        </div>
        <h2 class="text-xl font-extrabold text-slate-800 mb-2" style="font-family: var(--font-heading);">Still need help?</h2>
        <p class="text-slate-500 text-sm mb-6 font-sans">We reply within one working day.</p>
        <a href="{{ route('contact') }}"
           class="inline-flex items-center gap-2 px-6 py-3 text-white text-sm font-bold rounded-sm transition-colors font-sans"
           style="background-color: #0052a3;"
           onmouseover="this.style.backgroundColor='#004080'"
           onmouseout="this.style.backgroundColor='#0052a3'">
            <i data-lucide="mail" class="w-4 h-4"></i>
            Contact Us
        </a>
    </div>
</div>

<script>
function faqPage() {
    const groups = [
        {
            category: 'Products & Purity',
            items: [
                {
                    q: 'What purity are your peptides?',
                    a: 'Our purity specification is above 99% by HPLC (High-Performance Liquid Chromatography). Where we have a product\'s certificate of analysis, it is on that product\'s page under <em>Lab Certificate</em>.'
                },
                {
                    q: 'How should I store my peptides?',
                    a: 'Lyophilised (freeze-dried) peptides should be stored at −20°C and are stable for up to 24 months. Once reconstituted with bacteriostatic water, store in the refrigerator at 2–8°C and use within 30 days. Avoid repeated freeze-thaw cycles.'
                },
                {
                    q: 'What is bacteriostatic water and do I need it?',
                    a: 'Bacteriostatic water (BAC water) is sterile water containing 0.9% benzyl alcohol, which prevents bacterial growth. It is used to reconstitute lyophilised peptides before use.'
                },
                {
                    q: 'Where can I see lab results?',
                    a: 'Where we have a certificate of analysis for a product, it is shown on that product\'s page under <em>Lab Certificate</em>. You can also browse all available certificates on the <a href="{{ route("coa") }}" style="color:#0052a3;">COA page</a>.'
                },
                {
                    q: 'Are your peptides for human use?',
                    a: 'No. Our peptides are sold strictly for research purposes only and are not intended for human consumption. They are not classified as food, drugs, or cosmetics. You must be 18 or over to purchase.'
                },
                {
                    q: 'Who is responsible for how products are used?',
                    a: 'The buyer. Every order is placed under our Terms of Sale and Research Use Agreement, which confirms products are for in-vitro laboratory research only, must not be used in or on humans or animals, and that the buyer is responsible for lawful handling, storage and use.'
                },
            ]
        },
        {
            category: 'Shipping',
            items: [
                {
                    q: 'Do you ship discreetly?',
                    a: 'Yes. All orders ship in plain, unmarked packaging with no indication of the contents. We do not include branded materials or receipts that reveal the nature of the order.'
                },
                {
                    q: 'How long does delivery take?',
                    a: 'Items marked <strong>In Stock</strong> are dispatched the same or next working day and typically arrive in 2–3 working days with Standard delivery, or 1 working day with Express. We currently ship within the UK only.'
                },
                {
                    q: 'Is shipping free?',
                    a: 'Yes — UK orders over £75 ship free with standard delivery. Express delivery is available at a reduced rate for qualifying orders.'
                },
                {
                    q: 'Do you ship internationally?',
                    a: 'We currently ship within the UK only. International shipping is not available at this time.'
                },
            ]
        },
        {
            category: 'Ordering & Payment',
            items: [
                {
                    q: 'What payment methods do you accept?',
                    a: 'You can pay by debit card or by UK bank transfer (Pay by Bank, approved in your banking app). Credit cards do not work for this type of product — card providers decline them. The available options for your order are shown at checkout.'
                },
                {
                    q: 'Do you offer volume discounts?',
                    a: 'Yes. Every vial is available as a single, 5-pack, or 10-pack. Packs save up to 20% on a 5-pack and up to 30% on a 10-pack. Each product page shows its pack prices. For orders of 50 vials or more, <a href="{{ route("contact") }}" style="color:#0052a3;">contact us for a quote</a>.'
                },
                {
                    q: 'Can I return a product?',
                    a: 'Due to the nature of our products, we cannot accept returns on opened items. If your order arrives damaged or incorrect, contact us within 48 hours with photographic evidence and we will arrange a replacement or refund.'
                },
                {
                    q: 'Is my order confirmed by email?',
                    a: 'Yes. You will receive an order confirmation email immediately after checkout, and a dispatch notification once your order has shipped.'
                },
            ]
        },
        {
            category: 'Catalogue',
            items: [
                {
                    q: 'Can I request a peptide you don\'t stock?',
                    a: 'Yes. Use the <a href="{{ route("contact") }}" style="color:#0052a3;">contact form</a> to submit a request. Every request is reviewed, and popular requests can typically be sourced within 2–4 weeks depending on synthesis availability.'
                },
                {
                    q: 'What is the difference between SARMs and peptides?',
                    a: 'Peptides are short chains of amino acids that mimic naturally occurring hormones or signalling molecules. SARMs (Selective Androgen Receptor Modulators) are synthetic compounds that selectively bind androgen receptors. Both are sold exclusively for in-vitro laboratory research use.'
                },
            ]
        },
    ];

    return {
        search: '',
        active: 'All',
        categories: ['All', ...groups.map(g => g.category)],

        filteredGroups() {
            const q = this.search.toLowerCase().trim();
            return groups
                .filter(g => this.active === 'All' || g.category === this.active)
                .map(g => ({
                    ...g,
                    items: g.items.filter(item =>
                        !q || item.q.toLowerCase().includes(q) || item.a.toLowerCase().includes(q)
                    )
                }))
                .filter(g => g.items.length > 0);
        }
    };
}
</script>

@endsection
