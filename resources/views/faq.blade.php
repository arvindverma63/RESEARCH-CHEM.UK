@extends('layouts.app')

@section('title', 'FAQ — Frequently Asked Questions | Research-Chem.uk')
@section('meta_description', 'Answers to common questions about our research peptides and SARMs — purity, storage, shipping, ordering and payment.')

@php
    // FAQ content. Rendered server-side so the questions and answers are in the page HTML for every crawler;
    // Alpine only filters them (search box + category tabs). Answers must match the Shipping Policy,
    // Refund Policy, Terms & Conditions and the cart — update them together.
    $link = fn (string $route, string $text) => '<a href="' . route($route) . '" style="color:#0052a3;">' . e($text) . '</a>';

    $productLink = fn (string $slug, string $text) => '<a href="' . route('products.show', $slug) . '" style="color:#0052a3;">' . e($text) . '</a>';

    $faqGroups = [
        [
            // Pen kit facts (contents, prices, bundle tiers, certificates) must match the three kit pages,
            // resources/content/pages/pen_kits.json and the COA page. No usage or dosing guidance (research use only).
            'category' => 'Pen Kits',
            'items' => [
                [
                    'q' => 'What is a peptide pen kit?',
                    'a' => 'A Research-Chem.uk pen kit supplies a research peptide in a filled vial together with a micro-needle pen device, micro pins and alcohol wipes, as an alternative to buying a standard research vial on its own. Like all our products, pen kits are sold strictly for in-vitro laboratory research and are not for human or veterinary use. All kits are listed on our ' . $link('pen-kits', 'Pen Kits') . ' page.',
                ],
                [
                    'q' => 'Which peptide pen kits do you sell in the UK?',
                    'a' => 'We currently offer eleven pen kits: the ' . $productLink('retatrutide-pen-kit', 'Retatrutide 40mg Pen Kit') . ' (£150), the ' . $productLink('wolverine-pen-kit', 'Wolverine 20mg Pen Kit') . ' with BPC-157 10mg + TB-500 10mg (£95), the ' . $productLink('glow-ghk-cu-pen-kit', 'GLOW GHK-CU 70mg Pen Kit') . ' with GHK-Cu 50mg + BPC-157 10mg + TB-500 10mg (£100), the ' . $productLink('ipamorelin-pen-kit', 'Ipamorelin 10mg Pen Kit') . ' (£59.50), the ' . $productLink('tesamorelin-pen-kit', 'Tesamorelin 10mg Pen Kit') . ' (£79.50), the ' . $productLink('pt-141-pen-kit', 'PT-141 10mg Pen Kit') . ' (£59.50), the ' . $productLink('ghk-cu-pen-kit', 'GHK-CU 50mg Pen Kit') . ' (£59.50), whose packaging lists GHK-CU 50mg + BPC-157 10mg + TB-500 10mg,, the ' . $productLink('cjc-1295-dac-pen-kit', 'CJC-1295 + DAC 5mg Pen Kit') . ' (£79.50), the ' . $productLink('nad-pen-kit', 'NAD+ 500mg Pen Kit') . ' (£59.50), the ' . $productLink('tirzepatide-pen-kit', 'Tirzepatide 40mg Pen Kit') . ' (£120) and the ' . $productLink('mot-c-pen-kit', 'MOT-C 40mg Pen Kit') . ' (£79.50). All eleven are dispatched from the UK.',
                ],
                [
                    'q' => 'What is included in each pen kit?',
                    'a' => '<strong>Retatrutide 40mg Pen Kit:</strong> one 3ml filled vial (40mg), one micro-needle pen, 12 × 4mm 32G micro pins and 12 alcohol wipe sachets.<br><strong>Wolverine 20mg Pen Kit:</strong> one 3ml filled vial (20mg blend), one micro-needle pen, 12 × 4mm 32G micro pins and 12 alcohol wipe sachets.<br><strong>GLOW GHK-CU 70mg Pen Kit:</strong> two 2.5ml filled vials (35mg each, 70mg in total), two micro-needle pens, 12 × 4mm 32G micro pins and 12 alcohol wipe sachets.<br><strong>Ipamorelin 10mg Pen Kit:</strong> one 3ml peptide pen (Ipamorelin 10mg) and 5 × 32G 4mm micro pins.<br><strong>Tesamorelin 10mg Pen Kit:</strong> one 3ml peptide pen (Tesamorelin 10mg) and 5 × 32G 4mm micro pins.<br><strong>PT-141 10mg Pen Kit:</strong> one 3ml peptide pen (PT-141 10mg) and 5 × 32G 4mm micro pins.<br><strong>GHK-CU 50mg Pen Kit:</strong> one 3ml peptide pen (packaging lists GHK-CU 50mg + BPC-157 10mg + TB-500 10mg) and 5 × 32G 4mm micro pins.<br><strong>CJC-1295 + DAC 5mg Pen Kit:</strong> one 3ml peptide pen (CJC-1295 + DAC 5mg) and 5 × 32G 4mm micro pins.<br><strong>NAD+ 500mg Pen Kit:</strong> one 3ml pen (NAD+ 500mg) and 5 × 32G 4mm micro pins.<br><strong>Tirzepatide 40mg Pen Kit:</strong> one 3ml peptide pen (Tirzepatide 40mg) and 5 × 32G 4mm micro pins.<br><strong>MOT-C 40mg Pen Kit:</strong> one 3ml peptide pen (MOT-C 40mg) and 5 × 32G 4mm micro pins.',
                ],
                [
                    'q' => 'What is the Retatrutide pen kit (Reta pen)?',
                    'a' => 'The ' . $productLink('retatrutide-pen-kit', 'Retatrutide 40mg Pen Kit') . ', often searched for as the "Reta pen", contains 40mg of retatrutide (LY3437943) in a filled vial with a pen device and accessories. Retatrutide is an investigational triple GIP, GLP-1 and glucagon receptor agonist peptide. It is not a licensed medicine and is supplied here for laboratory research only. The same compound is available as a standard ' . $productLink('retatrutide', 'Retatrutide 40mg research vial') . '.',
                ],
                [
                    'q' => 'What is the difference between the Wolverine and GLOW pen kits?',
                    'a' => 'The ' . $productLink('wolverine-pen-kit', 'Wolverine 20mg Pen Kit') . ' contains a blend of two peptides, BPC-157 10mg and TB-500 10mg, in one vial with one pen. The ' . $productLink('glow-ghk-cu-pen-kit', 'GLOW GHK-CU 70mg Pen Kit') . ' adds 50mg of the copper peptide GHK-Cu to BPC-157 10mg and TB-500 10mg, split across two 35mg vials with two pens. We are not aware of published research on either combination; the studies listed on each kit page cover the individual peptides.',
                ],
                [
                    'q' => 'What is the difference between a pen kit and a peptide vial?',
                    'a' => 'The compound is the same; a pen kit adds the pen device and accessories listed above. Each blend is also sold as a standard research vial: ' . $productLink('retatrutide', 'Retatrutide 40mg') . ' (£79.95), ' . $productLink('wolverine', 'Wolverine 20mg') . ' (£49.95) and ' . $productLink('glow-ghk-cu', 'GLOW GHK-CU 70mg') . ' (£59.95). The pen format does not change the research-only status of the product.',
                ],
                [
                    'q' => 'Do your pen kits come with a Certificate of Analysis?',
                    'a' => 'Yes. Each kit page shows the latest Certificate of Analysis for the peptides it contains: Retatrutide (HPLC purity 99.6%), and for the blends BPC-157 (batch BP20250710, 99.18%), TB-500 (99.2%) and GHK-Cu (99.6%). For the Wolverine and GLOW blends these are certificates for the individual peptides, not for the blended vial. All certificates are on our ' . $link('coa', 'COA page') . '.',
                ],
                [
                    'q' => 'Is there a discount for buying more than one pen kit?',
                    'a' => 'Yes. Pen kits have their own multi-kit prices, shown on each kit page: Retatrutide 40mg — 3 kits £420 (£140 each), 5 kits £650 (£130 each); Wolverine 20mg — 3 kits £270 (£90 each), 5 kits £400 (£80 each); GLOW GHK-CU 70mg — 3 kits £285 (£95 each), 5 kits £450 (£90 each). For larger research quantities, ' . $link('contact', 'contact us for a quote') . '.',
                ],
                [
                    'q' => 'Is delivery free on pen kits?',
                    'a' => 'Yes. Every pen kit costs more than £50, so UK delivery by Royal Mail Tracked is free. Confirmed orders are dispatched the next working day after payment is verified, in plain, unbranded packaging, and typically arrive within 1–3 working days. See our ' . $link('legal.shipping-policy', 'Shipping Policy') . '.',
                ],
                [
                    'q' => 'How should pen kits be stored?',
                    'a' => 'Keep the vials sealed and protected from light, at the temperature stated on the Certificate of Analysis (−15 °C to −25 °C for Retatrutide, TB-500 and GHK-Cu; −10 °C to −25 °C for BPC-157). The product documentation does not cover stability after opening, so researchers should follow their own validated laboratory procedures.',
                ],
            ],
        ],
        [
            'category' => 'Products & Purity',
            'items' => [
                [
                    'q' => 'What purity are your peptides?',
                    'a' => 'Our purity specification is ≥98% by HPLC (High-Performance Liquid Chromatography), unless a product page states otherwise. The result for each product is shown in its Certificate of Analysis on the product page and on our ' . $link('coa', 'COA page') . '.',
                ],
                [
                    'q' => 'How should I store my peptides?',
                    'a' => 'Keep lyophilised (freeze-dried) products sealed, dry and protected from light, at the temperature stated on the Certificate of Analysis (typically −15 °C to −25 °C). Our product documentation does not cover stability after reconstitution, so researchers should follow their own validated laboratory procedures.',
                ],
                [
                    'q' => 'What is bacteriostatic water and do I need it?',
                    'a' => 'Bacteriostatic water (BAC water) is sterile water containing about 0.9% benzyl alcohol, which prevents bacterial growth. Laboratories use it to reconstitute lyophilised peptides. We list ' . '<a href="' . route('products.show', 'bacteriostatic-water') . '" style="color:#0052a3;">bacteriostatic water</a>' . ' as a separate product.',
                ],
                [
                    'q' => 'Where can I see lab results?',
                    'a' => 'Where we hold a Certificate of Analysis for a product, it is shown on that product\'s page under <em>Certificate of Analysis</em>. You can also browse all available certificates on the ' . $link('coa', 'COA page') . '.',
                ],
                [
                    'q' => 'Are your peptides for human use?',
                    'a' => 'No. Our products are sold strictly for in-vitro laboratory research and are not approved by the MHRA or any other regulatory authority for use in humans or animals. You must be 18 or over to purchase. See ' . $link('compliance', 'About & Compliance') . '.',
                ],
                [
                    'q' => 'Who is responsible for how products are used?',
                    'a' => 'The buyer. Every order is placed under our ' . $link('legal.terms-conditions', 'Terms & Conditions') . ' and ' . $link('legal.acceptable-use', 'Acceptable Use Policy') . ', which confirm that products are for in-vitro laboratory research only, must not be used in or on humans or animals, and that the buyer is responsible for lawful handling, storage and use.',
                ],
            ],
        ],
        [
            'category' => 'Shipping',
            'items' => [
                [
                    'q' => 'Do you ship discreetly?',
                    'a' => 'Yes. All orders ship in plain, unbranded packaging with no indication of the contents.',
                ],
                [
                    'q' => 'How long does delivery take?',
                    'a' => 'Confirmed orders are dispatched by Royal Mail Tracked the next working day after payment is received and verified. Delivery typically takes 1–3 working days after dispatch. We currently ship within the UK only. See our ' . $link('legal.shipping-policy', 'Shipping Policy') . '.',
                ],
                [
                    'q' => 'Is shipping free?',
                    'a' => 'Yes, on UK orders of £50 or more. Below £50, Royal Mail Tracked delivery costs £6.50.',
                ],
                [
                    'q' => 'Do you ship internationally?',
                    'a' => 'We currently ship within the UK only. International shipping is not available at this time.',
                ],
            ],
        ],
        [
            'category' => 'Ordering & Payment',
            'items' => [
                [
                    'q' => 'What payment methods do you accept?',
                    'a' => 'The payment options available for your order are shown at checkout, including UK bank transfer. When paying by bank transfer, use the exact payment reference shown at checkout so we can match your payment and start packing your order.',
                ],
                [
                    'q' => 'Do you offer volume discounts?',
                    'a' => 'Yes, applied automatically in the cart: peptide vials 5 or more 10% off, 10 or more 20% off; liquid SARMs 3 or more 10% off, 6 or more 20% off. Pen kits have their own bundle prices on each kit page. For larger research quantities, ' . $link('contact', 'contact us for a quote') . '.',
                ],
                [
                    'q' => 'Can I return a product?',
                    'a' => 'All sales are final: we cannot accept returns, exchanges or refunds once an order has been dispatched. If your order arrives damaged or incorrect, email us within 48 hours of receipt with your order reference and photographs, and where an error or transit damage is confirmed we will arrange a replacement. See our ' . $link('legal.refund-policy', 'Refund & Returns Policy') . '.',
                ],
                [
                    'q' => 'Is my order confirmed by email?',
                    'a' => 'Yes. You will receive an order confirmation email immediately after checkout, and a dispatch notification once your order has shipped.',
                ],
            ],
        ],
        [
            'category' => 'Catalogue',
            'items' => [
                [
                    'q' => 'Can I request a peptide you don\'t stock?',
                    'a' => 'Yes. Use the ' . $link('contact', 'contact form') . ' to submit a request. Every request is reviewed, and we will let you know whether we can source it.',
                ],
                [
                    'q' => 'What is the difference between SARMs and peptides?',
                    'a' => 'Peptides are short chains of amino acids that mimic naturally occurring hormones or signalling molecules. SARMs (Selective Androgen Receptor Modulators) are synthetic compounds that selectively bind androgen receptors. Both are sold exclusively for in-vitro laboratory research use.',
                ],
            ],
        ],
    ];

    // Plain-text search index for the Alpine filter (question + answer, lower case).
    $faqIndex = [];
    foreach ($faqGroups as $g) {
        $faqIndex[$g['category']] = array_map(
            fn ($it) => mb_strtolower($it['q'] . ' ' . html_entity_decode(strip_tags($it['a']))),
            $g['items']
        );
    }
@endphp

@section('json_ld')
@php
    $faqEntities = [];
    foreach ($faqGroups as $g) {
        foreach ($g['items'] as $it) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name' => $it['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(html_entity_decode(strip_tags($it['a'])))],
            ];
        }
    }
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'FAQPage',
                '@id' => route('faq') . '#webpage',
                'url' => route('faq'),
                'name' => 'FAQ — Frequently Asked Questions | Research-Chem.uk',
                'isPartOf' => ['@id' => url('/') . '/#website'],
                'publisher' => ['@id' => url('/') . '/#organization'],
                'breadcrumb' => ['@id' => route('faq') . '#breadcrumb'],
                'mainEntity' => $faqEntities,
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => route('faq') . '#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'FAQ', 'item' => route('faq')],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">
@json($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT)
</script>
@endsection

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
            FAQ: Orders, Shipping, COAs &amp; Storage
        </h1>
        <p class="text-base sm:text-lg text-blue-100/90 leading-relaxed font-sans">
            Purity, storage, shipping and ordering.
            Still stuck? <a href="{{ route('contact') }}" class="underline hover:text-white text-blue-200">Contact us</a>.
        </p>
    </div>
</div>

{{-- FAQ Body --}}
<div class="bg-white py-14 lg:py-20" x-data="faqPage(@js($faqIndex))">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Search --}}
        <div class="relative mb-8">
            <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"></i>
            <input type="text" x-model="search" placeholder="Search questions…" aria-label="Search questions"
                   class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-lg text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent font-sans">
        </div>

        {{-- Category Tabs --}}
        <div class="flex flex-wrap gap-2 mb-10">
            @foreach(array_merge(['All'], array_column($faqGroups, 'category')) as $cat)
                <button type="button" @click="active = @js($cat)"
                        :class="active === @js($cat)
                            ? 'text-white shadow-sm'
                            : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        :style="active === @js($cat) ? 'background-color: #0052a3;' : ''"
                        class="px-4 py-1.5 rounded-full text-xs font-semibold transition-colors font-sans">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        {{-- FAQ Groups (server-rendered; Alpine hides non-matching items) --}}
        @foreach($faqGroups as $group)
            <div class="mb-10" style="scroll-margin-top: 7rem;" id="{{ \Illuminate\Support\Str::slug($group['category']) }}" x-show="groupVisible(@js($group['category']))">
                <h2 class="text-xs font-mono font-bold uppercase tracking-widest text-slate-400 mb-4 pb-2 border-b border-slate-100">
                    {{ $group['category'] }}
                </h2>
                <div class="space-y-2">
                    @foreach($group['items'] as $idx => $item)
                        <div class="faq-item border border-slate-200 rounded-lg overflow-hidden"
                             x-show="itemVisible(@js($group['category']), {{ $idx }})">
                            <details>
                                <summary class="flex items-center justify-between gap-4 px-5 py-4 cursor-pointer select-none hover:bg-slate-50 transition-colors">
                                    <span class="font-semibold text-sm text-slate-800 font-sans">{{ $item['q'] }}</span>
                                    <span class="shrink-0 text-slate-400">
                                        <svg class="faq-icon-plus w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                        <svg class="faq-icon-minus w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/></svg>
                                    </span>
                                </summary>
                                {{-- Answers are fixed text defined above (trusted HTML: links and emphasis only). --}}
                                <div class="px-5 pb-5 pt-2 text-sm text-slate-600 leading-relaxed border-t border-slate-100 font-sans">{!! $item['a'] !!}</div>
                            </details>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        {{-- No results --}}
        <div x-show="noResults()" x-cloak class="text-center py-12 text-slate-400 text-sm font-sans">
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
        <p class="text-slate-500 text-sm mb-6 font-sans">We reply within 24 business hours.</p>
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
function faqPage(index) {
    return {
        search: '',
        active: 'All',
        matches(cat, i) {
            const q = this.search.toLowerCase().trim();
            return !q || index[cat][i].includes(q);
        },
        itemVisible(cat, i) {
            return (this.active === 'All' || this.active === cat) && this.matches(cat, i);
        },
        groupVisible(cat) {
            return (this.active === 'All' || this.active === cat) && index[cat].some((_, i) => this.matches(cat, i));
        },
        noResults() {
            return !Object.keys(index).some(cat => this.groupVisible(cat));
        }
    };
}
</script>

@endsection
