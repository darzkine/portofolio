<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_home_renders_with_owner_name(): void
    {
        $this->get('/')->assertOk()->assertSee('Satria Darzkine');
    }

    public function test_every_project_page_renders_with_its_code(): void
    {
        foreach (config('portfolio.projects') as $project) {
            $this->get(route('projects.show', $project['slug']))
                ->assertOk()
                ->assertSee($project['code']);
        }
    }

    public function test_unknown_project_returns_404(): void
    {
        $this->get('/projects/tidak-ada')->assertNotFound();
    }
}
