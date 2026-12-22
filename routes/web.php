<?php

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

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\LinkController;
use App\Http\Controllers\Admin\MagiclineController;
use App\Http\Controllers\Admin\SEOController;
use App\Http\Controllers\Admin\TextLinkController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\WidgetController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'middleware' => ['auth', AdminMiddleware::class]], function() {
    Route::get('/', function () {
        return view('admin/index');
    })->name('admin_index');
    Route::get('/events', [EventController::class, 'index'])->name('admin_events_index')->defaults('archive', false);
//    Route::get('/events/archive/{year?}/', [EventController::class, 'index'])->name('admin_events_archive')->defaults('archive', true);

    Route::get('/events/archive/{year?}/', function ($year = null) {
        $controller = new EventController();
        return $controller->index($year, true);
    })->where('year', '[0-9]{0,4}')->name('admin_events_archive');

    Route::get('/events/create', [EventController::class, 'create'])->name('admin_events_create');
    Route::post('/events/create', [EventController::class, 'store'])->name('admin_events_store');
    Route::get('/events/{event}', [EventController::class, 'show'])->where('id', '[0-9]+')->name('admin_events_show');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->where('id', '[0-9]+')->name('admin_events_edit');
    Route::post('/events/{event}/edit', [EventController::class, 'update'])->where('id', '[0-9]+')->name('admin_events_update');
    Route::post('/events/{event}/delete', [EventController::class, 'destroy'])->where('id', '[0-9]+')->name('admin_events_delete');
    /**
    widgets
     */
    Route::get('/widgets', [WidgetController::class, 'index'])->name('admin_widgets_index');
    Route::get('/widgets/create', [WidgetController::class, 'create'])->name('admin_widgets_create');
    Route::post('/widgets/create', [WidgetController::class, 'store'])->name('admin_widgets_store');
    Route::get('/widgets/{widget}/edit', [WidgetController::class, 'edit'])->where('id', '[0-9]+')->name('admin_widgets_edit');
    Route::post('/widgets/{widget}/edit', [WidgetController::class, 'update'])->where('id', '[0-9]+')->name('admin_widgets_update');
    Route::post('/widgets/{widget}/delete', [WidgetController::class, 'destroy'])->where('id', '[0-9]+')->name('admin_widgets_delete');
    /**
     * videos
     */
    Route::get('/videos', [VideoController::class, 'index'])->name('admin_videos_index');
    Route::post('/videos', [VideoController::class, 'update'])->name('admin_videos_update');
    Route::get('/videos/create', [VideoController::class, 'create'])->name('admin_videos_create');
    Route::post('/videos/create', [VideoController::class, 'store'])->name('admin_videos_store');
    /**
    links
     */
    Route::get('/links', [LinkController::class, 'index'])->name('admin_links_index');
    Route::get('/links/create', [LinkController::class, 'create'])->name('admin_links_create');
    Route::post('/links/create', [LinkController::class, 'store'])->name('admin_links_store');
    Route::get('/links/{link}/edit', [LinkController::class, 'edit'])->where('id', '[0-9]+')->name('admin_links_edit');
    Route::post('/links/{link}/edit', [LinkController::class, 'update'])->where('id', '[0-9]+')->name('admin_links_update');
    Route::post('/links/{link}/delete', [LinkController::class, 'destroy'])->where('id', '[0-9]+')->name('admin_links_delete');

    /**
    text links
     */
    Route::get('/text_links', [TextLinkController::class, 'index'])->name('admin_text_links_index');
    Route::get('/text_links/create', [TextLinkController::class, 'create'])->name('admin_text_links_create');
    Route::post('/text_links/create', [TextLinkController::class, 'store'])->name('admin_text_links_store');
    Route::get('/text_links/{text_link}/edit', [TextLinkController::class, 'edit'])->where('id', '[0-9]+')->name('admin_text_links_edit');
    Route::post('/text_links/{text_link}/edit', [TextLinkController::class, 'update'])->where('id', '[0-9]+')->name('admin_text_links_update');
    Route::post('/text_links/{text_link}/delete', [TextLinkController::class, 'destroy'])->where('id', '[0-9]+')->name('admin_text_links_delete');

    /**
     * SEO
     */
    Route::get('/seo/edit', [SEOController::class, 'edit'])->name('admin_seo_edit');
    Route::post('/seo/edit', [SEOController::class, 'update'])->name('admin_seo_update');

    /**
     * Magic line
     */
    Route::get('/magicline/edit', [MagiclineController::class, 'edit'])->name('admin_magicline_edit');
    Route::post('/magicline/edit', [MagiclineController::class, 'update'])->name('admin_magicline_update');




});

Route::get('/', [HomeController::class, 'home'])->name('index_page');

/**
 * Events archive page
 */
Route::get('/archive/{year?}', [HomeController::class, 'archive'])->where('year', '[0-9]{0,4}')->name('events.archive');


Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
