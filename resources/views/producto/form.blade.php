<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="descripcion" class="form-label">{{ __('Descripcion') }}</label>
            <input type="text" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" value="{{ old('descripcion', $producto?->descripcion) }}" id="descripcion" placeholder="Descripcion">
            {!! $errors->first('descripcion', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="precio_compra" class="form-label">{{ __('Precio Compra') }}</label>
            <input type="text" name="precio_compra" class="form-control @error('precio_compra') is-invalid @enderror" value="{{ old('precio_compra', $producto?->precio_compra) }}" id="precio_compra" placeholder="Precio Compra">
            {!! $errors->first('precio_compra', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="margen" class="form-label">{{ __('Margen') }}</label>
            <input type="text" name="margen" class="form-control @error('margen') is-invalid @enderror" value="{{ old('margen', $producto?->margen) }}" id="margen" placeholder="Margen">
            {!! $errors->first('margen', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="empresa_id" class="form-label">{{ __('Empresa Id') }}</label>
            <input type="text" name="empresa_id" class="form-control @error('empresa_id') is-invalid @enderror" value="{{ old('empresa_id', $producto?->empresa_id) }}" id="empresa_id" placeholder="Empresa Id">
            {!! $errors->first('empresa_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>