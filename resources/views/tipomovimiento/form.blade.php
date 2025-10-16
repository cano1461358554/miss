<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="nombre_movimiento" class="form-label">{{ __('Nombre Movimiento') }}</label>
            <input type="text" name="nombre_movimiento" class="form-control @error('nombre_movimiento') is-invalid @enderror" value="{{ old('nombre_movimiento', $tipomovimiento?->nombre_movimiento) }}" id="nombre_movimiento" placeholder="Nombre Movimiento">
            {!! $errors->first('nombre_movimiento', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>