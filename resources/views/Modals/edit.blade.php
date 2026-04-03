{{-- Modal Editar --}}
<div id="modal-edit" class="modal-overlay" onclick="closeModal('modal-edit')">
  <div class="modal-box" onclick="event.stopPropagation()">

    {{-- Header --}}
    <div class="modal-header">
      <h2>Editar usuario</h2>
      <button class="modal-close" onclick="closeModal('modal-edit')" aria-label="Cerrar">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </div>

    {{-- Form --}}
    <form id="form-edit" action="" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="modal-body">

        {{-- Fila 1: Nombre / Username --}}
        <div class="form-row">
          <div class="form-group">
            <label for="edit_name">Nombre completo <span class="required">*</span></label>
            <input type="text" id="edit_name" name="name" placeholder="Ej: Juan Pérez" required>
            @error('name')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label for="edit_username">Usuario <span class="required">*</span></label>
            <input type="text" id="edit_username" name="username" placeholder="Ej: jperez" required>
            @error('username')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>

        {{-- Fila 2: Email / Teléfono --}}
        <div class="form-row">
          <div class="form-group">
            <label for="edit_email">Correo electrónico <span class="required">*</span></label>
            <input type="email" id="edit_email" name="email" placeholder="correo@ejemplo.com" required>
            @error('email')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label for="edit_phone">Teléfono <span class="required">*</span></label>
            <input type="text" id="edit_phone" name="phone" placeholder="Ej: +52 55 1234 5678" required>
            @error('phone')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>

        {{-- Fila 3: Contraseña (opcional) --}}
        <div class="form-row">
          <div class="form-group">
            <label for="edit_password">Nueva contraseña <span style="color:var(--muted);font-weight:400">(dejar vacío para no cambiar)</span></label>
            <input type="password" id="edit_password" name="password" placeholder="Mínimo 8 caracteres">
            @error('password')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label for="edit_password_confirmation">Confirmar contraseña</label>
            <input type="password" id="edit_password_confirmation" name="password_confirmation" placeholder="Repite la contraseña">
          </div>
        </div>

        {{-- Dirección --}}
        <div class="form-group">
          <label for="edit_address">Dirección</label>
          <input type="text" id="edit_address" name="address" placeholder="Calle, número, colonia">
          @error('address')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        {{-- Fila 4: Ciudad / Estado --}}
        <div class="form-row">
          <div class="form-group">
            <label for="edit_city">Ciudad</label>
            <input type="text" id="edit_city" name="city" placeholder="Ej: Ciudad de México">
            @error('city')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label for="edit_state">Estado</label>
            <input type="text" id="edit_state" name="state" placeholder="Ej: CDMX">
            @error('state')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>

        {{-- Fila 5: País / CP --}}
        <div class="form-row">
          <div class="form-group">
            <label for="edit_country">País</label>
            <input type="text" id="edit_country" name="country" placeholder="Ej: México">
            @error('country')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label for="edit_zip">Código Postal</label>
            <input type="text" id="edit_zip" name="zip" placeholder="Ej: 06600">
            @error('zip')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>

        {{-- Avatar --}}
        <div class="form-group">
          <label for="edit_avatar">Avatar (imagen)</label>
          <input type="file" id="edit_avatar" name="avatar" accept="image/*">
          @error('avatar')<span class="field-error">{{ $message }}</span>@enderror
        </div>

      </div>{{-- /modal-body --}}

      {{-- Footer --}}
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('modal-edit')">Cancelar</button>
        <button type="submit" class="btn btn-primary">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
               fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          Actualizar usuario
        </button>
      </div>

    </form>
  </div>
</div>