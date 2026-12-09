            {{--
              GLOW GHK-CU pen kit detail content. Sources:
              - Kit contents/specification: product data ($product), the kit contents list and the product
                subtitle (GHK-CU 50mg + BPC-157 10mg + TB-500 10mg; 2 × 35mg vials).
              - COA tables: /assets/images/coa/coa-ghk-cu.png, coa-bpc-157.png and coa-tb-500.png
                (update together). These are certificates for the individual peptides, not for the blended vials.
              - The GHK-Cu certificate's formula, molecular weight and CAS number are wrong (the weight and CAS
                match the supplier's Retatrutide certificate), and the TB-500 certificate's identity fields are
                internally inconsistent, so only purity, dates and storage values are quoted from those two.
              - Research references: PubMed records (PMIDs below), verified Dec 2026.
            --}}
            @php
                $pmid = fn (string $id) => 'https://pubmed.ncbi.nlm.nih.gov/' . $id . '/';
            @endphp
            <div class="mt-12 border-t border-border pt-10 flex flex-col gap-10">

              <!--  Overview  -->
              <section id="overview" aria-labelledby="overview-heading">
                <h2 id="overview-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">GLOW 70mg Pen Kit for Laboratory Research</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">This kit contains 70mg of the GLOW blend, made up of 50mg <a href="/products/ghk-cu" class="text-blue-700 hover:underline">GHK-Cu</a>, 10mg <a href="/products/bpc-157" class="text-blue-700 hover:underline">BPC-157</a> and 10mg <a href="/products/tb-500" class="text-blue-700 hover:underline">TB-500</a>, supplied in two filled vials of 35mg each. It comes with two micro-needle injector pens, needles and alcohol wipes as listed in the kit contents, and is sold strictly as research material for laboratory use. The same blend is also available as a <a href="/products/glow-ghk-cu" class="text-blue-700 hover:underline">GLOW GHK-CU research vial</a>.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Other kits in the range are the <a href="/products/retatrutide-pen-kit" class="text-blue-700 hover:underline">Retatrutide 40mg pen kit</a> and the <a href="/products/wolverine-pen-kit" class="text-blue-700 hover:underline">Wolverine 20mg pen kit</a>. All kits are listed on the <a href="{{ route('pen-kits') }}" class="text-blue-700 hover:underline">Pen Kits</a> page.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The latest Certificates of Analysis for the three peptides report HPLC purity results of 99.6% for GHK-Cu, 99.18% for BPC-157 (batch BP20250710) and 99.2% for TB-500. All three certificates give a purity specification of ≥98.0%.</p>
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
                          ['Formulation', 'GLOW blend: GHK-Cu 50mg + BPC-157 10mg + TB-500 10mg'],
                          ['Total Peptide Content', '70mg (2 vials × 35mg)'],
                          ['Purity specification', '≥98.0% per component (HPLC), as stated on all three certificates'],
                          ['GHK-Cu Purity (latest COA result)', '99.6% (HPLC)'],
                          ['BPC-157 Purity (latest COA result)', '99.18% (HPLC, batch BP20250710)'],
                          ['TB-500 Purity (latest COA result)', '99.2% (HPLC)'],
                          ['Format', 'Peptide pen kit'],
                          ['Testing', 'HPLC analysis, documented on the component COAs'],
                          ['Documentation', 'Component Certificates of Analysis (see below)'],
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

              <!--  Certificates of Analysis (values transcribed from coa-ghk-cu.png, coa-bpc-157.png and coa-tb-500.png — update together with those files)  -->
              <section id="coa" class="scroll-mt-28" aria-labelledby="coa-heading">
                <h2 id="coa-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Certificates of Analysis</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-5">The three certificates below are the most recently published COAs for the individual peptides in the GLOW blend. They are certificates for GHK-Cu, BPC-157 and TB-500 on their own, <strong>not for the blended kit vials</strong>. The details are taken directly from each certificate.</p>

                <div class="flex flex-col gap-8">
                  {{-- GHK-Cu --}}
                  <div class="flex flex-col sm:flex-row gap-6 items-start">
                    <a href="/assets/images/coa/coa-ghk-cu.png?v=4" target="_blank" rel="noopener" class="block shrink-0 w-40 sm:w-48 border border-border rounded-lg overflow-hidden bg-white shadow-xs hover:shadow-md transition-shadow" aria-label="Open the full GHK-Cu Certificate of Analysis (opens in a new tab)">
                      <img src="/assets/images/coa/coa-ghk-cu-thumb.webp" alt="GHK-Cu Certificate of Analysis, test date 22 May 2026" width="360" height="450" loading="lazy" decoding="async" class="w-full h-auto">
                    </a>
                    <div class="flex-1 min-w-0">
                      <h3 class="text-base font-semibold mb-3 text-primary">GHK-Cu component</h3>
                      <div class="overflow-x-auto mb-3">
                        <table class="w-full text-sm border-collapse">
                          <caption class="sr-only">Details from the GHK-Cu Certificate of Analysis</caption>
                          <tbody>
                            @php
                              $coaGhk = [
                                ['Issued by', 'Changsha DuoLe Technology Co., Ltd.'],
                                ['Batch number', 'Not shown on the certificate'],
                                ['Manufacture date', '15 May 2026'],
                                ['Test date', '22 May 2026'],
                                ['Report date', '22 May 2026'],
                                ['HPLC purity result', '99.6% (specification on certificate: ≥98.0%)'],
                                ['Total impurities (HPLC)', '0.4% (specification: ≤2.0%)'],
                                ['Largest single impurity (HPLC)', '0.2% (specification: ≤1.0%)'],
                                ['Storage stated on COA', '−15 °C to −25 °C'],
                              ];
                            @endphp
                            @foreach($coaGhk as $i => $row)
                              <tr class="{{ $i % 2 === 1 ? 'bg-card' : '' }}">
                                <th scope="row" class="text-left p-3 border border-border text-muted-foreground font-medium w-2/5 align-top">{{ $row[0] }}</th>
                                <td class="p-3 border border-border text-muted-foreground">{{ $row[1] }}</td>
                              </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                      <a href="/assets/images/coa/coa-ghk-cu.png?v=4" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-bold text-white bg-[#0052a3] hover:bg-[#003d7a] transition-colors">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        <span>View GHK-Cu COA</span>
                      </a>
                    </div>
                  </div>

                  {{-- BPC-157 --}}
                  <div class="flex flex-col sm:flex-row gap-6 items-start">
                    <a href="/assets/images/coa/coa-bpc-157.png?v=4" target="_blank" rel="noopener" class="block shrink-0 w-40 sm:w-48 border border-border rounded-lg overflow-hidden bg-white shadow-xs hover:shadow-md transition-shadow" aria-label="Open the full BPC-157 Certificate of Analysis (opens in a new tab)">
                      <img src="/assets/images/coa/coa-bpc-157-thumb.webp" alt="BPC-157 Certificate of Analysis for batch BP20250710" width="360" height="480" loading="lazy" decoding="async" class="w-full h-auto">
                    </a>
                    <div class="flex-1 min-w-0">
                      <h3 class="text-base font-semibold mb-3 text-primary">BPC-157 component</h3>
                      <div class="overflow-x-auto mb-3">
                        <table class="w-full text-sm border-collapse">
                          <caption class="sr-only">Details from the BPC-157 Certificate of Analysis</caption>
                          <tbody>
                            @php
                              $coaBpc = [
                                ['Batch number', 'BP20250710'],
                                ['Manufacture date', '10 July 2025'],
                                ['Report date', '11 July 2025'],
                                ['Test method', 'HPLC (purity); retention time against reference standard (identification)'],
                                ['HPLC purity result', '99.18% (specification: not less than 98.0%)'],
                              ];
                            @endphp
                            @foreach($coaBpc as $i => $row)
                              <tr class="{{ $i % 2 === 1 ? 'bg-card' : '' }}">
                                <th scope="row" class="text-left p-3 border border-border text-muted-foreground font-medium w-2/5 align-top">{{ $row[0] }}</th>
                                <td class="p-3 border border-border text-muted-foreground">{{ $row[1] }}</td>
                              </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                      <a href="/assets/images/coa/coa-bpc-157.png?v=4" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-bold text-white bg-[#0052a3] hover:bg-[#003d7a] transition-colors">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        <span>View BPC-157 COA</span>
                      </a>
                    </div>
                  </div>

                  {{-- TB-500 --}}
                  <div class="flex flex-col sm:flex-row gap-6 items-start">
                    <a href="/assets/images/coa/coa-tb-500.png?v=4" target="_blank" rel="noopener" class="block shrink-0 w-40 sm:w-48 border border-border rounded-lg overflow-hidden bg-white shadow-xs hover:shadow-md transition-shadow" aria-label="Open the full TB-500 Certificate of Analysis (opens in a new tab)">
                      <img src="/assets/images/coa/coa-tb-500-thumb.webp" alt="TB-500 Certificate of Analysis, test date 22 May 2026" width="360" height="431" loading="lazy" decoding="async" class="w-full h-auto">
                    </a>
                    <div class="flex-1 min-w-0">
                      <h3 class="text-base font-semibold mb-3 text-primary">TB-500 component</h3>
                      <div class="overflow-x-auto mb-3">
                        <table class="w-full text-sm border-collapse">
                          <caption class="sr-only">Details from the TB-500 Certificate of Analysis</caption>
                          <tbody>
                            @php
                              $coaTb = [
                                ['Issued by', 'Changsha DuoLe Technology Co., Ltd.'],
                                ['Batch number', 'Not shown on the certificate'],
                                ['Manufacture date', '15 May 2026'],
                                ['Test date', '22 May 2026'],
                                ['Report date', '22 May 2026'],
                                ['HPLC purity result', '99.2% (specification on certificate: ≥98.0%)'],
                                ['Total impurities (HPLC)', '0.6% (specification: ≤2.0%)'],
                                ['Storage stated on COA', '−15 °C to −25 °C'],
                              ];
                            @endphp
                            @foreach($coaTb as $i => $row)
                              <tr class="{{ $i % 2 === 1 ? 'bg-card' : '' }}">
                                <th scope="row" class="text-left p-3 border border-border text-muted-foreground font-medium w-2/5 align-top">{{ $row[0] }}</th>
                                <td class="p-3 border border-border text-muted-foreground">{{ $row[1] }}</td>
                              </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                      <a href="/assets/images/coa/coa-tb-500.png?v=4" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-bold text-white bg-[#0052a3] hover:bg-[#003d7a] transition-colors">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        <span>View TB-500 COA</span>
                      </a>
                    </div>
                  </div>
                </div>

                <p class="text-xs text-muted-foreground leading-relaxed mt-5">A batch-specific COA for your order can be requested by <a href="{{ route('contact') }}" class="text-blue-700 hover:underline">contacting us</a> with your order reference. <a href="{{ route('coa') }}" class="text-blue-700 hover:underline">All Certificates of Analysis &rarr;</a></p>
              </section>

              <!--  What Is GLOW?  -->
              <section id="what-is-glow" aria-labelledby="what-is-heading">
                <h2 id="what-is-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">What Is the GLOW Blend?</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">"GLOW" is a product name for a blend of three chemically distinct research peptides: 50mg GHK-Cu, 10mg BPC-157 and 10mg TB-500, 70mg in total. It is not a single compound and has no scientific or regulatory name of its own. In this kit the blend is divided between two vials of 35mg each.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3"><strong class="text-primary">GHK-Cu</strong> is the copper(II) complex of the tripeptide glycyl-L-histidyl-L-lysine (GHK), a peptide first identified in human plasma. PubChem lists it under CAS 89030-95-5. It has mainly been studied in cell culture and animal models of collagen production and tissue remodelling. See the <a href="/products/ghk-cu" class="text-blue-700 hover:underline">GHK-Cu product page</a>.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3"><strong class="text-primary">BPC-157</strong> (Body Protection Compound 157) is a synthetic 15-amino-acid peptide. It has mainly been studied in animal and cell models of tendon, ligament, vascular and gastrointestinal tissue. See the <a href="/products/bpc-157" class="text-blue-700 hover:underline">BPC-157 product page</a>.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3"><strong class="text-primary">TB-500</strong> is a synthetic peptide related to thymosin β4, a naturally occurring 43-amino-acid protein that binds actin. In the published literature, TB-500 refers to the N-acetylated fragment LKKTETQ (Ac-LKKTETQ), which corresponds to the actin-binding region of thymosin β4. See the <a href="/products/tb-500" class="text-blue-700 hover:underline">TB-500 product page</a>.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">None of the three peptides is a licensed medicine in the UK, and none has a marketing authorisation for human or veterinary use.</p>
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
                    <span class="block pl-5">Narrative review: summarises earlier GHK-Cu studies and gene-expression data. It is a review written by researchers associated with GHK, not new experimental work.</span>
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
                    <span class="block pl-5">Animal and in-vitro study of full-length thymosin β4 (not TB-500): rat full-thickness wound model, plus a keratinocyte migration assay.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('23084823') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Ho EN et al. (2012)</a>, <em>Journal of Chromatography A</em>.
                    <span class="block pl-5">Analytical method study: detection of TB-500 (N-acetylated LKKTETQ) and its metabolites in horse urine and plasma for doping control.</span>
                  </li>
                </ol>

                <h3 class="text-base font-semibold mb-2 text-primary">Limits of the evidence</h3>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                  <li><strong>We are not aware of any published research on the combination of GHK-Cu, BPC-157 and TB-500.</strong> Findings on the individual peptides should not be read as evidence for the GLOW blend or for the pen format.</li>
                  <li>Much of the thymosin β4 literature studies the full 43-amino-acid protein, not the short TB-500 fragment. Results for one do not automatically apply to the other.</li>
                  <li>The research is mostly in cells and animals. Human evidence for BPC-157 is very limited, and no clinical safety data were found in the 2025 systematic review.</li>
                  <li>Researchers should read the original publications for full methods, results and limitations.</li>
                </ul>
              </section>

              <!--  Kit Format  -->
              <section id="kit-format" aria-labelledby="format-heading">
                <h2 id="format-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Pen Kit Format</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The pen kit supplies the blend in two filled vials together with two mechanical pen devices and accessories, as an alternative to a <a href="/products/glow-ghk-cu" class="text-blue-700 hover:underline">standard research vial</a>. Laboratories may use the format to study delivery-volume consistency and handling alongside the formulation itself.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">The pen format does not change the research-only status of the product.</p>
              </section>

              <!--  Storage & Handling  -->
              <section id="storage-handling" aria-labelledby="storage-heading">
                <h2 id="storage-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Storage &amp; Handling</h2>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1 mb-3">
                  @if(!empty($product['storage']))
                    <li>Product specification: {{ $product['storage'] }}.</li>
                  @endif
                  <li>Storage range on the GHK-Cu COA: −15 °C to −25 °C.</li>
                  <li>Storage range on the BPC-157 COA: −10 °C to −25 °C.</li>
                  <li>Storage range on the TB-500 COA: −15 °C to −25 °C.</li>
                  <li>Keep the vials sealed until use.</li>
                </ul>
                <p class="text-sm text-muted-foreground leading-relaxed">The COA storage ranges apply to the individual peptides. The product documentation does not include stability data for the blended vials, reconstitution instructions or stability after opening. Researchers should follow their own validated laboratory procedures. Laboratory diluents such as <a href="/products/bacteriostatic-water" class="text-blue-700 hover:underline">bacteriostatic water</a> are listed as separate products.</p>
              </section>

              <!--  FAQs  -->
              <section id="faq" aria-labelledby="faq-heading">
                <h2 id="faq-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">FAQs</h2>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is the GLOW blend?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">It is a 70mg blend of three research peptides: 50mg GHK-Cu, 10mg BPC-157 and 10mg TB-500. See <a href="#what-is-glow" class="text-blue-700 hover:underline">What Is the GLOW Blend?</a></p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is included in the pen kit?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The kit contents are listed at the top of this page: two 2.5ml filled vials of 35mg each (70mg in total), two micro-needle injector pens, needles and alcohol wipes. Multi-kit bundles are available at the prices shown.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is there a Certificate of Analysis?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Yes, one for each peptide: GHK-Cu (test date 22 May 2026, HPLC purity 99.6%), BPC-157 (batch BP20250710, HPLC purity 99.18%) and TB-500 (test date 22 May 2026, HPLC purity 99.2%). They are certificates for the individual peptides, not for the blended vials. See <a href="#coa" class="text-blue-700 hover:underline">Certificates of Analysis</a> and our <a href="{{ route('coa') }}" class="text-blue-700 hover:underline">COA page</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Has this three-peptide combination been studied?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">We are not aware of any published research on the combination. The published studies cover each peptide on its own, mostly in cell and animal models. See <a href="#published-research" class="text-blue-700 hover:underline">Published Research</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is GHK-Cu?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">GHK-Cu is the copper complex of the tripeptide glycyl-L-histidyl-L-lysine. It makes up 50mg of the 70mg GLOW blend. It is also sold on its own as a <a href="/products/ghk-cu" class="text-blue-700 hover:underline">GHK-Cu research vial</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Are GHK-Cu, BPC-157 or TB-500 approved medicines?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No. None of them is a licensed medicine in the UK. This kit is sold as research material for laboratory use only.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How should the kit be stored?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">See <a href="#storage-handling" class="text-blue-700 hover:underline">Storage &amp; Handling</a> for the temperatures given in the product specification and on each certificate.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What are the shipping policies?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">We aim to ship the next working day after payment is verified, and we deliver within the UK only. Delivery costs £6.50 and is free on orders of £50 or more. Read the full <a href="{{ route('legal.shipping-policy') }}" class="text-blue-700 hover:underline">shipping policy</a>.</p>
                  </div>
                </div>
                <p class="text-sm text-muted-foreground leading-relaxed" style="margin-top: 1.25rem;">More questions about contents, certificates, multi-kit prices and delivery? See our <a href="{{ route('faq') }}#pen-kits" class="text-blue-700 hover:underline">Pen Kit FAQ</a>.</p>
              </section>

              <!--  Research-Use Notice  -->
              <section id="research-use-notice" aria-labelledby="notice-heading" class="flex items-start gap-3 p-4 border border-border text-sm" style="background-color: #fff8e1">
                <i data-lucide="flask-conical" class="w-5 h-5 shrink-0 mt-0.5 text-accent"></i>
                <div class="flex flex-col gap-2 text-muted-foreground">
                  <h2 id="notice-heading" class="text-base font-bold text-accent" style="font-family: var(--font-heading)">Research-Use Notice</h2>
                  <p>Research-Chem.uk GLOW pen kits are supplied strictly for laboratory and analytical research. They are not intended for human or veterinary administration, diagnosis, treatment, prevention of disease or use as a therapeutic product, and the pen format does not change this.</p>
                  <p>Researchers should establish their own validated experimental protocols, appropriate controls and analytical endpoints according to the requirements of their laboratory or institution. See our <a href="{{ route('compliance') }}" class="text-blue-700 hover:underline">compliance information</a>.</p>
                  <p><strong class="text-accent">For laboratory research only. Not for human or veterinary use.</strong></p>
                </div>
              </section>

            </div>
