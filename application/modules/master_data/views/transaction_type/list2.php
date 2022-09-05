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
                                    Tambah Jenis Transaksi
                                </button>
                            </div>
                            <table id="table-jenis-transaksi" class="table table-sm table-bordered table-striped" style="table-layout:fixed ;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Transaksi</th>
                                        <th>Nama Transaksi</th>
                                        <th>Status</th>
                                        <th>#</th>
                                    </tr>
                                </thead>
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
<form id="add-row-form" action="<?php echo site_url() . 'master_data/transaction_type/save2' ?>" method="post">
    <div class="modal fade" id="myModalAdd" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Tambah</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" name="code" class="form-control" placeholder="Code" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="Name" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="transaction_code" class="form-control" placeholder="Simpanan" value="<?= $id_p1 ?>" readonly>
                    </div>
                    <div class="form-group">
                        <select name="status" class="form-control" placeholder="list" required>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                    <!-- <input type="hidden" name="transaction_code" id="transaction_code"> -->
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
<form id="Modal_Edit" action="<?php echo site_url() . 'master_data/transaction_type/update' ?>" method="post">
    <div class="modal fade" id="ModalUpdate" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Ubah Data</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" name="code" id="code_edit" class="form-control" placeholder="Code" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="name" id="name_edit" class="form-control" placeholder="Name" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="transaction_code" class="form-control" placeholder="Simpanan" value="<?= $id_p1 ?>" readonly>
                    </div>
                    <div class="form-group">
                        <select name="status" id="status_edit" class="form-control" placeholder="list" required>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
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
    $('#table-jenis-transaksi').on('click', '.edit_record', function() {
        var code = $(this).data('code');
        var name = $(this).data('name');
        var status = $(this).data('status');
        $('#ModalUpdate').modal('show');
        $('[name="code"]').val(code);
        $('[name="name"]').val(name);
        $('[name="status"]').val(status);
    });
</script>

<script>
    function get_table_jenis_transaksi() {
        $("#table-jenis-transaksi").DataTable().destroy();
        $("#table-jenis-transaksi").DataTable({
            "processing": true,
            responsive: true,
            "serverSide": true,
            "order": [],

            "ajax": {
                "url": "<?= site_url('master_data/transaction_type/get_table2') ?>",
                "type": "POST",
                "data": {
                    id_p1: '<?= $id_p1 ?>'
                },
            },

            "columnDefs": [{
                "targets": [0],
                "orderable": false,
            }],

            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#table-jenis-transaksi_wrapper .col-md-6:eq(0)');
    }

    get_table_jenis_transaksi();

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
                    url: '<?php echo site_url('master_data/transaction_type/delete2'); ?>',
                    method: 'post',
                    data: {
                        id: id
                    },
                    success: function(data) {
                        get_table_jenis_transaksi();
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
            url: "<?php echo site_url('master_data/transaction_type/edit2'); ?>",
            type: "POST",
            data: {
                id: id
            },
            dataType: "JSON",
            success: function(r) {
                $('#id_edit').val(r.id);
                $('#code_edit').val(r.code);
                $('#name_edit').val(r.name);
                $('#status_edit').val(r.status);
            }
        });
    }
</script>