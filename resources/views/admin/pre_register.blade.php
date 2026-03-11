@extends('layouts.app')

@push('styles')
    <style>
        .pre-register-card .table-responsive {
            overflow-x: auto;
        }

        .pre-register-card .table {
            min-width: 700px;
        }

        .pre-register-card .btn-action {
            width: 100%;
            margin-bottom: .35rem;
        }

        .pre-register-card .register-name,
        .pre-register-card .register-email {
            word-break: break-word;
        }

        @media (min-width: 768px) {
            .pre-register-card .btn-action {
                width: auto;
                margin-bottom: 0;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid px-2 px-md-3">
        <div class="card pre-register-card">
            <div class="card-header text-center">
                <b>{{ __("Creativos pre-registrados") }}</b>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead>
                            <tr>
                                <th scope="col">{{ __('Nombre') }}</th>
                                <th scope="col">{{ __("Correo") }}</th>
                                <th scope="col">{{ __('Fecha de registro') }}</th>
                                <th scope="col" class="text-center">{{ __("Eliminar") }}</th>
                                <th scope="col" class="text-center">{{ __("Información") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($registers as $register)
                                <tr>
                                    <td class="register-name">
                                        {{ $register->name }} {{ $register->lastName }}
                                    </td>
                                    <td class="register-email">
                                        {{ $register->email }}
                                    </td>
                                    <td>
                                        {{ $register->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.delete_student', $register->id) }}" method="POST">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-danger btn-action" type="submit">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-center">
                                        <button
                                            class="btn btn-primary btn-action"
                                            onclick="mostrar(
                                                '{{ $register->name }}',
                                                '{{ $register->lastName }}',
                                                '{{ $register->carrera }}',
                                                '{{ $register->email }}',
                                                '{{ $register->domicilio }}',
                                                '{{ $register->telefono }}',
                                                '{{ $register->created_at->format('d/m/Y') }}'
                                            )"
                                        >
                                            <i class="fa fa-exclamation-circle"></i> {{ __("Información") }}
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="alert alert-dark text-center mb-0" role="alert">
                                            <i class="fa fa-exclamation"></i> {{ __("No hay creativos registrados") }}
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="row justify-content-center mt-3">
                    {{ $registers->links() }}
                </div>
            </div>
        </div>
    </div>

    @include('partials.students.information')
@endsection

@push('scripts')
    <script>
        function mostrar(nombre, apellidos, carrera, email, domicilio, telefono, fecha) {
            $('#fecha').html(fecha);
            $('#nombre').html(nombre + " " + apellidos);
            $('#carrera').html(carrera);
            $('#email').html(email);
            $('#domicilio').html(domicilio);
            $('#telefono').html(telefono);

            let $form = $("<form id='formstudent'></form>");
            $form.append(`<input type="hidden" name="nameu" value="${nombre}" />`);
            $form.append(`<input type="hidden" name="lastName" value="${apellidos}" />`);
            $form.append(`<input type="hidden" name="carrera" value="${carrera}" />`);
            $form.append(`<input type="hidden" name="email" value="${email}" />`);
            $form.append(`<input type="hidden" name="domicilio" value="${domicilio}" />`);
            $form.append(`<input type="hidden" name="telefono" value="${telefono}" />`);

            $('#modal-inf').find('#modal-form').html($form);
            $('#modal-inf').find('#respuesta').html('');
            $('#modal-inf').find('#btn-aprobar').show();
            $('#modal-inf').find('#btn-eliminar').show();
            $('#modal-inf').modal('show');
        }

        jQuery(document).ready(function () {
            jQuery(document).on("click", "#btn-aprobar", function (e) {
                jQuery.ajax({
                    url: '{{ route('admin.approve_student') }}',
                    type: 'POST',
                    headers: {
                        'x-csrf-token': $("meta[name=csrf-token]").attr('content')
                    },
                    data: {
                        info: $("#formstudent").serialize()
                    },
                    success: (res) => {
                        if (res.res) {
                            $('#modal-inf').find('#btn-aprobar').hide();
                            $('#modal-inf').find('#btn-eliminar').hide();
                            $('#modal-inf').find('#respuesta').html(
                                '<div class="alert alert-success"><i class="fa fa-check"></i> {{ __("Aprobado correctamente") }}</div>'
                            );
                        } else {
                            let msg = '{{ __("Los datos no pudieron guardarse") }}';

                            if (res.error) {
                                msg = res.error;
                            }

                            $('#modal-inf').find('#respuesta').html(
                                `<div class="alert alert-danger"><i class="fa fa-close"></i> ${msg}</div>`
                            );
                        }
                    },
                    error: (xhr) => {
                        let msg = '{{ __("Ocurrió un error al procesar la solicitud") }}';

                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            msg = xhr.responseJSON.error;
                        }

                        $('#modal-inf').find('#respuesta').html(
                            `<div class="alert alert-danger"><i class="fa fa-close"></i> ${msg}</div>`
                        );
                    }
                });
            });
        });
    </script>
@endpush