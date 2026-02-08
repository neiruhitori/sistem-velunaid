@extends('admin.layouts.app')

@section('title', 'Tambah Produk ' . $game->gameMaster->name)

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Tambah Produk {{ $game->gameMaster->name }}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.games.index') }}">Game Popular</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.game-products.index', $game->id) }}">Produk</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Produk - {{ $game->name }}</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-success btn-sm" id="addRow">
                        <i class="fas fa-plus"></i> Tambah Row
                    </button>
                </div>
            </div>
            <form action="{{ route('admin.game-products.store', $game->id) }}" method="POST" id="productForm">
                @csrf
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Anda bisa menambahkan banyak produk sekaligus. Klik tombol "Tambah Row" untuk menambah form produk baru.
                    </div>

                    <div id="productsContainer">
                        <!-- Row produk pertama -->
                        <div class="product-row card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Produk #1</h5>
                                    <button type="button" class="btn btn-danger btn-sm remove-row" style="display: none;">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Tipe Produk <span class="text-danger">*</span></label>
                                            <input type="text" name="products[0][product_type]" 
                                                   class="form-control" required 
                                                   placeholder="Diamond, UC, Voucher, dll">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Nama Produk <span class="text-danger">*</span></label>
                                            <input type="text" name="products[0][product_name]" 
                                                   class="form-control" required 
                                                   placeholder="100 Diamond">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Harga (Rp) <span class="text-danger">*</span></label>
                                            <input type="number" name="products[0][price]" 
                                                   class="form-control" required min="0" step="0.01" 
                                                   placeholder="25000">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Order</label>
                                            <input type="number" name="products[0][order]" 
                                                   class="form-control" value="0" 
                                                   placeholder="0">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label>Deskripsi</label>
                                            <textarea name="products[0][description]" 
                                                      class="form-control" rows="2" 
                                                      placeholder="Deskripsi opsional"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" 
                                                       id="is_active_0" name="products[0][is_active]" 
                                                       value="1" checked>
                                                <label class="custom-control-label" for="is_active_0">Aktif</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Semua Produk
                    </button>
                    <a href="{{ route('admin.game-products.index', $game->id) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
let rowIndex = 1;

$(document).ready(function() {
    // Tambah row baru
    $('#addRow').click(function() {
        const newRow = `
        <div class="product-row card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Produk #${rowIndex + 1}</h5>
                    <button type="button" class="btn btn-danger btn-sm remove-row">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Tipe Produk <span class="text-danger">*</span></label>
                            <input type="text" name="products[${rowIndex}][product_type]" 
                                   class="form-control" required 
                                   placeholder="Diamond, UC, Voucher, dll">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="products[${rowIndex}][product_name]" 
                                   class="form-control" required 
                                   placeholder="100 Diamond">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="products[${rowIndex}][price]" 
                                   class="form-control" required min="0" step="0.01" 
                                                   placeholder="25000">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Order</label>
                            <input type="number" name="products[${rowIndex}][order]" 
                                   class="form-control" value="0" 
                                   placeholder="0">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="products[${rowIndex}][description]" 
                                      class="form-control" rows="2" 
                                      placeholder="Deskripsi opsional"></textarea>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Status</label>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" 
                                       id="is_active_${rowIndex}" name="products[${rowIndex}][is_active]" 
                                       value="1" checked>
                                <label class="custom-control-label" for="is_active_${rowIndex}">Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;

        $('#productsContainer').append(newRow);
        rowIndex++;
        updateRemoveButtons();
    });

    // Hapus row
    $(document).on('click', '.remove-row', function() {
        $(this).closest('.product-row').remove();
        updateRemoveButtons();
        updateRowNumbers();
    });

    // Update tombol hapus (tampilkan hanya jika lebih dari 1 row)
    function updateRemoveButtons() {
        const totalRows = $('.product-row').length;
        if (totalRows > 1) {
            $('.remove-row').show();
        } else {
            $('.remove-row').hide();
        }
    }

    // Update nomor row
    function updateRowNumbers() {
        $('.product-row').each(function(index) {
            $(this).find('h5').text('Produk #' + (index + 1));
        });
    }
});
</script>
@endpush
