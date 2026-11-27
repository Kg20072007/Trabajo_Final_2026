<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpCronogramaMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $codigoOtp;

    public function __construct(string $codigoOtp)
    {
        $this->codigoOtp = $codigoOtp;
    }

    public function build()
    {
        return $this->subject('Código de Verificación OTP - Reserva de Ambiente')
                    ->view('emails.otp_cronograma');
    }
}