<?php

namespace App\Livewire\Results;

use App\Models\Result;
use App\Models\Setting;
use App\Services\GradeService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Grades extends Component
{
    /** @var array<int, array{gred: string, min: string, max: string}> */
    public array $ranges = [];
    public ?string $error = null;
    public ?string $saved = null;

    public function mount(): void
    {
        $this->load(GradeService::ranges());
    }

    private function load(array $ranges): void
    {
        $this->ranges = collect($ranges)->map(fn ($r) => ['gred' => (string) $r['gred'], 'min' => (string) $r['min'], 'max' => (string) $r['max']])->all();
    }

    public function addRow(): void
    {
        $this->ranges[] = ['gred' => '', 'min' => '', 'max' => ''];
    }

    public function removeRow(int $i): void
    {
        unset($this->ranges[$i]);
        $this->ranges = array_values($this->ranges);
    }

    public function save(): void
    {
        $this->error = $this->saved = null;

        $clean = [];
        foreach ($this->ranges as $r) {
            $gred = trim($r['gred']);
            if ($gred === '' || ! ctype_digit(trim($r['min'])) || ! ctype_digit(trim($r['max']))) {
                $this->error = __('Setiap baris mesti mempunyai gred, markah minimum dan maksimum.');
                return;
            }
            $clean[] = ['gred' => mb_substr($gred, 0, 3), 'min' => (int) $r['min'], 'max' => (int) $r['max']];
        }

        usort($clean, fn ($a, $b) => $a['min'] <=> $b['min']);
        $expect = 0;
        foreach ($clean as $r) {
            if ($r['min'] !== $expect || $r['max'] < $r['min'] || $r['max'] > 100) {
                $this->error = __('Julat mesti bersambung tanpa jurang atau pertindihan, dari 0 hingga 100.');
                return;
            }
            $expect = $r['max'] + 1;
        }
        if ($expect !== 101 || count(array_unique(array_column($clean, 'gred'))) !== count($clean)) {
            $this->error = __('Julat mesti bersambung tanpa jurang atau pertindihan, dari 0 hingga 100.');
            return;
        }

        Setting::putValue('grade_ranges', array_reverse($clean));
        $this->load(array_reverse($clean));
        $this->saved = __('Julat gred disimpan.');
    }

    public function resetDefault(): void
    {
        Setting::where('name', 'grade_ranges')->delete();
        $this->load(GradeService::DEFAULT_RANGES);
        $this->error = null;
        $this->saved = __('Julat gred dikembalikan kepada asal.');
    }

    /** Re-grades every saved result with the current ranges. */
    public function recalculate(): void
    {
        $n = 0;
        foreach (Result::all() as $r) {
            $g = GradeService::gradeFor($r->markah);
            $r->update(['gred' => $g, 'status' => GradeService::statusFor($g)]);
            $n++;
        }
        $this->saved = __('Gred dikira semula untuk :n keputusan.', ['n' => $n]);
    }

    public function render()
    {
        return view('livewire.results.grades');
    }
}