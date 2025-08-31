<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $posts = [
      ['title' => 'title 1', 'content' => 'contenido 1'],
      ['title' => 'title 2', 'content' => 'contenido 2'],
      ['title' => 'title 3', 'content' => 'contenido 3']
    ];
    $postsEmpty = [];

    $etiqueta = '<p>esto es un parrafo</p>';

    $dia = 4;

    $users = [
      [
        'posts' => [
          'nivel 1',
          'nivel 1',
          'nivel 1'
        ]
      ],
      [
        'posts' => [
          'nivel 2'
        ]
      ],
      [
        'posts' => [
          'nivel 3'
        ]
      ]
    ];

    return view('posts.index', [
      'etiqueta' => $etiqueta,
      'posts' => $posts,
      'dia' => $dia,
      'postsEmpty' => $postsEmpty,
      'users' => $users
    ]);
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    return view('posts.create');
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    //
  }

  /**
   * Display the specified resource.
   */
  public function show(string $post)
  {
    $message = "este es mi mensaje de prueba desde el controlador";
    // pasando variables de forma compacta
    return view('posts.show', compact('post', 'message'));
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(string $post)
  {
    // pasando variables
    return view('posts.edit', ['post' => $post]);
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, string $post)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $post)
  {
    //
  }
}
