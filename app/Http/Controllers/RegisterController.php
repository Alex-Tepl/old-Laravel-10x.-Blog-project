<?php

namespace App\Http\Controllers;

//use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function index()
	
	{
		
		return view('register.index');
		//return app('view')->make('login.index');
	}
	
	public function store(Request $request) 
	{
		// $data = $request->all();
		 
		//dd($data);
		// $data = $request->only(['name', 'email']);
		// $data = $request->except(['name', 'email']);
		// $data = $request->all();
		
		// $remember = !! $request->input('remember');
		// $remember = $request->boolean('remember');
		
		// $avatar = $request->file('avatar');

		/*
		$name = $request->input('name');
		
		$email = $request->input('email');
		
		$password = $request->input('password');
		
		$agreement = $request->boolean('agreement');
		
		dd($name, $email, $password, $agreement);
		*/
		/*
			if($name = $request->input('name')){
				
				$name = strtoupper($name);
				
			}
		*/
		//dd($request->has('name'));
		
		
		
		//return 'Zapros na registraziy';
		
		
		if(true){
			
			return redirect()->back()->withInput();
			
		}
		
		
		
		return redirect()->route('user');
		
		
		
		
	}
}