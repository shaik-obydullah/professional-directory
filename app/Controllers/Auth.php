<?php

namespace App\Controllers;

use App\Models\PasswordChangeModel;
use App\Models\ProgressModel;
use App\Models\ResumeModel;
use App\Models\UserModel;
use App\Models\VerificationModel;
use App\Services\EmailService;
use App\Services\RecaptchaService;

class Auth extends BaseController
{
    public function register(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        if (session('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/register', $this->data([
            'title'      => 'Create your account',
            'resumes'    => model(ResumeModel::class)->orderBy('name', 'ASC')->findAll(),
            'siteKey'    => config('Recaptcha')->enabled ? config('Recaptcha')->siteKey : '',
        ]));
    }

    public function attemptRegister(): \CodeIgniter\HTTP\RedirectResponse
    {
        $rules = [
            'first_name'       => 'required|min_length[2]|max_length[100]',
            'last_name'        => 'required|min_length[2]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[tbl_users.email]',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
            'resume_id'        => 'required|is_natural_no_zero',
            'sex'              => 'required|in_list[Male,Female,Other]',
            'mobile'           => 'permit_empty|numeric|is_unique[tbl_users.mobile]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (! (new RecaptchaService())->verify($this->request->getPost('g-recaptcha-response'))) {
            return redirect()->back()->withInput()->with('error', 'Please verify that you are not a robot.');
        }

        $pin   = EmailService::pin();
        $email = (string) $this->request->getPost('email');

        $userId = model(UserModel::class)->insert([
            'first_name'   => $this->request->getPost('first_name'),
            'last_name'    => $this->request->getPost('last_name'),
            'username'     => $this->uniqueUsername($email),
            'email'        => $email,
            'password'     => UserModel::hashPassword((string) $this->request->getPost('password')),
            'fk_resume_id' => (int) $this->request->getPost('resume_id'),
            'sex'          => $this->request->getPost('sex'),
            'mobile'       => $this->request->getPost('mobile') ?: null,
            'user_type'    => 2,
            'user_status'  => 0,
            'created_at'   => date('Y-m-d H:i:s'),
        ], true);

        model(VerificationModel::class)->insert([
            'fk_user_id'            => $userId,
            'verification_property' => $email,
            'pin_code'              => $pin,
            'status'                => 1,
            'created_at'            => date('Y-m-d H:i:s'),
        ]);

        (new EmailService())->sendVerificationPin($email, $pin);

        $redirect = redirect()->to('/verify?email=' . urlencode($email))
            ->with('success', 'Account created. Check your email for the verification code.');

        if (ENVIRONMENT === 'development') {
            $redirect->with('dev_pin', $pin);
        }

        return $redirect;
    }

    public function verify(): string
    {
        return view('auth/verify', $this->data([
            'title'   => 'Verify your email',
            'email'   => (string) $this->request->getGet('email'),
            'siteKey' => config('Recaptcha')->siteKey,
        ]));
    }

    public function attemptVerify(): \CodeIgniter\HTTP\RedirectResponse
    {
        $rules = [
            'value' => 'required',
            'pin'   => 'required|exact_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $value = (string) $this->request->getPost('value');
        $pin   = (string) $this->request->getPost('pin');

        $verification = model(VerificationModel::class)
            ->where('status', 1)
            ->where('verification_property', $value)
            ->where('pin_code', $pin)
            ->first();

        if ($verification === null) {
            return redirect()->back()->withInput()->with('error', 'The email or verification code is invalid.');
        }

        $userId = (int) $verification['fk_user_id'];

        model(UserModel::class)->update($userId, [
            'user_status' => 1,
            'modified_by' => $userId,
            'modified_at' => date('Y-m-d H:i:s'),
        ]);

        $progress = model(ProgressModel::class)->where('fk_user_id', $userId)->first();

        if ($progress === null) {
            model(ProgressModel::class)->insert(['fk_user_id' => $userId, 'account_setting' => 10]);
        } else {
            model(ProgressModel::class)->update($progress['pk_progress_id'], ['account_setting' => 10]);
        }

        model(VerificationModel::class)->delete($verification['pk_verification_id']);

        return redirect()->to('/login')->with('success', 'Your email is verified. You can now sign in.');
    }

    public function login(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        if (session('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', $this->data([
            'title' => 'Sign in',
        ]));
    }

    public function attemptLogin(): \CodeIgniter\HTTP\RedirectResponse
    {
        $rules = [
            'value'    => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $value    = (string) $this->request->getPost('value');
        $password = (string) $this->request->getPost('password');
        $user     = model(UserModel::class)->findByLogin($value);

        if ($user === null) {
            return redirect()->back()->withInput()->with('error', 'Your login credentials are invalid, or the account has not been verified.');
        }

        if (! UserModel::verifyPassword($user, $password)) {
            return redirect()->back()->withInput()->with('error', 'Your login credentials are invalid.');
        }

        $session = service('session');
        $session->regenerate(true);
        $session->set([
            'user_id'    => (int) $user['pk_user_id'],
            'user_name'  => $user['first_name'],
            'user_image' => $user['profile_picture'],
        ]);

        return redirect()->to('/dashboard')->with('success', 'Welcome back, ' . $user['first_name'] . '!');
    }

    public function logout(): \CodeIgniter\HTTP\RedirectResponse
    {
        service('session')->destroy();

        return redirect()->to('/')->with('success', 'You have been signed out.');
    }

    public function forgot(): string
    {
        return view('auth/forgot', $this->data(['title' => 'Forgot password']));
    }

    public function sendReset(): \CodeIgniter\HTTP\RedirectResponse
    {
        if (! $this->validate(['value' => 'required|valid_email'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = (string) $this->request->getPost('value');
        $user  = model(UserModel::class)->findByEmail($email);

        if ($user === null) {
            // Do not reveal whether an account exists.
            return redirect()->to('/forgot-password')
                ->with('success', 'If that email is registered, a temporary password has been sent.');
        }

        $password = EmailService::pin();

        db_connect()->table('tbl_password_change_requests')
            ->where('property', $email)
            ->update(['status' => 0, 'modified_at' => date('Y-m-d H:i:s')]);

        model(PasswordChangeModel::class)->insert([
            'fk_user_id'         => (int) $user['pk_user_id'],
            'property'           => $email,
            'temporary_password' => $password,
            'status'             => 1,
            'created_at'         => date('Y-m-d H:i:s'),
        ]);

        (new EmailService())->sendTemporaryPassword($email, $password);

        $redirect = redirect()->to('/change-password')
            ->with('success', 'If that email is registered, a temporary password has been sent.');

        if (ENVIRONMENT === 'development') {
            $redirect->with('dev_password', $password);
        }

        return $redirect;
    }

    public function changePassword(): string
    {
        return view('auth/change_password', $this->data(['title' => 'Change password']));
    }

    public function attemptChangePassword(): \CodeIgniter\HTTP\RedirectResponse
    {
        $rules = [
            'temp_password'    => 'required',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        db_connect()->table('tbl_password_change_requests')
            ->where('created_at <', date('Y-m-d H:i:s', strtotime('-1 day')))
            ->update(['status' => 0, 'modified_at' => date('Y-m-d H:i:s')]);

        $request = model(PasswordChangeModel::class)
            ->where('temporary_password', (string) $this->request->getPost('temp_password'))
            ->where('status', 1)
            ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-1 day')))
            ->first();

        if ($request === null) {
            return redirect()->back()->with('error', 'The temporary password is invalid or has expired.');
        }

        $user = model(UserModel::class)->find((int) $request['fk_user_id']);

        if ($user === null) {
            return redirect()->back()->with('error', 'The temporary password is invalid or has expired.');
        }

        model(UserModel::class)->update($user['pk_user_id'], [
            'password'    => UserModel::hashPassword((string) $this->request->getPost('password')),
            'modified_at' => date('Y-m-d H:i:s'),
        ]);

        db_connect()->table('tbl_password_change_requests')
            ->where('property', $request['property'])
            ->update(['status' => 0, 'modified_at' => date('Y-m-d H:i:s')]);

        return redirect()->to('/login')->with('success', 'Password changed successfully. You can sign in now.');
    }

    private function uniqueUsername(string $email): string
    {
        $base = strtolower((string) preg_replace('/[^a-z0-9]+/i', '', strstr($email, '@', true) ?: 'member'));
        $base = $base !== '' ? $base : 'member';
        $name = $base;
        $i    = 1;

        while (model(UserModel::class)->findByUsername($name) !== null) {
            $name = $base . $i++;
        }

        return $name;
    }
}
