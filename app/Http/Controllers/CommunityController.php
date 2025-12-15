<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function index()
    {
        // Noticias: Fijadas primero, luego las nuevas
        $posts = Post::with('author')
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at')
            ->get();

        // Eventos Futuros
        $events = Event::where('start_time', '>=', now())
            ->orderBy('start_time')
            ->withCount('attendees') // Para ver cuántos van
            ->get();

        return view('community.index', compact('posts', 'events'));
    }

    // --- Gestión de Noticias (Admin) ---
    public function createPost()
    {
        return view('community.posts.create');
    }

    public function storePost(Request $request)
    {
        $request->validate(['title' => 'required', 'content' => 'required']);

        // Simulamos que el usuario 1 (SuperAdmin) escribe si no hay auth real aún
        // En producción: auth()->id()
        $authorId = User::where('role', 'super_admin')->first()->id ?? User::first()->id;

        Post::create([
            'user_id' => $authorId,
            'title' => $request->title,
            'content' => $request->content,
            'is_pinned' => $request->has('is_pinned')
        ]);

        return redirect()->route('community.index')->with('success', 'Noticia publicada.');
    }

    // --- Gestión de Eventos (Admin) ---
    public function createEvent()
    {
        return view('community.events.create');
    }

    public function storeEvent(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        Event::create($request->all());

        return redirect()->route('community.index')->with('success', 'Evento creado.');
    }

    // --- RSVP (Miembros) ---
    public function rsvp(Event $event, Request $request)
    {
        // Simulamos usuario miembro para probar (ej: usuario ID 2)
        // En producción: $user = auth()->user();
        $user = User::where('role', 'member')->first(); 
        
        if (!$user) return back()->with('error', 'No hay miembros creados para probar.');

        if (!$event->hasSpotsLeft()) {
            return back()->with('error', 'El evento ya está lleno.');
        }

        // Toggle: Si ya está inscrito, lo saca. Si no, lo inscribe.
        $attached = $event->attendees()->toggle($user->id);

        $msg = count($attached['attached']) > 0 ? '¡Te has inscrito al evento!' : 'Has cancelado tu registro.';
        
        return back()->with('success', $msg);
    }
}