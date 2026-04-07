@extends('layouts.app')

@section('title', 'Nuevo Seguimiento')
@section('titulo', 'Nuevo Seguimiento de Emprendimiento')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/seguimientos-emprendimiento">Seguimientos</a></li>
    <li class="breadcrumb-item active">Nuevo</li>
@endsection

@section('content')
<form action="/seguimientos-emprendimiento" method="POST">
    @csrf
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-plus mr-1"></i> Datos del Seguimiento</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Emprendimiento <span class="text-danger">*</span></label>
                        <select name="id_emprendimiento"
                                class="form-control @error('id_emprendimiento') is-invalid @enderror"
                                data-search-url="{{ route('buscar.emprendimientos') }}"
                                data-placeholder="— Buscar emprendimiento —"
                                required>
                            <option value=""></option>
                            @php $selId = old('id_emprendimiento') ?? request('emprendimiento_id') @endphp
                            @if($selId)
                                @php $selEmp = \App\Models\Emprendimiento::find($selId) @endphp
                                @if($selEmp)
                                    <option value="{{ $selEmp->id_emprendimiento }}" selected>{{ $selEmp->nombre }}</option>
                                @endif
                            @endif
                        </select>
                        @error('id_emprendimiento')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>N° de Seguimiento</label>
                        <div class="input-group">
                            <input type="text" id="numero_seguimiento_display" class="form-control"
                                   value="—" readonly>
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                            </div>
                        </div>
                        <small class="form-text text-muted">Se asigna automáticamente al guardar.</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Fecha <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="fecha" value="{{ old('fecha', now()->format('Y-m-d\TH:i')) }}"
                               class="form-control @error('fecha') is-invalid @enderror" required>
                        @error('fecha')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Crear Seguimiento
            </button>
            <a href="/seguimientos-emprendimiento" class="btn btn-secondary ml-2">
                <i class="fas fa-times mr-1"></i> Cancelar
            </a>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
$(function () {
    const urlBase = '{{ route("buscar.siguiente.seguimiento", ["id" => "__ID__"]) }}';
    const $display = $('#numero_seguimiento_display');

    $('select[name="id_emprendimiento"]').on('select2:select', function (e) {
        const id = e.params.data.id;
        const url = urlBase.replace('__ID__', id);
        $display.val('...');
        $.getJSON(url, function (data) {
            $display.val('N° ' + data.siguiente);
        });
    }).on('select2:clear', function () {
        $display.val('—');
    });

    @if(old('id_emprendimiento') ?? request('emprendimiento_id'))
        const preId = '{{ old('id_emprendimiento') ?? request('emprendimiento_id') }}';
        if (preId) {
            $.getJSON(urlBase.replace('__ID__', preId), function (data) {
                $display.val('N° ' + data.siguiente);
            });
        }
    @endif
});
</script>
@endpush
