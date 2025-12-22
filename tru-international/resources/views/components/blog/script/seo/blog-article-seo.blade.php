{{-- BreadcrumbList --}}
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

{{-- BlogPosting --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": {!! json_encode($title) !!},
  "description": {!! json_encode($meta_description) !!},
  "image": ["{{ $featuredImageUrl ?? 'DEFAULT_IMAGE_URL' }}"],
  "author": {
    "@type": "Person",
    "name": "{{ $authorName ?? 'Traders United' }}"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Traders United",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ $logoUrl ?? 'DEFAULT_LOGO_URL' }}"
    }
  },
  "datePublished": "{{ $publishedAt ?? now()->toDateString() }}",
  "dateModified": "{{ $updatedAt ?? now()->toDateString() }}",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ url()->current() }}"
  }
}
</script>

{{-- FAQPage (optional) --}}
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
