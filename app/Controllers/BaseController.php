<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 */
abstract class BaseController extends Controller
{
    /** @var list<string> */
    protected $helpers = ['form', 'url', 'text'];

    /** @var array<string, mixed>|null */
    protected ?array $currentUser = null;

    /**
     * @param CLIRequest|IncomingRequest $request
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);

        $userId = session('user_id');

        if ($userId) {
            $this->currentUser = model(UserModel::class)->find((int) $userId);
        }
    }

    /**
     * Merge data that every view needs.
     *
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    protected function data(array $data = []): array
    {
        $data['currentUser'] = $this->currentUser;
        $data['authUser']    = $this->currentUser;

        if (! isset($data['title'])) {
            $data['title'] = 'Proffbd — Professional Directory';
        }

        return $data;
    }

    protected function requireLogin(): ?ResponseInterface
    {
        if ($this->currentUser === null) {
            return redirect()->to('/login')->with('error', 'Please sign in to continue.');
        }

        return null;
    }

    protected function progressValue(int $userId): int
    {
        return (int) (model(UserModel::class)->find($userId)['user_progress'] ?? 0);
    }

    /**
     * Update a single progress flag for a user, then recalculate the total.
     */
    protected function markProgress(int $userId, string $column, int $value): void
    {
        $db = db_connect();

        if ($db->table('tbl_user_progresses')->where('fk_user_id', $userId)->countAllResults() === 0) {
            $db->table('tbl_user_progresses')->insert(['fk_user_id' => $userId]);
            // Re-query below, the row now exists.
        }

        $db->table('tbl_user_progresses')->where('fk_user_id', $userId)->update([$column => $value]);

        $row = $db->table('tbl_user_progresses')->where('fk_user_id', $userId)->get()->getRowArray();
        $total = 0;

        foreach ([
            'account_setting', 'basic_info', 'summary', 'portfolio', 'education',
            'employment_history', 'specialization', 'language',
            'hobbies_and_interest', 'reference',
        ] as $field) {
            $total += (int) ($row[$field] ?? 0);
        }

        $db->table('tbl_users')->where('pk_user_id', $userId)->update(['user_progress' => $total]);
    }
}
