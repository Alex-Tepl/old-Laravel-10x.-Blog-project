@extends('layouts.main')

@section('page.title', 'Prosmotr posta')

@section('main.content')
	
			<x-title>
				
				{{ __('Prosmotr posta') }}
				
				<x-slot name="link">
					
					<a href="{{ route('user.posts') }}">
					
						{{ __('Nazad') }}
					
					</a>
					
				</x-slot>
				
				
				<x-slot name="right">
					
					<x-button-link href="{{ route('user.posts.edit', $post->id) }}">
					
						{{ __('Izmenit') }}
					
					</x-button-link>
					
				</x-slot>
			
			</x-title>
			

			<h2 class="h4">
			
					{{ $post->title }}
					
			</h2>
			
			<div class="small text-muted">
			
				{{ now()->format('d.m.Y H:i:s') }}
				
			</div>
			
			<div class="pt-3">
			
				{!! $post->content !!}
			
			</div>

@endsection
