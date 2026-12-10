<x-layouts.form
	:title="session('status') === 'verification-link-expired' ? 'Link di verifica scaduto' : $title"
	action="{{ route('verification.send') }}"
	method="POST"
>
	<x-slot name="body">
		@if (session('status') === 'verification-link-sent')
			<x-alerts.success>
				Un nuovo link di verifica è stato inviato al tuo indirizzo email.
			</x-alerts.success>
		@elseif (session('status') === 'verification-link-expired')
			<p>Il link per verificare il tuo indirizzo email è scaduto. Richiedi un nuovo link usando il pulsante qui sotto.</p>
		@elseif (session('status') === 'verification-link-invalid')
			<p>Il link per verificare il tuo indirizzo email non è valido. Richiedi un nuovo link usando il pulsante qui sotto.</p>
		@else
			<p class="text-justify">
				Verifica il tuo indirizzo email tramite il link che ti abbiamo inviato prima di usare le funzioni per docenti e
				amministratori.
			</p>
		@endif
	</x-slot>

	<x-slot name="footer">
		<x-button type="submit">Invia un nuovo link</x-button>
		<x-button
			variant="secondary"
			:href="route('logout')"
		>Esci</x-button>
	</x-slot>
</x-layouts.form>
