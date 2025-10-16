<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="producto_id" class="form-label">{{ __('Producto Id') }}</label>
            <input type="text" name="producto_id" class="form-control @error('producto_id') is-invalid @enderror" value="{{ old('producto_id', $movimientoinventario?->producto_id) }}" id="producto_id" placeholder="Producto Id">
            {!! $errors->first('producto_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="cantidad_cambio" class="form-label">{{ __('Cantidad Cambio') }}</label>
            <input type="text" name="cantidad_cambio" class="form-control @error('cantidad_cambio') is-invalid @enderror" value="{{ old('cantidad_cambio', $movimientoinventario?->cantidad_cambio) }}" id="cantidad_cambio" placeholder="Cantidad Cambio">
            {!! $errors->first('cantidad_cambio', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="fecha_movimiento" class="form-label">{{ __('Fecha Movimiento') }}</label>
            <input type="text" name="fecha_movimiento" class="form-control @error('fecha_movimiento') is-invalid @enderror" value="{{ old('fecha_movimiento', $movimientoinventario?->fecha_movimiento) }}" id="fecha_movimiento" placeholder="Fecha Movimiento">
            {!! $errors->first('fecha_movimiento', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="tipomovimiento_id" class="form-label">{{ __('Tipomovimiento Id') }}</label>
            <input type="text" name="tipomovimiento_id" class="form-control @error('tipomovimiento_id') is-invalid @enderror" value="{{ old('tipomovimiento_id', $movimientoinventario?->tipomovimiento_id) }}" id="tipomovimiento_id" placeholder="Tipomovimiento Id">
            {!! $errors->first('tipomovimiento_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="venta_id" class="form-label">{{ __('Venta Id') }}</label>
            <input type="text" name="venta_id" class="form-control @error('venta_id') is-invalid @enderror" value="{{ old('venta_id', $movimientoinventario?->venta_id) }}" id="venta_id" placeholder="Venta Id">
            {!! $errors->first('venta_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="descripcion" class="form-label">{{ __('Descripcion') }}</label>
            <input type="text" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" value="{{ old('descripcion', $movimientoinventario?->descripcion) }}" id="descripcion" placeholder="Descripcion">
            {!! $errors->first('descripcion', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>