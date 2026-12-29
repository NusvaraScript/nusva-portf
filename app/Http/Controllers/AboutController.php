<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        $username = config('services.hackatime.username');

        $hackatime = Cache::remember(
            "hackatime.stats.{$username}",
            now()->addMinutes(30),
            function () use ($username): ?array {
                if (blank($username)) {
                    return null;
                }

                $response = Http::acceptJson()
                    ->connectTimeout(3)
                    ->timeout(10)
                    ->get(
                        'https://hackatime.hackclub.com/api/v1/users/'.rawurlencode((string) $username).'/stats',
                        [
                            'features' => 'languages,projects,editors',
                            'limit' => 5,
                        ]
                    );

                if (! $response->successful()) {
                    return null;
                }

                return $response->json();
            }
        );

        $hackatimeData = is_array($hackatime)
            ? data_get($hackatime, 'data', [])
            : [];

        $languages = [];

        foreach (array_slice(data_get($hackatimeData, 'languages', []), 0, 4) as $language) {
            $languages[] = [
                'name' => data_get($language, 'name', 'Unknown'),
                'text' => data_get($language, 'text', '0m'),
                'percent' => max(0, min(100, (float) data_get($language, 'percent', 0))),
            ];
        }

        $projects = [];

        foreach (array_slice(data_get($hackatimeData, 'projects', []), 0, 5) as $project) {
            $projects[] = data_get($project, 'name', 'untitled');
        }

        return view('pages.about.index', [
            'hackatimeAvailable' => is_array($hackatime),
            'hackatimeStats' => [
                'total' => data_get($hackatimeData, 'human_readable_total', '0h'),
                'streak' => data_get($hackatimeData, 'streak', 0),
                'languages' => $languages,
                'projects' => $projects,
            ],
        ]);
    }
}
