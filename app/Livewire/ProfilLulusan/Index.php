<?php

namespace App\Livewire\ProfilLulusan;

use App\Models\ProfilLulusan;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('components.app-layout')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $kode_pl, $nama_pl, $deskripsi, $status = true;
    public $profilLulusanId;
    public $isModalOpen = false;

    protected $rules = [
        'kode_pl' => 'required|string|max:255|unique:profil_lulusans,kode_pl',
        'nama_pl' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'status' => 'boolean',
    ];

    public function render()
    {
        $profilLulusans = ProfilLulusan::where('kode_pl', 'like', '%' . $this->search . '%')
            ->orWhere('nama_pl', 'like', '%' . $this->search . '%')
            ->orWhere('deskripsi', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.profil-lulusan.index', compact('profilLulusans'));
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    private function resetInputFields()
    {
        $this->kode_pl = '';
        $this->nama_pl = '';
        $this->deskripsi = '';
        $this->status = true;
        $this->profilLulusanId = null;
        $this->resetErrorBag();
    }

    public function store()
    {
        $this->validate();

        ProfilLulusan::updateOrCreate(
            ['id' => $this->profilLulusanId],
            [
                'kode_pl' => $this->kode_pl,
                'nama_pl' => $this->nama_pl,
                'deskripsi' => $this->deskripsi,
                'status' => $this->status,
            ]
        );

        session()->flash('message', 
            $this->profilLulusanId ? 'Profil Lulusan updated successfully.' : 'Profil Lulusan created successfully.'
        );

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $profilLulusan = ProfilLulusan::findOrFail($id);
        $this->profilLulusanId = $id;
        $this->kode_pl = $profilLulusan->kode_pl;
        $this->nama_pl = $profilLulusan->nama_pl;
        $this->deskripsi = $profilLulusan->deskripsi;
        $this->status = $profilLulusan->status;

        $this->openModal();
    }

    public function delete($id)
    {
        ProfilLulusan::find($id)->delete();
        session()->flash('message', 'Profil Lulusan deleted successfully.');
    }

    public function exportPdf()
    {
        $profilLulusans = ProfilLulusan::all();
        $pdf = Pdf::loadView('exports.profil-lulusans-pdf', compact('profilLulusans'));
        return response()->streamDownload(fn() => print($pdf->output()), 'profil-lulusans.pdf');
    }
}
