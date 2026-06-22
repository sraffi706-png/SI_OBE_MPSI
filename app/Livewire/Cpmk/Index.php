<?php

namespace App\Livewire\Cpmk;

use App\Models\Cpmk;
use App\Models\Cpl;
use App\Models\MataKuliah;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.app-layout')]
class Index extends Component
{
    public $selectedMataKuliahId = null;
    public $isModalOpen = false;
    public $isMappingModalOpen = false;
    public $cpmkId = null;
    public $kode_cpmk;
    public $deskripsi;
    public $bobot;
    public $target;
    public $selectedCpls = [];

    protected $rules = [
        'kode_cpmk' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'bobot' => 'required|numeric|min:0|max:100',
        'target' => 'required|string|max:255',
    ];

    public function openModal()
    {
        $this->resetValidation();
        $this->reset(['cpmkId', 'kode_cpmk', 'deskripsi', 'bobot', 'target']);
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $cpmk = Cpmk::findOrFail($id);
        $this->cpmkId = $id;
        $this->kode_cpmk = $cpmk->kode_cpmk;
        $this->deskripsi = $cpmk->deskripsi;
        $this->bobot = $cpmk->bobot;
        $this->target = $cpmk->target;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        Cpmk::updateOrCreate(
            ['id' => $this->cpmkId],
            [
                'mata_kuliah_id' => $this->selectedMataKuliahId,
                'kode_cpmk' => $this->kode_cpmk,
                'deskripsi' => $this->deskripsi,
                'bobot' => $this->bobot,
                'target' => $this->target,
            ]
        );

        $this->isModalOpen = false;
        $this->reset(['cpmkId', 'kode_cpmk', 'deskripsi', 'bobot', 'target']);
        session()->flash('message', $this->cpmkId ? 'CPMK berhasil diperbarui!' : 'CPMK berhasil ditambahkan!');
    }

    public function openMappingModal($id)
    {
        $cpmk = Cpmk::findOrFail($id);
        $this->cpmkId = $id;
        $this->selectedCpls = $cpmk->cpls->pluck('id')->toArray();
        $this->isMappingModalOpen = true;
    }

    public function saveMapping()
    {
        $cpmk = Cpmk::findOrFail($this->cpmkId);
        $cpmk->cpls()->sync($this->selectedCpls);
        $this->isMappingModalOpen = false;
        $this->selectedCpls = [];
        $this->cpmkId = null;
        session()->flash('message', 'Mapping CPL berhasil diperbarui!');
    }

    public function delete($id)
    {
        Cpmk::findOrFail($id)->delete();
        session()->flash('message', 'CPMK berhasil dihapus!');
    }

    public function render()
    {
        $mataKuliahs = MataKuliah::all();
        $cpmks = collect();
        $cpls = Cpl::all();

        if ($this->selectedMataKuliahId) {
            $cpmks = Cpmk::where('mata_kuliah_id', $this->selectedMataKuliahId)->with('cpls')->get();
        }

        return view('livewire.cpmk.index', compact('mataKuliahs', 'cpmks', 'cpls'));
    }
}
