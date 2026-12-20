<?php

return [

    'seo' => [
        'title' => 'Satria Darzkine | Full-Stack Web & Mobile Developer di Medan',
        'description' => 'Portofolio Satria Darzkine RKT, developer web dan mobile di Medan. Laravel, CodeIgniter 4, Flutter, dan PostgreSQL, dari skema database sampai deploy.',
    ],

    'owner' => [
        'name'       => 'Satria Darzkine RKT',
        'short_name' => 'Satria Darzkine',
        'brand'      => 'MYGEZOU',
        'handle'     => 'darzkine',
        'role'       => 'Full-Stack Web & Mobile Developer',
        'city'       => 'Medan',
        'location'   => 'Medan, Sumatera Utara, Indonesia',
        'domain'     => 'satriadarzkine.my.id',
        'status'     => 'Tersedia untuk Freelance & Kolaborasi',
        'github'     => 'https://github.com/mygezou',
        'email'      => env('PORTFOLIO_EMAIL') ?: null,
        'linkedin'   => env('PORTFOLIO_LINKEDIN') ?: null,
        'cv'         => 'assets/cv/satria-darzkine-cv.pdf',
    ],

    'stats' => [
        ['value' => '10+',   'label' => 'Proyek'],
        ['value' => '2',     'label' => 'Sertifikasi'],
        ['value' => 'Smt 5', 'label' => 'D4 TRPL'],
    ],

    'categories'    => ['Web App', 'Mobile', 'API & Database', 'UI/UX'],
    'stack_filters' => ['Laravel', 'CodeIgniter 4', 'Flutter', 'PostgreSQL', 'Tailwind CSS', 'Python', 'Docker'],

    'hero_chips' => [
        ['label' => 'Full-Stack', 'type' => 'category', 'value' => 'Web App'],
        ['label' => 'Laravel',    'type' => 'stack',    'value' => 'Laravel'],
        ['label' => 'Flutter',    'type' => 'stack',    'value' => 'Flutter'],
        ['label' => 'Database',   'type' => 'category', 'value' => 'API & Database'],
    ],

    'projects' => [
        [
            'slug' => 'nontonyuk',
            'code' => 'PRJ-01',
            'title' => 'NontonYuk',
            'categories' => ['Web App'],
            'year' => 2026,
            'summary' => 'Aplikasi pemesanan tiket bioskop. Awalnya dibuat dengan CodeIgniter 4, lalu dimigrasikan ke Laravel 12 dengan Supabase PostgreSQL sebagai backend. Di-deploy di Render.com.',
            'stack' => ['Laravel', 'PostgreSQL', 'Tailwind CSS', 'Supabase', 'Render.com'],
            'highlights' => [
                'Aplikasi pemesanan tiket bioskop',
                'Dimigrasikan dari CodeIgniter 4 ke Laravel 12',
                'Backend dan data di Supabase PostgreSQL',
                'Di-deploy di Render.com',
            ],
            'cover' => ['tone' => 'forest'],
            'github' => null, 'live' => null, 'case_study' => null,
        ],
        [
            'slug' => 'sumutgo-tourguides',
            'code' => 'PRJ-02',
            'title' => 'sumutgo-tourguides',
            'categories' => ['Web App', 'API & Database'],
            'year' => 2026,
            'summary' => 'Platform manajemen pemandu wisata Sumatera Utara berbasis CodeIgniter 4 dan Supabase PostgreSQL. Mengintegrasikan API destinasi, kuliner, hotel, dan transportasi.',
            'stack' => ['CodeIgniter 4', 'PostgreSQL', 'Supabase', 'REST API'],
            'highlights' => [
                'Platform manajemen pemandu wisata Sumatera Utara',
                'Dibangun dengan CodeIgniter 4 dan Supabase PostgreSQL',
                'Mengintegrasikan API destinasi, kuliner, hotel, dan transportasi',
            ],
            'cover' => ['tone' => 'lime-soft'],
            'github' => null, 'live' => null, 'case_study' => null,
        ],
        [
            'slug' => 'prject-sat-scan',
            'code' => 'PRJ-03',
            'title' => 'PRJECT (Sat Scan)',
            'categories' => ['Mobile'],
            'year' => 2026,
            'summary' => 'Aplikasi mobile pemindai dokumen PDF lintas platform dengan Flutter dan Dart. Memakai Google ML Kit, SQLite (sqflite), crop dan rotasi interaktif, serta navigasi floating liquid glass.',
            'stack' => ['Flutter', 'Dart', 'Google ML Kit', 'SQLite'],
            'highlights' => [
                'Pemindai dokumen PDF lintas platform dengan Flutter dan Dart',
                'Memakai Google ML Kit dan SQLite lewat sqflite',
                'Crop dan rotasi interaktif',
                'Navigasi floating liquid glass',
            ],
            'cover' => ['tone' => 'charcoal'],
            'github' => null, 'live' => null, 'case_study' => null,
        ],
        [
            'slug' => 'tix-id-redesign',
            'code' => 'PRJ-04',
            'title' => 'TIX ID Redesign & Usability Study',
            'categories' => ['UI/UX'],
            'year' => 2026,
            'summary' => 'Perancangan ulang aplikasi mobile pemesanan tiket bioskop, lengkap dengan Design System di Figma, prototipe interaktif, serta pengujian SEQ dan SUS.',
            'stack' => ['Figma', 'Design System', 'Prototyping', 'SEQ', 'SUS'],
            'highlights' => [
                'Perancangan ulang aplikasi mobile pemesanan tiket bioskop',
                'Design System di Figma',
                'Prototipe interaktif',
                'Pengujian SEQ dan SUS',
            ],
            'cover' => ['tone' => 'charcoal'],
            'github' => null, 'live' => null, 'case_study' => null,
        ],
        [
            'slug' => 'gofood-analytics',
            'code' => 'PRJ-05',
            'title' => 'gofood_analytics',
            'categories' => ['API & Database'],
            'year' => 2026,
            'summary' => 'Basis data relasional PostgreSQL dengan 8 tabel yang dinormalisasi penuh (1NF, 2NF, 3NF), dibangun dari dataset kuliner GoFood Indonesia.',
            'stack' => ['PostgreSQL', 'SQL', 'Normalisasi 3NF'],
            'highlights' => [
                'Basis data relasional PostgreSQL dengan 8 tabel',
                'Dinormalisasi penuh: 1NF, 2NF, 3NF',
                'Bersumber dari dataset kuliner GoFood Indonesia',
            ],
            'cover' => ['tone' => 'forest'],
            'github' => null, 'live' => null, 'case_study' => null,
        ],
        [
            'slug' => 'project-ai-kel6',
            'code' => 'PRJ-06',
            'title' => 'Project-AI-kel6',
            'categories' => ['Web App'],
            'year' => 2026,
            'summary' => 'Aplikasi rekomendasi laptop. Frontend dan API PHP terhubung ke mesin inferensi fuzzy Sugeno dan Tsukamoto yang ditulis dengan Python.',
            'stack' => ['PHP', 'Python', 'Fuzzy Sugeno', 'Fuzzy Tsukamoto'],
            'highlights' => [
                'Aplikasi rekomendasi laptop',
                'Frontend dan API ditulis dengan PHP',
                'Mesin inferensi fuzzy Sugeno dan Tsukamoto dengan Python',
            ],
            'cover' => ['tone' => 'lime-soft'],
            'github' => null, 'live' => null, 'case_study' => null,
        ],
    ],

    'skills' => [
        [
            'id' => 'backend',
            'variant' => 'k1',
            'ui' => 'endpoints',
            'title' => 'Backend & REST API',
            'body' => 'Laravel dan CodeIgniter 4 untuk rute, validasi, dan logika bisnis, serta integrasi API seperti destinasi, kuliner, hotel, dan transportasi di sumutgo-tourguides.',
            'tags' => ['Laravel', 'CodeIgniter 4', 'REST API'],
            'used_in' => ['sumutgo-tourguides', 'nontonyuk'],
        ],
        [
            'id' => 'database',
            'variant' => 'k2',
            'ui' => 'schema',
            'title' => 'Database & Arsitektur',
            'body' => 'PostgreSQL, termasuk yang dihosting di Supabase. Skema dinormalisasi sampai 3NF, seperti 8 tabel di gofood_analytics.',
            'tags' => ['PostgreSQL', 'Supabase', 'Normalisasi 3NF'],
            'used_in' => ['gofood-analytics', 'nontonyuk'],
        ],
        [
            'id' => 'frontend',
            'variant' => 'k3',
            'ui' => 'phone',
            'title' => 'Frontend & Mobile UI',
            'body' => 'Blade dan Tailwind CSS untuk web, Flutter untuk mobile. Desain dikerjakan di Figma, termasuk Design System dan prototipe di TIX ID Redesign.',
            'tags' => ['Tailwind CSS', 'Flutter', 'Figma'],
            'used_in' => ['prject-sat-scan', 'tix-id-redesign'],
        ],
        [
            'id' => 'networking',
            'variant' => 'k4',
            'ui' => 'topology',
            'title' => 'Networking & Self-Host',
            'body' => 'Berawal dari TKJ di SMK, lalu PKL di Iconnet (PLN Group). Bersertifikat BNSP Junior Network Administrator dan MTCNA. Docker untuk membungkus aplikasi sebelum di-deploy.',
            'tags' => ['MikroTik', 'Jaringan', 'Docker'],
            'used_in' => [],
        ],
    ],

    'timeline' => [
        ['type' => 'pendidikan',  'title' => 'D4 Teknologi Rekayasa Perangkat Lunak (TRPL)', 'org' => 'Politeknik Negeri Medan', 'period' => 'Semester 5 (berjalan)', 'points' => [], 'current' => true],
        ['type' => 'pendidikan',  'title' => 'Teknik Komputer dan Jaringan (TKJ)', 'org' => 'SMK', 'period' => null, 'points' => [], 'current' => false],
        ['type' => 'pengalaman',  'title' => 'Praktik Kerja Lapangan', 'org' => 'Iconnet (PLN Group)', 'period' => null, 'points' => [], 'current' => false],
        ['type' => 'pengalaman',  'title' => 'Praktik Kerja Lapangan', 'org' => 'Samsat', 'period' => null, 'points' => [], 'current' => false],
        ['type' => 'sertifikasi', 'title' => 'BNSP Junior Network Administrator', 'org' => 'Telkom', 'period' => null, 'points' => [], 'current' => false],
        ['type' => 'sertifikasi', 'title' => 'MikroTik Certified Network Associate (MTCNA)', 'org' => 'ID-Networkers', 'period' => null, 'points' => [], 'current' => false],
    ],

    'services' => [
        [
            'title' => 'Pembuatan Web App',
            'lead' => 'Aplikasi web dari nol, atau migrasi dari kode lama. NontonYuk contohnya: dipindahkan dari CodeIgniter 4 ke Laravel 12.',
            'scope' => ['Laravel atau CodeIgniter 4', 'Autentikasi, CRUD, dan alur transaksi', 'Database PostgreSQL, termasuk Supabase', 'Deploy, misalnya ke Render.com'],
            'result' => 'Aplikasi yang berjalan di server, lengkap dengan kode sumbernya.',
        ],
        [
            'title' => 'Desain Database & API',
            'lead' => 'Skema PostgreSQL yang rapi, lalu REST API di atasnya. Contohnya gofood_analytics: 8 tabel yang dinormalisasi sampai 3NF.',
            'scope' => ['Pemodelan entitas dan relasi', 'Normalisasi 1NF sampai 3NF', 'REST API untuk web atau mobile', 'Integrasi beberapa sumber API dalam satu platform'],
            'result' => 'Skema SQL dan endpoint yang siap dipakai frontend.',
        ],
        [
            'title' => 'UI/UX & Frontend Slicing',
            'lead' => 'Dari desain Figma menjadi halaman responsif, atau perancangan ulang antarmuka yang sudah ada, seperti TIX ID Redesign.',
            'scope' => ['Slicing Figma ke Blade dan Tailwind CSS', 'Design System dan prototipe interaktif', 'Uji kegunaan dengan SEQ dan SUS', 'Responsif dari layar 360px sampai 1440px'],
            'result' => 'Halaman siap pakai, atau berkas Figma lengkap dengan prototipe.',
        ],
    ],

    'process' => [
        ['step' => '01', 'title' => 'Riset & Skema',     'body' => 'Mulai dari masalah dan datanya: siapa pemakainya, apa yang disimpan, dan bagaimana tabel saling terhubung. Untuk data relasional, skema saya rapikan sampai 3NF, seperti di gofood_analytics.'],
        ['step' => '02', 'title' => 'Bangun & Uji',      'body' => 'Backend dan antarmuka dikerjakan per fitur. Untuk desain antarmuka, saya ukur kegunaannya dengan SEQ dan SUS, seperti di TIX ID Redesign.'],
        ['step' => '03', 'title' => 'Deploy & Iterasi',  'body' => 'Aplikasi dirilis ke server sungguhan, misalnya NontonYuk di Render.com, lalu diperbaiki berdasarkan pemakaian.'],
    ],

];
