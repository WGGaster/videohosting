<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Загрузить видео') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <form action="{{ route('videos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700">Название</label>
                        <input type="text" name="title" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Описание</label>
                        <textarea name="description" rows="4" class="w-full border rounded px-3 py-2"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Превью (картинка)</label>
                        <input type="file" name="thumbnail" accept="image/*" class="w-full">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Видеофайл</label>
                        <input type="file" name="video" accept="video/*" class="w-full" required>
                    </div>

                    <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded">
                        Загрузить
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>