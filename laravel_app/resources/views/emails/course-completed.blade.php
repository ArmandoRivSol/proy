<!DOCTYPE html>
<html lang="es">
<body style="font-family:Arial,sans-serif;color:#1f2937;line-height:1.6;">
    <h2>¡Felicidades, {{ $user->name }}!</h2>
    <p>Has completado el curso <strong>{{ $course->title }}</strong>.</p>
    <p>Tu reconocimiento ya está disponible dentro de la plataforma.</p>
    <p><strong>Código del reconocimiento:</strong> {{ $certificate->code }}</p>
    <p>Gracias por aprender con EduNova.</p>
</body>
</html>
