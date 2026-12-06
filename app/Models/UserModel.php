<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'tbl_users';
    protected $primaryKey    = 'pk_user_id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'first_name', 'last_name', 'username', 'email', 'password', 'fk_resume_id',
        'sex', 'mobile', 'profile_picture', 'profile_picture_thumb', 'resume_title',
        'father_name', 'mother_name', 'date_of_birth', 'religion', 'marital_status',
        'nationality', 'permanent_address', 'present_city', 'current_career_level',
        'education_level', 'summary', 'user_type', 'view_counter', 'user_progress',
        'user_status', 'created_by', 'created_at', 'modified_by', 'modified_at',
    ];

    public function findByLogin(string $value): ?array
    {
        return $this->groupStart()
            ->where('email', $value)
            ->orWhere('username', $value)
            ->orWhere('mobile', $value)
            ->groupEnd()
            ->where('user_status', 1)
            ->first();
    }

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    public function findByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Public profile lookup by numeric id or username.
     */
    public function findPublic(string $key): ?array
    {
        $user = ctype_digit($key)
            ? $this->find((int) $key)
            : $this->findByUsername($key);

        return $user ?: null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function latest(int $limit = 6): array
    {
        return $this->select('tbl_users.*, tbl_resumes.name AS resume')
            ->join('tbl_resumes', 'tbl_resumes.pk_resume_id = tbl_users.fk_resume_id', 'left')
            ->where('tbl_users.user_status', 1)
            ->orderBy('tbl_users.pk_user_id', 'DESC')
            ->findAll($limit);
    }

    /**
     * Search active profiles by city and/or resume category.
     *
     * @return array<int, array<string, mixed>>
     */
    public function searchProfiles(string $city = '', string $resume = '', int $limit = 12): array
    {
        $builder = $this->select('tbl_users.*, tbl_resumes.name AS resume')
            ->join('tbl_resumes', 'tbl_resumes.pk_resume_id = tbl_users.fk_resume_id', 'left')
            ->where('tbl_users.user_status', 1);

        if ($city !== '') {
            $builder->like('tbl_users.present_city', $city);
        }

        if ($resume !== '') {
            $builder->like('tbl_resumes.name', $resume);
        }

        return $builder->orderBy('tbl_users.pk_user_id', 'DESC')->findAll($limit);
    }

    /**
     * Paginated profile search used by the public listing page.
     *
     * @return array<int, array<string, mixed>>
     */
    public function searchPaginated(string $city = '', string $resume = '', int $perPage = 9): array
    {
        $this->select('tbl_users.*, tbl_resumes.name AS resume')
            ->join('tbl_resumes', 'tbl_resumes.pk_resume_id = tbl_users.fk_resume_id', 'left')
            ->where('tbl_users.user_status', 1);

        if ($city !== '') {
            $this->like('tbl_users.present_city', $city);
        }

        if ($resume !== '') {
            $this->like('tbl_resumes.name', $resume);
        }

        return $this->orderBy('tbl_users.pk_user_id', 'DESC')->paginate($perPage, 'default');
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Supports the legacy plain-text passwords and transparently upgrades them.
     *
     * @param array<string, mixed> $user
     */
    public static function verifyPassword(array $user, string $password): bool
    {
        $stored = (string) ($user['password'] ?? '');

        if ($stored === '') {
            return false;
        }

        if (password_verify($password, $stored)) {
            return true;
        }

        // Legacy CodeIgniter 3 data stored passwords in plain text.
        if (hash_equals($stored, $password)) {
            model(UserModel::class)
                ->update($user['pk_user_id'], ['password' => self::hashPassword($password)]);

            return true;
        }

        return false;
    }
}
