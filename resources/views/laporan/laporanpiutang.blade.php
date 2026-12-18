@extends('app')

@section('title', 'Piutang')
@section('header-custom')
    <link href="{{ secure_asset('library/datatable/datatables.min.css') }}" rel="stylesheet">



    <style>
        @keyframes blink-animation {
            0% {
                background-color: transparent;
            }

            50% {
                background-color: #bcc5e2;
            }

            100% {
                background-color: transparent;
            }
        }

        #laporanPiutang .highlight-row {
            animation: blink-animation 0.5s infinite;
            /* Ubah warna latar belakang sesuai kebutuhan */
            background: #bcc5e2;
        }
    </style>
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

        {{-- Error flashdata --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-exclamation-circle" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                    <path
                        d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z" />
                </svg>
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        <div class="card shadow mb-4">
            <div class="card-header py-3">

                <h6 class="m-0 font-weight-bold text-primary">Laporan Piutang</h6>
                <!--<form>-->
                <!--    <div class="form-group">-->
                <!--        <label for="tanggal">Filter Tanggal:</label>-->
                <!--        <input type="date" id="tanggal" name="tanggal" class="form-control"-->
                <!--            onchange="this.form.submit()">-->
                <!--    </div>-->
                <!--</form>-->

            </div>
            <div class="card-body">
                <div class="row col-12 justify-content-between align-items-center mx-0 px-0 mb-3">
                    <div class="row col-6 mx-0 px-0">
                        <div class="col-md-5 mb-2 mx-0 px-0">
                            <label for="pembelian_date">Tgl Pebelian :</label>
                            <input type="date" style="width: 100%;" name="pembelian_date" id="pembelian_date"
                                class="form-control border px-2">
                        </div>
                        <div style="width:2rem"></div>
                        <div class="col-md-5 mb-2 mx-0 px-0">
                            <label for="jatuh_tempo_date">Tgl Jatuh Tempo :</label>
                            <input type="date" style="width: 100%;" name="jatuh_tempo_date" id="jatuh_tempo_date"
                                class="form-control border px-2">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered" id="laporanPiutang" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pembeli</th>
                                <th>Telp/WA</th>
                                <th>No Nota</th>
                                {{-- <th>Barang Pembelian</th> --}}
                                <th>Jumlah Pembelian</th>
                                {{-- <th>Jenis Pelanggan</th> --}}
                                <th>Harga Total</th>
                                <th>Jumlah Terbayar</th>
                                <th>Kekurangan</th>
                                <th>Tanggal Pembelian</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                {{-- <th>Lunas</th> --}}
                                <th>Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dataNotaPembelian as $notaPembelian)
                                <tr class="piutang{{ $notaPembelian['id_nota'] }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $notaPembelian['nama_pembeli'] }}</td>
                                    <td>{{ $notaPembelian['no_hp_pembeli'] }}</td>
                                    <td>{{$notaPembelian['no_nota']}}</td>
                                    <td>{{ number_format($notaPembelian['total_pembelian'], 1, ',', '.') }}</td>
                                    <td>{{ date('Y-m-d', strtotime($notaPembelian['tanggal_pembelian'])) }}</td>
                                    <td>{{ number_format($notaPembelian['total'], 0, ',', '.') }}</td>
                                    <td>{{ number_format($notaPembelian['terbayar'], 0, ',', '.') }}</td>
                                    <td>{{ number_format($notaPembelian['total'] - $notaPembelian['terbayar'], 0, ',', '.') }}
                                    </td>
                                    <td>{{ date('Y-m-d 00:00:00', strtotime($notaPembelian['jatuh_tempo'] ?? $notaPembelian['tanggal_pembelian'])) }}
                                    </td>
                                    <td>
                                        @if ($notaPembelian['status_bayar'] == 'Lunas')
                                            <span class="badge badge-success">{{ $notaPembelian['status_bayar'] }}</span>
                                        @elseif ($notaPembelian['status_bayar'] == 'Belum Lunas')
                                            <span class="badge badge-danger">{{ $notaPembelian['status_bayar'] }}</span>
                                        @elseif ($notaPembelian['status_bayar'] == 'Kelebihan')
                                            <span class="badge badge-warning">{{ $notaPembelian['status_bayar'] }}</span>
                                        @else
                                            {{ $notaPembelian['status_bayar'] }}
                                        @endif
                                    </td>
                                    <td><a href="{{ route('cicilan.index', ['id_nota' => $notaPembelian['id_nota']]) }}"
                                            class="btn btn-primary">Update cicilan</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5">Total</th>
                                <th id="totalHargaTotal">Rp. 0</th>
                                <th id="totalJumlahTerbayar">Rp. 0</th>
                                <th id="totalKekurangan">Rp. 0</th>
                                <th colspan="4"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="card shadow mb-4">
            <div class="card-header py-3">

                <h6 class="m-0 font-weight-bold text-primary">Lunas dan Kelebihan</h6>
            </div>
            <div class="card-body">
                <div class="row col-12 justify-content-between align-items-center mx-0 px-0 mb-3">
                    <div class="row col-6 mx-0 px-0">
                        <div class="col-md-5 mb-2 mx-0 px-0">
                            <label for="pembelian_date_lunas">Tgl Pebelian :</label>
                            <input type="date" style="width: 100%;" name="pembelian_date_lunas" id="pembelian_date_lunas"
                                class="form-control border px-2">
                        </div>
                        <div style="width:2rem"></div>
                        <div class="col-md-5 mb-2 mx-0 px-0">
                            <label for="jatuh_tempo_date_lunas">Tgl Jatuh Tempo :</label>
                            <input type="date" style="width: 100%;" name="jatuh_tempo_date_lunas" id="jatuh_tempo_date_lunas"
                                class="form-control border px-2">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered" id="laporanPiutangLunas" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pembeli</th>
                                <th>Telp/WA</th>
                                <th>No Nota</th>
                                {{-- <th>Barang Pembelian</th> --}}
                                <th>Jumlah Pembelian</th>
                                {{-- <th>Jenis Pelanggan</th> --}}
                                <th>Harga Total</th>
                                <th>Jumlah Terbayar</th>
                                <th>Kekurangan</th>
                                <th>Tanggal Pembelian</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($NotaPembelianLunasdanKelebihan as $notaLunasdanKelebihan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $notaLunasdanKelebihan['nama_pembeli'] }}</td>
                                    <td>{{ $notaLunasdanKelebihan['no_hp_pembeli'] }}</td>
                                    {{-- <td>{{ "Barang Pembelian" }}</td> --}}
                                    <td>{{ number_format($notaLunasdanKelebihan['total_pembelian'], 1, ',', '.') }}</td>
                                    {{-- <td>{{ $notaLunasdanKelebihan['jenis_pelanggan'] }}</td> --}}
                                    <td>{{ date('Y-m-d', strtotime($notaLunasdanKelebihan['tanggal_pembelian'])) }}</td>
                                    <td>{{ number_format($notaLunasdanKelebihan['total'], 0, ',', '.') }}</td>
                                    <td>{{ number_format($notaLunasdanKelebihan['terbayar'], 0, ',', '.') }}</td>
                                    <td>{{ number_format($notaLunasdanKelebihan['total'] - $notaLunasdanKelebihan['terbayar'], 0, ',', '.') }}
                                    </td>
                                    <td>{{ date('Y-m-d 00:00:00', strtotime($notaLunasdanKelebihan['jatuh_tempo'] ?? $notaLunasdanKelebihan['tanggal_pembelian'])) }}
                                    </td>
                                    <td>
                                        @if ($notaLunasdanKelebihan['status_bayar'] == 'Lunas')
                                            <span
                                                class="badge badge-success">{{ $notaLunasdanKelebihan['status_bayar'] }}</span>
                                        @elseif ($notaLunasdanKelebihan['status_bayar'] == 'Belum Lunas')
                                            <span
                                                class="badge badge-danger">{{ $notaLunasdanKelebihan['status_bayar'] }}</span>
                                        @elseif ($notaLunasdanKelebihan['status_bayar'] == 'Kelebihan')
                                            <span
                                                class="badge badge-warning">{{ $notaLunasdanKelebihan['status_bayar'] }}</span>
                                        @else
                                            {{ $notaLunasdanKelebihan['status_bayar'] }}
                                        @endif
                                    </td>
                                    <td>{{$notaLunasdanKelebihan['no_nota']}}</td>
                                    <td> <a href="{{ route('cicilan.index', ['id_nota' => $notaLunasdanKelebihan['id_nota']]) }}"
                                            class="btn btn-primary">
                                            <i class="fas fa-info-circle"></i> <!-- Ikon detail -->
                                        </a>
                                        <a href="{{ route('cicilan.notvisible', ['id_nota' => $notaLunasdanKelebihan['id_nota']]) }}"
                                            class="btn btn-danger">
                                            <i class="fas fa-trash-alt"></i> <!-- Ikon tong sampah -->
                                        </a>
                                    </td>

                                </tr>
                            @endforeach

                            {{-- <tr>
                                <td>2</td>
                                <td>Pembeli B</td>
                                <td>08123456788</td>
                                <td>Barang B</td>
                                <td>20</td>
                                <td>Pelanggan B</td>
                                <td>2024-05-05</td>
                                <td>$200</td>
                                <td>$200</td>
                                <td>$0</td>
                                <td>2024-06-05</td>
                                <td><span class="badge badge-success">Lunas</span></td>
                                <td>Dibayar</td>
                                <td><button class="btn btn-primary">Update</button></td>
                            </tr> --}}
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5">Total</th>
                                <th id="totalHargaTotalLunas">Rp. 0</th>
                                <th id="totalJumlahTerbayarLunas">Rp. 0</th>
                                <th id="totalKekuranganLunas">Rp. 0</th>
                                <th colspan="4"></th>
                            </tr>
                        </tfoot>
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





@section('javascript-custom')


    <script src="{{ secure_asset('library/datatable/datatables.min.js') }}"></script>
    <script>
            
        let tableLaporanPiutang = null;
        let tableLaporanPiutangLunas = null;
        
        $(document).ready(function() {
            // $('#laporanPiutang').DataTable({
            //     drawCallback: function() {
            //         var api = this.api();

            //         // Function to calculate column totals
            //         function getColumnTotal(columnIndex) {
            //             return api.column(columnIndex, {
            //                 page: 'current'
            //             }).data().reduce(function(sum, value) {
            //                 return sum + parseInt(value.replace(/[\Rp.]/g, '').replace(/,/g,
            //                     ''), 10);
            //             }, 0);
            //         }

            //         // Calculate totals for each column
            //         var totalHargaTotal = getColumnTotal(5);
            //         var totalJumlahTerbayar = getColumnTotal(6);
            //         var totalKekurangan = getColumnTotal(7);

            //         // Update the footer with formatted totals
            //         $('#totalHargaTotal').text('Rp. ' + totalHargaTotal.toLocaleString('id-ID'));
            //         $('#totalJumlahTerbayar').text('Rp. ' + totalJumlahTerbayar.toLocaleString(
            //             'id-ID'));
            //         $('#totalKekurangan').text('Rp. ' + totalKekurangan.toLocaleString('id-ID'));
            //     }
            // });
                
            // $('#laporanPiutangLunas').DataTable({
            //         drawCallback: function() {
            //             var api = this.api();
    
            //             function getColumnTotal(columnIndex) {
            //                 return api.column(columnIndex, {
            //                     page: 'current'
            //                 }).data().reduce(function(sum, value) {
            //                     return sum + parseInt(value.replace(/[\Rp.]/g, '').replace(/,/g,
            //                         ''), 10);
            //                 }, 0);
            //             }
    
            //             // Calculate totals for each column
            //             var totalHargaTotal = getColumnTotal(5);
            //             var totalJumlahTerbayar = getColumnTotal(6);
            //             var totalKekurangan = getColumnTotal(7);
    
            //             // Update the footer with formatted totals
            //             $('#totalHargaTotalLunas').text('Rp. ' + totalHargaTotal.toLocaleString('id-ID'));
            //             $('#totalJumlahTerbayarLunas').text('Rp. ' + totalJumlahTerbayar.toLocaleString(
            //                 'id-ID'));
            //             $('#totalKekuranganLunas').text('Rp. ' + totalKekurangan.toLocaleString('id-ID'));
            //         }
            //     });

            let tglPembelian = $('#pembelian_date').val();
            let tglJatuhTempo = $('#jatuh_tempo_date').val();
            let tglPembelian_lunas = $('#pembelian_date_lunas').val();
            let tglJatuhTempo_lunas = $('#jatuh_tempo_date_lunas').val();
                
            tableLaporanPiutang = $('#laporanPiutang').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "/laporan/piutang?api=yes&laporan=piutang",
                    type: 'GET',
                    data: function(d) {
                        d.tgl_pembelian = tglPembelian,
                        d.tgl_jatuh_tempo = tglJatuhTempo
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
                        data: 'nama_pembeli',
                        name: 'Nama Pembeli',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data) {
                            return `<p class="text-sm mb-0">${data}</p>`;
                        }
                    },
                    {
                        data: 'no_hp_pembeli',
                        name: 'Telp/WA',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data) {
                            return `<p class="text-sm mb-0">${data ?? '-'}</p>`;
                        }
                    },
                    {
                        data: 'no_nota',
                        name: 'No. Nota',
                        className: 'align-middle',
                        render: function(data) {
                            return `<p class="text-sm mb-0">${data}</p>`;
                        }
                    },
                    {
                        data: 'total_pembelian',
                        name: 'Jumlah Pembelian',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data) {
                            return `<p class="text-sm mb-0">${data}</p>`;
                        }
                    },
                    {
                        data: 'total',
                        name: 'Total Harga',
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
                        data: 'terbayar',
                        name: 'Jumlah Terbayar',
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
                        data: 'total',
                        name: 'Kekurangan',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data, type, row) {
                            let sisaTagihan = Number(row.total) - Number(row.terbayar);
                    
                            return `<p class="text-sm mb-0">${new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR',
                                minimumFractionDigits: 0
                            }).format(sisaTagihan)}</p>`;
                        }
                    },
                    {
                        data: 'tanggal_pembelian',
                        name: 'Tanggal Pembelian',
                        className: 'align-middle',
                        render: function(data) {
                            let date = new Date(data);
                            let formattedDate = date.getFullYear() + '-' +
                                String(date.getMonth() + 1).padStart(2, '0') + '-' +
                                String(date.getDate()).padStart(2, '0');
                            return `<p class="text-sm mb-0">${formattedDate}</p>`;
                        }
                    },
                    {
                        data: 'jatuh_tempo',
                        name: 'Jatuh Tempo',
                        className: 'align-middle',
                        render: function(data) {
                            let date = new Date(data);
                            let formattedDate = date.getFullYear() + '-' +
                                String(date.getMonth() + 1).padStart(2, '0') + '-' +
                                String(date.getDate()).padStart(2, '0');
                            return `<p class="text-sm mb-0">${formattedDate}</p>`;
                        }
                    },
                    {
                        data: 'status_bayar',
                        name: 'Status',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data, type, row) {
                            
                            if (row.status_bayar === 'Lunas'){
                                return `<span class="badge badge-success p-1">${data}</span>`;
                            } else if (row.status_bayar === 'Belum Lunas'){
                                return `<span class="badge badge-danger p-1">${data}</span>`;
                            } else if (row.status_bayar === 'Kelebihan') {
                                return `<span class="badge badge-warning p-1">${data}</span>`;
                            } else {
                                return `<p class="text-sm mb-0">${data}</p>`;
                            }
                                    
                        }
                    },
                    {
                        data: 'id_nota',
                        name: 'Update',
                        className: 'align-middle text-nowrap',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            let editUrl = `{{ route('cicilan.index', ':id') }}`.replace(':id', data);
                            
                            return `
                                <a class="btn btn-primary btn-sm" href="${editUrl}">
                                    <i class="fas fa-edit"></i> Update cicilan
                                </a>
                            `;
                        }
                    }
                ],
                order: [
                    [8, 'desc']
                ],
    
                drawCallback: function(settings) {
                    let rows = settings.json?.data || [];
                
                    let totalHargaTotal = 0;
                    let totalJumlahTerbayar = 0;
                    let totalKekurangan = 0;
                
                    rows.forEach(function(row) {
                        let total = Number(row.total) || 0;
                        let terbayar = Number(row.terbayar) || 0;
                
                        totalHargaTotal += total;
                        totalJumlahTerbayar += terbayar;
                        totalKekurangan += total - terbayar;
                    });
                
                    // Update footer
                    $('#totalHargaTotal').text('Rp. ' + totalHargaTotal.toLocaleString('id-ID'));
                
                    $('#totalJumlahTerbayar').text('Rp. ' + totalJumlahTerbayar.toLocaleString('id-ID'));
                
                    $('#totalKekurangan').text('Rp. ' + totalKekurangan.toLocaleString('id-ID'));
                }
            })
    
            tableLaporanPiutangLunas = $('#laporanPiutangLunas').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "/laporan/piutang?api=yes&laporan=lunas",
                    type: 'GET',
                    data: function(d) {
                        d.tgl_pembelian = tglPembelian_lunas,
                        d.tgl_jatuh_tempo = tglJatuhTempo_lunas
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
                        data: 'nama_pembeli',
                        name: 'Nama Pembeli',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data) {
                            return `<p class="text-sm mb-0">${data}</p>`;
                        }
                    },
                    {
                        data: 'no_hp_pembeli',
                        name: 'Telp/WA',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data) {
                            return `<p class="text-sm mb-0">${data ?? '-'}</p>`;
                        }
                    },
                    {
                        data: 'no_nota',
                        name: 'No. Nota',
                        className: 'align-middle',
                        render: function(data) {
                            return `<p class="text-sm mb-0">${data}</p>`;
                        }
                    },
                    {
                        data: 'total_pembelian',
                        name: 'Jumlah Pembelian',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data) {
                            return `<p class="text-sm mb-0">${data}</p>`;
                        }
                    },
                    {
                        data: 'total',
                        name: 'Total Harga',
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
                        data: 'terbayar',
                        name: 'Jumlah Terbayar',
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
                        data: 'total',
                        name: 'Kekurangan',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data, type, row) {
                            let sisaTagihan = Number(row.total) - Number(row.terbayar);
                    
                            return `<p class="text-sm mb-0">${new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR',
                                minimumFractionDigits: 0
                            }).format(sisaTagihan)}</p>`;
                        }
                    },
                    {
                        data: 'tanggal_pembelian',
                        name: 'Tanggal Pembelian',
                        className: 'align-middle',
                        render: function(data) {
                            let date = new Date(data);
                            let formattedDate = date.getFullYear() + '-' +
                                String(date.getMonth() + 1).padStart(2, '0') + '-' +
                                String(date.getDate()).padStart(2, '0');
                            return `<p class="text-sm mb-0">${formattedDate}</p>`;
                        }
                    },
                    {
                        data: 'jatuh_tempo',
                        name: 'Jatuh Tempo',
                        className: 'align-middle',
                        render: function(data) {
                            let date = new Date(data);
                            let formattedDate = date.getFullYear() + '-' +
                                String(date.getMonth() + 1).padStart(2, '0') + '-' +
                                String(date.getDate()).padStart(2, '0');
                            return `<p class="text-sm mb-0">${formattedDate}</p>`;
                        }
                    },
                    {
                        data: 'status_bayar',
                        name: 'Status',
                        className: 'align-middle',
                        orderable: false,
                        render: function(data, type, row) {
                            
                            if (row.status_bayar === 'Lunas'){
                                return `<span class="badge badge-success p-1">${data}</span>`;
                            } else if (row.status_bayar === 'Belum Lunas'){
                                return `<span class="badge badge-danger p-1">${data}</span>`;
                            } else if (row.status_bayar === 'Kelebihan') {
                                return `<span class="badge badge-warning p-1">${data}</span>`;
                            } else {
                                return `<p class="text-sm mb-0">${data}</p>`;
                            }
                                    
                        }
                    },
                    {
                        data: 'id_nota',
                        name: 'Update',
                        className: 'align-middle text-nowrap',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            let infoUrl = `{{ route('cicilan.index', ':id') }}`.replace(':id', data);
                            let delUrl = `{{ route('cicilan.notvisible', ':id') }}`.replace(':id', data);
                            
                            return `
                                <a class="btn btn-primary" href="${infoUrl}">
                                    <i class="fas fa-info-circle"></i>
                                </a>
                                <a class="btn btn-danger" href="${delUrl}">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            `;
                        }
                    }
                ],
                order: [
                    [8, 'desc']
                ],
    
                drawCallback: function(settings) {
                    let rows = settings.json?.data || [];
                
                    let totalHargaTotal = 0;
                    let totalJumlahTerbayar = 0;
                    let totalKekurangan = 0;
                
                    rows.forEach(function(row) {
                        let total = Number(row.total) || 0;
                        let terbayar = Number(row.terbayar) || 0;
                
                        totalHargaTotal += total;
                        totalJumlahTerbayar += terbayar;
                        totalKekurangan += total - terbayar;
                    });
                
                    // Update footer
                    $('#totalHargaTotalLunas').text('Rp. ' + totalHargaTotal.toLocaleString('id-ID'));
                
                    $('#totalJumlahTerbayarLunas').text('Rp. ' + totalJumlahTerbayar.toLocaleString('id-ID'));
                
                    $('#totalKekuranganLunas').text('Rp. ' + totalKekurangan.toLocaleString('id-ID'));
                }
            })
            
            $('#pembelian_date').on('change', function(event) {
                tglPembelian = $('#pembelian_date').val();
                tableLaporanPiutang.draw();
            });
                
            $('#jatuh_tempo_date').on('change', function(event) {
                tglJatuhTempo = $('#jatuh_tempo_date').val();
                tableLaporanPiutang.draw();
            });
            
            $('#pembelian_date_lunas').on('change', function(event) {
                tglPembelian_lunas = $('#pembelian_date_lunas').val();
                tableLaporanPiutangLunas.draw();
            });
                
            $('#jatuh_tempo_date_lunas').on('change', function(event) {
                tglJatuhTempo_lunas = $('#jatuh_tempo_date_lunas').val();
                tableLaporanPiutangLunas.draw();
            });
        });
            
        // Ambil nilai parameter solve dari URL
        const urlParams = new URLSearchParams(window.location.search);
        const solveValue = urlParams.get('solve');

        // Cari elemen <tr> dengan data-id yang sama dengan nilai solve
        const targetTr = $('#laporanPiutang .piutang' + parseInt(solveValue) + '');
        // console.log(targetTr);

        // Lakukan sesuatu dengan targetTr jika ditemukan
        if (targetTr.length > 0) {
            // Misalnya, tambahkan class untuk menyorot atau lakukan operasi lain
            targetTr.addClass('highlight-row');

            // Scroll ke elemen targetTr jika perlu
            $('html, body').animate({
                scrollTop: targetTr.offset().top - 100 // Sesuaikan offset jika perlu
            }, 1000); // Durasi animasi scroll dalam milidetik
        } else {
            // console.log('Tidak ada elemen <tr> dengan data-id=' + solveValue);
        }
    </script>

    <script></script>
@endsection
