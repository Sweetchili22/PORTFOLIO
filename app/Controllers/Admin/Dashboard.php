<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AffiliationModel;
use App\Models\ExperienceModel;
use App\Models\HighlightModel;
use App\Models\ProfileModel;
use App\Models\SkillModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        return view('admin/dashboard', [
            'profile' => model(ProfileModel::class)->current(),
            'counts'  => [
                'experiences'  => ['Experience', model(ExperienceModel::class)->countAllResults()],
                'skills'       => ['Skill groups', model(SkillModel::class)->countAllResults()],
                'highlights'   => ['Highlights', model(HighlightModel::class)->countAllResults()],
                'affiliations' => ['Affiliations', model(AffiliationModel::class)->countAllResults()],
            ],
        ]);
    }
}
