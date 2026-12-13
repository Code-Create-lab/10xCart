<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_quote_card_and_sticky_bar_open_a_whatsapp_chat_with_the_sales_number(): void
    {
        config(['site.phone' => '+919123456789']);
        $link = 'href="https://wa.me/919123456789?text=Hi%2010xCart%2C%20I%20would%20like%20a%20quote."';

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['id="quote"', $link, 'id="mobile-cta"', $link], false);
    }
}
