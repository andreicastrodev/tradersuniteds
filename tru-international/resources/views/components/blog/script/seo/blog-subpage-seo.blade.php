 <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BlogPosting",
    "mainEntityOfPage": {
      "@type": "WebPage",
      "@id": "{{ url()->current() }}"
    },
    "headline": "{{ $heroPosts[0]['title']['rendered'] }}",
    "image": [
      "{{ $heroPosts[0]['_embedded']['wp:featuredmedia'][0]['source_url'] }}"
    ],
    "author": {
      "@type": "Person",
      "name": "{{ $heroPosts[0]['_embedded']['author'][0]['name'] ?? 'Unknown' }}"
      @if(!empty($heroPosts[0]['_embedded']['author'][0]['link']))
        ,"url": "{{ $heroPosts[0]['_embedded']['author'][0]['link'] }}"
      @endif
    },
    "publisher": {
      "@type": "Organization",
      "name": "TradersUnited",
      "logo": {
        "@type": "ImageObject",
        "url": "https://tradersunited.org/assets/images/logo.webp?v=1.0.3"
      }
    },
    "datePublished": "{{ $heroPosts[0]['date'] }}",
    "dateModified": "{{ $heroPosts[0]['modified'] }}",
    "description": "{{ strip_tags($heroPosts[0]['excerpt']['rendered']) }}",
    "keywords": "{{ implode(', ', $heroPosts[0]['tags'] ?? []) }}"
  }
  </script>