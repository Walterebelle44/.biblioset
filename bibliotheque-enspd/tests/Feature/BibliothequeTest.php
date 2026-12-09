<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Emprunt;
use App\Models\Parametre;
use App\Models\Passage;
use App\Models\Penalite;
use App\Models\User;
use App\Services\BibliothequeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BibliothequeTest extends TestCase
{
    use RefreshDatabase;

    private User $biblio;

    private User $etudiant;

    private User $enseignant;

    private BibliothequeService $service;

    protected function setUp(): void
    {
        parent::setUp();

        Parametre::set('token_porte', (string) Str::uuid());
        $this->biblio = User::factory()->create(['role' => 'bibliothecaire', 'statut' => 'valide']);
        $this->etudiant = User::factory()->create(['role' => 'etudiant', 'statut' => 'valide']);
        $this->enseignant = User::factory()->create(['role' => 'enseignant', 'statut' => 'valide']);
        $this->service = app(BibliothequeService::class);
    }

    private function doc(array $attrs = []): Document
    {
        return Document::create(array_merge([
            'type' => 'livre', 'titre' => 'Doc '.Str::random(6), 'cote' => Str::random(8),
            'quantite' => 2, 'disponibles' => 2,
        ], $attrs));
    }

    public function test_accueil_accessible_aux_visiteurs(): void
    {
        $this->get('/')->assertOk();
        $this->get('/inscription')->assertOk();
        $this->get('/connexion')->assertOk();
    }

    public function test_visiteur_limite_a_accueil_inscription_connexion(): void
    {
        $this->get('/catalogue')->assertRedirect('/connexion');
        $this->get('/tableau-de-bord')->assertRedirect('/connexion');
        $this->get('/admin/utilisateurs')->assertRedirect('/connexion');
    }

    public function test_inscription_cree_compte_en_attente(): void
    {
        $response = $this->post('/inscription', [
            'name' => 'Nouveau', 'email' => 'n@enspd.cm',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'role' => 'etudiant',
            'justificatif' => UploadedFile::fake()->create('carte.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect('/connexion');
        $this->assertDatabaseHas('users', ['email' => 'n@enspd.cm', 'statut' => 'en_attente']);
    }

    public function test_compte_non_valide_ne_peut_pas_se_connecter_ni_emprunter(): void
    {
        $user = User::factory()->create(['role' => 'etudiant', 'statut' => 'en_attente', 'password' => bcrypt('password123')]);

        $this->post('/connexion', ['email' => $user->email, 'password' => 'password123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_validation_puis_connexion(): void
    {
        $user = User::factory()->create(['role' => 'etudiant', 'statut' => 'en_attente', 'password' => bcrypt('password123')]);

        $this->actingAs($this->biblio)->post("/bibliothecaire/comptes/{$user->id}/valider");
        $this->assertEquals('valide', $user->fresh()->statut);

        auth()->logout();

        $this->post('/connexion', ['email' => $user->email, 'password' => 'password123'])
            ->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    public function test_chaque_scan_cree_passage_horodate_alterne(): void
    {
        $token = Parametre::get('token_porte');
        $this->actingAs($this->etudiant);

        $this->get("/porte/{$token}")->assertOk();
        $this->assertEquals('entree', Passage::latest('id')->first()->sens);

        $this->get("/porte/{$token}")->assertOk();
        $this->assertEquals('sortie', Passage::latest('id')->first()->sens);

        $this->assertCount(2, Passage::where('user_id', $this->etudiant->id)->get());
    }

    public function test_mauvais_token_porte_refuse(): void
    {
        $this->actingAs($this->etudiant)->get('/porte/token-invalide')->assertNotFound();
    }

    public function test_reservation_expire_apres_24h(): void
    {
        $doc = $this->doc();
        $reservation = $this->service->reserver($this->etudiant, $doc);
        $this->assertEquals(1, $doc->fresh()->disponibles);

        $reservation->update(['expire_at' => now()->subMinute()]);
        $this->artisan('biblio:maintenance')->assertSuccessful();

        $this->assertEquals('expiree', $reservation->fresh()->statut);
        $this->assertEquals(2, $doc->fresh()->disponibles);
    }

    public function test_limite_3_documents_etudiant_et_5_enseignant(): void
    {
        foreach (range(1, 3) as $i) {
            $this->service->emprunter($this->etudiant, $this->doc(), $this->biblio);
        }
        $this->expectException(ValidationException::class);
        try {
            $this->service->emprunter($this->etudiant, $this->doc(), $this->biblio);
        } finally {
            foreach (range(1, 5) as $i) {
                $this->service->emprunter($this->enseignant, $this->doc(), $this->biblio);
            }
            $this->assertEquals(5, $this->enseignant->empruntsEnCours()->count());
        }
    }

    public function test_penalite_600_fcfa_pour_2_documents_3_jours_retard(): void
    {
        foreach (range(1, 2) as $i) {
            $doc = $this->doc();
            $emprunt = Emprunt::create([
                'user_id' => $this->etudiant->id, 'document_id' => $doc->id,
                'enregistre_par' => $this->biblio->id,
                'emprunte_at' => now()->subDays(17),
                'date_echeance' => now()->subDays(3),
            ]);
            $this->service->retourner($emprunt, $this->biblio);
        }

        $total = Penalite::where('user_id', $this->etudiant->id)->sum('montant');
        $this->assertEquals(600, $total);
        $this->assertTrue($this->etudiant->aBlocage());
    }

    public function test_penalite_impayee_bloque_nouvel_emprunt(): void
    {
        $emprunt = Emprunt::create([
            'user_id' => $this->etudiant->id, 'document_id' => $this->doc()->id,
            'enregistre_par' => $this->biblio->id,
            'emprunte_at' => now(), 'date_echeance' => now(),
        ]);
        Penalite::create([
            'emprunt_id' => $emprunt->id,
            'user_id' => $this->etudiant->id, 'montant' => 100, 'jours_retard' => 1,
        ]);

        $this->expectException(ValidationException::class);
        $this->service->emprunter($this->etudiant, $this->doc(), $this->biblio);
    }

    public function test_correction_passage_est_journalisee(): void
    {
        $this->actingAs($this->biblio)->post('/bibliothecaire/passages/correction', [
            'user_id' => $this->etudiant->id, 'sens' => 'sortie', 'note' => 'Oubli de badgeage',
        ]);

        $this->assertDatabaseHas('passages', ['user_id' => $this->etudiant->id, 'sens' => 'sortie', 'correction' => true]);
        $this->assertDatabaseHas('journaux', ['action' => 'passage_correction']);
    }

    public function test_etudiant_ne_peut_pas_acceder_fonctions_bibliothecaire(): void
    {
        $this->actingAs($this->etudiant)->get('/bibliothecaire/emprunts')->assertForbidden();
        $this->actingAs($this->etudiant)->get('/admin/utilisateurs')->assertForbidden();
    }

    public function test_bibliothecaire_pas_admin(): void
    {
        $this->actingAs($this->biblio)->get('/bibliothecaire/emprunts')->assertOk();
        $this->actingAs($this->biblio)->get('/admin/utilisateurs')->assertForbidden();
    }
}
