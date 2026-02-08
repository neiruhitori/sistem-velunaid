@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row">
    <!-- Total Games -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalGames }}</h3>
                <p>Total Games</p>
            </div>
            <div class="icon">
                <i class="fas fa-gamepad"></i>
            </div>
            <a href="{{ route('admin.games.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Popular Games -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $popularGames }}</h3>
                <p>Game Popular</p>
            </div>
            <div class="icon">
                <i class="fas fa-fire"></i>
            </div>
            <a href="{{ route('admin.games.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Active Games -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $activeGames }}</h3>
                <p>Game Aktif</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <a href="{{ route('admin.games.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Website -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>Web</h3>
                <p>Lihat Website</p>
            </div>
            <div class="icon">
                <i class="fas fa-globe"></i>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="small-box-footer">
                Buka Website <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Recent Games -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Game Terbaru</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.games.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Game
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($recentGames->count() > 0)
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="80">Image</th>
                                <th>Nama Game</th>
                                <th>Publisher</th>
                                <th width="100">Status</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentGames as $game)
                            <tr>
                                <td>
                                    @if($game->image)
                                        <img src="{{ $game->image }}" alt="{{ $game->name }}" class="img-thumbnail" style="max-width: 60px;">
                                    @else
                                        <span class="badge badge-secondary">No Image</span>
                                    @endif
                                </td>
                                <td>{{ $game->name }}</td>
                                <td>{{ $game->publisher }}</td>
                                <td>
                                    @if($game->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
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
