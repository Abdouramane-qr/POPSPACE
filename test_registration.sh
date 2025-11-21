#!/bin/bash

echo "🧪 TEST COMPLET DU FORMULAIRE D'INSCRIPTION POPSPACE"
echo "====================================================="
echo ""

# Étape 1: Vérification du code
echo "📝 ÉTAPE 1: Vérification du code d'invitation"
echo "---------------------------------------------"
VERIFY_RESPONSE=$(curl -s http://localhost:8000/api/auth/verify-invitation-code \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -X POST \
  -d '{"code":"POPP-TEST-1763725731"}')

echo "$VERIFY_RESPONSE"
echo ""

if echo "$VERIFY_RESPONSE" | grep -q '"valid":true'; then
    echo "✅ Code d'invitation validé avec succès!"
    echo ""
else
    echo "❌ Échec de la validation du code"
    exit 1
fi

# Étape 2-5: Inscription complète
echo "📝 ÉTAPES 2-5: Inscription complète"
echo "------------------------------------"

# Générer un timestamp pour l'unicité
TIMESTAMP=$(date +%s)

curl -v -X POST http://localhost:8000/register \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -H "Accept: text/html" \
  -H "X-Requested-With: XMLHttpRequest" \
  --data-urlencode "invitation_code=POPP-TEST-1763725731" \
  --data-urlencode "nom=Ouédraogo" \
  --data-urlencode "prenoms=Aminata Test" \
  --data-urlencode "email=aminata.test.${TIMESTAMP}@example.com" \
  --data-urlencode "telephone=+226 70 ${TIMESTAMP:0:2} ${TIMESTAMP:2:2} ${TIMESTAMP:4:2}" \
  --data-urlencode "pays=BF" \
  --data-urlencode "ville=Ouagadougou" \
  --data-urlencode "quartier=Wemtenga" \
  --data-urlencode "annee_naissance=1995" \
  --data-urlencode "residence=Secteur 15, Rue 15.50, Porte 425" \
  --data-urlencode "pseudonyme=aminata_test_${TIMESTAMP}" \
  --data-urlencode "password=Password123!" \
  --data-urlencode "password_confirmation=Password123!" \
  --data-urlencode "statut_professionnel=entrepreneur" \
  --data-urlencode "domaine=Mode et Beauté" \
  --data-urlencode "has_snapchat=1" \
  --data-urlencode "snapchat_username=@aminata_snap" \
  --data-urlencode "has_instagram=1" \
  --data-urlencode "instagram_username=@aminata_insta" \
  --data-urlencode "numero_mobile_money=+226 70 12 34 56" \
  --data-urlencode "accept_terms=1" \
  --data-urlencode "newsletter=1" \
  2>&1 | tee /tmp/registration_response.txt

echo ""
echo "📊 ANALYSE DU RÉSULTAT"
echo "----------------------"

# Vérifier le code de statut HTTP
if grep -q "HTTP/1.1 302" /tmp/registration_response.txt; then
    echo "✅ Redirection 302 détectée (inscription réussie)"

    # Vérifier dans la base de données
    php artisan tinker --execute="
    \$user = App\Models\User::where('pseudonyme', 'aminata_test_${TIMESTAMP}')->first();

    if (\$user) {
        echo '✅ Utilisateur créé dans la base de données!' . PHP_EOL;
        echo '   ID: ' . \$user->id . PHP_EOL;
        echo '   Nom: ' . \$user->nom . ' ' . \$user->prenoms . PHP_EOL;
        echo '   Email: ' . \$user->email . PHP_EOL;
        echo '   Pseudonyme: ' . \$user->pseudonyme . PHP_EOL;
        echo '   Status: ' . \$user->status . PHP_EOL;

        if (\$user->parrainage) {
            echo '✅ Relation de parrainage créée!' . PHP_EOL;
            echo '   Parrain: ' . \$user->parrainage->parrain->pseudonyme . PHP_EOL;
        } else {
            echo '⚠️  Aucune relation de parrainage trouvée' . PHP_EOL;
        }
    } else {
        echo '❌ Utilisateur NON trouvé dans la base de données' . PHP_EOL;
    }
    "
elif grep -q "HTTP/1.1 422" /tmp/registration_response.txt; then
    echo "❌ Erreur de validation (422)"
    echo "Détails:"
    grep -A 20 "errors" /tmp/registration_response.txt || echo "Voir /tmp/registration_response.txt pour plus de détails"
else
    echo "⚠️  Réponse inattendue"
    echo "Code HTTP:"
    grep "HTTP/1.1" /tmp/registration_response.txt
fi

echo ""
echo "====================================================="
echo "🏁 TEST TERMINÉ"
echo "====================================================="
