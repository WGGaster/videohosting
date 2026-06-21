<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $video->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <!-- Видеоплеер -->
                <video controls class="w-full rounded">
                    <source src="{{ $video->file_path }}" type="video/mp4">
                </video>

                <div class="mt-4 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold">{{ $video->title }}</h1>
                        <p class="text-gray-600">{{ $video->user->channel_name ?? $video->user->name }}</p>
                    </div>
                    
                    @if(Auth::id() === $video->user_id)
                        <div class="flex gap-2">
                            <a href="{{ route('videos.edit', $video) }}" 
                               class="bg-yellow-500 text-white px-4 py-2 rounded">Изменить</a>
                            <form action="{{ route('videos.destroy', $video) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="bg-red-500 text-white px-4 py-2 rounded">Удалить</button>
                            </form>
                        </div>
                    @endif
                </div>

                <p class="mt-2 text-gray-500">
                    {{ $video->views_count }} просмотров
                </p>

                <!-- React-компонент для WebSocket (добавим позже) -->
                <div id="video-stats"
                     data-video-stats
                     data-video-id="{{ $video->id }}"
                     data-video-owner="{{ $video->user_id }}">
                </div>

                <hr class="my-4">

                <!-- Комментарии -->
                <h3 class="text-xl font-bold mb-4">Комментарии</h3>
                @foreach($video->comments as $comment)
                    <div class="bg-gray-50 p-3 rounded mb-2">
                        <strong>{{ $comment->user->name }}</strong>
                        <p>{{ $comment->body }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>