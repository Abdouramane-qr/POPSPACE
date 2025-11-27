@component('mail::message')
# Bonjour {{ $user->pseudonyme ?? $user->email }},

Votre compte POPSPACE est **validé**. Voici vos paramètres :

- **Quota global** : {{ number_format($dailyViewsQuota, 0, ',', ' ') }} vues / jour
@if(!empty($platformViewsQuota))
- **Répartition par réseau :**
@foreach($platformViewsQuota as $platform => $quota)
  - {{ ucfirst($platform) }} : {{ number_format($quota, 0, ',', ' ') }} vues / jour
@endforeach
@endif
- **Estimation financière** : {{ number_format($estimatedEarning, 0, ',', ' ') }} FCFA / jour (indicatif)

Merci de respecter ces quotas pour garantir la qualité des campagnes.

@component('mail::button', ['url' => config('app.url')])
Accéder à mon compte
@endcomponent

À très vite,
L’équipe POPSPACE
@endcomponent
