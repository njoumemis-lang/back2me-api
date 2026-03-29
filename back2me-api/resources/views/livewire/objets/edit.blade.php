<div class="page">
    <div class="page-header" style="display:flex;align-items:center;gap:14px;">
        <a class="btn btn-outline" style="padding:8px 14px;" href="{{ route('objets.show', $objet->id) }}">← Retour</a>
        <div>
            <div class="page-title">Modifier l'objet #{{ str_pad($objet->id, 4, '0', STR_PAD_LEFT) }}</div>
        </div>
    </div>

    @if(session()->has('success'))
        <div class="table-card" style="padding:14px 16px;margin-bottom:16px;color:#059669;">{{ session('success') }}</div>
    @endif

    <div class="table-card" style="padding:24px;max-width:600px;">
        <form wire:submit="save" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label">Nom de l'objet</label>
                <input class="form-input" type="text" wire:model="name">
                @error('name')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Catégorie</label>
                <select class="form-input" wire:model="category_id">
                    <option value="">-- Choisir --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Lieu</label>
                <input class="form-input" type="text" wire:model="location">
                @error('location')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Date de découverte</label>
                <input class="form-input" type="date" wire:model="found_date">
                @error('found_date')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Statut</label>
                <select class="form-input" wire:model="status">
                    <option value="found">Trouvé</option>
                    <option value="unclaimed">Non réclamé</option>
                    <option value="returned">Rendu</option>
                </select>
                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-textarea" wire:model="description"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Nouvelle photo (optionnel)</label>
                <input class="form-input" type="file" wire:model="photo" accept="image/*">
                @error('photo')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
            <button class="btn btn-teal" type="submit" style="width:100%;justify-content:center;padding:13px;">
                💾 Enregistrer les modifications
            </button>
        </form>
    </div>
</div>