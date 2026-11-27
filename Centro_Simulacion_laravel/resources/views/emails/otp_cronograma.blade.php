<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Código OTP</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        <h2 style="color: #0d522c;">Verificación de Reserva en Cronograma</h2>
        <p>Hola, has solicitado apartar un ambiente en el sistema.</p>
        <p>Tu código de confirmación temporal (OTP) es:</p>
        
        <div style="background-color: #f4f4f4; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 5px; color: #f26522; border-radius: 5px;">
            {{ $codigoOtp }}
        </div>

        <p style="margin-top: 20px; font-size: 12px; color: #777;">Este código expirará en 10 minutos. Si tú no solicitaste esta reserva, ignora este mensaje.</p>
    </div>
</body>
</html>