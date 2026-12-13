<!-- Mobile sticky CTA -->
<div aria-label="Quick actions" class="mobile-cta" id="mobile-cta" role="region">
<a aria-label="Call" class="btn btn-ghost btn-sm btn-icon" href="tel:{{ config('site.phone') }}"><svg aria-hidden="true" class="i"><use href="#i-phone"></use></svg></a>
<x-whatsapp-button class="btn-sm">WhatsApp</x-whatsapp-button>
<a class="btn btn-accent btn-sm" href="{{ request()->routeIs('home') ? '' : route('home') }}#quote">Free quote</a>
</div>
