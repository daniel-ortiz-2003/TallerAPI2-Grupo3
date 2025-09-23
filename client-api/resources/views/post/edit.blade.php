@extends('templates.base')

@section('title','Editar Post')
@section('header', 'Editar Post')

@section('content')
    @include('templates.messages')
    <div class="row">
         <div class="col-lg-12 mb-4">
            <form action="{{ route('post.update', $post['id']) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row form-group">
                    <div class="col-lg-6 mb-4">
                        <label for="title">Título</label>
                        <input type="text" class="form-control" name="title" id="title" required 
                               value="{{ old('title', $post['title']) }}">
                    </div>
                    <div class="col-lg-12 mb-4">
                        <label for="body">Contenido</label>
                        <textarea class="form-control" name="body" id="body" rows="5" required>{{ old('body', $post['body']) }}</textarea>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <label for="tags">Etiquetas</label>
                        <input type="text" class="form-control" name="tags" id="tags" 
                               value="{{ old('tags', is_array($post['tags']) ? implode(',', $post['tags']) : $post['tags']) }}">
                        <small class="form-text text-muted">Separa las etiquetas con comas</small>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <button type="submit" class="btn btn-primary btn-block">Guardar</button>
                    </div>
                    <div class="col-lg-6">
                        <a href="{{ route('post.index') }}" class="btn btn-secondary btn-block">Cancelar</a>
                    </div>
                </div>
            </form>
         </div>
    </div>
@endsection
