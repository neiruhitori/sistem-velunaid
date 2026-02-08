@extends('admin.layouts.app')

@section('title', 'Edit Master Game')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Edit Master Game</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.game-masters.index') }}">Master Game</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Form Edit Master Game</h3>
                    </div>
                    <form action="{{ route('admin.game-masters.update', $gameMaster->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">Nama Game <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $gameMaster->name) }}" required>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Contoh: Mobile Legends, Free Fire, PUBG Mobile</small>
                            </div>

                            <div class="form-group">
                                <label for="icon">URL Icon</label>
                                <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                                       id="icon" name="icon" value="{{ old('icon', $gameMaster->icon) }}" 
                                       placeholder="https://example.com/icon.png">
                                @error('icon')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">URL gambar icon game</small>
                            </div>

                            <div class="form-group">
                                <label for="transaction_type">Tipe Transaksi <span class="text-danger">*</span></label>
                                <select class="form-control @error('transaction_type') is-invalid @enderror" 
                                        id="transaction_type" name="transaction_type" required>
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="user_id" {{ old('transaction_type', $gameMaster->transaction_type) == 'user_id' ? 'selected' : '' }}>User ID</option>
                                    <option value="user_id_server" {{ old('transaction_type', $gameMaster->transaction_type) == 'user_id_server' ? 'selected' : '' }}>User ID + Server</option>
                                    <option value="username" {{ old('transaction_type', $gameMaster->transaction_type) == 'username' ? 'selected' : '' }}>Username</option>
                                    <option value="email" {{ old('transaction_type', $gameMaster->transaction_type) == 'email' ? 'selected' : '' }}>Email</option>
                                    <option value="phone" {{ old('transaction_type', $gameMaster->transaction_type) == 'phone' ? 'selected' : '' }}>No. HP</option>
                                    <option value="default" {{ old('transaction_type', $gameMaster->transaction_type) == 'default' ? 'selected' : '' }}>Default</option>
                                </select>
                                @error('transaction_type')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Cara input data untuk transaksi</small>
                            </div>

                            <div class="form-group">
                                <label for="description">Deskripsi</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="4">{{ old('description', $gameMaster->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="order">Urutan</label>
                                <input type="number" class="form-control @error('order') is-invalid @enderror" 
                                       id="order" name="order" value="{{ old('order', $gameMaster->order) }}">
                                @error('order')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Urutan tampil (semakin kecil semakin di atas)</small>
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="is_active" 
                                           name="is_active" value="1" {{ old('is_active', $gameMaster->is_active) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">Aktif</label>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
                            </button>
                            <a href="{{ route('admin.game-masters.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
