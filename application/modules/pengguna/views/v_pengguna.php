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
                        <li class="breadcrumb-item"><a href="#">pengguna</a></li>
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
                                    Tambah Pengguna
                                </button>
                            </div>
                            <table id="table-user" class="table table-sm table-bordered table-striped" style="table-layout:fixed ; overflow-x:auto;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Username</th>
                                        <th>Nama</th>
                                        <th>User type</th>
                                        <th>Status</th>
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
<form id="add-row-form" action="<?php echo site_url() . 'pengguna/pengguna/save' ?>" method="post">
    <div class="modal fade" id="myModalAdd" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabels">Tambah Pengguna</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" name="username" class="form-control" placeholder="username" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="nama" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" class="form-control" placeholder="password" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="user_type" class="form-control" placeholder="user type">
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
<form id="Modal_Edit" action="<?php echo site_url() . 'pengguna/update' ?>" method="post">
    <div class="modal fade" id="ModalUpdate" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Update Data</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" name="username" id="username_edit" class="form-control" placeholder="username" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="name" id="name_edit" class="form-control" placeholder="Nama" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="user_type" id="user_type_edit" class="form-control" placeholder="user type">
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
                    <button type="submit" id="edit_record" class="btn btn-success">Update</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    $('#table-user').on('click', '.edit_record', function() {
        var username = $(this).data('username');
        var name = $(this).data('name');
        var status = $(this).data('status');
        var user_type = $(this).data('user_type');
        $('#ModalUpdate').modal('show');
        $('[name="username"]').val(username);
        $('[name="name"]').val(name);
        $('[name="status"]').val(status);
        $('[name="user_type"]').val(user_type);
    });
</script>

<script>
    function get_table_user() {
        $("#table-user").DataTable().destroy();
        $("#table-user").DataTable({
            "processing": true,
            responsive: true,
            "serverSide": true,
            "order": [],

            "ajax": {
                "url": "<?= site_url('pengguna/get_table') ?>",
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
        }).buttons().container().appendTo('#table-user_wrapper .col-md-6:eq(0)');
    }

    get_table_user();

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
                    url: '<?php echo site_url('pengguna/delete'); ?>',
                    method: 'post',
                    data: {
                        id: id
                    },
                    success: function(data) {
                        get_table_user();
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
            url: "<?php echo site_url('pengguna/edit'); ?>",
            type: "POST",
            data: {
                id: id
            },
            dataType: "JSON",
            success: function(r) {
                $('#id_edit').val(r.id);
                $('#username_edit').val(r.username);
                $('#name_edit').val(r.name);
                $('#status_edit').val(r.status);
                $('#user_type_edit').val(r.user_type);
            }
        });
    }
</script>