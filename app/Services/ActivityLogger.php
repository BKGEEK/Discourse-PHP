<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    public function log(string $action, ?string $description = null, array $data = []): void
    {
        try {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'description' => $description,
                'data' => $data,
                'ip_address' => Request::ip(),
            ]);
        } catch (\Throwable $e) {
            // Logging should never break the request
        }
    }

    public function login(?int $userId = null): void
    {
        $this->log('auth.login', 'User logged in', ['user_id' => $userId]);
    }

    public function logout(?int $userId = null): void
    {
        $this->log('auth.logout', 'User logged out', ['user_id' => $userId]);
    }

    public function register(?int $userId = null): void
    {
        $this->log('auth.register', 'New user registered', ['user_id' => $userId]);
    }

    public function createTopic(int $topicId, string $title): void
    {
        $this->log('topic.created', 'Created topic: ' . $title, ['topic_id' => $topicId]);
    }

    public function createPost(int $postId, int $topicId): void
    {
        $this->log('post.created', 'Posted a reply', ['post_id' => $postId, 'topic_id' => $topicId]);
    }

    public function resolveReport(int $reportId): void
    {
        $this->log('report.resolved', 'Resolved a report', ['report_id' => $reportId]);
    }

    public function updateSettings(): void
    {
        $this->log('settings.updated', 'Updated site settings');
    }

    public function updateUser(int $userId): void
    {
        $this->log('user.updated', 'Updated user', ['target_user_id' => $userId]);
    }
}