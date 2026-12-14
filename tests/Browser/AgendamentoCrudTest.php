<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AgendamentoCrudTest extends DuskTestCase
{
    /**
     * A Dusk test example.
     */
    public function test_example(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                ->clickLink('Entrar')
                ->waitForText('Usuário')
                ->type('#loginUsuario', '111111')
                ->press('Login')
                ->assertSee('Sair')
                ->pause(1000)
               
                // Create Agendamento
                ->visit('/agendamentos/create')
                ->assertSee('Novo')
                ->typeSlowly('codpes', '17051993')
                ->type('#sala', 'sala dos Professores (114) - Prédio da Administração da FFLCH/USP')
                ->typeSlowly('#data', '30/12/2026')
                ->typeSlowly('#horario', '14:00')
                ->press('Agendar Defesa')
                ->pause(1000)
                ->assertSee('tese')
                ->pause(900)
                
                // Update Agendamento
                ->clickLink('Editar Defesa')
                ->pause(1000)
                ->assertSee('Alteração')
                ->clear('#sala')
                ->typeSlowly('#sala', 'Sala 1031 - Edifício de Filosofia e Ciências Sociais da FFCLH/USP')
                ->clear('#data')
                ->typeSlowly('#data', '31/12/2026')
                ->clear('#horario')
                ->typeSlowly('#horario', '15:00')
                ->press('Alterar Defesa')
                ->pause(1000)
                ->assertSee('tese')

                // Delete Agendamento
                ->press('Apagar')
                ->acceptDialog()
                ->assertSee('Nome')
                ->pause(1000);

        });
    }
}