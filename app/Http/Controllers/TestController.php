<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Response;

class TestController extends Controller
{
	
	public function __construct()
	
	{
		
		$this->middleware('throttle:10');
		
	}
	
    public function __invoke(Request $request)
	
	{
		
		//return 'Test';
		/*
		$response = app()->make('response');
		
		$response = app('response');
		
		$response = Response::make('otvet');
		*/
		
		//$respone = response();
		
		//dd(response());
		
		//return ['foo' => 'bar'];
		//return response('Test');
		//return response('Test', 200, []);
		
		return response()->json(['foo' => 'bar']);
		
	}
	
	
	
	
}
