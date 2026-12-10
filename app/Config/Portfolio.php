<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Portfolio extends BaseConfig
{
    public string $resume = 'assets/files/fahmi-alamsyah-resume.pdf';

    public array $projects = [
        [
            'name' => 'PERSONAL_WEB',
            'summary' => 'A personal portfolio with a public work history, a contact form, and an admin panel for managing experience.',
            'stack' => ['CodeIgniter 4', 'Bootstrap', 'AdminLTE', 'TiDB Cloud'],
            'status' => 'In development',
            'icon' => 'window',
            'tone' => 'blue',
            'image' => 'assets/img/personal-web-preview.webp',
        ],
        [
            'name' => 'J.A.R.V.I.S.',
            'summary' => 'Project overview and screenshots will be added when they are ready to share.',
            'stack' => [],
            'status' => 'Coming Soon',
            'icon' => 'terminal',
            'tone' => 'indigo',
        ],
        [
            'name' => 'Kirana Megatara Web Portal',
            'summary' => 'Contributed to development of the web portal based on functional specifications, and collaborated with users to gather requirements.',
            'stack' => ['PHP', 'CodeIgniter 3'],
            'status' => 'Past work',
            'icon' => 'layout-sidebar-inset',
            'tone' => 'indigo',
        ],
        [
            'name' => 'Baron Multi Niaga Company Profile',
            'summary' => 'Developed the company profile website using native PHP.',
            'stack' => ['PHP'],
            'status' => 'Past work',
            'icon' => 'window',
            'tone' => 'blue',
        ],
    ];
}
