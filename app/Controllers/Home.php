<?php

namespace App\Controllers;

use App\Models\AffiliationModel;
use App\Models\ExperienceModel;
use App\Models\ExperiencePhotoModel;
use App\Models\HighlightModel;
use App\Models\ProfileModel;
use App\Models\SkillModel;

class Home extends BaseController
{
    public function index(): string
    {
        return view('portfolio', [
            'profile'      => model(ProfileModel::class)->current(),
            'highlights'   => model(HighlightModel::class)->ordered(),
            'experiences'  => model(ExperienceModel::class)->ordered(),
            'photos'       => model(ExperiencePhotoModel::class)->groupedByExperience(),
            'skills'       => model(SkillModel::class)->ordered(),
            'affiliations' => model(AffiliationModel::class)->ordered(),
        ]);
    }
}
