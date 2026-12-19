@php
    $metaTitle = $metaTitle ?? \App\Models\SiteContent::get('site_title', 'Sujal Sthapit | QA & Automation Engineer');
    $metaDescription = $metaDescription ?? \App\Models\SiteContent::get(
        'meta_description',
        'Portfolio of Sujal Sthapit, a Software QA & Automation Engineer based in Kathmandu, Nepal. Playwright and pytest automation, API testing, and full-stack Laravel development.'
    );
    $metaImage = $metaImage ?? asset(ltrim(\App\Models\SiteContent::get('about_portrait_path', 'images/profile.jpg'), '/'));
    $canonical = url()->current();
@endphp

<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<link rel="canonical" href="{{ $canonical }}">

<!-- Open Graph / social sharing -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ \App\Models\SiteContent::get('brand_name', 'Sujal Sthapit') }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $metaImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
<meta name="twitter:image" content="{{ $metaImage }}">
