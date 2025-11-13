
    <script type="application/ld+json">
                    {
                      "@context": "https://schema.org",
                      "@type": "WebPage",
                      "name": {!! json_encode($title) !!},
                      "url": "{{ url()->current() }}",
                      "description": {!! json_encode($meta_description) !!},
                      "inLanguage": "en",
                      "breadcrumb": {
                        "@type": "BreadcrumbList",
                        "itemListElement": [
                          {
                            "@type": "ListItem",
                            "position": 1,
                            "name": "Blog",
                            "item": "{{ url('/blog') }}"
                          }
                          @if(!empty($blogBack))
                              ,{
                                "@type": "ListItem",
                                "position": 2,
                                "name": {!! json_encode($blogBack['categoryName']) !!},
                                "item": "{{ url('/blog-category/' . $blogBack['categorySlug']) }}"
                              }
                          @endif
                          ,{
                            "@type": "ListItem",
                            "position": {{ !empty($blogBack) ? 3 : 2 }},
                            "name": {!! json_encode($title) !!},
                            "item": "{{ url()->current() }}"
                          }
                        ]
                      }
                    }
                    </script>

                @if(!empty($faqContent22))
                    <script type="application/ld+json">
                    {
                        "@context": "https://schema.org",
                        "@type": "FAQPage",
                        "inLanguage": "en",
                        "mainEntity": [
                        @foreach($faqContent22 as $index => $faq)
                                {
                                "@type": "Question",
                                "name": {!! json_encode($faq['question']) !!},
                                "acceptedAnswer": {
                                    "@type": "Answer",
                                    "text": {!! json_encode(strip_tags($faq['answer'])) !!}
                                }
                                }@if(!$loop->last),@endif
                        @endforeach
                        ]
                    }
</script>
 @endif