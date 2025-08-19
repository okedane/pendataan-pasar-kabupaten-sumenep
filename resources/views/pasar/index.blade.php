<x-app>
    <style>
        /* Fix modal positioning */
        .modal-dialog-centered {
            display: flex;
            align-items: center;
            min-height: calc(100% - 1rem);
        }
        
        .modal-dialog-centered::before {
            display: block;
            height: calc(100vh - 1rem);
            height: -webkit-min-content;
            height: -moz-min-content;
            height: min-content;
            content: "";
        }
        
        /* Ensure proper modal backdrop */
        .modal.fade .modal-dialog {
            transition: transform 0.3s ease-out;
            transform: translate(0, -50px);
        }
        
        .modal.show .modal-dialog {
            transform: none;
        }
        
        /* Card hover effect */
        .card:hover {
            transform: translateY(-2px);
            transition: transform 0.2s ease-in-out;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .card-img-top:hover {
            opacity: 0.9;
            transition: opacity 0.2s ease-in-out;
        }
    </style>
    
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Pasar</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                <li class="breadcrumb-item active">Pasar</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title">Data Pasar</h4>
                            <button type="button" class="btn btn-primary waves-effect waves-light"
                                data-bs-toggle="modal" data-bs-target="#createModal">
                                <i class="mdi mdi-plus font-size-16 align-middle me-2"></i>Tambah Pasar
                            </button>
                        </div>
                        <div class="card-body">
                            <!-- Photo Grid Layout -->
                            <div class="row">
                                @foreach ($pasar as $item)
                                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4">
                                        <div class="card h-100 shadow-sm">
                                            <div class="position-relative">
                                                @if ($item->gambar)
                                                    <img src="{{ asset('storage/' . $item->gambar) }}" 
                                                         alt="{{ $item->nama }}"
                                                         class="card-img-top" 
                                                         style="height: 200px; object-fit: cover; cursor: pointer;"
                                                         data-bs-toggle="modal" 
                                                         data-bs-target="#detailModal{{ $item->id }}">
                                                @else
                                                    <div class="card-img-top d-flex align-items-center justify-content-center bg-light"
                                                         style="height: 200px; cursor: pointer;"
                                                         data-bs-toggle="modal" 
                                                         data-bs-target="#detailModal{{ $item->id }}">
                                                        <i class="mdi mdi-image-off text-muted" style="font-size: 3rem;"></i>
                                                    </div>
                                                @endif
                                                
                                                <!-- Badge untuk No Pasar -->
                                                <span class="badge bg-primary position-absolute top-0 start-0 m-2">
                                                    {{ $item->No_pasar }}
                                                </span>
                                            </div>
                                            
                                            <div class="card-body p-3">
                                                <h6 class="card-title mb-2 text-truncate">{{ $item->nama }}</h6>
                                                <p class="card-text text-muted mb-2">
                                                    <small><i class="mdi mdi-store me-1"></i>{{ $item->nama_produk }}</small>
                                                </p>
                                                <p class="card-text text-muted mb-3">
                                                    <small><i class="mdi mdi-calendar me-1"></i>{{ \Carbon\Carbon::parse($item->tgl_data)->format('d/m/Y') }}</small>
                                                </p>
                                                
                                                <!-- Action Buttons -->
                                                <div class="d-flex justify-content-between">
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-primary"
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#detailModal{{ $item->id }}">
                                                        <i class="mdi mdi-eye"></i> Detail
                                                    </button>
                                                    
                                                    <div class="btn-group" role="group">
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-success"
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#editModal{{ $item->id }}">
                                                            <i class="mdi mdi-pencil"></i>
                                                        </button>
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-danger"
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#deleteModal{{ $item->id }}">
                                                            <i class="mdi mdi-trash-can"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if($pasar->isEmpty())
                                <div class="text-center py-5">
                                    <i class="mdi mdi-store-off text-muted" style="font-size: 5rem;"></i>
                                    <h5 class="text-muted mt-3">Belum ada data pasar</h5>
                                    <p class="text-muted">Klik tombol "Tambah Pasar" untuk menambahkan data pertama</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- All Modals Outside the Grid -->
    @foreach ($pasar as $item)
        <!-- Detail Modal -->
        <div id="detailModal{{ $item->id }}" class="modal fade" tabindex="-1" 
             aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true"
             data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailModalLabel{{ $item->id }}">
                            Detail Pasar - {{ $item->nama }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-5">
                                @if ($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" 
                                         alt="{{ $item->nama }}"
                                         class="img-fluid rounded">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded"
                                         style="height: 250px;">
                                        <i class="mdi mdi-image-off text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-7">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Nama:</th>
                                        <td>{{ $item->nama }}</td>
                                    </tr>
                                    <tr>
                                        <th>Alamat:</th>
                                        <td>{{ $item->alamat }}</td>
                                    </tr>
                                    <tr>
                                        <th>Jenis Pasar:</th>
                                        <td>{{ $item->jenis_pasar }}</td>
                                    </tr>
                                    <tr>
                                        <th>No Pasar:</th>
                                        <td><span class="badge bg-primary">{{ $item->No_pasar }}</span></td>
                                    </tr>
                                    <tr>
                                        <th>Produk/Jasa:</th>
                                        <td>{{ $item->nama_produk }}</td>
                                    </tr>
                                    <tr>
                                        <th>Luas:</th>
                                        <td>{{ $item->luas }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Data:</th>
                                        <td>{{ \Carbon\Carbon::parse($item->tgl_data)->format('d F Y') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary" 
                                data-bs-dismiss="modal"
                                data-bs-toggle="modal" 
                                data-bs-target="#editModal{{ $item->id }}">
                            <i class="mdi mdi-pencil me-1"></i>Edit
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div id="editModal{{ $item->id }}" class="modal fade" tabindex="-1" 
             aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true"
             data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel{{ $item->id }}">Edit Data Pasar</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('pasar.put', $item->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label" for="nama{{ $item->id }}">Nama</label>
                                <input type="text" class="form-control" id="nama{{ $item->id }}" 
                                       name="nama" value="{{ $item->nama }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label" for="gambar{{ $item->id }}">Gambar</label>
                                <input type="file" class="form-control" id="gambar{{ $item->id }}" 
                                       name="gambar" accept="image/*">
                                @if($item->gambar)
                                    <small class="text-muted">Gambar saat ini: {{ basename($item->gambar) }}</small>
                                @endif
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label" for="alamat{{ $item->id }}">Alamat</label>
                                <textarea class="form-control" id="alamat{{ $item->id }}" 
                                          name="alamat" rows="3" required>{{ $item->alamat }}</textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label" for="jenis_pasar{{ $item->id }}">Jenis Pasar</label>
                                <input type="text" class="form-control" id="jenis_pasar{{ $item->id }}" 
                                       name="jenis_pasar" value="{{ $item->jenis_pasar }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label" for="No_pasar{{ $item->id }}">No Pasar</label>
                                <input type="text" class="form-control" id="No_pasar{{ $item->id }}" 
                                       name="No_pasar" value="{{ $item->No_pasar }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label" for="nama_produk{{ $item->id }}">Produk/Jasa</label>
                                <input type="text" class="form-control" id="nama_produk{{ $item->id }}" 
                                       name="nama_produk" value="{{ $item->nama_produk }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label" for="luas{{ $item->id }}">Luas</label>
                                <input type="text" class="form-control" id="luas{{ $item->id }}" 
                                       name="luas" value="{{ $item->luas }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label" for="tgl_data{{ $item->id }}">Tanggal Data</label>
                                <input type="date" class="form-control" id="tgl_data{{ $item->id }}" 
                                       name="tgl_data" value="{{ $item->tgl_data }}" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div id="deleteModal{{ $item->id }}" class="modal fade" tabindex="-1" 
             aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true"
             data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel{{ $item->id }}">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center">
                            <i class="mdi mdi-alert-circle-outline text-warning" style="font-size: 4rem;"></i>
                            <h5 class="mt-3">Konfirmasi Penghapusan</h5>
                            <p>Apakah Anda yakin ingin menghapus pasar <strong>{{ $item->nama }}</strong>?</p>
                            <p class="text-danger"><small>Tindakan ini tidak dapat dibatalkan.</small></p>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('pasar.delete', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Create Modal -->
    <div id="createModal" class="modal fade" tabindex="-1" aria-labelledby="createModalLabel" 
         aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Tambah Data Pasar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('pasar.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="nama">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" 
                                   placeholder="Masukkan nama pasar" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" for="gambar">Gambar</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" 
                                   accept="image/*" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" for="alamat">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" 
                                      placeholder="Masukkan alamat pasar" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" for="jenis_pasar">Jenis Pasar</label>
                            <input type="text" class="form-control" id="jenis_pasar" name="jenis_pasar" 
                                   placeholder="Masukkan jenis pasar" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" for="No_pasar">No Pasar</label>
                            <input type="text" class="form-control" id="No_pasar" name="No_pasar" 
                                   placeholder="Masukkan nomor pasar" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" for="nama_produk">Produk/Jasa</label>
                            <input type="text" class="form-control" id="nama_produk" name="nama_produk" 
                                   placeholder="Masukkan produk/jasa" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" for="luas">Luas</label>
                            <input type="text" class="form-control" id="luas" name="luas" 
                                   placeholder="Masukkan luas area" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" for="tgl_data">Tanggal Data</label>
                            <input type="date" class="form-control" id="tgl_data" name="tgl_data" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app>