<?php

use Illuminate\Support\Facades\Route;

Route::get('/invite/{token}', 'App\Http\Controllers\WeddingInvitationController@publicInvitation');
Route::get('/wedding-invitations', 'App\Http\Controllers\WeddingInvitationController@index');
Route::post('/wedding-invitations', 'App\Http\Controllers\WeddingInvitationController@store');
Route::get('/wedding-invitations/{id}', 'App\Http\Controllers\WeddingInvitationController@show');
Route::put('/wedding-invitations/{id}', 'App\Http\Controllers\WeddingInvitationController@update');
Route::delete('/wedding-invitations/{id}', 'App\Http\Controllers\WeddingInvitationController@destroy');