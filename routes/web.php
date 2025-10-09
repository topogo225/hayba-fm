<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArticleInteractionController;
use App\Http\Controllers\Dashboard\AbonneController;
use App\Http\Controllers\Dashboard\AbonnementController;
use App\Http\Controllers\Dashboard\ArticleController;
use App\Http\Controllers\Dashboard\AudioController;
use App\Http\Controllers\Dashboard\AuthController;
use App\Http\Controllers\Dashboard\CommentController;
use App\Http\Controllers\Dashboard\DonController;
use App\Http\Controllers\Dashboard\EmployeController;
use App\Http\Controllers\Dashboard\HistoriqueController;
use App\Http\Controllers\Dashboard\NewsletterController;
use App\Http\Controllers\Dashboard\PartenaireController;
use App\Http\Controllers\Dashboard\PodcastController;
use App\Http\Controllers\Dashboard\PubliciteController;
use App\Http\Controllers\Dashboard\RadioController;
use App\Http\Controllers\Dashboard\SondageController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\VideoController;
use App\Http\Controllers\Devis\DevisController;
use App\Http\Controllers\User\UserActualiteController;
use App\Http\Controllers\User\UserArticleController;
use App\Http\Controllers\User\UserAudioController;
use App\Http\Controllers\User\UserCommentController;
use App\Http\Controllers\User\UserContactController;
use App\Http\Controllers\User\UserContentController;
use App\Http\Controllers\User\UserContributionController;
use App\Http\Controllers\User\UserDonController;
use App\Http\Controllers\User\UserNewsletterController;
use App\Http\Controllers\User\UserPartenaireController;
use App\Http\Controllers\User\UserPodcastsController;
use App\Http\Controllers\User\UserSearchController;
use App\Http\Controllers\User\UserSondageController;
use App\Models\ArticleInteraction;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*
|--------------------------------------------------------------------------
| Automatic newletter Routes
|--------------------------------------------------------------------------
|
*/
Route::post('/newsletters/{newsletter}/send', [NewsletterController::class, 'send'])->name('newsletters.send');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
|
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('dashboard/')->name('dashboard.')->group(function () {
    
    // Gestion des utilisateurs
    Route::get('users', [UserController::class, 'index'])->name("users");
    Route::get('employes', [EmployeController::class, 'index'])->name("employes");
    Route::get('Listemployes', [EmployeController::class, 'list'])->name("employes.list");
    Route::post('employes', [EmployeController::class, 'store'])->name("employes.store");
    Route::get('abonnes', [AbonneController::class, 'index'])->name('abonnes');
    Route::get('abonnements', [AbonnementController::class, 'index'])->name("abonnements");

    // Gestion partenaires
    Route::get('partenaires', [PartenaireController::class, 'index'])->name("partenaires.index");
    Route::get('partenairesList', [PartenaireController::class, 'list'])->name("partenaires.list");
    Route::post('partenaires', [PartenaireController::class, 'store'])->name("partenaires.store");
    Route::post('partenaires/{partenaire}', [PartenaireController::class, 'destroy'])->name("partenaires.delete");
    Route::get('partenaires/{partenaire}/edit', [PartenaireController::class, 'edit'])->name("partenaires.edit");
    Route::put('partenaires/{partenaire}', [PartenaireController::class, 'update'])->name("partenaires.update");

    // gestion publicité
    Route::get('publicites', [PubliciteController::class, 'index'])->name("publicites.index");
    Route::get('publicitesList', [PubliciteController::class, 'list'])->name("publicites.list");
    Route::post('publicites', [PubliciteController::class, 'store'])->name("publicites.store");
    Route::get('publicites/{publicite}/show', [PubliciteController::class, 'store'])->name("publicites.show");
    Route::get('publicites/{publicite}/edit', [PubliciteController::class, 'store'])->name("publicites.edit");
    Route::delete('publicites/{publicite}', [PubliciteController::class, 'destroy'])->name("publicites.delete");


    Route::get('dons', [DonController::class, 'index'])->name("dons");

    // Historique et rapports
    Route::get('historique', [HistoriqueController::class, 'index'])->name('historique');
});


Route::middleware(['auth', 'role:admin,employe'])->prefix('dashboard/')->name('dashboard.')->group(function () {

    // Gestion du contenu
    Route::get('articles', [ArticleController::class, 'index'])->name("articles.index");
    Route::get('listArticles', [ArticleController::class, 'list'])->name("articles.list");
    Route::get('articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

    // Gestion des vidéos
    Route::get('videos', [VideoController::class, 'index'])->name('videos.index'); 
    Route::get('listVideo', [VideoController::class, 'list'])->name('videos.list'); 
    Route::get('videos/create', [VideoController::class, 'create'])->name('videos.create'); 
    Route::post('videos', [VideoController::class, 'store'])->name('videos.store'); 
    Route::get('videos/{video}/edit', [VideoController::class, 'edit'])->name('videos.edit'); 
    Route::put('videos/{video}', [VideoController::class, 'update'])->name('videos.update'); 
    Route::delete('videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy'); 

    // Gestion des audios
    Route::get('audios', [AudioController::class, 'index'])->name("audios.index");
    Route::get('listAudio', [AudioController::class, 'list'])->name("audios.list");
    Route::get('audios/create', [AudioController::class, 'create'])->name('audios.create'); 
    Route::post('audios', [AudioController::class, 'store'])->name('audios.store');  
    Route::get('audios/{audio}/edit', [AudioController::class, 'edit'])->name('audios.edit'); 
    Route::put('audios/{audio}', [AudioController::class, 'update'])->name('audios.update'); 
    Route::delete('audios/{audio}', [AudioController::class, 'destroy'])->name('audios.destroy'); 


    // Gestion des radios
    Route::get('podcasts', [PodcastController::class, 'index'])->name("podcasts");

    // Interactions
    Route::get('comments', [CommentController::class, 'index'])->name("comments");

    // gestion des sondages
    Route::get('sondage', [SondageController::class, 'index'])->name('sondage.index');
    Route::get('Listsondage', [SondageController::class, 'list'])->name('sondage.list');
    Route::post('sondage', [SondageController::class, 'store'])->name('sondage.store');
    Route::delete('sondage/{sondage}', [SondageController::class, 'destroy'])->name('sondage.delete');

    // Gestion des newsletters
    Route::get('newsletter', [NewsletterController::class, 'index'])->name('newsletters.index');
    Route::get('newsletterList', [NewsletterController::class, 'list'])->name('newsletters.list');
    Route::post('newsletter', [NewsletterController::class, 'store'])->name('newsletters.store');
    Route::delete('newsletter/{newsletter}', [NewsletterController::class, 'destroy'])->name('newsletters.delete');
});

/*
|--------------------------------------------------------------------------
| user Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [UserContentController::class, 'index'])->name('user.index');

// Newsletter
Route::post('/newsletter', [UserNewsletterController::class, 'store'])->name('user.newsletter');

// Actualités
Route::get('/actualites', [UserActualiteController::class, 'index'])->name('user.actualites');
Route::get('/actualites/{slug}', [UserActualiteController::class, 'show'])->name('user.actualites.show');

// Sondage lié à une actualité
Route::post('/actualites/{slug}/sondage', [UserSondageController::class, 'store'])->name('user.sondage');

// Commentaires
Route::post('/commentaires', [UserCommentController::class, 'store'])->name('user.comments');
Route::delete('/commentaires/{comment}', [UserCommentController::class, 'delete'])->name('user.comments.delete');

// À propos
Route::get('/a-propos', function () {
    return view('user.about.index');
})->name('user.about');

// podcasts
Route::get('/audios', [UserPodcastsController::class, 'AudioPodcasts'])->name('user.podcasts.audio');
Route::get('/videos', [UserPodcastsController::class, 'VideoPodasts'])->name('user.podcasts.video');

// Publicités / Partenaires
Route::get('/publicites', [UserPartenaireController::class, 'index'])->name('user.publicites');

Route::get('/search', [UserSearchController::class, 'index'])->name('user.search');

/*
|--------------------------------------------------------------------------
| Devis Routes
|--------------------------------------------------------------------------
*/

Route::post('/demande-devis', [DevisController::class, 'send'])->name("send-devis");

/*
|--------------------------------------------------------------------------
| Contribution Routes
|--------------------------------------------------------------------------
*/
Route::post('/contribution', [UserContributionController::class, 'store'])->name("send-contribution");
/*
|--------------------------------------------------------------------------
| Message Routes
|--------------------------------------------------------------------------
*/
Route::post('/contact', [UserContactController::class, 'store'])->name('send-contact');
Route::get('/contact', [UserContactController::class, 'index'])->name('user-contact.index');

/*
|--------------------------------------------------------------------------
| dons Routes
|--------------------------------------------------------------------------
*/
Route::get('/dons', function () {
    return view ("user.dons.index");
})->name('user.dons.index');

Route::get('dons', [UserDonController::class, 'index'])->name("user.dons");
Route::post('dons', [UserDonController::class, 'store'])->name("user.dons.store");

Route::withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])
    ->group(function () {
        Route::any('dons/return', [UserDonController::class, 'paymentReturn'])->name('donation.return');
        Route::post('dons/notify', [UserDonController::class, 'paymentNotify'])->name('donation.notify');
    });