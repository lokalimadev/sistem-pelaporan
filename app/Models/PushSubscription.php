<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PushSubscription extends Model
{
    use HasFactory;

    protected $table = 'web_push_subscriptions';

    protected $fillable = [
        'user_id',
        'endpoint',
        'public_key',
        'auth_token',
        'content_encoding',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper untuk mengirim notifikasi push ke pengguna tertentu
     */
    public static function sendToUser($userId, $title, $body, $url = null)
    {
        $subscriptions = self::where('user_id', $userId)->get();
        if ($subscriptions->isEmpty()) return;

        $auth = [
            'VAPID' => [
                'subject' => 'mailto:admin@sipp-dishub.test',
                'publicKey' => env('VAPID_PUBLIC_KEY'),
                'privateKey' => env('VAPID_PRIVATE_KEY'),
            ],
        ];

        try {
            $webPush = new \Minishlink\WebPush\WebPush($auth);
            
            $payload = json_encode([
                'title' => $title,
                'body' => $body,
                'url' => $url ?? url('/'),
                'icon' => 'https://cdn-icons-png.flaticon.com/512/3063/3063822.png',
            ]);

            foreach ($subscriptions as $sub) {
                $subscription = \Minishlink\WebPush\Subscription::create([
                    'endpoint' => $sub->endpoint,
                    'publicKey' => $sub->public_key,
                    'authToken' => $sub->auth_token,
                    'contentEncoding' => $sub->content_encoding,
                ]);

                $webPush->queueNotification($subscription, $payload);
            }

            foreach ($webPush->flush() as $report) {
                if (!$report->isSuccess()) {
                    // Hapus token jika sudah tidak valid
                    if ($report->getResponse()->getStatusCode() === 410 || $report->getResponse()->getStatusCode() === 404) {
                        self::where('endpoint', $report->getRequest()->getUri()->__toString())->delete();
                    }
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('WebPush Error: ' . $e->getMessage());
        }
    }
}
