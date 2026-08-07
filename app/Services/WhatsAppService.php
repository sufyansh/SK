<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    public function sendReservationNotification($reservation)
    {
        $phoneId = env('WHATSAPP_PHONE_ID');
        $token = env('WHATSAPP_TOKEN');

        $message = "
📅 New Reservation

Name: {$reservation->first_name} {$reservation->last_name}
Phone: {$reservation->tel_number}
Email: {$reservation->email}
Guests: {$reservation->guest_number}
Date: {$reservation->res_date}
Table ID: {$reservation->table_id}

Notes:
{$reservation->description}
";

        Http::withToken($token)
            ->post("https://graph.facebook.com/v23.0/{$phoneId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => env('WHATSAPP_NOTIFY_NUMBER'),
                'type' => 'text',
                'text' => [
                    'body' => $message
                ]
            ]);
    }
}