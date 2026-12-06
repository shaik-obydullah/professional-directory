<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDirectoryTables extends Migration
{
    public function up(): void
    {
        // Resume categories
        $this->forge->addField([
            'pk_resume_id' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 255],
        ]);
        $this->forge->addKey('pk_resume_id', true);
        $this->forge->createTable('tbl_resumes', true);

        // Users
        $this->forge->addField([
            'pk_user_id'            => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'first_name'            => ['type' => 'VARCHAR', 'constraint' => 100],
            'last_name'             => ['type' => 'VARCHAR', 'constraint' => 100],
            'username'              => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'email'                 => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'password'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'fk_resume_id'          => ['type' => 'INT', 'constraint' => 5, 'null' => true],
            'sex'                   => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'mobile'                => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'profile_picture'       => ['type' => 'TEXT', 'null' => true],
            'profile_picture_thumb' => ['type' => 'TEXT', 'null' => true],
            'resume_title'          => ['type' => 'TEXT', 'null' => true],
            'father_name'           => ['type' => 'TEXT', 'null' => true],
            'mother_name'           => ['type' => 'TEXT', 'null' => true],
            'date_of_birth'         => ['type' => 'DATE', 'null' => true],
            'religion'              => ['type' => 'TEXT', 'null' => true],
            'marital_status'        => ['type' => 'TEXT', 'null' => true],
            'nationality'           => ['type' => 'TEXT', 'null' => true],
            'permanent_address'     => ['type' => 'TEXT', 'null' => true],
            'present_city'          => ['type' => 'TEXT', 'null' => true],
            'current_career_level'  => ['type' => 'TEXT', 'null' => true],
            'education_level'       => ['type' => 'TEXT', 'null' => true],
            'summary'               => ['type' => 'TEXT', 'null' => true],
            'user_type'             => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 2],
            'view_counter'          => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'user_progress'         => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'user_status'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_by'            => ['type' => 'BIGINT', 'constraint' => 20, 'null' => true],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'modified_by'           => ['type' => 'BIGINT', 'constraint' => 20, 'null' => true],
            'modified_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('pk_user_id', true);
        $this->forge->addKey('fk_resume_id');
        $this->forge->addKey('email');
        $this->forge->addKey('username');
        $this->forge->createTable('tbl_users', true);

        // Education
        $this->forge->addField([
            'pk_education_id'  => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'       => ['type' => 'BIGINT', 'constraint' => 20],
            'certification_name' => ['type' => 'TEXT'],
            'result'           => ['type' => 'TEXT'],
            'year'             => ['type' => 'TEXT'],
            'institute_name'   => ['type' => 'TEXT'],
            'major'            => ['type' => 'TEXT', 'null' => true],
            'duration'         => ['type' => 'TEXT', 'null' => true],
            'achievement_name' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('pk_education_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_educations', true);

        // Employment history
        $this->forge->addField([
            'pk_employment_id'  => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'        => ['type' => 'BIGINT', 'constraint' => 20],
            'start_date'        => ['type' => 'DATE', 'null' => true],
            'end_date'          => ['type' => 'DATE', 'null' => true],
            'total_experience'  => ['type' => 'TEXT', 'null' => true],
            'company_name'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'designation'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'responsibilities'  => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('pk_employment_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_employments', true);

        // Certifications
        $this->forge->addField([
            'pk_certification_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'          => ['type' => 'BIGINT', 'constraint' => 20],
            'name'                => ['type' => 'TEXT'],
            'location'            => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'institute'           => ['type' => 'TEXT'],
            'period'              => ['type' => 'TEXT'],
        ]);
        $this->forge->addKey('pk_certification_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_certifications', true);

        // Professional skills
        $this->forge->addField([
            'pk_skill_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'  => ['type' => 'BIGINT', 'constraint' => 20],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'description' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('pk_skill_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_professional_skills', true);

        // Portfolio
        $this->forge->addField([
            'pk_portfolio_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'      => ['type' => 'BIGINT', 'constraint' => 20],
            'name'            => ['type' => 'TEXT'],
            'link'            => ['type' => 'TEXT', 'null' => true],
            'description'     => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('pk_portfolio_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_portfolios', true);

        // Languages
        $this->forge->addField([
            'pk_language_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'     => ['type' => 'BIGINT', 'constraint' => 20],
            'name'           => ['type' => 'TEXT'],
            'reading'        => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'writhing'       => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'speaking'       => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
        ]);
        $this->forge->addKey('pk_language_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_languages', true);

        // Memberships
        $this->forge->addField([
            'pk_membership_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'       => ['type' => 'BIGINT', 'constraint' => 20],
            'name'             => ['type' => 'TEXT'],
            'institute'        => ['type' => 'TEXT'],
            'expiry_date'      => ['type' => 'TEXT'],
        ]);
        $this->forge->addKey('pk_membership_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_memberships', true);

        // Honors and awards
        $this->forge->addField([
            'pk_award_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'  => ['type' => 'BIGINT', 'constraint' => 20],
            'name'        => ['type' => 'TEXT'],
            'date'        => ['type' => 'TEXT'],
        ]);
        $this->forge->addKey('pk_award_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_honors_and_awards', true);

        // Hobbies and interests
        $this->forge->addField([
            'pk_interest_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'     => ['type' => 'BIGINT', 'constraint' => 20],
            'name'           => ['type' => 'TEXT'],
            'description'    => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('pk_interest_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_hobbies_and_interests', true);

        // References
        $this->forge->addField([
            'pk_reference_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'      => ['type' => 'BIGINT', 'constraint' => 20],
            'name'            => ['type' => 'TEXT'],
            'organization'    => ['type' => 'TEXT', 'null' => true],
            'designation'     => ['type' => 'TEXT', 'null' => true],
            'mobile_office'   => ['type' => 'TEXT', 'null' => true],
            'mobile_home'     => ['type' => 'TEXT', 'null' => true],
            'email'           => ['type' => 'TEXT', 'null' => true],
            'address'         => ['type' => 'TEXT', 'null' => true],
            'relation'        => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('pk_reference_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_references', true);

        // Email verification PINs
        $this->forge->addField([
            'pk_verification_id'   => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'           => ['type' => 'BIGINT', 'constraint' => 20],
            'verification_property' => ['type' => 'TEXT'],
            'pin_code'             => ['type' => 'TEXT'],
            'status'               => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'modified_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('pk_verification_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_verifications', true);

        // Temporary password requests
        $this->forge->addField([
            'pk_request_id'      => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'         => ['type' => 'BIGINT', 'constraint' => 20],
            'property'           => ['type' => 'TEXT'],
            'temporary_password' => ['type' => 'VARCHAR', 'constraint' => 100],
            'status'             => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'modified_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('pk_request_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_password_change_requests', true);

        // Profile completion flags
        $this->forge->addField([
            'pk_progress_id'        => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'            => ['type' => 'BIGINT', 'constraint' => 20],
            'account_setting'       => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'basic_info'            => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'summary'               => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'portfolio'             => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'education'             => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'employment_history'    => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'specialization'        => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'language'              => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'hobbies_and_interest'  => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'reference'             => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
        ]);
        $this->forge->addKey('pk_progress_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_user_progresses', true);

        // Activity log (kept for parity with the old schema)
        $this->forge->addField([
            'pk_user_activity_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'activity_type'       => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'activity'            => ['type' => 'TEXT', 'null' => true],
            'activity_url'        => ['type' => 'TEXT', 'null' => true],
            'user_name'           => ['type' => 'TEXT', 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'created_by'          => ['type' => 'BIGINT', 'constraint' => 20, 'null' => true],
        ]);
        $this->forge->addKey('pk_user_activity_id', true);
        $this->forge->createTable('tbl_user_activities', true);

        // User meta
        $this->forge->addField([
            'user_meta_id'   => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'fk_user_id'     => ['type' => 'BIGINT', 'constraint' => 20],
            'user_meta_name' => ['type' => 'TEXT'],
            'user_meta_value' => ['type' => 'TEXT'],
        ]);
        $this->forge->addKey('user_meta_id', true);
        $this->forge->addKey('fk_user_id');
        $this->forge->createTable('tbl_user_meta', true);
    }

    public function down(): void
    {
        foreach ([
            'tbl_user_meta', 'tbl_user_activities', 'tbl_user_progresses',
            'tbl_password_change_requests', 'tbl_verifications', 'tbl_references',
            'tbl_hobbies_and_interests', 'tbl_honors_and_awards', 'tbl_memberships',
            'tbl_languages', 'tbl_portfolios', 'tbl_professional_skills',
            'tbl_certifications', 'tbl_employments', 'tbl_educations',
            'tbl_users', 'tbl_resumes',
        ] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
