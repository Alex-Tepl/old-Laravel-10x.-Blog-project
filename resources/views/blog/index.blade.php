@extends('layouts.main')

@section('page.title', 'Nash blog')

@section('main.content')
	
			<x-title>
				
				{{ __('Spisok postov') }}
				
			</x-title>
			
			@include('blog.filter')
			
			@if(empty($posts))
			
				{{ __('Net ni odnogo posta') }}
			
			@else
				<div class="row">
					@foreach($posts as $post)
						<div class="col-12 col-md-4">
							<x-post.card :post="$post" />
						</div>
					@endforeach
				</div>
			@endif
@endsection