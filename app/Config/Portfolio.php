<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Portfolio settings.
 *
 * The live content is stored in the database and edited in the admin area
 * (/admin). The $seed values below are only the starting content that
 * `php spark db:seed DatabaseSeeder` loads into an empty database.
 */
class Portfolio extends BaseConfig
{
    /**
     * Icons a skill group can use: key => inner markup of a 24x24 stroke SVG.
     * Skills store only the key, so no raw markup is ever saved in the database.
     */
    public array $icons = [
        'database' => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/>',
        'testing'  => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
        'tools'    => '<rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
        'code'     => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
        'people'   => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'chart'    => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
        'globe'    => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        'star'     => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
    ];

    /** Starting content for the seeder. */
    public array $seed = [
        'profile' => [
            'name'             => 'Michael Dave T. Plana',
            'logo'             => 'Dave.Plana',
            'role'             => 'BS Information Technology Student · Database Major',
            'location'         => 'Kalibo, Aklan',
            'school'           => 'Central Philippine University',
            'email'            => 'planadave72@gmail.com',
            'phone'            => '0966 077 0732',
            'phone_tel'        => '+639660770732',
            'photo'            => 'assets/profile.jpg',
            'cv'               => 'assets/Dave_Plana_CV.pdf',
            'badge'            => 'Open to Opportunities',
            'badge_sub'        => 'IT · Database · QA',
            'lead'             => "I'm interested in IT, database, and software QA work. I work with SQL, Excel, and Power BI, and I bring QA testing experience and real business experience running a bike shop.",
            'about'            => "I'm a **fourth-year BS Information Technology student majoring in Database** at Central Philippine University.\n\nI'm skilled in **SQL, Microsoft Excel, and Power BI**. I've worked as a QA tester on a **blockchain payment system**, led my capstone team, and built a ticketing concept at a hackathon.\n\nOutside school, I'm **co-owner of Hugger Bikeshop**. Running it day to day taught me sales, marketing, logistics, and careful record-keeping.",
            'contact_text'     => "I'm open to opportunities in IT, database, and software QA. Feel free to reach out by email or phone.",
            'education_school' => 'Central Philippine University',
            'education_degree' => 'BS Information Technology, Major in Database',
            'education_year'   => 'Fourth Year',
        ],
        'highlights' => [
            ['title' => '4th Year', 'subtitle' => 'BSIT, Database major'],
            ['title' => 'QA', 'subtitle' => 'Blockchain payment testing'],
            ['title' => 'Leader', 'subtitle' => 'Capstone project team'],
            ['title' => 'Co-Owner', 'subtitle' => 'Hugger Bikeshop'],
        ],
        'experiences' => [
            ['role' => 'Co-Owner', 'organization' => 'Hugger Bikeshop', 'tag' => 'Business',
                'points' => "Manages day-to-day shop operations end to end.\nHandles sales, marketing, logistics, and logbook records."],
            ['role' => 'QA Tester', 'organization' => 'PAIFlow Blockchain Payment System', 'tag' => 'Academic Project',
                'points' => 'Tested the system and identified issues.'],
            ['role' => 'Project Leader', 'organization' => 'Click Click Information System, CPU', 'tag' => 'Capstone',
                'points' => "Led the capstone team and coordinated team activities.\nContributed to completing the information-system project.",
                'link'   => 'https://click-click-system.vercel.app/'],
            ['role' => 'Hackathon Participant', 'organization' => 'PAIFlow Ticketing System', 'tag' => 'Hackathon',
                'points' => "Built a ticketing concept for safer buyer–seller transactions, with blockchain-based data storage and a resale feature.
Participated as a Builder in the BLOCKTRAIN x Artisam Labs: Paiflow Mini-Hackathon on Stellar (Iloilo City, October 25, 2026).",
                'link'   => 'https://fairtix-tau.vercel.app/'],
        ],
        'skills' => [
            ['title' => 'Database & Data', 'icon' => 'database', 'items' => "SQL\nMicrosoft Excel\nPower BI"],
            ['title' => 'Testing', 'icon' => 'testing', 'items' => "Software testing\nData validation\nIssue reporting"],
            ['title' => 'Software & Tools', 'icon' => 'tools', 'items' => "Visual Studio\nLucidchart\nMicrosoft Office"],
            ['title' => 'Programming', 'icon' => 'code', 'items' => 'Python (academic familiarity)'],
            ['title' => 'Soft Skills', 'icon' => 'people', 'items' => "Communication\nTeamwork\nLeadership"],
        ],
        'affiliations' => [
            ['organization' => 'Web3 Iloilo', 'title' => 'Contributor'],
            ['organization' => 'Visayas Ambassadors', 'title' => 'Ambassador'],
        ],
    ];

    /** Starting photos for experiences, keyed by organization name. */
    public array $seedPhotos = [
        'Hugger Bikeshop' => [
            ['path' => 'assets/experience/hugger-customers.jpg', 'caption' => 'Happy customers with their new bikes from Hugger Bikes'],
            ['path' => 'assets/experience/hugger-logo.jpg', 'caption' => 'Hugger Bikes, Roxas Avenue, Kalibo, Aklan'],
        ],
        'Click Click Information System, CPU' => [
            ['path' => 'assets/experience/capstone-team.jpg', 'caption' => 'Presenting Click Click Café: Information System with the capstone team'],
        ],
        'PAIFlow Ticketing System' => [
            ['path' => 'assets/experience/hackathon-group.jpg', 'caption' => 'Builders at the BLOCKTRAIN x Artisam Labs: Paiflow Mini-Hackathon, Iloilo City'],
            ['path' => 'assets/experience/hackathon-certificate.jpg', 'caption' => 'Certificate of Participation as a Builder, October 25, 2026'],
        ],
    ];
}
