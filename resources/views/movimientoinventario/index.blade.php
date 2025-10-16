@extends('layouts.app')

@section('template_title')
    Movimientoinventarios
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Movimientoinventarios') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('movimientoinventarios.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
                                  {{ __('Create New') }}
                                </a>
                              </div>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success m-4">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body bg-white">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                    <tr>
                                        <th>No</th>
                                        
									<th >Producto Id</th>
									<th >Cantidad Cambio</th>
									<th >Fecha Movimiento</th>
									<th >Tipomovimiento Id</th>
									<th >Venta Id</th>
									<th >Descripcion</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($movimientoinventarios as $movimientoinventario)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $movimientoinventario->producto_id }}</td>
										<td >{{ $movimientoinventario->cantidad_cambio }}</td>
										<td >{{ $movimientoinventario->fecha_movimiento }}</td>
										<td >{{ $movimientoinventario->tipomovimiento_id }}</td>
										<td >{{ $movimientoinventario->venta_id }}</td>
										<td >{{ $movimientoinventario->descripcion }}</td>

                                            <td>
                                                <form action="{{ route('movimientoinventarios.destroy', $movimientoinventario->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('movimientoinventarios.show', $movimientoinventario->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('movimientoinventarios.edit', $movimientoinventario->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="event.preventDefault(); confirm('Are you sure to delete?') ? this.closest('form').submit() : false;"><i class="fa fa-fw fa-trash"></i> {{ __('Delete') }}</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $movimientoinventarios->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
