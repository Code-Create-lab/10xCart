<!-- ============ Hero ============ -->
{{-- The quote form is in the first screen, so visitors from ads (mostly phones, e.g. the Instagram in-app browser) can
     ask for a price without scrolling. Phones: heading → form → details. Desktops: heading and details left, form right
     (10xcart.css → "Hero quote form"). The product screenshots are further down (admin tour, app designs). --}}
<section aria-labelledby="hero-title" class="hero hero-quote" id="top">
<div aria-hidden="true" class="blob blob-1"></div>
<div aria-hidden="true" class="blob blob-2"></div>
<div class="container">
<div class="hero-grid">
<div class="hero-heading">
{{-- The badge is the first line of the h1, so the main heading carries the page's topic (same as the <title>) --}}
<h1 class="has-badge" id="hero-title"><span class="badge-pill"><span aria-hidden="true" class="pulse-dot"></span>Ecommerce website &amp; app development</span><span class="sr-only">: </span>Launch your online store &amp; app. <span class="text-grad">Turn clicks into customers.</span></h1>
</div>

{{-- Quote form: same endpoint, fields and checks as the contact form at the bottom (sections/contact.blade.php),
     handled by public/assets/js/10xcart.js → "Lead forms". method/action make it work before the script has loaded;
     the old()/$errors parts only show after such a plain post (LeadController redirects back here). --}}
<div class="form-card quote-card" id="quote">
<h2 id="quote-title">Get a free quote</h2>
<p>Share a few details and we'll call you with a free demo and a price that fits your budget.</p>
<form action="{{ route('lead.store') }}" aria-labelledby="quote-title" data-conversion="{{ config('site.ads_lead_conversion') }}" data-endpoint="{{ route('lead.store') }}" data-lead-form="quote" data-mailto="{{ config('site.email') }}" data-phone="{{ config('site.phone_display') }}" data-token="{{ route('csrf-token') }}" id="quote-form" method="post">
@csrf
<div class="form-grid">
<div class="field{{ $errors->has('name') ? ' has-error' : '' }}">
<label for="q-name">Your name <span class="req" aria-hidden="true">*</span></label>
<input autocomplete="name" id="q-name" name="name" required type="text" value="{{ old('name') }}"/>
<p class="field-error" id="q-name-error" role="alert">{{ $errors->first('name') }}</p>
</div>
<div class="field{{ $errors->has('phone') ? ' has-error' : '' }}">
<label for="q-phone">Phone / WhatsApp <span class="req" aria-hidden="true">*</span></label>
<input autocomplete="tel" id="q-phone" inputmode="tel" name="phone" placeholder="+91" required type="tel" value="{{ old('phone') }}"/>
<p class="field-error" id="q-phone-error" role="alert">{{ $errors->first('phone') }}</p>
</div>
<div class="field field-full{{ $errors->has('interest') ? ' has-error' : '' }}">
<label for="q-interest">What do you need? <span class="req" aria-hidden="true">*</span></label>
<select id="q-interest" name="interest" required>
<option value="">Select an option</option>
@foreach (\App\Http\Requests\StoreLeadRequest::INTERESTS as $interest)
<option @selected(old('interest') === $interest)>{{ $interest }}</option>
@endforeach
</select>
<p class="field-error" id="q-interest-error" role="alert">{{ $errors->first('interest') }}</p>
</div>
</div>
<div class="form-foot">
<button class="btn btn-accent btn-block" type="submit">Get my free quote <svg aria-hidden="true" class="i i-arrow"><use href="#i-arrow-right"></use></svg></button>
<p aria-live="polite" class="form-status{{ session('lead_sent') ? ' is-success' : '' }}" id="quote-status">@if (session('lead_sent'))Thank you! Your request has been sent — our team will contact you shortly.@endif</p>
<p class="form-note">No spam. We'll only use your details to contact you about your project.</p>
</div>
</form>
<x-whatsapp-button class="btn-block">Chat on WhatsApp instead</x-whatsapp-button>
</div>

<div class="hero-copy">
<p class="lead">We build and fully manage e-commerce websites and Android &amp; iOS apps for small businesses across India — single store or multi-vendor marketplace. Need a SaaS product or custom software? We build that too.</p>
<ul class="check-list">
<li><span class="check-dot"><svg aria-hidden="true" class="i"><use href="#i-check"></use></svg></span>No tech skills needed</li>
<li><span class="check-dot"><svg aria-hidden="true" class="i"><use href="#i-check"></use></svg></span>Unlimited products &amp; orders</li>
<li><span class="check-dot"><svg aria-hidden="true" class="i"><use href="#i-check"></use></svg></span>Play Store &amp; App Store listing</li>
</ul>
<div class="hero-actions">
<a class="btn btn-ghost" href="#pricing">See plans</a>
<a class="btn btn-ghost" href="tel:{{ config('site.phone') }}"><svg aria-hidden="true" class="i"><use href="#i-phone"></use></svg>Call {{ config('site.phone_display') }}</a>
</div>
</div>
</div>

<dl class="stats">
<div class="stat"><dt class="sr-only">Experience</dt><dd style="margin:0"><strong>12+ years</strong><span>of global e-commerce experience behind the platform</span></dd></div>
<div class="stat"><dt class="sr-only">Platforms</dt><dd style="margin:0"><strong>3-in-1</strong><span>Website, Android &amp; iOS from one admin panel</span></dd></div>
<div class="stat"><dt class="sr-only">Limits</dt><dd style="margin:0"><strong>Unlimited</strong><span>products, orders, customers &amp; vendors</span></dd></div>
<div class="stat"><dt class="sr-only">Management</dt><dd style="margin:0"><strong>100%</strong><span>fully managed: setup, updates &amp; support</span></dd></div>
</dl>
</div>
</section>
