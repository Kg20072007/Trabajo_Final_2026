<?php

namespace Database\Seeders;

use App\Models\Ambiente;
use App\Models\Equipo;
use App\Models\Insumo;
use App\Models\Role;
use App\Models\Servicio;
use App\Models\Simulacion;
use App\Models\Usser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Roles ───────────────────────────────────────────────
        $admin = Role::firstOrCreate(['nombre_rol' => 'Administrador'], ['descripcion' => 'Acceso total al sistema']);
        $instructor = Role::firstOrCreate(['nombre_rol' => 'Instructor'], ['descripcion' => 'Gestiona prácticas y reservas']);
        $aprendiz = Role::firstOrCreate(['nombre_rol' => 'Aprendiz'], ['descripcion' => 'Participa en las prácticas']);
        $invitado = Role::firstOrCreate(['nombre_rol' => 'Invitado'], ['descripcion' => 'Acceso limitado']);

        // ─── Usuarios ────────────────────────────────────────────
        if (!Usser::where('correo', 'admin@sena.com')->exists()) {
            Usser::create([
                'nombre' => 'Administrador',
                'apellido' => 'SENA',
                'documento' => '1000000001',
                'correo' => 'admin@sena.com',
                'telefono' => '3000000000',
                'usuario' => 'admin',
                'password' => Hash::make('12345678'),
                'estado' => 'Activo',
                'role_id' => $admin->id,
                'profesion' => 'Administrador',
                'email_verified_at' => now(),
            ]);
        }

        if (!Usser::where('correo', 'instructor@sena.com')->exists()) {
            Usser::create([
                'nombre' => 'Instructor',
                'apellido' => 'Salud',
                'documento' => '1000000002',
                'correo' => 'instructor@sena.com',
                'telefono' => '3000000001',
                'usuario' => 'instructor',
                'password' => Hash::make('12345678'),
                'estado' => 'Activo',
                'role_id' => $instructor->id,
                'especialidad' => 'Cuidado crítico',
                'profesion' => 'Enfermero',
                'experiencia' => 5,
                'email_verified_at' => now(),
            ]);
        }

        if (!Usser::where('correo', 'invitado@sena.com')->exists()) {
            Usser::create([
                'nombre' => 'Invitado',
                'apellido' => 'SENA',
                'documento' => '1000000003',
                'correo' => 'invitado@sena.com',
                'telefono' => '3000000002',
                'usuario' => 'invitado',
                'password' => Hash::make('8492'),
                'estado' => 'Activo',
                'role_id' => $invitado->id,
                'email_verified_at' => now(),
            ]);
        }

        if (!Usser::where('correo', 'aprendiz@sena.com')->exists()) {
            Usser::create([
                'nombre' => 'Aprendiz',
                'apellido' => 'SENA',
                'documento' => '1000000004',
                'correo' => 'aprendiz@sena.com',
                'telefono' => '3000000003',
                'usuario' => 'aprendiz',
                'password' => Hash::make('12345678'),
                'estado' => 'Activo',
                'role_id' => $aprendiz->id,
                'ficha' => '3142101',
                'programa' => 'Enfermería',
                'trimestre' => 3,
                'email_verified_at' => now(),
            ]);
        }

        // ─── Servicios ───────────────────────────────────────────
        $servicios = [
            ['nombre' => 'Urgencias', 'descripcion' => 'Atención inicial de pacientes en situaciones de urgencia.'],
            ['nombre' => 'UCI', 'descripcion' => 'Cuidados intensivos y monitoreo de pacientes críticos.'],
            ['nombre' => 'Ginecobstetricia', 'descripcion' => 'Atención materno-infantil y manejo obstétrico.'],
        ];
        foreach ($servicios as $s) {
            Servicio::firstOrCreate(['nombre' => $s['nombre']], $s);
        }

        // ─── Ambientes ───────────────────────────────────────────
        $ambientes = [
            ['nombre' => 'Sala de Monitoreo Clínico', 'ubicacion' => 'Bloque de simulación · Sala 101', 'capacidad' => 10, 'estado' => 'Disponible', 'descripcion' => 'Espacio para practicar la valoración del paciente y el seguimiento de signos vitales.'],
            ['nombre' => 'Sala de Procedimientos', 'ubicacion' => 'Bloque de simulación · Sala 102', 'capacidad' => 12, 'estado' => 'Disponible', 'descripcion' => 'Ambiente para practicar procedimientos básicos y técnicas de enfermería.'],
            ['nombre' => 'Laboratorio de Enfermería', 'ubicacion' => 'Bloque de simulación · Sala 103', 'capacidad' => 15, 'estado' => 'En uso', 'descripcion' => 'Espacio de aprendizaje práctico para el desarrollo de competencias clínicas.'],
            ['nombre' => 'Sala de RCP', 'ubicacion' => 'Bloque de simulación · Sala 104', 'capacidad' => 8, 'estado' => 'Disponible', 'descripcion' => 'Ambiente para entrenamiento en reanimación cardiopulmonar.'],
        ];
        $ambienteIds = [];
        foreach ($ambientes as $a) {
            $ambienteIds[$a['nombre']] = Ambiente::firstOrCreate(['nombre' => $a['nombre']], $a)->id;
        }

        // ─── Equipos ─────────────────────────────────────────────
        $equipos = [
            ['nombre' => 'Camilla', 'placa' => 'EQ-001', 'precio' => 1200000, 'categoria' => 'Camilla', 'ambiente_id' => $ambienteIds['Sala de Monitoreo Clínico']],
            ['nombre' => 'Monitor multiparámetro', 'placa' => 'EQ-002', 'precio' => 4500000, 'categoria' => 'Monitor multiparámetro', 'ambiente_id' => $ambienteIds['Sala de Monitoreo Clínico']],
            ['nombre' => 'Desfibrilador', 'placa' => 'EQ-003', 'precio' => 6000000, 'categoria' => 'Desfibrilador', 'ambiente_id' => $ambienteIds['Sala de RCP']],
            ['nombre' => 'Bomba de infusión', 'placa' => 'EQ-004', 'precio' => 2800000, 'categoria' => 'Bomba de infusión', 'ambiente_id' => $ambienteIds['Sala de Procedimientos']],
        ];
        foreach ($equipos as $e) {
            Equipo::firstOrCreate(['placa' => $e['placa']], $e);
        }

        // ─── Insumos ─────────────────────────────────────────────
        $insumos = [
            ['nombre' => 'Guantes Talla M', 'categoria' => 'guantes', 'codigo_barras' => '7700000001', 'cantidad' => 100, 'stock_minimo' => 20, 'lote' => 'LOTE-001', 'fecha_vencimiento' => '2027-12-31', 'ubicacion' => 'Estante A - Canto 1'],
            ['nombre' => 'Jeringa 5ml', 'categoria' => 'jeringas', 'codigo_barras' => '7700000002', 'cantidad' => 200, 'stock_minimo' => 30, 'lote' => 'LOTE-002', 'fecha_vencimiento' => '2027-06-30', 'ubicacion' => 'Estante B - Cajón 3'],
            ['nombre' => 'Gasas estériles', 'categoria' => 'gasas', 'codigo_barras' => '7700000003', 'cantidad' => 150, 'stock_minimo' => 25, 'lote' => 'LOTE-003', 'fecha_vencimiento' => '2027-09-15', 'ubicacion' => 'Estante C - Gabinete Cura'],
            ['nombre' => 'Suero', 'categoria' => 'soluciones', 'codigo_barras' => '7700000004', 'cantidad' => 80, 'stock_minimo' => 15, 'lote' => 'LOTE-004', 'fecha_vencimiento' => '2026-11-30', 'ubicacion' => 'Zona de Soluciones - Estante D'],
            ['nombre' => 'Sonda vesical', 'categoria' => 'cateteres', 'codigo_barras' => '7700000005', 'cantidad' => 40, 'stock_minimo' => 10, 'lote' => 'LOTE-005', 'fecha_vencimiento' => '2027-03-20', 'ubicacion' => 'Estante E - Material Procedimientos'],
        ];
        foreach ($insumos as $i) {
            Insumo::firstOrCreate(['codigo_barras' => $i['codigo_barras']], $i);
        }

        // ─── Simulaciones ────────────────────────────────────────
        $simulaciones = [
            [
                'nombre' => 'Atención de Urgencias',
                'nivel' => 'Alta Fidelidad',
                'duracion' => '45 min',
                'participantes' => 'Hasta 8',
                'estado' => 'Disponible',
                'descripcion' => 'Simulación de manejo de trauma y reanimación avanzada.',
                'objetivo' => 'Fortalecer las competencias para la atención inicial de pacientes en urgencias.',
                'servicio_id' => Servicio::where('nombre', 'Urgencias')->value('id'),
                'ambiente_id' => $ambienteIds['Sala de RCP'],
            ],
            [
                'nombre' => 'Cuidados Intensivos (UCI)',
                'nivel' => 'Alta Fidelidad',
                'duracion' => '60 min',
                'participantes' => 'Hasta 6',
                'estado' => 'Disponible',
                'descripcion' => 'Monitoreo invasivo y manejo de ventilación mecánica.',
                'objetivo' => 'Desarrollar habilidades para el cuidado de pacientes en estado crítico.',
                'servicio_id' => Servicio::where('nombre', 'UCI')->value('id'),
                'ambiente_id' => $ambienteIds['Sala de Monitoreo Clínico'],
            ],
            [
                'nombre' => 'Ginecobstetricia',
                'nivel' => 'Media Fidelidad',
                'duracion' => '50 min',
                'participantes' => 'Hasta 8',
                'estado' => 'Disponible',
                'descripcion' => 'Prácticas de atención de parto normal y manejo de complicaciones neonatales.',
                'objetivo' => 'Fortalecer habilidades de atención materno-infantil.',
                'servicio_id' => Servicio::where('nombre', 'Ginecobstetricia')->value('id'),
                'ambiente_id' => $ambienteIds['Sala de Procedimientos'],
            ],
        ];
        foreach ($simulaciones as $s) {
            Simulacion::firstOrCreate(['nombre' => $s['nombre']], $s);
        }
    }
}
