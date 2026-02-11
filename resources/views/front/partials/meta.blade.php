
<meta name="keywords" content="{{ $metaData['meta_keyword'] ?? settingsdata('meta_keyword')}}">
<meta name="description" content="{{ $metaData['meta_description'] ?? settingsdata('meta_description')}}">
<meta property="og:url"                content="{{Request::url()}}" />
<meta property="og:type"               content="{{metadata('og_type')}}" />
<meta property="og:title"              content="{{ $metaData['meta_title'] ?? settingsdata('meta_title')}}" />
<meta property="og:description"        content="{{ $metaData['meta_description'] ?? settingsdata('meta_description')}}" />
@php
$og_image = $metaData['ogimage'] ?? '';

@endphp
<meta property="og:image"              content="{{asset('storage/'.$og_image)}}" />
<meta name="twitter:card" content="{{metadata('twitter_card')}}" />
<meta name="twitter:site" content="{{metadata('twitter_site')}}" />
<meta name="twitter:title" content="{{ $metaData['meta_title'] ?? settingsdata('meta_title')}}" />
<meta name="twitter:description" content="{{ $metaData['meta_description'] ?? settingsdata('meta_description')}}" />
<meta name="twitter:image" content="{{asset('storage/'.$og_image)}}" />
