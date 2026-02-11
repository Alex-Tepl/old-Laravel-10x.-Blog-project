<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;


class PostController extends Controller
{
    public function index() 
	{
		
		return 'Straniza spiskov postov';
		
	}
	
	
	public function create()
	{
		
		return 'Straniza sozdanie posta';
		
	}
	
	
	public function store()
	{
		
		return 'Zapros sozdanie posta';
	
	}
	
	
	public function show($post)
	{
		
		return "Straniza prosmotr posta {$post}";
		
	}
	
	
	public function edit($post)
	{
		
		return "Straniza izminenie posta {$post}";
		
	}
	
	
	public function update()
	{
		
		return 'Запрос изменение поста';
		
	}
	
	
	public function delete()
	{
		
		return 'Запрос удаление поста';
		
	}
	
	
	public function like()
	{
		
		return 'Лайк + 1';
		
	}
}
