@component('mail::message')
# Bienvenue {{ $popStar->pseudonyme ?? $popStar->prenoms.' '.$popStar->nom }}

Vous êtes ajouté(e) comme **PopStar** sur POPSPACE.

**Catégorie :** {{ $popStar->category ? str_replace('_', ' ', ucfirst($popStar->category)) : 'Non renseignée' }}  
**Cachet visuel :** {{ number_format($popStar->fee_visual, 0, ',', ' ') }} FCFA  
**Cachet vidéo personnalisée :** {{ number_format($popStar->fee_video, 0, ',', ' ') }} FCFA

Nous vous contacterons pour planifier vos prochaines collaborations.

Le **contrat PopStar** est joint à cet email. Merci de le consulter et de nous signaler toute question éventuelle.

## Conditions essentielles (rappel)
- Disponibilité pour valider les briefs et fournir les contenus dans les délais.
- Respect de l’image de marque POPSPACE et des consignes de diffusion.
- Autorisation d’usage des contenus créés dans le cadre des campagnes.

@component('mail::panel')
En répondant à ce mail ou en poursuivant les échanges, vous acceptez ces conditions et les tarifs indiqués ci-dessus.
@endcomponent

@component('mail::button', ['url' => config('app.url')])
Accéder à mon espace
@endcomponent

Merci,  
L’équipe POPSPACE
@endcomponent
