<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

function getUsers(){
    return [
    1=>['name'=>'Tayyaba','phone'=>'031111','city'=>'haripur'],
    2=>['name'=>'Nimra','phone'=>'031111','city'=>'har'],
    ];
}

Route::get('/users', function () {

  $names = getUsers();
     return view('users',["user"=>$names,"city"=>"Delhi","alert"=>"<script>
         alert('Hi , I am tayyaba')</script>"]);

       // return view('users')->with('user','Tayyaba')->with('city','Delhi');

        //return view('users')->withUser('Tayyaba')->withCity('Delhi');
});

Route::get('/user/{id}', function ($id) {
    $users = getUsers();
    
    abort_if(!isset($users[$id]),404);

    $user = $users[$id];
    return view('user', ['id' => $user]);
})->name('view.user');



