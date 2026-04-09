<?php

namespace TurkeySms\Laravel;

use GuzzleHttp\Client;
use Exception;

class TurkeySms
{
    protected $client;
    protected $apiKey;
    protected $baseUrl = 'https://api.turkeysms.com.tr/';

    public function __construct($apiKey = null)
    {
        $this->apiKey = $apiKey ?: config('turkeysms.api_key');
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout'  => 10.0,
            'headers'  => [
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ]
        ]);
    }

    /**
     * Set a different API key on the fly
     */
    public function setApiKey($apiKey)
    {
        $this->apiKey = $apiKey;
        return $this;
    }

    /**
     * Send Standard SMS
     */
    public function send(array $params)
    {
        return $this->request('sms/send', $params);
    }

    /**
     * Send OTP SMS
     */
    public function sendOtp(array $params)
    {
        return $this->request('otp/send', $params);
    }

    /**
     * Send Advanced/Detailed OTP
     */
    public function sendDetailedOtp(array $params)
    {
        return $this->request('otp/detailed', $params);
    }

    /**
     * Check Balance
     */
    public function getBalance()
    {
        return $this->request('balance/', []);
    }

    /**
     * Add to Blacklist
     */
    public function addToBlacklist($number)
    {
        return $this->request('blacklist/add', ['number' => $number]);
    }

    /**
     * Internal request handler
     */
    protected function request($endpoint, $data = [])
    {
        try {
            if (!$this->apiKey) {
                throw new Exception("TurkeySMS API Key is missing. Check your .env file.");
            }

            $data['api_key'] = $this->apiKey;

            $response = $this->client->post($endpoint, [
                'json' => $data
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'result_code' => 'LOCAL-ERR',
                'result_message' => $e->getMessage(),
                'result' => false
            ];
        }
    }
}
