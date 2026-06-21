<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $user->channel_name ?? $user->name }}
        </h2>
    </x-slot>
    @if(Auth::id() !== $user->id)
        <div class="mb-4">
            <form action="{{ route('subscribe', $user) }}" method="POST">
                @csrf
                <button class="bg-red-500 text-white px-4 py-2 rounded">
                    Подписаться
                </button>
            </form>
        </div>
    @endif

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
                            {{ $video->user->name }} • {{ $video->views_count }} просмотров
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $videos->links() }}
            </div>
        </div>
    </div>
</x-app-layout>