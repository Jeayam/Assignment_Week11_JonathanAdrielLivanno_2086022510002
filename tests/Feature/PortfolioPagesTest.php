<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_pages_render_seeded_database_content(): void
    {
        $this->seed();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Hello, I am Jonathan Adriel Livanno');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('About Me')
            ->assertSee('developer in progress');

        $this->get(route('blog'))
            ->assertOk()
            ->assertSee('My Journey into Web Development')
            ->assertSee('Exploring Technology and AI');
    }

    public function test_contact_form_saves_a_message_to_the_database(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Test Visitor',
            'email' => 'visitor@example.com',
            'phone' => '+62 812 3456 7890',
            'subject' => 'Portfolio question',
            'message' => 'I would like to know more about your work.',
        ]);

        $response->assertRedirect(route('contact'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', [
            'name' => 'Test Visitor',
            'email' => 'visitor@example.com',
            'subject' => 'Portfolio question',
        ]);
    }

    public function test_contact_form_requires_a_subject(): void
    {
        $response = $this->from(route('contact'))->post(route('contact.store'), [
            'name' => 'Test Visitor',
            'email' => 'visitor@example.com',
            'message' => 'A message without a subject.',
        ]);

        $response->assertRedirect(route('contact'))
            ->assertSessionHasErrors('subject');

        $this->assertSame(0, Contact::query()->count());
    }
}
