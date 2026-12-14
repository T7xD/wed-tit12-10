<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_homepage_renders_the_christmas_greeting_form(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSeeText('เขียนคำอวยพร')
            ->assertSee('class="snowfall"', false);
    }

    public function test_a_valid_greeting_renders_a_christmas_card(): void
    {
        $response = $this->get(route('card.index', [
            'to' => 'มะลิ',
            'from' => 'นที',
            'wish' => 'ขอให้มีความสุข',
        ]));

        $response->assertRedirect(route('card.show', [
            'to' => 'มะลิ',
            'from' => 'นที',
            'wish' => 'ขอให้มีความสุข',
        ]));

        $this->get($response->headers->get('Location'))
            ->assertOk()
            ->assertSeeText('สุขสันต์วันคริสต์มาส')
            ->assertSeeText('มะลิ')
            ->assertSeeText('นที')
            ->assertSeeText('ขอให้มีความสุข');
    }
}
