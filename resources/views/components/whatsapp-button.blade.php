{{-- Opens a WhatsApp chat with the sales number (config/site.php → phone), with the first message filled in.
     Taps are counted by public/assets/js/10xcart.js (it looks for "wa.me" links). --}}
<a aria-label="{{ $slot }} (opens in a new tab)" {{ $attributes->class('btn btn-whatsapp') }} href="https://wa.me/{{ ltrim(config('site.phone'), '+') }}?text={{ rawurlencode('Hi 10xCart, I would like a quote.') }}" rel="noopener" target="_blank"><svg aria-hidden="true" class="i"><use href="#i-message"></use></svg>{{ $slot }}</a>
