<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Fotos de ') . $album->name }}
            </h2>
            <a href="{{ route('photos.create', $album->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Subir Foto
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('albums.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    ← Volver a Álbumes
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(count($photos) > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($photos as $photo)
                                <div class="bg-white rounded-lg border shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                                    <img src="{{ asset($photo->path) }}" class="w-full h-48 object-cover" alt="{{ $photo->title }}">
                                    <div class="p-5">
                                        <p class="text-gray-700 font-medium mb-2">{{ $photo->title }}</p>
                                        <p class="text-xs text-gray-500 mb-3">Subida: {{ $photo->created_at->format('d/m/Y H:i') }}</p>
                                        <div class="flex justify-end space-x-2">
                                            <a href="{{ route('photos.edit', [$album->id, $photo->id]) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded text-sm">
                                                Editar
                                            </a>
                                            <form action="{{ route('photos.destroy', [$album->id, $photo->id]) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de eliminar esta foto?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-sm">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded text-center">
                            <p class="mb-4">Este álbum no tiene fotos.</p>
                            <a href="{{ route('photos.create', $album->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Subir mi primera foto
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>