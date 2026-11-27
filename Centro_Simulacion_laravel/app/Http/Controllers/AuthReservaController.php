<?php

namespace App\Http\Controllers;

use App\Mail\OtpCronogramaMail;
use App\Models\Ambiente;
use App\Models\Cronograma;
use App\Models\Usser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthReservaController extends Controller
{
    /**
     * Envía un código OTP al correo para recuperar la contraseña.
     */
    public function enviarOtpRecuperacion(Request $request)
    {
        $request->validate(['correo' => 'required|email|exists:ussers,correo']);

        $usser = Usser::where('correo', $request->correo)->first();
        $codigoOtp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $usser->codigo_otp = $codigoOtp;
        $usser->otp_expires_at = now()->addMinutes(10);
        $usser->save();

        try {
            Mail::to($usser->correo)->send(new OtpCronogramaMail($codigoOtp));
        } catch (\Throwable $e) {
            Log::warning('No se pudo enviar el correo de recuperación: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Código de recuperación enviado al correo.',
            'codigo_simulado_desarrollo' => $codigoOtp,
        ], 200);
    }

    /**
     * Restablece la contraseña validando el código OTP.
     */
    public function restablecerPassword(Request $request)
    {
        $request->validate([
            'correo' => 'required|email|exists:ussers,correo',
            'codigo_otp' => 'required|digits:6',
            'password' => 'required|min:8|confirmed',
        ]);

        $usser = Usser::where('correo', $request->correo)->first();

        if ($usser->codigo_otp !== $request->codigo_otp || ($usser->otp_expires_at && now()->gt($usser->otp_expires_at))) {
            return response()->json(['message' => 'Código OTP inválido o expirado.'], 422);
        }

        $usser->password = Hash::make($request->password);
        $usser->codigo_otp = null;
        $usser->otp_expires_at = null;
        $usser->save();

        return response()->json(['message' => 'Contraseña restablecida con éxito.'], 200);
    }
}
