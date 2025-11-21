<x-mail::message>
# 🎉 Bienvenue chez POPSPACE

Bonjour **{{ $parrain->pseudonyme ?? $parrain->email }}**,

Vous êtes maintenant **POP PARRAIN** sur POPSPACE !

## Votre code d'invitation unique

<x-mail::panel>
<div style="text-align: center; font-size: 24px; font-weight: bold; color: #217EFD; letter-spacing: 2px; padding: 20px; background: linear-gradient(135deg, rgba(33, 126, 253, 0.1), rgba(26, 102, 217, 0.05)); border-radius: 12px;">
{{ $invitationCode->code }}
</div>
</x-mail::panel>

**Partagez ce code à vos futurs filleuls !**

Chaque influenceur qui s'inscrit avec votre code devient votre filleul et vous rapporte **10% de commission** sur tous ses gains.

✨ **Votre code est réutilisable à l'infini.**

<x-mail::button :url="url('/parrain/dashboard')" color="primary">
Accéder à mon dashboard parrain
</x-mail::button>

@if($temporaryPassword)
## Vos identifiants de connexion

- **Email** : {{ $parrain->email }}
- **Mot de passe temporaire** : `{{ $temporaryPassword }}`

⚠️ Pensez à changer votre mot de passe lors de votre première connexion.
@endif

---

### Comment ça marche ?

1. **Partagez votre code** `{{ $invitationCode->code }}` à vos contacts influenceurs
2. **Ils s'inscrivent** sur POPSPACE en utilisant votre code
3. **Vous gagnez 10%** sur tous leurs revenus de collaborations
4. **Sans limite** - Parrainez autant d'influenceurs que vous voulez !

### Vos avantages POP PARRAIN

- ✅ Code unique et illimité
- ✅ 10% de commission sur tous vos filleuls
- ✅ Dashboard dédié pour suivre vos gains
- ✅ Paiements réguliers de vos commissions
- ✅ Support prioritaire POPSPACE

<x-mail::button :url="url('/parrain/filleuls')" color="success">
Voir mes filleuls
</x-mail::button>

À très bientôt !
**L'équipe POPSPACE** 🚀

---

<small style="color: #666;">
Besoin d'aide ? Contactez-nous à [support@popspace.bf](mailto:support@popspace.bf)
</small>
</x-mail::message>
