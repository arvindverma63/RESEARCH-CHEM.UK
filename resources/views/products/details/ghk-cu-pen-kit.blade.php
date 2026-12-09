            {{--
              GHK-CU 50mg pen kit detail content. Sources:
              - Kit contents/specification: the supplied packaging image only and product data ($product).
                The box front reads "GHK-CU Pen Kit 50MG"; its banner lists GHK-CU 50mg + BPC-157 10mg +
                TB-500 10mg (70mg listed in total) in one 3ml pen, with 5 × 32G 4mm micro needles.
              - No Certificate of Analysis has been published for this kit (/coa: "available on request"), so
                no purity, impurity, CAS, molecular formula/weight or storage values are stated. The
                component certificates linked below belong to the individual peptides, not to this kit, and
                their values are deliberately not quoted here.
              - Research background and references reuse the verified PubMed records from the GLOW pen kit
                page (re-checked 4 Dec 2026 via NCBI E-utilities).
            --}}
            @php
                $pmid = fn (string $id) => 'https://pubmed.ncbi.nlm.nih.gov/' . $id . '/';
            @endphp
            <div class="mt-12 border-t border-border pt-10 flex flex-col gap-10">

              <!--  Overview  -->
              <section id="overview" aria-labelledby="overview-heading">
                <h2 id="overview-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">GHK-CU 50mg Pen Kit for Laboratory Research</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The Research Chem UK GHK-CU 50mg Pen Kit supplies one 3ml peptide pen and five 32G micro needles (4mm). The packaging lists three ingredients in the pen: <strong class="text-primary">GHK-CU 50mg</strong>, with <strong class="text-primary">BPC-157 10mg</strong> and <strong class="text-primary">TB-500 10mg</strong> as additional ingredients. It is sold strictly as research material for laboratory use.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The "50mg" in the product name refers to the GHK-CU content only. The three listed ingredient amounts add up to 70mg in total. These amounts are taken from the packaging, which does not by itself verify the formulation, ingredient identity or finished-product quality.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">GHK-Cu on its own is available as a <a href="/products/ghk-cu" class="text-blue-700 hover:underline">GHK-CU research vial</a>. The two-vial <a href="/products/glow-ghk-cu-pen-kit" class="text-blue-700 hover:underline">GLOW GHK-CU 70mg Pen Kit</a> lists the same three peptides. All kits are listed on the <a href="{{ route('pen-kits') }}" class="text-blue-700 hover:underline">Pen Kits</a> page.</p>
                <div class="overflow-x-auto">
                  <table class="w-full text-sm border-collapse">
                    <thead>
                      <tr class="bg-card">
                        <th class="text-left p-3 border border-border font-semibold text-primary" colspan="2">Key Product Features</th>
                      </tr>
                    </thead>
                    <tbody>
                      @php
                        $features = [
                          ['GHK-CU content (listed)', '50mg'],
                          ['Additional ingredients (listed)', 'BPC-157 10mg + TB-500 10mg'],
                          ['Total listed ingredient content', '70mg (sum of the amounts printed on the packaging)'],
                          ['Format', 'Peptide pen kit, one 3ml pen'],
                          ['Needles', '5 × 32G micro needles (4mm)'],
                          ['Documentation', 'Certificate of Analysis for the finished kit available on request'],
                          ['Brand', 'Research Chem UK'],
                          ['Application', 'Laboratory research only'],
                          ['Dispatch', 'UK'],
                        ];
                      @endphp
                      @foreach($features as $i => $row)
                        <tr class="{{ $i % 2 === 1 ? 'bg-card' : '' }}">
                          <td class="p-3 border border-border text-muted-foreground font-medium w-1/3">{{ $row[0] }}</td>
                          <td class="p-3 border border-border text-muted-foreground">{{ $row[1] }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </section>

              <!--  Specifications & Kit Contents  -->
              <section id="specifications" aria-labelledby="specs-heading">
                <h2 id="specs-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">GHK-CU Pen Kit Specifications &amp; Contents</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                      <caption class="sr-only">GHK-CU 50mg Pen Kit specifications, as listed on the packaging</caption>
                      <thead>
                        <tr class="bg-card">
                          <th class="text-left p-3 border border-border font-semibold text-primary">Specification</th>
                          <th class="text-left p-3 border border-border font-semibold text-primary">Details</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php
                          $specs = [
                            ['Product', 'GHK-CU Pen Kit'],
                            ['GHK-CU content', '50mg'],
                            ['BPC-157 listed content', '10mg'],
                            ['TB-500 listed content', '10mg'],
                            ['Total listed content', '70mg (sum of the three listed amounts)'],
                            ['Format', 'Peptide pen kit'],
                            ['Pen volume', '3ml'],
                            ['Needle quantity', '5'],
                            ['Needle gauge', '32G'],
                            ['Needle length', '4mm'],
                            ['Brand', 'Research Chem UK'],
                            ['Price', \App\Services\SaleService::displayLabel($product['price'] ?? '£59.50')],
                          ];
                        @endphp
                        @foreach($specs as $i => $row)
                          <tr class="{{ $i % 2 === 1 ? 'bg-card' : '' }}">
                            <th scope="row" class="text-left p-3 border border-border text-muted-foreground font-medium w-2/5 align-top">{{ $row[0] }}</th>
                            <td class="p-3 border border-border text-muted-foreground">{{ $row[1] }}</td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                  <div class="p-5 rounded-xl border border-blue-200 bg-[#f0f7ff]">
                    <h3 class="text-base font-semibold mb-3 text-primary">What's in the Kit</h3>
                    <ul class="text-sm text-muted-foreground leading-relaxed flex flex-col gap-2">
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">1 × 3ml peptide pen</strong>, labelled GHK-CU 50mg; the packaging lists GHK-CU 50mg + BPC-157 10mg + TB-500 10mg</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">5 × 32G micro needles</strong>, 4mm</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span>Presentation box with a printed parts guide, labelled "For Research Purposes Only — Not for Human or Veterinary Use"</span></li>
                    </ul>
                    <p class="text-xs text-muted-foreground leading-relaxed mt-4">Contents are as shown on the kit packaging. The pen cap, needle covers and dose dial shown in the parts guide are parts of the pen and needles, not separate accessories. The packaging image shows the kit's contents only; it does not demonstrate purity, composition or quality. Diluents and other laboratory consumables are not included.</p>
                  </div>
                </div>
              </section>

              <!--  Product Documentation  -->
              <section id="documentation" class="scroll-mt-28" aria-labelledby="docs-heading">
                <h2 id="docs-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Product Documentation</h2>
                <div class="flex items-start gap-3 p-4 rounded-xl border border-blue-200 bg-[#f0f7ff]">
                  <i data-lucide="file-text" class="w-5 h-5 shrink-0 mt-0.5 text-blue-700"></i>
                  <div class="text-sm text-muted-foreground leading-relaxed">
                    <p class="mb-2"><strong class="text-primary">Certificate of Analysis for this kit:</strong> not yet published. It is available on request: <a href="{{ route('contact') }}" class="text-blue-700 hover:underline">contact us</a> with the product name or your order reference. This kit has not been described as independently tested, and this page does not state purity, impurity, molecular weight, molecular formula or CAS number values.</p>
                    <p><strong class="text-primary">Related certificates:</strong> the site publishes certificates for the individual peptides
                      (<a href="/assets/images/coa/coa-ghk-cu.png?v=4" target="_blank" rel="noopener" class="text-blue-700 hover:underline">GHK-Cu</a>,
                      <a href="/assets/images/coa/coa-bpc-157.png?v=4" target="_blank" rel="noopener" class="text-blue-700 hover:underline">BPC-157</a>,
                      <a href="/assets/images/coa/coa-tb-500.png?v=4" target="_blank" rel="noopener" class="text-blue-700 hover:underline">TB-500</a>).
                      These cover the single peptides, <strong>not this pen kit or its blend</strong>, and should not be read as results for this product. <a href="{{ route('coa') }}" class="text-blue-700 hover:underline">All Certificates of Analysis &rarr;</a></p>
                  </div>
                </div>
              </section>

              <!--  What Is GHK-Cu?  -->
              <section id="what-is-ghk-cu" aria-labelledby="what-is-heading">
                <h2 id="what-is-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">What Is GHK-Cu?</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">GHK-Cu is the copper(II) complex of the tripeptide glycyl-L-histidyl-L-lysine (GHK), a peptide first identified in human plasma. It has mainly been studied in cell culture and animal models of collagen production and tissue remodelling, and in gene-expression research.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">GHK-Cu is not a licensed medicine in the UK. For more background, see the <a href="/products/ghk-cu" class="text-blue-700 hover:underline">GHK-Cu product page</a>.</p>
              </section>

              <!--  Additional Listed Ingredients  -->
              <section id="additional-ingredients" aria-labelledby="ingredients-heading">
                <h2 id="ingredients-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Additional Ingredients Listed on the Packaging</h2>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">BPC-157 (10mg listed)</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">BPC-157 (Body Protection Compound 157) is a synthetic 15-amino-acid peptide. It has mainly been studied in animal and cell models of tendon, ligament, vascular and gastrointestinal tissue. See the <a href="/products/bpc-157" class="text-blue-700 hover:underline">BPC-157 product page</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">TB-500 (10mg listed)</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">TB-500 is a synthetic peptide related to thymosin β4, a naturally occurring 43-amino-acid protein that binds actin. In the published literature, TB-500 refers to the N-acetylated fragment LKKTETQ (Ac-LKKTETQ). See the <a href="/products/tb-500" class="text-blue-700 hover:underline">TB-500 product page</a>.</p>
                  </div>
                </div>
                <p class="text-sm text-muted-foreground leading-relaxed mt-4">Neither BPC-157 nor TB-500 is a licensed medicine in the UK.</p>
              </section>

              <!--  Published Research: Scope & Limits  -->
              <section id="published-research" aria-labelledby="research-heading">
                <h2 id="research-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Published Research: Scope &amp; Limits</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-4">The selected PubMed-indexed publications below are labelled by study type. They describe what was studied, not proven effects. Almost all of the research is preclinical (animal or cell studies).</p>

                <h3 class="text-base font-semibold mb-2 text-primary">GHK-Cu</h3>
                <ol class="text-sm text-muted-foreground leading-relaxed list-decimal list-inside flex flex-col gap-3 mb-5">
                  <li>
                    <a href="{{ $pmid('4349963') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Pickart L, Thaler MM (1973)</a>, <em>Nature New Biology</em>.
                    <span class="block pl-5">In-vitro study: identification of a tripeptide in human serum, tested on cultured liver cells.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('3169264') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Maquart FX et al. (1988)</a>, <em>FEBS Letters</em>.
                    <span class="block pl-5">In-vitro study: collagen synthesis in cultured fibroblasts exposed to the GHK-Cu complex.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('29986520') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Pickart L, Margolina A (2018)</a>, <em>International Journal of Molecular Sciences</em>.
                    <span class="block pl-5">Narrative review: summarises earlier GHK-Cu studies and gene-expression data, written by researchers associated with GHK.</span>
                  </li>
                </ol>

                <h3 class="text-base font-semibold mb-2 text-primary">BPC-157</h3>
                <ol class="text-sm text-muted-foreground leading-relaxed list-decimal list-inside flex flex-col gap-3 mb-5">
                  <li>
                    <a href="{{ $pmid('14554208') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Staresinic M et al. (2003)</a>, <em>Journal of Orthopaedic Research</em>.
                    <span class="block pl-5">Animal and in-vitro study: rat Achilles tendon transection model, plus cultured tendocytes.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('40756949') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Vasireddi N et al. (2025)</a>, <em>HSS Journal</em>.
                    <span class="block pl-5">Systematic review: of 36 included studies, 35 were preclinical and 1 was clinical. The authors found no clinical safety data.</span>
                  </li>
                </ol>

                <h3 class="text-base font-semibold mb-2 text-primary">TB-500 and thymosin β4</h3>
                <ol class="text-sm text-muted-foreground leading-relaxed list-decimal list-inside flex flex-col gap-3 mb-5">
                  <li>
                    <a href="{{ $pmid('10469335') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Malinda KM et al. (1999)</a>, <em>Journal of Investigative Dermatology</em>.
                    <span class="block pl-5">Animal and in-vitro study of full-length thymosin β4 (not TB-500): rat wound model, plus a keratinocyte migration assay.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('23084823') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Ho EN et al. (2012)</a>, <em>Journal of Chromatography A</em>.
                    <span class="block pl-5">Analytical method study: detection of TB-500 and its metabolites in horse urine and plasma for doping control.</span>
                  </li>
                </ol>

                <h3 class="text-base font-semibold mb-2 text-primary">Limits of the evidence</h3>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                  <li><strong>We are not aware of any published research on the combination of GHK-Cu, BPC-157 and TB-500.</strong> Findings on the individual peptides should not be read as evidence for this combination or for the pen format.</li>
                  <li>Much of the thymosin β4 literature studies the full 43-amino-acid protein, not the short TB-500 fragment.</li>
                  <li>The research is mostly in cells and animals, and it does not establish safety or effectiveness for any human or veterinary use.</li>
                  <li>Researchers should read the original publications for full methods, results and limitations.</li>
                </ul>
              </section>

              <!--  Kit Format  -->
              <section id="kit-format" aria-labelledby="format-heading">
                <h2 id="format-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Pen Kit Format</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">This kit supplies the listed ingredients in a single 3ml pen with five micro needles. The <a href="/products/glow-ghk-cu-pen-kit" class="text-blue-700 hover:underline">GLOW GHK-CU 70mg Pen Kit</a> lists the same three peptides split across two vials with two pens. Laboratories may use the pen format to study delivery-volume consistency and handling.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">The pen format does not change the research-only status of the product.</p>
              </section>

              <!--  Storage & Handling  -->
              <section id="storage-handling" aria-labelledby="storage-heading">
                <h2 id="storage-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Storage &amp; Handling</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">No manufacturer storage or stability documentation for this kit has been published yet, so this page does not state storage temperatures. Manufacturer storage information is available on request from <a href="{{ route('contact') }}" class="text-blue-700 hover:underline">our team</a>.</p>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                  <li>Keep the pen and needles sealed in their packaging until use.</li>
                  <li>Dispose of used needles in a sharps container, following your laboratory's procedures.</li>
                  <li>Follow your own validated laboratory procedures for storage and handling.</li>
                </ul>
              </section>

              <!--  FAQs  -->
              <section id="faq" aria-labelledby="faq-heading">
                <h2 id="faq-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">GHK-CU Pen Kit FAQs</h2>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is included in the GHK-CU pen kit?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">One 3ml peptide pen and five 32G micro needles (4mm). See <a href="#specifications" class="text-blue-700 hover:underline">Specifications &amp; Contents</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Does the pen contain only GHK-CU?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No. The packaging lists GHK-CU 50mg plus BPC-157 10mg and TB-500 10mg, 70mg in total. The "50mg" in the name refers to the GHK-CU content. For GHK-Cu on its own, see the <a href="/products/ghk-cu" class="text-blue-700 hover:underline">GHK-CU research vial</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How is this different from the GLOW GHK-CU 70mg Pen Kit?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Both list the same three peptides in the same amounts. This kit supplies them in one 3ml pen with five needles; the <a href="/products/glow-ghk-cu-pen-kit" class="text-blue-700 hover:underline">GLOW kit</a> uses two 2.5ml vials, two pens, 12 needles and alcohol wipes.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How much does the kit cost?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The GHK-CU 50mg Pen Kit is {{ \App\Services\SaleService::displayLabel($product['price'] ?? '£59.50') }}. UK delivery is free on orders of £50 or more.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is there a Certificate of Analysis?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">A COA for this kit has not yet been published and is available on request. Certificates for the individual peptides are published, but they do not cover this kit. See <a href="#documentation" class="text-blue-700 hover:underline">Product Documentation</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is GHK-Cu a licensed medicine in the UK?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No, and neither are BPC-157 or TB-500. This kit is sold as research material for laboratory use only.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How should the kit be stored?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Manufacturer storage information has not been published yet and is available on request. See <a href="#storage-handling" class="text-blue-700 hover:underline">Storage &amp; Handling</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What are the shipping policies?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">We aim to ship the next working day after payment is verified, and we deliver within the UK only. Delivery costs £6.50 and is free on orders of £50 or more. Read the full <a href="{{ route('legal.shipping-policy') }}" class="text-blue-700 hover:underline">shipping policy</a>.</p>
                  </div>
                </div>
                <p class="text-sm text-muted-foreground leading-relaxed" style="margin-top: 1.25rem;">More questions? See our <a href="{{ route('faq') }}#pen-kits" class="text-blue-700 hover:underline">Pen Kit FAQ</a>.</p>
              </section>

              <!--  Research-Use Notice  -->
              <section id="research-use-notice" aria-labelledby="notice-heading" class="flex items-start gap-3 p-4 border border-border text-sm" style="background-color: #fff8e1">
                <i data-lucide="flask-conical" class="w-5 h-5 shrink-0 mt-0.5 text-accent"></i>
                <div class="flex flex-col gap-2 text-muted-foreground">
                  <h2 id="notice-heading" class="text-base font-bold text-accent" style="font-family: var(--font-heading)">Research-Use Notice</h2>
                  <p>The Research Chem UK GHK-CU 50mg Pen Kit is supplied strictly for laboratory and analytical research. It is not intended for human or veterinary administration, diagnosis, treatment, prevention of disease or use as a therapeutic product, and the pen format does not change this. No claims are made about human benefits or medical effectiveness.</p>
                  <p>Researchers are responsible for ensuring that handling, storage, use and disposal comply with applicable laboratory, institutional and regulatory requirements. See our <a href="{{ route('compliance') }}" class="text-blue-700 hover:underline">compliance information</a>.</p>
                  <p><strong class="text-accent">For laboratory research only. Not for human or veterinary use.</strong></p>
                </div>
              </section>

            </div>
