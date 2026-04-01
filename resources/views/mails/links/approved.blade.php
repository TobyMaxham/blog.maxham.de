@component('mail::message')
Hi,

your link [{{ $link->title }}]({{ $link->url }}) has been approved 🎉
You can now find it on the [community page at {{ config('blog.name_small') }}]({{ url('community') }}).

As a small thank you, here’s a coupon you can use for one of my projects:

- **Zhylon Cloud** – Infrastructure and deployment platform for managing applications, environments and servers without the complexity of large cloud providers.
- **Zhylon Realtime** – Realtime event broadcasting and websocket infrastructure for modern applications.
- **ZhylonContent CDN** – Fast and reliable content delivery for static and dynamic assets.
- **Sitealarm** – Website uptime monitoring with alerts, performance tracking and incident history.
- **Zhylon Analytics** – Privacy-focused web analytics as a European alternative to Google Analytics.

The coupon gives you a discount on your first purchase:

{{ config('coupons.submittedLink') }}

Thanks,


{{ config('blog.author') }}
@endcomponent
