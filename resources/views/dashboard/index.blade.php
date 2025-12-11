@extends('layouts.app')

@section('content')
<div style="min-height: calc(100vh - 56px); padding-top: 2rem; padding-bottom: 2rem;">
    <div class="container-fluid px-4">
        
        <div class="d-flex align-items-center mb-4">
            <div class="p-3 rounded-circle me-3" style="background: linear-gradient(135deg, #1d2b64 0%, #f8cdda 100%);">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 3H10V10H3V3Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M14 3H21V10H14V3Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M14 14H21V21H14V14Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M3 14H10V21H3V14Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div>
                <h2 class="fw-bold mb-1" style="color: #333;">Panel de Control (Dashboard)</h2>
                <p class="text-muted mb-0" style="font-size: 14px;">Resumen rápido de indicadores clave de negocio</p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            
            {{-- Total Productos --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 p-2 dashboard-card" style="background-color: #f7f7f7;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1 fw-semibold">Total Productos</p>
                                <h3 class="fw-bold mb-0" style="color: #0d6efd;">{{ $totalProductos }}</h3>
                            </div>
                            <div class="p-3 rounded-3" style="background: rgba(13, 110, 253, 0.1);">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 6H21M12 2C10.9 2 10 2.9 10 4H14C14 2.9 13.1 2 12 2ZM4 7V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V7H4Z" stroke="#0d6efd" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stock Bajo --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 p-2 dashboard-card" style="background-color: #f7f7f7;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1 fw-semibold">Alerta de Stock Bajo</p>
                                <h3 class="fw-bold mb-0 text-danger">{{ $stockBajo }}</h3>
                            </div>
                            <div class="p-3 rounded-3" style="background: rgba(220, 53, 69, 0.1);">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.29 3.86L1.82 18C1.65 18.29 1.55 18.63 1.55 19C1.55 20.1 2.45 21 3.55 21H20.45C21.55 21 22.45 20.1 22.45 19C22.45 18.63 22.35 18.29 22.18 18L13.71 3.86C13.54 3.57 13.29 3.35 13 3.22C12.71 3.09 12.37 3.03 12 3.03C11.63 3.03 11.29 3.09 11 3.22C10.71 3.35 10.46 3.57 10.29 3.86V3.86Z" stroke="#dc3545" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12 9V13" stroke="#dc3545" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12 17H12.01" stroke="#dc3545" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ventas Hoy --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 p-2 dashboard-card" style="background-color: #f7f7f7;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1 fw-semibold">Ventas Realizadas Hoy</p>
                                <h3 class="fw-bold mb-0" style="color: #ffc107;">{{ $ventasHoy }}</h3>
                            </div>
                            <div class="p-3 rounded-3" style="background: rgba(255, 193, 7, 0.15);">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V12H13V17ZM13 10H11V7H13V10Z" stroke="#ffc107" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ingresos Hoy --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 p-2 dashboard-card" style="background-color: #f7f7f7;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1 fw-semibold">Ingresos Totales Hoy</p>
                                <h3 class="fw-bold mb-0 text-success">
                                    ${{ number_format($ingresosHoy, 0, '.', ',') }}
                                </h3>
                            </div>
                            <div class="p-3 rounded-3" style="background: rgba(25, 135, 84, 0.1);">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17 5H9C6.23858 5 4 7.23858 4 10V18C4 20.7614 6.23858 23 9 23H17C19.7614 23 22 20.7614 22 18V10C22 7.23858 19.7614 5 17 5Z" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12 17V12M9 14.5H15" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M17 5V3C17 2.44772 16.5523 2 16 2H10C9.44772 2 9 2.44772 9 3V5" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-lg mb-4" style="border-radius: 16px; animation: fadeInUp 0.5s ease-out;">
            <div class="card-header border-0 p-3" style="background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%); border-radius: 16px 16px 0 0;">
                <h5 class="mb-0 text-white fw-bold d-flex align-items-center">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px;">
                        <path d="M6 2L3 6V20C3 20.5304 3.21071 21.0391 3.58579 21.4142C3.96086 21.7893 4.46957 22 5 22H19C19.5304 22 20.0391 21.7893 20.4142 21.4142C20.7893 21.0391 21 20.5304 21 20V6L18 2H6Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3 6H21" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16 10C16 11.1046 15.1046 12 14 12C12.8954 12 12 11.1046 12 10C12 8.89543 12.8954 8 14 8C15.1046 8 16 8.89543 16 10Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Últimas 5 Ventas
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 px-4" style="width: 25%;">Cliente</th>
                                <th class="py-3" style="width: 25%;">Producto</th>
                                <th class="py-3 text-center">Cantidad</th>
                                <th class="py-3 text-end" style="width: 15%;">Total</th>
                                <th class="py-3" style="width: 20%;">Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ultimasVentas as $venta)
                                <tr>
                                    <td class="px-4">{{ $venta->cliente->nombre }} {{ $venta->cliente->apellido }}</td>
                                    <td>{{ $venta->producto->nombre }}</td>
                                    <td class="text-center">{{ $venta->cantidad }}</td>
                                    <td class="fw-bold text-success text-end">
                                        ${{ number_format($venta->total, 0, '.', ',') }}
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($venta->fecha)->isoFormat('D MMM YY h:mm a') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No hay ventas recientes.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-lg" style="border-radius: 16px; animation: fadeInUp 0.7s ease-out;">
            <div class="card-header border-0 p-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 16px 16px 0 0;">
                <h5 class="mb-0 text-white fw-bold d-flex align-items-center">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px;">
                        <path d="M20.5 14H19.5V10H20.5C21.3284 10 22 10.6716 22 11.5V12.5C22 13.3284 21.3284 14 20.5 14Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.5 14H4.5V10H3.5C2.67157 10 2 10.6716 2 11.5V12.5C2 13.3284 2.67157 14 3.5 14Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 15V9" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Últimos 5 Movimientos de Inventario
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 px-4" style="width: 25%;">Producto</th>
                                <th class="py-3" style="width: 15%;">Tipo</th>
                                <th class="py-3 text-center">Cantidad</th>
                                <th class="py-3">Descripción</th>
                                <th class="py-3" style="width: 20%;">Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ultimosMovimientos as $mov)
                                <tr>
                                    <td class="px-4">{{ $mov->producto->nombre }}</td>

                                    <td>
                                        @if($mov->tipo_movimiento == 'entrada')
                                            <span class="badge rounded-pill px-3 py-2" style="background: linear-gradient(135deg, #198754 0%, #0a4928 100%);">Entrada</span>
                                        @else
                                            <span class="badge rounded-pill px-3 py-2" style="background: linear-gradient(135deg, #dc3545 0%, #8b1e2c 100%);">Salida</span>
                                        @endif
                                    </td>

                                    <td class="text-center fw-bold">
                                        @if($mov->tipo_movimiento == 'entrada')
                                            <span class="text-success">+{{ $mov->cantidad }}</span>
                                        @else
                                            <span class="text-danger">-{{ $mov->cantidad }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $mov->descripcion }}</td>
                                    <td>{{ \Carbon\Carbon::parse($mov->fecha)->isoFormat('D MMM YY h:mm a') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No hay movimientos de inventario recientes.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Animaciones y estilos de las tarjetas (reutilizados y ajustados) */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .dashboard-card {
        transition: all 0.3s;
        border-radius: 16px;
        cursor: default;
        animation: fadeInUp 0.4s ease-out;
    }

    .dashboard-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12) !important;
    }
    
    .table tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection