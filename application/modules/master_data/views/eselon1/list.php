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
                                    Tambah eselon1
                                </button>
                            </div>
                            <table id="table-eselon1" class="table table-sm table-bordered table-striped" style="table-layout:fixed;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Code</th>
                                        <th>Eselon 1 Name</th>
                                        <th>Status Code</th>
                                        <!-- <th>Status</th> -->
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
<form id="add-row-form" action="<?php echo site_url() . 'master_data/eselon1/save' ?>" method="post">
    <div class="modal fade" id="myModalAdd" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabels">Tambah</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" name="code" class="form-control" placeholder="Code" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="eselon1_name" class="form-control" placeholder="Eselon 1 Name" required>
                    </div>
                    <div class="form-group">
                        <select name="status_code" id="status_code" class="form-control" placeholder="list" required>
                            <option value="">--Status Pegawai--</option>
                            <?php foreach ($sp as $s) { ?>
                                <option value="<?= $s->code ?>"><?= $s->status_name ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <select name="status" class="form-control" placeholder="list" required>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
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
<form id="Modal_Edit" action="<?php echo site_url() . 'master_data/eselon1/update' ?>" method="post">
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
                        <input type="text" name="eselon1_name" id="eselon1_name_edit" class="form-control" placeholder="Eselon 1 Name" required>
                    </div>
                    <div class="form-group">
                        <select name="status_code" id="status_code_edit" class="form-control" placeholder="list" required>
                            <option value="">--Status Pegawai--</option>
                            <?php foreach ($sp as $s) { ?>
                                <option value="<?= $s->code ?>"><?= $s->status_name ?></option>
                            <?php } ?>
                        </select>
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
    $('#table-eselon1').on('click', '.edit_record', function() {
        var code = $(this).data('code');
        var eselon1_name = $(this).data('eselon1_name');
        var status_code = $(this).data('status_code');
        var status = $(this).data('status');
        $('#ModalUpdate').modal('show');
        $('[name="code"]').val(code);
        $('[name="eselon1_name"]').val(eselon1_name);
        $('[name="status_code"]').val(status_code);
        $('[name="status"]').val(status);
    });
</script>

<script>
    function get_table_eselon1() {
        $("#table-eselon1").DataTable().destroy();
        $("#table-eselon1").DataTable({
            "processing": true,
            responsive: true,
            "serverSide": true,
            "order": [],

            "ajax": {
                "url": "<?= site_url('master_data/eselon1/get_table') ?>",
                "type": "POST"
            },

            "columnDefs": [{
                "targets": [0],
                "orderable": false,
            }],

            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#table-eselon1_wrapper .col-md-6:eq(0)');
    }

    get_table_eselon1();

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
                    url: '<?php echo site_url('master_data/eselon1/delete'); ?>',
                    method: 'post',
                    data: {
                        id: id
                    },
                    success: function(data) {
                        get_table_eselon1();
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
            url: "<?php echo site_url('master_data/eselon1/edit'); ?>",
            type: "POST",
            data: {
                id: id
            },
            dataType: "JSON",
            success: function(r) {
                $('#id_edit').val(r.id);
                $('#code_edit').val(r.code);
                $('#eselon1_name_edit').val(r.eselon1_name);
                $('#status_code_edit').val(r.status_code);
                $('#status_edit').val(r.status);
            }
        });
    }
</script>