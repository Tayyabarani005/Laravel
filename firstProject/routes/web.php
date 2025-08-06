<?php

use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
// });


// In multiline
//Route::get('/post',function(){
   // return view('post');
 //    return '<h1>our page</h1>';
// });

// in single line

//Route::view('/post','post');

//Route::get('/post/firstpost',function(){
 //   return view('firstpost');
//});

//routing parameters
//Route::get('/post/{id?}',function(string $id = null){  
    //question mark and null shows that parameter is optional

 //   if($id){
 //return "<h1> Post ID : " .$id. "</h1>";
  //  }else{
 //return "<h1>No ID Found</h1>";
  //  }
   
//});

//taking multiple parameters
//Route::get('/post/{id?}/comment/{commentid?}',function(string $id = null,string $comment=null){  
    //question mark and null shows that parameter is optional

  //  if($id){
 //return "<h1> Post ID : " .$id. "</h1>"."<h2>" .$comment. "</h2>";
   // }else{
 //return "<h1>No ID Found</h1>";
   // }
   
//});
//routing constraints
//Route::get('/post/{id?}',function(string $id){  
  //  if($id){
 //return "<h1> Post ID : " .$id. "</h1>";
   // }else{
 //return "<h1>No ID Found</h1>";
   // }
// })->whereNumber('id'); 
//if value should be only numeric

//Route::get('/post/about/{id?}',function(string $id){  
  //  if($id){
 //return "<h1> Post ID : " .$id. "</h1>";
   // }else{
 // return "<h1>No ID Found</h1>";
    //}
//})->whereAlpha('id');  //if value should be only alphabetic


//Route named

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about',function(){
    return view('about');
});
Route::get('/post',function(){
    return view('post');
})->name('mypost');