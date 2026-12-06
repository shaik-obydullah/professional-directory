<?php

namespace App\Controllers;

use App\Models\CertificationModel;
use App\Models\EducationModel;
use App\Models\EmploymentModel;
use App\Models\HobbyModel;
use App\Models\HonorModel;
use App\Models\LanguageModel;
use App\Models\MembershipModel;
use App\Models\PortfolioModel;
use App\Models\ReferenceModel;
use App\Models\ResumeModel;
use App\Models\SkillModel;
use App\Models\UserModel;

class Home extends BaseController
{
    public function index(): string
    {
        $users     = model(UserModel::class);
        $resumes   = model(ResumeModel::class)->orderBy('name', 'ASC')->findAll();
        $latest    = $users->latest(8);
        $userCount = $users->where('user_status', 1)->countAllResults();

        $counts = db_connect()->table('tbl_users')
            ->select('fk_resume_id, COUNT(*) AS total')
            ->where('user_status', 1)
            ->groupBy('fk_resume_id')
            ->get()
            ->getResultArray();

        $countsByResume = array_column($counts, 'total', 'fk_resume_id');

        return view('home/index', $this->data([
            'title'          => 'Proffbd — Find trusted professionals',
            'latest'         => $latest,
            'resumes'        => $resumes,
            'userCount'      => $userCount,
            'countsByResume' => $countsByResume,
        ]));
    }

    public function search(): string
    {
        $city     = trim((string) $this->request->getGet('city'));
        $resume   = trim((string) $this->request->getGet('resume'));
        $resumeId = (int) $this->request->getGet('resume_id');

        if ($resumeId > 0) {
            $category = model(ResumeModel::class)->find($resumeId);
            $resume   = $category['name'] ?? $resume;
        }

        $users = model(UserModel::class);
        $results = $users->searchPaginated($city, $resume, 9);

        return view('home/search', $this->data([
            'title'    => 'Search professionals',
            'results'  => $results,
            'pager'    => $users->pager,
            'city'     => $city,
            'resume'   => $resume,
            'resumes'  => model(ResumeModel::class)->orderBy('name', 'ASC')->findAll(),
        ]));
    }

    public function profile(string $key): string
    {
        $user = model(UserModel::class)->findPublic($key);

        if ($user === null || (int) $user['user_status'] !== 1) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Profile not found');
        }

        $id = (int) $user['pk_user_id'];

        if (session('user_id') && (int) session('user_id') !== $id) {
            db_connect()->table('tbl_users')
                ->where('pk_user_id', $id)
                ->set('view_counter', 'view_counter + 1', false)
                ->update();
            $user['view_counter'] = (int) $user['view_counter'] + 1;
        }

        $resume = $user['fk_resume_id']
            ? model(ResumeModel::class)->find((int) $user['fk_resume_id'])
            : null;

        $sections = [
            'educations'    => model(EducationModel::class)->where('fk_user_id', $id)->findAll(),
            'employments'   => model(EmploymentModel::class)->where('fk_user_id', $id)->orderBy('start_date', 'DESC')->findAll(),
            'certifications' => model(CertificationModel::class)->where('fk_user_id', $id)->findAll(),
            'skills'        => model(SkillModel::class)->where('fk_user_id', $id)->findAll(),
            'portfolios'    => model(PortfolioModel::class)->where('fk_user_id', $id)->findAll(),
            'languages'     => model(LanguageModel::class)->where('fk_user_id', $id)->findAll(),
            'memberships'   => model(MembershipModel::class)->where('fk_user_id', $id)->findAll(),
            'honors'        => model(HonorModel::class)->where('fk_user_id', $id)->findAll(),
            'hobbies'       => model(HobbyModel::class)->where('fk_user_id', $id)->findAll(),
            'references'    => model(ReferenceModel::class)->where('fk_user_id', $id)->findAll(),
        ];

        return view('home/profile', $this->data([
            'title'    => trim($user['first_name'] . ' ' . $user['last_name']) . ' — Proffbd',
            'profile'  => $user,
            'resume'   => $resume,
            'sections' => $sections,
        ]));
    }
}
