@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Edición de un Libro</h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Formulario de Edición</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="{{ url('/admin/libros/' . $libro->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Foto de Portada</label>
                                    <input type="file" class="form-control"
                                        value="{{ old('fotoportada', $libro->fotoportada ?? '') }}" name="fotoportada"
                                        onchange="mostrarImagen(event)" accept="image/*">
                                    <br>
                                    <center>
                                        <img id="preview" src="{{ url($libro->fotoportada ?? ' ') }}"
                                            style="max-width: 200px;max-height: 150px; margin-top: 10px;">
                                    </center>
                                    @error('fotoportada')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                                <script>
                                    const mostrarImagen = e =>
                                        document.getElementById('preview').src = URL.createObjectURL(e.target.files[0]);
                                </script>
                            </div>
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Titulo</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-university"></i></span>
                                                </div>
                                                <input type="text" class="form-control"
                                                    value="{{ old('titulo', $libro->titulo ?? '') }}" name="titulo"
                                                    placeholder="Escriba aqui..." required>
                                            </div>
                                            @error('titulo')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Genero literario</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i
                                                            class="fas fa-money-bill-wave"></i></span>
                                                </div>
                                                <select name="genero_literario" class="form-control" required>
                                                    <option value="">Seleccione una opción</option>
                                                    <option value="Fantasia" {{ old('genero_literario', $libro->genero_literario ?? '') == 'Fantasia' ? 'selected' : '' }}>Fantasia</option>
                                                    <option value="Ciencia Ficción" {{ old('genero_literario', $libro->genero_literario ?? '') == 'Ciencia Ficción' ? 'selected' : '' }}>Ciencia Ficción</option>
                                                    <option value="Misterio" {{ old('genero_literario', $libro->genero_literario ?? '') == 'Misterio' ? 'selected' : '' }}>Misterio</option>
                                                    <option value="Romance" {{ old('genero_literario', $libro->genero_literario ?? '') == 'Romance' ? 'selected' : '' }}>Romance</option>
                                                    <option value="Terror" {{ old('genero_literario', $libro->genero_literario ?? '') == 'Terror' ? 'selected' : '' }}>Terror</option>
                                                </select>
                                            </div>
                                            @error('genero_literario')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Autor</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                </div>
                                                <input type="text" class="form-control"
                                                    value="{{ old('autor', $libro->autor ?? '') }}"
                                                    name="autor" placeholder="Escriba aqui..." required>
                                            </div>
                                            @error('autor')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Editorial</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-globe"></i></span>
                                                </div>
                                                <input type="text" class="form-control"
                                                    value="{{ old('editorial', $libro->editorial ?? '') }}" name="editorial"
                                                    placeholder="Escriba aqui...">
                                            </div>
                                            @error('editorial')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('/admin/libros') }}" class="btn btn-default"><i
                                            class="fas fa-arrow-left"></i> Cancelar</a>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i>
                                        Actualizar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>


@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script>
        console.log("Hi, I'm using the Laravel-AdminLTE package!");
    </script>
@stop
