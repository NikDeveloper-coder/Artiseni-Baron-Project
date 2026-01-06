<?php namespace Config;

use CodeIgniter\Config\BaseConfig;

class Billplz extends BaseConfig
{
    // Sandbox or Production
    public string $environment = 'sandbox'; // 'production' when live

    // Default API Key (optional)
    public string $apiKey = 'your-default-api-key';

    // Collections - you can add multiple
    public array $collections = [
        'packageA' => [
            'api_key'       => 'b1ced708-7d77-48d7-a188-0fae2b215284',
            'collection_id' => 'oh9cjrsf',
        ],
        'packageB' => [
            'api_key'       => '2b92a4d9-0d6a-488e-a6db-5260d3cf6ad2',
            'collection_id' => '1d3ek5jh',
        ],
        'packageC' => [
            'api_key'       => '2b92a4d9-0d6a-488e-a6db-5260d3cf6ad2',
            'collection_id' => 'yr_nt0dg',
        ],
        'packageD' => [
            'api_key'       => '2b92a4d9-0d6a-488e-a6db-5260d3cf6ad2',
            'collection_id' => 'oh9cjrsf',
        ],
    ];
}
