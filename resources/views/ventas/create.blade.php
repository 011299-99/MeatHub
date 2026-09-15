@extends('adminlte::page')

@section('title', 'Nueva venta')

@section('content')
<div class="container-fluid venta-7h py-3">

    <div class="venta-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-8 d-flex align-items-center">
                    <div class="venta-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <div>
                        <span class="venta-label">Punto de venta</span>
                        <h1 class="venta-title mb-1">Registrar nueva venta</h1>
                        <p class="venta-text mb-0">
                            Agrega productos, revisa cantidades y confirma el cobro.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 text-lg-right mt-3 mt-lg-0">
                    <a href="{{ route('ventas.index') }}" class="btn btn-outline-light btn-regresar">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Regresar
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <h5 class="mb-2">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Revisa la venta
            </h5>

            <ul class="mb-0 pl-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <form action="{{ route('ventas.store') }}" method="POST" id="formVenta">
        @csrf

        <div class="row">

            <div class="col-xl-8">
                <div class="card card-venta shadow-sm">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">
                                <i class="fas fa-shopping-basket mr-2"></i>
                                Productos de la venta
                            </h3>
                            <small>Selecciona producto, cantidad y revisa el subtotal.</small>
                        </div>

                        <button type="button" class="btn btn-agregar" id="btnAgregarProducto">
                            <i class="fas fa-plus mr-1"></i>
                            Agregar producto
                        </button>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive tabla-venta-wrap">
                            <table class="table table-venta mb-0" id="tablaProductos">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th width="130">Precio</th>
                                        <th width="135">Stock</th>
                                        <th width="135">Cantidad</th>
                                        <th width="140">Subtotal</th>
                                        <th width="80" class="text-center">Quitar</th>
                                    </tr>
                                </thead>

                                <tbody id="detalleVenta">
                                    <tr class="fila-producto">
                                        <td>
                                            <select name="productos[0][id_producto]" class="form-control producto-select" required>
                                                <option value="">Selecciona un producto</option>
                                                @foreach($productos as $producto)
                                                    <option
                                                        value="{{ $producto->id_producto }}"
                                                        data-precio="{{ $producto->precio_kg }}"
                                                        data-stock="{{ $producto->stock_kg }}"
                                                        data-unidad="{{ $producto->unidad_medida }}"
                                                    >
                                                        {{ $producto->nombre_producto }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        <td>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">$</span>
                                                </div>
                                                <input type="text" class="form-control precio" value="0.00" readonly>
                                            </div>
                                        </td>

                                        <td>
                                            <input type="text" class="form-control form-control-sm stock" value="0" readonly>
                                        </td>

                                        <td>
                                            <input
                                                type="number"
                                                name="productos[0][cantidad_kg]"
                                                class="form-control form-control-sm cantidad"
                                                step="0.01"
                                                min="0.01"
                                                value="1"
                                                required
                                            >
                                            <small class="stock-aviso text-danger d-none">
                                                Supera el stock.
                                            </small>
                                        </td>

                                        <td>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">$</span>
                                                </div>
                                                <input type="text" class="form-control subtotal-linea" value="0.00" readonly>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <button type="button" class="btn btn-quitar btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        @if($productos->count() == 0)
                            <div class="empty-products text-center p-4">
                                <i class="fas fa-box-open"></i>
                                <h5 class="mt-2">No hay productos disponibles</h5>
                                <p class="text-muted mb-0">
                                    Registra productos con stock para poder crear ventas.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card card-venta resumen-card shadow-sm">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">
                                <i class="fas fa-cash-register mr-2"></i>
                                Cobro
                            </h3>
                            <small>Datos generales de la venta.</small>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label for="id_empleado">
                                <i class="fas fa-user-tie mr-1"></i>
                                Empleado
                            </label>
                            <select class="form-control" id="id_empleado" name="id_empleado" required>
                                <option value="">Selecciona empleado</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{ $usuario->id_usuario }}" @selected(old('id_empleado') == $usuario->id_usuario)>
                                        {{ $usuario->nombre }} {{ $usuario->apellido }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="id_cliente">
                                <i class="fas fa-user mr-1"></i>
                                Cliente
                            </label>
                            <select class="form-control" id="id_cliente" name="id_cliente">
                                <option value="">Público general</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{ $usuario->id_usuario }}" @selected(old('id_cliente') == $usuario->id_usuario)>
                                        {{ $usuario->nombre }} {{ $usuario->apellido }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="metodo_pago">
                                <i class="fas fa-credit-card mr-1"></i>
                                Método de pago
                            </label>
                            <select class="form-control" id="metodo_pago" name="metodo_pago" required>
                                <option value="">Selecciona método</option>
                                <option value="Efectivo" @selected(old('metodo_pago') == 'Efectivo')>Efectivo</option>
                                <option value="Tarjeta" @selected(old('metodo_pago') == 'Tarjeta')>Tarjeta</option>
                                <option value="Transferencia" @selected(old('metodo_pago') == 'Transferencia')>Transferencia</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="descuento">
                                <i class="fas fa-percent mr-1"></i>
                                Descuento
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">$</span>
                                </div>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    class="form-control"
                                    id="descuento"
                                    name="descuento"
                                    value="{{ old('descuento', 0) }}"
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="observaciones">
                                <i class="fas fa-clipboard-list mr-1"></i>
                                Observaciones
                            </label>
                            <textarea
                                class="form-control"
                                id="observaciones"
                                name="observaciones"
                                rows="3"
                                placeholder="Notas opcionales de la venta"
                            >{{ old('observaciones') }}</textarea>
                        </div>

                        <div class="ticket-box mt-4">
                            <div class="ticket-row">
                                <span>Subtotal</span>
                                <strong>$<span id="subtotalVenta">0.00</span></strong>
                            </div>

                            <div class="ticket-row">
                                <span>Descuento</span>
                                <strong>$<span id="descuentoVenta">0.00</span></strong>
                            </div>

                            <div class="ticket-total">
                                <span>Total a cobrar</span>
                                <strong>$<span id="totalVenta">0.00</span></strong>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-guardar btn-block mt-3" id="btnGuardarVenta" @disabled($productos->count() == 0)>
                            <i class="fas fa-save mr-1"></i>
                            Guardar venta
                        </button>

                        <a href="{{ route('ventas.index') }}" class="btn btn-cancelar btn-block">
                            Cancelar
                        </a>

                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@section('css')
<style>
    :root {
        --vino-7h: #7a0b0b;
        --rojo-7h: #b20d12;
        --rojo-vivo-7h: #e33445;
        --carbon-7h: #211815;
        --marfil-7h: #f8f1e8;
        --dorado-7h: #b8894a;
        --gris-7h: #6c625b;
    }

    .content-wrapper {
        background:
            radial-gradient(circle at top right, rgba(178, 13, 18, .08), transparent 32%),
            linear-gradient(180deg, #fffaf3 0%, #f3eee8 100%);
    }

    .venta-7h {
        color: var(--carbon-7h);
    }

    .venta-hero {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .96), rgba(33, 24, 21, .94)),
            url("{{ asset('img/logo-7h-full.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .venta-hero .card-body {
        padding: 1.45rem 1.6rem;
    }

    .venta-logo {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: #fff;
        padding: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        box-shadow: 0 14px 35px rgba(0, 0, 0, .25);
        flex: 0 0 auto;
    }

    .venta-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .venta-label {
        display: inline-block;
        color: #f3c27c;
        font-size: .78rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .venta-title {
        font-size: 1.85rem;
        font-weight: 900;
    }

    .venta-text {
        color: rgba(255, 255, 255, .88);
        font-weight: 500;
    }

    .btn-regresar {
        border-radius: 10px;
        font-weight: 800;
        padding: .7rem 1rem;
    }

    .card-venta {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .card-venta .card-header {
        background: #fff;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.15rem;
        gap: 1rem;
    }

    .card-venta .card-title {
        font-weight: 900;
        color: var(--carbon-7h);
    }

    .card-venta .card-header small {
        color: var(--gris-7h);
        font-weight: 600;
    }

    .btn-agregar {
        background: var(--rojo-7h);
        border-color: var(--rojo-7h);
        color: #fff;
        border-radius: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .btn-agregar:hover {
        background: #90090d;
        border-color: #90090d;
        color: #fff;
    }

    .tabla-venta-wrap {
        border-radius: 0 0 12px 12px;
    }

    .table-venta thead th {
        background: var(--carbon-7h);
        color: #fff;
        border-color: rgba(255, 255, 255, .08);
        font-size: .82rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        vertical-align: middle;
    }

    .table-venta td {
        vertical-align: middle;
        border-color: rgba(33, 24, 21, .08);
    }

    .table-venta tbody tr:nth-child(even) {
        background: #fffaf3;
    }

    .producto-select {
        min-width: 240px;
        font-weight: 700;
    }

    .precio,
    .stock,
    .subtotal-linea {
        background: #f8f1e8 !important;
        font-weight: 800;
    }

    .cantidad {
        font-weight: 800;
    }

    .btn-quitar {
        background: #fff0f0;
        border: 1px solid rgba(178, 13, 18, .18);
        color: var(--rojo-7h);
        border-radius: 8px;
    }

    .btn-quitar:hover {
        background: var(--rojo-7h);
        color: #fff;
    }

    .resumen-card {
        position: sticky;
        top: 1rem;
    }

    .resumen-card label {
        font-weight: 800;
        color: var(--carbon-7h);
    }

    .resumen-card .form-control {
        border-radius: 9px;
    }

    .ticket-box {
        background: linear-gradient(180deg, #fffaf3, #f8f1e8);
        border: 1px solid rgba(33, 24, 21, .08);
        border-radius: 12px;
        padding: 1rem;
    }

    .ticket-row,
    .ticket-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .ticket-row {
        color: var(--gris-7h);
        font-weight: 800;
        padding: .35rem 0;
    }

    .ticket-total {
        border-top: 2px dashed rgba(33, 24, 21, .18);
        margin-top: .6rem;
        padding-top: .85rem;
    }

    .ticket-total span {
        font-weight: 900;
        color: var(--carbon-7h);
    }

    .ticket-total strong {
        font-size: 2rem;
        line-height: 1;
        color: var(--rojo-7h);
        font-weight: 900;
    }

    .btn-guardar {
        background: var(--rojo-vivo-7h);
        border-color: var(--rojo-vivo-7h);
        color: #fff;
        border-radius: 10px;
        font-weight: 900;
        padding: .78rem 1rem;
        box-shadow: 0 12px 24px rgba(227, 52, 69, .25);
    }

    .btn-guardar:hover {
        background: #c82031;
        border-color: #c82031;
        color: #fff;
    }

    .btn-cancelar {
        background: #fff;
        border: 1px solid rgba(33, 24, 21, .12);
        color: var(--carbon-7h);
        border-radius: 10px;
        font-weight: 800;
    }

    .btn-cancelar:hover {
        background: var(--carbon-7h);
        color: #fff;
    }

    .empty-products i {
        font-size: 2.5rem;
        color: var(--rojo-7h);
    }

    .fila-error-stock {
        background: #fff1f1 !important;
    }

    @media (max-width: 991px) {
        .resumen-card {
            position: static;
        }
    }

    @media (max-width: 767px) {
        .venta-hero .card-body {
            padding: 1.2rem;
        }

        .venta-logo {
            width: 62px;
            height: 62px;
        }

        .venta-title {
            font-size: 1.45rem;
        }

        .card-venta .card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .btn-agregar {
            width: 100%;
        }

        .ticket-total strong {
            font-size: 1.55rem;
        }
    }
</style>
@endsection

@section('js')
<script>
    let indiceProducto = 1;

    const detalleVenta = document.getElementById('detalleVenta');
    const btnAgregarProducto = document.getElementById('btnAgregarProducto');
    const descuentoInput = document.getElementById('descuento');
    const formVenta = document.getElementById('formVenta');

    btnAgregarProducto.addEventListener('click', agregarFila);
    descuentoInput.addEventListener('input', calcularTotales);

    detalleVenta.addEventListener('change', function (event) {
        if (event.target.classList.contains('producto-select')) {
            actualizarProducto(event.target);
        }
    });

    detalleVenta.addEventListener('input', function (event) {
        if (event.target.classList.contains('cantidad')) {
            calcularTotales();
        }
    });

    detalleVenta.addEventListener('click', function (event) {
        const boton = event.target.closest('.btn-quitar');

        if (boton) {
            quitarFila(boton);
        }
    });

    formVenta.addEventListener('submit', function (event) {
        calcularTotales();

        const total = parseFloat(document.getElementById('totalVenta').innerText) || 0;
        const filasConError = document.querySelectorAll('.fila-error-stock');

        if (filasConError.length > 0) {
            event.preventDefault();
            alert('Hay productos que superan el stock disponible.');
            return;
        }

        if (total <= 0) {
            event.preventDefault();
            alert('El total de la venta debe ser mayor a cero.');
            return;
        }
    });

    function actualizarProducto(select) {
        const fila = select.closest('tr');
        const option = select.options[select.selectedIndex];

        const precio = parseFloat(option.getAttribute('data-precio')) || 0;
        const stock = parseFloat(option.getAttribute('data-stock')) || 0;
        const unidad = option.getAttribute('data-unidad') || '';

        fila.querySelector('.precio').value = precio.toFixed(2);
        fila.querySelector('.stock').value = stock.toFixed(2) + ' ' + unidad;
        fila.querySelector('.stock').setAttribute('data-stock-real', stock);

        calcularTotales();
    }

    function calcularTotales() {
        let subtotalVenta = 0;

        document.querySelectorAll('#detalleVenta tr').forEach(function (fila) {
            const precio = parseFloat(fila.querySelector('.precio').value) || 0;
            const cantidad = parseFloat(fila.querySelector('.cantidad').value) || 0;
            const stock = parseFloat(fila.querySelector('.stock').getAttribute('data-stock-real')) || 0;
            const subtotal = precio * cantidad;
            const aviso = fila.querySelector('.stock-aviso');

            fila.querySelector('.subtotal-linea').value = subtotal.toFixed(2);
            subtotalVenta += subtotal;

            if (stock > 0 && cantidad > stock) {
                fila.classList.add('fila-error-stock');
                aviso.classList.remove('d-none');
            } else {
                fila.classList.remove('fila-error-stock');
                aviso.classList.add('d-none');
            }
        });

        const descuento = parseFloat(descuentoInput.value) || 0;
        const total = subtotalVenta - descuento;

        document.getElementById('subtotalVenta').innerText = subtotalVenta.toFixed(2);
        document.getElementById('descuentoVenta').innerText = descuento.toFixed(2);
        document.getElementById('totalVenta').innerText = Math.max(total, 0).toFixed(2);
    }

    function agregarFila() {
        const filaBase = detalleVenta.querySelector('tr');
        const nuevaFila = filaBase.cloneNode(true);

        nuevaFila.classList.remove('fila-error-stock');

        nuevaFila.querySelectorAll('select, input').forEach(function (campo) {
            if (campo.name) {
                campo.name = campo.name.replace(/\[\d+\]/, '[' + indiceProducto + ']');
            }

            if (campo.classList.contains('producto-select')) {
                campo.value = '';
            } else if (campo.classList.contains('cantidad')) {
                campo.value = 1;
            } else if (campo.classList.contains('stock')) {
                campo.value = '0';
                campo.setAttribute('data-stock-real', '0');
            } else {
                campo.value = '0.00';
            }
        });

        nuevaFila.querySelector('.stock-aviso').classList.add('d-none');

        detalleVenta.appendChild(nuevaFila);
        indiceProducto++;
        calcularTotales();
    }

    function quitarFila(boton) {
        const filas = document.querySelectorAll('#detalleVenta tr');

        if (filas.length <= 1) {
            alert('La venta debe tener al menos un producto.');
            return;
        }

        boton.closest('tr').remove();
        calcularTotales();
    }

    calcularTotales();
</script>
@endsection