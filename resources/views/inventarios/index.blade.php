@extends('layouts.app')

@section('content')

<div style="min-height: calc(100vh - 56px); padding-top: 2rem; padding-bottom: 2rem;">
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                {{-- Ícono de Inventario/Almacén con un plus --}}
                <div class="p-3 rounded-circle me-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 8V20C21 20.5304 20.7893 21.0391 20.4142 21.4142C20.0391 21.7893 19.5304 22 19 22H5C4.46957 22 3.96086 21.7893 3.58579 21.4142C3.21071 21.0391 3 20.5304 3 20V8M21 8H3M21 8L12 2L3 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10 13H14M12 11V15" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <h2 class="fw-bold mb-1" style="color: #333;">Historial de Inventario</h2>
                    <p class="text-muted mb-0" style="font-size: 14px;">Registro de todos los movimientos de entrada y salida de productos</p>
                </div>
            </div>

            @if(Auth::user()->role === 'admin')
            <a href="{{ route('inventarios.create') }}" 
               class="btn btn-lg shadow-sm d-flex align-items-center text-white" 
               style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px; padding: 12px 24px; font-weight: 600; transition: all 0.2s;"
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(102, 126, 234, 0.4)';" 
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)';">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px;">
                    <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Nuevo Movimiento
            </a>
            @endif
        </div>

        @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 12px; animation: slideDown 0.5s ease-out;">
            <div class="d-flex align-items-center">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 12px; flex-shrink: 0;">
                    <circle cx="12" cy="12" r="10" fill="#198754"/>
                    <path d="M8 12L11 15L16 9" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="fw-semibold">{{ session('success') }}</span>
            </div>
        </div>
        @endif

        <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden; animation: fadeInUp 0.6s ease-out;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        {{-- ENCABEZADO: Aplicación del Gradiente azul/morado --}}
                        <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <tr>
                                {{-- TEXTO CAMBIADO A NEGRO FUERTE (#000000) --}}
                                <th class="fw-semibold py-3 px-4" style="width: 5%; border: none; color: #000000;">ID</th>
                                <th class="fw-semibold py-3" style="width: 20%; border: none; color: #000000;">Producto</th>
                                <th class="fw-semibold py-3 text-center" style="width: 15%; border: none; color: #000000;">Tipo</th>
                                <th class="fw-semibold py-3 text-center" style="width: 10%; border: none; color: #000000;">Cantidad</th>
                                <th class="fw-semibold py-3" style="width: 35%; border: none; color: #000000;">Descripción</th>
                                <th class="fw-semibold py-3" style="width: 15%; border: none; color: #000000;">Fecha</th>
                            </tr>
                        </thead>

                        {{-- CUERPO DE LA TABLA: Estilizado con colores negros y badges con gradiente --}}
                        <tbody>
                            @forelse ($movimientos as $mov)
                                <tr style="transition: background-color 0.2s;">
                                    {{-- 1. ID --}}
                                    <td class="px-4 py-3" style="font-size: 14px; color: #000;"> 
                                        #{{ $mov->id }}
                                    </td>
                                    
                                    {{-- 2. Producto --}}
                                    <td class="py-3 fw-semibold" style="color: #000;"> 
                                        {{ $mov->producto->nombre }}
                                    </td>

                                    {{-- 3. Tipo (Badge con Gradiente) --}}
                                    <td class="py-3 text-center">
                                        @if($mov->tipo_movimiento === 'entrada')
                                            <span class="badge rounded-pill px-3 py-2 text-white" 
                                                    style="background: linear-gradient(135deg, #198754 0%, #0a4928 100%); min-width: 80px;">
                                                Entrada
                                            </span>
                                        @else
                                            <span class="badge rounded-pill px-3 py-2 text-white" 
                                                    style="background: linear-gradient(135deg, #dc3545 0%, #8b1e2c 100%); min-width: 80px;">
                                                Salida
                                            </span>
                                        @endif
                                    </td>

                                    {{-- 4. Cantidad --}}
                                    <td class="fw-bold text-center" style="color: #000;">
                                        @if($mov->tipo_movimiento === 'entrada')
                                            <span class="text-success">+{{ $mov->cantidad }}</span>
                                        @else
                                            <span class="text-danger">-{{ $mov->cantidad }}</span>
                                        @endif
                                    </td>

                                    {{-- 5. Descripción --}}
                                    <td class="py-3" style="font-size: 14px; color: #000;"> 
                                        {{ $mov->descripcion }}
                                    </td>
                                    
                                    {{-- 6. Fecha --}}
                                    <td class="py-3" style="font-size: 14px; color: #000;">
                                        {{ \Carbon\Carbon::parse($mov->fecha)->isoFormat('D MMM YY, h:mm a') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="opacity: 0.3; margin-bottom: 16px;">
                                                <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
                                            </svg>
                                            <p class="mb-0 fw-semibold" style="color: #333;">No se han registrado movimientos de inventario</p>
                                            <small style="color: #555;">Comienza a registrar entradas y salidas para ver tu historial.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($movimientos->hasPages())
                <div class="px-4 py-3 border-top">
                    {{ $movimientos->links('pagination::bootstrap-5') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    /* Animación para la tarjeta principal */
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
        /* Color de hover sutil, usando el tono del gradiente */
        background-color: rgba(102, 126, 234, 0.05);
    }
    
    .btn:active {
        transform: scale(0.98) !important;
    }
</style>
@endsection