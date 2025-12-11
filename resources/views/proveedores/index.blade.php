@extends('layouts.app')

@section('content')
<div style="min-height: calc(100vh - 56px); padding-top: 2rem; padding-bottom: 2rem;">
    <div class="container-fluid px-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                {{-- Ícono de Proveedores/Camión --}}
                <div class="p-3 rounded-circle me-3" style="background: linear-gradient(135deg, #f0b400 0%, #ff6f61 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14 6H9C8.44772 6 8 6.44772 8 7V17C8 17.5523 8.44772 18 9 18H14C14.5523 18 15 17.5523 15 17V7C15 6.44772 14.5523 6 14 6Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M21 16V8C21 7.44772 20.5523 7 20 7H15V18M21 16H15M3 16V8C3 7.44772 3.44772 7 4 7H8V18M3 16H8M6 21H7M17 21H18" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <h2 class="fw-bold mb-1" style="color: #333;">Gestión de Proveedores</h2>
                    <p class="text-muted mb-0" style="font-size: 14px;">Contactos, datos y gestión de tu cadena de suministro</p>
                </div>
            </div>

            @if(Auth::user()->role === 'admin')
            <a href="{{ route('proveedores.create') }}" 
               class="btn btn-lg shadow-sm d-flex align-items-center text-white" 
               style="background: linear-gradient(135deg, #f0b400 0%, #ff6f61 100%); border: none; border-radius: 12px; padding: 12px 24px; font-weight: 600; transition: all 0.2s;"
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(240, 180, 0, 0.4)';" 
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)';">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px;">
                    <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Agregar Proveedor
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
        
        @php
            $totalProveedores = $proveedores->total();
            $proveedoresActivos = $proveedores->count(); // Usamos count() para el número de elementos en la página/paginador actual
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; transition: all 0.3s;"
                     onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.12)';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)';">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 13px; font-weight: 500;">Total Proveedores</p>
                                <h3 class="mb-0 fw-bold" style="color: #333;">{{ $totalProveedores }}</h3>
                            </div>
                            <div class="rounded-3 d-flex align-items-center justify-content-center" 
                                 style="width: 56px; height: 56px; background: rgba(240, 180, 0, 0.1);">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H11C9.93913 15 8.92172 15.4214 8.17157 16.1716C7.42143 16.9217 7 17.9391 7 19V21M12 11C13.6569 11 15 9.65685 15 8C15 6.34315 13.6569 5 12 5C10.3431 5 9 6.34315 9 8C9 9.65685 10.3431 11 12 11ZM21 8V16C21 16.5523 20.5523 17 20 17H4C3.44772 17 3 16.5523 3 16V8C3 7.44772 3.44772 7 4 7H20C20.5523 7 21 7.44772 21 8Z" stroke="#f0b400" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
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
                                <p class="text-muted mb-1" style="font-size: 13px; font-weight: 500;">Contactos en Vista</p>
                                <h3 class="mb-0 fw-bold text-info">{{ $proveedoresActivos }}</h3>
                            </div>
                            <div class="rounded-3 d-flex align-items-center justify-content-center" 
                                 style="width: 56px; height: 56px; background: rgba(13, 202, 240, 0.1);">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21 15V19C21 19.5523 20.5523 20 20 20H4C3.44772 20 3 19.5523 3 19V15M3 9V5C3 4.44772 3.44772 4 4 4H20C20.5523 4 21 4.44772 21 5V9M12 12C12.5523 12 13 11.5523 13 11V7C13 6.44772 12.5523 6 12 6C11.4477 6 11 6.44772 11 7V11C11 11.5523 11.4477 12 12 12Z" stroke="#0dcaf0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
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
                                <p class="text-muted mb-1" style="font-size: 13px; font-weight: 500;">Último Registro</p>
                                <h3 class="mb-0 fw-bold text-secondary">
                                    {{ \Carbon\Carbon::parse($proveedores->first()->created_at ?? now())->isoFormat('D MMM YYYY') ?? 'N/A' }}
                                </h3>
                            </div>
                            <div class="rounded-3 d-flex align-items-center justify-content-center" 
                                 style="width: 56px; height: 56px; background: rgba(108, 117, 125, 0.1);">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 4H20C21.1046 4 22 4.89543 22 6V18C22 19.1046 21.1046 20 20 20H4C2.89543 20 2 19.1046 2 18V6C2 4.89543 2.89543 4 4 4Z" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M22 6L12 13L2 6" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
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
                        <thead style="background: linear-gradient(135deg, #f0b400 0%, #ff6f61 100%);">
                            <tr>
                                <th class="text-white fw-semibold py-3 px-4" style="border: none;">ID</th>
                                <th class="text-white fw-semibold py-3" style="border: none;">Nombre</th>
                                <th class="text-white fw-semibold py-3" style="border: none;">Teléfono</th>
                                <th class="text-white fw-semibold py-3" style="border: none;">Email</th>
                                <th class="text-white fw-semibold py-3" style="border: none;">Dirección</th>
                                @if(Auth::user()->role === 'admin')
                                <th class="text-white fw-semibold py-3 px-4 text-center" style="border: none;">Acciones</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($proveedores as $prov)
                            <tr style="transition: background-color 0.2s;">
                                <td class="px-4 py-3">
                                    <span class="badge rounded-pill px-3 py-2" style="background: linear-gradient(135deg, #f0b400 0%, #ff6f61 100%); font-size: 13px;">
                                        #{{ $prov->id }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-3 d-flex align-items-center justify-content-center me-2" 
                                             style="width: 40px; height: 40px; background: rgba(240, 180, 0, 0.1);">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12 11C13.6569 11 15 9.65685 15 8C15 6.34315 13.6569 5 12 5C10.3431 5 9 6.34315 9 8C9 9.65685 10.3431 11 12 11ZM12 13C17.5228 13 22 17.4772 22 23H2C2 17.4772 6.47715 13 12 13Z" stroke="#f0b400" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <span class="fw-semibold">{{ $prov->nombre }}</span>
                                    </div>
                                </td>
                                <td class="py-3 text-muted">
                                    <div class="d-flex align-items-center">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 6px;">
                                            <path d="M22 16.92L18.73 13.65C17.9 12.82 16.63 12.82 15.8 13.65L12 17.45L8.19 13.65C7.36 12.82 6.09 12.82 5.26 13.65L2 16.92" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M2 19H22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M22 16.92L18.73 13.65C17.9 12.82 16.63 12.82 15.8 13.65L12 17.45L8.19 13.65C7.36 12.82 6.09 12.82 5.26 13.65L2 16.92" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        {{ $prov->telefono }}
                                    </div>
                                </td>
                                <td class="py-3 text-primary">
                                    <div class="d-flex align-items-center">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 6px;">
                                            <path d="M4 4H20C21.1046 4 22 4.89543 22 6V18C22 19.1046 21.1046 20 20 20H4C2.89543 20 2 19.1046 2 18V6C2 4.89543 2.89543 4 4 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        {{ $prov->email }}
                                    </div>
                                </td>
                                <td class="py-3 text-muted">
                                    {{ $prov->direccion }}
                                </td>

                                @if(Auth::user()->role === 'admin')
                                <td class="px-4 py-3 text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('proveedores.edit', $prov) }}" 
                                             class="btn btn-sm btn-warning d-inline-flex align-items-center" 
                                             style="border-radius: 8px; padding: 6px 12px; font-weight: 500; transition: all 0.2s;"
                                             onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(255, 193, 7, 0.4)';" 
                                             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 4px;">
                                                <path d="M11 4H4C3.46957 4 2.96086 4.21071 2.58579 4.58579C2.21071 4.96086 2 5.46957 2 6V20C2 20.5304 2.21071 21.0391 2.58579 21.4142C2.96086 21.7893 3.46957 22 4 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M18.5 2.50001C18.8978 2.10219 19.4374 1.87869 20 1.87869C20.5626 1.87869 21.1022 2.10219 21.5 2.50001C21.8978 2.89784 22.1213 3.4374 22.1213 4.00001C22.1213 4.56262 21.8978 5.10219 21.5 5.50001L12 15L8 16L9 12L18.5 2.50001Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            Editar
                                        </a>

                                        <form action="{{ route('proveedores.destroy', $prov) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger d-inline-flex align-items-center" 
                                                    style="border-radius: 8px; padding: 6px 12px; font-weight: 500; transition: all 0.2s;"
                                                    onclick="return confirm('¿Estás seguro de eliminar este proveedor?')"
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
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="opacity: 0.3; margin-bottom: 16px;">
                                            <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H11C9.93913 15 8.92172 15.4214 8.17157 16.1716C7.42143 16.9217 7 17.9391 7 19V21M12 11C13.6569 11 15 9.65685 15 8C15 6.34315 13.6569 5 12 5C10.3431 5 9 6.34315 9 8C9 9.65685 10.3431 11 12 11ZM21 8V16C21 16.5523 20.5523 17 20 17H4C3.44772 17 3 16.5523 3 16V8C3 7.44772 3.44772 7 4 7H20C20.5523 7 21 7.44772 21 8Z" stroke="currentColor" stroke-width="2"/>
                                        </svg>
                                        <p class="mb-0 fw-semibold">No hay proveedores registrados</p>
                                        <small>Agrega tu primer proveedor para gestionar tu inventario</small>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($proveedores->hasPages())
                <div class="px-4 py-3 border-top">
                    {{ $proveedores->links('pagination::bootstrap-5') }}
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
        /* Cambio el hover al color del tema de proveedores (amarillo/naranja) */
        background-color: rgba(240, 180, 0, 0.05); 
    }

    .btn:active {
        transform: scale(0.98) !important;
    }
</style>
@endsection