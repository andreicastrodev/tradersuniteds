@php
    // Factor names and scores are passed from controller
    $factorNames = $factorNames ?? [
        'Legal and Compliance',
        'Security & Risk Management',
        'Product Range & Offering',
        'Company Stability, Integrity and Transparency',
        'Fees & Pricing',
        'Trading Platform & Technology',
        'Customer Experience & Support'
    ];
    $factorScores = $factorScores ?? ($company->factors->pluck('score')->toArray() ?? []);
@endphp

<section id="cor_section" class="rating-view-cor-section" style="scroll-margin-top:120px;">
    <div class="rating-view-cor-section-container row mx-auto">
        <h3 class="cor-title">Comprehensive Organization Rating
        </h3>
        <div class="dis2 rating-view-landing-section-header w-100 row col-12" style="padding:0;">
            <div class="col-12 col-lg-8 order-2 order-lg-1" style="padding:0;">
                <div class="rating-view-landing-section-header-details cor-section" style="padding-bottom: 0;">
                    <div class="cor-content">
                        @if(!empty($accordionSections) && count($accordionSections) > 0)
                            <div class="accordion" id="corAccordion" role="tablist">
                                @foreach($accordionSections as $index => $section)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading-{{ $section['id'] }}">
                                            <button 
                                                class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" 
                                                type="button" 
                                                data-bs-toggle="collapse" 
                                                data-bs-target="#{{ $section['id'] }}" 
                                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" 
                                                aria-controls="{{ $section['id'] }}"
                                                data-section-title="{{ $section['title'] }}"
                                            >
                                                {{ $section['title'] }}
                                            </button>
                                        </h2>
                                        <div 
                                            id="{{ $section['id'] }}" 
                                            class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                                            aria-labelledby="heading-{{ $section['id'] }}" 
                                            data-bs-parent="#corAccordion"
                                        >
                                            <div class="accordion-body">
                                                {!! $section['content'] !!}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            {!! $company->details['rich_text'] !!}
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 order-1 order-lg-2 mx-auto rating-view-cor-section-header-rating d-flex">
                <div class="mx-auto rating-view-cor-section-header-rating-content">
                    <div class="rating-container text-center mx-auto" style="width: 200px;">
                        <svg viewBox="0 0 200 120" style="width: 100%; height: auto;">
                            <defs>
                                @php
                                    // Define color stops
                                    $stops = [
                                        ['offset' => 0,   'color' => '#d34343'], // bad (red)
                                        ['offset' => 25,  'color' => '#ef8a00'], // poor (orange)
                                        ['offset' => 50,  'color' => '#e6d12a'], // fair (yellow)
                                        ['offset' => 75,  'color' => '#7fcf3f'], // good (lime)
                                        ['offset' => 100, 'color' => '#008f4c'], // excellent (green)
                                    ];

                                    // Compute cutoff percentage based on COR (scale 0–10 to 0–100)
                                    $cutoff = min(($cor / 10) * 100, 100);

                                    // Keep only relevant stops up to the cutoff
                                    $filteredStops = collect($stops)
                                        ->filter(fn($s) => $s['offset'] <= $cutoff)
                                        ->values()
                                        ->all();

                                    // If cutoff is between stops, interpolate color between last and next stop
                                    if (count($filteredStops) > 0 && end($filteredStops)['offset'] < $cutoff) {
                                        $prev = end($filteredStops);
                                        $next = collect($stops)->first(fn($s) => $s['offset'] > $cutoff);

                                        if ($next) {
                                            $t = ($cutoff - $prev['offset']) / ($next['offset'] - $prev['offset']);

                                            // simple RGB interpolation
                                            $lerp = fn($a, $b, $t) => round($a + ($b - $a) * $t);
                                            [$r1, $g1, $b1] = sscanf($prev['color'], "#%02x%02x%02x");
                                            [$r2, $g2, $b2] = sscanf($next['color'], "#%02x%02x%02x");
                                            $midColor = sprintf("#%02x%02x%02x",
                                                $lerp($r1, $r2, $t),
                                                $lerp($g1, $g2, $t),
                                                $lerp($b1, $b2, $t)
                                            );

                                            $filteredStops[] = ['offset' => $cutoff, 'color' => $midColor];
                                        }
                                    }
                                @endphp

                                <linearGradient id="ratingGradient-{{ $company->id }}" x1="0%" y1="100%" x2="100%" y2="0%">
                                    @foreach ($filteredStops as $stop)
                                        <stop offset="{{ $stop['offset'] }}%" stop-color="{{ $stop['color'] }}" />
                                    @endforeach
                                </linearGradient>
                            </defs>

                            <path
                                d="M 10 100 A 90 90 0 0 1 190 100"
                                stroke="#e5e5e5"
                                stroke-width="10"
                                fill="none"
                                stroke-linecap="round"
                            />

                            <!-- Dynamic progress arc -->
                            <path
                                id="ratingArc-{{ $company->id }}"
                                d="M 10 100 A 90 90 0 0 1 190 100"
                                stroke="url(#ratingGradient-{{ $company->id }})"
                                stroke-width="10"
                                fill="none"
                                stroke-linecap="round"
                                stroke-dasharray="283"
                                stroke-dashoffset="283"
                                style="transition: stroke-dashoffset 1s ease;"
                            />

                            <!-- Center text -->
                            <text
                                id="ratingValue-{{ $company->id }}"
                                x="100"
                                y="75"
                                text-anchor="middle"
                                font-size="36"
                                font-weight="700"
                                fill="#131313"
                            >
                                {{ number_format($cor, 1) }}
                            </text>
                            <text
                                x="100"
                                y="100"
                                text-anchor="middle"
                                font-size="12"
                                font-weight="500"
                                fill="#878686"
                            >
                                COR SCORE
                            </text>
                        </svg>
                    </div>
                    <div class="cor-ratio-div">
                        @foreach ($factorNames as $index => $name)
                            @php
                                $score = $factorScores[$index] ?? 0;

                                if ($score <= 0) $color = '#eee';
                                elseif ($score >= 9) $color = '#08C165';
                                elseif ($score >= 7) $color = '#7FE100';
                                elseif ($score >= 5) $color = '#D9E600';
                                elseif ($score >= 3) $color = '#F3A600';
                                elseif ($score >= 1) $color = '#D12020';
                                else $color = '#eeeeeeff';
                            @endphp

                            <div class="cor-ratio" 
                                 data-ratio-name="{{ $name }}"
                                 style="cursor: pointer; transition: background-color 0.2s ease, border 0.2s ease, box-shadow 0.2s ease;"
                                 onmouseover="if (!this.classList.contains('active')) this.style.backgroundColor='#f5f5f5'"
                                 onmouseout="if (!this.classList.contains('active')) this.style.backgroundColor='transparent'"
                            >
                                <div class="d-flex">
                                    <div
                                        class="ms-auto"
                                        style="width: 8px; height: 8px; border-radius: 50%; background: {{ $color }};"
                                    ></div>
                                </div>
                                <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 3px;">
                                    {{ number_format($score, 2) }}
                                </h4>
                                <p style="font-size: 10px;">{{ $name }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Animate the rating arc after section is loaded
    document.addEventListener('DOMContentLoaded', function() {
        const ratingArc = document.getElementById('ratingArc-{{ $company->id }}');
        if (ratingArc) {
            const cor = {{ $cor }};
            const cutoff = Math.min((cor / 10) * 100, 100);
            const dashOffset = 283 - (283 * cutoff / 100);
            
            setTimeout(() => {
                // Re-check element exists before accessing style
                const arc = document.getElementById('ratingArc-{{ $company->id }}');
                if (arc) {
                    arc.style.strokeDashoffset = dashOffset;
                }
            }, 100);
        }

        // Initialize COR accordion behavior
        console.log('DOMContentLoaded - checking for initializeCorAccordion');
        console.log('Function exists:', typeof window.initializeCorAccordion === 'function');
        if (typeof window.initializeCorAccordion === 'function') {
            window.initializeCorAccordion();
        } else {
            console.warn('initializeCorAccordion not available yet, will be called after async load');
        }
    });

    // Make function globally accessible for async loading
    window.initializeCorAccordion = function() {
        console.log('initializeCorAccordion called');
        
        const accordion = document.getElementById('corAccordion');
        if (!accordion) {
            console.log('Accordion not found, retrying...');
            // Try again after a short delay if accordion isn't ready yet
            setTimeout(() => {
                if (document.getElementById('corAccordion')) {
                    window.initializeCorAccordion();
                }
            }, 100);
            return;
        }

        // Check if Bootstrap is available
        if (typeof bootstrap === 'undefined') {
            console.warn('Bootstrap is not loaded. Accordion functionality may not work properly.');
            return;
        }

        // Get all accordion buttons and ratio items (re-query to get fresh references)
        const accordionButtons = accordion.querySelectorAll('.accordion-button');
        const ratioItems = document.querySelectorAll('.cor-ratio[data-ratio-name]');
        
        console.log('Initializing COR accordion...');
        console.log('Accordion buttons found:', accordionButtons.length);
        console.log('Ratio items found:', ratioItems.length);
        
        // Helper function to normalize text for comparison
        function normalizeText(text) {
            if (!text) return '';
            // Decode HTML entities first
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = text;
            const decoded = tempDiv.textContent || tempDiv.innerText || '';
            return decoded.toLowerCase()
                .replace(/&amp;/g, 'and')
                .replace(/&/g, 'and')
                .replace(/[^a-z0-9\s]/g, '')
                .replace(/\s+/g, ' ')
                .trim();
        }

        // Map ratio items to accordion sections
        // Use event delegation to handle clicks (works even if elements are added dynamically)
        let corRatioDiv = document.querySelector('.cor-ratio-div');
        console.log('corRatioDiv found:', !!corRatioDiv);
        
        if (corRatioDiv) {
            // Remove any existing listeners by cloning the container
            const newDiv = corRatioDiv.cloneNode(true);
            corRatioDiv.parentNode.replaceChild(newDiv, corRatioDiv);
            corRatioDiv = newDiv; // Update reference to the new element
            console.log('Cloned corRatioDiv');
        }
        
        if (corRatioDiv) {
            console.log('Attaching click listener to corRatioDiv');
            corRatioDiv.addEventListener('click', function(e) {
                console.log('Click event fired on corRatioDiv', e.target);
                
                // Find the clicked ratio item
                const ratioItem = e.target.closest('.cor-ratio[data-ratio-name]');
                console.log('ratioItem found:', !!ratioItem);
                
                if (!ratioItem) {
                    console.log('No ratio item found, target was:', e.target);
                    return;
                }
                
                e.preventDefault();
                e.stopPropagation();
                
                const ratioName = ratioItem.getAttribute('data-ratio-name');
                if (!ratioName) {
                    console.warn('No data-ratio-name attribute found');
                    return;
                }
                
                console.log('Clicked ratio item:', ratioName);
                
                // Re-query accordion buttons in case they were loaded asynchronously
                const accordion = document.getElementById('corAccordion');
                if (!accordion) {
                    console.error('Accordion not found!');
                    return;
                }
                const currentAccordionButtons = accordion.querySelectorAll('.accordion-button');
                console.log('Found accordion buttons:', currentAccordionButtons.length);
                
                // Find matching accordion section by title
                let targetButton = null;
                currentAccordionButtons.forEach(button => {
                    const sectionTitle = button.getAttribute('data-section-title');
                    if (!sectionTitle) {
                        console.warn('Button missing data-section-title:', button);
                        return;
                    }
                    const normalizedRatio = normalizeText(ratioName);
                    const normalizedTitle = normalizeText(sectionTitle);
                    
                    console.log('Comparing:', normalizedRatio, '===', normalizedTitle, '?', normalizedRatio === normalizedTitle);
                    
                    if (normalizedRatio === normalizedTitle) {
                        targetButton = button;
                        console.log('Match found!', sectionTitle);
                    }
                });

                if (targetButton) {
                    const targetId = targetButton.getAttribute('data-bs-target');
                    console.log('Target ID:', targetId);
                    const targetCollapse = document.querySelector(targetId);
                    console.log('Target collapse element:', targetCollapse);
                    
                    if (targetCollapse) {
                        // Check if already open
                        const isOpen = targetCollapse.classList.contains('show');
                        console.log('Is already open:', isOpen);
                        
                        if (isOpen) {
                            // Close if already open
                            const bsCollapse = bootstrap.Collapse.getInstance(targetCollapse);
                            if (bsCollapse) {
                                bsCollapse.hide();
                            }
                        } else {
                            // Close all other sections first
                            currentAccordionButtons.forEach(btn => {
                                const btnTargetId = btn.getAttribute('data-bs-target');
                                const btnTarget = document.querySelector(btnTargetId);
                                if (btnTarget && btnTarget !== targetCollapse) {
                                    const bsCollapse = bootstrap.Collapse.getInstance(btnTarget);
                                    if (bsCollapse && btnTarget.classList.contains('show')) {
                                        bsCollapse.hide();
                                    }
                                }
                            });

                            // Open target section
                            console.log('Opening section...');
                            const bsCollapse = bootstrap.Collapse.getOrCreateInstance(targetCollapse, { toggle: false });
                            bsCollapse.show();
                            console.log('Section opened');
                            
                            // Scroll to accordion if needed
                            setTimeout(() => {
                                targetCollapse.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                            }, 300);
                        }
                    } else {
                        console.error('Target collapse element not found for ID:', targetId);
                    }
                } else {
                    console.warn('No matching accordion button found for:', ratioName);
                    console.log('Available accordion titles:', Array.from(accordionButtons).map(btn => ({
                        title: btn.getAttribute('data-section-title'),
                        normalized: normalizeText(btn.getAttribute('data-section-title'))
                    })));
                    console.log('Clicked ratio normalized:', normalizeText(ratioName));
                }
            });
        }

        // Handle accordion button clicks - ensure only one is open at a time
        accordionButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-bs-target');
                const targetCollapse = document.querySelector(targetId);
                
                if (targetCollapse) {
                    // Close all other sections
                    accordionButtons.forEach(btn => {
                        if (btn !== this) {
                            const btnTargetId = btn.getAttribute('data-bs-target');
                            const btnTarget = document.querySelector(btnTargetId);
                            if (btnTarget && btnTarget !== targetCollapse) {
                                const bsCollapse = bootstrap.Collapse.getInstance(btnTarget);
                                if (bsCollapse && btnTarget.classList.contains('show')) {
                                    bsCollapse.hide();
                                }
                            }
                        }
                    });
                }
            });
        });
    }
</script>

