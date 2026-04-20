<?php

namespace App\Livewire\SuperAdmin;

use Livewire\Component;
use App\Models\Sekolah;
use App\Models\requestAdmin;
use App\Models\User;
use App\Models\Chat;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use Livewire\Attributes\Layout;
#[Layout('layouts.SprAdmin')]
class Dashboard extends Component
{
    // Statistik utama
    public $schoolCount;
    public $adminRequestCount;
    public $studentCount;
    public $userCount;

    // Statistik pretest/posttest
    public $pretestScores;
    public $posttestScores;

    // Data penggunaan website
    public $dailyUsage;
    public $bulanTarget;

    // Permintaan admin
    public $adminRequests;

    public function mount()
    {
        // Ambil permintaan admin (max 5)
        $this->adminRequests = RequestAdmin::with(['user', 'sekolah'])
            ->where('status_permintaan', 'menunggu')
            ->latest()
            ->take(5)
            ->get();

        // Hitung jumlah entitas
        $this->schoolCount = Sekolah::count();
        $this->adminRequestCount = RequestAdmin::count();
        $this->studentCount = User::has('sekolah')->count();
        $this->userCount = User::count();

        // Ambil semua nilai pretest & posttest
        $users = User::all();
        $this->pretestScores = $users->pluck('pretest_score')->toArray();
        $this->posttestScores = $users->pluck('posttest_score')->toArray();

        // Default bulan: bulan ini
        $this->bulanTarget = Carbon::now()->format('Y-m');
        $this->loadDailyUsage();
    }

    public function updatedBulanTarget()
    {
        $this->loadDailyUsage();
    }

    protected function loadDailyUsage()
    {
        $carbonTarget = Carbon::createFromFormat('Y-m', $this->bulanTarget);

        $data = DB::table('sessions')
            ->selectRaw('DATE(FROM_UNIXTIME(last_activity)) as tanggal, COUNT(DISTINCT user_id) as total')
            ->whereBetween('last_activity', [
                $carbonTarget->startOfMonth()->timestamp,
                $carbonTarget->endOfMonth()->timestamp
            ])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->pluck('total', 'tanggal')
            ->toArray();

        $this->dailyUsage = $data;

        // Emit event ke frontend agar Chart.js refresh
        $this->dispatch('refreshChart', array_keys($data), array_values($data));
    }

    public function render()
    {
        $chats = Chat::with(['user', 'sekolah'])
            ->latest('created_at')
            ->take(10)
            ->get();

        $adminRequestCount = requestAdmin::where('status_permintaan', 'menunggu')->count();
        return view('livewire.super-admin.dashboard', [
            'schoolCount' => $this->schoolCount,
            'adminRequestCount' => $adminRequestCount,
            'studentCount' => $this->studentCount,
            'userCount' => $this->userCount,
            'pretestScores' => $this->pretestScores,
            'posttestScores' => $this->posttestScores,
            'dailyUsage' => $this->dailyUsage,
            'bulanTarget' => $this->bulanTarget,
            'adminRequests' => $this->adminRequests,
            'chats' => $chats,
        ]);
    }
}