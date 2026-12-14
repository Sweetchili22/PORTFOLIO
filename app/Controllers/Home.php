<?php

namespace App\Controllers;

use App\Models\AffiliationModel;
use App\Models\ExperienceModel;
use App\Models\ExperiencePhotoModel;
use App\Models\HighlightModel;
use App\Models\ProfileModel;
use App\Models\SkillModel;

/**
 * The public portfolio: one page per menu item, sharing app/Views/site/layout.php.
 */
class Home extends BaseController
{
    /** Pages in menu order: slug => menu label. '' is the intro page. */
    public const PAGES = [
        ''           => 'Home',
        'about'      => 'About',
        'experience' => 'Experience',
        'skills'     => 'Skills',
        'education'  => 'Education',
        'contact'    => 'Contact',
    ];

    public function index(): string
    {
        return $this->page('', 'home');
    }

    public function about(): string
    {
        return $this->page('about', 'about', [
            'highlights' => model(HighlightModel::class)->ordered(),
        ]);
    }

    public function experience(): string
    {
        return $this->page('experience', 'experience', [
            'experiences' => model(ExperienceModel::class)->ordered(),
            'photos'      => model(ExperiencePhotoModel::class)->groupedByExperience(),
        ]);
    }

    public function skills(): string
    {
        return $this->page('skills', 'skills', [
            'skills' => model(SkillModel::class)->ordered(),
        ]);
    }

    public function education(): string
    {
        return $this->page('education', 'education', [
            'affiliations' => model(AffiliationModel::class)->ordered(),
        ]);
    }

    public function contact(): string
    {
        return $this->page('contact', 'contact');
    }

    /**
     * Renders one page with the profile, the current slug and its
     * previous / next neighbours for the pager.
     */
    private function page(string $slug, string $view, array $data = []): string
    {
        $profile = model(ProfileModel::class)->current();
        $p       = $profile + array_fill_keys(['name', 'logo', 'role', 'location', 'school', 'email', 'phone', 'phone_tel', 'photo', 'cv', 'badge', 'badge_sub', 'lead', 'about', 'contact_text', 'education_school', 'education_degree', 'education_year'], '');

        $slugs = array_keys(self::PAGES);
        $i     = array_search($slug, $slugs, true);

        return view("site/{$view}", $data + [
            'p'     => $p,
            'page'  => $slug,
            'pages' => self::PAGES,
            'prev'  => $i > 0 ? $slugs[$i - 1] : null,
            'next'  => $i < count($slugs) - 1 ? $slugs[$i + 1] : null,
        ]);
    }
}
