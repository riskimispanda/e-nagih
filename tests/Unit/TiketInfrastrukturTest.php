<?php

namespace Tests\Unit;

use App\Models\Lokasi;
use App\Models\ODC;
use App\Models\ODP;
use App\Models\Roles;
use App\Models\Server;
use App\Models\TiketInfrastruktur;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class TiketInfrastrukturTest extends TestCase
{
    public function test_model_helpers_return_expected_hierarchy_and_duration(): void
    {
        $server = new Server(['lokasi_server' => 'POP Pusat']);
        $olt = new Lokasi(['nama_lokasi' => 'OLT-01']);
        $olt->setRelation('server', $server);

        $odc = new ODC(['nama_odc' => 'ODC-A']);
        $odc->setRelation('olt', $olt);

        $odp = new ODP(['nama_odp' => 'ODP-A1']);
        $odp->setRelation('odc', $odc);

        $tiket = new TiketInfrastruktur([
            'target_type' => 'odp',
            'target_id' => 10,
            'opened_at' => Carbon::parse('2026-12-17 10:00:00'),
            'closed_at' => Carbon::parse('2026-12-17 12:15:00'),
            'material_digunakan' => [
                ['perangkat_id' => 1, 'nama_perangkat' => 'Kabel Dropcore', 'qty' => 25],
            ],
        ]);
        $tiket->setRelation('odpTarget', $odp);

        $this->assertSame('ODP-A1', $tiket->target_name);
        $this->assertSame('POP Pusat › OLT-01 › ODC-A › ODP-A1', $tiket->target_hierarchy);
        $this->assertSame('2 jam 15 menit', $tiket->duration_label);
        $this->assertIsArray($tiket->material_digunakan);
        $this->assertSame(25, $tiket->material_digunakan[0]['qty']);
    }

    public function test_infra_ticket_views_render_cleanly(): void
    {
        $role = new Roles(['name' => 'Super Admin']);
        $user = new User(['name' => 'NOC Tester', 'profile' => 'assets/img/avatars/1.png']);
        $user->id = 1;
        $user->setRelation('roles', $role);
        Auth::setUser($user);
        View::share('errors', new \Illuminate\Support\ViewErrorBag());

        $server = new Server(['lokasi_server' => 'POP Barat']);
        $olt = new Lokasi(['nama_lokasi' => 'OLT-Barat']);
        $olt->setRelation('server', $server);
        $odc = new ODC(['nama_odc' => 'ODC-B1']);
        $odc->setRelation('olt', $olt);
        $odp = new ODP(['nama_odp' => 'ODP-B1-01', 'rasio' => '1:8', 'port_out' => '1', 'redaman' => '-20.5']);
        $odp->id = 5;
        $odp->setRelation('odc', $odc);

        $openHtml = View::make('Helpdesk.tiket.open-tiket-infra', [
            'users' => $user,
            'roles' => $role,
            'type' => 'odp',
            'target' => $odp,
            'affectedCustomers' => 12,
            'defaultPrioritas' => 'normal',
            'kategoriList' => TiketInfrastruktur::KATEGORI_LIST,
            'prioritasList' => TiketInfrastruktur::PRIORITAS_LIST,
        ])->render();

        $this->assertStringContainsString('ODP-B1-01', $openHtml);
        $this->assertStringContainsString('12 Pelanggan', $openHtml);
        $this->assertStringNotContainsString('name="teknisi_id"', $openHtml);

        $tiket = new TiketInfrastruktur([
            'kode_tiket' => 'INF-ODP-20261217-001',
            'target_type' => 'odp',
            'target_id' => 5,
            'kategori_gangguan' => 'Redaman Tinggi',
            'prioritas' => 'high',
            'keterangan' => 'Redaman naik di atas -26 dBm',
            'affected_customers_count' => 12,
            'status' => 'open',
            'opened_at' => Carbon::now(),
        ]);
        $tiket->id = 99;
        $tiket->setRelation('odpTarget', $odp);
        $tiket->setRelation('openedBy', $user);

        $closeHtml = View::make('Helpdesk.tiket.confirm-closed-tiket-infra', [
            'users' => $user,
            'roles' => $role,
            'tiket' => $tiket,
            'teknisiList' => new Collection([$user]),
            'installedDevices' => new Collection(),
            'availableDevices' => new Collection(),
            'consumableMaterials' => new Collection(),
        ])->render();

        $this->assertStringContainsString('INF-ODP-20261217-001', $closeHtml);
        $this->assertStringContainsString('name="foto_selesai"', $closeHtml);
        $this->assertStringContainsString('name="old_modem_detail_id"', $closeHtml);
        $this->assertStringContainsString('name="new_modem_detail_id"', $closeHtml);
        $this->assertStringContainsString('addMaterialRowBtn', $closeHtml);

        $paginator = new LengthAwarePaginator([$tiket], 1, 15, 1);
        $historyHtml = View::make('Helpdesk.tiket.history-tiket-infra', [
            'users' => $user,
            'roles' => $role,
            'type' => 'odp',
            'target' => $odp,
            'tickets' => $paginator,
        ])->render();

        $this->assertStringContainsString('INF-ODP-20261217-001', $historyHtml);
    }
}
