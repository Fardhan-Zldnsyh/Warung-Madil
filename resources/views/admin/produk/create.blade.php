@if ($errors->any())
    <div class="d-none" id="hasError"></div>
@endif

<div class="modal fade" id="mcreate" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="staticBackdropLabel">Tambah Produk Baru</h5>
                <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('produks.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body px-4 py-4">
                    <div class="mb-3">
                        <label for="kode_Produk" class="form-label">Kode Produk</label>
                        <input type="text" class="form-control @error('kode_Produk') is-invalid @enderror"
                            name="kode_Produk" value="{{ old('kode_Produk') }}" placeholder="Contoh: BRG001" required>
                        @error('kode_Produk')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control @error('nama_Produk') is-invalid @enderror"
                            name="nama_Produk" value="{{ old('nama_Produk') }}" placeholder="Masukkan Nama Produk" required>
                        @error('nama_Produk')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kategori_Produk" class="form-label">Kategori Produk</label>
                        <select name="kategori_Produk" class="form-select @error('kategori_Produk') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Makanan" {{ old('kategori_Produk') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                            <option value="Minuman" {{ old('kategori_Produk') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                            <option value="Obat" {{ old('kategori_Produk') == 'Obat' ? 'selected' : '' }}>Obat</option>
                            <option value="Bahan Dapur" {{ old('kategori_Produk') == 'Bahan Dapur' ? 'selected' : '' }}>Bahan Dapur</option>
                        </select>
                        @error('kategori_Produk')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi_Produk" class="form-label">Deskripsi Produk</label>
                        <textarea name="deskripsi_Produk" class="form-control @error('deskripsi_Produk') is-invalid @enderror"
                            rows="3" placeholder="Masukkan deskripsi produk...">{{ old('deskripsi_Produk') }}</textarea>
                        @error('deskripsi_Produk')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" class="form-control @error('harga') is-invalid @enderror"
                                name="harga" value="{{ old('harga') }}" placeholder="Masukkan Harga Produk" required>
                            @error('harga')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror"
                                name="stok" value="{{ old('stok') }}" placeholder="Masukkan Jumlah Stok" required>
                            @error('stok')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Produk</label>
                        <input type="file" class="form-control @error('gambar') is-invalid @enderror"
                            name="gambar" required>
                        @error('gambar')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-warning">Reset</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@if ($errors->any())
    <script>
        window.addEventListener('load', function () {
            var modal = new bootstrap.Modal(document.getElementById('mcreate'));
            modal.show();
        });
    </script>
@endif
