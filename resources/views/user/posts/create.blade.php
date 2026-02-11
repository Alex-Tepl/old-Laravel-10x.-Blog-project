@extends('layouts.main')

@section('page.title', 'Sozdat post')

@section('main.content')
	
			<x-title>
				
				{{ __('Sozdat post') }}
				
				
				
				<x-slot name="link">
					
					<a href="{{ route('user.posts') }}">
						
						{{ __('Nazad') }}
						
					</a>
					
				</x-slot>
				
			</x-title>
			
			
			<x-post.form action="{{ route('user.posts.store') }}" method="post">
			
				<x-button type="submit">
				
					{{ __('Sozdat post') }}
				
				</x-button>
				
			</x-post.form>
@endsection