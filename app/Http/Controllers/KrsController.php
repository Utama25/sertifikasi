<?php

namespace App\Http\Controllers;

class KrsController extends Controller
{
    public function index()
    {
        return view('krs.index');
    }

    public function create()
    {
        return view('krs.create');
    }

    public function edit($id)
    {
        return view('krs.edit', ['krsId' => $id]);
    }

    public function show($id)
    {
        return view('krs.show', ['krsId' => $id]);
    }
}
