<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendTelegramNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $pesan;

    /**
     * Create a new job instance.
     */
    public function __construct(string $pesan)
    {
        $this->pesan = $pesan;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $token   = env('TELEGRAM_BOT_TOKEN');
        $chatId  = env('TELEGRAM_ADMIN_CHAT_ID');
        $groupId = env('TELEGRAM_GROUP_ID');

        if (!$token) {
            return;
        }

        try {
            // 1. Tembak ke Chat ID Pribadi Admin
            if ($chatId) {
                Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => $this->pesan,
                    'parse_mode' => 'Markdown'
                ]);
            }

            // 2. Tembak ke Group ID Dishub
            if ($groupId) {
                Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                    'chat_id' => $groupId,
                    'text' => $this->pesan,
                    'parse_mode' => 'Markdown'
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim notifikasi Telegram: ' . $e->getMessage());
        }
    }
}
