<div class="modal fade" id="show-modal-{{ $product->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="showModalLabel-{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title fw-bold" id="showModalLabel-{{ $product->id }}">
                    Detail Produk: {{ $product->nama_Produk }}
                </h5>
                <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4 px-4">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="border rounded shadow-sm overflow-hidden">
                            <img src="{{ asset('/storage/public/products/' . $product->gambar) }}" alt="Gambar Produk" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-md-7">
                        <table class="table table-borderless">
                            <tr>
                                <th>Kode Produk</th>
                                <td>: {{ $product->kode_Produk }}</td>
                            </tr>
                            <tr>
                                <th>Nama Produk</th>
                                <td>: {{ $product->nama_Produk }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>: {{ $product->kategori_Produk }}</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>: Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Stok</th>
                                <td>: {{ $product->stok }}</td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>: {{ $product->deskripsi_Produk }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Tutup</button>
            </div>
        </div>
    </div>
</div>
