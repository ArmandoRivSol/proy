<!DOCTYPE html>
<html lang="es">
<body style="font-family:Arial,sans-serif;color:#1f2937;line-height:1.6;">
    <h2>Bienvenido a EduNova</h2>
    <p>Hola {{ $user->name }}, tu cuenta ya fue registrada en la plataforma.</p>
    <p><strong>Rol:</strong> {{ $isTeacher ? 'Profesor' : 'Alumno' }}</p>
    <p><strong>Correo:</strong> {{ $user->email }}</p>
    @if($plainPassword)
        <p><strong>Contraseña temporal:</strong> {{ $plainPassword }}</p>
        <p>Te recomendamos cambiarla al iniciar sesión.</p>
    @endif
    <p>Gracias por formar parte de EduNova.</p>
</body>
</html>
