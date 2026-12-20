<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}" />

<title>
 {{ __('header.title') }}
</title>

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
<link rel="icon" href="{{ asset('storage/titleheadericon.png') }}" type="image/x-icon">

<!-- <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-1259880516870880"
     crossorigin="anonymous"></script> -->

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-Z4VZMCPBLD"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-Z4VZMCPBLD');
</script>

<!-- For calendar -->
<script src="/vendor/jquery.min.js"></script>
<script src="/vendor/fullcalendar.global.min.js"></script>
<script src="/vendor/xlsx.full.min.js"></script>


@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/googlelogo.css'])

@fluxAppearance
