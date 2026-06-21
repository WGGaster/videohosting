<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\Subscription;
use App\Models\User;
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
        $newVideos = Video::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(30)
            ->get()
            ->random(min(6, Video::count()));

     
        $oldVideos = Video::with('user')
            ->orderBy('created_at', 'asc')
            ->limit(30)
            ->get()
            ->random(min(2, Video::count()));

        $videos = $newVideos->merge($oldVideos)->shuffle();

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
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        // Сохраняем файл
        $path = $request->file('video')->store('videos', 'public');

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = '/storage/' . $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $video = Video::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => '/storage/' . $path,
            'thumbnail_path' => $thumbnailPath,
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

    public function channel(User $user)
    {
        $videos = Video::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('videos.channel', compact('videos', 'user'));
    }

    public function subscribe(User $user)
    {
        $subscriberId = Auth::id();
        
        // Нельзя подписаться на себя
        if ($subscriberId == $user->id) {
            return back()->with('error', 'Нельзя подписаться на себя');
        }
        
        // Проверяем, есть ли уже подписка
        $existing = Subscription::where('subscriber_id', $subscriberId)
            ->where('channel_id', $user->id)
            ->first();
        
        if ($existing) {
            $existing->delete();
            $message = 'Вы отписались';
        } else {
            Subscription::create([
                'subscriber_id' => $subscriberId,
                'channel_id' => $user->id,
            ]);
            $message = 'Вы подписались';
        }
        
        return back()->with('success', $message);
    }

}