<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DirectorySeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        $categories = [
            'Accounting/Finance', 'Bank/Non-Bank Fin. Institution', 'Commercial/Supply Chain',
            'Education/Training', 'Engineer/Architect', 'Garments/Textile',
            'General Management/Admin', 'IT/Telecommunication', 'Marketing/Sales',
            'Media/Advertisement/Event Mgt.', 'Medical/Pharma', 'NGO/Development',
            'Research/Consultancy', 'Secretary/Receptionist', 'Data Entry/Operator/BPO',
            'Customer Support/Call Centre', 'HR/Org. Development', 'Design/Creative',
            'Production/Operation', 'Hospitality/ Travel/ Tourism',
            'Beauty Care/ Health & Fitness', 'Law/Legal',
            'Electrician/ Construction/ Repair', 'Security/Support Service',
            'Driving/Motor Technician', 'Agro (Plant/Animal/Fisheries)',
        ];

        if ($this->db->table('tbl_resumes')->countAllResults() === 0) {
            $rows = array_map(static fn (string $name): array => ['name' => $name], $categories);
            $this->db->table('tbl_resumes')->insertBatch($rows);
        }

        if ($this->db->table('tbl_users')->countAllResults() > 0) {
            return;
        }

        $users = [
            [
                'first_name' => 'Md Shariful Islam', 'last_name' => 'Sajib',
                'username' => 'sajib', 'email' => 'sajib@gmail.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'fk_resume_id' => 8, 'sex' => 'Male', 'mobile' => '01782088923',
                'profile_picture' => null, 'profile_picture_thumb' => null,
                'resume_title' => 'Senior Software Engineer',
                'father_name' => 'Nasir Uddin', 'mother_name' => 'Mozida Begum',
                'date_of_birth' => '1993-01-01', 'religion' => 'Islam',
                'marital_status' => 'Married', 'nationality' => 'Bangladeshi',
                'permanent_address' => 'Uttara, Dhaka', 'present_city' => 'Dhaka, Bangladesh',
                'current_career_level' => 'Manager (Manager/Supervisor of Staff)',
                'education_level' => 'Bachelor/Honors',
                'summary' => 'Software engineer with 8+ years of experience building web platforms and leading small product teams.',
                'user_type' => 2, 'view_counter' => 12, 'user_progress' => 82,
                'user_status' => 1, 'created_at' => $now, 'modified_at' => $now,
            ],
            [
                'first_name' => 'Sk', 'last_name' => 'Arnov',
                'username' => 'arnov', 'email' => 'admin@me.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'fk_resume_id' => 1, 'sex' => 'Male', 'mobile' => '01719020200',
                'resume_title' => 'Finance Manager',
                'marital_status' => 'Single', 'nationality' => 'Bangladeshi',
                'present_city' => 'Chattogram, Bangladesh',
                'current_career_level' => 'Executive (SVP, VP, Department Head etc)',
                'education_level' => 'Masters',
                'summary' => 'Finance professional focused on budgeting, reporting and process improvement.',
                'user_type' => 2, 'view_counter' => 7, 'user_progress' => 60,
                'user_status' => 1, 'created_at' => $now, 'modified_at' => $now,
            ],
            [
                'first_name' => 'Ayesha', 'last_name' => 'Rahman',
                'username' => 'ayesha', 'email' => 'ayesha@example.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'fk_resume_id' => 18, 'sex' => 'Female', 'mobile' => '01812345678',
                'resume_title' => 'Product Designer',
                'marital_status' => 'Single', 'nationality' => 'Bangladeshi',
                'present_city' => 'Sylhet, Bangladesh',
                'current_career_level' => 'Senior Executive (CEO, CFO, CSO, COO, etc)',
                'education_level' => 'Bachelor/Honors',
                'summary' => 'Product designer who turns complex workflows into simple, accessible interfaces.',
                'user_type' => 2, 'view_counter' => 21, 'user_progress' => 74,
                'user_status' => 1, 'created_at' => $now, 'modified_at' => $now,
            ],
        ];

        $userDefaults = [
            'first_name' => null, 'last_name' => null, 'username' => null, 'email' => null,
            'password' => null, 'fk_resume_id' => null, 'sex' => null, 'mobile' => null,
            'profile_picture' => null, 'profile_picture_thumb' => null, 'resume_title' => null,
            'father_name' => null, 'mother_name' => null, 'date_of_birth' => null, 'religion' => null,
            'marital_status' => null, 'nationality' => null, 'permanent_address' => null,
            'present_city' => null, 'current_career_level' => null, 'education_level' => null,
            'summary' => null, 'user_type' => 2, 'view_counter' => 0, 'user_progress' => 0,
            'user_status' => 1, 'created_at' => $now, 'modified_at' => $now,
        ];

        $users = array_map(static fn (array $user): array => array_merge($userDefaults, $user), $users);

        $this->db->table('tbl_users')->insertBatch($users);
        $ids = array_column($this->db->table('tbl_users')->select('pk_user_id')->orderBy('pk_user_id', 'ASC')->get()->getResultArray(), 'pk_user_id');

        foreach ($ids as $id) {
            $this->db->table('tbl_user_progresses')->insert([
                'fk_user_id' => $id, 'account_setting' => 10, 'basic_info' => 30,
                'summary' => 10, 'portfolio' => 5, 'education' => 15,
                'employment_history' => 20, 'specialization' => 2, 'language' => 5,
                'hobbies_and_interest' => 2, 'reference' => 0,
            ]);
        }

        [$sajib, $arnov, $ayesha] = $ids;

        $this->db->table('tbl_employments')->insertBatch([
            ['fk_user_id' => $sajib, 'start_date' => '2020-02-01', 'end_date' => null, 'total_experience' => '6 Year, 10 Months, 0 Days', 'company_name' => '3DEVs IT Ltd', 'designation' => 'Software Engineer', 'responsibilities' => 'Built and maintained Laravel and CodeIgniter applications, mentored junior developers and led code reviews.'],
            ['fk_user_id' => $sajib, 'start_date' => '2017-06-01', 'end_date' => '2020-01-31', 'total_experience' => '2 Year, 7 Months, 0 Days', 'company_name' => 'Brain Station 23', 'designation' => 'Junior Developer', 'responsibilities' => 'Delivered client web apps and internal tools.'],
            ['fk_user_id' => $arnov, 'start_date' => '2019-01-01', 'end_date' => null, 'total_experience' => '7 Year, 11 Months, 0 Days', 'company_name' => 'AB Bank', 'designation' => 'Finance Manager', 'responsibilities' => 'Monthly close, budgeting and regulatory reporting.'],
            ['fk_user_id' => $ayesha, 'start_date' => '2021-04-01', 'end_date' => null, 'total_experience' => '5 Year, 8 Months, 0 Days', 'company_name' => 'Studio North', 'designation' => 'Product Designer', 'responsibilities' => 'Design systems, user research and interaction design.'],
        ]);

        $this->db->table('tbl_educations')->insertBatch([
            ['fk_user_id' => $sajib, 'certification_name' => "Bachelor's Degree", 'result' => 'First Division/Class', 'year' => '2016', 'institute_name' => 'University of Dhaka', 'major' => 'Computer Science', 'duration' => '4 Years', 'achievement_name' => 'Dean\'s award'],
            ['fk_user_id' => $arnov, 'certification_name' => "Master's Degree", 'result' => 'First Division/Class', 'year' => '2018', 'institute_name' => 'University of Chittagong', 'major' => 'Finance', 'duration' => '2 Years', 'achievement_name' => ''],
            ['fk_user_id' => $ayesha, 'certification_name' => "Bachelor's Degree", 'result' => 'First Division/Class', 'year' => '2020', 'institute_name' => 'Shahjalal University of Science and Technology', 'major' => 'Architecture', 'duration' => '4 Years', 'achievement_name' => ''],
        ]);

        $this->db->table('tbl_professional_skills')->insertBatch([
            ['fk_user_id' => $sajib, 'name' => 'PHP / Laravel', 'description' => 'Advanced'],
            ['fk_user_id' => $sajib, 'name' => 'CodeIgniter', 'description' => 'Advanced'],
            ['fk_user_id' => $sajib, 'name' => 'MySQL', 'description' => 'Advanced'],
            ['fk_user_id' => $arnov, 'name' => 'Financial Reporting', 'description' => 'Advanced'],
            ['fk_user_id' => $ayesha, 'name' => 'Figma', 'description' => 'Advanced'],
            ['fk_user_id' => $ayesha, 'name' => 'Design Systems', 'description' => 'Advanced'],
        ]);

        $this->db->table('tbl_portfolios')->insertBatch([
            ['fk_user_id' => $sajib, 'name' => 'Professional Directory', 'link' => 'https://example.com', 'description' => 'A multi-tenant professional directory built with Laravel.'],
            ['fk_user_id' => $ayesha, 'name' => 'Design System Kit', 'link' => 'https://example.com', 'description' => 'Reusable component library for enterprise dashboards.'],
        ]);

        $this->db->table('tbl_languages')->insertBatch([
            ['fk_user_id' => $sajib, 'name' => 'Bangla', 'reading' => 'High', 'writhing' => 'High', 'speaking' => 'High'],
            ['fk_user_id' => $sajib, 'name' => 'English', 'reading' => 'High', 'writhing' => 'High', 'speaking' => 'Medium'],
            ['fk_user_id' => $ayesha, 'name' => 'English', 'reading' => 'High', 'writhing' => 'High', 'speaking' => 'High'],
        ]);

        $this->db->table('tbl_memberships')->insert([
            'fk_user_id' => $sajib, 'name' => 'General Member', 'institute' => 'Bangladesh Computer Society', 'expiry_date' => '2027-12-31',
        ]);

        $this->db->table('tbl_honors_and_awards')->insert([
            'fk_user_id' => $sajib, 'name' => 'Employee of the Year', 'date' => '2024-12-31',
        ]);

        $this->db->table('tbl_hobbies_and_interests')->insert([
            'fk_user_id' => $sajib, 'name' => 'Football', 'description' => 'Weekend league player',
        ]);

        $this->db->table('tbl_references')->insert([
            'fk_user_id' => $sajib, 'name' => 'Md. Rafiqul Islam', 'organization' => 'ABC Corporation', 'designation' => 'CEO', 'mobile_office' => '01892374903', 'mobile_home' => '', 'email' => 'rafiq@example.com', 'address' => 'Uttara, Dhaka', 'relation' => 'Friend',
        ]);
    }
}
