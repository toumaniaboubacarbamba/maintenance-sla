<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\SlaLevel;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Once;
use Tests\TestCase;

class ServiceRoutingAndPermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        Once::flush();
        parent::tearDown();
    }

    public function test_seeder_creates_the_four_configured_services(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertEqualsCanonicalizing(
            ['Service Technique', 'Service Commercial', 'Service SAP', 'Service PMO'],
            Client::pluck('name')->all()
        );
    }

    public function test_declaring_ticket_notifies_target_service_responsable_and_super_admin_only(): void
    {
        $this->seed(DatabaseSeeder::class);

        $serviceSap = Client::where('name', 'Service SAP')->firstOrFail();
        $serviceCommercial = Client::where('name', 'Service Commercial')->firstOrFail();

        $superAdmin = User::factory()->create(['role' => 'admin']);
        $respSap = User::factory()->create(['role' => 'responsable', 'client_id' => $serviceSap->id]);
        $respCommercial = User::factory()->create(['role' => 'responsable', 'client_id' => $serviceCommercial->id]);
        $demandeur = User::factory()->create(['role' => 'client']);

        $this->actingAs($demandeur);

        Ticket::create([
            'client_id' => $serviceSap->id,
            'title' => 'Erreur de facturation sur module SAP',
            'status' => 'ouvert',
        ]);

        $this->assertSame(1, $respSap->notifications()->count());
        $this->assertSame(1, $superAdmin->notifications()->count());
        $this->assertSame(0, $respCommercial->notifications()->count());
    }

    public function test_service_responsable_sees_only_their_service_tickets_while_super_admin_sees_all(): void
    {
        $this->seed(DatabaseSeeder::class);

        $serviceSap = Client::where('name', 'Service SAP')->firstOrFail();
        $serviceCommercial = Client::where('name', 'Service Commercial')->firstOrFail();

        $superAdmin = User::factory()->create(['role' => 'admin']);
        $respSap = User::factory()->create(['role' => 'responsable', 'client_id' => $serviceSap->id]);
        $demandeur = User::factory()->create(['role' => 'client']);

        $this->actingAs($demandeur);

        $ticketSap = Ticket::create([
            'client_id' => $serviceSap->id,
            'title' => 'Incident SAP uniquement',
            'status' => 'ouvert',
        ]);

        $ticketCommercial = Ticket::create([
            'client_id' => $serviceCommercial->id,
            'title' => 'Incident Commercial uniquement',
            'status' => 'ouvert',
        ]);

        // Responsable SAP : voit son ticket SAP, ne voit pas le ticket Commercial
        $responseSap = $this->actingAs($respSap)->get('/admin/tickets');
        $responseSap->assertOk();
        $responseSap->assertSee('Incident SAP uniquement');
        $responseSap->assertDontSee('Incident Commercial uniquement');
        $responseSap->assertSee('Assigné à');
        $responseSap->assertSee('Description');

        // Responsable SAP : peut éditer son ticket SAP mais pas le ticket Commercial
        $this->actingAs($respSap)->get("/admin/tickets/{$ticketSap->id}/edit")->assertOk();
        $this->actingAs($respSap)->get("/admin/tickets/{$ticketCommercial->id}/edit")->assertNotFound();

        // Super-admin (Service Technique) : voit tous les incidents de tous les services
        $responseAdmin = $this->actingAs($superAdmin)->get('/admin/tickets');
        $responseAdmin->assertOk();
        $responseAdmin->assertSee('Incident SAP uniquement');
        $responseAdmin->assertSee('Incident Commercial uniquement');
    }

    public function test_demandeur_sees_their_own_tickets_with_resolution_due_date_and_service_select(): void
    {
        Carbon::setTestNow('2026-12-29 09:00:00');
        $this->seed(DatabaseSeeder::class);

        $serviceSap = Client::where('name', 'Service SAP')->firstOrFail();
        $servicePmo = Client::where('name', 'Service PMO')->firstOrFail();
        $sla = SlaLevel::where('name', 'P1 Critique')->firstOrFail();

        $demandeur1 = User::factory()->create(['role' => 'client']);
        $demandeur2 = User::factory()->create(['role' => 'client']);

        $this->actingAs($demandeur1);
        $ticket1 = Ticket::create([
            'client_id' => $serviceSap->id,
            'sla_level_id' => $sla->id,
            'title' => 'Mon incident SAP avec délai',
            'status' => 'ouvert',
        ]);

        $this->actingAs($demandeur2);
        Ticket::create([
            'client_id' => $servicePmo->id,
            'title' => 'Incident d un autre demandeur',
            'status' => 'ouvert',
        ]);

        // Liste client : le demandeur 1 voit son incident et son délai de résolution, pas celui du demandeur 2
        $listResponse = $this->actingAs($demandeur1)->get('/client/tickets');
        $listResponse->assertOk();
        $listResponse->assertSee('Délai de résolution');
        $listResponse->assertSee('Mon incident SAP avec délai');
        $listResponse->assertSee($ticket1->resolution_due_at->format('d/m/Y H:i'));
        $listResponse->assertSee('Service SAP');
        $listResponse->assertDontSee('Incident d un autre demandeur');

        // Formulaire de déclaration client : champ Service concerné + champ Description (sans "Objet")
        $createResponse = $this->actingAs($demandeur1)->get('/client/tickets/create');
        $createResponse->assertOk();
        $createResponse->assertSee('Service concerné');
        $createResponse->assertSee('Description');
    }

    public function test_status_change_notifies_the_declarant_and_service_responsable(): void
    {
        $this->seed(DatabaseSeeder::class);

        $serviceSap = Client::where('name', 'Service SAP')->firstOrFail();
        $respSap = User::factory()->create(['role' => 'responsable', 'client_id' => $serviceSap->id]);
        $tech = User::factory()->create(['role' => 'technicien', 'client_id' => $serviceSap->id]);
        $demandeur = User::factory()->create(['role' => 'client']);

        $this->actingAs($demandeur);
        $ticket = Ticket::create([
            'client_id' => $serviceSap->id,
            'technician_id' => $tech->id,
            'title' => 'Blocage connexion SAP',
            'status' => 'ouvert',
        ]);

        // Vider les notifications de création avant de tester le changement de statut
        $respSap->notifications()->delete();

        $this->actingAs($tech);
        $ticket->update(['status' => 'en_cours']);

        $this->assertSame(1, $demandeur->notifications()->count());
        $this->assertSame(1, $respSap->notifications()->count());
    }

    public function test_technical_member_can_declare_ticket_for_commercial_service_in_unified_workspace(): void
    {
        Carbon::setTestNow('2026-12-29 09:00:00');
        $this->seed(DatabaseSeeder::class);

        $serviceTech = Client::where('name', 'Service Technique')->firstOrFail();
        $serviceCommercial = Client::where('name', 'Service Commercial')->firstOrFail();
        $sla = SlaLevel::where('name', 'P2 Majeure')->firstOrFail();

        $membreTech = User::factory()->create([
            'role' => 'technicien',
            'client_id' => $serviceTech->id,
        ]);
        $respCommercial = User::factory()->create([
            'role' => 'responsable',
            'client_id' => $serviceCommercial->id,
        ]);

        // Un membre du Service Technique peut ouvrir "Mes demandes" et créer un ticket vers Service Commercial
        $this->actingAs($membreTech)->get('/admin/mes-demandes/create')
            ->assertOk()
            ->assertSee('Service concerné')
            ->assertSee('Description');

        $ticketPourCommercial = Ticket::create([
            'client_id' => $serviceCommercial->id,
            'sla_level_id' => $sla->id,
            'title' => 'Besoin de devis client urgent',
            'status' => 'ouvert',
        ]);

        // Ticket assigné au membre du Service Technique
        $ticketAssigne = Ticket::create([
            'client_id' => $serviceTech->id,
            'technician_id' => $membreTech->id,
            'title' => 'Maintenance serveur interne',
            'status' => 'en_cours',
        ]);

        // Dans "Mes demandes", le membre Tech voit sa demande au Commercial avec le délai de résolution
        $this->actingAs($membreTech)->get('/admin/mes-demandes')
            ->assertOk()
            ->assertSee('Besoin de devis client urgent')
            ->assertSee('Service Commercial')
            ->assertSee($ticketPourCommercial->resolution_due_at->format('d/m/Y H:i'));

        // Dans "Incidents à traiter", il voit uniquement ce qui lui est assigné (pas son ticket vers le Commercial)
        $this->actingAs($membreTech)->get('/admin/tickets')
            ->assertOk()
            ->assertSee('Maintenance serveur interne')
            ->assertDontSee('Besoin de devis client urgent');

        // Le responsable Commercial reçoit la notif et voit le ticket dans "Incidents à traiter"
        $this->assertGreaterThanOrEqual(1, $respCommercial->notifications()->count());
        $this->actingAs($respCommercial)->get('/admin/tickets')
            ->assertOk()
            ->assertSee('Besoin de devis client urgent')
            ->assertDontSee('Maintenance serveur interne');
    }
}
