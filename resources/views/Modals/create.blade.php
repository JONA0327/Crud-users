{{-- Modal Overlay --}}
<div id="modal-create" class="modal-overlay" onclick="closeModal('modal-create')">
  <div class="modal-box" onclick="event.stopPropagation()">

    {{-- Header --}}
    <div class="modal-header">
      <h2>Nuevo usuario</h2>
      <button class="modal-close" onclick="closeModal('modal-create')" aria-label="Cerrar">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </div>

    {{-- Form --}}
    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="modal-body">

        {{-- Fila 1: Nombre / Username --}}
        <div class="form-row">
          <div class="form-group">
            <label for="name">Nombre completo <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                   placeholder="Ej: Juan Pérez" required>
            @error('name')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label for="username">Usuario <span class="required">*</span></label>
            <input type="text" id="username" name="username" value="{{ old('username') }}"
                   placeholder="Ej: jperez" required>
            @error('username')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>

        {{-- Fila 2: Email / Teléfono --}}
        <div class="form-row">
          <div class="form-group">
            <label for="email">Correo electrónico <span class="required">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   placeholder="correo@ejemplo.com" required>
            @error('email')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label for="phone">Teléfono <span class="required">*</span></label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                   placeholder="Ej: +52 55 1234 5678" required>
            @error('phone')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>

        {{-- Fila 3: Contraseña --}}
        <div class="form-row">
          <div class="form-group">
            <label for="password">Contraseña <span class="required">*</span></label>
            <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres" required>
            @error('password')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label for="password_confirmation">Confirmar contraseña <span class="required">*</span></label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Repite la contraseña" required>
          </div>
        </div>

        {{-- Dirección --}}
        <div class="form-group">
          <label for="address">Dirección</label>
          <input type="text" id="address" name="address" value="{{ old('address') }}"
                 placeholder="Calle, número, colonia">
          @error('address')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        {{-- Fila 4: Ciudad / Estado --}}
        <div class="form-row">
          <div class="form-group">
            <label for="city">Ciudad</label>
            <input type="text" id="city" name="city" value="{{ old('city') }}" placeholder="Ej: Ciudad de México">
            @error('city')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label for="state">Estado</label>
            <input type="text" id="state" name="state" value="{{ old('state') }}" placeholder="Ej: CDMX">
            @error('state')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>

        {{-- Fila 5: País / CP --}}
        <div class="form-row">
          <div class="form-group">
            <label for="country">País</label>
            <input type="text" id="country" name="country" value="{{ old('country') }}" placeholder="Ej: México">
            @error('country')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label for="zip">Código Postal</label>
            <input type="text" id="zip" name="zip" value="{{ old('zip') }}" placeholder="Ej: 06600">
            @error('zip')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>

        {{-- Avatar --}}
        <div class="form-group">
          <label for="avatar">Avatar (imagen)</label>
          <input type="file" id="avatar" name="avatar" accept="image/*">
          @error('avatar')<span class="field-error">{{ $message }}</span>@enderror
        </div>

      </div>{{-- /modal-body --}}

      {{-- Footer --}}
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('modal-create')">Cancelar</button>
        <button type="submit" class="btn btn-primary">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
               fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          Guardar usuario
        </button>
      </div>

    </form>
  </div>
</div>