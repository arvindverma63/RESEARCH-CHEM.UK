<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;

/**
 * Adds the Ipamorelin 10mg Pen Kit to the products table (the live catalogue source).
 * Idempotent: updateOrCreate on the slug, so re-running only refreshes this one row.
 *
 * Sources: packaging image (pen volume, content, needles) and the supplier COA
 * (Changsha Dake Technology, report date 2025-06-07) stored at /assets/images/coa/coa-ipamorelin.png.
 * The COA's printed formula (C45H69N15O8) and sequence (H-Arg-Ser-Lys-Tyr-Gly-Phe-NH2) do not
 * belong to Ipamorelin, so identity values come from PubChem CID 9831659 (C38H49N9O5, MW 711.9),
 * matching the existing Ipamorelin vial record. MW 711.90 and CAS 170851-70-4 agree with the COA.
 */
return new class extends Migration
{
    private const SLUG = 'ipamorelin-pen-kit';

    public function up(): void
    {
        $chemDesc = 'Research pen kit containing a 3ml Ipamorelin 10mg peptide pen and 5 × 32G 4mm micro needles.';
        $contents = [
            '3ml Ipamorelin 10mg peptide pen',
            '5 × 32G Micro Needles (4mm)',
        ];
        // Single tier only: no multi-kit pricing has been set for this kit. A tier is still needed,
        // otherwise the Pen Kits listing falls back to its hard-coded Retatrutide bundle prices.
        $tiers = [
            ['qty' => '1 Kit', 'price' => '£59.50', 'each' => '', 'highlight' => false, 'id' => 'ipa-pen-1kit'],
        ];

        Product::updateOrCreate(
            ['slug' => self::SLUG],
            [
                'name' => 'Ipamorelin 10mg Pen Kit',
                'category' => 'pen-kits',
                'dose' => '10mg',
                'price' => '£59.50',
                'price_pence' => 5950,
                'purity' => '≥98.0% (HPLC)',
                'subtitle' => 'Ipamorelin 10mg · 3ml peptide pen',
                'formula' => 'Growth hormone secretagogue',
                'cas_no' => '170851-70-4',
                'description' => $chemDesc,
                'contents' => $contents,
                'tiers' => $tiers,
                'details' => [
                    'chemDesc' => $chemDesc,
                    'molecularFormula' => 'C₃₈H₄₉N₉O₅',
                    'molecularWeight' => '711.90 g/mol',
                    'sequence' => 'Aib-His-D-2-Nal-D-Phe-Lys-NH₂',
                    'appearance' => '3ml peptide pen (Ipamorelin 10mg)',
                    'storage' => '−15 °C to −25 °C (supplied COA, powder sample)',
                    'solvent' => null,
                ],
                'image' => '/assets/images/products/ipamorelin-pen-kit.webp',
                'in_stock' => true,
                'is_active' => true,
                'featured' => false,
                'sort_order' => 22,
            ]
        );
    }

    public function down(): void
    {
        Product::where('slug', self::SLUG)->delete();
    }
};
