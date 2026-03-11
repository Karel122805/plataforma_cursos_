@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
    <style>
        .admin-actions {
            margin-bottom: 1rem;
        }

        .admin-actions .btn {
            width: 100%;
            margin-bottom: .5rem;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        #courses-table {
            width: 100% !important;
        }

        @media (min-width: 768px) {
            .admin-actions .btn {
                width: auto;
                margin-bottom: 0;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid px-2 px-md-3">
        <div class="row admin-actions align-items-center">
            <div class="col-12 col-md-10 mb-2 mb-md-0 text-md-right">
                @if($resultado1)
                    <a href="{{ route('admin.mantenimiento', 2) }}" class="btn btn-info">
                        <i class="fa fa-cogs"></i> {{ __("Dar mantenimiento") }}
                    </a>
                @endif

                @if($resultado2)
                    <div class="w-100 mt-2"></div>
                    <div class="alert alert-warning text-center mb-0">
                        <i class="fa fa-exclamation-circle"></i> {{ __("Cursos en mantenimiento") }}
                    </div>
                @endif
            </div>

            <div class="col-12 col-md-2 text-md-right">
                <a href="{{ route('courses.create') }}" class="btn btn-success">
                    <i class="fa fa-plus-circle"></i> {{ __("Nuevo curso") }}
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-2 p-md-3">
                <div class="table-responsive">
                    <table
                        class="table table-bordered table-hover"
                        cellspacing="0"
                        id="courses-table"
                    >
                        <thead>
                            <tr>
                                <th>{{ __("ID") }}</th>
                                <th>{{ __("Nombre") }}</th>
                                <th>{{ __("Prioridad") }}</th>
                                <th>{{ __("Detalles") }}</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script>
        let dt1;

        jQuery(document).ready(function () {
            dt1 = jQuery("#courses-table").DataTable({
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50, 75, 100],
                processing: true,
                serverSide: true,
                autoWidth: false,
                scrollX: true,
                ajax: '{{ route('admin.courses') }}',
                language: {
                    "sProcessing":     "Procesando...",
                    "sLengthMenu":     "Mostrar _MENU_ registros",
                    "sZeroRecords":    "No se encontraron resultados",
                    "sEmptyTable":     "Ningún dato disponible",
                    "sInfo":           "Registro _START_ de _END_",
                    "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                    "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                    "sInfoPostFix":    "",
                    "sSearch":         "Buscar:",
                    "sUrl":            "",
                    "sInfoThousands":  ",",
                    "sLoadingRecords": "Cargando...",
                    "oPaginate": {
                        "sFirst":    "Primero",
                        "sLast":     "Último",
                        "sNext":     "Siguiente",
                        "sPrevious": "Anterior"
                    }
                },
                columns: [
                    { data: 'id', visible: true },
                    { data: 'nombre' },
                    { data: 'prioridad' },
                    { data: 'information', orderable: false, searchable: false }
                ]
            });
        });
    </script>
@endpush