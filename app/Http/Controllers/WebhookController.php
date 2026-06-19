<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        // VERIFY (Meta GET request)
        if ($request->isMethod('get')) {

            if ($request->get('hub_verify_token') === env('WEBHOOK_VERIFY_TOKEN')) {
                return response($request->get('hub_challenge'), 200);
            }

            return response('Forbidden', 403);
        }

        // RECEIVE WhatsApp messages (POST)
        $data = $request->all();

        \Log::info('WhatsApp Webhook:', $data);

        return response()->json(['status' => 'ok']);
    }
}