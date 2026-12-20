<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_home_renders_with_owner_name_and_github_handle(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertSee('Satria Darzkine')
            ->assertSee('https://github.com/darzkine')
            ->assertDontSee('github.com/mygezou')
            ->assertDontSee('src=""', false);

        if (file_exists(public_path('assets/og-cover.png'))) {
            $response->assertSee('property="og:image"', false)
                ->assertSee('assets/og-cover.png');
        }

        foreach (config('portfolio.projects') as $project) {
            $cover = "assets/projects/{$project['slug']}/cover.webp";
            if (file_exists(public_path($cover))) {
                $response->assertSee($cover);
            }
        }
    }

    public function test_every_project_page_renders_with_its_code(): void
    {
        foreach (config('portfolio.projects') as $project) {
            $response = $this->get(route('projects.show', $project['slug']))
                ->assertOk()
                ->assertSee($project['code'])
                ->assertDontSee('src=""', false);

            $cover = "assets/projects/{$project['slug']}/cover.webp";
            if (file_exists(public_path($cover))) {
                $response->assertSee($cover);
            }
        }
    }

    public function test_unknown_project_returns_404(): void
    {
        $this->get('/projects/tidak-ada')->assertNotFound();
    }
}
