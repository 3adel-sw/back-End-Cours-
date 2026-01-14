<?php

use Illuminate\Support\Facades\Route;





Route::get("/hello", function () {
    return view ("hello");
});

Route::get("/name", function () {
    $name = '3Adel';
    $val = 20;
    return view ("name")->with('renderedName',$name)-> with('value',$val);
});
