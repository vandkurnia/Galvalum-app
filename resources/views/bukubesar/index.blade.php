@extends('app')

@section('title', 'User')
@section('header-custom')
    
    <link href="{{ secure_asset('library/datatable/datatables.min.css') }}" rel="stylesheet">

@endsection



@section('content')

    <!-- Begin Page Content -->
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- error -->
        @if ($errors->any())
            @foreach ($errors->all() as $err)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-exclamation-circle" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                        <path
                            d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z" />
                    </svg>
                    <strong>Error!</strong> {{ $err }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endforeach
        @endif
        <div class="card shadow mb-4">
            <div class="card-header py-3">

                <h6 class="m-0 font-weight-bold text-primary">Bukubesar</h6>
                <!--<form method="GET" action="{{ route('bukubesar.filter') }}">-->
                <!--    <div class="form-group">-->
                <!--        <label for="tanggal">Filter Tanggal:</label>-->
                <!--        <input type="date" name="tanggal_awal" class="form-control">-->
                <!--    </div>-->
                <!--    <div class="form-group">-->
                <!--        <button type="submit" class="btn btn-success">Filter</button>-->
                <!--        <a class="btn btn-info" href="{{ url('/bukubesar') }}">Refresh</a>-->
                <!--    </div>-->
                <!--</form>-->
            </div>
            <div class="card-body">
                <div class="row col-12 justify-content-between align-items-center mx-0 px-0">
                    <div class="row col-6 mx-0 px-0">
                        <div class="col-md-5 mb-2 mx-0 px-0">
                            <label for="filter_tanggal">Start from :</label>
                            <input type="date" style="width: 100%;" name="start_date" id="start_date"
                                class="form-control border px-2"
                                value="{{ $start_date }}"
                                max="{{ date('Y-m-d') }}">
                        </div>
                        <div style="width:2rem"></div>
                        <div class="col-md-5 mb-2 mx-0 px-0">
                            <label for="filter_tanggal">To :</label>
                            <input type="date" style="width: 100%;" name="end_date" id="end_date"
                                class="form-control border px-2"
                                value="{{ $end_date }}">
                        </div>
                    </div>
                    <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#TambahUser"><i
                            class="fa fa-plus"></i> Add Data</button>
                </div>
                <div class="table-responsive pt-4">
                    <table class="table table-bordered" id="bukuBesar" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Keterangan</th>
                                <th>Debit</th>
                                <th>Kredit</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($dataBukuBesar as $bukubesar)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $bukubesar->tanggal }}</td>
                                    <td>{{ $bukubesar->kategori }}</td>
                                    <td>{{ $bukubesar->keterangan }}</td>
                                    <td>{{ $bukubesar->debit }}</td>
                                    <td>{{ $bukubesar->kredit }}</td>
                                    <td>

                                        <button class="btn btn-primary btn-sm"
                                            onclick="funcEditUser('{{ route('bukubesar.edit', ['id' => $bukubesar->hash_id_bukubesar]) }}')"><i
                                                class="fas fa-edit"></i>
                                            Edit</button>
                                        <button class="btn btn-danger btn-sm"
                                            onclick="funcHapusUser('{{ route('bukubesar.destroy', ['id' => $bukubesar->hash_id_bukubesar]) }}', 0)"><i
                                                class="fas fa-trash"></i>
                                            Delete</button>
                                    </td>
                                </tr>
                            @endforeach


                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

<!-- End of Page Wrapper -->
<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>


{{-- Modal Tambah User --}}
<div class="modal fade" id="TambahUser" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Bukubesar</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('bukubesar.store') }}" id="formTambahUser" method="POST">
                    @csrf


                    <div class="form-group">
                        <label for="id_akunbayar">Akun Bayar</label>
                        <select class="form-control" id="id_akunbayar" name="id_akunbayar">
                            @foreach ($dataAkunBayar as $akunBayar)
                                <option value="{{ $akunBayar->hash_id_akunbayar }}">{{ $akunBayar->nama_akun }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal"
                            value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <select class="form-control" id="kategori" name="kategori">
                            @foreach ($dataKategori as $kategori)
                                <option value="{{ $kategori->nama_kategori }}">{{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <input type="text" class="form-control" id="keterangan" name="keterangan">
                    </div>

                    <div class="form-group">
                        <label for="tipe_bukubesar">Tipe Bukubesar</label>
                        <select class="form-control" id="tipe_bukubesar" name="tipe_bukubesar">
                            <option value="debit">Debit</option>
                            <option value="kredit">Kredit</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nominal">Nominal</label>
                        <input type="number" class="form-control" id="nominal" name="nominal">
                    </div>


                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="funcTambahUser()">Simpan</button>
            </div>
        </div>
    </div>
</div>
{{-- End of Modal Tambah User --}}

{{-- Modal Edit --}}
<div class="modal fade" id="EditUser" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Bukubesar</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="funcUpdateUser()">Simpan</button>
            </div>
        </div>
    </div>
</div>
{{-- End of Modal Edit --}}

{{-- Modal Delete --}}
<div class="modal fade" id="HapusUser" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Hapus User</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formHapusUser" method="POST">
                    @csrf
                    @method('DELETE')
                    <h1>Apakah anda yakin ingin menghapus ?</h1>


                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="funcHapusUser(null, 1)">Simpan</button>
            </div>
        </div>
    </div>
</div>
{{-- End of Modal Delete --}}

@section('javascript-custom')


    <script src="{{ secure_asset('library/datatable/datatables.min.js') }}"></script>
    <script>
        let tableBukuBesar = null;
        
        $(document).ready(function() {
                
            let startDate = $('#start_date').val();
            let endDate = $('#end_date').val();
            
            tableBukuBesar = $('#bukuBesar').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('bukubesar.filter') }}",
                    type: 'GET',
                    data: function(d) {
                        d.start_date = startDate,
                        d.end_date = endDate
                    }
                },
                columns: [
                    {
                        data: null,
                        title: 'No',
                        orderable: false,
                        className: 'align-middle text-center',
                        render: function (data, type, row, meta) {
                            return `<p class="text-sm text-center font-weight-bold mb-0">${meta.row + 1}</p>`;
                        }
                    },
                    {
                        data: 'tanggal',
                        name: 'Tanggal',
                        className: 'align-middle',
                        render: function(data) {
                            let date = new Date(data);
                            let formattedDate = date.getFullYear() + '-' +
                                String(date.getMonth() + 1).padStart(2, '0') + '-' +
                                String(date.getDate()).padStart(2, '0') + ' ' +
                                String(date.getHours()).padStart(2, '0') + ':' +
                                String(date.getMinutes()).padStart(2, '0') + ':' +
                                String(date.getSeconds()).padStart(2, '0');
                            return `<p class="text-sm mb-0">${formattedDate}</p>`;
                        }
                    },
                    {
                        data: 'kategori',
                        name: 'kategori',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data) {
                            return `<p class="text-sm mb-0">${data}</p>`;
                        }
                    },
                    {
                        data: 'keterangan',
                        name: 'Keterangan',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data) {
                            return `<p class="text-sm mb-0">${data}</p>`;
                        }
                    },
                    {
                        data: 'debit',
                        name: 'Debit',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data) {
                            return `<p class="text-sm mb-0">${new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    minimumFractionDigits: 0
                                }).format(data)}</p>`;
                        }
                    },
                    {
                        data: 'kredit',
                        name: 'Kredit',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data) {
                            return `<p class="text-sm mb-0">${new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    minimumFractionDigits: 0
                                }).format(data)}</p>`;
                        }
                    },
                    {
                        data: 'hash_id_bukubesar',
                        name: 'Aksi',
                        className: 'align-middle text-nowrap',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            let editUrl = `{{ route('bukubesar.edit', ':id') }}`.replace(':id', data);
                            let deleteUrl = `{{ route('bukubesar.destroy', ':id') }}`.replace(':id', data);
                    
                            return `
                                <button class="btn btn-primary btn-sm"
                                    onclick="funcEditUser('${editUrl}')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                    
                                <button class="btn btn-danger btn-sm"
                                    onclick="funcHapusUser('${deleteUrl}')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            `;
                        }
                    }
                ],
                order: [
                    [1, 'desc']
                ],


            });
            
            $('#start_date').on('change', function(event) {
                startDate = $('#start_date').val();
                tableBukuBesar.draw();
            });
            
            $('#end_date').on('change', function(event) {
                endDate = $('#end_date').val();
                tableBukuBesar.draw();
            });
        });
    </script>


    <script>
        function funcTambahUser() {
            let formtambah = document.querySelector('#formTambahUser');
            formtambah.submit();

        }

        function funcEditUser(url) {
            var url = url;

            // Kirim request Ajax
            fetch(url, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(function(response) {
                // Handle response
                console.log(response.code);

                if (response.ok) {
                    response.json().then(function(data) {
                        $('#EditUser .modal-body').html(data
                            .data); // Menetapkan respons ke elemen HTML dengan ID editUser
                        $('#EditUser').modal('show');
                    });
                } else {
                    alert('Response was not ok');
                }
                // Memuat modal EditUser dengan data pengguna
                // $('#editUserModal').html(response);

            }).catch(function(error) {
                // Handle error
                alert('Terjadi kesalahan');
            });

        }

        function funcUpdateUser() {
            let formedit = $('#EditUser .modal-body #formEditUser');
            formedit.submit();

            $('#EditUser').modal('hide');
        }

        function funcHapusUser(url, typeoperasi) {
            // 0 = Menampilkan modal, 1 = Submit penghapusan
            if (typeof(typeoperasi) === "number") {
                if (typeoperasi === 1) {
                    let elementFormHapus = document.querySelector('#HapusUser #formHapusUser');
                    elementFormHapus.submit();

                } else {
                    // Menampilkan modal delete
                    $('#HapusUser').modal('show');

                    // Mengatur nilai action formulir hapus user sesuai dengan hashIdAdmin
                    $('#formHapusUser').attr('action', url);
                }
            } else {
                console.error(typeoperasi);
                alert('Kesalahan pada parameter typeoperasi');

            }


        }
    </script>
    {{-- <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <!-- DataTables Bootstrap 5 JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script> --}}

   
@endsection
