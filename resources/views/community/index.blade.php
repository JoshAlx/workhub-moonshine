@extends('layout')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Comunidad WorkHub</h2>
    <p class="text-gray-600">Entérate de lo último y conecta con otros.</p>
    
    <div class="mt-4 flex gap-4">
        <a href="{{ route('posts.create') }}" class="text-sm bg-gray-200 px-3 py-1 rounded hover:bg-gray-300">Publicar Noticia (Admin)</a>
        <a href="{{ route('events.create') }}" class="text-sm bg-gray-200 px-3 py-1 rounded hover:bg-gray-300">Crear Evento (Admin)</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <div class="lg:col-span-2 space-y-6">
        <h3 class="text-xl font-bold border-b pb-2">Tablón de Anuncios</h3>
        
        @forelse($posts as $post)
            <div class="bg-white p-6 rounded shadow border-l-4 {{ $post->is_pinned ? 'border-blue-500' : 'border-gray-300' }}">
                <div class="flex justify-between items-start">
                    <h4 class="text-xl font-bold text-gray-800">{{ $post->title }}</h4>
                    @if($post->is_pinned)
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">FIJADO</span>
                    @endif
                </div>
                <p class="text-sm text-gray-500 mb-4">
                    Por {{ $post->author->name }} • {{ $post->created_at->diffForHumans() }}
                </p>
                <div class="prose text-gray-700">
                    {{ $post->content }}
                </div>
            </div>
        @empty
            <p class="text-gray-500 italic">No hay noticias recientes.</p>
        @endforelse
    </div>

    <div class="space-y-6">
        <h3 class="text-xl font-bold border-b pb-2">Próximos Eventos</h3>

        @forelse($events as $event)
            <div class="bg-white rounded shadow overflow-hidden">
                <div class="bg-indigo-600 text-white p-2 text-center">
                    <span class="block text-2xl font-bold">{{ $event->start_time->format('d') }}</span>
                    <span class="block text-xs uppercase">{{ $event->start_time->format('M') }}</span>
                </div>
                <div class="p-4">
                    <h4 class="font-bold text-lg leading-tight mb-2">{{ $event->title }}</h4>
                    <p class="text-sm text-gray-600 mb-2">
                        <i class="far fa-clock"></i> {{ $event->start_time->format('H:i') }} - {{ $event->end_time->format('H:i') }}
                    </p>
                    @if($event->location)
                    <p class="text-sm text-gray-600 mb-2">
                        <i class="fas fa-map-marker-alt"></i> {{ $event->location }}
                    </p>
                    @endif
                    
                    <p class="text-gray-700 text-sm mb-4">{{ Str::limit($event->description, 80) }}</p>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500">
                            {{ $event->attendees_count }} asistiendo
                            @if($event->capacity) / {{ $event->capacity }} cupos @endif
                        </span>
                        
                        <form action="{{ route('events.rsvp', $event) }}" method="POST">
                            @csrf
                            @php 
                                $firstMember = \App\Models\User::where('role','member')->first();
                                $isAttending = $firstMember ? $event->attendees->contains($firstMember->id) : false;
                            @endphp

                            @if($isAttending)
                                <button class="bg-red-100 text-red-600 text-xs px-3 py-1 rounded hover:bg-red-200">Cancelar</button>
                            @else
                                <button class="bg-indigo-600 text-white text-xs px-3 py-1 rounded hover:bg-indigo-700">Asistir</button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-gray-50 p-4 rounded text-center text-gray-500 text-sm">
                No hay eventos programados.
            </div>
        @endforelse
    </div>
</div>
@endsection