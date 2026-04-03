function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

function openEditModal(user) {
  // Llenar campos con datos del usuario
  document.getElementById('edit_name').value     = user.name     || '';
  document.getElementById('edit_username').value = user.username || '';
  document.getElementById('edit_email').value    = user.email    || '';
  document.getElementById('edit_phone').value    = user.phone    || '';
  document.getElementById('edit_address').value  = user.address  || '';
  document.getElementById('edit_city').value     = user.city     || '';
  document.getElementById('edit_state').value    = user.state    || '';
  document.getElementById('edit_country').value  = user.country  || '';
  document.getElementById('edit_zip').value      = user.zip      || '';

  // Limpiar contraseñas
  document.getElementById('edit_password').value              = '';
  document.getElementById('edit_password_confirmation').value = '';

// Actualizar action del form con el ID del usuario
document.getElementById('form-edit').action = '/users/' + user.id;

  openModal('modal-edit');
}

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') document.querySelectorAll('.modal-overlay.open')
    .forEach(m => m.classList.remove('open'));
});