<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Predis\Client as RedisClient;

class VideoController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $videos = Video::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('videos.index', compact('videos'));
    }

    public function create()
    {
        return view('videos.create');
    }

    // Сохранение видео
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'video' => 'required|file|mimes:mp4,webm,ogg|max:102400',
        ]);

        // Сохраняем файл
        $path = $request->file('video')->store('videos', 'public');

        $video = Video::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => '/storage/' . $path,
        ]);

        // Публикуем событие в Redis
        $redis = new RedisClient([
            'scheme' => 'tcp',
            'host' => env('REDIS_HOST', 'redis'),
            'port' => env('REDIS_PORT', 6379),
        ]);
        $redis->publish('video.created', json_encode([
            'event' => 'video.created',
            'video_id' => $video->id,
            'user_id' => Auth::id(),
            'title' => $video->title,
        ]));

        return redirect()->route('videos.show', $video)
            ->with('success', 'Видео загружено!');
    }

    // Просмотр одного видео
    public function show(Video $video)
    {
        $video->load('user', 'comments.user');
        $video->increment('views_count');

        // Публикуем обновление просмотров
        $redis = new RedisClient([
            'scheme' => 'tcp',
            'host' => env('REDIS_HOST', 'redis'),
            'port' => env('REDIS_PORT', 6379),
        ]);
        $redis->publish('video.updated', json_encode([
            'event' => 'video.updated',
            'video_id' => $video->id,
            'views_count' => $video->views_count,
        ]));

        return view('videos.show', compact('video'));
    }

    public function edit(Video $video)
    {
        $this->authorize('update', $video);
        return view('videos.edit', compact('video'));
    }

    public function update(Request $request, Video $video)
    {
        $this->authorize('update', $video);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
        ]);

        $video->update($request->only('title', 'description'));

        return redirect()->route('videos.show', $video)
            ->with('success', 'Обновлено!');
    }

    public function destroy(Video $video)
    {
        $this->authorize('delete', $video);
        $video->delete();

        return redirect()->route('videos.index')
            ->with('success', 'Видео удалено');
    }

    public function myVideos()
    {
        $videos = Video::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('videos.my', compact('videos'));
    }

}