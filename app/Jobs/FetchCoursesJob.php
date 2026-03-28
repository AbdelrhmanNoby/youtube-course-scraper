<?php

namespace App\Jobs;

use App\Models\Category;
use App\Models\Playlist;
use App\Services\AiGeneratorService;
use App\Services\YouTubeScraperService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class FetchCoursesJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $categories, public string $taskId = '')
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(AiGeneratorService $aiService, YouTubeScraperService $ytService): void
    {
        foreach ($this->categories as $categoryName) {
            if ($this->taskId && Cache::get($this->taskId) === 'cancelled') {
                return;
            }

            $category = Category::firstOrCreate(['name' => trim($categoryName)]);

            $titles = $aiService->generateTitles($categoryName);

            if (!empty($titles)) {
                if ($this->taskId && Cache::get($this->taskId) === 'cancelled') {
                    return;
                }

                $playlistsData = $ytService->searchMultiplePlaylists($titles);

                if (!empty($playlistsData)) {
                    foreach ($playlistsData as $playlistData) {
                        Playlist::updateOrCreate(
                            ['playlist_id' => $playlistData['playlist_id']],
                            [
                                'title' => $playlistData['title'],
                                'description' => $playlistData['description'],
                                'thumbnail' => $playlistData['thumbnail'],
                                'channel_name' => $playlistData['channel_name'],
                                'category_id' => $category->id,
                                'lesson_count' => $playlistData['lesson_count'],
                                'total_duration' => $playlistData['total_duration'],
                                'views_count' => $playlistData['views_count'],
                            ]
                        );
                    }
                }
            }
        }

        \Illuminate\Support\Facades\Log::info("Successfully fetched and stored courses concurrently.");

        if ($this->taskId && Cache::get($this->taskId) !== 'cancelled') {
            Cache::put($this->taskId, 'completed', now()->addMinutes(30));
        }
    }

    public function failed(\Throwable $exception)
    {
        if ($this->taskId) {
            Cache::put($this->taskId, 'failed', now()->addMinutes(30));
        }
    }
}
