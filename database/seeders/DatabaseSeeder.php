<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Datos de prueba de Educate (los mismos que educate_v3.sql).
 * Solo para desarrollo, nunca en produccion.
 *
 *   Adultos y alumnos con email -> contrasena: Educate2026!
 *   Alumno menor (LeonAzul42)   -> PIN:        1234
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ahora = now();
        $hoy = today();
        $clave = Hash::make('Educate2026!');
        $pin = Hash::make('1234');

        // ---------- Personas ----------
        $usuario = fn ($id, $rol, $usuario, $alias, $nombre, $email, $password, $anio = null, $creadoPor = null) => [
            'id' => $id, 'rol' => $rol, 'usuario' => $usuario, 'alias' => $alias, 'nombre' => $nombre,
            'email' => $email, 'email_verified_at' => $email ? $ahora : null, 'password' => $password,
            'anio_nacimiento' => $anio, 'creado_por' => $creadoPor, 'activo' => true,
            'created_at' => $ahora, 'updated_at' => $ahora,
        ];

        DB::table('users')->insert([
            $usuario(1, 'admin', 'admin', 'Admin', 'Administrador', 'admin@educate.test', $clave),
            $usuario(2, 'profesor', 'profe.ruiz', 'Profe Ruiz', 'Carmen Ruiz', 'cruiz@educate.test', $clave),
            $usuario(3, 'profesor', 'profe.gomez', 'Profe Gomez', 'Pablo Gomez', 'pgomez@educate.test', $clave),
            $usuario(4, 'alumno', 'ana.garcia', 'Ana', 'Ana Garcia', 'ana@educate.test', $clave, 2009),
            $usuario(5, 'alumno', 'marco.lopez', 'Marco', 'Marco Lopez', 'marco@educate.test', $clave, 2010),
            $usuario(6, 'alumno', 'sara.perez', 'Sara', 'Sara Perez', 'sara@educate.test', $clave, 2009),
            // LeonAzul42 es menor de 14: lo dio de alta el profesor 3 y tiene consentimiento
            $usuario(7, 'alumno', 'LeonAzul42', 'LeonAzul', 'Leo', null, $pin, 2016, 3),
        ]);

        DB::table('perfiles_alumno')->insert([
            ['usuario_id' => 4, 'curso' => '1 Bachillerato', 'preferencias_apoyo' => null],
            ['usuario_id' => 5, 'curso' => '1 Bachillerato', 'preferencias_apoyo' => json_encode(['fuente' => 'legible', 'modo_foco' => true, 'animaciones' => false])],
            ['usuario_id' => 6, 'curso' => '1 Bachillerato', 'preferencias_apoyo' => null],
            ['usuario_id' => 7, 'curso' => '4 Primaria', 'preferencias_apoyo' => null],
        ]);

        DB::table('consentimientos')->insert([
            ['alumno_id' => 7, 'registrado_por' => 3, 'tipo' => 'registro', 'version_texto' => 'v1.0', 'fecha' => $ahora],
        ]);

        // ---------- Classroom ----------
        DB::table('clases')->insert([
            ['id' => 1, 'nombre' => '1B Bachillerato - Matematicas', 'profesor_id' => 2, 'codigo_acceso' => 'K7P4QX', 'fecha_creacion' => $ahora],
            ['id' => 2, 'nombre' => '4A Primaria - Lengua', 'profesor_id' => 3, 'codigo_acceso' => 'LEN4AB', 'fecha_creacion' => $ahora],
        ]);

        DB::table('matriculas')->insert([
            ['clase_id' => 1, 'alumno_id' => 4, 'fecha' => $ahora],
            ['clase_id' => 1, 'alumno_id' => 5, 'fecha' => $ahora],
            ['clase_id' => 1, 'alumno_id' => 6, 'fecha' => $ahora],
            ['clase_id' => 2, 'alumno_id' => 7, 'fecha' => $ahora],
        ]);

        DB::table('tareas')->insert([
            ['id' => 1, 'clase_id' => 1, 'titulo' => 'Derivadas: ejercicios 1 a 10', 'descripcion' => 'Resuelve los diez ejercicios de la pagina 52.', 'fecha_creacion' => $ahora, 'fecha_limite' => $hoy->copy()->subDays(2), 'admite_bonus' => true, 'bonus_max' => 0.50],
            ['id' => 2, 'clase_id' => 1, 'titulo' => 'Problemas de integrales', 'descripcion' => 'Resuelve los problemas 3, 4 y 5.', 'fecha_creacion' => $ahora, 'fecha_limite' => $hoy->copy()->addDays(3), 'admite_bonus' => false, 'bonus_max' => 0],
            ['id' => 3, 'clase_id' => 2, 'titulo' => 'Lectura: El pequeno robot', 'descripcion' => 'Lee el cuento y escribe dos frases sobre el.', 'fecha_creacion' => $ahora, 'fecha_limite' => $hoy->copy()->addDays(5), 'admite_bonus' => false, 'bonus_max' => 0],
        ]);

        // Una revisada con nota, una entregada sin revisar y dos pendientes
        DB::table('entregas')->insert([
            ['id' => 1, 'tarea_id' => 1, 'alumno_id' => 4, 'estado' => 'revisada', 'fecha_entrega' => $ahora->copy()->subDays(3), 'contenido' => 'f(x)=x^2, derivada: 2x ...', 'nota' => 8.00, 'bonus_aplicado' => 0],
            ['id' => 2, 'tarea_id' => 1, 'alumno_id' => 5, 'estado' => 'entregada', 'fecha_entrega' => $ahora->copy()->subDay(), 'contenido' => 'Ejercicio 1: 2x ...', 'nota' => null, 'bonus_aplicado' => 0],
            ['id' => 3, 'tarea_id' => 2, 'alumno_id' => 4, 'estado' => 'pendiente', 'fecha_entrega' => null, 'contenido' => null, 'nota' => null, 'bonus_aplicado' => 0],
            ['id' => 4, 'tarea_id' => 3, 'alumno_id' => 7, 'estado' => 'pendiente', 'fecha_entrega' => null, 'contenido' => null, 'nota' => null, 'bonus_aplicado' => 0],
        ]);

        // ---------- Actividades (una de cada tipo; la 4 y la 5 son borradores) ----------
        $actividad = fn ($id, $clase, $tipo, $titulo, $descripcion, $publicada) => [
            'id' => $id, 'clase_id' => $clase, 'tipo' => $tipo, 'titulo' => $titulo,
            'descripcion' => $descripcion, 'publicada' => $publicada, 'fecha_creacion' => $ahora,
        ];
        DB::table('actividades')->insert([
            $actividad(1, 1, 'opcion_multiple', 'Repaso de derivadas', 'Test rapido de derivadas basicas.', true),
            $actividad(2, 1, 'verdadero_falso', 'Verdadero o falso: limites', null, true),
            $actividad(3, 1, 'ordenar', 'Ordena la regla de la cadena', null, true),
            $actividad(4, 1, 'emparejar', 'Funciones y sus derivadas', null, false),
            $actividad(5, 1, 'completar_huecos', 'Completa las derivadas', null, false),
            $actividad(6, 2, 'opcion_multiple', 'Comprension: El pequeno robot', null, true),
        ]);

        DB::table('preguntas')->insert([
            ['id' => 1, 'actividad_id' => 1, 'enunciado' => 'Cual es la derivada de x^2?', 'orden' => 1, 'tiempo_limite_s' => 20, 'config' => null],
            ['id' => 2, 'actividad_id' => 1, 'enunciado' => 'Cual es la derivada de sen(x)?', 'orden' => 2, 'tiempo_limite_s' => 20, 'config' => null],
            ['id' => 3, 'actividad_id' => 2, 'enunciado' => 'El limite de 1/x cuando x tiende a infinito es 0.', 'orden' => 1, 'tiempo_limite_s' => 15, 'config' => null],
            ['id' => 4, 'actividad_id' => 3, 'enunciado' => 'Ordena los pasos para derivar (x^2+1)^3.', 'orden' => 1, 'tiempo_limite_s' => null,
                'config' => json_encode(['elementos' => ['Identificar la funcion externa y la interna', 'Derivar la funcion externa', 'Multiplicar por la derivada de la interna', 'Simplificar']])],
            ['id' => 5, 'actividad_id' => 4, 'enunciado' => 'Empareja cada funcion con su derivada.', 'orden' => 1, 'tiempo_limite_s' => null,
                'config' => json_encode(['pares' => [['x^2', '2x'], ['sen(x)', 'cos(x)'], ['e^x', 'e^x']]])],
            ['id' => 6, 'actividad_id' => 5, 'enunciado' => 'La derivada de x^3 es {1}x^2.', 'orden' => 1, 'tiempo_limite_s' => null,
                'config' => json_encode(['huecos' => [['3', 'tres']]])],
            ['id' => 7, 'actividad_id' => 6, 'enunciado' => 'Como se llama el robot del cuento?', 'orden' => 1, 'tiempo_limite_s' => 20, 'config' => null],
        ]);

        $opcion = fn ($id, $pregunta, $texto, $correcta, $orden) => [
            'id' => $id, 'pregunta_id' => $pregunta, 'texto' => $texto, 'es_correcta' => $correcta, 'orden' => $orden,
        ];
        DB::table('opciones')->insert([
            $opcion(1, 1, 'x', false, 1), $opcion(2, 1, '2x', true, 2), $opcion(3, 1, 'x^2', false, 3),
            $opcion(4, 2, 'cos(x)', true, 1), $opcion(5, 2, '-cos(x)', false, 2), $opcion(6, 2, 'tan(x)', false, 3),
            $opcion(7, 3, 'Verdadero', true, 1), $opcion(8, 3, 'Falso', false, 2),
            $opcion(9, 7, 'Bolt', true, 1), $opcion(10, 7, 'Max', false, 2), $opcion(11, 7, 'Pixel', false, 3),
        ]);

        // Ana (intento 1) y Marco (intento 2) hacen la actividad 1; Ana la repite (3) sin puntos
        $haceDosDias = $ahora->copy()->subDays(2);
        $ayer = $ahora->copy()->subDay();
        $haceUnaHora = $ahora->copy()->subHour();

        DB::table('intentos')->insert([
            ['id' => 1, 'actividad_id' => 1, 'alumno_id' => 4, 'numero_intento' => 1, 'inicio' => $haceDosDias, 'fin' => $haceDosDias->copy()->addSeconds(40), 'aciertos' => 2, 'puntos_obtenidos' => 27, 'cuenta_para_puntos' => true],
            ['id' => 2, 'actividad_id' => 1, 'alumno_id' => 5, 'numero_intento' => 1, 'inicio' => $ayer, 'fin' => $ayer->copy()->addSeconds(35), 'aciertos' => 1, 'puntos_obtenidos' => 12, 'cuenta_para_puntos' => true],
            ['id' => 3, 'actividad_id' => 1, 'alumno_id' => 4, 'numero_intento' => 2, 'inicio' => $haceUnaHora, 'fin' => $haceUnaHora->copy()->addSeconds(30), 'aciertos' => 2, 'puntos_obtenidos' => 0, 'cuenta_para_puntos' => false],
        ]);

        $respuesta = fn ($intento, $pregunta, $opcionId, $correcta, $puntos, $servida, $segundos) => [
            'intento_id' => $intento, 'pregunta_id' => $pregunta, 'respuesta' => json_encode(['opcion_id' => $opcionId]),
            'es_correcta' => $correcta, 'puntos' => $puntos, 'servida_en' => $servida, 'respondida_en' => $servida->copy()->addSeconds($segundos),
        ];
        DB::table('respuestas')->insert([
            $respuesta(1, 1, 2, true, 14, $haceDosDias, 6),
            $respuesta(1, 2, 4, true, 13, $haceDosDias->copy()->addSeconds(10), 8),
            $respuesta(2, 1, 2, true, 12, $ayer, 9),
            $respuesta(2, 2, 5, false, 0, $ayer->copy()->addSeconds(12), 8),
            $respuesta(3, 1, 2, true, 0, $haceUnaHora, 5),
            $respuesta(3, 2, 4, true, 0, $haceUnaHora->copy()->addSeconds(8), 7),
        ]);

        // ---------- Puntos y tienda ----------
        DB::table('puntuaciones')->insert([
            ['alumno_id' => 4, 'clase_id' => 1, 'origen' => 'actividad', 'intento_id' => 1, 'motivo' => 'Repaso de derivadas', 'puntos' => 27, 'fecha' => $haceDosDias],
            ['alumno_id' => 5, 'clase_id' => 1, 'origen' => 'actividad', 'intento_id' => 2, 'motivo' => 'Repaso de derivadas', 'puntos' => 12, 'fecha' => $ayer],
            ['alumno_id' => 6, 'clase_id' => 1, 'origen' => 'ajuste', 'intento_id' => null, 'motivo' => 'Participacion en clase', 'puntos' => 20, 'fecha' => $ayer],
        ]);

        DB::table('recompensas')->insert([
            ['id' => 1, 'clase_id' => 1, 'nombre' => 'Entregar un dia mas tarde', 'descripcion' => 'Un dia extra en una tarea a elegir.', 'coste' => 25, 'tipo' => 'privilegio', 'tarea_id' => null, 'bonus_nota' => null, 'stock' => 5, 'activa' => true],
            ['id' => 2, 'clase_id' => 1, 'nombre' => 'Elegir sitio en clase', 'descripcion' => 'Elige tu sitio durante una semana.', 'coste' => 15, 'tipo' => 'privilegio', 'tarea_id' => null, 'bonus_nota' => null, 'stock' => null, 'activa' => true],
            ['id' => 3, 'clase_id' => 1, 'nombre' => 'Bonus +0,5 en Derivadas', 'descripcion' => 'Suma 0,5 a la nota de la tarea 1.', 'coste' => 40, 'tipo' => 'bonus_nota', 'tarea_id' => 1, 'bonus_nota' => 0.50, 'stock' => null, 'activa' => true],
        ]);

        // Saldo: Ana 27-15 = 12 (canje aprobado). Sara 20-15 = 5 (el pendiente cuenta como gastado)
        DB::table('canjes')->insert([
            ['recompensa_id' => 2, 'alumno_id' => 4, 'coste_pagado' => 15, 'estado' => 'aprobado', 'fecha' => $ayer, 'resuelto_en' => $haceUnaHora, 'nota_profesor' => 'Vale, sitio junto a la ventana.'],
            ['recompensa_id' => 2, 'alumno_id' => 6, 'coste_pagado' => 15, 'estado' => 'pendiente', 'fecha' => $ahora, 'resuelto_en' => null, 'nota_profesor' => null],
        ]);

        DB::table('notificaciones')->insert([
            ['usuario_id' => 2, 'tipo' => 'canje_pendiente', 'mensaje' => 'Sara ha canjeado "Elegir sitio en clase".', 'leida' => false, 'fecha' => $ahora],
            ['usuario_id' => 4, 'tipo' => 'canje_resuelto', 'mensaje' => 'Tu canje "Elegir sitio en clase" ha sido aprobado.', 'leida' => false, 'fecha' => $ahora],
            ['usuario_id' => 5, 'tipo' => 'actividad_nueva', 'mensaje' => 'Nueva actividad: "Ordena la regla de la cadena".', 'leida' => false, 'fecha' => $ahora],
        ]);
    }
}
