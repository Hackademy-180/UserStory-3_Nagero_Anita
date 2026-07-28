<div>
    {{-- ALERT Messaggio di successo --}}
    @if (session()->has('message'))
    <div class="alert alert-success shadow mb-4">
        {{ session('message') }}
    </div>
    @endif
    
    
    {{-- FORM DI CREAZIONE --}}
    <form wire:submit.prevent="store">
        @csrf
        {{-- TITOLO --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Titolo Annuncio</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" wire:model="title">
            {{-- MESSAGGIO ERRORE --}}
            
            @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>
        
        {{-- PREZZO --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Prezzo (€)</label>
            <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" wire:model="price">
            
            
            {{-- MESSAGGIO ERRORE CAMPO PREZZO --}}
            @error('price') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>
        
        {{-- CAMPO CATEGORIA (popolata dinamicamente dal DB) --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Categoria</label>
            <select class="form-select @error('category_id') is-invalid @enderror" wire:model="category_id">
                
                <option value="">Scegli una categoria</option>
                
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            
            {{-- ERRORI POSSIBILI --}}
            @error('category_id') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>
        
        
        {{-- CAMPO DESCRIZIONE --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Descrizione</label>
            
            {{-- textarea per campo testo libero annuncio --}}
            <textarea class="form-control @error('description') is-invalid @enderror" rows="5" wire:model="description"></textarea>
            
            
            {{-- ERRORI POSSIBILI --}}
            @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>
        
        {{-- Bottone INVIO CON TESTO Loading;.. --}}
        <button type="submit" class="btn btn-primary w-100 shadow py-2">
            <span wire:loading.remove>Pubblica Annuncio</span>
            <span wire:loading>Invio in corso...</span>
        </button>
    </form>
</div>
