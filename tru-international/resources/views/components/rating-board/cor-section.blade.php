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
                <div class="rating-view-landing-section-header-details cor-section collapsed">
                    <div class="gap-2 show-more-overlay">
                        <button class="mt-auto d-flex gap-2 show-button"
                            style="border:none;background:none;font-size:18px;font-weight:600;color:#e7aa2d;">
                            <span class="my-auto show-text">Show more</span>
                            <svg class="my-auto" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M5.70711 9.71069C5.31658 10.1012 5.31658 10.7344 5.70711 11.1249L10.5993 16.0123C11.3805 16.7927 12.6463 16.7924 13.4271 16.0117L18.3174 11.1213C18.708 10.7308 18.708 10.0976 18.3174 9.70708C17.9269 9.31655 17.2937 9.31655 16.9032 9.70708L12.7176 13.8927C12.3271 14.2833 11.6939 14.2832 11.3034 13.8927L7.12132 9.71069C6.7308 9.32016 6.09763 9.32016 5.70711 9.71069Z"
                                    fill="#e7aa2d"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="cor-content">{!! $company->details['rich_text'] !!}</div>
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

                            <div class="cor-ratio">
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
                ratingArc.style.strokeDashoffset = dashOffset;
            }, 100);
        }
    });
</script>

