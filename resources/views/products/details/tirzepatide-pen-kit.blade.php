            {{--
              Tirzepatide 40mg pen kit detail content. Sources:
              - Kit contents/specification: the supplied packaging image (Tirzepatide 40mg, 3ml pen,
                5 × 32G 4mm micro needles) and product data ($product).
              - COA table: /assets/images/coa/coa-tirzepatide.png (Changsha DuoLe Technology Co., Ltd.,
                report date 2026-05-22). Same certificate as the Tirzepatide vial. It covers the tested
                powder sample, not the finished pen kit.
              - Identity values (C225H348N48O68, 4813.50) agree between the certificate and PubChem
                CID 166567236, so they are published. The certificate prints "N/A" for CAS, so no CAS
                number is published on this page.
              - Research references: PubMed records (PMIDs below), verified 4 Dec 2026 via NCBI
                E-utilities. Efficacy and outcome trials of the licensed medicine are deliberately not
                cited, to avoid implying a therapeutic use for this research product.
            --}}
            @php
                $pmid = fn (string $id) => 'https://pubmed.ncbi.nlm.nih.gov/' . $id . '/';
                $coaFull = '/assets/images/coa/coa-tirzepatide.png?v=4';
            @endphp
            <div class="mt-12 border-t border-border pt-10 flex flex-col gap-10">

              <!--  Overview  -->
              <section id="overview" aria-labelledby="overview-heading">
                <h2 id="overview-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Tirzepatide 40mg Pen Kit for Laboratory Research</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The Research Chem UK Tirzepatide 40mg Pen Kit supplies 40mg of the research peptide tirzepatide in a 3ml peptide pen, together with five 32G micro needles (4mm). It is sold strictly as research material for laboratory use. The same peptide is also available as a standard <a href="/products/tirzepatide" class="text-blue-700 hover:underline">Tirzepatide research vial</a>.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Tirzepatide is a synthetic peptide that acts as a dual agonist at the GIP and GLP-1 receptors. The material supplied here is research-grade and is not a licensed medicine. Other kits in the range are listed on the <a href="{{ route('pen-kits') }}" class="text-blue-700 hover:underline">Pen Kits</a> page, including the <a href="/products/retatrutide-pen-kit" class="text-blue-700 hover:underline">Retatrutide 40mg Pen Kit</a>.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The supplier's Certificate of Analysis for the tested powder sample reports an HPLC purity of 98.6% against a specification of ≥98.0%. The certificate covers the powder sample, not the finished pen kit.</p>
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
                          ['Peptide', 'Tirzepatide'],
                          ['Peptide content', '40mg'],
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
                <h2 id="specs-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Tirzepatide Pen Kit Specifications &amp; Contents</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                      <caption class="sr-only">Tirzepatide 40mg Pen Kit specifications</caption>
                      <thead>
                        <tr class="bg-card">
                          <th class="text-left p-3 border border-border font-semibold text-primary">Specification</th>
                          <th class="text-left p-3 border border-border font-semibold text-primary">Details</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php
                          $specs = [
                            ['Product', 'Tirzepatide'],
                            ['Peptide content', '40mg'],
                            ['Peptide class', 'Dual GIP and GLP-1 receptor agonist'],
                            ['Molecular formula', 'C₂₂₅H₃₄₈N₄₈O₆₈'],
                            ['Molecular weight', '4813.50 (supplied COA)'],
                            ['CAS number', 'Not stated on the supplied COA'],
                            ['Format', 'Peptide pen kit'],
                            ['Pen volume', '3ml'],
                            ['Needle quantity', '5'],
                            ['Needle gauge', '32G'],
                            ['Needle length', '4mm'],
                            ['Brand', 'Research Chem UK'],
                            ['Price', \App\Services\SaleService::displayLabel($product['price'] ?? '£120')],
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
                    <p class="text-xs text-muted-foreground leading-relaxed mt-3">The formula and molecular weight above are those printed on the supplied certificate, and they agree with the published record for tirzepatide (PubChem CID 166567236). The certificate prints "N/A" in its CAS field, so no CAS number is published here.</p>
                  </div>
                  <div class="p-5 rounded-xl border border-blue-200 bg-[#f0f7ff]">
                    <h3 class="text-base font-semibold mb-3 text-primary">What's in the Kit</h3>
                    <ul class="text-sm text-muted-foreground leading-relaxed flex flex-col gap-2">
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">1 × 3ml peptide pen</strong> containing Tirzepatide 40mg</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">5 × 32G micro needles</strong>, 4mm</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span>Presentation box with a printed parts guide, labelled "For Research Purposes Only — Not for Human or Veterinary Use"</span></li>
                    </ul>
                    <p class="text-xs text-muted-foreground leading-relaxed mt-4">Contents are as shown on the kit packaging. The pen cap, needle covers and dose dial shown in the parts guide are parts of the pen and needles, not separate accessories. The packaging shows the kit's contents only; it does not demonstrate purity, composition or quality. Diluents and other laboratory consumables are not included.</p>
                  </div>
                </div>
              </section>

              <!--  Certificate of Analysis (values transcribed from coa-tirzepatide.png — update together with that file)  -->
              <section id="coa" class="scroll-mt-28" aria-labelledby="coa-heading">
                <h2 id="coa-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Tirzepatide Certificate of Analysis</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-5">The results below are taken directly from the supplier's Certificate of Analysis for a <strong>tested tirzepatide powder sample</strong>. They are <strong>not independently verified results for the finished pen kit</strong>, and the certificate does not state a batch number.</p>

                <div class="flex flex-col sm:flex-row gap-6 items-start">
                  <a href="{{ $coaFull }}" target="_blank" rel="noopener" class="block shrink-0 w-40 sm:w-48 border border-border rounded-lg overflow-hidden bg-white shadow-xs hover:shadow-md transition-shadow" aria-label="Open the full Tirzepatide Certificate of Analysis (opens in a new tab)">
                    <img src="/assets/images/coa/coa-tirzepatide-thumb.webp" alt="Tirzepatide Certificate of Analysis from Changsha DuoLe Technology, report date 22 May 2026" width="360" height="392" loading="lazy" decoding="async" class="w-full h-auto">
                  </a>
                  <div class="flex-1 min-w-0">
                    <div class="overflow-x-auto mb-3">
                      <table class="w-full text-sm border-collapse">
                        <caption class="sr-only">Results from the supplied Tirzepatide Certificate of Analysis</caption>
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
                              ['Purity (HPLC)', '98.6%', '≥98.0%'],
                              ['Appearance', 'Conforms (white to off-white powder)', 'White powder'],
                              ['Solubility', 'Conforms', 'Soluble in water'],
                              ['Water content (Karl Fischer)', '4.5%', '≤8.0%'],
                              ['Total impurities (HPLC)', '0.4%', '≤2.0%'],
                              ['Largest single impurity (HPLC)', '0.2%', '≤1.0%'],
                              ['Acetonitrile residue', 'Less than 0.041%', '≤0.041%'],
                              ['Dichloromethane residue', 'Less than 0.060%', '≤0.060%'],
                              ['N,N-Dimethylformamide residue', 'Less than 0.068%', '≤0.068%'],
                              ['Sodium salt', '1.5%', '≤5.0%'],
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
                    <p class="text-xs text-muted-foreground leading-relaxed mb-3">The certificate's identity fields (C₂₂₅H₃₄₈N₄₈O₆₈, molecular weight 4813.50) agree with the published record for tirzepatide. Its CAS field reads "N/A". The sample tested was 10.08mg of powder, which is the analytical sample size, not the quantity supplied in this kit.</p>
                    <a href="{{ $coaFull }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-bold text-white bg-[#0052a3] hover:bg-[#003d7a] transition-colors">
                      <i data-lucide="file-text" class="w-4 h-4"></i>
                      <span>View Tirzepatide COA</span>
                    </a>
                  </div>
                </div>

                <p class="text-xs text-muted-foreground leading-relaxed mt-5">A batch-specific COA for your order can be requested by <a href="{{ route('contact') }}" class="text-blue-700 hover:underline">contacting us</a> with your order reference. <a href="{{ route('coa') }}" class="text-blue-700 hover:underline">All Certificates of Analysis &rarr;</a></p>
              </section>

              <!--  What Is Tirzepatide?  -->
              <section id="what-is-tirzepatide" aria-labelledby="what-is-heading">
                <h2 id="what-is-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">What Is Tirzepatide?</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Tirzepatide is a synthetic 39-amino-acid peptide. Its design is based on the sequence of glucose-dependent insulinotropic polypeptide (GIP), modified so that it also activates the glucagon-like peptide-1 (GLP-1) receptor. A fatty-acid chain attached to the peptide promotes binding to albumin, which research has examined as a way of extending how long the peptide persists in circulation.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Because it activates two incretin receptors rather than one, tirzepatide is used as a reference compound in laboratory work on receptor pharmacology. Published research has characterised how it engages each receptor, how those signalling responses differ from the natural hormones, and how the peptide behaves in pharmacokinetic models.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">The research-grade material supplied here is not a licensed medicine and is not supplied for any medical purpose. For more background, see the <a href="/products/tirzepatide" class="text-blue-700 hover:underline">Tirzepatide vial page</a>.</p>
              </section>

              <!--  Published Research: Scope & Limits  -->
              <section id="published-research" aria-labelledby="research-heading">
                <h2 id="research-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Published Research: Scope &amp; Limits</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-4">The PubMed-indexed publications below are labelled by study type. They describe what was studied, not proven effects.</p>
                <ol class="text-sm text-muted-foreground leading-relaxed list-decimal list-inside flex flex-col gap-3 mb-5">
                  <li>
                    <a href="{{ $pmid('30473097') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Coskun T et al. (2018)</a>, <em>Molecular Metabolism</em>.
                    <span class="block pl-5">Discovery paper: in-vitro receptor characterisation and animal work on the dual GIP and GLP-1 receptor agonist later named tirzepatide, with early clinical pharmacology.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('32730231') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Willard FS et al. (2020)</a>, "Tirzepatide is an imbalanced and biased dual GIP and GLP-1 receptor agonist", <em>JCI Insight</em>.
                    <span class="block pl-5">In-vitro pharmacology study: how the peptide engages each receptor and how its signalling bias differs from the natural hormones.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('38356317') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Schneck K et al. (2024)</a>, "Population pharmacokinetics of the GIP/GLP receptor agonist tirzepatide", <em>CPT: Pharmacometrics &amp; Systems Pharmacology</em>.
                    <span class="block pl-5">Pharmacokinetic modelling study: how measured concentrations vary across a study population. It is not a study of treatment outcomes.</span>
                  </li>
                </ol>
                <h3 class="text-base font-semibold mb-2 text-primary">Limits of the evidence</h3>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                  <li>Published clinical work on tirzepatide concerns a separately manufactured, licensed prescription medicine. It does not establish the identity, quality, safety or effectiveness of this research product, which is not a medicine.</li>
                  <li>Research-grade material is not manufactured, tested or released to the standards that apply to a licensed medicine.</li>
                  <li>The publications studied the peptide itself. They are not studies of this pen kit or the pen format.</li>
                  <li>Researchers should read the original publications for full methods, results and limitations.</li>
                </ul>
              </section>

              <!--  Kit Format  -->
              <section id="kit-format" aria-labelledby="format-heading">
                <h2 id="format-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Pen Kit Format</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The kit supplies tirzepatide in a 3ml pen device with five micro needles, as an alternative to the <a href="/products/tirzepatide" class="text-blue-700 hover:underline">standard Tirzepatide research vial</a>. Laboratories may use the format to study delivery-volume consistency and handling.</p>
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
                <h2 id="faq-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Tirzepatide Pen Kit FAQs</h2>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is included in the Tirzepatide pen kit?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">One 3ml peptide pen containing Tirzepatide 40mg and five 32G micro needles (4mm). See <a href="#specifications" class="text-blue-700 hover:underline">Specifications &amp; Contents</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How much does the kit cost?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The Tirzepatide 40mg Pen Kit is {{ \App\Services\SaleService::displayLabel($product['price'] ?? '£120') }}. UK delivery is free on orders of £50 or more.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is there a Certificate of Analysis?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Yes. The supplier's certificate for a tested powder sample reports 98.6% HPLC purity, 0.4% total impurities, 1.5% sodium salt and heavy metals within specification. These are results for the powder sample, not independently verified results for the finished pen kit. See <a href="#coa" class="text-blue-700 hover:underline">Certificate of Analysis</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is this the same as the licensed prescription medicine?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No. Tirzepatide is the active ingredient of licensed prescription medicines made by a pharmaceutical manufacturer. This is research-grade material, sold for laboratory use only, and it is not manufactured, tested or released to the standards that apply to a licensed medicine.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Why is no CAS number shown?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The supplied certificate prints "N/A" in its CAS field, so this page does not publish one. The molecular formula and weight it does state agree with the published record for tirzepatide.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is the difference between the pen kit and the Tirzepatide vial?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The peptide is the same. The pen kit supplies it in a 3ml pen with micro needles, while the <a href="/products/tirzepatide" class="text-blue-700 hover:underline">Tirzepatide vial</a> is a lyophilised powder in a standard vial.</p>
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
                  <p>The Research Chem UK Tirzepatide 40mg Pen Kit is supplied strictly for laboratory and analytical research. It is not intended for human or veterinary administration, diagnosis, treatment, prevention of disease or use as a therapeutic product, and the pen format does not change this. No claims are made about human benefits or medical effectiveness, and this product is not offered as an alternative to any licensed medicine.</p>
                  <p>Researchers are responsible for ensuring that handling, storage, use and disposal comply with applicable laboratory, institutional and regulatory requirements. See our <a href="{{ route('compliance') }}" class="text-blue-700 hover:underline">compliance information</a>.</p>
                  <p><strong class="text-accent">For laboratory research only. Not for human or veterinary use.</strong></p>
                </div>
              </section>

            </div>
