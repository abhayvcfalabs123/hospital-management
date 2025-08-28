<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ReportService
{
    protected string $baseUrl; // (Italian: BASE_URL)

    public function __construct()
    {
        $this->baseUrl = config('services.cerba.base_url'); // (Italian: BASE_URL configurato)
    }

    /**
     * Main function for API calls with logging
     * (Italian: Funzione principale per chiamate API con logging)
     *
     * @param string $endpoint   API endpoint (Italian: endpoint)
     * @param array|null $data   Request data (Italian: dati richiesta)
     * @param string $method     HTTP method (Italian: metodo HTTP)
     * @param string $description Call description (Italian: descrizione chiamata)
     * @return array Response with log information (Italian: Risposta con informazioni di log)
     */
    public function callApi(string $endpoint, ?array $data = null, string $method = 'POST', string $description = ''): array
    {
        // Request headers (Italian: intestazioni richiesta)
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        $token = $this->generateSessionToken();
        if ($token) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }


        $headers['apikey'] = config('services.cerba.api_key');
        // Build the HTTP client 

        $client = Http::withHeaders($headers)->timeout(30)->asJson();

        $methodUpper = strtoupper($method);
        $url = $this->baseUrl . $endpoint;

        // Send the request

        $response = match ($methodUpper) {
            'GET'    => $client->get($url, $data ?? []),   // query params
            'POST'   => $client->post($url, $data ?? []),  // JSON body
            'PUT'    => $client->put($url, $data ?? []),   // JSON body
            'PATCH'  => $client->patch($url, $data ?? []), // JSON body
            'DELETE' => $client->delete($url, $data ?? []), // JSON body (or use query as needed)
            default  => $client->send($methodUpper, $url, ['json' => $data]),
        };
        // dd($response->body());

        // return $response;
        // Create log entry (Italian: Crea log chiamata)
        $logEntry = [
            'timestamp' => now()->toDateTimeString(), // (Italian: timestamp)
            'endpoint' => $endpoint,
            'method' => $method,
            'description' => $description,
            'data_sent' => $data,
            'http_code' => $response->status(),
            'response_raw' => $response->body(),
        ];

        // $this->saveApiLog($logEntry);

        return $response->json() ?? ['status'=>false,'error' => 'Invalid JSON response', 'response_raw' => $response->body(),'headers'=>$headers];
    }

    /**
     * Save API log into a local JSON file
     * (Italian: Salva log API in file locale)
     *
     * @param array $logEntry Log entry (Italian: voce di log)
     */
    public function generateSessionToken(): ?string
    {
        // 🔹 If we already have a valid token in session, return it
        // if (Session::has('cerba_token') && Session::has('cerba_token_expiry')) {
        //     if (now()->lt(Session::get('cerba_token_expiry'))) {
        //         return Session::get('cerba_token');
        //     }
        // }
    
        $data = [
            'user'     => config('services.cerba.username'),
            'password' => config('services.cerba.password'),
        ];
    
        $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'apikey'       => config('services.cerba.api_key'),
            ])
            ->timeout(30)
            ->asJson() // ensure JSON request body
            ->post($this->baseUrl . '/apiS/appExtReceiver/getAuthentication', $data);
    
        $json = $response->json();
    
        if ($response->successful() && isset($json['token'])) {
            $token = $json['token'];
    
            // 🔹 Store in session for 5 minutes
            // Session::put('cerba_token', $token);
            // Session::put('cerba_token_expiry', now()->addMinutes(5));
    
            return $token;
        }
    
        return null;
    }
}
