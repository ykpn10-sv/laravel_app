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
Route::group(['middleware' => 'auth'], function() {
    
    // ホームページ一覧表示
    Route::get('/', 'HomeController@index')->name('home');
    // フォルダ作成ページを表示
    Route::get('/folders/create', 'FolderController@showCreateForm')->name('folders.create');
    // フォルダ作成処理を実行
    Route::post('/folders/create', 'FolderController@create');

    Route::group(['middleware' => 'can:view,folder'], function() {

        // タスク一覧ページを表示
        Route::get('/folders/{folder}/tasks', 'TaskController@index')->name('tasks.index');
        // タスク作成ページを表示
        Route::get('/folders/{folder}/tasks/create', 'TaskController@showCreateForm')->name('tasks.create');
        // タスク作成処理を実行
        Route::post('/folders/{folder}/tasks/create', 'TaskController@create');
        // タスク編集ページを表示
        Route::get('/folders/{folder}/tasks/{task}/edit', 'TaskController@showEditForm')->name('tasks.edit');
        // タスク編集処理を実行
        Route::post('/folders/{folder}/tasks/{task}/edit', 'TaskController@edit');

    });
     
});

Auth::routes();



    // フォーム入力ページを表示
    Route::get('/forms', 'FormController@index')->name('forms.index');
    // フォーム確認ページ
    Route::post('/forms/confirm', 'FormController@confirm')->name('forms.confirm');
    
    // フォーム完了画面
    Route::post('/forms/thanks', 'FormController@thanks')->name('forms.thanks');


