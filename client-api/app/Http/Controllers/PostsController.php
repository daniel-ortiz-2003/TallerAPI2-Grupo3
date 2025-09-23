<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;

class PostsController extends Controller
{
    /**
     * Mostrar listado de publicaciones
     */
    public function index()
    {
        $url = env('URL_BASE_API', "https://dummyjson.com");
        $response = Http::acceptJson()->get($url . '/posts');

        if ($response->successful()) {
            $posts = $response->json()['posts'] ?? [];
            return view('post.index', compact('posts'));
        } else {
            abort($response->status());
        }
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('post.create');
    }

    /**
     * Guardar una nueva publicación
     */
    public function store(Request $request)
{
    // Validar los datos del formulario
    $request->validate([
        'title' => 'required|string|max:255',
        'body'  => 'required|string',
        'tags'  => 'required|string'
    ]);

    $url = env('URL_BASE_API', "https://dummyjson.com");

    // Convertir tags en un array
    $tags = is_string($request->tags) ? explode(',', $request->tags) : (array) $request->tags;

    // Realizar la solicitud a la API
    $response = Http::acceptJson()->withHeaders([
        'Content-Type' => 'application/json'
    ])->post($url . '/posts/add', [
        'title'  => $request->title,
        'body'   => $request->body,
        'tags'   => $tags,
        'userId' => 1 // Ajusta según la documentación de la API
    ]);

    if ($response->successful()) {
        session()->flash('message', 'Post creado exitosamente');
        return redirect()->route('post.index');
    } else {
        // Mostrar el error para depuración
        dd($response->status(), $response->body());
        abort($response->status());
    }
}

    /**
     * Mostrar formulario de edición
     */
    public function edit(string $id)
    {
        $url = env('URL_BASE_API', "https://dummyjson.com");
        $response = Http::acceptJson()->get($url . '/posts/' . $id);

        if ($response->successful()) {
            $post = $response->json();
            return view('post.edit', compact('post'));
        } else {
            abort($response->status());
        }
    }

    /**
     * Actualizar publicación
     */
    public function update(Request $request, string $id)
    {
        $url = env('URL_BASE_API', "https://dummyjson.com");
        $response = Http::acceptJson()->put($url . '/posts/' . $id, [
            'title' => $request->title,
            'body'  => $request->body,
            'tags'  => $request->tags
        ]);

        if ($response->successful()) {
            session()->flash('message', 'Post actualizado exitosamente');
            return redirect()->route('post.index');
        } else {
            abort($response->status());
        }
    }

    /**
     * Eliminar publicación
     */
    public function destroy(string $id)
    {
        $url = env('URL_BASE_API', "https://dummyjson.com");
        $response = Http::delete($url . '/posts/' . $id);

        if ($response->successful()) {
            session()->flash('message', 'Post eliminado exitosamente');
            return redirect()->route('post.index');
        } else {
            abort($response->status());
        }
    }

    public function toggleLike($id)
    {
        // Aquí iría la lógica para dar o quitar like
        return redirect()->route('post.index')->with('success', '¡Like actualizado!');
    }

    public function toggleDislike($id)
    {
        // Aquí iría la lógica para dar o quitar dislike
        return redirect()->route('post.index')->with('success', '¡Dislike actualizado!');
    }
}
