@extends('admin.layouts.app')

@section('title', 'Data Game')
@section('header', 'Data Game Popular')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Data Game</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Game</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.games.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Game
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($games->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="80">Image</th>
                                    <th>Nama Game</th>
                                    <th width="80">Order</th>
                                    <th width="100">Popular</th>
                                    <th width="100">Status</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($games as $game)
                                <tr>
                                    <td>
                                        @if($game->image)
                                            <img src="{{ $game->image }}" alt="{{ $game->gameMaster->name }}" class="img-thumbnail" style="max-width: 60px;">
                                        @else
                                            <span class="badge badge-secondary">No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $game->gameMaster->name }}</strong><br>
                                        <small class="text-muted">{{ $game->name }}</small>
                                    </td>
                                    <td>{{ $game->order }}</td>
                                    <td>
                                        @if($game->is_popular)
                                            <span class="badge badge-warning"><i class="fas fa-fire"></i> Popular</span>
                                        @else
                                            <span class="badge badge-secondary">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($game->is_active)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-danger">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.game-products.index', $game->id) }}" class="btn btn-sm btn-info" title="Kelola Produk">
                                            <i class="fas fa-box"></i>
                                        </a>
                                        <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.games.destroy', $game) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus game ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $games->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-gamepad fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada game. <a href="{{ route('admin.games.create') }}">Tambah sekarang</a></p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
