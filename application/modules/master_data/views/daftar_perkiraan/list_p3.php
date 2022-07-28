<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?= $title; ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item active"><?= $title; ?></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <!-- <div class="card-header">
                            <h3 class="card-title">DataTable with default features</h3>
                        </div> -->
                        <!-- /.card-header -->

                        <div class="card-body">
                            <div>
                                <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#myModalAdd">
                                    <i class="fas fa-plus"></i>
                                    Tambah Daftar Perkiraan
                                </button>
                            </div>
                            <table id="table-daftar-perkiraan" class="table table-sm table-bordered table-striped" style="table-layout:fixed;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nomor Perkiraan</th>
                                        <th>Nama Perkiraan</th>
                                        <th>Kelompok</th>
                                        <th>#</th>
                                    </tr>
                                </thead>
                                <tbody id="show_data">

                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <!-- /.col-md-12 -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- Modal Add Produk-->
<form id="add-row-form" action="<?php echo site_url() . 'master_data/daftar_perkiraan/save' ?>" method="post">
    <div class="modal fade" id="myModalAdd" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Tambah Daftar Perkiraan</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" name="no_perkiraan" class="form-control" placeholder="No Perkiraan" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="nm_perkiraan" class="form-control" placeholder="Nama Perkiraan" required>
                    </div>
                    <div class="form-group">
                        <select name="status" class="form-control" placeholder="list" required>
                            <option value="">--Pilih Kelompok--</option>
                            <option value="Neraca">Neraca</option>
                            <option value="Laba Rugi">Laba Rugi</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" id="add-row" class="btn btn-success">Save</button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal Update Produk-->
<form id="Modal_Edit" action="<?php echo site_url() . 'master_data/daftar_perkiraan/update' ?>" method="post">
    <div class="modal fade" id="ModalUpdate" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Ubah Data</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" name="no_perkiraan" id="no_perkiraan_edit" class="form-control" placeholder="No Perkiraan" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="nm_perkiraan" id="nm_perkiraan_edit" class="form-control" placeholder="No Perkiraan" required>
                    </div>
                    <div class="form-group">
                        <select name="kelompok" id="kelompok_edit" class="form-control" placeholder="list" required>
                            <option value="">--Pilih Kelompok--</option>
                            <option value="Neraca">Neraca</option>
                            <option value="Laba Rugi">Laba Rugi</option>
                        </select>
                    </div>
                    <input type="hidden" name="id" id="id_edit">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" id="edit_record" class="btn btn-success">Ubah</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    $('#table-daftar-perkiraan').on('click', '.edit_record', function() {
        var no_perkiraan = $(this).data('no_perkiraan');
        var nm_perkiraan = $(this).data('nm_perkiraan');
        var kelompok = $(this).data('kelompok');
        $('#ModalUpdate').modal('show');
        $('[name="no_perkiraan"]').val(no_perkiraan);
        $('[name="nm_perkiraan"]').val(nm_perkiraan);
        $('[name="kelompok"]').val(kelompok);
    });
</script>

<script>
    function get_table_daftar_perkiraan() {
        $("#table-daftar-perkiraan").DataTable().destroy();
        $("#table-daftar-perkiraan").DataTable({
            "processing": true,
            "serverSide": true,
            "order": [],

            "ajax": {
                "url": "<?= site_url('master_data/daftar_perkiraan/get_table_p3') ?>",
                "type": "POST",
                "data": {
                    id_p2: '<?= $id_p2 ?>'
                }
            },

            "columnDefs": [{
                "targets": [0],
                "orderable": false,
            }],

            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#table-daftar-perkiraan_wrapper .col-md-6:eq(0)');
    }

    get_table_daftar_perkiraan();

    function delete_data(id) {
        Swal.fire({
            title: 'Hapus data ini?',
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            confirmButtonColor: '#cc2f2f',
            denyButtonText: `Don't save`,
        }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo site_url('master_data/daftar_perkiraan/delete'); ?>',
                    method: 'post',
                    data: {
                        id: id
                    },
                    success: function(data) {
                        get_table_daftar_perkiraan();
                    }
                });
                Swal.fire('Saved!', '', 'success')
            } else if (result.isDenied) {
                Swal.fire('Changes are not saved', '', 'info')
            }
        })
    }

    function edit_data(id) {
        $.ajax({
            url: "<?php echo site_url('master_data/daftar_perkiraan/edit'); ?>",
            type: "POST",
            data: {
                id: id
            },
            dataType: "JSON",
            success: function(r) {
                $('#id_edit').val(r.id);
                $('#no_perkiraan_edit').val(r.no_perkiraan);
                $('#nm_perkiraan_edit').val(r.nm_perkiraan);
                $('#kelompok_edit').val(r.kelompok);
            }
        });
    }
</script>