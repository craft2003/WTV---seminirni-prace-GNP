<?php

namespace Tests\Feature;

use App\Models\Champion;
use App\Models\GameRound;
use Database\Seeders\ChampionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChampionGameTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_round_counts_valid_guesses_once_and_shows_champion_statistics(): void
    {
        $this->seed(ChampionSeeder::class);
        $answer = Champion::where('name', 'Aatrox')->firstOrFail();
        $round = GameRound::create(['champion_id' => $answer->id]);
        $this->withSession(['round_id' => $round->id]);

        $this->post(route('game.start'))->assertRedirect(route('home'));
        $this->assertDatabaseCount('game_rounds', 1);

        $this->post(route('game.guess'), ['round_id' => $round->id, 'champion' => 'Neznámá'])
            ->assertSessionHasErrors('champion');
        $this->post(route('game.guess'), ['round_id' => $round->id, 'champion' => 'Alistar'])
            ->assertRedirect(route('home'));
        $this->get(route('home'))->assertOk()
            ->assertSee('Částečná shoda')
            ->assertSee('Hledaná postava vyšla později');
        $this->post(route('game.guess'), ['round_id' => $round->id, 'champion' => 'Alistar'])
            ->assertSessionHasErrors('champion');

        $this->post(route('game.guess'), ['round_id' => $round->id, 'champion' => 'aatrox'])
            ->assertRedirect(route('home'))
            ->assertSessionHas('results', [2]);
        $this->post(route('game.guess'), ['round_id' => $round->id, 'champion' => 'Aatrox'])
            ->assertSessionHas('results', [2]);
        $this->assertDatabaseHas('game_rounds', ['id' => $round->id, 'attempts' => 2]);

        $this->get(route('home'))->assertOk()->assertSee('Hrát další kolo');
        $this->get(route('champion.show', $answer->id))->assertOk()->assertSee('2,0')->assertSee('img/Aatrox.png');
        $this->get(route('catalog'))->assertOk()->assertSee('Aatrox');
        $this->post(route('game.start'), ['round_id' => $round->id])->assertRedirect(route('home'));
        $this->assertDatabaseCount('game_rounds', 2);
        $this->assertNotEquals($answer->id, GameRound::latest('id')->first()->champion_id);
    }
}
