<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        // VERIFY (Meta GET request)
        if ($request->isMethod('get')) {

            $token = config('services.whatsapp.verify_token');

            // Refuse when no token is configured, otherwise a request without one would match
            if ($token && hash_equals($token, (string) $request->query('hub_verify_token'))) {
                return response((string) $request->query('hub_challenge'), 200)
                    ->header('Content-Type', 'text/plain');
            }

            return response('Forbidden', 403);
        }

        // RECEIVE WhatsApp messages (POST)
        $data = $request->all();

        \Log::info('WhatsApp Webhook:', $data);

        return response()->json(['status' => 'ok']);
    }
}