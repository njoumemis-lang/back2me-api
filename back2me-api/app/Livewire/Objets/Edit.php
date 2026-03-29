<?php
namespace App\Livewire\Objets;

use App\Models\Category;
use App\Models\Objet;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use AuthorizesRequests, WithFileUploads;

    public Objet $objet;
    public $name, $category_id, $location, $description, $found_date, $status;
    public $photo;

    public function mount(Objet $objet)
    {
        $this->authorize('update', $objet);
        $this->objet      = $objet;
        $this->name       = $objet->name;
        $this->category_id = $objet->category_id;
        $this->location   = $objet->location;
        $this->description = $objet->description;
        $this->found_date = $objet->found_date?->toDateString();
        $this->status     = $objet->status;
    }

    public function save()
    {
        $this->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location'    => 'required|string|max:255',
            'found_date'  => 'required|date',
            'status'      => 'required|in:found,unclaimed,returned',
            'photo'       => 'nullable|image|max:2048',
        ]);

        $payload = [
            'name'        => $this->name,
            'category_id' => $this->category_id,
            'location'    => $this->location,
            'description' => $this->description,
            'found_date'  => $this->found_date,
            'status'      => $this->status,
        ];

        if ($this->photo) {
            $path = $this->photo->store('objets', 'public');
            $payload['photo_url'] = \Storage::url($path);
        }

        $this->objet->update($payload);

        session()->flash('success', 'Objet modifié avec succès.');
        return redirect()->route('objets.show', $this->objet->id);
    }

    public function render()
    {
        return view('livewire.objets.edit', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}