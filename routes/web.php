<?php

use App\Http\Controllers\BerandaController;
use Illuminate\Support\Facades\Route;

route::get('/', [BerandaController::class, 'index']);
