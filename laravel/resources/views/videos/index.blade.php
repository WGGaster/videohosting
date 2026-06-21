<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Видео') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($videos as $video)
                    <div class="bg-white rounded-lg shadow p-4">
                        <a href="{{ route('videos.show', $video) }}">
                            <video class="w-full h-48 object-cover rounded" muted>
                                <source src="{{ $video->file_path }}" type="video/mp4">
                            </video>
                            <h3 class="font-bold mt-2">{{ $video->title }}</h3>
                        </a>
                        <p class="text-sm text-gray-500">
                            <a href="{{ route('channel', $video->user) }}" class="text-blue-500 hover:underline">
                                {{ $video->user->channel_name ?? $video->user->name }}
                            </a> • {{ $video->views_count }} просмотров
                        </p>
                    </div>
                @endforeach
            </div>

            @if(method_exists($videos, 'links'))
                <div class="mt-4">
                    {{ $videos->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>