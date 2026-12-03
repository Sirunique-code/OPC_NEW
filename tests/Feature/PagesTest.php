<?php

namespace Tests\Feature;

use App\Livewire\Pages\PlagiarismChecker;
use Livewire\Livewire;
use Tests\TestCase;

class PagesTest extends TestCase
{
    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Detect Plagiarism in Seconds');
        $response->assertSee(route('check-plagiarism'), false);
        $response->assertDontSee('service-details.html');
        $response->assertDontSee('href="index.html"');
    }

    public function test_about_page_renders_successfully(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('IDRIS SAAD');
        $response->assertDontSee('Sarah Mitchell');
        $response->assertDontSee('MongoDB');
    }

    public function test_check_plagiarism_page_renders_with_valid_asset_urls(): void
    {
        $response = $this->get('/check-plagiarism');

        $response->assertStatus(200);
        $response->assertSee('Compare Two Contents');
        $response->assertSee('https://unpkg.com/mammoth@1.4.13/build/mammoth.browser.min.js', false);
        $response->assertSee('https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.min.js', false);
        $response->assertDontSee('mammoth @1.4.13');
        $response->assertDontSee('pdf.min.js ');
    }

    public function test_health_endpoint_returns_ok(): void
    {
        $this->get('/up')->assertStatus(200);
    }

    public function test_livewire_plagiarism_checker_validates_and_handles_missing_api_keys(): void
    {
        config()->set('services.google_search.key', null);
        config()->set('services.google_search.cx', null);

        Livewire::test(PlagiarismChecker::class)
            ->set('text', 'Too short')
            ->call('checkPlagiarism')
            ->assertHasErrors(['text']);

        Livewire::test(PlagiarismChecker::class)
            ->set('text', 'This is a sufficiently long sentence with more than thirty characters for validation.')
            ->call('checkPlagiarism')
            ->assertHasNoErrors()
            ->assertSet('errorMessage', 'Google Custom Search API credentials are not configured.');
    }
}
