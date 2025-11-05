// Cargar anuncios al iniciar la página
window.addEventListener('DOMContentLoaded', function() {
  loadNotices();
  checkUserRole();
});

// Verificar rol del usuario
function checkUserRole() {
  try {
    const userData = JSON.parse(localStorage.getItem('edualerta_user_data') || '{}');
    const addNoticeItem = document.getElementById('addNoticeItem');
    
    // Solo mostrar "Agregar aviso" al personal de la institución
    if (addNoticeItem && userData.role !== 'Personal de la Institución') {
      addNoticeItem.style.display = 'none';
    }
  } catch(e) {
    console.error('Error verificando rol:', e);
  }
}

// Cargar anuncios desde la API
function loadNotices() {
  const container = document.getElementById('notices-container');
  
  if (!container) return;
  
  // Obtener datos del usuario
  const userData = JSON.parse(localStorage.getItem('edualerta_user_data') || '{}');
  
  if (!userData.id) {
    console.error('No hay usuario logueado');
    return;
  }
  
  // Llamar a la API para obtener anuncios
  fetch('/api/get_notices.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      user_id: userData.id,
      role: userData.role,
      grade: userData.grade
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success && data.notices && data.notices.length > 0) {
      container.innerHTML = '';
      
      data.notices.forEach(notice => {
        const card = document.createElement('div');
        card.className = 'card';
        card.setAttribute('data-id', notice.id);
        
        const isFavorite = notice.is_favorite ? 'active' : '';
        
        card.innerHTML = `
          <i class="fas fa-star star ${isFavorite}"></i>
          <h3>${escapeHtml(notice.title)}</h3>
          <p>${escapeHtml(notice.text)}</p>
        `;
        
        container.appendChild(card);
      });
    } else {
      // Mostrar mensaje de bienvenida si no hay anuncios
      container.innerHTML = `
        <div class="card" data-id="welcome">
          <i class="fas fa-star star"></i>
          <h3>Bienvenido a EduAlerta</h3>
          <p>Este es el sistema de anuncios de tu institución. Aquí encontrarás todas las novedades importantes.</p>
        </div>
      `;
    }
  })
  .catch(error => {
    console.error('Error cargando anuncios:', error);
    // Mantener el mensaje de bienvenida en caso de error
  });
}

// Función para escapar HTML (importada desde app.js pero redefinida por seguridad)
function escapeHtml(str) {
  if (!str) return '';
  return str.replace(/[&<>"']/g, function(m){ 
    return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]; 
  });
}

// Función para cerrar sesión
function cerrarSesion() {
  if (confirm('¿Deseas cerrar sesión?')) {
    localStorage.removeItem('edualerta_user_data');
    window.location.href = 'index.html';
  }
}
