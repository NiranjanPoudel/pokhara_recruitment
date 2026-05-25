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
// Route::get('/', function() {
//     return view('welcome');
// });
use App\User;
use App\Models\Pages;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Route::get('/dashboard', function () {
    $users = User::all();
    return view('admin.common.dashboard', compact('users'));
})->middleware('auth');

Auth::routes();

 Route::get('/home', 'HomeController@index')->name('home');

 Route::get('/',                                            ['as' => 'customer.index',              'uses' =>   'Frontend\SiteController@index']);
 Route::get('company-profile/about-us',                     ['as' => 'customer.about-us',              'uses' =>   'Frontend\SiteController@about']);
 Route::get('/category',                                    ['as' => 'customer.category',              'uses' =>   'Frontend\SiteController@category']);
 Route::get('/view-category/{slug}',                        ['as' => 'customer.view-category',              'uses' =>   'Frontend\SiteController@viewCategory']);
 Route::get('/view-posts/{slug}',                           ['as' => 'customer.view-posts',              'uses' =>   'Frontend\SiteController@viewPosts']);
 Route::get('/view-pages/{slug}',                           ['as' => 'customer.view-pages',              'uses' =>   'Frontend\SiteController@viewPage']);
 Route::get('/view-category/{slug}',                        ['as' => 'customer.view-category',              'uses' =>   'Frontend\SiteController@viewCategory']);
Route::get('/contact-us',                                   ['as' => 'customer.contact',              'uses' =>   'Frontend\SiteController@contact']);
// Route::get('/news-blogs',                                   ['as' => 'customer.news',              'uses' =>   'Frontend\SiteController@news']);
Route::post('/contact-us/store',                            ['as' => 'customer.contact-us.store',    'uses' =>   'Frontend\ContactController@store']);
Route::get('/view-application/{slug}',                      ['as' => 'application.view-application',              'uses' =>   'Frontend\SiteController@viewApplication']);
Route::get('/app-lists/{slug}',                             ['as' => 'app.lists',              'uses' =>   'Frontend\SiteController@applicationLists']);
// Route for events
Route::get('/view-events/{slug}',                           ['as' => 'view-events',              'uses' =>   'Frontend\SiteController@viewEvents']);
Route::get('/view-events',                                  ['as' => 'event.lists',              'uses' =>   'Frontend\SiteController@eventLists']);
Route::get('/view-event-details/{slug}',                    ['as' => 'event.details',              'uses' =>   'Frontend\SiteController@eventDetails']);
Route::get('/gallery',                              ['as' => 'gallery',              'uses' =>   'Frontend\GalleryController@index']);

Route::group(['prefix' => 'admin/', 'as' => 'admin.', 'namespace' => 'Admin\\', 'middleware' => ['auth']], function (){

     /*Routes for category section */
     Route::get('/category',                   ['as' => 'category',          'uses' =>   'CategoryController@index']);
     Route::get('/category/create',            ['as' => 'category.create',   'uses' =>   'CategoryController@create']);
     Route::post('/category/store',            ['as' => 'category.store',    'uses' =>   'CategoryController@store']);
     Route::get('/category/edit/{id}',         ['as' => 'category.edit',     'uses' =>   'CategoryController@edit']);
     Route::post('/category/update/{id}',      ['as' => 'category.update',   'uses' =>   'CategoryController@update']);
     Route::get('/category/delete/{id}',       ['as' => 'category.delete',   'uses' =>   'CategoryController@destroy']);

     /*Routes for Apps section */
     Route::get('/apps',                  ['as' => 'application',         'uses' =>   'ApplicationController@index']);
     Route::get('/app/create',            ['as' => 'application.create',   'uses' =>   'ApplicationController@create']);
     Route::post('/app/store',            ['as' => 'application.store',    'uses' =>   'ApplicationController@store']);
     Route::get('/app/edit/{id}',         ['as' => 'application.edit',     'uses' =>   'ApplicationController@edit']);
     Route::post('/app/update/{id}',      ['as' => 'application.update',   'uses' =>   'ApplicationController@update']);
     Route::get('/app/delete/{id}',       ['as' => 'application.delete',   'uses' =>   'ApplicationController@destroy']);

     /*Routes for Apps section */
     Route::get('/service',                  ['as' => 'service',         'uses' =>     'ServiceController@index']);
     Route::get('/service/create',            ['as' => 'service.create',   'uses' =>   'ServiceController@create']);
     Route::post('/service/store',            ['as' => 'service.store',    'uses' =>   'ServiceController@store']);
     Route::get('/service/edit/{id}',         ['as' => 'service.edit',     'uses' =>   'ServiceController@edit']);
     Route::post('/service/update/{id}',      ['as' => 'service.update',   'uses' =>   'ServiceController@update']);
     Route::get('/service/delete/{id}',       ['as' => 'service.delete',   'uses' =>   'ServiceController@destroy']);

     

     /*Routes for slider section */
     Route::get('/slider',                   ['as' => 'slider',           'uses' =>    'SliderController@index']);
     Route::get('/slider/create',            ['as' => 'slider.create',    'uses' =>    'SliderController@create']);
     Route::post('/slider/store',            ['as' => 'slider.store',     'uses' =>    'SliderController@store']);
     Route::get('/slider/edit/{id}',         ['as' => 'slider.edit',      'uses' =>    'SliderController@edit']);
     Route::post('/slider/update/{id}',      ['as' => 'slider.update',    'uses' =>    'SliderController@update']);
     Route::get('/slider/delete/{id}',       ['as' => 'slider.delete',    'uses' =>    'SliderController@destroy']);

  

     /*Routes for introduction section */
     Route::get('/about',                   ['as' => 'about',           'uses' =>    'AboutController@index']);
     Route::post('/about/update/{id}',      ['as' => 'about.update',   'uses' =>   'AboutController@update']);


     /*Routes for Gallery section */
     Route::get('/gallery',                   ['as' => 'gallery',           'uses' =>    'GalleryController@index']);
     Route::get('/gallery/create',            ['as' => 'gallery.create',    'uses' =>    'GalleryController@create']);
     Route::post('/gallery/store',            ['as' => 'gallery.store',     'uses' =>    'GalleryController@store']);
    //  Route::post('/gallery/edit',             ['as' => 'gallery.edit',      'uses' => 'GalleryController@edit']);
    Route::post('/gallery/edit/{gallery_id}/{image_index}', 'GalleryController@edit')->name('gallery.edit');

    Route::post('/gallery/addImage/{gallery_id}', 'GalleryController@addImage')->name('gallery.addImage');

     Route::post('/gallery/update/{id}',      ['as' => 'gallery.update',    'uses' =>    'GalleryController@update']);
     Route::get('/gallery/{gallery_id}/delete/{image_index}', ['as' => 'gallery.delete', 'uses' => 'GalleryController@destroy']);
     Route::get('/gallery/delete-gallery/{id}',       ['as' => 'all.delete',    'uses' =>    'GalleryController@delete']);


     /*Routes for Clients section */
     Route::get('/clients',                   ['as' => 'clients',           'uses' =>    'ClientController@index']);
     Route::get('/clients/create',            ['as' => 'clients.create',    'uses' =>    'ClientController@create']);
     Route::post('/clients/store',            ['as' => 'clients.store',     'uses' =>    'ClientController@store']);
    //  Route::post('/clients/edit',             ['as' => 'clients.edit',      'uses' => 'clientsController@edit']);
    Route::post('/clients/edit/{client_id}/{image_index}', 'ClientController@edit')->name('clients.edit');

    Route::post('/clients/addImage/{client_id}', 'ClientController@addImage')->name('clients.addImage');

     Route::post('/clients/update/{id}',      ['as' => 'clients.update',    'uses' =>    'ClientController@update']);
     Route::get('/clients/{client_id}/delete/{image_index}', ['as' => 'clients.delete', 'uses' => 'ClientController@destroy']);
     Route::get('/clients/delete-client/{id}',       ['as' => 'all.delete',    'uses' =>    'ClientController@delete']);



      /*Routes for post section */
      Route::get('/posts',                   ['as' => 'posts',          'uses' =>   'PostsController@index']);
      Route::get('/posts/create',            ['as' => 'posts.create',   'uses' =>   'PostsController@create']);
      Route::post('/posts/store',            ['as' => 'posts.store',    'uses' =>   'PostsController@store']);
      Route::get('/posts/edit/{id}',         ['as' => 'posts.edit',     'uses' =>   'PostsController@edit']);
      Route::post('/posts/update/{id}',      ['as' => 'posts.update',   'uses' =>   'PostsController@update']);
      Route::get('/posts/delete/{id}',       ['as' => 'posts.delete',   'uses' =>   'PostsController@destroy']);
      Route::get('/multipic/delete/{id}',    ['as' => 'multipic.delete',   'uses' => 'PostsController@destroy_image']);

      /*Routes for event section */
      Route::get('/event',                   ['as' => 'event',          'uses' =>   'EventsController@index']);
      Route::get('/event/create',            ['as' => 'event.create',   'uses' =>   'EventsController@create']);
      Route::post('/event/store',            ['as' => 'event.store',    'uses' =>   'EventsController@store']);
      Route::get('/event/edit/{id}',         ['as' => 'event.edit',     'uses' =>   'EventsController@edit']);
      Route::post('/event/update/{id}',      ['as' => 'event.update',   'uses' =>   'EventsController@update']);
      Route::get('/event/delete/{id}',       ['as' => 'event.delete',   'uses' =>   'EventsController@destroy']);

    /*Routes for contacts */
      Route::get('/contact',                   ['as' => 'contact',          'uses' =>   'ContactController@index']);
      Route::get('/contact/create',            ['as' => 'contact.create',   'uses' =>   'ContactController@create']);
      Route::get('/contact/edit/{id}',         ['as' => 'contact.edit',     'uses' =>   'ContactController@edit']);
      Route::post('/contact/update/{id}',      ['as' => 'contact.update',   'uses' =>   'ContactController@update']);
      Route::get('/contact/delete/{id}',       ['as' => 'contact.delete',   'uses' =>   'ContactController@destroy']);


    /* These are the routes for settings */
    Route::get('/settings',                   ['as' => 'settings',          'uses' =>   'SiteSettingsController@index']);
    Route::post('/settings/update/{id}',      ['as' => 'settings.update',   'uses' =>   'SiteSettingsController@update']);
    
    /*Dynamic menu */
    // Route::get('/menus',                   ['as' => 'menus',          'uses' =>   'SiteSettingsController@menu']);
});

// These are the routes to register user
Route::group(['prefix' => 'admin/', 'as' => 'admin.', 'namespace' => 'Auth\\', 'middleware' => ['auth']], function (){
    Route::get('/register',                    ['as' => 'register',  'uses' =>   'RegisterController@index']);
    Route::get('/register/create',             ['as' => 'register.create',  'uses' =>   'RegisterController@create']);
    Route::post('/register/store',             ['as' => 'register.store',  'uses' =>   'RegisterController@store']);
    Route::get('/register/show/{id}',          ['as' => 'register.show',  'uses' =>   'RegisterController@show']);
    Route::get('/register/edit/{id}',          ['as' => 'register.edit',  'uses' =>   'RegisterController@edit']);
    Route::post('/register/update/{id}',       ['as' => 'register.update',  'uses' =>   'RegisterController@update']);
    Route::get('/register/delete/{id}',        ['as' => 'register.delete',  'uses' =>   'RegisterController@destroy']);
});

Auth::routes();

Route::get('/register', 'Auth\RegisterController@index')->name('admin.register')->middleware('auth');
