<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class ProjectPortfolio extends BaseConfig
{
    public string $githubUsername = 'Napster230503';

    public string $githubToken = '';

    public array $categories = ['Personal Project', 'Professional Project'];

    public array $featured = [
        'jarvis' => [
            'title' => 'J.A.R.V.I.S.',
            'subtitle' => 'Personal AI Assistant & Command Center',
            'category' => 'Personal Project',
            'status' => 'In Development',
            'summary' => 'A personal AI assistant and command center designed to integrate artificial intelligence, voice interaction, project management, system monitoring, and automation into a unified platform.',
            'technology' => ['Python', 'OpenJarvis', 'Ollama', 'CodeIgniter 4', 'PHP', 'Bootstrap', 'SQLite'],
            'detail' => 'The integrations described here are part of the project’s development scope.',
            'icon' => 'terminal',
            'tone' => 'indigo',
            'order' => 10,
        ],
        'kirana-portal' => [
            'title' => 'Kirana Megatara Web Portal',
            'company' => 'PT Kirana Megatara',
            'role' => 'IT System Developer',
            'category' => 'Professional Project',
            'status' => 'Past Work',
            'summary' => 'Contributed to the redesign and development of the Kiranaku internal web portal, implementing business requirements based on provided Functional Specifications (FUNSPEC).',
            'technology' => ['PHP', 'CodeIgniter 3'],
            'icon' => 'layout-sidebar-inset',
            'tone' => 'blue',
            'order' => 20,
            'children' => [
                'redesign' => [
                    'title' => 'Kiranaku — Web Portal Redesign',
                    'summary' => 'Redesigned the Kiranaku internal web portal interface based on provided Functional Specifications.',
                ],
                'mentoring' => [
                    'title' => 'Kiranaku — Employee Mentoring & Training',
                    'summary' => 'Developed internal web pages supporting employee mentoring and training activities in accordance with provided Functional Specifications.',
                ],
                'she' => [
                    'title' => 'Kiranaku — SHE Data Monitoring',
                    'summary' => 'Developed web pages for viewing factory Safety, Health, and Environment (SHE) data based on provided Functional Specifications.',
                ],
            ],
        ],
        'baron-profile' => [
            'title' => 'Baron Multi Niaga Company Profile',
            'company' => 'PT Baron Multi Niaga',
            'category' => 'Professional Project',
            'status' => 'Past Work',
            'summary' => 'Developed a company profile website for PT Baron Multi Niaga using native PHP.',
            'technology' => ['Native PHP'],
            'icon' => 'window',
            'tone' => 'indigo',
            'order' => 30,
        ],
    ];
}
