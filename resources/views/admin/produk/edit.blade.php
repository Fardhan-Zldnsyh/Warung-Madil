<div class="modal fade" id="edit-modal-{{ $product->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="editModalLabel-{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="editModalLabel-{{ $product->id }}">Edit Produk</h5>
                <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('produks.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body py-4 px-4">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="border rounded shadow-sm overflow-hidden">
                                <img src="{{ asset('/storage/public/products/' . $product->gambar) }}" alt="Gambar Produk" class="img-fluid">
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Gambar Baru</label>
                                <input type="file" class="form-control @error('gambar') is-invalid @enderror" name="gambar">
                                @error('gambar') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kode Produk</label>
                                <input type="text" class="form-control" value="{{ $product->kode_Produk }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Produk</label>
                                <input type="text" name="nama_Produk" class="form-control @error('nama_Produk') is-invalid @enderror" value="{{ old('nama_Produk', $product->nama_Produk) }}" required>
                                @error('nama_Produk') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kategori Produk</label>
                                <select name="kategori_Produk" class="form-select @error('kategori_Produk') is-invalid @enderror" required>
                                    <option value="Makanan" {{ $product->kategori_Produk == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                    <option value="Minuman" {{ $product->kategori_Produk == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                    <option value="Obat" {{ $product->kategori_Produk == 'Obat' ? 'selected' : '' }}>Obat</option>
                                    <option value="Bahan Dapur" {{ $product->kategori_Produk == 'Bahan Dapur' ? 'selected' : '' }}>Bahan Dapur</option>
                                </select>
                                @error('kategori_Produk') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi Produk</label>
                                <textarea name="deskripsi_Produk" class="form-control @error('deskripsi_Produk') is-invalid @enderror" rows="3" required>{{ old('deskripsi_Produk', $product->deskripsi_Produk) }}</textarea>
                                @error('deskripsi_Produk') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Harga</label>
                                    <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $product->harga) }}" required>
                                    @error('harga') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Stok</label>
                                    <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $product->stok) }}" required>
                                    @error('stok') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">💾 Update</button>
                    <button type="reset" class="btn btn-warning">🔄 Reset</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
