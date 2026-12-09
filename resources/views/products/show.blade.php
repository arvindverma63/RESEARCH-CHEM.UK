@extends('layouts.app')

@php
    // Per-product SEO title and meta description. Values saved in the admin
    // (seo_title / meta_description) still take precedence; these apply when those
    // fields are empty. Copy uses only facts published on the site: strength, format,
    // the published purity specification, and a COA only where /coa lists one.
    $productSeo = [
        'retatrutide-pen-kit' => [
            'title' => 'Retatrutide 40mg Research Pen Kit UK | Research-Chem.uk',
            'desc' => 'Retatrutide (LY3437943) 40mg research kit with a published HPLC Certificate of Analysis. Filled vial plus listed accessories. Laboratory research use only.',
            'alt_names' => ['LY3437943'],
            'img_alt' => 'Retatrutide 40mg research pen kit, open box showing the vial, injector pen, needles and alcohol wipes',
        ],
        'wolverine-pen-kit' => [
            'title' => 'Wolverine 20mg Research Pen Kit UK – BPC-157 + TB-500',
            'desc' => 'Wolverine 20mg research kit: BPC-157 10mg + TB-500 10mg blend with component COAs. Filled vial plus listed accessories. Laboratory research use only.',
            'alt_names' => ['Wolverine blend pen kit', 'BPC-157 + TB-500 pen kit'],
            // Blend components for schema. TB-500 has no CAS listed: 77591-33-4 is registered to
            // full-length thymosin β4, not the TB-500 fragment.
            'components' => ['BPC-157 10mg (CAS 137525-51-0)', 'TB-500 10mg'],
        ],
        'glow-ghk-cu-pen-kit' => [
            'title' => 'GLOW 70mg Research Pen Kit UK – GHK-Cu + BPC-157 + TB-500',
            'desc' => 'GLOW 70mg research kit: GHK-Cu 50mg + BPC-157 10mg + TB-500 10mg in two filled vials, with component COAs. Laboratory research use only.',
            'alt_names' => ['GLOW blend pen kit', 'GHK-Cu + BPC-157 + TB-500 pen kit'],
            'img_alt' => 'GLOW GHK-CU 70mg research pen kit, open box showing two filled vials, two injector pens, needles and alcohol wipes',
            // Blend components for schema. GHK-Cu CAS from PubChem (the supplier COA prints a wrong CAS).
            // TB-500 has no CAS listed: 77591-33-4 is registered to full-length thymosin β4.
            'components' => ['GHK-Cu 50mg (CAS 89030-95-5)', 'BPC-157 10mg (CAS 137525-51-0)', 'TB-500 10mg'],
        ],
        'ipamorelin-pen-kit' => [
            'title' => 'Ipamorelin 10mg Research Pen Kit UK | Research-Chem.uk',
            'desc' => 'Ipamorelin 10mg research pen kit: 3ml peptide pen with 5 × 32G 4mm micro needles. Supplied COA reports 98.6% HPLC purity. Laboratory research use only.',
            'alt_names' => ['Ipamorelin pen kit', 'Ipamorelin peptide pen'],
            'img_alt' => 'Ipamorelin 10mg research pen kit, open box showing the 3ml peptide pen and five 32G micro needles',
        ],
        'tesamorelin-pen-kit' => [
            'title' => 'Tesamorelin 10mg Research Pen Kit UK | Research-Chem.uk',
            'desc' => 'Tesamorelin 10mg research pen kit: a 3ml peptide pen with 5 × 32G 4mm micro needles, from Research Chem UK. UK dispatch. Laboratory research use only.',
            'alt_names' => ['Tesamorelin pen kit', 'Tesamorelin peptide pen'],
            'img_alt' => 'Tesamorelin 10mg research pen kit, open box showing the 3ml peptide pen and five 32G micro needles',
        ],
        'pt-141-pen-kit' => [
            'title' => 'PT-141 10mg Research Pen Kit UK | Research-Chem.uk',
            'desc' => 'PT-141 (bremelanotide) 10mg research pen kit: a 3ml peptide pen with 5 × 32G 4mm micro needles, from Research Chem UK. Laboratory research use only.',
            'alt_names' => ['Bremelanotide pen kit', 'PT-141 peptide pen'],
            'img_alt' => 'PT-141 10mg research pen kit, open box showing the 3ml peptide pen and five 32G micro needles',
        ],
        'ghk-cu-pen-kit' => [
            'title' => 'GHK-CU 50mg Research Pen Kit UK | Research-Chem.uk',
            'desc' => 'GHK-CU research pen kit: one 3ml pen listed as GHK-CU 50mg + BPC-157 10mg + TB-500 10mg, with 5 × 32G 4mm micro needles. Laboratory research use only.',
            'alt_names' => ['GHK-Cu pen kit', 'GHK-Cu peptide pen'],
            'img_alt' => 'GHK-CU 50mg research pen kit, open box showing the 3ml peptide pen and five 32G micro needles',
            // Ingredients as printed on the packaging; no CAS numbers, as no product documentation supplies them.
            'components' => ['GHK-CU 50mg (listed on packaging)', 'BPC-157 10mg (listed on packaging)', 'TB-500 10mg (listed on packaging)'],
        ],
        'cjc-1295-dac-pen-kit' => [
            'title' => 'CJC-1295 DAC 5mg Research Pen Kit UK | Research-Chem.uk',
            'desc' => 'CJC-1295 + DAC 5mg research pen kit: a 3ml peptide pen with 5 × 32G 4mm micro needles, from Research Chem UK. UK dispatch. Laboratory research use only.',
            'alt_names' => ['CJC-1295 DAC pen kit', 'CJC-1295 with DAC peptide pen'],
            'img_alt' => 'CJC-1295 + DAC 5mg research pen kit, open box showing the 3ml peptide pen and five 32G micro needles',
        ],
        'nad-pen-kit' => [
            'title' => 'NAD+ 500mg Research Pen Kit UK | Research-Chem.uk',
            'desc' => 'NAD+ 500mg research pen kit: a 3ml pen with 5 × 32G 4mm micro needles. Supplied COA reports 99.6% HPLC purity. Laboratory research use only.',
            'alt_names' => ['NAD pen kit', 'NAD+ coenzyme pen'],
            'img_alt' => 'NAD+ 500mg research pen kit, open box showing the 3ml pen and five 32G micro needles',
        ],
        'tirzepatide-pen-kit' => [
            'title' => 'Tirzepatide 40mg Research Pen Kit UK | Research-Chem.uk',
            'desc' => 'Tirzepatide 40mg research pen kit: a 3ml peptide pen with 5 × 32G 4mm micro needles. Supplied COA reports 98.6% HPLC purity. Laboratory research use only.',
            'alt_names' => ['Tirzepatide pen kit', 'Tirzepatide peptide pen'],
            'img_alt' => 'Tirzepatide 40mg research pen kit, open box showing the 3ml peptide pen and five 32G micro needles',
        ],
        'mot-c-pen-kit' => [
            'title' => 'MOT-C (MOTS-c) 40mg Research Pen Kit UK | Research-Chem.uk',
            'desc' => 'MOT-C 40mg research pen kit: a 3ml peptide pen with 5 × 32G 4mm micro needles, from Research Chem UK. UK dispatch. Laboratory research use only.',
            'alt_names' => ['MOTS-c pen kit', 'MOT-C peptide pen'],
            'img_alt' => 'MOT-C 40mg research pen kit, open box showing the 3ml peptide pen and five 32G micro needles',
        ],
        'bpc-157' => [

            // Price is read from the product record so the title cannot drift from the live price.
            'title' => 'Buy BPC-157 UK – 10mg Lyophilised Vial, Batch COA',
            'desc' => 'BPC-157 10mg research peptide in the UK. Lyophilised vial with a batch-specific HPLC Certificate of Analysis. Laboratory research use only.',
            'h1' => 'BPC-157 10mg',
            'alt_names' => ['BPC 157', 'BPC157', 'Body Protection Compound 157'],
            'img_alt' => 'BPC-157 10mg lyophilised research peptide vial – Research-Chem.uk',


        ],
        'mots-c-uk-mitochondrial-derived-research-peptide-hplc-verified-batch-coa' => [
            'title' => 'Buy MOTS-c 40mg Research Peptide Vial UK | Research-Chem.uk',
            'desc' => 'MOTS-c 40mg mitochondrial-derived peptide in a 3ml lyophilised research vial, specified at ≥98% HPLC purity. Strictly in-vitro use. Ships next working day.',
        ],
        'tesamorelin-10mg-uk-growth-hormone-releasing-factor-research-peptide' => [
            'title' => 'Buy Tesamorelin 10mg Research Peptide UK | Research-Chem.uk',
            'desc' => 'Tesamorelin 10mg, a synthetic GHRH analogue peptide supplied as a white lyophilised powder at ≥98% HPLC purity. In-vitro research only. UK dispatch.',
        ],
        'pt-141-uk-bremelanotide-research-peptide' => [
            'title' => 'PT-141 Bremelanotide 10mg Peptide Vial UK | Research-Chem.uk',
            'desc' => 'PT-141 (bremelanotide) 10mg, a synthetic α-MSH analogue peptide in a lyophilised vial, specified at ≥98% HPLC purity. In-vitro use only. Ships next working day.',
        ],
        'tb-500' => [
            'title' => 'Buy TB-500 10mg Research Peptide Vial UK | Research-Chem.uk',
            'desc' => 'TB-500 10mg, a synthetic thymosin β-4 analogue in a lyophilised vial at ≥98% HPLC purity, with batch COA. In-vitro research only. Ships next working day.',
        ],
        'wolverine' => [
            'title' => 'Wolverine BPC-157 + TB-500 20mg Blend UK | Research-Chem.uk',
            'desc' => 'Wolverine 20mg lyophilised blend of BPC-157 and TB-500, each component ≥98% HPLC purity, with batch COAs. In-vitro research only. Ships next working day.',
            'alt_names' => ['Wolverine blend', 'BPC-157 + TB-500 blend'],
            // Blend components for schema. TB-500 has no CAS listed: 77591-33-4 is registered to
            // full-length thymosin β4, not the TB-500 fragment.
            'components' => ['BPC-157 10mg (CAS 137525-51-0)', 'TB-500 10mg'],
        ],
        'retatrutide' => [
            'title' => 'Buy Retatrutide 40mg Research Peptide UK | Research-Chem.uk',
            'desc' => 'Retatrutide 40mg GIP, GLP-1 and glucagon receptor agonist peptide, lyophilised at ≥98% HPLC purity with batch COA. In-vitro research only. UK dispatch.',
        ],
        'ipamorelin' => [
            'title' => 'Buy Ipamorelin 10mg Research Peptide UK | Research-Chem.uk',
            'desc' => 'Ipamorelin 10mg selective GHSR-1a pentapeptide in a lyophilised vial at ≥98.5% HPLC purity, with batch COA. In-vitro research only. Ships next working day.',
        ],
        'cjc-1295-dac' => [
            'title' => 'Buy CJC-1295 with DAC 5mg Peptide Vial UK | Research-Chem.uk',
            'desc' => 'CJC-1295 with DAC 5mg, a modified GHRH analogue in a lyophilised vial at ≥98% HPLC purity, with batch COA. In-vitro use only. Ships next working day.',
        ],
        'ghk-cu' => [
            'title' => 'Buy GHK-CU 50mg Copper Peptide Vial UK | Research-Chem.uk',
            'desc' => 'GHK-CU 50mg copper tripeptide complex, a blue lyophilised powder at ≥98% HPLC purity with batch COA. For in-vitro research only. UK dispatch next working day.',
        ],
        'glow-ghk-cu' => [
            'title' => 'GLOW GHK-CU 70mg Copper Peptide Vial UK | Research-Chem.uk',
            'desc' => 'GLOW GHK-CU 70mg high-concentration copper peptide vial at ≥99% HPLC purity, with batch COA for the GHK-Cu component. In-vitro research only. UK dispatch.',
        ],
        'nad' => [
            'title' => 'NAD+ 500mg Lyophilised Research Vial UK | Research-Chem.uk',
            'desc' => 'NAD+ 500mg oxidised coenzyme in a 10ml lyophilised research vial at ≥99% HPLC purity, with batch COA. For in-vitro laboratory use only. Ships next working day.',
        ],
        'bacteriostatic-water' => [
            'title' => 'Buy Bacteriostatic Water 10ml Vial UK | Research-Chem.uk',
            'desc' => 'Bacteriostatic water 10ml with 0.9% benzyl alcohol, sterile-filtered at 0.22 µm, for reconstituting lyophilised research peptides. Batch COA. UK dispatch.',
        ],
        'tirzepatide' => [
            'title' => 'Buy Tirzepatide 10mg Research Peptide UK | Research-Chem.uk',
            'desc' => 'Tirzepatide 10mg dual GIP and GLP-1 receptor agonist peptide, lyophilised at ≥98% HPLC purity with batch COA. In-vitro research only. Ships next working day.',
        ],
        'epithalon' => [
            'title' => 'Buy Epithalon 10mg Research Peptide UK | Research-Chem.uk',
            'desc' => 'Epithalon 10mg synthetic tetrapeptide (Ala-Glu-Asp-Gly), lyophilised at ≥98.5% HPLC purity, with batch COA. In-vitro research only. Ships next working day.',
        ],
        'ss-31' => [
            'title' => 'Buy SS-31 10mg Research Peptide Vial UK | Research-Chem.uk',
            'desc' => 'SS-31 10mg Szeto-Schiller mitochondria-targeted tetrapeptide, lyophilised at ≥98% HPLC purity with batch COA. In-vitro use only. Ships next working day.',
        ],
        'mk-677-ibutamoren' => [
            'title' => 'MK-677 Ibutamoren 25mg/ml 60ml Liquid UK | Research-Chem.uk',
            'desc' => 'MK-677 (ibutamoren) 25mg/ml in a 60ml calibrated dropper bottle, propylene glycol carrier, ≥99% HPLC purity with batch COA. In-vitro use only. UK dispatch.',
        ],
        'rad-140-testolone' => [
            'title' => 'RAD-140 Testolone 10mg/ml 60ml Liquid UK | Research-Chem.uk',
            'desc' => 'RAD-140 (testolone) 10mg/ml research solution in a 60ml dropper bottle with food-grade propylene glycol, ≥99% HPLC purity and batch COA. In-vitro use only.',
        ],
        'yk-11-myostine' => [
            'title' => 'YK-11 Myostine 10mg/ml 60ml Liquid UK | Research-Chem.uk',
            'desc' => 'YK-11 (myostine) 10mg/ml solution in a 60ml calibrated dropper bottle at ≥98.5% HPLC purity, with batch COA. For in-vitro research only. Ships next working day.',
        ],
        'lgd-4033-ligandrol' => [
            'title' => 'LGD-4033 Ligandrol 10mg/ml 60ml Liquid UK | Research-Chem.uk',
            'desc' => 'LGD-4033 (ligandrol) 10mg/ml, a 60ml research solution in propylene glycol at ≥99% HPLC purity, with batch COA. In-vitro research only. Ships next working day.',
        ],
        'mk-2866-ostarine' => [
            'title' => 'MK-2866 Ostarine 20mg/ml 60ml Liquid UK | Research-Chem.uk',
            'desc' => 'MK-2866 (ostarine) 20mg/ml in a 60ml dropper bottle with food-grade propylene glycol carrier, ≥99% HPLC purity and batch COA. In-vitro research only.',
        ],
        'gw-501516-cardarine' => [
            'title' => 'GW-501516 Cardarine 10mg/ml Liquid UK | Research-Chem.uk',
            'desc' => 'GW-501516 (cardarine) 10mg/ml PPARδ agonist research solution in a 60ml bottle at ≥98.5% HPLC purity, with batch COA. In-vitro use only. Ships next working day.',
        ],
    ];
    $seo = $productSeo[$id] ?? null;
    $pageTitle = !empty($product['seo_title']) ? $product['seo_title'] : ($seo['title'] ?? (($product['name'] ?? 'Product') . ' – Research-Chem.uk'));
    $metaDesc = !empty($product['meta_description']) ? $product['meta_description'] : ($seo['desc'] ?? ('Buy ' . ($product['name'] ?? 'Compound') . ' — laboratory-grade research compound. Certificate of Analysis included. UK shipped next working day.'));
    $metaKeywords = !empty($product['meta_keywords']) ? $product['meta_keywords'] : null;
    $productImage = $product['image'] ?? $product['img'] ?? ("/airo-assets/images/pages/" . ($product['category'] ?? 'peptides') . "/{$id}");
    $absoluteImage = str_starts_with($productImage, 'http') ? $productImage : asset($productImage);
    // Visible heading / schema name. Falls back to the product name for every product without an override.
    $displayName = $seo['h1'] ?? ($product['name'] ?? '');
    // Stock flag set from the admin (products.in_stock). Absent in the JSON fallback, where the
    // previous behaviour (in stock) is kept.
    $isInStock = (bool) ($product['in_stock'] ?? true);
@endphp

@section('title', $pageTitle)
@section('meta_description', $metaDesc)
@if(!empty($metaKeywords))
@section('meta_keywords', $metaKeywords)
@endif
@section('og_title', $pageTitle)
@section('og_description', $metaDesc)
@section('og_image', $absoluteImage)
@section('og_type', 'product')

@section('json_ld')
@if(!empty($product['schema_markup']))
    @if(str_contains($product['schema_markup'], '<script'))
{!! $product['schema_markup'] !!}
    @else
<script type="application/ld+json">
{!! $product['schema_markup'] !!}
</script>
    @endif
@else
@php
    // Built as an array and encoded with @json below. Interpolating values with
    // {{ }} inside a JSON-LD block runs htmlspecialchars(), which escapes for
    // HTML, not for JSON. Measured against the previous markup: & ' " and
    // </script> stayed valid JSON but reached consumers corrupted (&amp;,
    // &#039;, &quot;), while a backslash or a newline in any value produced
    // invalid JSON and voided the whole block. json_encode() escapes correctly
    // for JSON; JSON_HEX_TAG additionally prevents a </script> breakout.
    $productSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Product',


                'name' => $displayName,


                'description' => $metaDesc,
                'url' => url()->current(),
                'image' => $absoluteImage,
                'sku' => $id,
                'brand' => [
                    '@type' => 'Brand',
                    'name' => 'Research-Chem.uk',
                ],
                'offers' => [
                    '@type' => 'Offer',
                    'priceCurrency' => 'GBP',
                    'price' => number_format(\App\Services\SaleService::price((int) ($product['price_pence'] ?? 0)) / 100, 2, '.', ''),

                    'availability' => $isInStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',


                    'itemCondition' => 'https://schema.org/NewCondition',
                    'url' => url()->current(),
                    'seller' => [
                        '@id' => url('/') . '/#organization',
                    ],
                    // From shipping_policy.json and the cart's rule (resources/js/app.js): UK only,
                    // £6.50, free when the order is £50 or more — applied here to a single unit.
                    // Dispatch next working day; delivery typically 1–3 working days.
                    'shippingDetails' => [
                        '@type' => 'OfferShippingDetails',
                        'shippingRate' => [
                            '@type' => 'MonetaryAmount',
                            'value' => ($product['price_pence'] ?? 0) >= 5000 ? '0.00' : '6.50',
                            'currency' => 'GBP',
                        ],
                        'shippingDestination' => [
                            '@type' => 'DefinedRegion',
                            'addressCountry' => 'GB',
                        ],
                        'deliveryTime' => [
                            '@type' => 'ShippingDeliveryTime',
                            'handlingTime' => ['@type' => 'QuantitativeValue', 'minValue' => 1, 'maxValue' => 1, 'unitCode' => 'DAY'],
                            'transitTime' => ['@type' => 'QuantitativeValue', 'minValue' => 1, 'maxValue' => 3, 'unitCode' => 'DAY'],
                        ],
                    ],
                    // refund_policy.json: all sales final, no returns once dispatched.
                    'hasMerchantReturnPolicy' => [
                        '@type' => 'MerchantReturnPolicy',
                        'applicableCountry' => 'GB',
                        'returnPolicyCategory' => 'https://schema.org/MerchantReturnNotPermitted',
                    ],
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => 'Home',
                        'item' => url('/'),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => $product['category_label'] ?? 'Catalog',
                        'item' => url($product['category_url'] ?? '/'),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => $product['name'] ?? '',
                        'item' => url()->current(),
                    ],
                ],
            ],

            // Defines the node the Offer's seller references, so the reference resolves on this
            // page. Same @id and facts as the homepage OnlineStore node.
            [
                '@type' => 'OnlineStore',
                '@id' => url('/') . '/#organization',
                'name' => 'Research-Chem.uk',
                'url' => url('/'),
                'logo' => asset('icons/icon-512.png'),
                'email' => 'info@research-chem.uk',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => '4 Grove Avenue, Llanfoist',
                    'addressLocality' => 'Abergavenny',
                    'postalCode' => 'NP7 9NB',
                    'addressCountry' => 'GB',
                ],
            ],
        ],
    ];
    if (!empty($seo['alt_names'])) {
        $productSchema['@graph'][0]['alternateName'] = $seo['alt_names'];
    }
    // Specification values already shown on the page, taken from the product record.
    // CAS is only published when it is a real CAS registry number (e.g. 137525-51-0);
    // blends store descriptive text such as "Blend — see CoA" in this field.
    $casValue = trim((string) ($product['cas'] ?? ''));
    $schemaProps = array_filter([
        'CAS number' => preg_match('/^\d{2,7}-\d{2}-\d$/', $casValue) ? $casValue : null,
        'Purity specification' => $product['purity'] ?? null,
        'Quantity' => $product['dose'] ?? null,
    ]);
    $schemaPropList = array_map(
        fn ($name, $value) => ['@type' => 'PropertyValue', 'name' => $name, 'value' => $value],
        array_keys($schemaProps),
        array_values($schemaProps)
    );
    foreach ($seo['components'] ?? [] as $component) {
        $schemaPropList[] = ['@type' => 'PropertyValue', 'name' => 'Component', 'value' => $component];
    }
    if ($schemaPropList) {
        $productSchema['@graph'][0]['additionalProperty'] = $schemaPropList;
    }


@endphp
<script type="application/ld+json">
@json($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT)
</script>
@endif
@endsection

@section('content')
@if(!empty($product['is_draft']))
<div class="bg-amber-400 text-slate-900 border-b border-amber-500 px-4 py-2.5 text-xs font-semibold shadow-xs sticky top-0 z-40">
    <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono uppercase bg-slate-900 text-amber-300 font-extrabold tracking-wider">
                Draft Preview
            </span>
            <span>This compound is currently saved as a <strong>Draft</strong> and is hidden from public customers. Only administrators can view this page.</span>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            @if(!empty($product['id']))
                <a href="{{ route('admin.products.edit', $product['id']) }}" class="inline-flex items-center gap-1 px-3 py-1 bg-slate-900 hover:bg-slate-800 text-white rounded text-[11px] font-bold font-heading transition-colors">
                    <i data-lucide="edit" class="w-3 h-3"></i>
                    <span>Edit in Admin &rarr;</span>
                </a>
            @endif
        </div>
    </div>
</div>
@endif

<!-- Breadcrumbs -->
<div class="border-b border-slate-200 bg-[#f0f7ff]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs sm:text-sm text-slate-600 font-sans">
            <a href="{{ route('home') }}" class="hover:text-blue-700 transition-colors">Home</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ $product['category_url'] ?? route('peptides') }}" class="hover:text-blue-700 transition-colors">
                {{ $product['category_label'] ?? 'Compounds' }}
            </a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="text-slate-900 font-medium truncate">{{ $product['name'] }}</span>
        </nav>
    </div>
</div>

<!-- Main Product Layout -->
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16"
     x-data="{
        quantity: 1,
        loading: false,
        added: false,
        selectedTierQty: '{{ !empty($product['tiers']) ? ($product['tiers'][0]['qty'] ?? '') : '' }}',
        pricePence: {{ $product['price_pence'] ?? 0 }},
        handleAddToCart() {
            if (this.loading) return;
            this.loading = true;
            const tierSuffix = this.selectedTierQty ? ' (' + this.selectedTierQty + ')' : '';

            setTimeout(() => {
                $store.cart.addToCart({
                    id: '{{ $id }}' + (this.selectedTierQty ? '-' + this.selectedTierQty.replace(/[^a-zA-Z0-9]/g, '') : ''),
                    name: '{{ addslashes($product['name']) }}' + tierSuffix,
                    price: this.pricePence,
                    currency: 'gbp',
                    quantity: this.quantity,
                    image: '{{ $productImage }}',
                    category: '{{ $product['category'] ?? '' }}'
                });
                this.loading = false;
                this.added = true;
                setTimeout(() => this.added = false, 2500);
            }, 300);
        }
     }">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16">

        <!-- ── LEFT: Product Image Gallery ── -->
        <div class="flex flex-col gap-4">
            <div class="relative w-full aspect-square overflow-hidden border border-slate-200 rounded-2xl bg-[#f0f7ff] p-8 flex items-center justify-center shadow-xs">


                <img src="{{ $productImage }}" alt="{{ $seo['img_alt'] ?? $product['name'] }}"


                     width="600"
                     height="600"
                     class="w-full h-full object-contain"
                     fetchpriority="high"
                     decoding="async"
                     onerror="this.onerror=null; this.src='/assets/images/photorealistic-single-glass-research-via-ATRm5m.png';">

                <!-- Research Use Badge -->
                <span class="absolute top-4 left-4 text-xs font-mono font-bold px-3 py-1 text-white rounded-sm"
                      style="background-color: #0052a3;">
                    RESEARCH USE ONLY
                </span>

                @if(!empty($product['dose']) || !empty($product['volume']))
                    <span class="absolute top-4 right-4 text-xs font-mono font-bold px-3 py-1 text-slate-800 bg-white/95 border border-slate-200 rounded-sm">
                        {{ $product['dose'] ?? $product['volume'] }}
                    </span>
                @endif
            </div>
        </div>

        <!-- ── RIGHT: Product Purchase & Specs ── -->
        <div class="flex flex-col gap-6">
            <div>
                <span class="text-xs font-mono font-bold text-blue-700 uppercase tracking-widest block mb-1">
                    {{ $product['category_label'] ?? 'Research Compound' }}
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-2" style="font-family: var(--font-heading);">
                    {{ $displayName }}
                </h1>
                @if(!empty($seo['alt_names']))
                    <p class="text-sm text-slate-600 mb-1">{{ implode(' / ', $seo['alt_names']) }}</p>
                @endif
                <p class="text-sm text-slate-500 font-mono">
                    {{ $product['subtitle'] ?? ($product['dose'] ?? '') }}
                    @if(!empty($product['cas'])) &middot; CAS: {{ $product['cas'] }} @endif
                </p>
            </div>

            <!-- Price -->
            <div class="flex items-baseline gap-4 pb-4 border-b border-slate-200">
                @if($salePercent)
                <span class="flex flex-col">
                    <span class="flex items-baseline gap-2.5">
                        <span class="text-4xl font-black text-red-700" style="font-family: var(--font-heading);"
                              x-text="selectedTierQty ? $store.cart.formatPrice($store.cart.salePrice(pricePence)) : '{{ \App\Services\SaleService::priceLabel($product['price']) }}'">
                            {{ \App\Services\SaleService::priceLabel($product['price']) }}
                        </span>
                        <s class="text-lg font-semibold text-slate-400"
                           x-text="selectedTierQty ? $store.cart.formatPrice(pricePence) : '{{ $product['price'] }}'">{{ $product['price'] }}</s>
                    </span>
                    <span class="sale-pill" style="align-self: flex-start; margin-top: 4px;">{{ $saleFrontend['name'] ?? 'Sale' }} &middot; {{ $salePercent }}% off</span>
                </span>
                @else
                <span class="text-4xl font-black text-blue-900" style="font-family: var(--font-heading);"
                      x-text="selectedTierQty ? '£' + (pricePence / 100).toFixed(pricePence % 100 ? 2 : 0) : '{{ $product['price'] }}'">
                    {{ $product['price'] }}
                </span>
                @endif
                @if($isInStock)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    In Stock &middot; Ready for UK Dispatch
                </span>
                @else
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    Currently Out of Stock
                </span>
                @endif
            </div>

            <!-- Kit Contents (for pen kits) -->
            @if(!empty($product['contents']))
                <div class="p-4 rounded-xl border border-blue-200 bg-[#f0f7ff] text-xs">
                    <span class="block text-xs font-bold text-blue-900 uppercase tracking-wider mb-2.5">
                        Kit Contents Included
                    </span>
                    <div class="flex flex-col gap-2">
                        @foreach($product['contents'] as $contentItem)
                            <div class="flex items-center gap-2 text-slate-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0"></span>
                                <span class="font-medium">{{ preg_replace('/needles/i', 'Pins', $contentItem) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Select Quantity Tier (for pen kits) -->
            @if(!empty($product['tiers']))
                <div class="flex flex-col gap-2">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Select Quantity &amp; Bundle Pricing
                    </span>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach($product['tiers'] as $tier)
                            @php
                                $tierClean = preg_replace('/[^0-9.]/', '', $tier['price']);
                                $tierPence = (int)round(((float)$tierClean) * 100);
                            @endphp
                            <button type="button"
                                    @click="selectedTierQty = '{{ $tier['qty'] }}'; pricePence = {{ $tierPence }};"
                                    :class="selectedTierQty === '{{ $tier['qty'] }}' ? 'border-blue-700 bg-blue-50 text-blue-900 ring-2 ring-blue-700/20' : 'border-slate-200 bg-white hover:border-blue-300 text-slate-700'"
                                    class="p-2.5 rounded-lg border text-left transition-all">
                                <div class="font-bold text-sm text-slate-900">
                                    @if($salePercent)
                                        <span class="text-red-700">{{ \App\Services\SaleService::priceLabel($tier['price']) }}</span>
                                        <s class="text-xs font-medium text-slate-400">{{ $tier['price'] }}</s>
                                    @else
                                        {{ $tier['price'] }}
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500 font-medium">{{ $tier['qty'] }} @if(!empty($tier['each'])) &middot; {{ $tier['each'] }} @endif</div>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Chemical Details Quick Overview -->
            @if(!empty($product['molecularFormula']) || !empty($product['purity']))
                <div class="grid grid-cols-2 gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                    @if(!empty($product['purity']))
                        <div>
                            {{-- Values written as "≥…" are minimum specifications, not test results. --}}
                            <span class="text-slate-500 font-medium block">{{ str_starts_with(trim($product['purity']), '≥') ? 'Purity specification:' : 'Purity:' }}</span>
                            <span class="font-bold text-slate-900 font-mono">{{ $product['purity'] }}</span>
                        </div>
                    @endif
                    {{-- Only a real chemical formula is shown under "Formula": one with subscript digits
                         (C₆₂H₉₈N₁₆O₂₂) or written purely as element symbols and digits (C17H14F3N3O2).
                         Descriptors such as "GLP-1 · GIP · Glucagon" or "BPC-157 · TB-500" — which the
                         data or an admin "formula" value can supply — are skipped. --}}
                    @if(!empty($product['molecularFormula']) && preg_match('/[\x{2080}-\x{2089}]|^(?:[A-Z][a-z]?\d*)+$/u', trim($product['molecularFormula'])))
                        <div>
                            <span class="text-slate-500 font-medium block">Formula:</span>
                            <span class="font-bold text-slate-900 font-mono">{{ $product['molecularFormula'] }}</span>
                        </div>
                    @endif
                    @if(!empty($product['molecularWeight']))
                        <div>
                            <span class="text-slate-500 font-medium block">Molecular Weight:</span>
                            <span class="font-bold text-slate-900 font-mono">{{ $product['molecularWeight'] }}</span>
                        </div>
                    @endif
                    @if(!empty($product['appearance']))
                        <div>
                            <span class="text-slate-500 font-medium block">Form:</span>
                            <span class="font-bold text-slate-900">{{ $product['appearance'] }}</span>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Quantity & Add to Cart -->
            <div class="flex flex-col gap-3 pt-2">
                <div class="flex items-center gap-3">
                    <!-- Quantity Selector -->
                    <div class="flex items-center border border-slate-300 rounded-md overflow-hidden bg-white shadow-xs">
                        <button type="button" @click="quantity = Math.max(1, quantity - 1)"
                                class="w-12 h-12 flex items-center justify-center text-lg font-bold text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors cursor-pointer select-none"
                                aria-label="Decrease quantity">
                            &minus;
                        </button>
                        <span class="w-12 text-center text-sm font-bold text-slate-900 font-mono" x-text="quantity">1</span>
                        <button type="button" @click="quantity = quantity + 1"
                                class="w-12 h-12 flex items-center justify-center text-lg font-bold text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors cursor-pointer select-none"
                                aria-label="Increase quantity">
                            &plus;
                        </button>
                    </div>

                    <!-- Add to Cart Button -->
                    <button type="button"
                            @click="handleAddToCart()"
                            :disabled="loading"
                            :class="added ? 'bg-emerald-600 border-emerald-600' : 'bg-[#0052a3] border-[#0052a3] hover:bg-[#003d7a] hover:border-[#003d7a]'"
                            class="flex-1 flex items-center justify-center gap-2.5 h-12 px-6 rounded-md text-sm font-bold text-white transition-all duration-200 shadow-sm hover:shadow-md cursor-pointer select-none disabled:opacity-80 disabled:cursor-not-allowed border-[1.5px]"
                            style="font-family: var(--font-heading);">
                        <span x-show="loading" x-cloak class="flex flex-row items-center justify-center gap-2 text-white">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span class="text-white">Adding to Cart...</span>
                        </span>
                        <span x-show="!loading && !added" class="flex flex-row items-center justify-center gap-2 text-white">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span class="text-white">Add to Cart</span>
                        </span>
                        <span x-show="!loading && added" x-cloak class="flex flex-row items-center justify-center gap-2 text-white">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-white">Added to Cart!</span>
                        </span>
                    </button>
                </div>

                <!-- View Cart nudge -->
                <div x-show="added" x-cloak class="flex items-center justify-between px-3.5 py-2 bg-emerald-50 border border-emerald-200 rounded-md text-xs font-semibold text-emerald-800 transition-all">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        Compound added to research order
                    </span>
                    <a href="{{ route('cart') }}" class="font-bold text-emerald-900 hover:text-emerald-700 underline flex items-center gap-1">
                        Go to Cart &rarr;
                    </a>
                </div>
            </div>

            <!-- Trust Badges -->
            <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-200">
                <div class="flex items-start gap-2.5 p-3 rounded-lg border border-slate-200 bg-[#f0f7ff]">
                    <i data-lucide="shield-check" class="w-4 h-4 text-blue-700 shrink-0 mt-0.5"></i>
                    <div>
                        <p class="text-xs font-bold text-blue-900">Certificate of Analysis</p>
                        <p class="text-[11px] text-slate-500">Batch HPLC documentation</p>
                    </div>
                </div>
                <div class="flex items-start gap-2.5 p-3 rounded-lg border border-slate-200 bg-[#f0f7ff]">
                    <i data-lucide="truck" class="w-4 h-4 text-blue-700 shrink-0 mt-0.5"></i>
                    <div>
                        <p class="text-xs font-bold text-blue-900">UK Dispatch</p>
                        <p class="text-[11px] text-slate-500">Shipped next working day</p>
                    </div>
                </div>
                <div class="flex items-start gap-2.5 p-3 rounded-lg border border-slate-200 bg-[#f0f7ff]">
                    <i data-lucide="file-text" class="w-4 h-4 text-blue-700 shrink-0 mt-0.5"></i>
                    <div>
                        <p class="text-xs font-bold text-blue-900">Research Grade</p>
                        <p class="text-[11px] text-slate-500">&ge;98% minimum purity specification</p>
                    </div>
                </div>
                <div class="flex items-start gap-2.5 p-3 rounded-lg border border-slate-200 bg-[#f0f7ff]">
                    <i data-lucide="package" class="w-4 h-4 text-blue-700 shrink-0 mt-0.5"></i>
                    <div>
                        <p class="text-xs font-bold text-blue-900">Discreet Packaging</p>
                        <p class="text-[11px] text-slate-500">Plain, secure, tamper-evident</p>
                    </div>
                </div>
            </div>

            <!-- Research Disclaimer Box -->
            <div class="flex items-start gap-3 p-4 rounded-xl border border-amber-200 bg-amber-50 text-xs text-amber-900">
                <i data-lucide="flask-conical" class="w-4 h-4 shrink-0 mt-0.5 text-amber-700"></i>
                <p class="leading-relaxed">
                    <strong class="font-bold text-amber-950">Laboratory Research Use Only:</strong>
                    This compound is sold exclusively for qualified in-vitro scientific and laboratory investigation. Strictly not intended for human or veterinary administration.
                </p>
            </div>
        </div>
    </div>

    <!-- ── BOTTOM: Extended Scientific Literature & Product Detail ── -->
    @if($hasCustomDetail)
        @include("products.details.{$id}")
    @else
        @include("products.partials.dynamic-detail", ['product' => $product])
    @endif
</div>
@endsection
