<?php

declare(strict_types=1);

namespace SharpAPI\ContentAi;

use GuzzleHttp\Exception\GuzzleException;
use SharpAPI\Core\Client\SharpApiClient;

/**
 * Detect AI-generated content in text using AI - identifies machine-written text
 *
 * @package SharpAPI\ContentAi
 * @api
 */
class AiContentDetectorClient extends SharpApiClient
{
    public function __construct(
        string $apiKey,
        ?string $apiBaseUrl = 'https://sharpapi.com/api/v1',
        ?string $userAgent = 'SharpAPIPHPContentAi/1.0.0'
    ) {
        parent::__construct($apiKey, $apiBaseUrl, $userAgent);
    }

    /**
     * Detect AI-generated content in text using AI - identifies machine-written text
     *
     * @param string $content The text content to process
     * @return string Status URL for polling the job result
     * @throws GuzzleException
     * @api
     */
    public function detectAiContent(
        string $content
    ): string {
        $response = $this->makeRequest('POST', '/content/detect_ai', array_filter([
            'content' => $content
        ], fn($v) => $v !== null));

        return $this->parseStatusUrl($response);
    }
}
