<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;


class PostController extends Controller
{
    public function index()
	{

		$post = (object) [

			'id' => 123,

			'title' => 'Lorem dolar ne rabotaet',

			'content' => 'Lorem <strong>dolar</strong> ne rabotaet blin che delat',

		];

		$posts = array_fill(0, 10, $post);

		return view('user.posts.index', compact('posts'));

	}


	public function create()
	{

		return view('user.posts.create');

	}


	public function store(Request $request)
	{

		$title = $request->input('title');

		$content = $request->input('content');

		//dd($title, $content);


		//return 'Zapros sozdanie posta';

		alert(__('Soxraneno!'));

		return redirect()->route('user.posts.show', 123);

	}


	public function show($post)
	{
		$post = (object) [

			'id' => 123,

			'title' => 'Lorem dolar ne rabotaet',

			'content' => 'Lorem <strong>dolar</strong> ne rabotaet blin che delat',

		];

		$posts = array_fill(0, 10, $post);

		return view('user.posts.show', compact('post'));

	}


	public function edit($post)
	{
		$post = (object) [

			'id' => 123,

			'title' => 'Lorem dolar ne rabotaet',

			'content' => 'Lorem <strong>dolar</strong> ne rabotaet blin che delat',

		];

		$posts = array_fill(0, 10, $post);

		return view('user.posts.edit', compact('post'));

	}


	public function update(Request $request, $post)
	{

		$title = $request->input('title');

		$content = $request->input('content');

		//dd($title, $content);

		//return redirect()->route('user.posts.show', $post);

		alert(__('Soxraneno!'));


		return redirect()->back();

	}


	public function delete($post)
	{

		return redirect()->route('user.posts');

	}


	public function like()
	{

		return 'like + 1';

	}
}
