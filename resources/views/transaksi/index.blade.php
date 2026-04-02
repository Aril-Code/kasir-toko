@extends('layouts.main', ['title' => 'Transaksi'])

@section('title-content')
    <i class="fas fa-cash-register me-2"></i>
    Transaksi
@endsection

@section('content')
    @if (session('success') == 'success')
        <x-alert type="success">
            <strong>Berhasil dibuat!</strong> Transaksi berhasil dibuat.
        </x-alert>
    @endif

    <div class="card card-orange card-outline">
        <div class="card-header form-inline">
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Buat Transaksi Baru
            </a>

            <form action="?" method="get" class="ms-auto">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" value="<?= request()->search ?>" placeholder="Nomor Transaksi">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nomor Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penjualans as $key => $penjualan)
                        <tr>
                            <td>{{ $penjualans->firstItem() + $key }}</td>
                            <td>{{ $penjualan->nomor_transaksi }}</td>
                            <td>{{ $penjualan->nama_pelanggan }}</td>
                            <td>{{ $penjualan->nama_kasir }}</td>
                            <td>{{ $penjualan->total }}</td>
                            <td>
                                @php
                                    $status = $penjualan->status == 'selesai'
                                        ? 'fa-check text-success'
                                        : 'fa-times text-danger';
                                @endphp
                                <i class="fas {{ $status }}"></i>
                            </td>
                            <td>
                                <div class="text-right">
                                    {{ date('d/m/Y H:i', strtotime($penjualan->tanggal)) }}
                                </div>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('transaksi.show', $penjualan->id) }}"
                                    class="btn btn-xs btn-success">
                                    <i class="fas fa-file-invoice me-1"></i> Invoice
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $penjualans->links('vendor.pagination.bootstrap-4') }}
        </div>
    </div>
@endsection