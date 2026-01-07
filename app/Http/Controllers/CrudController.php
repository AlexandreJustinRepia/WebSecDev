<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class CrudController extends Controller
{
    public function crudPage(){
        return Inertia::render('Pages/Crud');
    }
}
