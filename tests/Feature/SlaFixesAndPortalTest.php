<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Client;
use App\Models\Holiday;
use App\Models\SlaLevel;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Once;
use Tests\TestCase;

class SlaFixesAndPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        Once::flush();
        parent::tearDown();
    }

    public function test_landing_page_renders_syteg_portal_links(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SYTEG Maintenance');
        $response->assertSee('Mes demandes');
        $response->assertSee('Incidents à traiter');
        $response->assertSee('/admin');
    }

    public function test_landing_page_shows_direct_shortcut_for_authenticated_user(): void
    {
        $client = Client::create(['name' => 'Service Commercial']);
        $membre = User::factory()->create([
            'role' => 'technicien',
            'client_id' => $client->id,
        ]);

        $response = $this->actingAs($membre)->get('/');

        $response->assertOk();
        $response->assertSee($membre->name);
        $response->assertSee('Ouvrir mon espace SYTEG');
    }

    public function test_verifier_sla_notifies_admins_when_unassigned_ticket_is_at_risk(): void
    {
        Carbon::setTestNow('2026-12-29 09:00:00'); // Mardi, heures ouvrées

        $admin = User::factory()->create(['role' => 'admin']);
        $client = Client::create(['name' => 'Direction']);
        $sla = SlaLevel::create([
            'name' => 'P1 Critique',
            'response_minutes' => 60,
            'resolution_minutes' => 480,
        ]);

        $ticket = Ticket::create([
            'client_id' => $client->id,
            'sla_level_id' => $sla->id,
            'title' => 'Serveur inaccessible',
            'status' => 'ouvert',
        ]);

        // 15 minutes après création : il reste 45 min ouvrées (<= 60 min) => "À risque"
        Carbon::setTestNow('2026-12-29 09:15:00');

        $this->artisan('sla:verifier')->assertSuccessful();

        $ticket->refresh();
        $this->assertSame('À risque', $ticket->sla_alert);
        $this->assertSame(
            1,
            $admin->notifications()->get()->filter(
                fn ($notification): bool => str_contains($notification->data['title'] ?? '', 'SLA À risque')
            )->count()
        );
    }

    public function test_verifier_sla_does_not_silence_alert_when_no_recipient_exists(): void
    {
        Carbon::setTestNow('2026-12-29 09:00:00');

        $client = Client::create(['name' => 'Logistique']);
        $sla = SlaLevel::create([
            'name' => 'P1 Critique',
            'response_minutes' => 60,
            'resolution_minutes' => 480,
        ]);

        $ticket = Ticket::create([
            'client_id' => $client->id,
            'sla_level_id' => $sla->id,
            'title' => 'Panne réseau',
            'status' => 'ouvert',
        ]);

        Carbon::setTestNow('2026-12-29 09:15:00');

        $this->artisan('sla:verifier')->assertSuccessful();

        $ticket->refresh();
        $this->assertNull($ticket->sla_alert);
    }

    public function test_reopening_a_resolved_ticket_clears_resolved_at(): void
    {
        Carbon::setTestNow('2026-12-29 09:00:00');

        $client = Client::create(['name' => 'RH']);
        $sla = SlaLevel::create([
            'name' => 'P2 Majeure',
            'response_minutes' => 240,
            'resolution_minutes' => 960,
        ]);

        $ticket = Ticket::create([
            'client_id' => $client->id,
            'sla_level_id' => $sla->id,
            'title' => 'Imprimante bloquée',
            'status' => 'ouvert',
        ]);

        $ticket->update(['status' => 'resolu']);
        $ticket->refresh();
        $this->assertNotNull($ticket->resolved_at);
        $this->assertSame('Respecté', $ticket->etatSla());

        $ticket->update(['status' => 'en_cours']);
        $ticket->refresh();
        $this->assertNull($ticket->resolved_at);
        $this->assertSame('En cours', $ticket->etatSla());
    }

    public function test_database_seeder_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, Client::count());
        $this->assertSame(3, SlaLevel::count());
        $this->assertSame(11, Holiday::count());
    }

    public function test_admin_and_client_filament_pages_render_without_error(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = Client::create(['name' => 'Accueil']);
        $demandeur = User::factory()->create([
            'role' => 'client',
            'client_id' => $client->id,
        ]);

        Article::create([
            'title' => 'Redémarrer le poste',
            'category' => 'Matériel',
            'content' => 'Maintenir le bouton 5 secondes.',
            'published' => true,
        ]);

        $this->actingAs($admin)->get('/admin/mes-demandes')->assertOk();
        $this->actingAs($admin)->get('/admin/mes-demandes/create')->assertOk();
        $this->actingAs($admin)->get('/admin/tickets')->assertOk();
        $this->actingAs($admin)->get('/admin/articles')->assertOk();
        $this->actingAs($admin)->get('/admin/clients')->assertOk();
        $this->actingAs($admin)->get('/admin/sla-levels')->assertOk();
        $this->actingAs($admin)->get('/admin/holidays')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();

        $this->actingAs($demandeur)->get('/admin/mes-demandes')->assertOk();
        $this->actingAs($demandeur)->get('/admin/articles')->assertOk();
        $this->actingAs($demandeur)->get('/admin/tickets')->assertForbidden();
    }
}
