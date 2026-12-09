<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Portfolio content.
 *
 * Edit the values below to update the website.
 * The view (app/Views/portfolio.php) reads everything from here.
 */
class Portfolio extends BaseConfig
{
    public string $name     = 'Michael Dave T. Plana';
    public string $logo     = 'Dave.Plana';
    public string $role     = 'BS Information Technology Student · Database Major';
    public string $location = 'Kalibo, Aklan';
    public string $school   = 'Central Philippine University';
    public string $email    = 'planadave72@gmail.com';
    public string $phone    = '0966 077 0732';
    public string $phoneTel = '+639660770732';
    public string $photo    = 'assets/profile.jpg';
    public string $cv       = 'assets/Dave_Plana_CV.pdf';
    public string $badge    = 'Open to Opportunities';
    public string $badgeSub = 'IT · Database · QA';

    public string $lead = "I'm interested in IT, database, and software QA work. I work with SQL, Excel, and Power BI, and I bring QA testing experience and real business experience running a bike shop.";

    /** About paragraphs. HTML <strong> is allowed. */
    public array $about = [
        "I'm a <strong>fourth-year BS Information Technology student majoring in Database</strong> at Central Philippine University.",
        "I'm skilled in <strong>SQL, Microsoft Excel, and Power BI</strong>. I've worked as a QA tester on a <strong>blockchain payment system</strong>, led my capstone team, and built a ticketing concept at a hackathon.",
        "Outside school, I'm <strong>co-owner of Hugger Bikeshop</strong>. Running it day to day taught me sales, marketing, logistics, and careful record-keeping.",
    ];

    public array $stats = [
        ['4th Year', 'BSIT, Database major'],
        ['QA', 'Blockchain payment testing'],
        ['Leader', 'Capstone project team'],
        ['Co-Owner', 'Hugger Bikeshop'],
    ];

    public array $experience = [
        [
            'role'   => 'Co-Owner',
            'org'    => 'Hugger Bikeshop',
            'tag'    => 'Business',
            'points' => [
                'Manages day-to-day shop operations end to end.',
                'Handles sales, marketing, logistics, and logbook records.',
            ],
        ],
        [
            'role'   => 'QA Tester',
            'org'    => 'PAIFlow Blockchain Payment System',
            'tag'    => 'Academic Project',
            'points' => ['Tested the system and identified issues.'],
        ],
        [
            'role'   => 'Project Leader',
            'org'    => 'Click Click Information System, CPU',
            'tag'    => 'Capstone',
            'points' => [
                'Led the capstone team and coordinated team activities.',
                'Contributed to completing the information-system project.',
            ],
        ],
        [
            'role'   => 'Hackathon Participant',
            'org'    => 'PAIFlow Ticketing System',
            'tag'    => 'Hackathon',
            'points' => ['Built a ticketing concept for safer buyer–seller transactions, with blockchain-based data storage and a resale feature.'],
        ],
    ];

    /** Skill groups. 'icon' is the inner SVG markup of a 24x24 stroke icon. */
    public array $skills = [
        [
            'title' => 'Database & Data',
            'icon'  => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/>',
            'items' => ['SQL', 'Microsoft Excel', 'Power BI'],
        ],
        [
            'title' => 'Testing',
            'icon'  => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
            'items' => ['Software testing', 'Data validation', 'Issue reporting'],
        ],
        [
            'title' => 'Software & Tools',
            'icon'  => '<rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
            'items' => ['Visual Studio', 'Lucidchart', 'Microsoft Office'],
        ],
        [
            'title' => 'Programming',
            'icon'  => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
            'items' => ['Python (academic familiarity)'],
        ],
        [
            'title' => 'Soft Skills',
            'icon'  => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            'items' => ['Communication', 'Teamwork', 'Leadership'],
        ],
    ];

    public array $education = [
        'school' => 'Central Philippine University',
        'degree' => 'BS Information Technology, Major in Database',
        'year'   => 'Fourth Year',
    ];

    public array $affiliations = [
        ['Web3 Iloilo', 'Contributor'],
        ['Visayas Ambassadors', 'Ambassador'],
    ];

    public string $contactText = "I'm open to opportunities in IT, database, and software QA. Feel free to reach out by email or phone.";
}
