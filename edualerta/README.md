# EduAlerta - Sistema de Anuncios Educativos

## 📋 Información del Proyecto

**Nombre:** EduAlerta  
**Versión:** 1.0.0  
**Última actualización:** Noviembre 2025  
**Stack:** PHP 8.2, JavaScript, HTML5, CSS3, MySQL (InfinityFree)

## 🎯 Propósito

Sistema web para gestionar anuncios y comunicaciones en instituciones educativas. Permite a docentes y personal administrativo publicar avisos dirigidos a estudiantes, padres y personal, con sistema de favoritos y búsqueda.

## 🏗️ Arquitectura del Proyecto

```
edualerta/
├── api/                      # Backend PHP
│   ├── config.php           # Configuración y funciones comunes
│   ├── login.php            # Autenticación
│   ├── get_notices.php      # Obtener anuncios
│   ├── add_notice.php       # Publicar anuncios
│   ├── toggle_favorite.php  # Gestión de favoritos
│   └── change_password.php  # Cambiar contraseña
├── public/
│   ├── css/
│   │   ├── styles.css       # Estilos generales + responsive
│   │   ├── login.css        # Estilos de login/registro
│   │   └── profile.css      # Estilos de perfil
│   ├── html/
│   │   ├── index.html       # Página de bienvenida
│   │   ├── login.html       # Login
│   │   ├── home.html        # Feed de anuncios
│   │   ├── profile.html     # Perfil de usuario
│   │   └── configuracion.html # Configuración
│   ├── js/
│   │   ├── app.js           # Funciones globales
│   │   ├── login.js         # Lógica de login
│   │   ├── home.js          # Lógica del feed
│   │   ├── profile.js       # Lógica del perfil
│   │   ├── configuracion.js # Lógica de configuración
│   │   └── master.js        # Verificación de sesión
│   └── assets/              # Imágenes y recursos
├── db.php                   # Conexión a base de datos
├── fix_passwords.php        # Herramienta de gestión de contraseñas
├── index.php                # Punto de entrada (redirige a /public/html/)
└── README.md                # Documentación de instalación
```

## 🔧 Configuración Actual

### Base de Datos (InfinityFree)
- **Host:** sql302.infinityfree.com
- **Usuario:** if0_40334384
- **Database:** if0_40334384_edualerta
- **Puerto:** 3306
- **Contraseña:** edualerta1

### Rutas de API
Todas las rutas de API están bajo `/edualerta/api/`:
- `POST /edualerta/api/login.php` - Autenticación
- `POST /edualerta/api/get_notices.php` - Obtener anuncios
- `POST /edualerta/api/add_notice.php` - Publicar anuncio
- `POST /edualerta/api/toggle_favorite.php` - Marcar favorito
- `POST /edualerta/api/change_password.php` - Cambiar contraseña

### Servidor de Desarrollo
- **Puerto:** 5000
- **Comando:** `php -S 0.0.0.0:5000 -t .`
- **URL local:** http://localhost:5000/edualerta/

## 🔐 Sistema de Autenticación

### Contraseñas
- Las contraseñas se almacenan **hasheadas** usando `password_hash()` con bcrypt
- El login usa `password_verify()` para validar
- **Script de gestión:** `fix_passwords.php` permite crear/resetear usuarios

### Roles de Usuario
1. **Estudiante** - Puede ver anuncios, marcar favoritos
2. **Personal de la Institución** - Puede ver, crear anuncios y marcar favoritos

### Sesiones
- Almacenadas en `localStorage` como `edualerta_user_data`
- Contiene: id, name, email, role, grade, session_token

## 📱 Diseño Responsive

El sistema es completamente responsive con breakpoints:
- **Desktop:** > 900px
- **Tablet:** 768px - 900px
- **Móvil:** 480px - 768px
- **Móvil pequeño:** < 480px

Media queries implementadas en:
- `styles.css` - Sistema general
- `login.css` - Formularios de autenticación
- `profile.css` - Páginas de perfil

## 🔄 Cambios Recientes (Noviembre 2025)

### Correcciones Implementadas
1. ✅ **Rutas de API corregidas** - Eliminada duplicación `/edualerta/edualerta/`
2. ✅ **CSS responsive completo** - Media queries para móvil, tablet y desktop
3. ✅ **Sistema de contraseñas mejorado** - Script `fix_passwords.php` para gestión
4. ✅ **Autenticación funcional** - Login con validación de rol y grado
5. ✅ **Sistema de favoritos** - Integrado con API
6. ✅ **Búsqueda de anuncios** - Funcionalidad de búsqueda en tiempo real

### Archivos Creados/Modificados
- `api/login.php` - Corregido para validar rol y grado
- `public/js/login.js` - Rutas de API corregidas
- `public/js/app.js` - Rutas de API corregidas
- `public/css/styles.css` - Media queries agregadas
- `fix_passwords.php` - Herramienta de gestión creada

## 🚀 Deployment (InfinityFree)

### Pasos para Subir
1. Conectar por FTP a InfinityFree
2. Subir carpeta `edualerta/` a `/htdocs/`
3. Verificar que la estructura quede: `/htdocs/edualerta/...`
4. Acceder a: `http://tudominio.com/edualerta/`

### Gestión de Contraseñas en Producción
1. Acceder a: `http://tudominio.com/edualerta/fix_passwords.php`
2. Crear usuarios con contraseñas conocidas
3. **IMPORTANTE:** Guardar las contraseñas en texto plano para poder ingresar
4. Las contraseñas se almacenan hasheadas automáticamente

### URLs Importantes
- **Inicio:** `/edualerta/`
- **Login:** `/edualerta/public/html/login.html`
- **Gestión:** `/edualerta/fix_passwords.php`

## 🐛 Debugging

### Problemas Comunes

**No puedo ingresar con mi contraseña**
- Usar `fix_passwords.php` → "Resetear Contraseña"
- Ingresar email y nueva contraseña
- Guardar la contraseña en texto plano
- Intentar login nuevamente

**Anuncios no cargan**
- Verificar conexión a BD en `api/config.php`
- Revisar consola del navegador (F12)
- Confirmar que existan registros en tabla `notices`

**Errores de API**
- Las rutas deben ser `/edualerta/api/archivo.php`
- No usar `/edualerta/edualerta/api/`
- Verificar que el servidor PHP esté corriendo en puerto 5000

## 📊 Tablas de Base de Datos

### users
- id, name, email, password (hasheada), role, grade, created_at

### notices
- id, user_id, title, text, target, created_at

### favorites
- id, user_id, notice_id, created_at

### activity_logs (opcional)
- id, user_email, action, details, ip_address, created_at

## 🔒 Seguridad

- ✅ Contraseñas hasheadas con bcrypt
- ✅ Protección contra SQL Injection (prepared statements)
- ✅ Validación de emails institucionales
- ✅ Headers CORS configurados
- ⚠️ **Eliminar `fix_passwords.php` en producción final**

## 👥 Preferencias del Usuario

- **Idioma:** Español
- **Hosting:** InfinityFree
- **Base de datos:** MySQL remota (InfinityFree)
- **Seguridad:** Contraseñas hasheadas (con herramienta de gestión)

## 📝 Notas Técnicas

### Sistema de Sesiones
- No usa sesiones PHP nativas
- Almacenamiento en `localStorage` del navegador
- Token de sesión generado con `openssl_random_pseudo_bytes()`

### Compatibilidad PHP
- Código compatible con PHP 5.6+
- Optimizado para PHP 8.2
- No requiere extensiones especiales

### Frontend
- Vanilla JavaScript (no frameworks)
- Font Awesome para iconos
- Sin dependencias de npm

## 🎨 Estilo de Código

### PHP
- PSR-2 compatible
- Prepared statements para todas las consultas
- Funciones de respuesta centralizadas
- Error handling con try-catch

### JavaScript
- Funciones declarativas
- Uso de localStorage para persistencia
- Fetch API para llamadas AJAX
- Event delegation para eventos dinámicos

### CSS
- Mobile-first approach
- Variables CSS para colores principales
- Flexbox y Grid para layouts
- Transiciones suaves (0.2s - 0.3s)

---

**Proyecto mantenido por:** Equipo EduAlerta  
**Contacto:** A través de InfinityFree hosting
