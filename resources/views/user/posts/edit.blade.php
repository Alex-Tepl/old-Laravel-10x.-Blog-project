@extends('layouts.main')

@section('page.title', 'Izmenit post')

@section('main.content')
	
			<x-title>
				
				{{ __('Izmenit post') }}
				
				
				
				<x-slot name="link">
					
					<a href="{{ route('user.posts.show', $post->id) }}">
						
						{{ __('Nazad') }}
						
					</a>
					
				</x-slot>
				
			</x-title>
			
			
			<x-post.form action="{{ route('user.posts.update', $post->id) }}" method="put" :post="$post">
			
				<x-button type="submit">
				
					{{ __('Soxranit') }}
				
				</x-button>
				
			</x-post.form>
@endsection