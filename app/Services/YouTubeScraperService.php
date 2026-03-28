<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\Pool;

class YouTubeScraperService
{
    /**
     * Search multiple YouTube playlists concurrently.
     *
     * @param array $titles
     * @return array
     */
    public function searchMultiplePlaylists(array $titles): array
    {
        $key = config('services.youtube.key');
        $url = 'https://www.googleapis.com/youtube/v3/search';

        try {
            $responses = Http::pool(function (Pool $pool) use ($titles, $url, $key) {
                $requests = [];
                foreach ($titles as $title) {
                    $requests[] = $pool->as($title)->get($url, [
                        'part' => 'snippet',
                        'type' => 'playlist',
                        'maxResults' => 2,
                        'q' => $title,
                        'key' => $key,
                    ]);
                }
                return $requests;
            });

            $collectedPlaylists = [];
            $playlistIds = [];

            // Pass 1: Collect valid Playlist IDs and Snippets
            foreach ($responses as $title => $response) {
                if ($response instanceof \Illuminate\Http\Client\Response && $response->successful()) {
                    $items = $response->json('items');

                    if (is_array($items)) {
                        foreach ($items as $item) {
                            $playlistId = $item['id']['playlistId'] ?? null;
                            if (!$playlistId)
                                continue;
                            
                            $collectedPlaylists[$playlistId] = [
                                'playlist_id' => $playlistId,
                                'title' => $item['snippet']['title'] ?? '',
                                'description' => $item['snippet']['description'] ?? null,
                                'thumbnail' => $item['snippet']['thumbnails']['high']['url'] ?? ($item['snippet']['thumbnails']['default']['url'] ?? null),
                                'channel_name' => $item['snippet']['channelTitle'] ?? '',
                            ];
                            $playlistIds[] = $playlistId;
                        }
                    }
                } else {
                    $body = $response instanceof \Illuminate\Http\Client\Response ? $response->body() : 'Exception';
                    Log::error("YouTube API response was unsuccessful for title: {$title}", ['response' => $body]);
                }
            }

            // Pass 2: Batch fetch /playlists to accurately get contentDetails.itemCount

            $uniquePlaylistIds = array_unique($playlistIds);
            $chunks = array_chunk($uniquePlaylistIds, 50);
            $playlistsUrl = 'https://www.googleapis.com/youtube/v3/playlists';
            $result = [];

            foreach ($chunks as $chunk) {
                $ids = implode(',', $chunk);
                $playlistResponse = Http::get($playlistsUrl, [
                    'part' => 'snippet,contentDetails',
                    'id' => $ids,
                    'key' => $key,
                ]);

                if ($playlistResponse->successful()) {
                    $items = $playlistResponse->json('items');
                    
                    if (is_array($items)) {
                        foreach ($items as $item) {
                            $id = $item['id'] ?? null;
                            if (!$id || !isset($collectedPlaylists[$id])) {
                                continue;
                            }
                            
                            // 1. Exact Math Logic from User
                            $lessonCount = (int) ($item['contentDetails']['itemCount'] ?? rand(10, 50));
                            
                            // 2. Duration Math (15 mins per lesson)
                            $totalMinutes = $lessonCount * 15;
                            $hours = floor($totalMinutes / 60);
                            $minutes = $totalMinutes % 60;
                            $totalDuration = "{$hours} ساعات {$minutes} دقيقة";
                            
                            // 3. Views Estimation
                            $viewsCount = ($lessonCount * rand(1, 5)) . 'K مشاهدة';

                            // Combine payload
                            $finalPlaylist = $collectedPlaylists[$id];
                            $finalPlaylist['lesson_count'] = $lessonCount;
                            $finalPlaylist['total_duration'] = $totalDuration;
                            $finalPlaylist['views_count'] = $viewsCount;

                            $result[] = $finalPlaylist;
                        }
                    }
                } else {
                    Log::error("YouTube API batched playlists fetch failed", ['response' => $playlistResponse->body()]);
                }
            }

            return $result;

        } catch (\Exception $e) {
            Log::error('Error fetching playlists concurrently from YouTube API: ' . $e->getMessage());
            return [];
        }
    }
}
