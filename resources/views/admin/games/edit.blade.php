@extends('admin.layouts.app')

@section('title', 'Edit Game')
@section('header', 'Edit Game')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.games.index') }}">Data Game</a></li>
    <li class="breadcrumb-item active">Edit Game</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Edit Game</h3>
            </div>
            <form action="{{ route('admin.games.update', $game) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="game_master_id">Nama Game <span class="text-danger">*</span></label>
                        <select name="game_master_id" id="game_master_id" class="form-control @error('game_master_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Game --</option>
                            @foreach($gameMasters as $master)
                                <option value="{{ $master->id }}" {{ old('game_master_id', $game->game_master_id) == $master->id ? 'selected' : '' }}>
                                    {{ $master->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('game_master_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">Pilih game dari Master Game. Jika belum ada, tambahkan di menu Master Game terlebih dahulu.</small>
                    </div>

                    <div class="form-group">
                        <label for="name">Nama Produk/Paket <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $game->name) }}" required placeholder="Contoh: Diamond 100 - Instant">
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="image">URL Image</label>
                        <input type="url" name="image" id="image" class="form-control @error('image') is-invalid @enderror" value="{{ old('image', $game->image) }}" placeholder="https://example.com/image.jpg">
                        @error('image')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">Masukkan URL gambar dari internet</small>
                        @if($game->image)
                            <div class="mt-2">
                                <img src="{{ $game->image }}" alt="{{ $game->name }}" class="img-thumbnail" style="max-width: 150px;">
                            </div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $game->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="order">Urutan Tampilan</label>
                        <input type="number" name="order" id="order" class="form-control @error('order') is-invalid @enderror" value="{{ old('order', $game->order) }}" min="0">
                        @error('order')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">Semakin kecil angka, semakin di depan urutannya</small>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="is_popular" name="is_popular" value="1" {{ old('is_popular', $game->is_popular) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_popular">Tampilkan di Game Popular</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $game->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Status Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.games.index') }}" class="btn btn-default">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#game_master_id').select2({
        placeholder: '-- Pilih Game --',
        allowClear: true,
        width: '100%'
    });
});
</script>
@endpush
