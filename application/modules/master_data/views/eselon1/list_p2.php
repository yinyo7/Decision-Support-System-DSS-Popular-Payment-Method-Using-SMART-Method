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
                                <button type="button" onclick="javascript:history.back()" class=" btn btn-sm btn-success">
                                    <i class="fas fa-arrow-left"></i>
                                    Kembali ke eselon 1
                                </button>
                            </div>
                            <table id="table-eselon1" class="table table-sm table-bordered table-striped" style="table-layout:fixed;">
                                <thead>
                                    <tr>
                                    <tr>
                                        <th>No</th>
                                        <th>Eselon 2 Name</th>
                                        <th>Code</th>
                                        <!-- <th>#</th> -->
                                    </tr>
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

<script>
    function get_table_eselon1() {
        $("#table-eselon1").DataTable().destroy();
        $("#table-eselon1").DataTable({
            "processing": true,
            "serverSide": true,
            "order": [],

            "ajax": {
                "url": "<?= site_url('master_data/eselon1/get_table_p2') ?>",
                "type": "POST",
                "data": {
                    id_p1: '<?= $id_p1 ?>'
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
</script>