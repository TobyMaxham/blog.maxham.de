Hi there!

Welcome to the {{ $editionNumber }} {{ config('blog.newsletter.name_light') }}!

Here are a couple of links I hope you'll enjoy as much as I did.

@foreach($recentPosts as $post)
@if ($post->original_content)⭐ @endif[{!! html_entity_decode($post->title)  !!}]({{ $post->promotional_url }})<br/>
{!! html_entity_decode($post->newsletter_excerpt) !!}

@endforeach

<br />

@if(count($communityLinks))
# Community links

In this section you'll find links submitted by others. [Let me know]({{ route('community.index') }}) if you wrote or stumbled across a blog post, tutorial or video that might be interesting to appear in this section.

@foreach($communityLinks as $link)
[{!! html_entity_decode($link->title) !!}]({{ $link->url }}) (submitted by {{ $link->user->name }})

@endforeach
@endif

<br />

@if (count($oldPosts))
# Old posts

Here are a couple of links from a while ago!

@foreach($oldPosts as $post)
[{!! html_entity_decode($post->title) !!}]({{ $post->promotional_url }})

@endforeach
@endif

<br />

---

# Enjoy this newsletter? Help it grow!

If you found this edition useful, here are two quick ways to support the newsletter:

👉 [Write a short recommendation]({{ url('/newsletter/recommend') }}). Approved recommendations appear on the newsletter page for others to see.

👉 Forward this email to a colleague or friend who might be interested.

---

Alternatively, you could consider picking up one of the paid products my team and I have worked on:

- [All Spatie products](https://spatie.be/products)
- [Oh Dear](https://ohdear.app)
- [Mailcoach](https://mailcoach.app)
- [Flare](https://flareapp.io)

If you have any questions, remarks or thoughts about this newsletter, simply hit reply!

Thank you so much for reading!
<br />
Freek

P.S. Know someone who'd enjoy this newsletter? [Send them here to subscribe]({{ url('/newsletter') }}).

---

You are receiving this newsletter because you subscribed at [{{ config('blog.name_small') }}]({{ url('/') }})
[Unsubscribe from this newsletter](::unsubscribeUrl::)
This mail was sent using [ZhylonMail](https://mail.zhylon.net)
