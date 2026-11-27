<?php

namespace App\Http\Controllers;

use App\Models\Ambiente;
use App\Models\Cronograma;
use App\Models\Equipo;
use App\Models\Insumo;
use App\Models\Reporte;
use App\Models\Servicio;
use App\Models\Simulacion;
use App\Models\Usser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIController extends Controller
{
    /**
     * Responde preguntas sobre el proyecto usando un LLM real
     * (OpenAI-compatible, ej. DeepSeek) con un contexto construido
     * automáticamente a partir de la documentación del proyecto y
     * de los datos en tiempo real de la base de datos.
     */
    public function consultarSimulacion(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:2000',
        ]);

        $pregunta = $request->input('prompt');

        $contexto = $this->construirContexto();
        $promptSistema = $this->promptSistema($contexto);

        // Intentar responder con el LLM si hay una API key configurada.
        $respuestaLlm = $this->consultarLlm($promptSistema, $pregunta);

        if ($respuestaLlm !== null) {
            return response()->json([
                'status' => 'success',
                'data' => $respuestaLlm,
            ]);
        }

        // Fallback dinámico (sin API key): responde con los datos reales.
        return response()->json([
            'status' => 'success',
            'data' => $this->respuestaDinamica($pregunta, $contexto),
        ]);
    }

    /**
     * Construye un resumen en texto de toda la información del sistema.
     */
    private function construirContexto(): array
    {
        return [
            'insumos' => [
                'total' => Insumo::count(),
                'nombres' => Insumo::limit(20)->pluck('nombre')->toArray(),
                'proximos_vencer' => Insumo::whereNotNull('fecha_vencimiento')
                    ->where('fecha_vencimiento', '<=', now()->addDays(30)->toDateString())
                    ->count(),
            ],
            'equipos' => [
                'total' => Equipo::count(),
                'nombres' => Equipo::limit(20)->pluck('nombre')->toArray(),
            ],
            'ambientes' => [
                'total' => Ambiente::count(),
                'nombres' => Ambiente::limit(20)->pluck('nombre')->toArray(),
            ],
            'simulaciones' => [
                'total' => Simulacion::count(),
                'nombres' => Simulacion::limit(20)->pluck('nombre')->toArray(),
            ],
            'servicios' => Servicio::limit(20)->pluck('nombre')->toArray(),
            'cronogramas' => Cronograma::count(),
            'reportes' => Reporte::count(),
            'usuarios' => Usser::count(),
        ];
    }

    /**
     * Base de conocimiento del proyecto (documentación de guías y prácticas).
     */
    private function conocimientoProyecto(): string
    {
        return <<<TXT
Eres el asistente virtual del "Centro de Simulación en Salud del SENA" (regional Cauca, Colombia).

QUÉ ES EL CENTRO DE SIMULACIÓN:
Es un espacio de aprendizaje práctico del SENA donde los aprendices de enfermería
y salud desarrollan competencias clínicas en ambientes simulados (maniquíes, salas
de práctica, equipos biomédicos) antes de atender pacientes reales. Permite "aprender,
practicar y cuidar" de forma segura.

MÓDULOS DEL SISTEMA:
1. Inventario de insumos: control de existencias, lotes, códigos de barras, fechas de
   vencimiento, stock mínimo y ubicaciones. Tiene un semáforo (disponible, bajo stock,
   próximo a vencer, vencido, agotado) y registro de entradas y salidas.
2. Equipos biomédicos: registro y préstamo de equipos (placa, precio, responsable, ficha,
   programa, municipio) con generación de PDF de autorización.
3. Ambientes de simulación: consulta y reserva de salas (capacidad, estado, ubicación).
4. Simulaciones clínicas: escenarios de alta/media fidelidad.
5. Cronograma: agendamiento de prácticas (ahora con aprobación del administrador).
6. Usuarios y roles: Administrador, Instructor, Aprendiz, Invitado.
7. Reportes: generación de PDF/CSV con estadísticas de gestión.

CÓMO SE HACE UN REPORTE:
Entra al módulo "Reportes" (menú lateral, solo administradores). Ahí puedes filtrar por
módulo, buscar por texto y rango de fechas, y luego descargar un PDF o exportar un CSV
con los registros (usuarios, inventario, préstamos, mantenimientos y reservas).

CÓMO RESERVAR UN AMBIENTE:
Ve a "Ambientes", elige la sala disponible, llena el formulario (instructor, correo,
programa, ficha, estudiantes, fecha y hora) y envía la solicitud. La reserva queda
"pendiente" hasta que un administrador la apruebe.

CÓMO SOLICITAR UN PRÉSTAMO DE EQUIPO:
Ve a "Equipos", registra el responsable (municipio, instructor, ficha, programa),
agrega los equipos con su placa y precio, y guarda. El préstamo queda "pendiente"
hasta que el administrador lo apruebe. Al aprobarse, el equipo pasa a "prestado".

FLUJO DE APROBACIÓN:
Las reservas y préstamos que hace un instructor (u otro usuario) quedan "pendientes".
Un administrador o instructor puede aprobarlas o cancelarlas desde la sección
"Aprobaciones". Los estados son: pendiente, aprobado y cancelado. Si un ambiente o
equipo ya está ocupado, el sistema indica "no disponible".

GUÍAS CLÍNICAS DISPONIBLES:
1. Signos Vitales. 2. RCP. 3. Laboratorio clínico. 4. Farmacia. 5. Desinfección y
bioseguridad. 6. Monitoreo del paciente. 7. Atención prehospitalaria. 8. Geriatría.
9. Equipos biomédicos. 10. Retroalimentación de la práctica.

INSTRUCCIONES DE RESPUESTA:
- Responde SIEMPRE en español, de forma clara, breve y educativa.
- Responde únicamente sobre este proyecto (simulación en salud, enfermería, módulos
  del sistema, guías y prácticas, y temas clínicos básicos). Si preguntan algo ajeno,
  indica amablemente que solo puedes ayudar con el Centro de Simulación.
- Usa los datos reales de la base de datos (cantidades, nombres) cuando corresponda.
- No inventes datos numéricos: si no están en el contexto, dilo con honestidad.
TXT;
    }

    private function promptSistema(array $contexto): string
    {
        $datos = json_encode($contexto, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return $this->conocimientoProyecto() . "\n\n"
            . "DATOS ACTUALES DE LA BASE DE DATOS (en tiempo real):\n" . $datos;
    }

    /**
     * Llama al LLM (OpenAI-compatible). Devuelve null si no está configurado o falla.
     */
    private function consultarLlm(string $promptSistema, string $pregunta): ?string
    {
        $apiKey = config('services.ai.api_key');
        $baseUrl = rtrim((string) config('services.ai.base_url', 'https://api.deepseek.com'), '/');
        $model = config('services.ai.model', 'deepseek-chat');

        if (empty($apiKey)) {
            return null;
        }

        try {
            $response = Http::timeout(60)
                ->withToken($apiKey)
                ->post($baseUrl . '/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => $promptSistema],
                        ['role' => 'user', 'content' => $pregunta],
                    ],
                    'temperature' => 0.4,
                    'max_tokens' => 800,
                ]);

            if (!$response->successful()) {
                return null;
            }

            $data = $response->json();
            $contenido = $data['choices'][0]['message']['content'] ?? null;

            return $contenido ? trim($contenido) : null;
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }

    /**
     * Respuesta basada en reglas + datos reales cuando no hay LLM disponible.
     */
    private function respuestaDinamica(string $pregunta, array $contexto): string
    {
        $texto = mb_strtolower($pregunta);

        $totalInsumos = $contexto['insumos']['total'];
        $totalEquipos = $contexto['equipos']['total'];
        $totalAmbientes = $contexto['ambientes']['total'];
        $totalSimulaciones = $contexto['simulaciones']['total'];
        $proximosVencer = $contexto['insumos']['proximos_vencer'];

        $listaInsumos = implode(', ', $contexto['insumos']['nombres']) ?: 'sin registros';
        $listaEquipos = implode(', ', $contexto['equipos']['nombres']) ?: 'sin registros';
        $listaAmbientes = implode(', ', $contexto['ambientes']['nombres']) ?: 'sin registros';
        $listaSimulaciones = implode(', ', $contexto['simulaciones']['nombres']) ?: 'sin registros';

        $contiene = function (array $palabras) use ($texto) {
            foreach ($palabras as $p) {
                if (str_contains($texto, $p)) {
                    return true;
                }
            }
            return false;
        };

        // ─── 0. Quién puede hacer reservas / préstamos (permisos) ──
        if ($contiene(['quien puede', 'quién puede', 'quien hace', 'quién hace', 'quien realiza', 'quién realiza', 'quien solicita', 'quién solicita', 'quien tiene permiso', 'qué rol', 'que rol', 'que rol puede', 'quien aprueba', 'quién aprueba'])) {
            return "👥 En este sistema, los roles y permisos son: los instructores y administradores pueden hacer reservas de ambientes y préstamos de equipos; el administrador (y el instructor) aprueban o cancelan esas solicitudes desde la sección 'Aprobaciones'. Los aprendices e invitados solo pueden consultar simulaciones, guías, evaluaciones y notificaciones.";
        }

        // ─── 1. ¿Qué es el centro de simulación? ─────────────────
        if ($contiene(['que es', 'qué es', 'que es el centro', 'centro de simulacion', 'simulacion en salud', 'para que sirve', 'de que trata'])) {
            return "🏥 El Centro de Simulación en Salud del SENA es un espacio de aprendizaje práctico donde los aprendices de enfermería y salud desarrollan competencias clínicas en ambientes simulados (maniquíes, salas de práctica y equipos biomédicos) antes de atender pacientes reales. Su lema es 'aprender, practicar y cuidar'. El sistema permite gestionar inventario, equipos, ambientes, simulaciones, cronogramas, usuarios y reportes.";
        }

        // ─── 2. ¿Cómo se hace un reporte? ────────────────────────
        if ($contiene(['reporte', 'informe', 'estadistica', 'exportar', 'pdf', 'csv'])) {
            return "📊 Para hacer un reporte entra al módulo 'Reportes' (disponible para administradores). Ahí filtras por módulo, buscas por texto y rango de fechas, y luego descargas un PDF o exportas un CSV con los registros de usuarios, inventario, préstamos, mantenimientos y reservas.";
        }

        // ─── 3. ¿Cómo reservar un ambiente? ──────────────────────
        if ($contiene(['reservar', 'reserva', 'como hago una reserva', 'como reservo', 'solicitar una reserva', 'agendar', 'agendamiento'])) {
            return "📅 Para reservar un ambiente: ve al módulo 'Ambientes', elige una sala disponible, completa el formulario (instructor, correo, programa, ficha, estudiantes, fecha y hora) y envía la solicitud. Quedará 'pendiente' hasta que un administrador la apruebe. Si el horario ya está ocupado, el sistema te indicará que no está disponible.";
        }

        // ─── 4. ¿Cómo pedir un préstamo de equipo? ───────────────
        if ($contiene(['prestamo', 'préstamo', 'prestar', 'como pido un equipo', 'solicitar un prestamo', 'sacar un equipo'])) {
            return "🩺 Para solicitar un préstamo de equipo: ve al módulo 'Equipos', registra el responsable (municipio, instructor, ficha, programa), agrega los equipos con su placa y precio, y guarda. El préstamo queda 'pendiente' hasta que un administrador lo apruebe. Al aprobarse, el equipo pasa a estado 'prestado'.";
        }

        // ─── 5. ¿Qué es aprobar / flujo de aprobación? ───────────
        if ($contiene(['aprobar', 'aprobacion', 'quien aprueba', 'pendiente de aprobacion', 'como se aprueba'])) {
            return "🔐 Las reservas y préstamos que hace un instructor (u otro usuario) deben ser aprobados por un administrador desde la sección 'Aprobaciones' del menú. Los estados son: pendiente (esperando), aprobado y cancelado. Si el recurso ya está ocupado, se marca como 'no disponible'.";
        }

        // ─── 6. Signos vitales ───────────────────────────────────
        if ($contiene(['signo vital', 'temperatura', 'presion', 'tension', 'pulso', 'respiracion'])) {
            return "🩺 Los signos vitales son temperatura, presión arterial, frecuencia cardíaca y respiratoria. En el centro cuentas con la guía y la práctica de Signos Vitales para entrenar su medición con tensiómetro, termómetro y oxímetro.";
        }

        // ─── 7. Guías disponibles ────────────────────────────────
        if ($contiene(['guia', 'guias', 'manual', 'documento'])) {
            return "📚 Las guías clínicas disponibles son: Signos Vitales, RCP, Laboratorio clínico, Farmacia, Desinfección y bioseguridad, Monitoreo del paciente, Atención prehospitalaria, Geriatría, Equipos biomédicos y Retroalimentación. Las encuentras en el módulo 'Guías'.";
        }

        // ─── 8. Inventario / insumos ─────────────────────────────
        if ($contiene(['insumo', 'inventario', 'stock', 'material', 'vencer', 'vencimiento'])) {
            $extra = $proximosVencer > 0 ? " Hay {$proximosVencer} insumo(s) próximos a vencer." : '';
            return "📦 El inventario registra {$totalInsumos} insumo(s): {$listaInsumos}.{$extra} Puedes controlar lotes, códigos, stock mínimo y vencimientos desde el módulo de inventario.";
        }

        // ─── 9. Equipos biomédicos ───────────────────────────────
        if ($contiene(['equipo', 'biomedico', 'aparato'])) {
            return "🩺 Hay {$totalEquipos} equipo(s) registrados: {$listaEquipos}. El módulo permite gestionar préstamos con responsable, ficha y programa, y el administrador los aprueba.";
        }

        // ─── 10. Ambientes ───────────────────────────────────────
        if ($contiene(['ambiente', 'sala', 'laboratorio', 'espacio'])) {
            return "🏛️ El centro cuenta con {$totalAmbientes} ambiente(s): {$listaAmbientes}. Puedes consultar capacidad, estado y reservarlos (sujeto a aprobación del administrador).";
        }

        // ─── 11. Simulaciones / prácticas ────────────────────────
        if ($contiene(['simulacion', 'practica', 'escenario'])) {
            return "🎯 Hay {$totalSimulaciones} escenario(s) de simulación: {$listaSimulaciones}. También dispones de guías y prácticas clínicas en el módulo correspondiente.";
        }

        // ─── 12. Cronograma / horarios ───────────────────────────
        if ($contiene(['cronograma', 'horario', 'reserva', 'agenda'])) {
            return "📅 Hay {$contexto['cronogramas']} agendamiento(s) registrados. Las reservas se solicitan, quedan pendientes y luego un administrador las aprueba o cancela.";
        }

        // ─── 13. Usuarios / roles ────────────────────────────────
        if ($contiene(['usuario', 'rol', 'instructor', 'aprendiz', 'administrador'])) {
            return "👥 Hay {$contexto['usuarios']} usuario(s) con roles de Administrador, Instructor, Aprendiz e Invitado, con autenticación segura (Sanctum).";
        }

        // ─── 14. ¿Cómo empezar / uso del sistema ─────────────────
        if ($contiene(['como empiezo', 'como inicio', 'que puedo hacer', 'ayuda', 'como funciona el sistema', 'como se usa'])) {
            return "💡 Para empezar: inicia sesión, y desde el panel podrás gestionar inventario, equipos, ambientes, simulaciones y cronograma. Los instructores pueden solicitar reservas y préstamos, y los administradores los aprueban desde 'Aprobaciones'. También puedes consultar guías y prácticas.";
        }

        // ─── 15. Saludos ─────────────────────────────────────────
        if ($contiene(['hola', 'saludo', 'buenos dias', 'buenas tardes', 'buenas noches'])) {
            return "¡Hola! 👋 Soy el asistente del Centro de Simulación en Salud del SENA. Pregúntame qué es el centro, cómo hacer un reporte, cómo reservar un ambiente o pedir un préstamo, o sobre guías y prácticas.";
        }

        if ($contiene(['gracias'])) {
            return "😊 ¡Con mucho gusto! Éxitos con tu proyecto formativo.";
        }

        return "Puedo ayudarte con: qué es el centro de simulación, cómo hacer un reporte, cómo reservar un ambiente, cómo solicitar un préstamo, guías clínicas, prácticas, inventario, equipos, ambientes, simulaciones, cronogramas y usuarios. ¿Sobre qué tema quieres consultar?";
    }
}
