@extends('templates.base')

@section('title','Posts')
@section('header', 'Posts')

@section('content')
    <div class="row">
        <div class="col-lg-12 mb-4 d-grid gap-2 d-md-block">
            <a href="{{ route('post.create') }}" class="btn btn-primary">Crear</a>
        </div>
    </div>    
    
    @include('templates.messages')

    <div class="row">
        <div class="col-lg-12 mb-4">
            <table id="table_data" class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Contenido</th>
                        <th>Etiquetas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($posts as $post)
                        <tr>
                            <td>{{ $post['id'] }}</td>
                            <td>{{ $post['title'] }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($post['body'], 50, '...') }}</td>
                            <td>
                                @if(isset($post['tags']) && is_array($post['tags']))
                                    {{ implode(', ', $post['tags']) }}
                                @else
                                    {{ $post['tags'] ?? '' }}
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('post.edit', $post['id']) }}" class="btn btn-primary">Editar</a>
                                
                                <form action="{{ route('post.destroy', $post['id']) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar este post?')">
                                        Eliminar
                                    </button>
                                </form>

                                <form action="{{ route('post.toggleLike', $post['id']) }}" method="POST" style="display:inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success">👍 Like</button>
                                </form>

                                <form action="{{ route('post.toggleDislike', $post['id']) }}" method="POST" style="display:inline">
                                    @csrf
                                    <button type="submit" class="btn btn-warning">👎 Dislike</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/general.js') }}"></script>
@endsection
