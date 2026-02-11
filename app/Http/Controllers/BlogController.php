<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
	{
		//$data = $request->all();
		//dd($data);
		
		$search = $request->input('search');
		
		$category_id = $request->input('category_id');
		
		//dd($search, $category_id);
		
		
		
		$post = (object) [
		
			'id' => 123,
			
			'title' => 'Lorem dolar ne rabotaet',
			
			'content' => 'Lorem <strong>dolar</strong> ne rabotaet blin che delat',
			
			'category_id' => 1,
			
		];
		
		$posts = array_fill(0, 10, $post);
		
		
		$posts = array_filter($posts, function($post) use($search, $category_id) {
			
			if($search && ! str_contains(strtolower($post->title), strtolower($search))){
				
				return false;
				
			}
			
			if($category_id && $post->category_id != $category_id){
				
				return false;
				
			}
			
			return true;
			
		});
		/*
		$categor = [
		
			null => __('Vse kategorii'), 
		
			1 => __('Pervaya kategoriia'), 
		
			2 => __('Vtoraya kategoriia'),
		
		];
		*/
		
		//dd($posts);
		
		return view('blog.index', compact('posts'));
		
	}
	
	
	public function show($post){
		
		//return Route::is('blog*') ? 'yes' : 'no';
		$post = (object) [
		
			'id' => 123,
			
			'title' => 'Lorem dolar ne rabotaet',
			
			'content' => 'Lorem <strong>dolar</strong> ne rabotaet blin che delat',
			
		];
		
		return view('blog.show', compact('post'));
	}
	
	
	public function like($post){
		
		return 'Postavit like';
	}
}
