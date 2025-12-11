@extends('layouts.app')

@section('content')
<div style="min-height: calc(100vh - 56px); padding-top: 2rem; padding-bottom: 2rem;">
    <div class="container-fluid px-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                {{-- Ícono de Clientes/Usuario con un plus --}}
                <div class="p-3 rounded-circle me-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="9" cy="7" r="4" stroke="white" stroke-width="2"/>
                        <path d="M23 21V19C23 18.1 22.7 17.3 22.2 16.6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16 3.13C16.8604 3.35031 17.623 3.85071 18.1676 4.55232C18.7122 5.25392 19.0078 6.11683 19.0078 7.005C19.0078 7.89318 18.7122 8.75608 18.1676 9.45769C17.623 10.1593 16.8604 10.6597 16 10.88" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <h2 class="fw-bold mb-1" style="color: #333;">Gestión de Clientes</h2>
                    <p class="text-muted mb-0" style="font-size: 14px;">Lista completa de clientes registrados y sus datos de contacto</p>
                </div>
            </div>

            @if(Auth::user()->role === 'admin')
            <a href="{{ route('clientes.create') }}" 
               class="btn btn-lg shadow-sm d-flex align-items-center text-white" 
               style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px; padding: 12px 24px; font-weight: 600; transition: all 0.2s;"
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(102, 126, 234, 0.4)';" 
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)';">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px;">
                    <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Agregar Cliente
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
            $totalClientes = $clientes->total();
            $clientesEnVista = $clientes->count(); 
            // Suponemos que tienes un campo 'created_at' en tu modelo Cliente
            $ultimoRegistro = $clientes->first()->created_at ?? null;
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; transition: all 0.3s;"
                     onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.12)';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)';">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 13px; font-weight: 500;">Total Clientes</p>
                                <h3 class="mb-0 fw-bold" style="color: #667eea;">{{ $totalClientes }}</h3>
                            </div>
                            <div class="rounded-3 d-flex align-items-center justify-content-center" 
                                 style="width: 56px; height: 56px; background: rgba(102, 126, 234, 0.1);">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21M9 7C9 9.20914 7.20914 11 5 11C2.79086 11 1 9.20914 1 7C1 4.79086 2.79086 3 5 3C7.20914 3 9 4.79086 9 7ZM16 11H20M18 9V13" stroke="#667eea" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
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
                                <p class="text-muted mb-1" style="font-size: 13px; font-weight: 500;">Clientes en Vista</p>
                                <h3 class="mb-0 fw-bold text-info">{{ $clientesEnVista }}</h3>
                            </div>
                            <div class="rounded-3 d-flex align-items-center justify-content-center" 
                                 style="width: 56px; height: 56px; background: rgba(13, 202, 240, 0.1);">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 4H20C20.5523 4 21 4.44772 21 5V19C21 19.5523 20.5523 20 20 20H4C3.44772 20 3 19.5523 3 19V5C3 4.44772 3.44772 4 4 4Z" stroke="#0dcaf0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M21 7L12.5 13.5L3 7" stroke="#0dcaf0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8 17H16" stroke="#0dcaf0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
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
                                    {{ $ultimoRegistro ? \Carbon\Carbon::parse($ultimoRegistro)->isoFormat('D MMM YYYY') : 'N/A' }}
                                </h3>
                            </div>
                            <div class="rounded-3 d-flex align-items-center justify-content-center" 
                                 style="width: 56px; height: 56px; background: rgba(108, 117, 125, 0.1);">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="3" y="4" width="18" height="18" rx="2" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16 2V6M8 2V6M3 10H21" stroke="#6c757d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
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
                        
                        {{-- ENCABEZADO: Gradiente azul/morado --}}
                        <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <tr>
                                {{-- TEXTO CAMBIADO A NEGRO FUERTE (#000000) --}}
                                <th class="fw-semibold py-3 px-4" style="border: none; color: #000000;">ID</th>
                                <th class="fw-semibold py-3" style="border: none; color: #000000;">Nombre</th>
                                <th class="fw-semibold py-3" style="border: none; color: #000000;">Teléfono</th>
                                <th class="fw-semibold py-3" style="border: none; color: #000000;">Email</th>
                                <th class="fw-semibold py-3" style="border: none; color: #000000;">Dirección</th>
                                @if(Auth::user()->role === 'admin')
                                <th class="fw-semibold py-3 px-4 text-center" style="border: none; color: #000000;">Acciones</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($clientes as $cliente)
                            <tr style="transition: background-color 0.2s; color: #000;"> {{-- La fila base tiene texto negro --}}
                                <td class="px-4 py-3">
                                    <span class="badge rounded-pill px-3 py-2 text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); font-size: 13px;">
                                        #{{ $cliente->id }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center me-2" 
                                             style="width: 36px; height: 36px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); flex-shrink: 0;">
                                            <span class="text-white fw-bold" style="font-size: 14px;">
                                                {{ substr($cliente->nombre, 0, 1) }}{{ substr($cliente->apellido ?? ' ', 0, 1) }}
                                            </span>
                                        </div>
                                        <span class="fw-semibold" style="color: #000;">{{ $cliente->nombre }} {{ $cliente->apellido }}</span>
                                    </div>
                                </td>
                                <td class="py-3" style="color: #000;">
                                    <div class="d-flex align-items-center">
                                        {{-- SVG Icono de Teléfono --}}
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 6px;">
                                            <path d="M22 16.92V19.92C22 20.4728 21.5523 20.9203 21 20.9203H18C8.05887 20.9203 0 12.8614 0 2.92029C0 2.36801 0.447715 1.92029 1 1.92029H4C4.55228 1.92029 5 2.36801 5 2.92029V5.92029C5 6.47258 4.55228 6.92029 4 6.92029H3C3 15.7559 10.1634 22.9203 19 22.9203V21.9203C19 21.368 19.4477 20.9203 20 20.9203H21C21.5523 20.9203 22 21.368 22 21.9203V16.92Z" stroke="#6c757d" stroke-width="1.5"/>
                                        </svg>
                                        {{ $cliente->telefono ?: 'N/A' }}
                                    </div>
                                </td>
                                <td class="py-3" style="color: #000;">
                                    <div class="d-flex align-items-center">
                                        {{-- SVG Icono de Email --}}
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 6px;">
                                            <rect x="3" y="5" width="18" height="14" rx="2" stroke="#6c757d" stroke-width="1.5"/>
                                            <path d="M3 7L12 13L21 7" stroke="#6c757d" stroke-width="1.5" stroke-linecap="round"/>
                                        </svg>
                                        {{ $cliente->email ?: 'N/A' }}
                                    </div>
                                </td>
                                <td class="py-3" style="color: #000;">
                                    <div class="d-flex align-items-center">
                                        {{-- SVG Icono de Dirección --}}
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 6px;">
                                            <path d="M12 2C8.13 2 5 5.13 5 9C5 14.25 12 22 12 22C12 22 19 14.25 19 9C19 5.13 15.87 2 12 2Z" stroke="#6c757d" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <circle cx="12" cy="9" r="2.5" stroke="#6c757d" stroke-width="1.5"/>
                                        </svg>
                                        {{ $cliente->direccion ?: 'N/A' }}
                                    </div>
                                </td>

                                @if(Auth::user()->role === 'admin')
                                <td class="px-4 py-3 text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('clientes.edit', $cliente) }}" 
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

                                        <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger d-inline-flex align-items-center" 
                                                    style="border-radius: 8px; padding: 6px 12px; font-weight: 500; transition: all 0.2s;"
                                                    onclick="return confirm('¿Estás seguro de eliminar este cliente?')"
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
                                            <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
                                        </svg>
                                        <p class="mb-0 fw-semibold" style="color: #333;">No hay clientes registrados</p>
                                        <small style="color: #555;">Agrega tu primer cliente para comenzar la gestión de tu cartera</small>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($clientes->hasPages())
                <div class="px-4 py-3 border-top">
                    {{ $clientes->links('pagination::bootstrap-5') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    /* Estilos CSS (Mantenidos) */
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
        /* Color de hover adaptado al tema (púrpura/azul claro) */
        background-color: rgba(102, 126, 234, 0.05);
    }

    .btn:active {
        transform: scale(0.98) !important;
    }
</style>
@endsection