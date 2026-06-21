<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Редактировать видео') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <form action="{{ route('videos.update', $video) }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700">Название</label>
                        <input type="text" name="title" value="{{ $video->title }}" 
                               class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Описание</label>
                        <textarea name="description" rows="4" 
                                  class="w-full border rounded px-3 py-2">{{ $video->description }}</textarea>
                    </div>

                    <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded">
                        Сохранить
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>