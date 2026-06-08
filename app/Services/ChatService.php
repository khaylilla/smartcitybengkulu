<?php

namespace App\Services;

use Carbon\Carbon;

class ChatService
{
    protected string $dir;
    protected int $maxBytes = 1048576; // 1MB

    public function __construct()
    {
        $this->dir = storage_path('app/chat_logs');
        if (!is_dir($this->dir)) {
            mkdir($this->dir, 0755, true);
        }
    }

    protected function getBaseFilename(int $userId): string
    {
        return "user_{$userId}";
    }

    protected function findWritableFile(int $userId): string
    {
        $base = $this->getBaseFilename($userId);
        $files = glob($this->dir . DIRECTORY_SEPARATOR . $base . '*');
        if (empty($files)) {
            return $this->dir . DIRECTORY_SEPARATOR . $base . '.txt';
        }

        // Sort to get last file
        usort($files, function ($a, $b) {
            return filemtime($a) <=> filemtime($b);
        });

        $last = end($files);
        if (filesize($last) < $this->maxBytes) {
            return $last;
        }

        // create new suffix
        $n = 2;
        $pattern = $this->dir . DIRECTORY_SEPARATOR . $base . '_%d.txt';
        while (file_exists(sprintf($pattern, $n))) {
            $n++;
        }

        return sprintf($pattern, $n);
    }

    public function saveMessage(int $userId, string $role, string $message): bool
    {
        $file = $this->findWritableFile($userId);
        $time = Carbon::now()->format('Y-m-d H:i:s');
        $data = ['time' => $time, 'role' => $role, 'message' => $message];
        $line = json_encode($data, JSON_UNESCAPED_UNICODE) . PHP_EOL;

        return (bool) file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
    }

    public function getHistory(int $userId): array
    {
        $base = $this->getBaseFilename($userId);
        $files = glob($this->dir . DIRECTORY_SEPARATOR . $base . '*.txt');
        if (empty($files)) {
            return [];
        }

        // read all lines from all files (sorted)
        usort($files, function ($a, $b) {
            return strcmp($a, $b);
        });

        $result = [];
        foreach ($files as $f) {
            $lines = @file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
            foreach ($lines as $ln) {
                $decoded = json_decode($ln, true);
                if (is_array($decoded)) {
                    $result[] = $decoded;
                }
            }
        }

        return $result;
    }

    public function generateBotReply(string $userMessage): string
    {
        // Very simple rule-based reply — replace with AI call if desired
        $trim = trim($userMessage);
        if ($trim === '') {
            return 'Maaf, saya tidak menangkap pesan Anda.';
        }

        return 'Bot: Saya menerima pesan Anda → ' . mb_substr($trim, 0, 500);
    }
}
