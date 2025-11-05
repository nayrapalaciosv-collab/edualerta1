// Cambiar contraseña
function changePassword() {
  const currentPassword = document.getElementById('current-password').value;
  const newPassword = document.getElementById('new-password').value;
  const confirmPassword = document.getElementById('confirm-password').value;
  
  if (!currentPassword || !newPassword || !confirmPassword) {
    alert('Por favor completa todos los campos');
    return;
  }
  
  if (newPassword !== confirmPassword) {
    alert('Las contraseñas nuevas no coinciden');
    return;
  }
  
  if (newPassword.length < 6) {
    alert('La contraseña debe tener al menos 6 caracteres');
    return;
  }
  
  const userData = JSON.parse(localStorage.getItem('edualerta_user_data') || '{}');
  
  if (!userData.id) {
    alert('Debes iniciar sesión');
    return;
  }
  
  fetch('/api/change_password.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      user_id: userData.id,
      email: userData.email,
      current_password: currentPassword,
      new_password: newPassword
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('✅ Contraseña cambiada exitosamente');
      document.getElementById('current-password').value = '';
      document.getElementById('new-password').value = '';
      document.getElementById('confirm-password').value = '';
    } else {
      alert('❌ Error: ' + data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('❌ Error al cambiar la contraseña');
  });
}

// Guardar preferencias de notificaciones
function saveNotificationSettings() {
  const emailNotif = document.getElementById('email-notifications').checked;
  const pushNotif = document.getElementById('push-notifications').checked;
  
  // Guardar en localStorage (en el futuro puede ser en la BD)
  const settings = {
    email_notifications: emailNotif,
    push_notifications: pushNotif
  };
  
  localStorage.setItem('edualerta_notification_settings', JSON.stringify(settings));
  
  alert('✅ Preferencias guardadas exitosamente');
}

// Cargar preferencias al iniciar
window.addEventListener('DOMContentLoaded', function() {
  try {
    const settings = JSON.parse(localStorage.getItem('edualerta_notification_settings') || '{}');
    
    if (settings.email_notifications !== undefined) {
      document.getElementById('email-notifications').checked = settings.email_notifications;
    }
    
    if (settings.push_notifications !== undefined) {
      document.getElementById('push-notifications').checked = settings.push_notifications;
    }
  } catch(e) {
    console.error('Error cargando preferencias:', e);
  }
});

// Función para cerrar sesión
function cerrarSesion() {
  if (confirm('¿Deseas cerrar sesión?')) {
    localStorage.removeItem('edualerta_user_data');
    window.location.href = 'index.html';
  }
}
