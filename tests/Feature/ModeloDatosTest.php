<?php

namespace Tests\Feature;

use App\Models\Clase;
use App\Models\Entrega;
use App\Models\Opcion;
use App\Models\Respuesta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Comprueba el modelo de datos v3 con los datos de prueba del seeder. */
class ModeloDatosTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_el_seeder_crea_los_usuarios_de_prueba(): void
    {
        $this->assertSame(7, User::count());
        $this->assertTrue(User::where('usuario', 'LeonAzul42')->first()->esMenorDe14());
        $this->assertTrue(User::where('usuario', 'profe.ruiz')->first()->esProfesor());
    }

    public function test_el_ranking_suma_los_puntos_ganados(): void
    {
        $ranking = Clase::find(1)->ranking();

        $this->assertSame([
            ['alias' => 'Ana', 'puntos' => 27],
            ['alias' => 'Sara', 'puntos' => 20],
            ['alias' => 'Marco', 'puntos' => 12],
        ], $ranking->all());
    }

    public function test_el_saldo_descuenta_canjes_pendientes_y_aprobados(): void
    {
        $this->assertSame(12, User::where('usuario', 'ana.garcia')->first()->getSaldo(1));
        $this->assertSame(5, User::where('usuario', 'sara.perez')->first()->getSaldo(1));
    }

    public function test_la_nota_final_nunca_pasa_de_10(): void
    {
        $entrega = Entrega::find(1);
        $this->assertSame(8.0, $entrega->getNotaFinal());

        $entrega->bonus_aplicado = 3;
        $this->assertSame(10.0, $entrega->getNotaFinal());
    }

    public function test_la_respuesta_correcta_suma_extra_por_rapidez(): void
    {
        // Pregunta de 20 s contestada en 6 s: 10 + extra 4
        $this->assertSame(14, Respuesta::where('intento_id', 1)->where('pregunta_id', 1)->first()->calcularPuntos());
    }

    public function test_es_correcta_no_se_envia_al_navegador(): void
    {
        $this->assertArrayNotHasKey('es_correcta', Opcion::find(2)->toArray());
    }

    public function test_un_alumno_se_une_a_una_clase_con_el_codigo(): void
    {
        $marco = User::where('usuario', 'marco.lopez')->first();
        $clase = $marco->unirseAClase('len4ab');

        $this->assertSame(2, $clase->id);
        $this->assertTrue($marco->clases()->whereKey(2)->exists());
    }
}
