<?php
require __DIR__ . '/src/bootstrap.php';

view('home', ['rooms' => Room::all()]);
