<?php

namespace App\Libraries;

class WaAPI
{
    private string $url;
    private string $apiKey;

    public function __construct()
    {
        $this->url    = env('WA_API_URL');
        $this->apiKey = env('WA_API_KEY');
    }

    public function send(string $phone, string $message): array
    {
        //defining client to get api using curl
        $client = \Config\Services::curlrequest([
            'timeout' => 15,
            'verify'  => true,
        ]);
        //payload to send to api using json format
        $payload = [
            'api_key' => $this->apiKey,
            'phone'   => $phone,
            'message' => $message,
        ];

        try {
            //getting response
            //$client is defined above and usig post 
            //$this to get url from variable above and assigned payoad and converted to json ofmmat
            $response = $client->post($this->url, [
                'json' => $payload
            ]);

            //getting response req from api and by getting body or value of the reponse
            return json_decode($response->getBody(), true);

        } catch (\Throwable $e) {
            log_message('error', 'WA API ERROR: ' . $e->getMessage());

            return [
                'success' => false,
                'error'   => $e->getMessage()
            ];
        }
    }
}
