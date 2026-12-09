            {{--
              MOT-C (MOTS-c) 40mg pen kit detail content. Sources:
              - Kit contents/specification: the supplied packaging image only (MOT-C 40mg, 3ml pen,
                5 × 32G 4mm micro needles) and product data ($product).
              - No Certificate of Analysis has been published for MOTS-c (/coa: "available on request"),
                so no purity, impurity, CAS, molecular formula/weight or storage values are stated, even
                though the vial record carries identity values. Add a COA section here (see
                ipamorelin-pen-kit.blade.php) once a certificate is supplied.
              - Compound background describes the published peptide (16 amino acids, mitochondrial-encoded)
                rather than analytical results for this product.
              - Research references: PubMed records (PMIDs below), verified 4 Dec 2026 via NCBI E-utilities.
            --}}
            @php
                $pmid = fn (string $id) => 'https://pubmed.ncbi.nlm.nih.gov/' . $id . '/';
                $vialUrl = '/products/mots-c-uk-mitochondrial-derived-research-peptide-hplc-verified-batch-coa';
            @endphp
            <div class="mt-12 border-t border-border pt-10 flex flex-col gap-10">

              <!--  Overview  -->
              <section id="overview" aria-labelledby="overview-heading">
                <h2 id="overview-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">MOT-C 40mg Pen Kit for Laboratory Research</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The Research Chem UK MOT-C 40mg Pen Kit supplies 40mg of the research peptide MOT-C in a 3ml peptide pen, together with five 32G micro needles (4mm). It is sold strictly as research material for laboratory use. The same peptide is also available as a standard <a href="{{ $vialUrl }}" class="text-blue-700 hover:underline">MOTS-c 40mg research vial</a>.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3"><strong class="text-primary">MOT-C is the packaging's shortened form of MOTS-c</strong>, a peptide encoded in mitochondrial DNA. Both names refer to the same compound. It is not a licensed medicine in the UK. Other kits in the range are listed on the <a href="{{ route('pen-kits') }}" class="text-blue-700 hover:underline">Pen Kits</a> page.</p>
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
                          ['Peptide', 'MOT-C (MOTS-c)'],
                          ['Peptide content', '40mg'],
                          ['Format', 'Peptide pen kit'],
                          ['Pen volume', '3ml'],
                          ['Needles', '5 × 32G micro needles (4mm)'],
                          ['Documentation', 'Certificate of Analysis available on request'],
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
                <h2 id="specs-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">MOT-C Pen Kit Specifications &amp; Contents</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                      <caption class="sr-only">MOT-C 40mg Pen Kit specifications</caption>
                      <thead>
                        <tr class="bg-card">
                          <th class="text-left p-3 border border-border font-semibold text-primary">Specification</th>
                          <th class="text-left p-3 border border-border font-semibold text-primary">Details</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php
                          $specs = [
                            ['Product', 'MOT-C'],
                            ['Peptide content', '40mg'],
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
                    <p class="text-xs text-muted-foreground leading-relaxed mt-3">Purity, molecular weight, molecular formula and CAS number are not published for this kit, because no Certificate of Analysis has been issued for it yet.</p>
                  </div>
                  <div class="p-5 rounded-xl border border-blue-200 bg-[#f0f7ff]">
                    <h3 class="text-base font-semibold mb-3 text-primary">What's in the Kit</h3>
                    <ul class="text-sm text-muted-foreground leading-relaxed flex flex-col gap-2">
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">1 × 3ml peptide pen</strong> containing MOT-C 40mg</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">5 × 32G micro needles</strong>, 4mm</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span>Presentation box with a printed parts guide, labelled "For Research Purposes Only — Not for Human or Veterinary Use"</span></li>
                    </ul>
                    <p class="text-xs text-muted-foreground leading-relaxed mt-4">Contents are as shown on the kit packaging. The pen cap, needle covers and dose dial shown in the parts guide are parts of the pen and needles, not separate accessories. The packaging shows the kit's contents only; it does not demonstrate purity, composition or quality. Diluents and other laboratory consumables are not included.</p>
                  </div>
                </div>
              </section>

              <!--  Product Documentation  -->
              <section id="documentation" class="scroll-mt-28" aria-labelledby="docs-heading">
                <h2 id="docs-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Product Documentation</h2>
                <div class="flex items-start gap-3 p-4 rounded-xl border border-blue-200 bg-[#f0f7ff]">
                  <i data-lucide="file-text" class="w-5 h-5 shrink-0 mt-0.5 text-blue-700"></i>
                  <div class="text-sm text-muted-foreground leading-relaxed">
                    <p class="mb-2"><strong class="text-primary">Certificate of Analysis:</strong> a COA for MOT-C has not yet been published on this site. It is available on request: <a href="{{ route('contact') }}" class="text-blue-700 hover:underline">contact us</a> with the product name or your order reference.</p>
                    <p>Until a certificate is published, this page does not state purity, impurity, molecular weight, molecular formula or CAS number values, and this kit is not described as independently tested. <a href="{{ route('coa') }}" class="text-blue-700 hover:underline">All Certificates of Analysis &rarr;</a></p>
                  </div>
                </div>
              </section>

              <!--  What Is MOT-C?  -->
              <section id="what-is-mot-c" aria-labelledby="what-is-heading">
                <h2 id="what-is-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">What Is MOT-C (MOTS-c)?</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">MOTS-c stands for "mitochondrial open reading frame of the twelve S ribosomal RNA type-c". It is a short peptide of 16 amino acids, first described in 2015.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">What makes it unusual is where its instructions come from. Almost every protein in a cell is encoded by DNA in the nucleus, but MOTS-c is encoded within mitochondrial DNA, inside the cell's own energy-producing compartments. It belongs to a small group known as mitochondrial-derived peptides, which are studied as possible signals from the mitochondria to the rest of the cell.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">Laboratory work on MOTS-c has examined its relationship with cellular energy sensing, particularly the enzyme AMPK, and how its levels change in cells and tissues under different conditions. It is used as a research tool in studies of mitochondrial signalling and energy metabolism.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">MOTS-c is not a licensed medicine in the UK. For more background, see the <a href="{{ $vialUrl }}" class="text-blue-700 hover:underline">MOTS-c vial page</a>.</p>
              </section>

              <!--  Published Research: Scope & Limits  -->
              <section id="published-research" aria-labelledby="research-heading">
                <h2 id="research-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Published Research: Scope &amp; Limits</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-4">The PubMed-indexed publications below are labelled by study type. They describe what was studied, not proven effects.</p>
                <ol class="text-sm text-muted-foreground leading-relaxed list-decimal list-inside flex flex-col gap-3 mb-5">
                  <li>
                    <a href="{{ $pmid('25738459') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Lee C et al. (2015)</a>, <em>Cell Metabolism</em>.
                    <span class="block pl-5">Discovery paper: cell and mouse study that identified MOTS-c as a mitochondrial-derived peptide and examined its relationship with AMPK signalling and metabolism.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('32776825') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Merry TL et al. (2020)</a>, "Mitochondrial-derived peptides in energy metabolism", <em>American Journal of Physiology: Endocrinology and Metabolism</em>.
                    <span class="block pl-5">Review: summarises what is known about mitochondrial-derived peptides, including MOTS-c, and where the evidence is incomplete.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('33473109') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Reynolds JC et al. (2021)</a>, <em>Nature Communications</em>.
                    <span class="block pl-5">Animal and human observational study: how MOTS-c levels respond to exercise, and muscle measurements in mice.</span>
                  </li>
                </ol>
                <h3 class="text-base font-semibold mb-2 text-primary">Limits of the evidence</h3>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                  <li>The research is largely in cells and animals. It does not establish that supplying MOTS-c is safe or effective for any human or veterinary use.</li>
                  <li>Human work has mostly measured naturally occurring MOTS-c levels, which is not the same as studying administered peptide.</li>
                  <li>The publications studied the peptide itself. They are not studies of this pen kit or the pen format.</li>
                  <li>Researchers should read the original publications for full methods, results and limitations.</li>
                </ul>
              </section>

              <!--  Kit Format  -->
              <section id="kit-format" aria-labelledby="format-heading">
                <h2 id="format-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Pen Kit Format</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The kit supplies MOT-C in a 3ml pen device with five micro needles, as an alternative to the <a href="{{ $vialUrl }}" class="text-blue-700 hover:underline">standard MOTS-c research vial</a>. Laboratories may use the format to study delivery-volume consistency and handling.</p>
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
                <h2 id="faq-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">MOT-C Pen Kit FAQs</h2>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is included in the MOT-C pen kit?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">One 3ml peptide pen containing MOT-C 40mg and five 32G micro needles (4mm). See <a href="#specifications" class="text-blue-700 hover:underline">Specifications &amp; Contents</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is MOT-C the same as MOTS-c?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Yes. "MOT-C" is the shortened form printed on the packaging; the peptide is published as MOTS-c. See <a href="#what-is-mot-c" class="text-blue-700 hover:underline">What Is MOT-C (MOTS-c)?</a></p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How much does the kit cost?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The MOT-C 40mg Pen Kit is {{ \App\Services\SaleService::displayLabel($product['price'] ?? '£79.50') }}. UK delivery is free on orders of £50 or more.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is there a Certificate of Analysis?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">A COA has not yet been published for MOT-C. It is available on request. See <a href="#documentation" class="text-blue-700 hover:underline">Product Documentation</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is the difference between the pen kit and the MOTS-c vial?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The peptide is the same. The pen kit supplies it in a 3ml pen with micro needles, while the <a href="{{ $vialUrl }}" class="text-blue-700 hover:underline">MOTS-c vial</a> is a lyophilised powder in a standard vial.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is MOTS-c a licensed medicine in the UK?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">No. This kit is sold as research material for laboratory use only.</p>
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
                  <p>The Research Chem UK MOT-C 40mg Pen Kit is supplied strictly for laboratory and analytical research. It is not intended for human or veterinary administration, diagnosis, treatment, prevention of disease or use as a therapeutic product, and the pen format does not change this. No claims are made about human benefits or medical effectiveness.</p>
                  <p>Researchers are responsible for ensuring that handling, storage, use and disposal comply with applicable laboratory, institutional and regulatory requirements. See our <a href="{{ route('compliance') }}" class="text-blue-700 hover:underline">compliance information</a>.</p>
                  <p><strong class="text-accent">For laboratory research only. Not for human or veterinary use.</strong></p>
                </div>
              </section>

            </div>
