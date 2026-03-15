{{-- resources/views/emails/demande_pret.blade.php --}}

@component('mail::layout')
{{-- Header --}}
@slot('header')
    @component('mail::header', ['url' => config('app.url')])
        <img src="{{ asset('storage/logos/logo.jpg') }}" alt="{{ config('app.name') }}" style="height: 60px;">
    @endcomponent
@endslot

{{-- Corps du message --}}
<div style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h1 style="color: #2d3748; font-size: 22px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px;">
        Nouvelle demande de prêt
    </h1>

    <p>Bonjour,</p>

    <p>Une nouvelle demande de prêt a été soumise par <strong>{{ $user->name }}</strong>.</p>

    <div style="background: #f7fafc; padding: 15px; border-radius: 8px; margin: 20px 0;">
        <h2 style="color: #2d3748; font-size: 18px; margin-top: 0;">Détails de la demande :</h2>
        
        <table style="width: 100%;">
            <tr>
                <td style="width: 40%; padding: 5px 0; font-weight: bold;">Montant demandé :</td>
                <td style="padding: 5px 0;">{{ number_format($pret->montant, 0, ',', ' ') }} FCFA</td>
            </tr>
            <tr>
                <td style="padding: 5px 0; font-weight: bold;">Trimestre :</td>
                <td style="padding: 5px 0;">{{ $pret->trimestre }}</td>
            </tr>
            <tr>
                <td style="padding: 5px 0; font-weight: bold;">Montant total :</td>
                <td style="padding: 5px 0;">{{ number_format($pret->montant_total, 0, ',', ' ') }} FCFA</td>
            </tr>
            <tr>
                <td style="padding: 5px 0; font-weight: bold;">Mode de paiement :</td>
                <td style="padding: 5px 0;">{{ $pret->mode_paiement }}</td>
            </tr>
            <tr>
                <td style="padding: 5px 0; font-weight: bold;">Contact :</td>
                <td style="padding: 5px 0;">{{ $pret->contact }}</td>
            </tr>
            <tr>
                <td style="padding: 5px 0; font-weight: bold;">Date de demande :</td>
                <td style="padding: 5px 0;">{{ $pret->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>
    </div>

    @component('mail::button', ['url' => url('/admin/prets/' . $pret->id), 'color' => 'primary'])
        Voir la demande complète
    @endcomponent
</div>

{{-- Footer --}}
@slot('footer')
    @component('mail::footer')
        <div style="text-align: center; padding: 20px 0; color: #718096; font-size: 12px;">
            <img src="{{ asset('storage/logos/logo.jpg') }}" alt="Logo" style="height: 30px; margin-bottom: 10px;">
            <p>
                &copy; {{ date('Y') }} {{ config('app.name') }}<br>
                Tous droits réservés
            </p>
            <p>
                <a href="{{ config('app.url') }}" style="color: #4299e1; text-decoration: none;">Accueil</a> | 
                <a href="{{ config('app.url') }}/contact" style="color: #4299e1; text-decoration: none;">Contact</a>
            </p>
        </div>
    @endcomponent
@endslot
@endcomponent