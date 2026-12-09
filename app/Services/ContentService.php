<?php

namespace App\Services;

class ContentService
{
    protected static array $cache = [];

    public static function clearCache(): void
    {
        self::$cache = [];
    }

    /**
     * Read a JSON content file.
     */
    public static function getJson(string $name): array
    {
        if (isset(self::$cache[$name])) {
            return self::$cache[$name];
        }

        $path = resource_path("content/pages/{$name}.json");
        if (!file_exists($path)) {
            return [];
        }

        $data = json_decode(file_get_contents($path), true) ?: [];
        self::$cache[$name] = $data;
        return $data;
    }

    public static function getHome(): array
    {
        return self::getJson('home');
    }

    /**
     * Check if database products table is migrated and available.
     */
    protected static function hasProductsTable(): bool
    {
        try {
            return \Illuminate\Support\Facades\Schema::hasTable('products') && \App\Models\Product::count() > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function getPeptideVials(): array
    {
        $json = self::getJson('peptide_vials');

        if (self::hasProductsTable()) {
            try {
                $dbProducts = \App\Models\Product::where('category', 'peptides')
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get();

                if ($dbProducts->isNotEmpty()) {
                    $jsonVialsBySlug = [];
                    foreach ($json['vials'] ?? [] as $jv) {
                        if (!empty($jv['slug'])) {
                            $jsonVialsBySlug[$jv['slug']] = $jv;
                        }
                    }

                    $vials = [];
                    foreach ($dbProducts as $p) {
                        $base = $jsonVialsBySlug[$p->slug] ?? [];
                        $pDetails = is_array($p->details) ? $p->details : (json_decode($p->details ?? '[]', true) ?: []);
                        $vials[] = array_merge($base, [
                            'id' => (string) $p->id,
                            'slug' => $p->slug,
                            'name' => $p->name,
                            'dose' => $p->dose ?? ($base['dose'] ?? ''),
                            'price' => $p->price,
                            'price_pence' => $p->price_pence,
                            'purity' => $p->purity ?? ($base['purity'] ?? '≥98.0% (HPLC)'),
                            'cas' => !empty($p->cas_no) ? $p->cas_no : ($base['cas'] ?? ''),
                            'desc' => $p->description ?? ($base['desc'] ?? ''),
                            'description' => $p->description ?? ($base['description'] ?? ($base['desc'] ?? '')),
                            'vialSize' => $base['vialSize'] ?? '3ml',
                            'img' => $p->image ?: ($base['img'] ?? "/assets/images/photorealistic-single-glass-research-via-ATRm5m.png"),
                            'image' => $p->image ?: ($base['img'] ?? "/assets/images/photorealistic-single-glass-research-via-ATRm5m.png"),
                            'in_stock' => (bool) $p->in_stock,
                            'featured' => (bool) $p->featured,
                            'details' => $pDetails,
                            'molecularFormula' => $pDetails['molecularFormula'] ?? ($p->formula ?? ($base['molecularFormula'] ?? '')),
                            'molecularWeight' => $pDetails['molecularWeight'] ?? ($base['molecularWeight'] ?? ''),
                            'sequence' => $pDetails['sequence'] ?? ($base['sequence'] ?? ''),
                            'appearance' => $pDetails['appearance'] ?? ($base['appearance'] ?? 'White lyophilised powder'),
                            'storage' => $pDetails['storage'] ?? ($base['storage'] ?? '−20 °C long-term; 2–8 °C short-term'),
                            'solvent' => $pDetails['solvent'] ?? ($base['solvent'] ?? 'Bacteriostatic or sterile water for injection'),
                            'chemDesc' => $pDetails['chemDesc'] ?? ($p->description ?? ($base['chemDesc'] ?? '')),
                        ]);
                    }
                    $json['vials'] = $vials;
                }
            } catch (\Throwable $e) {
                // Keep json fallback
            }
        }

        return $json;
    }

    public static function getSarms(): array
    {
        $json = self::getJson('sarms_products');

        if (self::hasProductsTable()) {
            try {
                $dbProducts = \App\Models\Product::where('category', 'sarms')
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get();

                if ($dbProducts->isNotEmpty()) {
                    $jsonBySlug = [];
                    foreach ($json['products'] ?? [] as $jp) {
                        if (!empty($jp['slug'])) {
                            $jsonBySlug[$jp['slug']] = $jp;
                        }
                    }

                    $products = [];
                    foreach ($dbProducts as $p) {
                        $base = $jsonBySlug[$p->slug] ?? [];
                        $pDetails = is_array($p->details) ? $p->details : (json_decode($p->details ?? '[]', true) ?: []);
                        $products[] = array_merge($base, [
                            'id' => (string) $p->id,
                            'slug' => $p->slug,
                            'name' => $p->name,
                            'subtitle' => $p->subtitle ?? ($base['subtitle'] ?? ''),
                            'dose' => $p->dose ?? ($base['dose'] ?? '60ml'),
                            'concentration' => $base['concentration'] ?? ($p->dose ?? '30mg/ml'),
                            'volume' => $base['volume'] ?? '60ml',
                            'price' => $p->price,
                            'price_pence' => $p->price_pence,
                            'purity' => $p->purity ?? ($base['purity'] ?? '≥99.0% (HPLC)'),
                            'cas' => !empty($p->cas_no) ? $p->cas_no : ($base['cas'] ?? ''),
                            'desc' => $p->description ?? ($base['desc'] ?? ''),
                            'description' => $p->description ?? ($base['description'] ?? ($base['desc'] ?? '')),
                            'img' => $p->image ?: ($base['img'] ?? "/assets/images/sarm-mk-677-hd.jpg"),
                            'image' => $p->image ?: ($base['img'] ?? "/assets/images/sarm-mk-677-hd.jpg"),
                            'in_stock' => (bool) $p->in_stock,
                            'featured' => (bool) $p->featured,
                            'details' => $pDetails,
                            'formula' => $p->formula ?? ($base['formula'] ?? ''),
                            'molecularFormula' => $pDetails['molecularFormula'] ?? ($p->formula ?? ($base['molecularFormula'] ?? '')),
                            'molecularWeight' => $pDetails['molecularWeight'] ?? ($base['molecularWeight'] ?? ''),
                            'sequence' => $pDetails['sequence'] ?? ($base['sequence'] ?? ''),
                            'solvent' => $pDetails['solvent'] ?? ($base['solvent'] ?? 'Propylene glycol (food grade)'),
                            'appearance' => $pDetails['appearance'] ?? ($base['appearance'] ?? 'Clear to pale yellow solution'),
                            'storage' => $pDetails['storage'] ?? ($base['storage'] ?? 'Store at 2–8 °C, protect from light'),
                            'chemDesc' => $pDetails['chemDesc'] ?? ($p->description ?? ($base['chemDesc'] ?? '')),
                        ]);
                    }
                    $json['products'] = $products;
                }
            } catch (\Throwable $e) {
                // Keep json fallback
            }
        }

        return $json;
    }

    public static function getPenKits(): array
    {
        $json = self::getJson('pen_kits');

        if (self::hasProductsTable()) {
            try {
                $dbProducts = \App\Models\Product::where('category', 'pen-kits')
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get();

                if ($dbProducts->isNotEmpty()) {
                    $jsonBySlug = [];
                    foreach ($json['PRODUCTS'] ?? [] as $jk) {
                        if (!empty($jk['slug'])) {
                            $jsonBySlug[$jk['slug']] = $jk;
                        }
                    }

                    $kits = [];
                    foreach ($dbProducts as $p) {
                        $base = $jsonBySlug[$p->slug] ?? [];
                        $pDetails = is_array($p->details) ? $p->details : (json_decode($p->details ?? '[]', true) ?: []);
                        $kits[] = array_merge($base, [
                            'id' => (string) $p->id,
                            'slug' => $p->slug,
                            'name' => $p->name,
                            'dose' => $p->dose ?? ($base['dose'] ?? ''),
                            'subtitle' => $p->subtitle ?? ($base['subtitle'] ?? ''),
                            'formula' => $p->formula ?? ($base['formula'] ?? ''),
                            'contents' => $p->contents ?: ($base['contents'] ?? []),
                            'tiers' => $p->tiers ?: ($base['tiers'] ?? []),
                            'price' => $p->price,
                            'price_pence' => $p->price_pence,
                            'purity' => $p->purity ?? ($base['purity'] ?? '≥99.0% (HPLC)'),
                            'cas' => !empty($p->cas_no) ? $p->cas_no : ($base['cas'] ?? ''),
                            'desc' => $p->description ?? ($base['desc'] ?? ''),
                            'description' => $p->description ?? ($base['description'] ?? ($base['desc'] ?? '')),
                            'img' => $p->image ?: ($base['img'] ?? "/assets/images/pen-kit-retatrutide-hd.jpg"),
                            'image' => $p->image ?: ($base['img'] ?? "/assets/images/pen-kit-retatrutide-hd.jpg"),
                            'in_stock' => (bool) $p->in_stock,
                            'featured' => (bool) $p->featured,
                            'details' => $pDetails,
                            'molecularFormula' => $pDetails['molecularFormula'] ?? ($p->formula ?? ($base['molecularFormula'] ?? '')),
                            'molecularWeight' => $pDetails['molecularWeight'] ?? ($base['molecularWeight'] ?? ''),
                            'sequence' => $pDetails['sequence'] ?? ($base['sequence'] ?? ''),
                            'solvent' => $pDetails['solvent'] ?? ($base['solvent'] ?? ''),
                            'appearance' => $pDetails['appearance'] ?? ($base['appearance'] ?? 'Lyophilised cartridge + adjustable pen delivery system'),
                            'storage' => $pDetails['storage'] ?? ($base['storage'] ?? '−20 °C long-term; 2–8 °C reconstituted'),
                            'chemDesc' => $pDetails['chemDesc'] ?? ($p->description ?? ($base['chemDesc'] ?? '')),
                        ]);
                    }
                    $json['PRODUCTS'] = $kits;
                }
            } catch (\Throwable $e) {
                // Keep json fallback
            }
        }

        return $json;
    }

    public static function getCompliance(): array
    {
        return self::getJson('compliance');
    }

    public static function getLegal(string $slug): array
    {
        $map = [
            'terms-conditions' => 'terms_conditions',
            'privacy-policy' => 'privacy_policy',
            'cookie-policy' => 'cookie_policy',
            'refund-policy' => 'refund_policy',
            'shipping-policy' => 'shipping_policy',
            'acceptable-use' => 'acceptable_use',
            'disclaimer' => 'disclaimer',
        ];

        $file = $map[$slug] ?? str_replace('-', '_', $slug);
        return self::getJson($file);
    }

    /**
     * Build unified list of all products (vials, sarms, pen kits).
     */
    public static function getAllProducts(): array
    {
        if (isset(self::$cache['all_products'])) {
            return self::$cache['all_products'];
        }

        $all = [];

        // Peptide vials
        $vials = self::getPeptideVials()['vials'] ?? [];
        foreach ($vials as $item) {
            $item['category'] = 'peptides';
            $item['category_label'] = 'Peptide Vials';
            $item['category_url'] = '/peptide-vials';
            $item['price_pence'] = self::parsePence($item['price'] ?? '0');
            $item['image'] = $item['img'] ?? "/airo-assets/images/pages/peptides/{$item['slug']}";
            $item['img'] = $item['image'];
            $all[$item['slug']] = $item;
        }

        // SARMs
        $sarms = self::getSarms()['products'] ?? [];
        foreach ($sarms as $item) {
            $item['category'] = 'sarms';
            $item['category_label'] = 'SARMs';
            $item['category_url'] = '/sarms-products';
            $item['price_pence'] = self::parsePence($item['price'] ?? '0');
            $item['image'] = $item['image'] ?? ($item['img'] ?? "/assets/images/sarm-{$item['slug']}-hd.jpg");
            $item['img'] = $item['image'];
            $all[$item['slug']] = $item;
        }

        // Pen Kits
        $penKits = self::getPenKits()['PRODUCTS'] ?? [];
        foreach ($penKits as $item) {
            $slug = $item['slug'];
            if ($slug === 'retatrutide') $slug = 'retatrutide-pen-kit';
            elseif ($slug === 'wolverine') $slug = 'wolverine-pen-kit';
            elseif ($slug === 'glow') $slug = 'glow-ghk-cu-pen-kit';

            $item['slug'] = $slug;
            if (!str_contains($item['name'], 'Pen Kit')) {
                $item['name'] = trim($item['name'] . ' ' . ($item['dose'] ?? '')) . ' Pen Kit';
            }
            $item['category'] = 'pen-kits';
            $item['category_label'] = 'Pen Kits';
            $item['category_url'] = '/pen-kits';
            // Lowest tier price
            $tiers = $item['tiers'] ?? [];
            $firstTier = $tiers[0]['price'] ?? '£100';
            if (empty($item['price']) || $item['price'] === '£0.00') {
                $item['price'] = 'From ' . $firstTier;
            }
            $item['price_pence'] = self::parsePence($item['price']);
            $shot = $slug === 'retatrutide-pen-kit' ? 'pen-kit-retatrutide-hd.jpg' : ($slug === 'wolverine-pen-kit' ? 'pen-kit-wolverine-hd.jpg' : 'pen-kit-glow-hd.jpg');
            $item['image'] = $item['image'] ?? ($item['img'] ?? "/assets/images/{$shot}");
            $item['img'] = $item['image'];
            $all[$slug] = $item;
        }

        self::$cache['all_products'] = $all;
        return $all;
    }

    public static function getProduct(string $slug, bool $allowDraft = false): ?array
    {
        $products = self::getAllProducts();
        $product = $products[$slug] ?? null;

        if (self::hasProductsTable()) {
            try {
                $dbProduct = \App\Models\Product::where('slug', $slug)->first();
                if ($dbProduct) {
                    if (!$dbProduct->is_active && !$allowDraft) {
                        return null;
                    }
                    $pDetails = is_array($dbProduct->details) ? $dbProduct->details : (json_decode($dbProduct->details ?? '[]', true) ?: []);
                    if (!$product) {
                        $cat = $dbProduct->category;
                        $catLabel = $cat === 'peptides' ? 'Peptide Vials' : ($cat === 'sarms' ? 'SARMs' : 'Pen Kits');
                        $catUrl = $cat === 'peptides' ? '/peptide-vials' : ($cat === 'sarms' ? '/sarms-products' : '/pen-kits');
                        $product = [
                            'id' => (string) $dbProduct->id,
                            'slug' => $dbProduct->slug,
                            'name' => $dbProduct->name,
                            'subtitle' => $dbProduct->subtitle,
                            'category' => $cat,
                            'category_label' => $catLabel,
                            'category_url' => $catUrl,
                            'price' => $dbProduct->price,
                            'price_pence' => $dbProduct->price_pence,
                            'in_stock' => (bool) $dbProduct->in_stock,
                            'is_active' => (bool) $dbProduct->is_active,
                            'featured' => (bool) $dbProduct->featured,
                            'dose' => $dbProduct->dose,
                            'contents' => $dbProduct->contents ?? [],
                            'tiers' => $dbProduct->tiers ?? [],
                            'image' => $dbProduct->image ?: '/assets/images/photorealistic-single-glass-research-via-ATRm5m.png',
                            'img' => $dbProduct->image ?: '/assets/images/photorealistic-single-glass-research-via-ATRm5m.png',
                        ];
                    } else {
                        $product['is_active'] = (bool) $dbProduct->is_active;
                    }
                    $product['is_draft'] = !$dbProduct->is_active;
                    $product['details'] = $pDetails;
                    if (!empty($dbProduct->description)) {
                        $product['description'] = $dbProduct->description;
                        $product['desc'] = $dbProduct->description;
                    }
                    if (!empty($dbProduct->cas_no)) {
                        $product['cas'] = $dbProduct->cas_no;
                    }
                    if (!empty($dbProduct->formula)) {
                        $product['formula'] = $dbProduct->formula;
                        $product['molecularFormula'] = $dbProduct->formula;
                    }
                    if (!empty($pDetails['molecularFormula'])) {
                        $product['molecularFormula'] = $pDetails['molecularFormula'];
                    }
                    if (!empty($pDetails['molecularWeight'])) {
                        $product['molecularWeight'] = $pDetails['molecularWeight'];
                    }
                    if (!empty($pDetails['sequence'])) {
                        $product['sequence'] = $pDetails['sequence'];
                    }
                    if (!empty($pDetails['solvent'])) {
                        $product['solvent'] = $pDetails['solvent'];
                    }
                    if (!empty($pDetails['appearance'])) {
                        $product['appearance'] = $pDetails['appearance'];
                    }
                    if (!empty($pDetails['storage'])) {
                        $product['storage'] = $pDetails['storage'];
                    }
                    if (!empty($pDetails['chemDesc'])) {
                        $product['chemDesc'] = $pDetails['chemDesc'];
                    } elseif (!empty($dbProduct->description)) {
                        $product['chemDesc'] = $dbProduct->description;
                    }
                    if (!empty($dbProduct->purity)) {
                        $product['purity'] = $dbProduct->purity;
                    }
                    if (!empty($dbProduct->dose)) {
                        $product['dose'] = $dbProduct->dose;
                    }
                    if (!empty($dbProduct->seo_title)) {
                        $product['seo_title'] = $dbProduct->seo_title;
                    }
                    if (!empty($dbProduct->meta_description)) {
                        $product['meta_description'] = $dbProduct->meta_description;
                    }
                    if (!empty($dbProduct->meta_keywords)) {
                        $product['meta_keywords'] = $dbProduct->meta_keywords;
                    }
                    if (!empty($dbProduct->schema_markup)) {
                        $product['schema_markup'] = $dbProduct->schema_markup;
                    }
                }
            } catch (\Throwable $e) {
                // Ignore DB error
            }
        }

        return $product;
    }

    /**
     * Get dynamic categories for navigation and catalog browsing.
     */
    public static function getCategories(): array
    {
        if (isset(self::$cache['navigation_categories'])) {
            return self::$cache['navigation_categories'];
        }

        $all = self::getAllProducts();

        $peptides = array_values(array_filter($all, fn($p) => ($p['category'] ?? '') === 'peptides'));
        $sarms = array_values(array_filter($all, fn($p) => ($p['category'] ?? '') === 'sarms'));
        $penKits = array_values(array_filter($all, fn($p) => ($p['category'] ?? '') === 'pen-kits'));

        $categories = [
            'peptides' => [
                'key' => 'peptides',
                'label' => 'Vials',
                'full_title' => 'Laboratory Research Grade Peptides',
                'url' => route('peptides'),
                'route_name' => 'peptides',
                'count_label' => count($peptides) . ' Vials',
                'purity' => '≥98.0%',
                'badge' => 'HPLC Tested',
                'badge_box' => 'Batch-specific CoA',
                'sub_badge' => 'CAS-REFERENCED',
                'description' => 'Synthetic peptides supplied for in-vitro laboratory research. Lyophilised powder, individually sealed.',
                'image' => '/assets/images/category-peptides.jpg',
                'products' => $peptides,
            ],
            'sarms' => [
                'key' => 'sarms',
                'label' => 'SARMs',
                'full_title' => 'Laboratory Research Grade SARMs',
                'url' => route('sarms'),
                'route_name' => 'sarms',
                'count_label' => count($sarms) . ' Solutions',
                'purity' => '≥99.0%',
                'badge' => '60ml Calibrated',
                'badge_box' => 'Batch-specific CoA',
                'sub_badge' => 'HPLC-DOCUMENTED',
                'description' => 'Selective androgen receptor modulators supplied strictly for in-vitro laboratory research.',
                'image' => '/assets/images/category-sarms.jpg',
                'products' => $sarms,
            ],
            'pen-kits' => [
                'key' => 'pen-kits',
                'label' => 'Pen Kits',
                'full_title' => 'Laboratory Research Grade Peptide Pen Kits',
                'url' => route('pen-kits'),
                'route_name' => 'pen-kits',
                'count_label' => count($penKits) . ' Kits',
                'purity' => '≥99.0%',
                'badge' => 'All-in-One',
                'badge_box' => 'Batch-specific CoA',
                'sub_badge' => 'RESEARCH USE ONLY',
                'description' => 'Research compound kits supplied with listed accessories. Strictly for in-vitro laboratory research only.',
                'image' => '/assets/images/category-pen-kits.jpg',
                'products' => $penKits,
            ],
        ];

        self::$cache['navigation_categories'] = $categories;
        return $categories;
    }

    public static function parsePence(string $str): int
    {
        $clean = preg_replace('/[^0-9.]/', '', $str);
        return (int) round(((float) $clean) * 100);
    }

    /**
     * Full list of Certificates of Analysis.
     */
    public static function getCoaData(): array
    {
        // Values transcribed from the certificate images in /assets/images/coa/ (checked 3 Dec 2026).
        // "tested" is the certificate's report date. Update a row whenever its certificate file changes.
        return [
            [
                'category' => 'Pen Kits',
                'items' => [
                    [
                        'name' => 'Retatrutide 40mg Pen Kit',
                        'slug' => 'retatrutide-pen-kit',
                        'sku' => 'RCK-RET-40',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.6%',
                        'coaImg' => '/assets/images/coa/coa-retatrutide.png?v=4',
                        'note' => '',
                    ],
                    [
                        'name' => 'Wolverine 20mg Pen Kit (BPC-157 component)',
                        'slug' => 'wolverine-pen-kit',
                        'sku' => 'RCK-WOL-20-BPC',
                        'issuer' => 'Not named on certificate',
                        'batch' => 'BP20250710',
                        'tested' => '11 Jul 2025',
                        'purity' => '99.18%',
                        'coaImg' => '/assets/images/coa/coa-bpc-157.png?v=4',
                        'note' => '',
                    ],
                    [
                        'name' => 'Wolverine 20mg Pen Kit (TB-500 component)',
                        'slug' => 'wolverine-pen-kit',
                        'sku' => 'RCK-WOL-20-TB5',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.2%',
                        'coaImg' => '/assets/images/coa/coa-tb-500.png?v=4',
                        'note' => 'Identity details (formula, molecular weight, sequence, CAS) on this certificate are under review with the supplier; only the purity result is quoted.',
                    ],
                    [
                        'name' => 'GLOW GHK-CU 70mg Pen Kit (GHK-CU component)',
                        'slug' => 'glow-ghk-cu-pen-kit',
                        'sku' => 'RCK-GLW-70-GHK',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.6%',
                        'coaImg' => '/assets/images/coa/coa-ghk-cu.png?v=4',
                        'note' => 'Identity details (formula, molecular weight or CAS) on this certificate are being corrected by the supplier; only the purity result is quoted.',
                    ],
                    [
                        'name' => 'GLOW GHK-CU 70mg Pen Kit (BPC-157 component)',
                        'slug' => 'glow-ghk-cu-pen-kit',
                        'sku' => 'RCK-GLW-70-BPC',
                        'issuer' => 'Not named on certificate',
                        'batch' => 'BP20250710',
                        'tested' => '11 Jul 2025',
                        'purity' => '99.18%',
                        'coaImg' => '/assets/images/coa/coa-bpc-157.png?v=4',
                        'note' => '',
                    ],
                    [
                        'name' => 'GLOW GHK-CU 70mg Pen Kit (TB-500 component)',
                        'slug' => 'glow-ghk-cu-pen-kit',
                        'sku' => 'RCK-GLW-70-TB5',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.2%',
                        'coaImg' => '/assets/images/coa/coa-tb-500.png?v=4',
                        'note' => 'Identity details (formula, molecular weight, sequence, CAS) on this certificate are under review with the supplier; only the purity result is quoted.',
                    ],
                    [
                        // Same certificate as the Ipamorelin 10mg vial below: it covers the tested powder
                        // sample, not the finished pen kit.
                        'name' => 'Ipamorelin 10mg Pen Kit',
                        'slug' => 'ipamorelin-pen-kit',
                        'sku' => 'RCK-IPA-10',
                        'issuer' => 'Changsha Dake Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '7 Jun 2025',
                        'purity' => '98.6%',
                        'coaImg' => '/assets/images/coa/coa-ipamorelin.png?v=4',
                        'note' => 'Certificate for the tested Ipamorelin powder sample, not the finished pen kit. Sequence and formula on this certificate are being corrected by the supplier.',
                    ],
                ]
            ],
            [
                'category' => 'Peptides',
                'items' => [
                    [
                        'name' => 'BPC-157 10mg',
                        'slug' => 'bpc-157',
                        'sku' => 'RCP-BPC-10',
                        'issuer' => 'Not named on certificate',
                        'batch' => 'BP20250710',
                        'tested' => '11 Jul 2025',
                        'purity' => '99.18%',
                        'coaImg' => '/assets/images/coa/coa-bpc-157.png?v=4',
                        'note' => '',
                    ],
                    [
                        'name' => 'TB-500 10mg',
                        'slug' => 'tb-500',
                        'sku' => 'RCP-TB5-10',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.2%',
                        'coaImg' => '/assets/images/coa/coa-tb-500.png?v=4',
                        'note' => 'Identity details (formula, molecular weight, sequence, CAS) on this certificate are under review with the supplier; only the purity result is quoted.',
                    ],
                    [
                        'name' => 'Wolverine 20mg (BPC-157 component)',
                        'slug' => 'wolverine',
                        'sku' => 'RCP-WOL-20-BPC',
                        'issuer' => 'Not named on certificate',
                        'batch' => 'BP20250710',
                        'tested' => '11 Jul 2025',
                        'purity' => '99.18%',
                        'coaImg' => '/assets/images/coa/coa-bpc-157.png?v=4',
                        'note' => '',
                    ],
                    [
                        'name' => 'Wolverine 20mg (TB-500 component)',
                        'slug' => 'wolverine',
                        'sku' => 'RCP-WOL-20-TB5',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.2%',
                        'coaImg' => '/assets/images/coa/coa-tb-500.png?v=4',
                        'note' => 'Identity details (formula, molecular weight, sequence, CAS) on this certificate are under review with the supplier; only the purity result is quoted.',
                    ],
                    [
                        'name' => 'Retatrutide 40mg',
                        'slug' => 'retatrutide',
                        'sku' => 'RCP-RET-40',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.6%',
                        'coaImg' => '/assets/images/coa/coa-retatrutide.png?v=4',
                        'note' => '',
                    ],
                    [
                        'name' => 'Ipamorelin 10mg',
                        'slug' => 'ipamorelin',
                        'sku' => 'RCP-IPA-10',
                        'issuer' => 'Changsha Dake Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '7 Jun 2025',
                        'purity' => '98.6%',
                        'coaImg' => '/assets/images/coa/coa-ipamorelin.png?v=4',
                        'note' => 'Identity details (sequence and formula) on this certificate are being corrected by the supplier; only the purity result is quoted.',
                    ],
                    [
                        'name' => 'CJC-1295 + DAC 5mg',
                        'slug' => 'cjc-1295-dac',
                        'sku' => 'RCP-CJC-05',
                        'issuer' => 'Changsha Dake Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '17 Jun 2026',
                        'purity' => '98.7%',
                        'coaImg' => '/assets/images/coa/coa-cjc-1295.png?v=4',
                        'note' => 'The supplier has been asked to confirm whether the tested material is CJC-1295 with or without DAC.',
                    ],
                    [
                        'name' => 'GHK-Cu 50mg',
                        'slug' => 'ghk-cu',
                        'sku' => 'RCP-GHK-50',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.6%',
                        'coaImg' => '/assets/images/coa/coa-ghk-cu.png?v=4',
                        'note' => 'Identity details (formula, molecular weight or CAS) on this certificate are being corrected by the supplier; only the purity result is quoted.',
                    ],
                    [
                        'name' => 'GLOW GHK-Cu 70mg (GHK-Cu component)',
                        'slug' => 'glow-ghk-cu',
                        'sku' => 'RCP-GLW-70-GHK',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.6%',
                        'coaImg' => '/assets/images/coa/coa-ghk-cu.png?v=4',
                        'note' => 'Identity details (formula, molecular weight or CAS) on this certificate are being corrected by the supplier; only the purity result is quoted.',
                    ],
                    [
                        'name' => 'GLOW GHK-Cu 70mg (BPC-157 component)',
                        'slug' => 'glow-ghk-cu',
                        'sku' => 'RCP-GLW-70-BPC',
                        'issuer' => 'Not named on certificate',
                        'batch' => 'BP20250710',
                        'tested' => '11 Jul 2025',
                        'purity' => '99.18%',
                        'coaImg' => '/assets/images/coa/coa-bpc-157.png?v=4',
                        'note' => '',
                    ],
                    [
                        'name' => 'GLOW GHK-Cu 70mg (TB-500 component)',
                        'slug' => 'glow-ghk-cu',
                        'sku' => 'RCP-GLW-70-TB5',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.2%',
                        'coaImg' => '/assets/images/coa/coa-tb-500.png?v=4',
                        'note' => 'Identity details (formula, molecular weight, sequence, CAS) on this certificate are under review with the supplier; only the purity result is quoted.',
                    ],
                    [
                        'name' => 'Tirzepatide 10mg',
                        'slug' => 'tirzepatide',
                        'sku' => 'RCP-TRZ-10',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '98.6%',
                        'coaImg' => '/assets/images/coa/coa-tirzepatide.png?v=4',
                        'note' => '',
                    ],
                    [
                        'name' => 'NAD+ 500mg',
                        'slug' => 'nad',
                        'sku' => 'RCP-NAD-500',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.6%',
                        'coaImg' => '/assets/images/coa/coa-nad.png?v=4',
                        'note' => '',
                    ],
                    [
                        'name' => 'Epithalon 10mg',
                        'slug' => 'epithalon',
                        'sku' => 'RCP-EPI-10',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.6%',
                        'coaImg' => '/assets/images/coa/coa-epithalon.png?v=4',
                        'note' => 'Identity details (formula, molecular weight or CAS) on this certificate are being corrected by the supplier; only the purity result is quoted.',
                    ],
                    [
                        'name' => 'SS-31 10mg',
                        'slug' => 'ss-31',
                        'sku' => 'RCP-SS31-10',
                        'issuer' => 'Changsha DuoLe Technology Co., Ltd.',
                        'batch' => 'Not stated on certificate',
                        'tested' => '22 May 2026',
                        'purity' => '99.6%',
                        'coaImg' => '/assets/images/coa/coa-ss-31.png?v=4',
                        'note' => 'Identity details (formula, molecular weight or CAS) on this certificate are being corrected by the supplier; only the purity result is quoted.',
                    ],
                    [
                        'name' => 'Bacteriostatic Water 30ml',
                        'slug' => 'bacteriostatic-water',
                        'sku' => 'RCP-BAC-30',
                        'issuer' => 'Not named on certificate',
                        'batch' => 'WHRY260429',
                        'tested' => '18 Apr 2026',
                        'purity' => 'Pass (enterprise standard)',
                        'coaImg' => '/assets/images/coa/coa-bacteriostatic-water.png?v=4',
                        'note' => 'Certificate lists a 10 mL vial lot.',
                    ],
                    [
                        'name' => 'MOTS-c 40mg',
                        'slug' => 'mots-c-uk-mitochondrial-derived-research-peptide-hplc-verified-batch-coa',
                        'sku' => '',
                        'issuer' => '',
                        'batch' => '—',
                        'tested' => '—',
                        'purity' => 'Not yet published',
                        'coaImg' => null,
                        'note' => 'Certificate available on request.',
                    ],
                    [
                        'name' => 'Tesamorelin 10mg',
                        'slug' => 'tesamorelin-10mg-uk-growth-hormone-releasing-factor-research-peptide',
                        'sku' => '',
                        'issuer' => '',
                        'batch' => '—',
                        'tested' => '—',
                        'purity' => 'Not yet published',
                        'coaImg' => null,
                        'note' => 'Certificate available on request.',
                    ],
                    [
                        'name' => 'PT-141 10mg',
                        'slug' => 'pt-141-uk-bremelanotide-research-peptide',
                        'sku' => '',
                        'issuer' => '',
                        'batch' => '—',
                        'tested' => '—',
                        'purity' => 'Not yet published',
                        'coaImg' => null,
                        'note' => 'Certificate available on request.',
                    ],
                ]
            ],
            [
                'category' => 'SARMs',
                'items' => [
                    [
                        'name' => 'MK-677 Ibutamoren 60ml',
                        'slug' => 'mk-677-ibutamoren',
                        'sku' => 'RCS-MK677-60',
                        'issuer' => 'Not named on certificate',
                        'batch' => 'WHRY250429',
                        'tested' => '18 Dec 2025',
                        'purity' => '99.39%',
                        'coaImg' => '/assets/images/coa/coa-mk-677.png?v=4',
                        'note' => 'Raw-material certificate for a bulk powder lot, not for the finished 60ml solution.',
                    ],
                    [
                        'name' => 'RAD-140 Testolone 60ml',
                        'slug' => 'rad-140-testolone',
                        'sku' => 'RCS-RAD140-60',
                        'issuer' => 'Not named on certificate',
                        'batch' => 'DL25102802',
                        'tested' => '28 Oct 2025',
                        'purity' => '99.47%',
                        'coaImg' => '/assets/images/coa/coa-rad-140.png?v=4',
                        'note' => 'Raw-material certificate for a bulk powder lot, not for the finished 60ml solution.',
                    ],
                    [
                        'name' => 'YK-11 Myostine 60ml',
                        'slug' => 'yk-11-myostine',
                        'sku' => 'RCS-YK11-60',
                        'issuer' => 'Not named on certificate',
                        'batch' => 'UB2025-07-10',
                        'tested' => '28 Nov 2025',
                        'purity' => '98.26% (assay)',
                        'coaImg' => '/assets/images/coa/coa-yk-11.png?v=4',
                        'note' => 'Raw-material certificate for a bulk powder lot, not for the finished 60ml solution.',
                    ],
                    [
                        'name' => 'LGD-4033 Ligandrol 60ml',
                        'slug' => 'lgd-4033-ligandrol',
                        'sku' => 'RCS-LGD-60',
                        'issuer' => 'Not named on certificate',
                        'batch' => 'WHRY241210',
                        'tested' => '10 Nov 2025',
                        'purity' => '99.21%',
                        'coaImg' => '/assets/images/coa/coa-lgd-4033.png?v=4',
                        'note' => 'Raw-material certificate for a bulk powder lot, not for the finished 60ml solution.',
                    ],
                    [
                        'name' => 'MK-2866 Ostarine 60ml',
                        'slug' => 'mk-2866-ostarine',
                        'sku' => 'RCS-MK2866-60',
                        'issuer' => 'Not named on certificate',
                        'batch' => 'WHRY250429',
                        'tested' => '18 May 2026',
                        'purity' => '99.39%',
                        'coaImg' => '/assets/images/coa/coa-mk-2866.png?v=4',
                        'note' => 'This certificate repeats the MK-677 certificate\'s batch number, CAS number and results; a corrected certificate has been requested. Raw-material certificate for a bulk powder lot, not for the finished 60ml solution.',
                    ],
                    [
                        'name' => 'GW-501516 Cardarine 60ml',
                        'slug' => 'gw-501516-cardarine',
                        'sku' => 'RCS-GW501-60',
                        'issuer' => 'Not named on certificate',
                        'batch' => 'WHRY251127',
                        'tested' => '27 Nov 2025',
                        'purity' => '99.45%',
                        'coaImg' => '/assets/images/coa/coa-gw-501516.png?v=4',
                        'note' => 'Raw-material certificate for a bulk powder lot, not for the finished 60ml solution.',
                    ],
                ]
            ],
        ];
    }
}

