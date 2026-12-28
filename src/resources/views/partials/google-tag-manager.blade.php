@if (filled(config('services.gtag.id')))
<script async src="https://www.googletagmanager.com/gtm.js?id={{ config('services.gtag.id') }}"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>
@endif
