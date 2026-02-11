@extends('layouts.auth')


@section('page.title', 'Straniza registrazii')



@section('auth.content')
					<x-card>
						<x-card-header>
							<x-card-title>
								
								{{ __('Registrazia') }}
								
							</x-card-title>
							
							<x-slot name="right">
							
								<a href="{{ route('login') }}">
									
									{{ __('Vxod') }}
									
								</a>
							
							</x-slot>
							
						</x-card-header>
						
						
						
						<x-card-body>
							
							<x-form action="{{ route('register.store') }}" method="POST">
								
								
								
								<x-form-item>
								
									<x-label required>{{ __('Imya') }}</x-label>
									
									<x-input name="name" autofocus/>
								
								</x-form-item>
								
								
								<x-form-item>
								
									<x-label required>{{ __('Email') }}</x-label>
									
									<x-input type="email" name="email"/>
								
								</x-form-item>
								
								
								<x-form-item>
								
									<x-label required>{{ __('Parol') }}</x-label>
									
									<x-input type="password" name="password"/>
								
								</x-form-item>
								
								
								<x-form-item>
								
									<x-label required>{{ __('Parol eshe raz') }}</x-label>
									
									<x-input type="password" name="password_confirmation"/>
								
								</x-form-item>
								
								
								<x-form-item>
								
									<x-checkbox name="agreement">
									
										{{ __('Soglasen na obrabotky danix') }}
									
									</x-checkbox>
								
								</x-form-item>
								
									<x-button type="submit" color="success">
									
										{{ __('Vxod') }}
									
									</x-button>
								
								
								
								
							</x-form>
							
						</x-card-body>
						
					</x-card>
@endsection