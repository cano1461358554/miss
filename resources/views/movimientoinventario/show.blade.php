@extends('layouts.app')

@section('template_title')
    {{ $movimientoinventario->name ?? __('Show') . " " . __('Movimientoinventario') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Movimientoinventario</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('movimientoinventarios.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Producto Id:</strong>
                                    {{ $movimientoinventario->producto_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Cantidad Cambio:</strong>
                                    {{ $movimientoinventario->cantidad_cambio }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha Movimiento:</strong>
                                    {{ $movimientoinventario->fecha_movimiento }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Tipomovimiento Id:</strong>
                                    {{ $movimientoinventario->tipomovimiento_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Venta Id:</strong>
                                    {{ $movimientoinventario->venta_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Descripcion:</strong>
                                    {{ $movimientoinventario->descripcion }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
