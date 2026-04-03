@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="card">

  {{-- Encabezado --}}
  <div class="card-header">
    <h1>Usuarios</h1>
    <a href="" class="btn btn-primary" onclick="event.preventDefault(); openModal('modal-create')">
      <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
           fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
      </svg>
      Nuevo usuario
    </a>
  </div>

  {{-- Tabla --}}
  <div class="card-body" style="overflow-x: auto;">
    <table style="min-width: 900px;">
      <thead>
        <tr>
          <th>#</th>
          <th>Avatar</th>
          <th>Usuario</th>
          <th>Nombre</th>
          <th>Teléfono</th>
          <th>Dirección</th>
          <th>Correo</th>
          <th>Ciudad</th>
          <th>Estado</th>
          <th>País</th>
          <th>Código Postal</th>
          <th style="text-align:right">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users ?? [] as $user)
          <tr>
            {{-- # --}}
            <td><span class="badge">{{ $user->id }}</span></td>

            {{-- Avatar --}}
            <td>
              @if($user->avatar)
                <img src="{{ asset('storage/'.$user->avatar) }}"
                     style="width:34px;height:34px;border-radius:50%;object-fit:cover;">
              @else
                <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
              @endif
            </td>

            {{-- Usuario --}}
            <td>{{ $user->username }}</td>

            {{-- Nombre --}}
            <td class="user-name">{{ $user->name }}</td>

            {{-- Teléfono --}}
            <td>{{ $user->phone }}</td>

            {{-- Dirección --}}
            <td>{{ $user->address ?? '—' }}</td>

            {{-- Correo --}}
            <td>{{ $user->email }}</td>

            {{-- Ciudad --}}
            <td>{{ $user->city ?? '—' }}</td>

            {{-- Estado --}}
            <td>{{ $user->state ?? '—' }}</td>

            {{-- País --}}
            <td>{{ $user->country ?? '—' }}</td>

            {{-- Código Postal --}}
            <td>{{ $user->zip ?? '—' }}</td>

            {{-- Acciones --}}
            <td>
              <div class="actions" style="justify-content:flex-end">
                <button type="button" class="btn btn-sm btn-warning"
                        onclick="openEditModal({
                          id:       {{ $user->id }},
                          name:     '{{ addslashes($user->name) }}',
                          username: '{{ addslashes($user->username) }}',
                          email:    '{{ addslashes($user->email) }}',
                          phone:    '{{ addslashes($user->phone) }}',
                          address:  '{{ addslashes($user->address ?? '') }}',
                          city:     '{{ addslashes($user->city ?? '') }}',
                          state:    '{{ addslashes($user->state ?? '') }}',
                          country:  '{{ addslashes($user->country ?? '') }}',
                          zip:      '{{ addslashes($user->zip ?? '') }}'
                        })">
                  <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                      fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                  </svg>
                  Editar
                </button>
                <form action="{{ route('users.destroy', $user) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger"
                          onclick="return confirm('¿Eliminar a {{ addslashes($user->name) }}?')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="3 6 5 6 21 6"/>
                      <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                      <path d="M10 11v6"/><path d="M14 11v6"/>
                      <path d="M9 6V4h6v2"/>
                    </svg>
                    Eliminar
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="12">
              <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                  <circle cx="9" cy="7" r="4"/>
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <p>No hay usuarios registrados aún.</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>

@include('Modals.create')
@include('Modals.edit')
@endsection