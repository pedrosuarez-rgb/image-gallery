<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mis Álbumes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(count($albums) > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($albums as $album)
                                <div class="bg-white rounded-lg border shadow-md overflow-hidden">
                                    <div class="p-5">
                                        <h3 class="text-xl font-bold mb-2">{{ $album->name }}</h3>
                                        <p class="text-gray-700 mb-4">{{ $album->description }}</p>
                                        <a href="{{ route('photos.index', $album->id) }}" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300">
                                            Ver Fotos
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                            No tienes álbumes aún.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>