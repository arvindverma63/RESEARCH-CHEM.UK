            {{--
              Ipamorelin 10mg pen kit detail content. Sources:
              - Kit contents/specification: the supplied packaging image (3ml peptide pen, Ipamorelin 10mg,
                5 × 32G 4mm micro needles) and product data ($product).
              - COA table: /assets/images/coa/coa-ipamorelin.png (Changsha Dake Technology Co., Ltd.,
                report date 2025-06-07). It is the same certificate used for the Ipamorelin 10mg vial and
                covers the tested powder sample, not the finished pen kit.
              - The certificate's printed molecular formula (C45H69N15O8) and sequence
                (H-Arg-Ser-Lys-Tyr-Gly-Phe-NH2) do not belong to Ipamorelin, so they are not quoted as
                identity data. Identity values are from PubChem CID 9831659 (C38H49N9O5, MW 711.9), which
                agree with the certificate's molecular weight (711.90) and CAS number (170851-70-4).
              - Research references: PubMed records (PMIDs below), verified 4 Dec 2026 via NCBI E-utilities.
            --}}
            @php
                $pmid = fn (string $id) => 'https://pubmed.ncbi.nlm.nih.gov/' . $id . '/';
                $coaFull = '/assets/images/coa/coa-ipamorelin.png?v=4';
            @endphp
            <div class="mt-12 border-t border-border pt-10 flex flex-col gap-10">

              <!--  Overview  -->
              <section id="overview" aria-labelledby="overview-heading">
                <h2 id="overview-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Ipamorelin 10mg Pen Kit for Laboratory Research</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The Research Chem UK Ipamorelin 10mg Pen Kit supplies 10mg of the research peptide Ipamorelin in a 3ml peptide pen, together with five 32G micro needles (4mm). It is sold strictly as research material for laboratory use. The same peptide is also available as a standard <a href="/products/ipamorelin" class="text-blue-700 hover:underline">Ipamorelin 10mg research vial</a>.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Ipamorelin is a synthetic pentapeptide studied as a growth hormone secretagogue, a compound that acts on the growth hormone secretagogue receptor (GHS-R1a). It is not a licensed medicine in the UK. Other kits in the range are listed on the <a href="{{ route('pen-kits') }}" class="text-blue-700 hover:underline">Pen Kits</a> page.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The supplier's Certificate of Analysis for the tested Ipamorelin powder sample reports an HPLC purity of 98.6% against a specification of ≥98.0%. The certificate covers the powder sample, not the finished pen kit.</p>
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
                          ['Peptide', 'Ipamorelin'],
                          ['Peptide content', '10mg'],
                          ['Format', 'Peptide pen kit'],
                          ['Pen volume', '3ml'],
                          ['Needles', '5 × 32G micro needles (4mm)'],
                          ['Purity specification', '≥98.0% (HPLC), as stated on the supplied COA'],
                          ['HPLC purity (supplied COA result)', '98.6%, tested powder sample'],
                          ['Documentation', 'Certificate of Analysis for the tested powder sample (see below)'],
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
                <h2 id="specs-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Ipamorelin Pen Kit Specifications &amp; Contents</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                      <caption class="sr-only">Ipamorelin 10mg Pen Kit specifications</caption>
                      <thead>
                        <tr class="bg-card">
                          <th class="text-left p-3 border border-border font-semibold text-primary">Property</th>
                          <th class="text-left p-3 border border-border font-semibold text-primary">Specification</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php
                          $specs = [
                            ['Product name', 'Ipamorelin 10mg Pen Kit'],
                            ['Category', 'Research peptides'],
                            ['Peptide class', 'Growth hormone secretagogue (pentapeptide)'],
                            ['Sequence', 'Aib-His-D-2-Nal-D-Phe-Lys-NH₂'],
                            ['Molecular formula', 'C₃₈H₄₉N₉O₅ (PubChem)'],
                            ['Molecular weight', '711.90 (supplied COA)'],
                            ['CAS number', '170851-70-4'],
                            ['Peptide content', '10mg'],
                            ['Pen volume', '3ml'],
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
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">1 × 3ml peptide pen</strong> containing Ipamorelin 10mg</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">5 × 32G micro needles</strong>, 4mm</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span>Presentation box labelled "For Research Purposes Only — Not for Human or Veterinary Use"</span></li>
                    </ul>
                    <p class="text-xs text-muted-foreground leading-relaxed mt-4">Contents are as shown on the kit packaging. Diluents and other laboratory consumables are not included. <a href="/products/bacteriostatic-water" class="text-blue-700 hover:underline">Bacteriostatic water</a> is listed as a separate product.</p>
                  </div>
                </div>
              </section>

              <!--  Certificate of Analysis (values transcribed from coa-ipamorelin.png — update together with that file)  -->
              <section id="coa" class="scroll-mt-28" aria-labelledby="coa-heading">
                <h2 id="coa-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Ipamorelin Certificate of Analysis</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-5">The results below are taken directly from the supplier's Certificate of Analysis for a <strong>tested Ipamorelin powder sample</strong>. They are <strong>not independently verified results for the finished pen kit</strong>, and the certificate does not state a batch number.</p>

                <div class="flex flex-col sm:flex-row gap-6 items-start">
                  <a href="{{ $coaFull }}" target="_blank" rel="noopener" class="block shrink-0 w-40 sm:w-48 border border-border rounded-lg overflow-hidden bg-white shadow-xs hover:shadow-md transition-shadow" aria-label="Open the full Ipamorelin Certificate of Analysis (opens in a new tab)">
                    <img src="/assets/images/coa/coa-ipamorelin-thumb.webp" alt="Ipamorelin Certificate of Analysis from Changsha Dake Technology, report date 7 June 2025" width="360" height="480" loading="lazy" decoding="async" class="w-full h-auto">
                  </a>
                  <div class="flex-1 min-w-0">
                    <div class="overflow-x-auto mb-3">
                      <table class="w-full text-sm border-collapse">
                        <caption class="sr-only">Results from the supplied Ipamorelin Certificate of Analysis</caption>
                        <thead>
                          <tr class="bg-card">
                            <th class="text-left p-3 border border-border font-semibold text-primary">Test / detail</th>
                            <th class="text-left p-3 border border-border font-semibold text-primary">COA result</th>
                            <th class="text-left p-3 border border-border font-semibold text-primary">COA specification</th>
                          </tr>
                        </thead>
                        <tbody>
                          @php
                            $coaRows = [
                              ['Issued by', 'Changsha Dake Technology Co., Ltd.', '—'],
                              ['Manufacture / test / report date', '28 May 2025 / 6 Jun 2025 / 7 Jun 2025', '—'],
                              ['Batch number', 'Not stated on certificate', '—'],
                              ['Peptide purity (HPLC)', '98.6%', '≥98.0%'],
                              ['Peptide identity (HPLC)', 'Conforms', 'Retention time matches reference'],
                              ['Water content (Karl Fischer)', '2.4%', '≤5.0%'],
                              ['Total impurities (HPLC)', '0.6%', '≤2.0%'],
                              ['Any single impurity (HPLC)', '0.3%', '≤1.0%'],
                              ['Peptide content', '100.9%', '95.0–105.0%'],
                              ['Endotoxin', 'Less than 1 EU/mg', '≤10 EU/mg'],
                              ['Molecular weight', '711.90', '—'],
                              ['CAS number', '170851-70-4', '—'],
                              ['Appearance', 'White lyophilised powder', '—'],
                              ['Storage stated on COA', '−15 °C to −25 °C', '—'],
                            ];
                          @endphp
                          @foreach($coaRows as $i => $row)
                            <tr class="{{ $i % 2 === 1 ? 'bg-card' : '' }}">
                              <th scope="row" class="text-left p-3 border border-border text-muted-foreground font-medium align-top">{{ $row[0] }}</th>
                              <td class="p-3 border border-border text-muted-foreground">{{ $row[1] }}</td>
                              <td class="p-3 border border-border text-muted-foreground">{{ $row[2] }}</td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                    <p class="text-xs text-muted-foreground leading-relaxed mb-3"><strong>Note on identity fields:</strong> the molecular formula and sequence printed on this certificate (C₄₅H₆₉N₁₅O₈; H-Arg-Ser-Lys-Tyr-Gly-Phe-NH₂) do not correspond to Ipamorelin and are being corrected with the supplier. The formula and sequence shown in the specifications above are the published values for Ipamorelin (PubChem), which agree with the certificate's molecular weight and CAS number.</p>
                    <a href="{{ $coaFull }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-bold text-white bg-[#0052a3] hover:bg-[#003d7a] transition-colors">
                      <i data-lucide="file-text" class="w-4 h-4"></i>
                      <span>View Ipamorelin COA</span>
                    </a>
                  </div>
                </div>

                <p class="text-xs text-muted-foreground leading-relaxed mt-5">A batch-specific COA for your order can be requested by <a href="{{ route('contact') }}" class="text-blue-700 hover:underline">contacting us</a> with your order reference. <a href="{{ route('coa') }}" class="text-blue-700 hover:underline">All Certificates of Analysis &rarr;</a></p>
              </section>

              <!--  What Is Ipamorelin?  -->
              <section id="what-is-ipamorelin" aria-labelledby="what-is-heading">
                <h2 id="what-is-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">What Is Ipamorelin?</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Ipamorelin is a synthetic pentapeptide with the sequence Aib-His-D-2-Nal-D-Phe-Lys-NH₂ (CAS 170851-70-4). It was described in 1998 as a growth hormone secretagogue, a compound that stimulates growth hormone release by acting on the growth hormone secretagogue receptor (GHS-R1a, also called the ghrelin receptor), in the same receptor class as earlier peptides such as GHRP-6 and GHRP-2.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Researchers were interested in its selectivity. In the original preclinical work, Ipamorelin released growth hormone without the ACTH and cortisol increases seen with some earlier secretagogues at comparable doses. It has since been used as a reference compound in research on GHS-R1a pharmacology.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">Ipamorelin is not a licensed medicine in the UK and has no marketing authorisation for human or veterinary use. For more background, see the <a href="/products/ipamorelin" class="text-blue-700 hover:underline">Ipamorelin vial page</a>.</p>
              </section>

              <!--  Published Research: Scope & Limits  -->
              <section id="published-research" aria-labelledby="research-heading">
                <h2 id="research-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Published Research: Scope &amp; Limits</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-4">The PubMed-indexed publications below are labelled by study type. They describe what was studied, not proven effects.</p>
                <ol class="text-sm text-muted-foreground leading-relaxed list-decimal list-inside flex flex-col gap-3 mb-5">
                  <li>
                    <a href="{{ $pmid('9849822') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Raun K et al. (1998)</a>, "Ipamorelin, the first selective growth hormone secretagogue", <em>European Journal of Endocrinology</em>.
                    <span class="block pl-5">In-vitro and animal study: growth hormone release in rat pituitary cells and in rat and swine models, compared with other secretagogues.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('10496658') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Gobburu JV et al. (1999)</a>, "Pharmacokinetic-pharmacodynamic modeling of ipamorelin, a growth hormone releasing peptide, in human volunteers", <em>Pharmaceutical Research</em>.
                    <span class="block pl-5">Clinical pharmacology study: modelling of plasma concentrations and growth hormone response in healthy volunteers. It is not a study of treatment outcomes.</span>
                  </li>
                </ol>
                <h3 class="text-base font-semibold mb-2 text-primary">Limits of the evidence</h3>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                  <li>Most published Ipamorelin research is preclinical, and the human data are limited to pharmacology studies.</li>
                  <li>These studies do not establish Ipamorelin as safe or effective for any human or veterinary use.</li>
                  <li>The publications studied Ipamorelin itself. They are not studies of this pen kit or the pen format.</li>
                  <li>Researchers should read the original publications for full methods, results and limitations.</li>
                </ul>
              </section>

              <!--  Kit Format  -->
              <section id="kit-format" aria-labelledby="format-heading">
                <h2 id="format-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Pen Kit Format</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The kit supplies Ipamorelin in a 3ml pen device with five micro needles, as an alternative to the <a href="/products/ipamorelin" class="text-blue-700 hover:underline">standard Ipamorelin research vial</a>. Laboratories may use the format to study delivery-volume consistency and handling.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">The pen format does not change the research-only status of the product.</p>
              </section>

              <!--  Storage & Handling  -->
              <section id="storage-handling" aria-labelledby="storage-heading">
                <h2 id="storage-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Storage &amp; Handling</h2>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1 mb-3">
                  <li>Storage condition stated on the supplied COA for the Ipamorelin powder sample: −15 °C to −25 °C.</li>
                  <li>Keep the pen and needles sealed in their packaging until use.</li>
                  <li>Dispose of used needles in a sharps container, following your laboratory's procedures.</li>
                </ul>
                <p class="text-sm text-muted-foreground leading-relaxed">The COA storage condition applies to the tested powder sample. The manufacturer documentation supplied does not include storage conditions, stability data or in-use stability for the finished pen. Researchers should follow their own validated laboratory procedures.</p>
              </section>

              <!--  FAQs  -->
              <section id="faq" aria-labelledby="faq-heading">
                <h2 id="faq-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Ipamorelin Pen Kit FAQs</h2>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is included in the Ipamorelin pen kit?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">One 3ml peptide pen containing Ipamorelin 10mg and five 32G micro needles (4mm). See <a href="#specifications" class="text-blue-700 hover:underline">Specifications &amp; Contents</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How much does the kit cost?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The Ipamorelin 10mg Pen Kit is {{ \App\Services\SaleService::displayLabel($product['price'] ?? '£59.50') }}. UK delivery is free on orders of £50 or more.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is there a Certificate of Analysis?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Yes. The supplier's certificate for a tested Ipamorelin powder sample reports 98.6% HPLC purity, 0.6% total impurities, 100.9% peptide content and endotoxin below 1 EU/mg. These are results for the powder sample, not independently verified results for the finished pen kit. See <a href="#coa" class="text-blue-700 hover:underline">Certificate of Analysis</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is the difference between the pen kit and the Ipamorelin vial?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The peptide is the same. The pen kit supplies it in a 3ml pen with micro needles, while the <a href="/products/ipamorelin" class="text-blue-700 hover:underline">Ipamorelin vial</a> is a lyophilised powder in a standard vial.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is Ipamorelin an approved medicine?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No. Ipamorelin is not a licensed medicine in the UK. This kit is sold as research material for laboratory use only.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How should the kit be stored?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The supplied COA gives −15 °C to −25 °C for the powder sample. No storage data for the finished pen were supplied. See <a href="#storage-handling" class="text-blue-700 hover:underline">Storage &amp; Handling</a>.</p>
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
                  <p>The Research Chem UK Ipamorelin 10mg Pen Kit is supplied strictly for laboratory and analytical research. It is not intended for human or veterinary administration, diagnosis, treatment, prevention of disease or use as a therapeutic product, and the pen format does not change this. No claims are made about human benefits or medical effectiveness.</p>
                  <p>Researchers are responsible for ensuring that handling, storage, use and disposal comply with applicable laboratory, institutional and regulatory requirements. See our <a href="{{ route('compliance') }}" class="text-blue-700 hover:underline">compliance information</a>.</p>
                  <p><strong class="text-accent">For laboratory research only. Not for human or veterinary use.</strong></p>
                </div>
              </section>

            </div>
