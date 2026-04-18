@extends('adminlte::page')

@section('content_header')
    <h1><b>Listado de Libros</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Libros registrados</h3>

                    <div class="card-tools">
                        <a href="{{ url('/admin/libros/create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Crear nuevo libro
                        </a>
                    </div>
                    <!-- /.card-tools -->
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <table id="example" class="table table-bordered table-striped table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Nro</th>
                                <th>Titulo</th>
                                <th>Genero Literario</th>
                                <th>Autor</th>
                                <th>Editorial</th>
                                <th>Foto de Portada</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($libros as $libro)
                                <tr>
                                    <td style="text-align: center">{{ $loop->iteration }}</td>
                                    <td>{{ $libro->titulo }}</td>
                                    <td>{{ $libro->genero_literario }}</td>
                                    <td>{{ $libro->autor }}</td>
                                    <td>{{ $libro->editorial }}</td>
                                    <td>
                                        @if ($libro->fotoportada)
                                            <img src="{{ url($libro->fotoportada ?? ' ') }}" alt="Foto de Portada" style="max-width: 100px; max-height: 50px;">
                                        @else
                                            <p>No disponible</p>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ url('/admin/libros/' . $libro->id . '/edit') }}"
                                                class="btn btn-success btn-sm"><i class="fas fa-pencil-alt"></i>Editar</a>
                                            <form action="{{ url('/admin/libros/' . $libro->id) }}" method="post"
                                                id="miFormulario{{ $libro->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="preguntar{{ $libro->id }}(event)">
                                                    <i class="fas fa-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                        <script>
                                            function preguntar{{ $libro->id }}(event) {
                                                event.preventDefault();

                                                Swal.fire({
                                                    title: '¿Desea eliminar este registro?',
                                                    text: '',
                                                    icon: 'question',
                                                    showDenyButton: true,
                                                    confirmButtonText: 'Eliminar',
                                                    confirmButtonColor: '#a5161d',
                                                    denyButtonColor: '#270a0a',
                                                    denyButtonText: 'Cancelar',
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        // JavaScript puro para enviar el formulario
                                                        document.getElementById('miFormulario{{ $libro->id }}').submit();
                                                    }
                                                });
                                            }
                                        </script>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
            </div>
        </div>
    </div>


@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')

@stop
