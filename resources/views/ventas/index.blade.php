@extends('layouts.app')

@section('content')
<div style="min-height: calc(100vh - 56px); padding-top: 2rem; padding-bottom: 2rem;">
    <div class="container-fluid px-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                {{-- Ícono de Ventas/Caja --}}
                <div class="p-3 rounded-circle me-3" style="background: linear-gradient(135deg, #198754 0%, #0d9488 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17 17H7V10H3V20C3 20.5523 3.44772 21 4 21H20C20.5523 21 21 20.5523 21 20V10H17V17Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 10V3M15 6H9" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <h2 class="fw-bold mb-1" style="color: #333;">Historial de Ventas</h2>
                    <p class="text-muted mb-0" style="font-size: 14px;">Detalles y transacciones de ventas</p>
                </div>
            </div>

            @if(Auth::user()->role === 'admin')
            <a href="{{ route('ventas.create') }}" 
               class="btn btn-lg shadow-sm d-flex align-items-center text-white" 
               style="background: linear-gradient(135deg, #198754 0%, #0d9488 100%); border: none; border-radius: 12px; padding: 12px 24px; font-weight: 600; transition: all 0.2s;"
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(25, 135, 84, 0.4)';" 
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)';">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px;">
                    <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Registrar Venta
            </a>
            @endif
        </div>

        {{-- Suponiendo que $ventas es una colección o paginator y permite la función first() --}}
        @php
            // Estas variables son un ejemplo de cómo podrías calcular métricas,
            // si no existen, deberás definirlas en tu controlador.
            $totalVentas = $ventas->sum('total');
            $cantidadVentas = $ventas->count();
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; transition: all 0.3s;"
                     onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.12)';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)';">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 13px; font-weight: 500;">Ventas Totales (Vista)</p>
                                <h3 class="mb-0 fw-bold" style="color: #333;">${{ number_format($totalVentas, 0, ',', '.') }}</h3>
                            </div>
                            <div class="rounded-3 d-flex align-items-center justify-content-center" 
                                 style="width: 56px; height: 56px; background: rgba(25, 135, 84, 0.1);">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 2V22M17 5H9.5C8.57174 5 7.6815 5.36875 7.02513 6.02513C6.36875 6.6815 6 7.57174 6 8.5C6 9.42826 6.36875 10.3185 7.02513 10.9749C7.6815 11.6313 8.57174 12 9.5 12H14.5C15.4283 12 16.3185 12.3687 16.9749 13.0251C17.6313 13.6815 18 14.5717 18 15.5C18 16.4283 17.6313 17.3185 16.9749 17.9749C16.3185 18.6313 15.4283 19 14.5 19H6" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; transition: all 0.3s;"
                     onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.12)';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)';">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 13px; font-weight: 500;">Transacciones (Vista)</p>
                                <h3 class="mb-0 fw-bold text-info">{{ $cantidadVentas }}</h3>
                            </div>
                            <div class="rounded-3 d-flex align-items-center justify-content-center" 
                                 style="width: 56px; height: 56px; background: rgba(13, 202, 240, 0.1);">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 13V17M12 17H15M12 17H9M20 7H4C3.44772 7 3 7.44772 3 8V16C3 16.5523 3.44772 17 4 17H20C20.5523 17 21 16.5523 21 16V8C21 7.44772 20.5523 7 20 7ZM20 7L12 12L4 7" stroke="#0dcaf0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; transition: all 0.3s;"
                     onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.12)';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)';">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 13px; font-weight: 500;">Fecha Última Venta</p>
                                <h3 class="mb-0 fw-bold text-secondary">
                                    {{-- Muestra la fecha de la última venta o N/A si no hay --}}
                                    {{ \Carbon\Carbon::parse($ventas->first()->fecha ?? now())->isoFormat('D MMM YYYY') ?? 'N/A' }}
                                </h3>
                            </div>
                            <div class="rounded-3 d-flex align-items-center justify-content-center" 
                                 style="width: 56px; height: 56px; background: rgba(108, 117, 125, 0.1);">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 2V5M16 2V5M3 8H21M7 12H9M15 12H17M4 4H20C21.1046 4 22 4.89543 22 6V20C22 21.1046 21.1046 22 20 22H4C2.89543 22 2 21.1046 2 20V6C2 4.89543 2.89543 4 4 4Z" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        

        <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden; animation: fadeInUp 0.6s ease-out;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background: linear-gradient(135deg, #198754 0%, #0d9488 100%);">
                            <tr>
                                <th class="text-white fw-semibold py-3 px-4" style="border: none;">ID</th>
                                <th class="text-white fw-semibold py-3" style="border: none;">Cliente</th>
                                <th class="text-white fw-semibold py-3" style="border: none;">Producto</th>
                                <th class="text-white fw-semibold py-3" style="border: none;">Cantidad</th>
                                <th class="text-white fw-semibold py-3" style="border: none;">Total</th>
                                <th class="text-white fw-semibold py-3" style="border: none;">Fecha</th>
                                @if(Auth::user()->role === 'admin')
                                <th class="text-white fw-semibold py-3 px-4 text-center" style="border: none;">Acciones</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($ventas as $venta)
                            <tr style="transition: background-color 0.2s;">
                                <td class="px-4 py-3">
                                    <span class="badge rounded-pill px-3 py-2" style="background: linear-gradient(135deg, #198754 0%, #0d9488 100%); font-size: 13px;">
                                        #{{ $venta->id }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-3 d-flex align-items-center justify-content-center me-2" 
                                             style="width: 40px; height: 40px; background: rgba(108, 117, 125, 0.1);">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M16 21V19C16 18.4696 15.7893 17.9609 15.4142 17.5858C15.0391 17.2107 14.5304 17 14 17H10C9.46957 17 8.96086 17.2107 8.58579 17.5858C8.21071 17.9609 8 18.4696 8 19V21M12 13C14.2091 13 16 11.2091 16 9C16 6.79086 14.2091 5 12 5C9.79086 5 8 6.79086 8 9C8 11.2091 9.79086 13 12 13Z" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <span class="fw-semibold">{{ $venta->cliente->nombre }} {{ $venta->cliente->apellido }}</span>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span class="text-muted">{{ $venta->producto->nombre }}</span>
                                </td>
                                <td class="py-3 text-center">
                                    <span class="badge rounded-pill px-3 py-2 text-dark" style="background: rgba(253, 201, 13, 0.7); font-weight: 700;">
                                        {{ $venta->cantidad }}
                                    </span>
                                </td>
                                <td class="py-3 fw-bold" style="color: #198754;">
                                    <div class="d-flex align-items-center">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 6px;">
                                            <path d="M12 2V22M17 5H9.5C8.57174 5 7.6815 5.36875 7.02513 6.02513C6.36875 6.6815 6 7.57174 6 8.5C6 9.42826 6.36875 10.3185 7.02513 10.9749C7.6815 11.6313 8.57174 12 9.5 12H14.5C15.4283 12 16.3185 12.3687 16.9749 13.0251C17.6313 13.6815 18 14.5717 18 15.5C18 16.4283 17.6313 17.3185 16.9749 17.9749C16.3185 18.6313 15.4283 19 14.5 19H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        ${{ number_format($venta->total, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="py-3 text-muted" style="font-size: 14px;">
                                    {{ \Carbon\Carbon::parse($venta->fecha)->isoFormat('D MMM YYYY') }}
                                </td>

                                @if(Auth::user()->role === 'admin')
                                <td class="px-4 py-3 text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        {{-- El enlace a 'edit' se asume si quieres implementarlo para ventas --}}
                                        {{--
                                        <a href="{{ route('ventas.edit', $venta) }}" 
                                             class="btn btn-sm btn-warning d-inline-flex align-items-center" 
                                             style="border-radius: 8px; padding: 6px 12px; font-weight: 500; transition: all 0.2s;"
                                             onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(255, 193, 7, 0.4)';" 
                                             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 4px;">
                                                <path d="M18.5 2.50001C18.8978 2.10219 19.4374 1.87869 20 1.87869C20.5626 1.87869 21.1022 2.10219 21.5 2.50001C21.8978 2.89784 22.1213 3.4374 22.1213 4.00001C22.1213 4.56262 21.8978 5.10219 21.5 5.50001L12 15L8 16L9 12L18.5 2.50001Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            Editar
                                        </a>
                                        --}}
                                        <form action="{{ route('ventas.destroy', $venta) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger d-inline-flex align-items-center" 
                                                    style="border-radius: 8px; padding: 6px 12px; font-weight: 500; transition: all 0.2s;"
                                                    onclick="return confirm('¿Estás seguro de eliminar esta venta?')"
                                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(220, 53, 69, 0.4)';" 
                                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 4px;">
                                                    <path d="M3 6H5H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M8 6V4C8 3.46957 8.21071 2.96086 8.58579 2.58579C8.96086 2.21071 9.46957 2 10 2H14C14.5304 2 15.0391 2.21071 15.4142 2.58579C15.7893 2.96086 16 3.46957 16 4V6M19 6V20C19 20.5304 18.7893 21.0391 18.4142 21.4142C18.0391 21.7893 17.5304 22 17 22H7C6.46957 22 5.96086 21.7893 5.58579 21.4142C5.21071 21.0391 5 20.5304 5 20V6H19Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="opacity: 0.3; margin-bottom: 16px;">
                                            <path d="M17 17H7V10H3V20C3 20.5523 3.44772 21 4 21H20C20.5523 21 21 20.5523 21 20V10H17V17Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M12 12V6M15 9H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <p class="mb-0 fw-semibold">No hay ventas registradas</p>
                                        <small>Usa el botón "Registrar Venta" para comenzar</small>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($ventas->hasPages())
                <div class="px-4 py-3 border-top">
                    {{ $ventas->links('pagination::bootstrap-5') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    /* Estilos CSS (Se incluyen las animaciones del ejemplo) */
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

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .table tbody tr:hover {
        /* Cambio el hover al verde del tema de ventas */
        background-color: rgba(25, 135, 84, 0.05); 
    }

    .btn:active {
        transform: scale(0.98) !important;
    }
</style>
@endsection