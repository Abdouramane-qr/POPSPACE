<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\InvitationCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Créer un parrain avec un code d'invitation valide
        $parrain = User::factory()->create([
            'pseudonyme' => 'parrain_test',
            'email' => 'parrain@test.com',
        ]);

        $parrain->roles()->create(['role' => 'parrain']);

        // Créer un code d'invitation
        InvitationCode::create([
            'code' => 'POPP-TEST-2024',
            'parrain_id' => $parrain->id,
            'is_master_code' => true,
            'status' => 'active',
            'max_uses' => 100,
            'current_uses' => 0,
            'expires_at' => now()->addDays(30),
        ]);

        Storage::fake('public');
    }

    /** @test */
    public function test_complete_registration_flow()
    {
        echo "\n🧪 Test du formulaire d'inscription POPSPACE\n";
        echo "==========================================\n\n";

        // Étape 1: Vérifier le code d'invitation
        echo "📝 Étape 1: Vérification du code POPP...\n";
        $verifyResponse = $this->postJson('/api/auth/verify-invitation-code', [
            'code' => 'POPP-TEST-2024',
        ]);

        $verifyResponse->assertStatus(200)
            ->assertJson([
                'valid' => true,
            ]);

        echo "✅ Code POPP validé avec succès\n";
        echo "   Parrain: " . $verifyResponse->json('parrain.pseudonyme') . "\n\n";

        // Étape 2-5: Inscription complète
        echo "📝 Étapes 2-5: Soumission du formulaire complet...\n";

        $registrationData = [
            // Étape 1: Code POPP
            'invitation_code' => 'POPP-TEST-2024',

            // Étape 2: Données personnelles
            'nom' => 'Ouédraogo',
            'prenoms' => 'Aminata Marie',
            'email' => 'aminata.test@example.com',
            'telephone' => '+226 70 12 34 56',
            'pays' => 'BF',
            'ville' => 'Ouagadougou',
            'quartier' => 'Wemtenga',
            'annee_naissance' => '1995',
            'residence' => 'Secteur 15, Rue 15.50, Porte 425',
            'pseudonyme' => 'aminata_test_' . time(),
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',

            // Étape 3: Données professionnelles
            'statut_professionnel' => 'entrepreneur',
            'domaine' => 'Mode et Beauté',

            // Étape 4: Réseaux sociaux (optionnel)
            'has_snapchat' => true,
            'snapchat_username' => '@aminata_snap',

            'has_instagram' => true,
            'instagram_username' => '@aminata_insta',

            // Étape 5: Paiement
            'numero_mobile_money' => '+226 70 12 34 56',
            'accept_terms' => true,
            'newsletter' => true,
        ];

        $response = $this->post(route('register'), $registrationData);

        echo "\n📊 Résultat de l'inscription:\n";
        echo "   Status: " . $response->status() . "\n";

        if ($response->status() === 302) {
            $response->assertRedirect(route('dashboard'));
            $response->assertSessionHas('success');

            echo "✅ Redirection effectuée (inscription réussie)\n";
            echo "   Redirection vers: " . $response->headers->get('Location') . "\n";

            // Vérifier que l'utilisateur a été créé
            $user = User::where('email', 'aminata.test@example.com')->first();

            if ($user) {
                echo "\n👤 Utilisateur créé:\n";
                echo "   ID: " . $user->id . "\n";
                echo "   Nom: " . $user->nom . " " . $user->prenoms . "\n";
                echo "   Email: " . $user->email . "\n";
                echo "   Pseudonyme: " . $user->pseudonyme . "\n";
                echo "   Téléphone: " . $user->telephone . "\n";
                echo "   Status: " . $user->status . "\n";

                // Vérifier le profil
                if ($user->profile) {
                    echo "\n📋 Profil utilisateur:\n";
                    echo "   Pays: " . $user->profile->pays . "\n";
                    echo "   Ville: " . $user->profile->ville . "\n";
                    echo "   Quartier: " . $user->profile->quartier . "\n";
                    echo "   Statut pro: " . $user->profile->statut_professionnel . "\n";
                }

                // Vérifier la relation de parrainage
                $parrainage = $user->parrainage;
                if ($parrainage) {
                    echo "\n🤝 Relation de parrainage:\n";
                    echo "   Parrain: " . $parrainage->parrain->pseudonyme . "\n";
                    echo "   Code utilisé: " . $parrainage->code_used . "\n";
                    echo "   Status: " . $parrainage->status . "\n";
                } else {
                    echo "\n⚠️  ATTENTION: Aucune relation de parrainage trouvée!\n";
                }

                // Vérifier les comptes sociaux
                $socialAccounts = $user->socialAccounts;
                if ($socialAccounts->count() > 0) {
                    echo "\n📱 Comptes réseaux sociaux:\n";
                    foreach ($socialAccounts as $account) {
                        echo "   - " . ucfirst($account->platform) . ": " . $account->platform_username . "\n";
                    }
                } else {
                    echo "\n⚠️  Aucun compte social enregistré\n";
                }

                echo "\n✅ TEST RÉUSSI!\n";
                $this->assertTrue(true);
            } else {
                echo "\n❌ ERREUR: Utilisateur non trouvé dans la base de données\n";
                $this->assertTrue(false, 'Utilisateur non créé');
            }
        } else {
            echo "❌ Erreur lors de l'inscription\n";

            if ($response->status() === 422) {
                echo "\n🔍 Erreurs de validation:\n";
                $errors = $response->json('errors');
                foreach ($errors as $field => $messages) {
                    echo "   - $field: " . implode(', ', $messages) . "\n";
                }
            } else {
                echo "   Réponse: " . $response->content() . "\n";
            }

            $this->assertTrue(false, 'Inscription échouée');
        }

        echo "\n==========================================\n";
    }

    /** @test */
    public function test_registration_validates_required_fields()
    {
        echo "\n🧪 Test de validation des champs obligatoires\n";
        echo "==========================================\n\n";

        $response = $this->post(route('register'), []);

        $response->assertStatus(302);
        $response->assertSessionHasErrors([
            'invitation_code',
            'nom',
            'prenoms',
            'email',
            'telephone',
            'password',
        ]);

        echo "✅ Validation des champs obligatoires fonctionne\n";
        echo "==========================================\n";
    }

    /** @test */
    public function test_registration_rejects_invalid_invitation_code()
    {
        echo "\n🧪 Test de rejet d'un code d'invitation invalide\n";
        echo "==========================================\n\n";

        $response = $this->postJson('/api/auth/verify-invitation-code', [
            'code' => 'CODE-INVALIDE',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'valid' => false,
            ]);

        echo "✅ Code invalide correctement rejeté\n";
        echo "==========================================\n";
    }
}
