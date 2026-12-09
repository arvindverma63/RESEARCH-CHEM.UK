            {{--
              NAD+ 500mg pen kit detail content. Sources:
              - Kit contents/specification: the supplied packaging image (NAD+ 500mg, 3ml pen,
                5 × 32G 4mm micro needles) and product data ($product).
              - COA table: /assets/images/coa/coa-nad.png (Changsha DuoLe Technology Co., Ltd., report
                date 2026-05-22). Same certificate as the NAD+ vial. It covers the tested powder sample,
                not the finished pen kit.
              - Single ingredient: an earlier product brief listed BPC-157 10mg and TB-500 10mg as
                additional ingredients. The supplied artwork carries no such banner and the certificate
                covers NAD+ alone; the user confirmed on 4 Dec 2026 that this kit is NAD+ only. Do not add
                blend ingredients here without new artwork or documentation.
              - Identity values agree between the certificate and PubChem CID 5892 (C21H27N7O14P2, 663.4),
                so they are published. Research references: PubMed records (PMIDs below), verified
                4 Dec 2026 via NCBI E-utilities.
            --}}
            @php
                $pmid = fn (string $id) => 'https://pubmed.ncbi.nlm.nih.gov/' . $id . '/';
                $coaFull = '/assets/images/coa/coa-nad.png?v=4';
            @endphp
            <div class="mt-12 border-t border-border pt-10 flex flex-col gap-10">

              <!--  Overview  -->
              <section id="overview" aria-labelledby="overview-heading">
                {{-- Gold underline picks up the gold accent used on the kit packaging; scoped to this page only. --}}
                <h2 id="overview-heading" class="text-xl font-bold mb-4 pb-2 text-primary" style="font-family: var(--font-heading); border-bottom: 3px solid #b8892b; display: inline-block;">NAD+ 500mg Pen Kit for Laboratory Research</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The Research Chem UK NAD+ 500mg Pen Kit supplies 500mg of NAD+ in a 3ml pen, together with five 32G micro needles (4mm). It is sold strictly as research material for laboratory use. NAD+ is also available as a standard <a href="/products/nad" class="text-blue-700 hover:underline">NAD+ research vial</a>.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">NAD+ (nicotinamide adenine dinucleotide, oxidised form) is a coenzyme found in all living cells. It is a dinucleotide rather than a peptide, and it is widely used as a reagent and analyte in biochemical research. It is not a licensed medicine in the UK. Other kits in the range are listed on the <a href="{{ route('pen-kits') }}" class="text-blue-700 hover:underline">Pen Kits</a> page.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The supplier's Certificate of Analysis for the tested powder sample reports an HPLC purity of 99.6% against a specification of ≥98.0%. The certificate covers the powder sample, not the finished pen kit.</p>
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
                          ['Compound', 'NAD+ (nicotinamide adenine dinucleotide, oxidised form)'],
                          ['Listed content', '500mg'],
                          ['Format', 'Pen kit'],
                          ['Pen volume', '3ml'],
                          ['Needles', '5 × 32G micro needles (4mm)'],
                          ['Purity specification', '≥98.0% (HPLC), as stated on the supplied COA'],
                          ['HPLC purity (supplied COA result)', '99.6%, tested powder sample'],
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
                <h2 id="specs-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">NAD+ Pen Kit Specifications &amp; Contents</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                      <caption class="sr-only">NAD+ 500mg Pen Kit specifications</caption>
                      <thead>
                        <tr class="bg-card">
                          <th class="text-left p-3 border border-border font-semibold text-primary">Specification</th>
                          <th class="text-left p-3 border border-border font-semibold text-primary">Details</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php
                          $specs = [
                            ['Product', 'NAD+ Pen Kit'],
                            ['NAD+ listed content', '500mg'],
                            ['Compound class', 'Dinucleotide coenzyme'],
                            ['Molecular formula', 'C₂₁H₂₇N₇O₁₄P₂'],
                            ['Molecular weight', '663.43 (supplied COA)'],
                            ['CAS number', '53-84-9'],
                            ['Format', 'Pen kit'],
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
                    <p class="text-xs text-muted-foreground leading-relaxed mt-3">The formula, molecular weight and CAS number above are those printed on the supplied certificate, and they agree with the published record for NAD+ (PubChem CID 5892).</p>
                  </div>
                  <div class="p-5 rounded-xl border border-blue-200 bg-[#f0f7ff]">
                    <h3 class="text-base font-semibold mb-3 text-primary">What's in the Kit</h3>
                    <ul class="text-sm text-muted-foreground leading-relaxed flex flex-col gap-2">
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">1 × 3ml pen</strong> containing NAD+ 500mg</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">5 × 32G micro needles</strong>, 4mm</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span>Presentation box with a printed parts guide, labelled "For Research Purposes Only — Not for Human or Veterinary Use"</span></li>
                    </ul>
                    <p class="text-xs text-muted-foreground leading-relaxed mt-4">Contents are as shown on the kit packaging. The pen cap, needle covers and dose dial shown in the parts guide are parts of the pen and needles, not separate accessories. The packaging shows the kit's contents only; it does not demonstrate purity, composition or quality. Diluents and other laboratory consumables are not included.</p>
                  </div>
                </div>
              </section>

              <!--  Certificate of Analysis (values transcribed from coa-nad.png — update together with that file)  -->
              <section id="coa" class="scroll-mt-28" aria-labelledby="coa-heading">
                <h2 id="coa-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">NAD+ Certificate of Analysis</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-5">The results below are taken directly from the supplier's Certificate of Analysis for a <strong>tested NAD+ powder sample</strong>. They are <strong>not independently verified results for the finished pen kit</strong>, and the certificate does not state a batch number.</p>

                <div class="flex flex-col sm:flex-row gap-6 items-start">
                  <a href="{{ $coaFull }}" target="_blank" rel="noopener" class="block shrink-0 w-40 sm:w-48 border border-border rounded-lg overflow-hidden bg-white shadow-xs hover:shadow-md transition-shadow" aria-label="Open the full NAD+ Certificate of Analysis (opens in a new tab)">
                    <img src="/assets/images/coa/coa-nad-thumb.webp" alt="NAD+ Certificate of Analysis from Changsha DuoLe Technology, report date 22 May 2026" width="360" height="439" loading="lazy" decoding="async" class="w-full h-auto">
                  </a>
                  <div class="flex-1 min-w-0">
                    <div class="overflow-x-auto mb-3">
                      <table class="w-full text-sm border-collapse">
                        <caption class="sr-only">Results from the supplied NAD+ Certificate of Analysis</caption>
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
                              ['Issued by', 'Changsha DuoLe Technology Co., Ltd.', '—'],
                              ['Manufacture / test / report date', '15 May 2026 / 22 May 2026 / 22 May 2026', '—'],
                              ['Batch number', 'Not stated on certificate', '—'],
                              ['Purity (HPLC)', '99.6%', '≥98.0%'],
                              ['Appearance', 'Conforms (white powder)', 'White powder'],
                              ['Solubility', 'Conforms', 'Soluble in water'],
                              ['Water content (Karl Fischer)', '4.5%', '≤8.0%'],
                              ['Total impurities (HPLC)', '0.4%', '≤2.0%'],
                              ['Largest single impurity (HPLC)', '0.2%', '≤1.0%'],
                              ['Acetonitrile residue', 'Less than 0.041%', '≤0.041%'],
                              ['Dichloromethane residue', 'Less than 0.060%', '≤0.060%'],
                              ['N,N-Dimethylformamide residue', 'Less than 0.068%', '≤0.068%'],
                              ['Sodium salt', '1.5%', '≤5.9%'],
                              ['Lead (Pb)', '0.003 ppm', 'Not more than 10 ppm'],
                              ['Arsenic (As)', '0.056 ppm', 'Not more than 2 ppm'],
                              ['Mercury (Hg)', 'Not detected', 'Not more than 5 ppm'],
                              ['Cadmium (Cd)', 'Not detected', 'Not more than 5 ppm'],
                              ['Vanadium (V)', '0.030 ppm', 'Not more than 10 ppm'],
                              ['Cobalt (Co)', '0.035 ppm', 'Not more than 10 ppm'],
                              ['Nickel (Ni)', '0.222 ppm', 'Not more than 10 ppm'],
                              ['Storage stated on COA', '−10 °C to −25 °C', '—'],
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
                    <p class="text-xs text-muted-foreground leading-relaxed mb-3">The certificate uses the heading "Peptide Name" for NAD+ on its standard template. NAD+ is a dinucleotide coenzyme, not a peptide. The identity values it prints (C₂₁H₂₇N₇O₁₄P₂, 663.43, CAS 53-84-9) agree with the published record for NAD+.</p>
                    <a href="{{ $coaFull }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-bold text-white bg-[#0052a3] hover:bg-[#003d7a] transition-colors">
                      <i data-lucide="file-text" class="w-4 h-4"></i>
                      <span>View NAD+ COA</span>
                    </a>
                  </div>
                </div>

                <p class="text-xs text-muted-foreground leading-relaxed mt-5">A batch-specific COA for your order can be requested by <a href="{{ route('contact') }}" class="text-blue-700 hover:underline">contacting us</a> with your order reference. <a href="{{ route('coa') }}" class="text-blue-700 hover:underline">All Certificates of Analysis &rarr;</a></p>
              </section>

              <!--  What Is NAD+?  -->
              <section id="what-is-nad" aria-labelledby="what-is-heading">
                <h2 id="what-is-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">What Is NAD+?</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">NAD+ stands for nicotinamide adenine dinucleotide in its oxidised form. It is a coenzyme present in every living cell, built from two nucleotides joined through their phosphate groups: one carrying an adenine base, the other a nicotinamide base.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">In cellular biochemistry, NAD+ acts as an electron carrier. It accepts electrons to become NADH and gives them up again to return to NAD+, a cycle central to the reactions that release energy from nutrients. NAD+ is also a substrate for enzyme families such as the sirtuins and PARPs, which consume it rather than recycle it.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Because of these roles, NAD+ is a routine reagent in enzyme assays and a common analyte in metabolic research. It is studied as a subject in its own right in work on cellular metabolism and ageing biology.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">NAD+ is not a licensed medicine in the UK. For more background, see the <a href="/products/nad" class="text-blue-700 hover:underline">NAD+ vial page</a>.</p>
              </section>

              <!--  Published Research: Scope & Limits  -->
              <section id="published-research" aria-labelledby="research-heading">
                <h2 id="research-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Published Research: Scope &amp; Limits</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-4">The PubMed-indexed publications below are labelled by type. They describe what has been studied, not proven effects.</p>
                <ol class="text-sm text-muted-foreground leading-relaxed list-decimal list-inside flex flex-col gap-3 mb-5">
                  <li>
                    <a href="{{ $pmid('26785480') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Verdin E (2015)</a>, "NAD⁺ in aging, metabolism, and neurodegeneration", <em>Science</em>.
                    <span class="block pl-5">Review: summarises the biochemistry of NAD+ and research into how its cellular levels relate to metabolism and ageing.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('29514064') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Rajman L et al. (2018)</a>, "Therapeutic Potential of NAD-Boosting Molecules: The In Vivo Evidence", <em>Cell Metabolism</em>.
                    <span class="block pl-5">Review: examines the in-vivo evidence for compounds that raise NAD+ levels, and the limits of that evidence.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('33353981') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Covarrubias AJ et al. (2021)</a>, "NAD+ metabolism and its roles in cellular processes during ageing", <em>Nature Reviews Molecular Cell Biology</em>.
                    <span class="block pl-5">Review: covers NAD+ synthesis and consumption pathways and their study in ageing research.</span>
                  </li>
                </ol>
                <h3 class="text-base font-semibold mb-2 text-primary">Limits of the evidence</h3>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                  <li>These are reviews of cellular and animal research. They do not establish that supplying NAD+ is safe or effective for any human or veterinary use.</li>
                  <li>Much of the literature concerns NAD+ precursors, such as nicotinamide riboside and nicotinamide mononucleotide, rather than NAD+ itself. Findings for one do not transfer automatically to the other.</li>
                  <li>The publications studied the compound, not this pen kit or the pen format.</li>
                  <li>Researchers should read the original publications for full methods, results and limitations.</li>
                </ul>
              </section>

              <!--  Kit Format  -->
              <section id="kit-format" aria-labelledby="format-heading">
                <h2 id="format-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Pen Kit Format</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The kit supplies NAD+ in a 3ml pen device with five micro needles, as an alternative to the <a href="/products/nad" class="text-blue-700 hover:underline">standard NAD+ research vial</a>. Laboratories may use the format to study delivery-volume consistency and handling.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">The pen format does not change the research-only status of the product.</p>
              </section>

              <!--  Storage & Handling  -->
              <section id="storage-handling" aria-labelledby="storage-heading">
                <h2 id="storage-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Storage &amp; Handling</h2>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1 mb-3">
                  <li>Storage condition stated on the supplied COA for the tested powder sample: −10 °C to −25 °C.</li>
                  <li>Keep the pen and needles sealed in their packaging until use.</li>
                  <li>Dispose of used needles in a sharps container, following your laboratory's procedures.</li>
                </ul>
                <p class="text-sm text-muted-foreground leading-relaxed">The COA storage condition applies to the tested powder sample. The manufacturer documentation supplied does not include storage conditions, stability data or in-use stability for the finished pen. Researchers should follow their own validated laboratory procedures.</p>
              </section>

              <!--  FAQs  -->
              <section id="faq" aria-labelledby="faq-heading">
                <h2 id="faq-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">NAD+ Pen Kit FAQs</h2>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is included in the NAD+ pen kit?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">One 3ml pen containing NAD+ 500mg and five 32G micro needles (4mm). See <a href="#specifications" class="text-blue-700 hover:underline">Specifications &amp; Contents</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How much does the kit cost?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The NAD+ 500mg Pen Kit is {{ \App\Services\SaleService::displayLabel($product['price'] ?? '£59.50') }}. UK delivery is free on orders of £50 or more.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Does this kit contain anything besides NAD+?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No. The packaging and the supplied certificate cover NAD+ alone. Blends of several peptides are sold separately, such as the <a href="/products/glow-ghk-cu-pen-kit" class="text-blue-700 hover:underline">GLOW GHK-CU 70mg Pen Kit</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is NAD+ a peptide?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No. NAD+ is a dinucleotide coenzyme. The supplier's certificate uses a template headed "Peptide Name", but the compound is not a peptide. See <a href="#what-is-nad" class="text-blue-700 hover:underline">What Is NAD+?</a></p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is there a Certificate of Analysis?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Yes. The supplier's certificate for a tested powder sample reports 99.6% HPLC purity, 0.4% total impurities, 1.5% sodium salt and heavy metals within specification. These are results for the powder sample, not independently verified results for the finished pen kit. See <a href="#coa" class="text-blue-700 hover:underline">Certificate of Analysis</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is the difference between the pen kit and the NAD+ vial?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The compound is the same. The pen kit supplies it in a 3ml pen with micro needles, while the <a href="/products/nad" class="text-blue-700 hover:underline">NAD+ vial</a> is a lyophilised powder in a standard vial.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is NAD+ a licensed medicine in the UK?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No. This kit is sold as research material for laboratory use only.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How should the kit be stored?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The supplied COA gives −10 °C to −25 °C for the powder sample. No storage data for the finished pen were supplied. See <a href="#storage-handling" class="text-blue-700 hover:underline">Storage &amp; Handling</a>.</p>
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
                  <p>The Research Chem UK NAD+ 500mg Pen Kit is supplied strictly for laboratory and analytical research. It is not intended for human or veterinary administration, diagnosis, treatment, prevention of disease or use as a therapeutic product, and the pen format does not change this. No claims are made about human benefits or medical effectiveness.</p>
                  <p>Researchers are responsible for ensuring that handling, storage, use and disposal comply with applicable laboratory, institutional and regulatory requirements. See our <a href="{{ route('compliance') }}" class="text-blue-700 hover:underline">compliance information</a>.</p>
                  <p><strong class="text-accent">For laboratory research only. Not for human or veterinary use.</strong></p>
                </div>
              </section>

            </div>
