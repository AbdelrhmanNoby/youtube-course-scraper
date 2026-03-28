<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Playlist;
use App\Jobs\FetchCoursesJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ScraperController extends Controller
{
    public function index()
    {
        $playlists = Playlist::with('category')->latest()->paginate(12);
        $categories = Category::withCount('playlists')->get();

        return view('index', compact('playlists', 'categories'));
    }

    public function fetch(Request $request)
    {
        $request->validate([
            'categories' => 'required|string',
        ]);

        $lines = explode("\n", $request->input('categories'));
        $categoriesArray = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if (!empty($trimmed)) {
                $categoriesArray[] = $trimmed;
            }
        }

        if (empty($categoriesArray)) {
            return response()->json(['status' => 'error', 'message' => 'No valid categories provided.'], 400);
        }

        $taskId = uniqid('scrape_');
        Cache::put($taskId, 'processing', now()->addMinutes(30));

        FetchCoursesJob::dispatch($categoriesArray, $taskId);

        return response()->json(['status' => 'success', 'message' => 'Background job started.', 'task_id' => $taskId]);
    }

    public function checkTask($taskId)
    {
        $status = Cache::get($taskId, 'processing');
        return response()->json(['status' => $status]);
    }

    public function cancelTask(Request $request)
    {
        $taskId = $request->input('task_id');
        if ($taskId) {
            Cache::put($taskId, 'cancelled', now()->addMinutes(30));
        }
        return response()->json(['status' => 'cancelled']);
    }
}

