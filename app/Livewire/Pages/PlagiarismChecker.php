<?php

namespace App\Livewire\Pages;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class PlagiarismChecker extends Component
{
    public string $text = '';

    public array $results = [];

    public ?string $errorMessage = null;

    public function checkPlagiarism(): void
    {
        $this->errorMessage = null;

        $this->validate([
            'text' => 'required|min:30',
        ]);

        $apiKey = config('services.google_search.key');
        $cx = config('services.google_search.cx');

        if (empty($apiKey) || empty($cx)) {
            $this->errorMessage = 'Google Custom Search API credentials are not configured.';

            return;
        }

        $this->results = $this->detectPlagiarism($this->text, $apiKey, $cx);
    }

    private function detectPlagiarism(string $text, string $apiKey, string $cx): array
    {
        $client = new Client(['timeout' => 10]);

        $words = preg_split('/\s+/', trim($text)) ?: [];
        $snippetLength = 8;
        $results = [];

        for ($i = 0; $i < count($words); $i += $snippetLength) {
            $snippet = implode(' ', array_slice($words, $i, $snippetLength));
            $query = '"'.$snippet.'"';

            try {
                $response = $client->get('https://www.googleapis.com/customsearch/v1', [
                    'query' => [
                        'key' => $apiKey,
                        'cx' => $cx,
                        'q' => $query,
                    ],
                ]);

                $data = json_decode((string) $response->getBody(), true);
                $matches = ! empty($data['items'])
                    ? array_map(fn ($item) => $item['link'], $data['items'])
                    : [];

                $results[] = [
                    'phrase' => $snippet,
                    'matches' => $matches,
                ];

                if ($i + $snippetLength < count($words)) {
                    usleep(250000);
                }
            } catch (\Throwable $e) {
                Log::error('Google Search Error: '.$e->getMessage());
                $results[] = [
                    'phrase' => $snippet,
                    'matches' => [],
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }

    public function render()
    {
        return view('livewire.pages.plagiarism-checker');
    }
}

