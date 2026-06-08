<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Mis Álbumes') }}
            </h2>
            <a href="{{ route('albums.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Crear Nuevo Álbum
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(count($albums) > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($albums as $album)
                                <div class="bg-white rounded-lg border shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                                    <div class="p-5">
                                        <h3 class="text-xl font-bold mb-2">{{ $album->name }}</h3>
                                        <p class="text-gray-700 mb-4">{{ $album->description ?: 'Sin descripción' }}</p>
                                        <p class="text-sm text-gray-500 mb-4">
                                            {{ $album->photos->count() }} {{ $album->photos->count() == 1 ? 'foto' : 'fotos' }}
                                        </p>
                                        <div class="flex justify-between items-center">
                                            <a href="{{ route('photos.index', $album->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                                                Ver Fotos
                                            </a>
                                            <div class="space-x-2">
                                                <a href="{{ route('albums.edit', $album->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-3 rounded text-sm">
                                                    Editar
                                                </a>
                                                <form action="{{ route('albums.destroy', $album->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de eliminar este álbum?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-3 rounded text-sm">
                                                        Eliminar
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded text-center">
                            <p class="mb-4">No tienes álbumes aún.</p>
                            <a href="{{ route('albums.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Crear mi primer álbum
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>