            {{--
              PT-141 10mg pen kit detail content. Sources:
              - Kit contents/specification: the supplied packaging image only (PT-141 10mg, 3ml pen,
                5 × 32G 4mm micro needles) and product data ($product).
              - No Certificate of Analysis has been published for PT-141 (/coa: "available on request"),
                so no purity, impurity, CAS, molecular formula/weight or storage values are stated. Add a COA
                section here (see ipamorelin-pen-kit.blade.php) once a certificate is supplied.
              - Research references: PubMed records (PMIDs below), verified 4 Dec 2026 via NCBI E-utilities.
                Clinical sexual-function trials are deliberately not cited, to avoid implying a human use.
            --}}
            @php
                $pmid = fn (string $id) => 'https://pubmed.ncbi.nlm.nih.gov/' . $id . '/';
                $vialUrl = '/products/pt-141-uk-bremelanotide-research-peptide';
            @endphp
            <div class="mt-12 border-t border-border pt-10 flex flex-col gap-10">

              <!--  Overview  -->
              <section id="overview" aria-labelledby="overview-heading">
                <h2 id="overview-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">PT-141 10mg Pen Kit for Laboratory Research</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The Research Chem UK PT-141 10mg Pen Kit supplies 10mg of the research peptide PT-141 (bremelanotide) in a 3ml peptide pen, together with five 32G micro needles (4mm). It is sold strictly as research material for laboratory use. The same peptide is also available as a standard <a href="{{ $vialUrl }}" class="text-blue-700 hover:underline">PT-141 10mg research vial</a>.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">PT-141 is a synthetic cyclic peptide that acts on melanocortin receptors. It is not a licensed medicine in the UK. Other kits in the range are listed on the <a href="{{ route('pen-kits') }}" class="text-blue-700 hover:underline">Pen Kits</a> page.</p>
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
                          ['Peptide', 'PT-141 (bremelanotide)'],
                          ['Peptide content', '10mg'],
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
                <h2 id="specs-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">PT-141 Pen Kit Specifications &amp; Contents</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                      <caption class="sr-only">PT-141 10mg Pen Kit specifications</caption>
                      <thead>
                        <tr class="bg-card">
                          <th class="text-left p-3 border border-border font-semibold text-primary">Specification</th>
                          <th class="text-left p-3 border border-border font-semibold text-primary">Details</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php
                          $specs = [
                            ['Product', 'PT-141'],
                            ['Peptide content', '10mg'],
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
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">1 × 3ml peptide pen</strong> containing PT-141 10mg</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span><strong class="text-primary">5 × 32G micro needles</strong>, 4mm</span></li>
                      <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0 mt-2"></span><span>Presentation box with a printed parts guide, labelled "For Research Purposes Only — Not for Human or Veterinary Use"</span></li>
                    </ul>
                    <p class="text-xs text-muted-foreground leading-relaxed mt-4">Contents are as shown on the kit packaging. The pen cap, needle covers and dose dial shown in the parts guide are parts of the pen and needles, not separate accessories. The packaging image shows the kit's contents only; it does not demonstrate purity or quality. Diluents and other laboratory consumables are not included.</p>
                  </div>
                </div>
              </section>

              <!--  Product Documentation  -->
              <section id="documentation" class="scroll-mt-28" aria-labelledby="docs-heading">
                <h2 id="docs-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Product Documentation</h2>
                <div class="flex items-start gap-3 p-4 rounded-xl border border-blue-200 bg-[#f0f7ff]">
                  <i data-lucide="file-text" class="w-5 h-5 shrink-0 mt-0.5 text-blue-700"></i>
                  <div class="text-sm text-muted-foreground leading-relaxed">
                    <p class="mb-2"><strong class="text-primary">Certificate of Analysis:</strong> a COA for PT-141 has not yet been published on this site. It is available on request: <a href="{{ route('contact') }}" class="text-blue-700 hover:underline">contact us</a> with the product name or your order reference.</p>
                    <p>Until a certificate is published, this page does not state purity, impurity, molecular weight, molecular formula or CAS number values. <a href="{{ route('coa') }}" class="text-blue-700 hover:underline">All Certificates of Analysis &rarr;</a></p>
                  </div>
                </div>
              </section>

              <!--  What Is PT-141?  -->
              <section id="what-is-pt-141" aria-labelledby="what-is-heading">
                <h2 id="what-is-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">What Is PT-141?</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">PT-141, also known as bremelanotide, is a synthetic cyclic heptapeptide. It is an analogue of alpha-melanocyte-stimulating hormone (α-MSH) and was developed from the related peptide melanotan II.</p>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">In research, PT-141 is studied as a melanocortin receptor agonist, mainly at the MC3 and MC4 receptors. Laboratory work has covered melanocortin receptor signalling, analytical methods for quantifying the peptide, and in-vitro cell models.</p>
                <p class="text-sm text-muted-foreground leading-relaxed">PT-141 is not a licensed medicine in the UK. For more background, see the <a href="{{ $vialUrl }}" class="text-blue-700 hover:underline">PT-141 vial page</a>.</p>
              </section>

              <!--  Published Research: Scope & Limits  -->
              <section id="published-research" aria-labelledby="research-heading">
                <h2 id="research-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Published Research: Scope &amp; Limits</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-4">The PubMed-indexed publications below are labelled by study type. They describe what was studied, not proven effects.</p>
                <ol class="text-sm text-muted-foreground leading-relaxed list-decimal list-inside flex flex-col gap-3 mb-5">
                  <li>
                    <a href="{{ $pmid('32353679') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Sauter M et al. (2020)</a>, <em>Journal of Pharmaceutical and Biomedical Analysis</em>.
                    <span class="block pl-5">Analytical method study: an ultra-sensitive UHPLC-MS/MS method for quantifying bremelanotide.</span>
                  </li>
                  <li>
                    <a href="{{ $pmid('39197897') }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 hover:underline">Suzuki S et al. (2024)</a>, <em>Anticancer Research</em>.
                    <span class="block pl-5">In-vitro study: effects of the melanocortin receptor agonist bremelanotide on cultured glioblastoma cells.</span>
                  </li>
                </ol>
                <h3 class="text-base font-semibold mb-2 text-primary">Limits of the evidence</h3>
                <ul class="text-sm text-muted-foreground leading-relaxed list-disc list-inside flex flex-col gap-1">
                  <li>In-vitro and analytical findings do not establish any effect, safety or effectiveness in humans or animals.</li>
                  <li>Published clinical work on bremelanotide concerns a separately manufactured prescription formulation. It does not establish the identity, quality, safety or effectiveness of this research product.</li>
                  <li>The publications studied the peptide itself. They are not studies of this pen kit or the pen format.</li>
                  <li>Researchers should read the original publications for full methods, results and limitations.</li>
                </ul>
              </section>

              <!--  Kit Format  -->
              <section id="kit-format" aria-labelledby="format-heading">
                <h2 id="format-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">Pen Kit Format</h2>
                <p class="text-sm text-muted-foreground leading-relaxed mb-3">The kit supplies PT-141 in a 3ml pen device with five micro needles, as an alternative to the <a href="{{ $vialUrl }}" class="text-blue-700 hover:underline">standard PT-141 research vial</a>. Laboratories may use the format to study delivery-volume consistency and handling.</p>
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
                <h2 id="faq-heading" class="text-xl font-bold mb-4 text-primary" style="font-family: var(--font-heading)">PT-141 Pen Kit FAQs</h2>
                <div class="flex flex-col gap-5">
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is included in the PT-141 pen kit?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">One 3ml peptide pen containing PT-141 10mg and five 32G micro needles (4mm). See <a href="#specifications" class="text-blue-700 hover:underline">Specifications &amp; Contents</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">How much does the kit cost?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The PT-141 10mg Pen Kit is {{ \App\Services\SaleService::displayLabel($product['price'] ?? '£59.50') }}. UK delivery is free on orders of £50 or more.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is PT-141 the same as bremelanotide?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Yes. PT-141 is the development code for the peptide bremelanotide. See <a href="#what-is-pt-141" class="text-blue-700 hover:underline">What Is PT-141?</a></p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is there a Certificate of Analysis?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">A COA has not yet been published for PT-141. It is available on request. See <a href="#documentation" class="text-blue-700 hover:underline">Product Documentation</a>.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">What is the difference between the pen kit and the PT-141 vial?</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">The peptide is the same. The pen kit supplies it in a 3ml pen with micro needles, while the <a href="{{ $vialUrl }}" class="text-blue-700 hover:underline">PT-141 vial</a> is a lyophilised powder in a standard vial.</p>
                  </div>
                  <div>
                    <h3 class="text-base font-semibold mb-2 text-primary">Is PT-141 a licensed medicine in the UK?</h3>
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
                  <p>The Research Chem UK PT-141 10mg Pen Kit is supplied strictly for laboratory and analytical research. It is not intended for human or veterinary administration, diagnosis, treatment, prevention of disease or use as a therapeutic product, and the pen format does not change this. No claims are made about human benefits or medical effectiveness.</p>
                  <p>Researchers are responsible for ensuring that handling, storage, use and disposal comply with applicable laboratory, institutional and regulatory requirements. See our <a href="{{ route('compliance') }}" class="text-blue-700 hover:underline">compliance information</a>.</p>
                  <p><strong class="text-accent">For laboratory research only. Not for human or veterinary use.</strong></p>
                </div>
              </section>

            </div>
