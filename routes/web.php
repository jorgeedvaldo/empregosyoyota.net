<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ApiDocController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CurriculoController;
use App\Http\Controllers\DocumentLibraryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\OcrController;
use App\Http\Controllers\TermController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/empregos/aberto-o-concurso-publico-da-policia-nacional-de-angola', function () {
    return redirect('/articles/policia-nacional-de-angola-desmente-boatos-de-concurso-publico');
});

Route::get('/articles/novo-portal-de-recrutamento-da-policia-nacional-de-angola-revela-um-possivel-recrutamento', function () {
    return redirect('/articles/policia-nacional-de-angola-desmente-boatos-de-concurso-publico');
});

/*
|--------------------------------------------------------------------------
| Paginas com versao em portugues e em ingles
|--------------------------------------------------------------------------
|
| O mesmo conjunto de rotas e registado duas vezes: sem prefixo (portugues,
| nomes originais) e com o prefixo /en (ingles, nomes "en.*"). A lingua
| vem do URL — ver App\Http\Middleware\SetLocale — por isso nao ha sessao
| nem cookie e cada versao tem o seu proprio endereco para os motores de
| pesquisa. As paginas que ainda so existem em portugues estao fora deste
| bloco; a lista das traduzidas esta em config/locales.php.
|
*/
$translatedRoutes = function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about', [AboutController::class, 'index'])->name('about');

    Route::get('/categories/{id}', [JobController::class, 'getByCategoryId'])
        ->where('id', '[0-9]+');

    Route::get('/empregos', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/empregos/{slug}', [JobController::class, 'getBySlug'])->name('jobs.show');

    Route::get('/{country}/empregos', [JobController::class, 'getByCountry'])
        ->whereIn('country', ['ao', 'br', 'mz', 'int', 'pt'])
        ->name('jobs.country');

    Route::get('/pesquisar', [JobController::class, 'search'])->name('search');

    Route::get('/articles', [ArticleController::class, 'index']);
    Route::get('/articles/{id}', [ArticleController::class, 'getById'])
        ->where('id', '[0-9]+');
    Route::get('/articles/{slug}', [ArticleController::class, 'getBySlug']);

    Route::get('/modelos-de-curriculos', [CurriculoController::class, 'index']);
    Route::get('/modelos-de-curriculos/{slug}', [CurriculoController::class, 'getBySlug']);
};

Route::group([], $translatedRoutes);
Route::prefix('en')->name('en.')->group($translatedRoutes);

Route::get('/terms', [TermController::class, 'index'])->name('terms');
Route::get('/api-docs', [ApiDocController::class, 'index'])->name('api.docs');
Route::get('/vagas-de-emprego-em-angola', [JobController::class, 'vagasAngola'])->name('vagas.angola');

// Landings SEO de vagas (Brasil, Mocambique e cidades) geradas a partir de config/landings.php
foreach ((array) config('landings') as $landingKey => $landingCfg) {
    Route::get('/' . $landingCfg['slug'], [LandingController::class, 'show'])
        ->defaults('key', $landingKey)
        ->name('landing.' . $landingKey);
}

Route::get('/jobs', [JobController::class, 'index']);
Route::get('/jobs/{id}', [JobController::class, 'getById'])
    ->where('id', '[0-9]+');

Route::get('/biblioteca-de-documentos-legais', [DocumentLibraryController::class, 'index'])->name('documentos.legais');

Route::get('/onlineocr', [OcrController::class, 'index'])->name('ocr');
Route::get('/quiz', [OcrController::class, 'indexQuizPt'])->name('quiz');
Route::get('/en/onlineocr', [OcrController::class, 'indexEn'])->name('ocren');
Route::get('/en/dashboard', [OcrController::class, 'indexDashboardEn'])->name('dashboardEn');
Route::get('/dashboard', [OcrController::class, 'indexDashboardPt'])->name('dashboardPt');

// Sitemap: indice + sub-sitemaps paginados (cobre todas as paginas do site)
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/sitemap-pages.xml', [SitemapController::class, 'pages']);
Route::get('/sitemap-categories.xml', [SitemapController::class, 'categories']);
Route::get('/sitemap-jobs-{page}.xml', [SitemapController::class, 'jobs'])->where('page', '[0-9]+');
Route::get('/sitemap-articles-{page}.xml', [SitemapController::class, 'articles'])->where('page', '[0-9]+');
Route::get('/sitemap-curriculos-{page}.xml', [SitemapController::class, 'curriculos'])->where('page', '[0-9]+');

Route::get('/feed', [JobController::class, 'feedGenerator'])->name('feed');



Route::get('/linkstorage', function () {
    Artisan::call('storage:link');
});
