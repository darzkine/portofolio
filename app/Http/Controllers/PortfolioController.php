<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('home', $this->data());
    }

    public function show(string $slug)
    {
        $data = $this->data();
        $projects = $data['projects'];
        $i = $projects->search(fn ($p) => $p['slug'] === $slug);

        if ($i === false) {
            abort(404);
        }

        $n = $projects->count();

        return view('projects.show', $data + [
            'project' => $projects[$i],
            'prev'    => $projects[($i - 1 + $n) % $n],
            'next'    => $projects[($i + 1) % $n],
        ]);
    }

    private function data(): array
    {
        $cfg  = config('portfolio');
        $slug = fn (string $v) => Str::slug($v);

        $projects = collect($cfg['projects'])->map(function (array $p) use ($slug) {
            $cover = "assets/projects/{$p['slug']}/cover.webp";
            $coverPath = public_path($cover);

            return $p + [
                'url'              => route('projects.show', $p['slug']),
                'primary_category' => $p['categories'][0],
                'category_slugs'   => array_map($slug, $p['categories']),
                'stack_slugs'      => array_map($slug, $p['stack']),
                'search_text'      => Str::lower(implode(' ', [$p['title'], $p['code'], $p['summary'], ...$p['stack'], ...$p['categories']])),
                'cover_url'        => file_exists($coverPath) ? asset($cover).'?v='.filemtime($coverPath) : null,
            ];
        })->values();

        $ogPath = public_path('assets/og-cover.png');
        $ogImage = file_exists($ogPath) ? asset('assets/og-cover.png').'?v='.filemtime($ogPath) : null;

        $owner = $cfg['owner'];
        $hasCv = file_exists(public_path($owner['cv']));
        $owner += ['has_cv' => $hasCv, 'cv_url' => $hasCv ? asset($owner['cv']) : null];

        $categories = array_map(fn ($c) => ['label' => $c, 'slug' => $slug($c)], $cfg['categories']);

        $stackFilters = array_map(fn ($s) => [
            'label' => $s,
            'slug'  => $slug($s),
            'count' => $projects->filter(fn ($p) => in_array($slug($s), $p['stack_slugs'], true))->count(),
        ], $cfg['stack_filters']);

        $heroChips = array_map(fn ($c) => $c + ['slug' => $slug($c['value'])], $cfg['hero_chips']);

        $bySlug = $projects->keyBy('slug');
        $skills = array_map(function ($s) use ($bySlug) {
            $s['used_in'] = collect($s['used_in'])
                ->filter(fn ($k) => $bySlug->has($k))
                ->map(fn ($k) => ['title' => $bySlug[$k]['title'], 'url' => $bySlug[$k]['url']])
                ->values()->all();

            return $s;
        }, $cfg['skills']);

        return [
            'seo'             => $cfg['seo'],
            'og_image'        => $ogImage,
            'owner'           => $owner,
            'stats'           => $cfg['stats'],
            'categories'      => $categories,
            'stackFilters'    => $stackFilters,
            'heroChips'       => $heroChips,
            'projects'        => $projects,
            'archiveProjects' => $cfg['archive_projects'],
            'skills'          => $skills,
            'timeline'        => $cfg['timeline'],
            'services'        => $cfg['services'],
            'process'         => $cfg['process'],
        ];
    }
}
