            {{--
              Retatrutide pen kit detail content. Sources:
              - Kit contents/specification: product data ($product) and the kit contents list.
              - COA table: /assets/images/coa/coa-retatrutide.png (update together).
              - Research references: PubMed records (PMIDs below), verified Dec 2026.
              - Regulatory status: retatrutide is investigational; tirzepatide is a UK prescription-only
                medicine (Mounjaro). Re-check both before editing this page.
            --}}
            @php
                $pmid = fn (string $id) => 'https://pubmed.ncbi.nlm.nih.gov/' . $id . '/';
            @endphp
            <div class="mt-12 border-t border-border pt-10 flex flex-col gap-10">

              <!--  Overview  -->
              <section id="overview" aria-labelledby="overview-heading">
                <h2 id="overview-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Retatrutide 40mg Pen Kit for Laboratory Research</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">This kit contains 40mg of retatrutide in a filled vial, supplied with a micro-needle injector pen, needles and alcohol wipes as listed in the kit contents. It is sold strictly as research material for laboratory use. Retatrutide is also available on its own as a <a href="/products/retatrutide" class="text-blue-700 hover:underline">40mg research vial</a>.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Other kits in the range are the <a href="/products/wolverine-pen-kit" class="text-blue-700 hover:underline">Wolverine (BPC-157 and TB-500) pen kit</a> and the <a href="/products/glow-ghk-cu-pen-kit" class="text-blue-700 hover:underline">GLOW GHK-CU pen kit</a>. All kits are listed on the <a href="{{ route('pen-kits') }}" class="text-blue-700 hover:underline">Pen Kits</a> page.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The purity specification for our 40mg retatrutide is {{ $product['purity'] ?? '≥99.0% (HPLC)' }}, and the latest Certificate of Analysis (test date 22 May 2026) reports an HPLC purity result of 99.6%.</p>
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
                          ['Compound', 'Retatrutide (LY3437943)'],
                          ['Total Peptide Content', '40mg'],
                          ['Purity specification', $product['purity'] ?? '≥99.0% (HPLC)'],
                          ['Latest COA result', '99.6% (HPLC), test date 22 May 2026'],
                          ['Receptor Targets', 'GIP, GLP-1, Glucagon (triple agonist)'],
                          ['Format', 'Peptide pen kit'],
                          ['Testing', 'HPLC analysis, documented on the COA'],
                          ['Documentation', 'Batch-specific Certificate of Analysis (COA)'],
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

              <!--  Certificate of Analysis (values transcribed from /assets/images/coa/coa-retatrutide.png — update together with that file)  -->
              <section id="coa" class="scroll-mt-28" aria-labelledby="coa-heading">
                <h2 id="coa-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Certificate of Analysis</h2>
                <div class="flex flex-col sm:flex-row gap-6 items-start">
                  <a href="/assets/images/coa/coa-retatrutide.png?v=4" target="_blank" rel="noopener" class="block shrink-0 w-40 sm:w-48 border border-border rounded-lg overflow-hidden bg-white shadow-xs hover:shadow-md transition-shadow" aria-label="Open the full Retatrutide Certificate of Analysis (opens in a new tab)">
                    <img src="/assets/images/coa/coa-retatrutide-thumb.webp" alt="Retatrutide Certificate of Analysis, test date 22 May 2026" width="360" height="394" loading="lazy" decoding="async" class="w-full h-auto">
                  </a>
                  <div class="flex-1 min-w-0">
                    <p class="text-sm text-muted-foreground leading-relaxed mb-4">This is the most recently published Certificate of Analysis for Retatrutide. The details below are taken directly from the certificate.</p>
                    <div class="overflow-x-auto mb-4">
                      <table class="w-full text-sm border-collapse">
                        <caption class="sr-only">Details from the Retatrutide Certificate of Analysis</caption>
                        <tbody>
                          @php
                            $coaRows = [
                              ['Issued by', 'Changsha DuoLe Technology Co., Ltd.'],
                              ['Manufacture date', '15 May 2026'],
                              ['Test date', '22 May 2026'],
                              ['Report date', '22 May 2026'],
                              ['Test method', 'HPLC (purity and related substances)'],
                              ['HPLC purity result', '99.6% (specification on certificate: ≥98.0%)'],
                              ['Total impurities (HPLC)', '0.4% (specification: ≤2.0%)'],
                              ['Storage stated on COA', '−15 °C to −25 °C'],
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
                      <a href="/assets/images/coa/coa-retatrutide.png?v=4" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-bold text-white bg-[#0052a3] hover:bg-[#003d7a] transition-colors">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        <span>View full COA</span>
                      </a>
                      <a href="{{ route('coa') }}" class="text-sm font-semibold text-blue-700 hover:underline">All Certificates of Analysis &rarr;</a>
                    </div>
                    <p class="text-xs text-muted-foreground leading-relaxed mt-3">The certificate does not show a batch number. A batch-specific COA for your order can be requested by <a href="{{ route('contact') }}" class="text-blue-700 hover:underline">contacting us</a> with your order reference.</p>
                  </div>
                </div>
              </section>

              <!--  What Is Retatrutide?  -->
              <section id="what-is-retatrutide" aria-labelledby="what-is-heading">
                <h2 id="what-is-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">What Is Retatrutide?</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Retatrutide (development code LY3437943) is a synthetic peptide developed by Eli Lilly and Company. It is a single molecule designed to activate three hormone receptors: the GIP (glucose-dependent insulinotropic polypeptide) receptor, the GLP-1 (glucagon-like peptide-1) receptor and the glucagon receptor. For this reason it is often described as a "triple agonist".</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">GIP and GLP-1 are incretin hormones involved in glucose-dependent insulin release and appetite signalling. Glucagon has a role in regulating glucose availability and energy metabolism. Retatrutide is studied to understand how activating all three pathways in one molecule differs from activating one or two of them.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">Retatrutide is an <strong>investigational compound</strong>. It is not a licensed medicine in the UK and has no marketing authorisation for human or veterinary use. The material sold here is a research chemical and is not the product used in clinical trials.</p>
              </section>

              <!--  Published Research: Scope & Limits  -->
              <section id="published-research" aria-labelledby="research-heading">
                <h2 id="research-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Published Research: Scope &amp; Limits</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-4">Retatrutide has been studied in preclinical work and in sponsored clinical trials. The selected PubMed-indexed publications below are labelled by study type. They describe the trial design, not the results.</p>
                <ol class="text-sm text-muted-foreground leading-relaxed list-decimal list-inside flex flex-col gap-3 mb-5">
                  <li>
                    <a href="{{ $pmid('35985340') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Coskun T et al. (2022)</a>, <em>Cell Metabolism</em>.
                    <span class="block pl-5">Preclinical and phase 1 study: discovery and pharmacology of LY3437943 in mouse models, plus a single-ascending-dose study in humans.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('36354040') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Urva S et al. (2022)</a>, <em>The Lancet</em>.
                    <span class="block pl-5">Phase 1b randomised trial: 72 adults with type 2 diabetes, multiple ascending doses over 12 weeks.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('37366315') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Jastreboff AM et al. (2023)</a>, <em>New England Journal of Medicine</em>.
                    <span class="block pl-5">Phase 2 randomised, placebo-controlled trial: 338 adults with obesity or overweight, 48 weeks.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('37385280') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Rosenstock J et al. (2023)</a>, <em>The Lancet</em>.
                    <span class="block pl-5">Phase 2 randomised, placebo- and active-controlled trial: 281 adults with type 2 diabetes, 36 weeks.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('42814954') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Jastreboff AM et al. (2026)</a>, <em>New England Journal of Medicine</em>.
                    <span class="block pl-5">Phase 3 randomised, placebo-controlled trial (TRIUMPH-1): 2,339 adults with obesity without diabetes, 80 weeks.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('42810372') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Bellido V et al. (2026)</a>, <em>The Lancet</em>.
                    <span class="block pl-5">Phase 3 randomised, placebo-controlled trial (TRIUMPH-2): 1,152 adults with obesity and type 2 diabetes.</span>
                  </li>
                </ol>
                <h3 class="text-base font-semibold mb-2 text-primary">Limits of the evidence</h3>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                  <li>The clinical trials used the sponsor's own pharmaceutical product under controlled trial conditions. Their findings do not describe the properties, safety or effects of research-grade material.</li>
                  <li>Retatrutide remains investigational, and trial results do not amount to regulatory approval.</li>
                  <li>Researchers should read the original publications for full methods, results, adverse events and limitations.</li>
                </ul>
              </section>

              <!--  Retatrutide vs Tirzepatide  -->
              <section id="retatrutide-vs-tirzepatide" aria-labelledby="vs-heading">
                <h2 id="vs-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Retatrutide vs Tirzepatide</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-4">Retatrutide and <a href="/products/tirzepatide" class="text-blue-700 hover:underline">tirzepatide</a> are both incretin-based peptides developed by Eli Lilly. The main research difference is the number of receptors each one targets. The table compares them as research compounds and does not suggest that either is more effective.</p>
                <div class="overflow-x-auto mb-4">
                  <table class="w-full text-sm border-collapse">
                    <caption class="sr-only">Comparison of retatrutide and tirzepatide</caption>
                    <thead>
                      <tr class="bg-card">
                        <th scope="col" class="text-left p-3 border border-border font-semibold text-primary">Feature</th>
                        <th scope="col" class="text-left p-3 border border-border font-semibold text-primary">Retatrutide</th>
                        <th scope="col" class="text-left p-3 border border-border font-semibold text-primary">Tirzepatide</th>
                      </tr>
                    </thead>
                    <tbody>
                      @php
                        $vsRows = [
                          ['Receptor targets', 'GIP, GLP-1 and glucagon (triple agonist)', 'GIP and GLP-1 (dual agonist)'],
                          ['Clinical development', 'Phase 3 trials published 2026 (TRIUMPH-1, TRIUMPH-2)', 'Phase 3 trials published from 2022 (e.g. SURMOUNT-1)'],
                          ['UK regulatory status', 'Investigational; not a licensed medicine', 'Prescription-only medicine (Mounjaro)'],
                          ['Products on this site', 'Research-grade material only', 'Research-grade material only, not the licensed medicine'],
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
                <p class="text-sm text-muted-foreground leading-relaxed">Tirzepatide reference: <a href="{{ $pmid('35658024') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Jastreboff AM et al. (2022)</a>, <em>New England Journal of Medicine</em>, a phase 3 randomised trial (SURMOUNT-1) in 2,539 adults with obesity or overweight. Retatrutide is also available as a <a href="/products/retatrutide" class="text-blue-700 hover:underline">40mg research vial</a>.</p>
              </section>

              <!--  Storage & Handling  -->
              <section id="storage-handling" aria-labelledby="storage-heading">
                <h2 id="storage-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Storage &amp; Handling</h2>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1 mb-3">
                  @if(!empty($product['storage']))
                    <li>Product specification: {{ $product['storage'] }}.</li>
                  @endif
                  <li>Storage range stated on the Certificate of Analysis: −15 °C to −25 °C.</li>
                  <li>Keep the vial sealed until use.</li>
                </ul>
                <p class="text-sm text-muted-foreground leading-relaxed">The product documentation does not include reconstitution instructions or stability data after opening. Researchers should follow their own validated laboratory procedures. The kit does not include a diluent; laboratory diluents such as <a href="/products/bacteriostatic-water" class="text-blue-700 hover:underline">bacteriostatic water</a> are listed as separate products.</p>
              </section>

              <!--  FAQs  -->
              <section id="faq" aria-labelledby="faq-heading">
                <h2 id="faq-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">FAQs</h2>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is retatrutide?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">It is an investigational peptide (LY3437943) developed by Eli Lilly that activates the GIP, GLP-1 and glucagon receptors. See <a href="#what-is-retatrutide" class="text-blue-700 hover:underline">What Is Retatrutide?</a></p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is included in the pen kit?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The kit contents are listed at the top of this page: a filled vial containing 40mg of retatrutide, a micro-needle injector pen, needles and alcohol wipes. Multi-kit bundles are available at the prices shown.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is retatrutide an approved medicine?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No. Retatrutide is investigational and is not a licensed medicine in the UK. It is sold here as a research chemical for laboratory use only.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is there a Certificate of Analysis?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Yes. The latest COA (test date 22 May 2026, HPLC purity 99.6%) is shown in the <a href="#coa" class="text-blue-700 hover:underline">Certificate of Analysis</a> section and on our <a href="{{ route('coa') }}" class="text-blue-700 hover:underline">COA page</a>. The certificate does not show a batch number. You can request a batch-specific COA for your order.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What research has been published?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Preclinical studies and phase 1 to phase 3 clinical trials have been published, mostly in obesity and type 2 diabetes. See <a href="#published-research" class="text-blue-700 hover:underline">Published Research</a> for the references and their limits.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How does retatrutide differ from tirzepatide?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Retatrutide targets three receptors (GIP, GLP-1 and glucagon), while tirzepatide targets two (GIP and GLP-1). Tirzepatide is a licensed prescription medicine in the UK; retatrutide is not. See the <a href="#retatrutide-vs-tirzepatide" class="text-blue-700 hover:underline">comparison</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How should the kit be stored?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">See <a href="#storage-handling" class="text-blue-700 hover:underline">Storage &amp; Handling</a> for the storage temperatures given in the product specification and on the COA.</p>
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
                  <p>Research-Chem.uk retatrutide pen kits are supplied strictly for laboratory and analytical research. They are not intended for human or veterinary administration, diagnosis, treatment, prevention of disease or use as a therapeutic product, and the pen format does not change this.</p>
                  <p>Researchers should establish their own validated experimental protocols, appropriate controls and analytical endpoints according to the requirements of their laboratory or institution. See our <a href="{{ route('compliance') }}" class="text-blue-700 hover:underline">compliance information</a>.</p>
                  <p><strong class="text-accent">For laboratory research only. Not for human or veterinary use.</strong></p>
                </div>
              </section>

            </div>
