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
use App\Services\CvService;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $user = $this->currentUser();
        $id   = (int) $user['pk_user_id'];

        return view('dashboard/index', $this->data([
            'title'    => 'My dashboard',
            'user'     => $user,
            'resume'   => $user['fk_resume_id'] ? model(ResumeModel::class)->find((int) $user['fk_resume_id']) : null,
            'counts'   => $this->counts($id),
        ]));
    }

    public function account(): string
    {
        return view('dashboard/account', $this->data([
            'title'  => 'Account settings',
            'user'   => $this->currentUser(),
            'resume' => $this->resumeFor($this->currentUser()),
        ]));
    }

    public function updateAccount(): \CodeIgniter\HTTP\RedirectResponse
    {
        $user = $this->currentUser();
        $id   = (int) $user['pk_user_id'];

        $rules = [
            'username' => "permit_empty|alpha_dash|min_length[3]|max_length[50]|is_unique[tbl_users.username,pk_user_id,{$id}]",
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(UserModel::class)->update($id, [
            'username'    => $this->request->getPost('username') ?: null,
            'modified_by' => $id,
            'modified_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/dashboard/account')->with('success', 'Username updated successfully.');
    }

    public function basicInfo(): string
    {
        return view('dashboard/basic_info', $this->data([
            'title'   => 'Basic information',
            'user'    => $this->currentUser(),
            'resumes' => model(ResumeModel::class)->orderBy('name', 'ASC')->findAll(),
        ]));
    }

    public function updateBasicInfo(): \CodeIgniter\HTTP\RedirectResponse
    {
        $user = $this->currentUser();
        $id   = (int) $user['pk_user_id'];

        $rules = [
            'resume_title'         => 'required|max_length[200]',
            'mother_name'          => 'required|max_length[150]',
            'date'                 => 'required|valid_date[Y-m-d]',
            'marital_status'       => 'required',
            'nationality'          => 'required',
            'permanent_address'    => 'required',
            'present_city'         => 'required',
            'current_career_level' => 'required',
            'education_level'      => 'required',
            'profile_picture'      => 'permit_empty|is_image[profile_picture]|max_size[profile_picture,1024]|mime_in[profile_picture,image/jpg,image/jpeg,image/png,image/gif]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'resume_title'         => $this->request->getPost('resume_title'),
            'father_name'          => $this->request->getPost('father_name'),
            'mother_name'          => $this->request->getPost('mother_name'),
            'date_of_birth'        => $this->request->getPost('date'),
            'religion'             => $this->request->getPost('religion'),
            'marital_status'       => $this->request->getPost('marital_status'),
            'nationality'          => $this->request->getPost('nationality'),
            'permanent_address'    => $this->request->getPost('permanent_address'),
            'present_city'         => $this->request->getPost('present_city'),
            'current_career_level' => $this->request->getPost('current_career_level'),
            'education_level'      => $this->request->getPost('education_level'),
            'modified_by'          => $id,
            'modified_at'          => date('Y-m-d H:i:s'),
        ];

        $file = $this->request->getFile('profile_picture');

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadPath = FCPATH . 'media_library/user_images/';
            $newName    = $file->getRandomName();
            $file->move($uploadPath, $newName);

            $data['profile_picture'] = $newName;

            $extension = pathinfo($newName, PATHINFO_EXTENSION);
            $thumbName = pathinfo($newName, PATHINFO_FILENAME) . '_thumb.' . $extension;

            try {
                service('image')
                    ->withFile($uploadPath . $newName)
                    ->resize(300, 300, true)
                    ->save($uploadPath . $thumbName);
                $data['profile_picture_thumb'] = $thumbName;
            } catch (\Throwable $e) {
                log_message('error', 'Profile thumbnail failed: ' . $e->getMessage());
                $data['profile_picture_thumb'] = $newName;
            }

            $previous = (string) $this->request->getPost('previous_profile_picture');

            if ($previous !== '' && $previous !== $newName && is_file($uploadPath . $previous)) {
                @unlink($uploadPath . $previous);
            }
        }

        model(UserModel::class)->update($id, $data);
        $this->markProgress($id, 'basic_info', 30);

        return redirect()->to('/dashboard/basic-info')->with('success', 'Basic information updated successfully.');
    }

    public function summary(): string
    {
        return view('dashboard/summary', $this->data([
            'title' => 'Professional summary',
            'user'  => $this->currentUser(),
        ]));
    }

    public function updateSummary(): \CodeIgniter\HTTP\RedirectResponse
    {
        $user = $this->currentUser();
        $id   = (int) $user['pk_user_id'];

        if (! $this->validate(['summary' => 'required|max_length[5000]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(UserModel::class)->update($id, [
            'summary'     => $this->request->getPost('summary'),
            'modified_by' => $id,
            'modified_at' => date('Y-m-d H:i:s'),
        ]);
        $this->markProgress($id, 'summary', 10);

        return redirect()->to('/dashboard/summary')->with('success', 'Summary updated successfully.');
    }

    public function portfolio(): string
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        return view('dashboard/portfolio', $this->data([
            'title'      => 'Portfolio',
            'portfolios' => model(PortfolioModel::class)->where('fk_user_id', $id)->findAll(),
        ]));
    }

    public function savePortfolio(): \CodeIgniter\HTTP\RedirectResponse
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        if (! $this->validate(['name_1' => 'required|max_length[200]', 'description_1' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        for ($i = 1; $i <= 3; $i++) {
            $name = $this->request->getPost('name_' . $i);

            if ($name) {
                model(PortfolioModel::class)->insert([
                    'fk_user_id'  => $id,
                    'name'        => $name,
                    'link'        => $this->request->getPost('link_' . $i),
                    'description' => $this->request->getPost('description_' . $i),
                ]);
            }
        }

        $this->markProgress($id, 'portfolio', 5);

        return redirect()->to('/dashboard/portfolio')->with('success', 'Portfolio saved successfully.');
    }

    public function deletePortfolio(int $portfolioId): \CodeIgniter\HTTP\RedirectResponse
    {
        $id      = (int) $this->currentUser()['pk_user_id'];
        $portfolios = model(PortfolioModel::class);
        $row     = $portfolios->where('fk_user_id', $id)->find($portfolioId);

        if ($row !== null) {
            $portfolios->delete($portfolioId);
        }

        $remaining = model(PortfolioModel::class)->where('fk_user_id', $id)->countAllResults();
        $this->markProgress($id, 'portfolio', $remaining > 0 ? 5 : 0);

        return redirect()->to('/dashboard/portfolio')->with('success', 'Portfolio entry deleted.');
    }

    public function education(): string
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        return view('dashboard/education', $this->data([
            'title'       => 'Education',
            'educations'  => model(EducationModel::class)->where('fk_user_id', $id)->orderBy('year', 'DESC')->findAll(),
        ]));
    }

    public function saveEducation(): \CodeIgniter\HTTP\RedirectResponse
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        $rules = [
            'certification_name' => 'required|max_length[150]',
            'result'             => 'required|max_length[100]',
            'year'               => 'required|max_length[20]',
            'institute_name'     => 'required|max_length[200]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $result = (string) $this->request->getPost('result');
        $point  = (string) $this->request->getPost('grade_point');
        $outOf  = (string) $this->request->getPost('out_of');

        if ($point !== '') {
            $result .= ' (' . $point . ') Out of (' . $outOf . ')';
        }

        model(EducationModel::class)->insert([
            'fk_user_id'        => $id,
            'certification_name' => $this->request->getPost('certification_name'),
            'result'            => $result,
            'year'              => $this->request->getPost('year'),
            'institute_name'    => $this->request->getPost('institute_name'),
            'major'             => $this->request->getPost('major'),
            'duration'          => $this->request->getPost('duration'),
            'achievement_name'  => $this->request->getPost('achievement_name'),
        ]);

        $this->markProgress($id, 'education', 15);

        return redirect()->to('/dashboard/education')->with('success', 'Education information saved successfully.');
    }

    public function deleteEducation(int $educationId): \CodeIgniter\HTTP\RedirectResponse
    {
        $id  = (int) $this->currentUser()['pk_user_id'];
        $row = model(EducationModel::class)->where('fk_user_id', $id)->find($educationId);

        if ($row !== null) {
            model(EducationModel::class)->delete($educationId);
        }

        $remaining = model(EducationModel::class)->where('fk_user_id', $id)->countAllResults();
        $this->markProgress($id, 'education', $remaining > 0 ? 15 : 0);

        return redirect()->to('/dashboard/education')->with('success', 'Education entry deleted.');
    }

    public function employment(): string
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        return view('dashboard/employment', $this->data([
            'title'      => 'Employment history',
            'employments' => model(EmploymentModel::class)->where('fk_user_id', $id)->orderBy('start_date', 'DESC')->findAll(),
        ]));
    }

    public function saveEmployment(): \CodeIgniter\HTTP\RedirectResponse
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        $rules = [
            'date'         => 'required|valid_date[Y-m-d]',
            'date2'        => 'permit_empty|valid_date[Y-m-d]',
            'company_name' => 'required|max_length[150]',
            'designation'  => 'required|max_length[200]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $start      = (string) $this->request->getPost('date');
        $continuing = (bool) $this->request->getPost('continuing');
        $end        = $continuing ? null : (string) $this->request->getPost('date2');

        model(EmploymentModel::class)->insert([
            'fk_user_id'       => $id,
            'start_date'       => $start,
            'end_date'         => $end,
            'total_experience' => $this->experience($start, $end),
            'company_name'     => $this->request->getPost('company_name'),
            'designation'      => $this->request->getPost('designation'),
            'responsibilities' => $this->request->getPost('responsibilities'),
        ]);

        $this->markProgress($id, 'employment_history', 20);

        return redirect()->to('/dashboard/employment')->with('success', 'Employment information saved successfully.');
    }

    public function deleteEmployment(int $employmentId): \CodeIgniter\HTTP\RedirectResponse
    {
        $id  = (int) $this->currentUser()['pk_user_id'];
        $row = model(EmploymentModel::class)->where('fk_user_id', $id)->find($employmentId);

        if ($row !== null) {
            model(EmploymentModel::class)->delete($employmentId);
        }

        $remaining = model(EmploymentModel::class)->where('fk_user_id', $id)->countAllResults();
        $this->markProgress($id, 'employment_history', $remaining > 0 ? 20 : 0);

        return redirect()->to('/dashboard/employment')->with('success', 'Employment entry deleted.');
    }

    public function certification(): string
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        return view('dashboard/certification', $this->data([
            'title'          => 'Certifications',
            'certifications' => model(CertificationModel::class)->where('fk_user_id', $id)->findAll(),
        ]));
    }

    public function saveCertification(): \CodeIgniter\HTTP\RedirectResponse
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        $rules = [
            'name'      => 'required|max_length[200]',
            'institute' => 'required|max_length[200]',
            'period'    => 'required|max_length[100]',
            'location'  => 'required|max_length[160]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(CertificationModel::class)->insert([
            'fk_user_id' => $id,
            'name'       => $this->request->getPost('name'),
            'institute'  => $this->request->getPost('institute'),
            'period'     => $this->request->getPost('period'),
            'location'   => $this->request->getPost('location'),
        ]);

        return redirect()->to('/dashboard/certification')->with('success', 'Certification saved successfully.');
    }

    public function deleteCertification(int $certificationId): \CodeIgniter\HTTP\RedirectResponse
    {
        $id  = (int) $this->currentUser()['pk_user_id'];
        $row = model(CertificationModel::class)->where('fk_user_id', $id)->find($certificationId);

        if ($row !== null) {
            model(CertificationModel::class)->delete($certificationId);
        }

        return redirect()->to('/dashboard/certification')->with('success', 'Certification deleted.');
    }

    public function skills(): string
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        return view('dashboard/skills', $this->data([
            'title'  => 'Professional skills',
            'skills' => model(SkillModel::class)->where('fk_user_id', $id)->findAll(),
        ]));
    }

    public function saveSkill(): \CodeIgniter\HTTP\RedirectResponse
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        if (! $this->validate(['name' => 'required|max_length[200]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(SkillModel::class)->insert([
            'fk_user_id'  => $id,
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ]);

        $this->markProgress($id, 'specialization', 2);

        return redirect()->to('/dashboard/skills')->with('success', 'Professional skill saved successfully.');
    }

    public function deleteSkill(int $skillId): \CodeIgniter\HTTP\RedirectResponse
    {
        $id  = (int) $this->currentUser()['pk_user_id'];
        $row = model(SkillModel::class)->where('fk_user_id', $id)->find($skillId);

        if ($row !== null) {
            model(SkillModel::class)->delete($skillId);
        }

        $remaining = model(SkillModel::class)->where('fk_user_id', $id)->countAllResults();
        $this->markProgress($id, 'specialization', $remaining > 0 ? 2 : 0);

        return redirect()->to('/dashboard/skills')->with('success', 'Professional skill deleted.');
    }

    public function languages(): string
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        return view('dashboard/languages', $this->data([
            'title'     => 'Languages',
            'languages' => model(LanguageModel::class)->where('fk_user_id', $id)->findAll(),
        ]));
    }

    public function saveLanguage(): \CodeIgniter\HTTP\RedirectResponse
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        if (! $this->validate(['name' => 'required|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(LanguageModel::class)->insert([
            'fk_user_id' => $id,
            'name'       => $this->request->getPost('name'),
            'reading'    => $this->request->getPost('reading'),
            'writhing'   => $this->request->getPost('writhing'),
            'speaking'   => $this->request->getPost('speaking'),
        ]);

        $this->markProgress($id, 'language', 5);

        return redirect()->to('/dashboard/languages')->with('success', 'Language saved successfully.');
    }

    public function deleteLanguage(int $languageId): \CodeIgniter\HTTP\RedirectResponse
    {
        $id  = (int) $this->currentUser()['pk_user_id'];
        $row = model(LanguageModel::class)->where('fk_user_id', $id)->find($languageId);

        if ($row !== null) {
            model(LanguageModel::class)->delete($languageId);
        }

        $remaining = model(LanguageModel::class)->where('fk_user_id', $id)->countAllResults();
        $this->markProgress($id, 'language', $remaining > 0 ? 5 : 0);

        return redirect()->to('/dashboard/languages')->with('success', 'Language deleted.');
    }

    public function membership(): string
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        return view('dashboard/membership', $this->data([
            'title'       => 'Memberships',
            'memberships' => model(MembershipModel::class)->where('fk_user_id', $id)->findAll(),
        ]));
    }

    public function saveMembership(): \CodeIgniter\HTTP\RedirectResponse
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        if (! $this->validate(['name' => 'required|max_length[200]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(MembershipModel::class)->insert([
            'fk_user_id'  => $id,
            'name'        => $this->request->getPost('name'),
            'institute'   => $this->request->getPost('institute'),
            'expiry_date' => $this->request->getPost('expiry_date'),
        ]);

        return redirect()->to('/dashboard/membership')->with('success', 'Membership saved successfully.');
    }

    public function deleteMembership(int $membershipId): \CodeIgniter\HTTP\RedirectResponse
    {
        $id  = (int) $this->currentUser()['pk_user_id'];
        $row = model(MembershipModel::class)->where('fk_user_id', $id)->find($membershipId);

        if ($row !== null) {
            model(MembershipModel::class)->delete($membershipId);
        }

        return redirect()->to('/dashboard/membership')->with('success', 'Membership deleted.');
    }

    public function honors(): string
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        return view('dashboard/honors', $this->data([
            'title'  => 'Honors & awards',
            'honors' => model(HonorModel::class)->where('fk_user_id', $id)->findAll(),
        ]));
    }

    public function saveHonor(): \CodeIgniter\HTTP\RedirectResponse
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        if (! $this->validate(['name' => 'required|max_length[200]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(HonorModel::class)->insert([
            'fk_user_id' => $id,
            'name'       => $this->request->getPost('name'),
            'date'       => $this->request->getPost('date'),
        ]);

        return redirect()->to('/dashboard/honors')->with('success', 'Award saved successfully.');
    }

    public function deleteHonor(int $honorId): \CodeIgniter\HTTP\RedirectResponse
    {
        $id  = (int) $this->currentUser()['pk_user_id'];
        $row = model(HonorModel::class)->where('fk_user_id', $id)->find($honorId);

        if ($row !== null) {
            model(HonorModel::class)->delete($honorId);
        }

        return redirect()->to('/dashboard/honors')->with('success', 'Award deleted.');
    }

    public function hobbies(): string
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        return view('dashboard/hobbies', $this->data([
            'title'   => 'Hobbies & interests',
            'hobbies' => model(HobbyModel::class)->where('fk_user_id', $id)->findAll(),
        ]));
    }

    public function saveHobby(): \CodeIgniter\HTTP\RedirectResponse
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        if (! $this->validate(['name' => 'required|max_length[200]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(HobbyModel::class)->insert([
            'fk_user_id'  => $id,
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ]);

        $this->markProgress($id, 'hobbies_and_interest', 2);

        return redirect()->to('/dashboard/hobbies')->with('success', 'Hobby saved successfully.');
    }

    public function deleteHobby(int $hobbyId): \CodeIgniter\HTTP\RedirectResponse
    {
        $id  = (int) $this->currentUser()['pk_user_id'];
        $row = model(HobbyModel::class)->where('fk_user_id', $id)->find($hobbyId);

        if ($row !== null) {
            model(HobbyModel::class)->delete($hobbyId);
        }

        $remaining = model(HobbyModel::class)->where('fk_user_id', $id)->countAllResults();
        $this->markProgress($id, 'hobbies_and_interest', $remaining > 0 ? 2 : 0);

        return redirect()->to('/dashboard/hobbies')->with('success', 'Hobby deleted.');
    }

    public function references(): string
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        return view('dashboard/references', $this->data([
            'title'      => 'References',
            'references' => model(ReferenceModel::class)->where('fk_user_id', $id)->findAll(),
        ]));
    }

    public function saveReference(): \CodeIgniter\HTTP\RedirectResponse
    {
        $id = (int) $this->currentUser()['pk_user_id'];

        $rules = [
            'name'         => 'required|max_length[200]',
            'organization' => 'required|max_length[200]',
            'designation'  => 'required|max_length[200]',
            'relation'     => 'required|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(ReferenceModel::class)->insert([
            'fk_user_id'    => $id,
            'name'          => $this->request->getPost('name'),
            'organization'  => $this->request->getPost('organization'),
            'designation'   => $this->request->getPost('designation'),
            'mobile_office' => $this->request->getPost('mobile_office'),
            'mobile_home'   => $this->request->getPost('mobile_home'),
            'email'         => $this->request->getPost('email'),
            'address'       => $this->request->getPost('address'),
            'relation'      => $this->request->getPost('relation'),
        ]);

        $this->markProgress($id, 'reference', 1);

        return redirect()->to('/dashboard/references')->with('success', 'Reference saved successfully.');
    }

    public function deleteReference(int $referenceId): \CodeIgniter\HTTP\RedirectResponse
    {
        $id  = (int) $this->currentUser()['pk_user_id'];
        $row = model(ReferenceModel::class)->where('fk_user_id', $id)->find($referenceId);

        if ($row !== null) {
            model(ReferenceModel::class)->delete($referenceId);
        }

        $remaining = model(ReferenceModel::class)->where('fk_user_id', $id)->countAllResults();
        $this->markProgress($id, 'reference', $remaining > 0 ? 1 : 0);

        return redirect()->to('/dashboard/references')->with('success', 'Reference deleted.');
    }

    public function downloadCv(): \CodeIgniter\HTTP\ResponseInterface
    {
        $user = $this->currentUser();
        $id   = (int) $user['pk_user_id'];
        $resume = $this->resumeFor($user);

        $resume['experiences']    = model(EmploymentModel::class)->where('fk_user_id', $id)->orderBy('start_date', 'DESC')->findAll();
        $resume['educations']     = model(EducationModel::class)->where('fk_user_id', $id)->findAll();
        $resume['certifications'] = model(CertificationModel::class)->where('fk_user_id', $id)->findAll();
        $resume['skills']         = model(SkillModel::class)->where('fk_user_id', $id)->findAll();
        $resume['portfolios']     = model(PortfolioModel::class)->where('fk_user_id', $id)->findAll();
        $resume['languages']      = model(LanguageModel::class)->where('fk_user_id', $id)->findAll();
        $resume['memberships']    = model(MembershipModel::class)->where('fk_user_id', $id)->findAll();
        $resume['honors']         = model(HonorModel::class)->where('fk_user_id', $id)->findAll();
        $resume['hobbies']        = model(HobbyModel::class)->where('fk_user_id', $id)->findAll();
        $resume['references']     = model(ReferenceModel::class)->where('fk_user_id', $id)->findAll();

        $pdf = (new CvService())->render($resume);

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $this->slug($user) . '-cv.pdf"')
            ->setBody($pdf);
    }

    /**
     * @return array<string, mixed>
     */
    private function currentUser(): array
    {
        if ($this->currentUser === null) {
            throw new \RuntimeException('Dashboard requires an authenticated user.');
        }

        return $this->currentUser;
    }

    /**
     * @param array<string, mixed> $user
     *
     * @return array<string, mixed>
     */
    private function resumeFor(array $user): array
    {
        $resume = $user['fk_resume_id'] ? model(ResumeModel::class)->find((int) $user['fk_resume_id']) : null;

        return ($resume ?? []) + $user;
    }

    /**
     * @return array<string, int>
     */
    private function counts(int $userId): array
    {
        return [
            'education'    => model(EducationModel::class)->where('fk_user_id', $userId)->countAllResults(),
            'employment'   => model(EmploymentModel::class)->where('fk_user_id', $userId)->countAllResults(),
            'skills'       => model(SkillModel::class)->where('fk_user_id', $userId)->countAllResults(),
            'languages'    => model(LanguageModel::class)->where('fk_user_id', $userId)->countAllResults(),
            'portfolio'    => model(PortfolioModel::class)->where('fk_user_id', $userId)->countAllResults(),
            'certifications' => model(CertificationModel::class)->where('fk_user_id', $userId)->countAllResults(),
            'honors'       => model(HonorModel::class)->where('fk_user_id', $userId)->countAllResults(),
            'hobbies'      => model(HobbyModel::class)->where('fk_user_id', $userId)->countAllResults(),
            'references'   => model(ReferenceModel::class)->where('fk_user_id', $userId)->countAllResults(),
        ];
    }

    private function experience(string $start, ?string $end): string
    {
        try {
            $from = new \DateTime($start);
            $to   = $end ? new \DateTime($end) : new \DateTime();
            $diff = $from->diff($to);

            return $diff->y . ' Year, ' . $diff->m . ' Months, ' . $diff->d . ' Days';
        } catch (\Throwable) {
            return '';
        }
    }

    /**
     * @param array<string, mixed> $user
     */
    private function slug(array $user): string
    {
        $name = trim(($user['first_name'] ?? '') . '-' . ($user['last_name'] ?? ''));
        $slug = strtolower((string) preg_replace('/[^a-z0-9]+/i', '-', $name));

        return trim($slug, '-') ?: 'cv';
    }
}
