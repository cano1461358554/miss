@extends('layouts.app')

@section('template_title')
    {{ $barra->name ?? __('Show') . " " . __('Barra') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Barra</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('barras.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Producto Id:</strong>
                                    {{ $barra->producto_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Codigo Barras:</strong>
                                    {{ $barra->codigo_barras }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
