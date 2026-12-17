<?php
// Em routes/web.php: require __DIR__.'/triumphus.php'; (mantenha também require __DIR__.'/auth.php' do Breeze)
use App\Http\Controllers\Admin\{CardController, UserController, ChampionshipController, GalleryController, GameController, GameEventController, PlayerController, TeamController};
use App\Http\Controllers\{AccountController, FavoriteController, PublicController, VoteController};
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/campeonatos/{championship}', [PublicController::class, 'championship'])->name('championships.show');
Route::get('/campeonatos/{championship}/grafico', [PublicController::class, 'chart'])->name('championships.chart');
Route::get('/times', [PublicController::class, 'teams'])->name('teams.index');
Route::get('/jogos', [PublicController::class, 'games'])->name('games.index');
Route::get('/jogadores', [PublicController::class, 'players'])->name('players.index');
Route::get('/times/{team}', [PublicController::class, 'team'])->name('teams.show');
Route::get('/busca', [PublicController::class, 'search'])->name('search');
Route::get('/premios', [PublicController::class, 'awards'])->name('awards.index');
Route::get('/jogos/{game}', [PublicController::class, 'game'])->name('games.show');
Route::get('/ao-vivo', [PublicController::class, 'live'])->name('live.index');
Route::get('/ao-vivo/json', [PublicController::class, 'liveJson'])->name('live.json');

// Usuário comum (logado)
Route::middleware('auth')->group(function () {
    Route::post('/times/{team}/seguir', [FavoriteController::class, 'toggle'])->name('teams.follow');
    Route::get('/minha-conta', [AccountController::class, 'dashboard'])->name('account.dashboard');
    Route::post('/jogos/{game}/votar', [VoteController::class, 'store'])->middleware('throttle:10,1')->name('games.vote');
});

// Administrador
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [ChampionshipController::class, 'dashboard'])->name('dashboard');

    Route::get('cards', [CardController::class, 'index'])->name('cards.index');
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');

    Route::get('teams', [TeamController::class, 'indexAll'])->name('teams.index');
    Route::get('teams/create', [TeamController::class, 'createAll'])->name('teams.create');
    Route::post('teams', [TeamController::class, 'storeDirect'])->name('teams.store');
    Route::get('teams/{team}/edit', [TeamController::class, 'edit'])->name('teams.edit');
    Route::match(['put', 'patch'], 'teams/{team}', [TeamController::class, 'update'])->name('teams.update');
    Route::delete('teams/{team}', [TeamController::class, 'destroy'])->name('teams.destroy');

    Route::get('players', [PlayerController::class, 'indexAll'])->name('players.index');
    Route::get('players/create', [PlayerController::class, 'createAll'])->name('players.create');
    Route::post('players', [PlayerController::class, 'storeDirect'])->name('players.store');
    Route::get('players/{player}/edit', [PlayerController::class, 'edit'])->name('players.edit');
    Route::match(['put', 'patch'], 'players/{player}', [PlayerController::class, 'update'])->name('players.update');
    Route::delete('players/{player}', [PlayerController::class, 'destroy'])->name('players.destroy');

    Route::get('games', [GameController::class, 'indexAll'])->name('games.index');
    Route::get('games/{game}/live', [GameController::class, 'live'])->name('games.live');
    Route::post('games/{game}/live/start', [GameController::class, 'start'])->name('games.live.start');
    Route::post('games/{game}/live/control', [GameController::class, 'control'])->name('games.live.control');
    Route::post('games/{game}/live/score', [GameController::class, 'adjustScore'])->name('games.live.score');
    Route::post('games/{game}/live/finish', [GameController::class, 'finish'])->name('games.live.finish');

    Route::resource('championships', ChampionshipController::class)->except('show');
    Route::post('championships/{championship}/chaveamento', [ChampionshipController::class, 'bracket'])->name('championships.bracket');
    Route::resource('championships.teams', TeamController::class)->shallow()->except('show');
    Route::resource('teams.players', PlayerController::class)->shallow()->except('show');
    Route::resource('championships.games', GameController::class)->shallow()->except(['show', 'create']);
    Route::post('games/{game}/eventos', [GameEventController::class, 'store'])->name('games.events.store');
    Route::delete('eventos/{event}', [GameEventController::class, 'destroy'])->name('events.destroy');
    Route::resource('championships.gallery', GalleryController::class)->shallow()->only(['index', 'store', 'destroy']);
});
