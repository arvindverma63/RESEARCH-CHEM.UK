            {{--
              BPC-157 detail content. Sources for every fact on this page:
              - Product data ($product: peptide_vials.json / products table) for the At a Glance table.
              - The COA document /assets/images/coa/coa-bpc-157.png for the COA table — update both together.
              - shipping_policy.json and the cart's discount rules (resources/js/app.js) for dispatch/bulk.
              - PubMed records (PMIDs below, verified Dec 2026) for research references.
            --}}
            @php
                $pmid = fn (string $id) => 'https://pubmed.ncbi.nlm.nih.gov/' . $id . '/';
            @endphp
            <div class="mt-12 border-t border-border pt-10 flex flex-col gap-10">

              <!--  1. At a Glance  -->
              <section id="at-a-glance" aria-labelledby="at-a-glance-heading">
                <h2 id="at-a-glance-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">At a Glance</h2>
                <div class="overflow-x-auto">
                  <table class="w-full text-sm border-collapse">
                    <caption class="sr-only">BPC-157 10mg product specification</caption>
                    <tbody>
                      @php
$glanceRows = array_filter([
['Product', 'BPC-157 (Body Protection Compound 157)'],
                        ['CAS number', $product['cas'] ?? null],
                        ['Listed quantity', !empty($product['dose']) ? strtolower($product['dose']) . ' per vial' : null],
                        ['Vial size', $product['vialSize'] ?? null],
                        ['Format', 'Lyophilised (freeze-dried) powder'],
                        ['Appearance', $product['appearance'] ?? null],
                        ['Sequence', 'GEPPPGKPADDAGLV (15 amino acids)'],
                        ['Molecular formula', $product['molecularFormula'] ?? null],
                        ['Molecular weight', $product['molecularWeight'] ?? null],
                        ['Purity specification', $product['purity'] ?? null],
                        ['Packaging', 'Individually sealed vial, dispatched in plain, discreet packaging'],
                        ['Certificate of Analysis', 'Available (see below)'],
], fn ($row) => !empty($row[1]));
@endphp
@foreach(array_values($glanceRows) as $i => $row)
<tr class="{{ $i % 2 === 1 ? 'bg-card' : '' }}">
                          <th scope="row" class="text-left p-3 border border-border text-muted-foreground font-medium w-2/5 align-top">{{ $row[0] }}</th>
                          <td class="p-3 border border-border text-muted-foreground">
                            @if($row[0] === 'Certificate of Analysis')
                              Available &mdash; <a href="#coa" class="text-blue-700 hover:underline">view the COA below</a>
                            @else
                              {{ $row[1] }}
                            @endif
                          </td>
                        </tr>
@endforeach
                    </tbody>
                  </table>
                </div>
              </section>

              <!--  2. Certificate of Analysis (values transcribed from /assets/images/coa/coa-bpc-157.png)  -->
              <section id="coa" class="scroll-mt-28" aria-labelledby="coa-heading">
                <h2 id="coa-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Certificate of Analysis</h2>
                <div class="flex flex-col sm:flex-row gap-6 items-start">
                  <a href="/assets/images/coa/coa-bpc-157.png?v=4" target="_blank" rel="noopener" class="block shrink-0 w-40 sm:w-48 border border-border rounded-lg overflow-hidden bg-white shadow-xs hover:shadow-md transition-shadow" aria-label="Open the full BPC-157 Certificate of Analysis (opens in a new tab)">
                    <img src="/assets/images/coa/coa-bpc-157-thumb.webp" alt="BPC-157 Certificate of Analysis for batch BP20250710" width="360" height="480" loading="lazy" decoding="async" class="w-full h-auto">
                  </a>
                  <div class="flex-1 min-w-0">
                    <p class="text-sm text-muted-foreground leading-relaxed mb-4">This is the most recently published Certificate of Analysis for BPC-157. The details below are taken directly from the certificate.</p>
                    <div class="overflow-x-auto mb-4">
                      <table class="w-full text-sm border-collapse">
                        <caption class="sr-only">Details from the BPC-157 Certificate of Analysis</caption>
                        <tbody>
                          @php
$coaRows = [
['Batch number', 'BP20250710'],
                            ['Manufacture date', '10 July 2025'],
                            ['Date of report', '11 July 2025'],
                            ['Test method', 'HPLC (purity); retention time against reference standard (identification)'],
                            ['HPLC purity result', '99.18% (specification: not less than 98.0%)'],
];
@endphp
@foreach($coaRows as $i => $row)
<tr class="{{ $i % 2 === 1 ? 'bg-card' : '' }}">
                              <th scope="row" class="text-left p-3 border border-border text-muted-foreground font-medium w-2/5 align-top">{{ $row[0] }}</th>
                              <td class="p-3 border border-border text-muted-foreground">{{ $row[1] }}</td>
                            </tr>
@endforeach
                        </tbody>
                      </table>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                      <a href="/assets/images/coa/coa-bpc-157.png?v=4" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-bold text-white bg-[#0052a3] hover:bg-[#003d7a] transition-colors">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        <span>View full COA</span>
                      </a>
                      <a href="{{ route('coa') }}" class="text-sm font-semibold text-blue-700 hover:underline">All Certificates of Analysis &rarr;</a>
                    </div>
                    <p class="text-xs text-muted-foreground leading-relaxed mt-3">A batch-specific COA for your order can be requested by <a href="{{ route('contact') }}" class="text-blue-700 hover:underline">contacting us</a> with your order reference.</p>
                  </div>
                </div>
              </section>

              <!--  Quality and Purity  -->
              <section>
                <h2 class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Quality and Purity</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Quality control is an important consideration when working with research peptides. Research-Chem.uk supplies BPC-157 with the following stated specifications:</p>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1 mb-3">
                  <li>Purity specification of ≥98.0% by HPLC</li>
                  <li>Latest published COA (batch BP20250710): 99.18% HPLC purity</li>
                  <li>Batch-specific COA documentation available</li>
                  <li>Supplied as lyophilised powder</li>
                  <li>Produced under controlled laboratory conditions</li>
                  <li>Subject to batch-level quality verification</li>
                </ul>
                <p class="text-sm text-muted-foreground leading-relaxed">The latest published Certificate of Analysis is shown in the <a href="#coa" class="text-blue-700 hover:underline">COA section</a> above, and a Certificate of Analysis can be requested for the relevant batch.</p>
              </section>


              <!--  Product Specifications  -->
              <section>
                <h2 class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">BPC-157 Product Specifications</h2>
                <div class="overflow-x-auto">
                  <table class="w-full text-sm border-collapse">
                    <thead>
                      <tr class="bg-card">
                        <th class="text-left p-3 border border-border font-semibold text-primary">Property</th>
                        <th class="text-left p-3 border border-border font-semibold text-primary">Specification</th>
                      </tr>
                    </thead>
                    <tbody>
                      @php
$tableRows = [
['Product', 'BPC-157 / Body Protection Compound 157'],
                        ['Alternative names', 'Stable Gastric Pentadecapeptide BPC-157, PL-10, Bepecin'],
                        ['Sequence', 'GEPPPGKPADDAGLV'],
                        ['Amino acids', '15'],
                        ['Molecular weight', 'Approximately 1,419.5 Da'],
                        ['Quantity per vial', '10mg'],
                        ['Purity', '≥98.0% (HPLC specification); latest COA 99.18%'],
                        ['Form', 'Lyophilised powder'],
                        ['Storage', 'Dry storage at -20°C, protected from light'],
];
@endphp
@foreach($tableRows as $i => $row)
<tr class="{{ $i % 2 === 1 ? 'bg-card' : '' }}">
                          <td class="p-3 border border-border text-muted-foreground font-medium">{{ $row[0] }}</td>
                          <td class="p-3 border border-border text-muted-foreground">{{ $row[1] }}</td>
                        </tr>
@endforeach
                    </tbody>
                  </table>
                </div>
              </section>


              <!--  3. What Is BPC-157?  -->
              <section id="what-is-bpc-157" aria-labelledby="what-is-heading">
                <h2 id="what-is-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">What Is BPC-157?</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">BPC-157, short for Body Protection Compound 157, is a synthetic peptide made of 15 amino acids (sequence GEPPPGKPADDAGLV). The sequence comes from early research into a protein found in human gastric juice. In the literature it also appears as PL 14736 and as "stable gastric pentadecapeptide BPC 157".</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Researchers use BPC-157 in laboratory and animal studies, mainly involving connective tissue, blood-vessel formation and cell signalling. Most of the published work is preclinical. Human data are limited to a few small studies, and BPC-157 is not an approved or proven treatment for any condition.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">This product is supplied as a research material for controlled laboratory work only.</p>
              </section>

              <!--  4. How It Is Studied in the Lab  -->
              <section id="how-it-is-studied" aria-labelledby="studied-heading">
                <h2 id="studied-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">How It Is Studied in the Lab</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-4">Published BPC-157 research uses a small number of standard experimental systems. The examples below are drawn from the references in the next section. They describe the model used, not a proven outcome.</p>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Experimental models</h3>
                    <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                      <li>Rat Achilles tendon transection model (Staresinic et al., 2003)</li>
                      <li>Rat medial collateral ligament (MCL) transection model (Cerovecki et al., 2010)</li>
                      <li>Rat hind-limb ischaemia model (Hsieh et al., 2017)</li>
                      <li>Chick chorioallantoic membrane (CAM) assay (Hsieh et al., 2017)</li>
                    </ul>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Cell-based (in-vitro) systems</h3>
                    <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                      <li>Cultured tendon cells (tendocytes / tendon fibroblasts) (Staresinic et al., 2003; Chang et al., 2014)</li>
                      <li>Vascular endothelial cell culture and tube-formation assays (Hsieh et al., 2017)</li>
                    </ul>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Signalling pathways examined</h3>
                    <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                      <li>Growth hormone receptor expression in tendon fibroblasts (Chang et al., 2014)</li>
                      <li>VEGFR2&ndash;Akt&ndash;eNOS signalling in endothelial cells (Hsieh et al., 2017)</li>
                    </ul>
                  </div>
                </div>
              </section>

              <!--  Laboratory Research Applications  -->
              <section>
                <h2 class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Laboratory Research Applications</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The product is intended solely for controlled laboratory and scientific research. Potential research applications include:</p>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                  <li>Connective-tissue biology</li>
                  <li>Tendon and ligament models</li>
                  <li>Muscle and bone research</li>
                  <li>Gastrointestinal cellular models</li>
                  <li>Angiogenic signalling</li>
                  <li>Fibroblast migration</li>
                  <li>Oxidative-stress pathways</li>
                  <li>GHR/JAK2 signalling</li>
                  <li>HO-1-mediated cellular protection</li>
                  <li>FAK/paxillin signalling</li>
                  <li>Inflammatory pathways</li>
                  <li>Cardiovascular models</li>
                  <li>Neurological research</li>
                  <li>Comparative peptide and growth-factor studies</li>
                  <li>Analytical and anti-doping research</li>
                </ul>
              </section>


              <!--  5. Published Research: Scope & Limits  -->
              <section id="published-research" aria-labelledby="research-heading">
                <h2 id="research-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Published Research: Scope &amp; Limits</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-4">The selected PubMed-indexed publications below show the kind of evidence available. Each one is labelled by study type.</p>
                <ol class="text-sm text-muted-foreground leading-relaxed list-decimal list-inside flex flex-col gap-3 mb-5">
                  <li>
                    <a href="{{ $pmid('14554208') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Staresinic M et al. (2003)</a>, <em>Journal of Orthopaedic Research</em>.
                    <span class="block pl-5">Animal and in-vitro study: rat Achilles tendon transection model, plus cultured tendocytes.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('20225319') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Cerovecki T et al. (2010)</a>, <em>Journal of Orthopaedic Research</em>.
                    <span class="block pl-5">Animal study: rat medial collateral ligament transection model.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('25415472') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Chang CH et al. (2014)</a>, <em>Molecules</em>.
                    <span class="block pl-5">In-vitro study: growth hormone receptor expression in cultured tendon fibroblasts.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('27847966') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Hsieh MJ et al. (2017)</a>, <em>Journal of Molecular Medicine</em>.
                    <span class="block pl-5">In-vitro and animal study: endothelial cells, CAM assay and a rat hind-limb ischaemia model (VEGFR2 signalling).</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('40756949') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Vasireddi N et al. (2025)</a>, <em>HSS Journal</em>.
                    <span class="block pl-5">Systematic review: of 36 included studies, 35 were preclinical and 1 was clinical. The authors found no clinical safety data.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('42885452') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Poolton JT et al. (2026)</a>, <em>Acta Orthopaedica Belgica</em>.
                    <span class="block pl-5">Systematic review of human evidence: three small studies (30 participants in total) were identified. They were judged to be of poor methodological quality, and the overall certainty of evidence was rated very low.</span>
                  </li>
                </ol>
                <h3 class="text-base font-semibold mb-2 text-primary">Limits of the evidence</h3>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                  <li>Most studies are in animals or cultured cells.</li>
                  <li>Results from animal and cell models cannot be assumed to apply to humans.</li>
                  <li>Human studies are few, small and uncontrolled, and they do not establish efficacy or safety.</li>
                </ul>
                <p class="text-sm text-muted-foreground leading-relaxed mt-3">Researchers should read the original publications for full methods, results and limitations.</p>
              </section>

              <!--  6. BPC-157 vs TB-500  -->
              <section id="bpc-157-vs-tb-500" aria-labelledby="vs-heading">
                <h2 id="vs-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">BPC-157 vs TB-500</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-4">BPC-157 and <a href="/products/tb-500" class="text-blue-700 hover:underline">TB-500</a> are often mentioned together, but they are unrelated peptides with different structures and separate bodies of research. The table summarises how they differ as research materials. It does not suggest that either is clinically effective or better than the other.</p>
                <div class="overflow-x-auto mb-4">
                  <table class="w-full text-sm border-collapse">
                    <caption class="sr-only">Comparison of BPC-157 and TB-500 as research peptides</caption>
                    <thead>
                      <tr class="bg-card">
                        <th scope="col" class="text-left p-3 border border-border font-semibold text-primary">Feature</th>
                        <th scope="col" class="text-left p-3 border border-border font-semibold text-primary">BPC-157</th>
                        <th scope="col" class="text-left p-3 border border-border font-semibold text-primary">TB-500</th>
                      </tr>
                    </thead>
                    <tbody>
                      @php
$vsRows = [
['Structure', '15-amino-acid peptide (GEPPPGKPADDAGLV)', 'Short synthetic peptide associated with residues 17–23 of thymosin β4 (LKKTETQ)'],
                        ['Research origin', 'Gastric juice protein research', 'Thymosin β4, an actin-binding protein'],
                        ['Main research themes', 'Tendon and ligament models; VEGFR2 and growth hormone receptor signalling', 'Actin binding, cell migration and angiogenesis'],
                        ['Evidence base', 'Mostly preclinical; a few small human studies', 'Mostly studies of thymosin β4 or its fragments rather than TB-500 itself'],
                        ['Regulatory status (UK)', 'Not a licensed medicine', 'Not a licensed medicine'],
];
@endphp
@foreach($vsRows as $i => $row)
<tr class="{{ $i % 2 === 1 ? 'bg-card' : '' }}">
                          <th scope="row" class="text-left p-3 border border-border text-muted-foreground font-medium align-top">{{ $row[0] }}</th>
                          <td class="p-3 border border-border text-muted-foreground">{{ $row[1] }}</td>
                          <td class="p-3 border border-border text-muted-foreground">{{ $row[2] }}</td>
                        </tr>
@endforeach
                    </tbody>
                  </table>
                </div>
                <p class="text-sm text-muted-foreground leading-relaxed">For research that involves both peptides, the <a href="/products/wolverine" class="text-blue-700 hover:underline">Wolverine BPC-157 and TB-500 blend</a> is also available.</p>
              </section>

              <!--  7. Storage & Handling  -->
              <section id="storage-handling" aria-labelledby="storage-heading">
                <h2 id="storage-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Storage &amp; Handling</h2>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1 mb-3">
                  @if(!empty($product['storage']))
                    <li>Product specification: {{ $product['storage'] }}.</li>
                  @endif
                  <li>Storage range stated on the batch COA: −10 °C to −25 °C.</li>
                  <li>Keep the vial sealed, dry and protected from light until use.</li>
                  <li>Expiry date on the current COA: 9 July 2027.</li>
                </ul>
                <p class="text-sm text-muted-foreground leading-relaxed">The product documentation does not cover reconstitution or stability after reconstitution. Researchers should follow their own validated laboratory procedures. Laboratory diluents such as <a href="/products/bacteriostatic-water" class="text-blue-700 hover:underline">bacteriostatic water</a> are listed as separate products.</p>
              </section>

              <!--  8. UK Dispatch & Bulk Orders  -->
              <section id="dispatch-bulk" aria-labelledby="dispatch-heading">
                <h2 id="dispatch-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">UK Dispatch &amp; Bulk Orders</h2>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1 mb-3">
                  <li>We aim to ship confirmed orders the next working day after payment is received and verified.</li>
                  <li>Delivery is to UK addresses only.</li>
                  <li>Standard UK delivery costs £6.50, and delivery is free on orders of £50 or more.</li>
                  <li>Estimated delivery after dispatch is typically 1&ndash;3 working days. This is an estimate, not a guarantee.</li>
                  <li>Orders are sent in plain, discreet, unbranded packaging.</li>
                  <li>Multi-vial discount: buy any 5 peptide vials for 10% off, or any 10 for 20% off. The discount is applied automatically in the cart.</li>
                </ul>
                <p class="text-sm text-muted-foreground leading-relaxed">Full details are in our <a href="{{ route('legal.shipping-policy') }}" class="text-blue-700 hover:underline">shipping policy</a>. For larger research quantities, please <a href="{{ route('contact') }}" class="text-blue-700 hover:underline">contact us</a>.</p>
              </section>

              <!--  Why Choose Research-Chem.uk?  -->
              <section>
                <h2 class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Why Choose Research-Chem.uk?</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Research-Chem.uk supplies research-grade peptides intended for laboratory use. For BPC-157, customers receive:</p>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1 mb-3">
                  <li>≥98.0% HPLC purity specification</li>
                  <li>HPLC purity testing documented on the batch COA</li>
                  <li>Batch-specific COA documentation</li>
                  <li>Lyophilised research material</li>
                  <li>UK dispatch</li>
                  <li>Tracked delivery options</li>
                  <li>Bulk research purchasing options</li>
                </ul>
                <p class="text-sm text-muted-foreground leading-relaxed">The emphasis is on traceability, batch consistency and documentation for laboratory researchers.</p>
              </section>


              <!--  9. FAQs  -->
              <section id="faq" aria-labelledby="faq-heading">
                <h2 id="faq-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">FAQs</h2>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is BPC-157?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">It is a synthetic 15-amino-acid peptide (Body Protection Compound 157) used in laboratory and animal research. See <a href="#what-is-bpc-157" class="text-blue-700 hover:underline">What Is BPC-157?</a> above.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What does the listed product specification mean?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">"10mg" is the amount of BPC-157 in one vial, supplied as a lyophilised (freeze-dried) powder. The purity specification is the minimum HPLC purity a batch must meet, and the COA records the result for the tested batch.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is a Certificate of Analysis available?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Yes. The latest COA (batch BP20250710) is shown in the <a href="#coa" class="text-blue-700 hover:underline">Certificate of Analysis</a> section and on our <a href="{{ route('coa') }}" class="text-blue-700 hover:underline">COA page</a>. You can request a batch-specific COA for your order.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What research has been published on BPC-157?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Most published work uses animal and cell models, such as tendon and ligament transection models in rats. Systematic reviews describe the human evidence as limited and of very low certainty. See <a href="#published-research" class="text-blue-700 hover:underline">Published Research</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How does BPC-157 differ from TB-500?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">They are structurally unrelated peptides with separate research histories. BPC-157 comes from gastric protein research, while TB-500 relates to thymosin β4. See the <a href="#bpc-157-vs-tb-500" class="text-blue-700 hover:underline">comparison</a> above.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What information is available about storage?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The product specification and the batch COA both give storage temperatures; see <a href="#storage-handling" class="text-blue-700 hover:underline">Storage &amp; Handling</a>. Reconstitution guidance is not part of the product documentation.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What are the shipping policies?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">We aim to ship the next working day after payment is verified, and we deliver within the UK only. Delivery costs £6.50 and is free on orders of £50 or more. Read the full <a href="{{ route('legal.shipping-policy') }}" class="text-blue-700 hover:underline">shipping policy</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is BPC-157 approved for medical use?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No. BPC-157 is not a licensed medicine in the UK and is not approved for human or veterinary use. It is sold here for laboratory research only.</p>
                  </div>
                </div>
              </section>

              <!--  10. Research-Use Notice  -->
              <section id="research-use-notice" aria-labelledby="notice-heading" class="flex items-start gap-3 p-4 border border-border text-sm" style="background-color: #fff8e1">
                <i data-lucide="flask-conical" class="w-5 h-5 shrink-0 mt-0.5 text-accent"></i>
                <div class="flex flex-col gap-2 text-muted-foreground">
                  <h2 id="notice-heading" class="text-base font-bold text-accent" style="font-family: var(--font-heading)">Research-Use Notice</h2>
                  <p>BPC-157 is supplied strictly as a research compound for laboratory and in-vitro scientific investigation.</p>
                  <p>It is not intended for human consumption, veterinary use, diagnosis, treatment, prevention of disease, or any other medical or therapeutic purpose.</p>
                  <p>BPC-157 is not presented as an approved medicine, and the preclinical findings described above should not be interpreted as evidence of established safety or effectiveness in humans.</p>
                  <p>Human clinical evidence remains limited, and laboratory or animal findings cannot automatically be applied to human health.</p>
                  <p>Researchers are responsible for ensuring that any use of research compounds complies with applicable legislation, institutional policies, laboratory procedures and relevant regulatory requirements. See our <a href="{{ route('compliance') }}" class="text-blue-700 hover:underline">compliance information</a>.</p>
                  <p><strong class="text-accent">For qualified researchers and controlled laboratory research use only.</strong></p>
                </div>
              </section>

            </div>
