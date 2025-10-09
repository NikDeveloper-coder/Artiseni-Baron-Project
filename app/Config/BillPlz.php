<?php namespace Config;

use CodeIgniter\Config\BaseConfig;

class Billplz extends BaseConfig
{
    // Sandbox or Production
    public string $environment = 'production'; // 'production' when live

    // Default API Key (optional)
    public string $apiKey = 'your-default-api-key';

    // Collections - you can add multiple
    public array $collections = [
        'packageA' => [
            'api_key'       => 'ac37dbac-f4c3-469d-8fdd-13027712b2fd',
            'collection_id' => 'fynxvtwk',
        ],
        'packageB' => [
            'api_key'       => 'ac37dbac-f4c3-469d-8fdd-13027712b2fd',
            'collection_id' => '1d3ek5jh',
        ],
        'packageC' => [
            'api_key'       => 'ac37dbac-f4c3-469d-8fdd-13027712b2fd',
            'collection_id' => 'yr_nt0dg',
        ],
        'packageD' => [
            'api_key'       => 'ac37dbac-f4c3-469d-8fdd-13027712b2fd',
            'collection_id' => 'oh9cjrsf',
        ],
    ];
}
