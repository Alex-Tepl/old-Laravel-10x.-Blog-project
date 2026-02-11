<x-card>
	<x-card-header>
		<x-card-title>
	
			{{ __('Vxod') }}
	
		</x-card-title>
	
		<x-slot name="right">

			<a href="{{ route('register') }}">

				{{ __('Registrazia') }}

			</a>
	
		</x-slot>

	</x-card-header>

	<x-card-body>

		<x-form action="{{ route('login.store') }}" method="POST">


			<x-form-item>

				<x-label required>{{ __('Email') }}</x-label>

					<x-input type="email" name="email" autofocus/>
	
			</x-form-item>
								
								
								<x-form-item>
								
									<x-label required>{{ __('Parol') }}</x-label>
									
									<x-input type="password" name="password"/>
								
								</x-form-item>
								
								
								<x-form-item>
								
									<x-checkbox name="remember">
									
										{{ __('Zapomnit menya') }}
									
									</x-checkbox>
								
								</x-form-item>
								
									<x-button type="submit" color="success">
									
										{{ __('Vxod') }}
									
									</x-button>	
		</x-form>

	</x-card-body>

</x-card>