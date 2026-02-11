<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Redis;

class LoginController extends Controller
{
    public function index(Request $request)
	
	{
		//$foo = session()->get('foo');
		
		//dd(session()->has('name'));
		
		//dd(session()->all());
		
		//$foo = session('foo');
		
		//dd($foo);
		
		return view('login.index');
		//return app('view')->make('login.index');
	}
	
	public function store(Request $request)
	{
		
		//session()->put('foo', 'bar');
		/*
		session([
		
			'foo' => 'Bar',
			
			'name' => 'Sasha',
		
		]);
		*/
		
		//session()->forget('foo');
		//session()->flush();
		
		//session()->forget('foo');
		/*
		if(true){
			
			return redirect()->back()->withInput();
			
		}
		*/
		
		
		alert(__('Dobro pojalovat!!'));
		
		return redirect()->route('user');
		
		
		
		
		
		
		
		
		/*
		$ip = $request->ip();

		$path = $request->path();
		
		$url = $request->url();
		
		dd($ip, $path, $url);
		*/
		/*
		$email = $request->input('email');
		
		$password = $request->input('password');
		
		$remember = $request->boolean('remember');
		
		dd($email, $password, $remember);
		*/
		//return 'Zapros na vxod';
		//return response('Zapros na vxod');
		//return response()->redirectToRoute('user');
	}
}
