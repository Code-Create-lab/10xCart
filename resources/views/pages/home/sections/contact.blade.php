<!-- ============ Contact ============ -->
<section aria-labelledby="contact-title" class="section" id="contact">
<div class="container contact-layout">
<div class="reveal">
<span class="eyebrow">Get in touch</span>
<h2 class="h2" id="contact-title">Let's build your online store</h2>
<p class="lead">Tell us a little about your business. We'll set up a free demo and recommend a plan that fits your budget.</p>
{{-- Phone, email and social links come from config/site.php. The office address below is a sample and is commented out
     until the real one is added (also in the footer). --}}
<ul class="contact-list">
<li><a href="tel:{{ config('site.phone') }}"><span class="card-icon"><svg aria-hidden="true" class="i"><use href="#i-phone"></use></svg></span><span><small>Sales</small><strong>{{ config('site.phone_display') }}</strong></span></a></li>
<li><a href="mailto:{{ config('site.email') }}"><span class="card-icon"><svg aria-hidden="true" class="i"><use href="#i-mail"></use></svg></span><span><small>Email</small><strong>{{ config('site.email') }}</strong></span></a></li>
@foreach (config('site.socials') as $social)
<li><a href="{{ $social['url'] }}" rel="noopener" target="_blank"><span class="card-icon"><svg aria-hidden="true" class="i i-fill"><use href="#{{ $social['icon'] }}"></use></svg></span><span><small>{{ $social['label'] }}</small><strong>{{ $social['handle'] }}</strong><span class="sr-only"> (opens in a new tab)</span></span></a></li>
@endforeach
{{-- Office address, hidden for now:
<li><div><span class="card-icon"><svg aria-hidden="true" class="i"><use href="#i-pin"></use></svg></span><span><small>Office</small><strong>Office 101, Sample Business Park, Your City – 000000, India</strong></span></div></li>
--}}
</ul>
</div>
<div class="form-card reveal" style="--d:1">
<h3 id="contact-form-title">Request your free demo</h3>
<p>Fields marked <span class="req">*</span> are required.</p>
<!-- Submits to LeadController@store, which queues an email to the admins (config/site.php → lead_mail).
     On success 10xcart.js reports a Google Ads conversion (config/site.php → ads_lead_conversion).
     The quote form at the top of the page (sections/hero.blade.php) works the same way. -->
<form action="{{ route('lead.store') }}" aria-labelledby="contact-form-title" data-conversion="{{ config('site.ads_lead_conversion') }}" data-endpoint="{{ route('lead.store') }}" data-lead-form="contact" data-mailto="{{ config('site.email') }}" data-phone="{{ config('site.phone_display') }}" data-token="{{ route('csrf-token') }}" id="lead-form" method="post">
@csrf
<div class="form-grid">
<div class="field">
<label for="f-name">Full name <span class="req" aria-hidden="true">*</span></label>
<input autocomplete="name" id="f-name" name="name" required type="text"/>
<p class="field-error" id="f-name-error" role="alert"></p>
</div>
<div class="field">
<label for="f-phone">Phone <span class="req" aria-hidden="true">*</span></label>
<input autocomplete="tel" id="f-phone" inputmode="tel" name="phone" placeholder="+91" required type="tel"/>
<p class="field-error" id="f-phone-error" role="alert"></p>
</div>
<div class="field field-full">
<label for="f-email">Work email</label>
<input autocomplete="email" id="f-email" name="email" type="email"/>
<p class="field-error" id="f-email-error" role="alert"></p>
</div>
<div class="field">
<label for="f-interest">I'm interested in <span class="req" aria-hidden="true">*</span></label>
<select id="f-interest" name="interest" required>
<option value="">Select an option</option>
@foreach (\App\Http\Requests\StoreLeadRequest::INTERESTS as $interest)
<option>{{ $interest }}</option>
@endforeach
</select>
<p class="field-error" id="f-interest-error" role="alert"></p>
</div>
<div class="field">
<label for="f-plan">Plan</label>
<select id="f-plan" name="plan">
<option value="">Help me choose</option>
<option>Web Only</option>
<option>Android Only</option>
<option>Android &amp; iOS</option>
<option>All in One</option>
</select>
</div>
<div class="field field-full">
<label for="f-message">Tell us about your business</label>
<textarea id="f-message" name="message" placeholder="What do you sell, and what would you like to launch?"></textarea>
</div>
</div>
<div class="form-foot">
<button class="btn btn-accent btn-block" type="submit">Request free demo <svg aria-hidden="true" class="i i-arrow"><use href="#i-send"></use></svg></button>
<p aria-live="polite" class="form-status" id="form-status"></p>
<p class="form-note">No spam. We'll only use your details to contact you about your project.</p>
</div>
</form>
</div>
</div>
</section>
