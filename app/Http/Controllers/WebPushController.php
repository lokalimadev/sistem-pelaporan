<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PushSubscription;

class WebPushController extends Controller
{
    /**
     * Menyimpan endpoint dari browser user
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'endpoint' => 'required|string',
            'keys.p256dh' => 'nullable|string',
            'keys.auth' => 'nullable|string',
        ]);

        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // Cek apakah endpoint ini sudah ada
        $subscription = PushSubscription::where('endpoint', $request->endpoint)->first();

        if (!$subscription) {
            $subscription = new PushSubscription();
            $subscription->endpoint = $request->endpoint;
        }

        $subscription->user_id = $user->id;
        $subscription->public_key = $request->input('keys.p256dh');
        $subscription->auth_token = $request->input('keys.auth');
        $subscription->content_encoding = $request->input('encoding', 'aes128gcm');
        $subscription->save();

        return response()->json(['success' => true]);
    }

    /**
     * Hapus langganan (Unsubscribe)
     */
    public function unsubscribe(Request $request)
    {
        $request->validate([
            'endpoint' => 'required|string',
        ]);

        PushSubscription::where('endpoint', $request->endpoint)->delete();

        return response()->json(['success' => true]);
    }
}
