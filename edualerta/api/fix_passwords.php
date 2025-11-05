<?php
/**
 * ⭐ SCRIPT DE REPARACIÓN DE CONTRASEÑAS ⭐
 * Este script te permite:
 * 1. Ver usuarios y sus contraseñas (hasheadas)
 * 2. Crear nuevos usuarios con contraseñas correctas
 * 3. Resetear contraseña de un usuario existente
 * 
 * INSTRUCCIONES:
 * 1. Abre este archivo en tu navegador: fix_passwords.phpfix_passwords.php
 * 2. Usa las opciones para gestionar contraseñas
 */

require_once 'db.php';

// Configuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = getDBConnection();

if (!$conn) {
    die("❌ Error de conexión a la base de datos");
}

$message = '';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

// ========== ACCIÓN: LISTAR USUARIOS ==========
if ($action === 'list') {
    $result = $conn->query("SELECT id, name, email, role, grade FROM users ORDER BY id ASC");
    $users = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
}

// ========== ACCIÓN: CREAR USUARIO ==========
if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $grade = isset($_POST['grade']) ? $_POST['grade'] : null;
    
    // Hashear contraseña
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, grade) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $hashedPassword, $role, $grade);
    
    if ($stmt->execute()) {
        $message = "✅ Usuario creado exitosamente. Email: $email, Contraseña: $password";
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
    $stmt->close();
}

// ========== ACCIÓN: RESETEAR CONTRASEÑA ==========
if ($action === 'reset' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $newPassword = $_POST['new_password'];
    
    // Hashear nueva contraseña
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
    $stmt->bind_param("ss", $hashedPassword, $email);
    
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $message = "✅ Contraseña actualizada para: $email. Nueva contraseña: $newPassword";
    } else {
        $message = "❌ Usuario no encontrado o error al actualizar";
    }
    $stmt->close();
}

// ========== ACCIÓN: PROBAR LOGIN ==========
if ($action === 'test' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['test_email']);
    $password = $_POST['test_password'];
    
    $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $message = "✅ ¡LOGIN EXITOSO! Email: $email funciona con la contraseña ingresada";
        } else {
            $message = "❌ Contraseña incorrecta para: $email";
        }
    } else {
        $message = "❌ Usuario no encontrado: $email";
    }
    $stmt->close();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduAlerta - Gestión de Contraseñas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #151669 0%, #2d2e72 100%);
            padding: 20px; 
            min-height: 100vh;
        }
        .container { 
            max-width: 1000px; 
            margin: 0 auto; 
            background: white; 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        h1 { color: #151669; margin-bottom: 20px; text-align: center; }
        h2 { color: #151669; margin: 25px 0 15px 0; border-bottom: 2px solid #151669; padding-bottom: 8px; }
        .message { 
            padding: 15px; 
            margin: 20px 0; 
            border-radius: 8px; 
            background: #e8f5e9;
            border-left: 4px solid #4caf50;
            font-weight: bold;
        }
        .message.error {
            background: #ffebee;
            border-left-color: #f44336;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 20px 0;
            background: white;
        }
        th, td { 
            padding: 12px; 
            text-align: left; 
            border-bottom: 1px solid #ddd; 
        }
        th { 
            background: #151669; 
            color: white; 
            font-weight: bold;
        }
        tr:hover { background: #f5f5f5; }
        form { 
            background: #f9f9f9; 
            padding: 20px; 
            margin: 20px 0; 
            border-radius: 8px;
            border: 2px solid #e0e0e0;
        }
        input, select { 
            width: 100%; 
            padding: 10px; 
            margin: 8px 0; 
            border: 2px solid #ddd; 
            border-radius: 6px;
            font-size: 14px;
        }
        input:focus, select:focus {
            border-color: #151669;
            outline: none;
        }
        button { 
            background: #151669; 
            color: white; 
            padding: 12px 24px; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }
        button:hover { background: #0f0f55; }
        .nav { 
            display: flex; 
            gap: 10px; 
            margin-bottom: 20px; 
            flex-wrap: wrap;
        }
        .nav a { 
            padding: 10px 20px; 
            background: #e4e4f5; 
            color: #151669; 
            text-decoration: none; 
            border-radius: 6px;
            font-weight: bold;
        }
        .nav a:hover { background: #d0d0e8; }
        .nav a.active { background: #151669; color: white; }
        label { 
            display: block; 
            margin-top: 12px; 
            color: #333;
            font-weight: bold;
        }
        .info { 
            background: #fff3cd; 
            padding: 15px; 
            border-radius: 8px; 
            border-left: 4px solid #ffc107;
            margin: 20px 0;
        }
        .code {
            background: #f5f5f5;
            padding: 8px 12px;
            border-radius: 4px;
            font-family: monospace;
            border: 1px solid #ddd;
            display: inline-block;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 EduAlerta - Gestión de Contraseñas</h1>
        
        <div class="nav">
            <a href="?action=list" class="<?= $action === 'list' ? 'active' : '' ?>">📋 Ver Usuarios</a>
            <a href="?action=create" class="<?= $action === 'create' ? 'active' : '' ?>">➕ Crear Usuario</a>
            <a href="?action=reset" class="<?= $action === 'reset' ? 'active' : '' ?>">🔄 Resetear Contraseña</a>
            <a href="?action=test" class="<?= $action === 'test' ? 'active' : '' ?>">🧪 Probar Login</a>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?= strpos($message, '❌') !== false ? 'error' : '' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($action === 'list'): ?>
            <h2>📋 Usuarios Registrados</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Grado</th>
                </tr>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                    <td><?= htmlspecialchars($user['grade'] ?: 'N/A') ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            
        <?php elseif ($action === 'create'): ?>
            <h2>➕ Crear Nuevo Usuario</h2>
            <form method="POST">
                <label>Nombre Completo:</label>
                <input type="text" name="name" required placeholder="Ej: Juan Pérez">
                
                <label>Email:</label>
                <input type="email" name="email" required placeholder="Ej: juan@iesanjuanboscocampovaldes.edu.co">
                
                <label>Contraseña (guarda esta contraseña):</label>
                <input type="text" name="password" required placeholder="Ej: MiContraseña123">
                
                <label>Rol:</label>
                <select name="role" required id="role" onchange="toggleGrade()">
                    <option value="">Seleccionar...</option>
                    <option value="Estudiante">Estudiante</option>
                    <option value="Personal de la Institución">Personal de la Institución</option>
                </select>
                
                <div id="gradeDiv" style="display:none;">
                    <label>Grado:</label>
                    <select name="grade">
                        <option value="">Seleccionar...</option>
                        <option value="6-A">6-A</option>
                        <option value="6-B">6-B</option>
                        <option value="6-C">6-C</option>
                        <option value="7-A">7-A</option>
                        <option value="7-B">7-B</option>
                        <option value="8-A">8-A</option>
                        <option value="8-B">8-B</option>
                        <option value="9-A">9-A</option>
                        <option value="9-B">9-B</option>
                        <option value="10-A">10-A</option>
                        <option value="10-B">10-B</option>
                        <option value="11-A">11-A</option>
                        <option value="11-B">11-B</option>
                    </select>
                </div>
                
                <button type="submit">Crear Usuario</button>
            </form>
            
        <?php elseif ($action === 'reset'): ?>
            <h2>🔄 Resetear Contraseña</h2>
            <form method="POST">
                <label>Email del usuario:</label>
                <input type="email" name="email" required placeholder="email@ejemplo.com">
                
                <label>Nueva Contraseña (guarda esta contraseña):</label>
                <input type="text" name="new_password" required placeholder="NuevaContraseña123">
                
                <button type="submit">Resetear Contraseña</button>
            </form>
            
        <?php elseif ($action === 'test'): ?>
            <h2>🧪 Probar Login</h2>
            <div class="info">
                ℹ️ <strong>Usa esta herramienta para verificar si un email y contraseña funcionan correctamente.</strong>
            </div>
            <form method="POST">
                <label>Email:</label>
                <input type="email" name="test_email" required placeholder="email@ejemplo.com">
                
                <label>Contraseña:</label>
                <input type="password" name="test_password" required placeholder="Tu contraseña">
                
                <button type="submit">Probar Login</button>
            </form>
        <?php endif; ?>
        
        <div class="info" style="margin-top: 30px;">
            <strong>💡 IMPORTANTE:</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Las contraseñas se guardan <strong>hasheadas</strong> (cifradas) en la base de datos por seguridad</li>
                <li>Cuando creas o reseteas una contraseña, <strong>guarda la contraseña en texto plano</strong> porque después no podrás verla</li>
                <li>Para ingresar al sistema, usa el email y la contraseña que guardaste</li>
                <li>Ejemplo: Si creaste usuario con contraseña <span class="code">MiContraseña123</span>, usa exactamente esa contraseña para iniciar sesión</li>
            </ul>
        </div>
    </div>
    
    <script>
        function toggleGrade() {
            const role = document.getElementById('role').value;
            const gradeDiv = document.getElementById('gradeDiv');
            gradeDiv.style.display = role === 'Estudiante' ? 'block' : 'none';
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
