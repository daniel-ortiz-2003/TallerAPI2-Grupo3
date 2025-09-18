<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $url = env('URL_BASE_API', "http://localhost:8000");
        $response = Http::acceptJson()->withToken(Session::get('token'))->get($url . '/post');
        
        if($response->successful())
        {
            $posts = $response->json();
            return view('post.index', compact('posts'));
        }
        else
        {
            abort($response->status());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $url = env('URL_BASE_API', "http://localhost:8000");
        $response = Http::acceptJson()->withToken(Session::get('token'))->post($url . '/post', [
            'title' => $request->title,
            'body' => $request->body,
            'tags' => $request->tags 
        ]);

        if($response->successful())
        {
            session()->flash('message', 'Post creado exitosamente');
            return redirect()->route('post.index');
        }
        elseif($response->status() == Response::HTTP_BAD_REQUEST)
        {
            $errors = $response->json()['errors'];
            return redirect()->route('post.create')->withInput()->withErrors($errors);
        }
        else
        {
            abort($response->status());
        }  
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $url = env('URL_BASE_API', "http://localhost:8000");
        $response = Http::acceptJson()->withToken(Session::get('token'))->get($url . '/post/' . $id);

        if($response->successful())
        {
            $post = $response->json();
            return view('post.show', compact('post'));
        }
        elseif($response->status() == Response::HTTP_NOT_FOUND)
        {
            abort(404, 'Post no encontrado');
        }
        else
        {
            abort($response->status());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $url = env('URL_BASE_API', "http://localhost:8000");
        $response = Http::acceptJson()->withToken(Session::get('token'))->get($url . '/post/' . $id);

        if($response->successful())
        {
            $post = $response->json();
            return view('post.edit', compact('post'));
        }
        elseif($response->status() == Response::HTTP_NOT_FOUND)
        {
            return redirect()->route('post.index')->with('error', 'Post no encontrado');
        }
        else
        {
            abort($response->status());
        }   
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $url = env('URL_BASE_API', "http://localhost:8000");
        $response = Http::acceptJson()->withToken(Session::get('token'))->put($url . '/post/' . $id, [
            'title' => $request->title,
            'body' => $request->body,
            'tags' => $request->tags
        ]);

        if($response->successful())
        {
            session()->flash('message', 'Post actualizado exitosamente');
            return redirect()->route('post.index');
        }
        elseif($response->status() == Response::HTTP_BAD_REQUEST)
        {
            $errors = $response->json()['errors'];
            return redirect()->route('post.edit', $id)->withInput()->withErrors($errors);
        }
        else
        {
            abort($response->status());
        }  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $url = env('URL_BASE_API', "http://localhost:8000");
        $response = Http::acceptJson()->withToken(Session::get('token'))->delete($url . '/post/' . $id);

        if($response->successful())
        {
            session()->flash('message', 'Post eliminado exitosamente');
            return redirect()->route('post.index');
        }
        elseif($response->status() == Response::HTTP_BAD_REQUEST)
        {
            $errors = $response->json()['errors'];
            return redirect()->route('post.index')->withInput()->withErrors($errors);
        }
        else
        {
            abort($response->status());
        }  
    }

    /**
     * Agregar o quitar like a un post
     */
    public function toggleLike(string $id)
    {
        $url = env('URL_BASE_API', "http://localhost:8000");
        $response = Http::acceptJson()->withToken(Session::get('token'))
                        ->post($url . '/post/' . $id . '/toggle-like');

        if($response->successful()) 
        {
            $data = $response->json();
            session()->flash('message', $data['message'] ?? 'Like actualizado exitosamente');
        }  
        else
        {
            session()->flash('error', 'Error actualizando el like');
        }   
        
        return redirect()->back();
    }

    /**
     * Agregar o quitar dislike a un post
     */
    public function toggleDislike(string $id)
    {
        $url = env('URL_BASE_API', "http://localhost:8000");
        $response = Http::acceptJson()->withToken(Session::get('token'))
                        ->post($url . '/post/' . $id . '/toggle-dislike');

        if($response->successful()) 
        {
            $data = $response->json();
            session()->flash('message', $data['message'] ?? 'Dislike actualizado exitosamente');
        }  
        else
        {
            session()->flash('error', 'Error actualizando el dislike');
        }   
        
        return redirect()->back();
    }

    /**
     * Incrementar contador de vistas
     */
    public function incrementViews(string $id)
    {
        $url = env('URL_BASE_API', "http://localhost:8000");
        $response = Http::acceptJson()->withToken(Session::get('token'))
                        ->post($url . '/post/' . $id . '/view');

        if($response->successful()) 
        {
            return response()->json(['success' => true]);
        }  
        else
        {
            return response()->json(['success' => false], 500);
        }   
    }
}