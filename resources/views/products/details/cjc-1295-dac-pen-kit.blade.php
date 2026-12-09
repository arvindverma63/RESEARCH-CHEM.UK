            {{--
              CJC-1295 + DAC 5mg pen kit detail content. Sources:
              - Kit contents/specification: the product brief and packaging details (CJC-1295 + DAC 5mg,
                3ml pen, 5 × 32G 4mm micro needles) and product data ($product).
              - COA table: /assets/images/coa/coa-cjc-1295.png (Changsha Dake Technology Co., Ltd.,
                report date 2026-06-17). Same certificate as the CJC-1295 + DAC vial. It covers the tested
                powder sample, not the finished pen kit.
              - Identity fields on that certificate are not quoted as product identity: its molecular weight
                (3367.91) does not match PubChem's CJC-1295 record (CID 91971820, C165H269N47O46, 3647.2),
                which is the DAC-containing form, and the printed sequence does not correspond to the
                GHRH-based CJC-1295 sequence. /coa records that the supplier has been asked to confirm
                whether the tested material is with or without DAC. Only the test results are quoted.
              - Research references: PubMed records (PMIDs below), verified 4 Dec 2026 via NCBI E-utilities.
            --}}
            @php
                $pmid = fn (string $id) => 'https://pubmed.ncbi.nlm.nih.gov/' . $id . '/';
                $vialUrl = '/products/cjc-1295-dac';
                $coaFull = '/assets/images/coa/coa-cjc-1295.png?v=4';
            @endphp
            <div class="mt-12 border-t border-border pt-10 flex flex-col gap-10">

              <!--  Overview  -->
              <section id="overview" aria-labelledby="overview-heading">
                {{-- Gold underline echoes the gold product title on the kit packaging; scoped to this page only. --}}
                <h2 id="overview-heading" class="text-xl font-bold mb-4 pb-2 text-primary" style="font-family: var(--font-heading); border-bottom: 3px solid #b8892b; display: inline-block;">CJC-1295 + DAC 5mg Pen Kit for Laboratory Research</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The Research Chem UK CJC-1295 + DAC 5mg Pen Kit supplies 5mg of the research peptide CJC-1295 with DAC in a 3ml peptide pen, together with five 32G micro needles (4mm). It is sold strictly as research material for laboratory use. The peptide is also available as a standard <a href="{{ $vialUrl }}" class="text-blue-700 hover:underline">CJC-1295 + DAC research vial</a>.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">CJC-1295 is a synthetic analogue of growth hormone-releasing hormone (GHRH). It is not a licensed medicine in the UK. Other kits in the range are listed on the <a href="{{ route('pen-kits') }}" class="text-blue-700 hover:underline">Pen Kits</a> page.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The supplier's Certificate of Analysis for the tested powder sample reports an HPLC purity of 98.7% against a specification of ≥98.0%. The certificate covers the powder sample, not the finished pen kit, and does not confirm which form of CJC-1295 was tested.</p>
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
                          ['Peptide', 'CJC-1295 + DAC'],
                          ['Peptide content', '5mg'],
                          ['Format', 'Peptide pen kit'],
                          ['Pen volume', '3ml'],
                          ['Needles', '5 × 32G micro needles (4mm)'],
                          ['Purity specification', '≥98.0% (HPLC), as stated on the supplied COA'],
                          ['HPLC purity (supplied COA result)', '98.7%, tested powder sample'],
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
                <h2 id="specs-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">CJC-1295 DAC Pen Kit Specifications &amp; Contents</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                      <caption class="sr-only">CJC-1295 + DAC 5mg Pen Kit specifications</caption>
                      <thead>
                        <tr class="bg-card">
                          <th class="text-left p-3 border border-border font-semibold text-primary">Specification</th>
                          <th class="text-left p-3 border border-border font-semibold text-primary">Details</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php
                          $specs = [
                            ['Product', 'CJC-1295 + DAC'],
                            ['Peptide content', '5mg'],
                            ['Format', 'Peptide pen kit'],
                            ['Pen volume', '3ml'],
                            ['Needle quantity', '5'],
                            ['Needle gauge', '32G'],
                            ['Needle length', '4mm'],
                            ['Brand', 'Research Chem UK'],
                            ['Price', \App\Services\SaleService::displayLabel($product['price'] ?? '£79.50')],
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
                    <p class="text-xs text-muted-foreground leading-relaxed mt-3">Molecular weight, molecular formula and CAS number are not published for this kit. The identity fields printed on the supplied certificate are under review with the supplier, as explained below.</p>
                  </div>
                  <div class="p-5 rounded-xl border border-blue-200 bg-[#f0f7ff]">
                    <h3 class="text-base font-semibold mb-3 text-primary">What's in the Kit</h3>
                    <ul class="text-sm text-muted-foreground leading-relaxed flex flex-col gap-2">
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">1 × 3ml peptide pen</strong> containing CJC-1295 + DAC 5mg</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">5 × 32G micro needles</strong>, 4mm</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span>Presentation box with a printed parts guide</span></li>
                    </ul>
                    <p class="text-xs text-muted-foreground leading-relaxed mt-4">Contents are as shown on the kit packaging. The pen cap, needle covers and dose dial shown in the parts guide are parts of the pen and needles, not separate accessories. The packaging shows the kit's contents only; it does not demonstrate purity, composition or quality. Diluents and other laboratory consumables are not included.</p>
                  </div>
                </div>
              </section>

              <!--  Certificate of Analysis (values transcribed from coa-cjc-1295.png — update together with that file)  -->
              <section id="coa" class="scroll-mt-28" aria-labelledby="coa-heading">
                <h2 id="coa-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">CJC-1295 Certificate of Analysis</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-5">The results below are taken directly from the supplier's Certificate of Analysis for a <strong>tested powder sample labelled "CJC-1295"</strong>. They are <strong>not independently verified results for the finished pen kit</strong>, and the certificate does not state a batch number.</p>

                <div class="flex flex-col sm:flex-row gap-6 items-start">
                  <a href="{{ $coaFull }}" target="_blank" rel="noopener" class="block shrink-0 w-40 sm:w-48 border border-border rounded-lg overflow-hidden bg-white shadow-xs hover:shadow-md transition-shadow" aria-label="Open the full CJC-1295 Certificate of Analysis (opens in a new tab)">
                    <img src="/assets/images/coa/coa-cjc-1295-thumb.webp" alt="CJC-1295 Certificate of Analysis from Changsha Dake Technology, report date 17 June 2026" width="360" height="429" loading="lazy" decoding="async" class="w-full h-auto">
                  </a>
                  <div class="flex-1 min-w-0">
                    <div class="overflow-x-auto mb-3">
                      <table class="w-full text-sm border-collapse">
                        <caption class="sr-only">Results from the supplied CJC-1295 Certificate of Analysis</caption>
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
                              ['Manufacture / test / report date', '6 Jun 2026 / 16 Jun 2026 / 17 Jun 2026', '—'],
                              ['Batch number', 'Not stated on certificate', '—'],
                              ['Peptide purity (HPLC)', '98.7%', '≥98.0%'],
                              ['Peptide identity (HPLC)', 'Conforms', 'Retention time matches reference'],
                              ['Water content (Karl Fischer)', '2.1%', '≤5.0%'],
                              ['Total impurities (HPLC)', '0.7%', '≤2.0%'],
                              ['Any single impurity (HPLC)', '0.3%', '≤1.0%'],
                              ['Peptide content', '101.3%', '95.0–105.0%'],
                              ['Endotoxin', 'Less than 1 EU/mg', '≤10 EU/mg'],
                              ['Appearance', 'White lyophilised powder', 'White lyophilised powder'],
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
                    <div class="p-4 rounded-lg border border-amber-200 bg-amber-50 text-xs text-amber-900 leading-relaxed mb-3">
                      <p class="mb-2"><strong class="text-amber-950">Note on the identity fields:</strong> the certificate is headed "CJC-1295" and gives a molecular weight of 3367.91 with CAS 863288-34-0. That weight does not match the published value for the DAC-containing peptide (3647.2 for C<sub>165</sub>H<sub>269</sub>N<sub>47</sub>O<sub>46</sub>, PubChem CID 91971820), and the sequence printed on the certificate does not correspond to the GHRH-based CJC-1295 sequence.</p>
                      <p>The certificate therefore does not establish whether the tested material was CJC-1295 with or without DAC. We have asked the supplier to confirm this and to correct the identity fields. Until that is resolved, this page quotes only the test results above and publishes no molecular weight, formula or CAS number for the product.</p>
                    </div>
                    <a href="{{ $coaFull }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-bold text-white bg-[#0052a3] hover:bg-[#003d7a] transition-colors">
                      <i data-lucide="file-text" class="w-4 h-4"></i>
                      <span>View CJC-1295 COA</span>
                    </a>
                  </div>
                </div>

                <p class="text-xs text-muted-foreground leading-relaxed mt-5">A batch-specific COA for your order can be requested by <a href="{{ route('contact') }}" class="text-blue-700 hover:underline">contacting us</a> with your order reference. <a href="{{ route('coa') }}" class="text-blue-700 hover:underline">All Certificates of Analysis &rarr;</a></p>
              </section>

              <!--  What Is CJC-1295 + DAC?  -->
              <section id="what-is-cjc-1295" aria-labelledby="what-is-heading">
                <h2 id="what-is-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">What Is CJC-1295 + DAC?</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">CJC-1295 is a synthetic analogue of growth hormone-releasing hormone (GHRH). It is based on GRF(1-29), the first 29 amino acids of human GHRH, which is the shortest fragment that retains activity at the GHRH receptor. Amino-acid substitutions were made to that sequence to make the peptide more resistant to enzymatic breakdown.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">In the original research, CJC-1295 carried an added Drug Affinity Complex (DAC), which is why the compound is often written as "CJC-1295 with DAC". Published work has examined GHRH receptor activation, growth hormone and IGF-1 signalling, and how albumin binding changes how long a peptide persists in circulation.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">CJC-1295 is not a licensed medicine in the UK. For more background, see the <a href="{{ $vialUrl }}" class="text-blue-700 hover:underline">CJC-1295 + DAC vial page</a>.</p>
              </section>

              <!--  DAC Explained  -->
              <section id="what-is-dac" aria-labelledby="dac-heading">
                <h2 id="dac-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">What Does "DAC" Mean?</h2>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Drug Affinity Complex</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">DAC stands for Drug Affinity Complex. It is a reactive chemical group (a maleimide-based linker) attached to a lysine residue added at the end of the peptide chain. The DAC group is designed to form a covalent bond with a free thiol group on serum albumin, the most abundant protein in blood, producing a peptide–albumin conjugate.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Why it is studied</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Short peptides such as GRF(1-29) are cleared from circulation quickly. Binding to albumin was investigated as a way to extend how long the peptide persists. The 2005 study that identified CJC-1295 compared GRF(1-29)–albumin bioconjugates in rats; see <a href="#published-research" class="text-blue-700 hover:underline">Published Research</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">"With DAC" and "without DAC"</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">These names are used inconsistently in the research-peptide market. "CJC-1295 without DAC" generally refers to the modified GRF(1-29) peptide with no albumin-binding group, also called Mod GRF(1-29). The two are chemically different, with different molecular weights, so researchers should confirm which form they are working with from the product documentation. As noted in the <a href="#coa" class="text-blue-700 hover:underline">Certificate of Analysis</a> section, the supplied certificate does not settle this question.</p>
                  </div>
                </div>
              </section>

              <!--  Published Research: Scope & Limits  -->
              <section id="published-research" aria-labelledby="research-heading">
                <h2 id="research-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Published Research: Scope &amp; Limits</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-4">The PubMed-indexed publications below are labelled by study type. They describe what was studied, not proven effects.</p>
                <ol class="text-sm text-muted-foreground leading-relaxed list-decimal list-inside flex flex-col gap-3 mb-5">
                  <li>
                    <a href="{{ $pmid('15817669') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Jetté L et al. (2005)</a>, <em>Endocrinology</em>.
                    <span class="block pl-5">Animal study: GRF(1-29)–albumin bioconjugates and GRF receptor activation in rats, identifying CJC-1295 as a long-lasting GRF analogue.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('16352683') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Teichman SL et al. (2006)</a>, <em>Journal of Clinical Endocrinology &amp; Metabolism</em>.
                    <span class="block pl-5">Clinical pharmacology study: duration of growth hormone and IGF-1 secretion in healthy adults. It is not a study of treatment outcomes.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('21204297') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Henninge J et al. (2010)</a>, <em>Drug Testing and Analysis</em>.
                    <span class="block pl-5">Analytical study: identification of CJC-1295 in an unknown pharmaceutical preparation, illustrating why material of uncertain origin needs analytical confirmation.</span>
                  </li>
                </ol>
                <h3 class="text-base font-semibold mb-2 text-primary">Limits of the evidence</h3>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                  <li>Published work on CJC-1295 concerns separately manufactured material. It does not establish the identity, quality, safety or effectiveness of this research product.</li>
                  <li>Results reported for the DAC-containing peptide do not necessarily apply to the form without DAC, and vice versa.</li>
                  <li>The publications studied the peptide itself. They are not studies of this pen kit or the pen format.</li>
                  <li>Researchers should read the original publications for full methods, results and limitations.</li>
                </ul>
              </section>

              <!--  Kit Format  -->
              <section id="kit-format" aria-labelledby="format-heading">
                <h2 id="format-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Pen Kit Format</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The kit supplies CJC-1295 + DAC in a 3ml pen device with five micro needles, as an alternative to the <a href="{{ $vialUrl }}" class="text-blue-700 hover:underline">standard CJC-1295 + DAC research vial</a>. Laboratories may use the format to study delivery-volume consistency and handling.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">The pen format does not change the research-only status of the product.</p>
              </section>

              <!--  Storage & Handling  -->
              <section id="storage-handling" aria-labelledby="storage-heading">
                <h2 id="storage-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Storage &amp; Handling</h2>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1 mb-3">
                  <li>Storage condition stated on the supplied COA for the tested powder sample: −15 °C to −25 °C.</li>
                  <li>Keep the pen and needles sealed in their packaging until use.</li>
                  <li>Dispose of used needles in a sharps container, following your laboratory's procedures.</li>
                </ul>
                <p class="text-sm text-muted-foreground leading-relaxed">The COA storage condition applies to the tested powder sample. The manufacturer documentation supplied does not include storage conditions, stability data or in-use stability for the finished pen. Researchers should follow their own validated laboratory procedures.</p>
              </section>

              <!--  FAQs  -->
              <section id="faq" aria-labelledby="faq-heading">
                <h2 id="faq-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">CJC-1295 DAC Pen Kit FAQs</h2>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is included in the CJC-1295 DAC pen kit?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">One 3ml peptide pen containing CJC-1295 + DAC 5mg and five 32G micro needles (4mm). See <a href="#specifications" class="text-blue-700 hover:underline">Specifications &amp; Contents</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How much does the kit cost?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The CJC-1295 + DAC 5mg Pen Kit is {{ \App\Services\SaleService::displayLabel($product['price'] ?? '£79.50') }}. UK delivery is free on orders of £50 or more.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What does DAC stand for?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Drug Affinity Complex, a maleimide-based group designed to bind covalently to serum albumin. See <a href="#what-is-dac" class="text-blue-700 hover:underline">What Does "DAC" Mean?</a></p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is there a Certificate of Analysis?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Yes. The supplier's certificate for a tested powder sample labelled "CJC-1295" reports 98.7% HPLC purity, 0.7% total impurities, 101.3% peptide content and endotoxin below 1 EU/mg. These are results for the powder sample, not independently verified results for the finished pen kit. See <a href="#coa" class="text-blue-700 hover:underline">Certificate of Analysis</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Does the certificate confirm the DAC form?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No. Its molecular weight and sequence fields do not match the published values for CJC-1295 with DAC, and we have asked the supplier to confirm which form was tested and to correct the certificate. The page therefore publishes no molecular weight, formula or CAS number. See the note in <a href="#coa" class="text-blue-700 hover:underline">Certificate of Analysis</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is the difference between the pen kit and the CJC-1295 vial?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The peptide is the same. The pen kit supplies it in a 3ml pen with micro needles, while the <a href="{{ $vialUrl }}" class="text-blue-700 hover:underline">CJC-1295 + DAC vial</a> is a lyophilised powder in a standard vial.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is CJC-1295 a licensed medicine in the UK?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No. This kit is sold as research material for laboratory use only.</p>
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
                  <p>The Research Chem UK CJC-1295 + DAC 5mg Pen Kit is supplied strictly for laboratory and analytical research. It is not intended for human or veterinary administration, diagnosis, treatment, prevention of disease or use as a therapeutic product, and the pen format does not change this. No claims are made about human benefits or medical effectiveness.</p>
                  <p>Researchers are responsible for ensuring that handling, storage, use and disposal comply with applicable laboratory, institutional and regulatory requirements. See our <a href="{{ route('compliance') }}" class="text-blue-700 hover:underline">compliance information</a>.</p>
                  <p><strong class="text-accent">For laboratory research only. Not for human or veterinary use.</strong></p>
                </div>
              </section>

            </div>
