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
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item"><a href="#"><?= $title; ?></a></li>
                        <li class="breadcrumb-item active"><?= $title_form; ?></li>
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
                        <div class="card-header">
                            <h3 class="card-title"><?= $title_form; ?></h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">

                            <form action="" class="form-horizontal">
                                <input type="hidden" name="type" value="<?= $type; ?>">
                                <input type="hidden" name="id" value="<?= (isset($row) ? $row->id : ""); ?>">

                                <!-- <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Email</label>
                                    <div class="col-sm-10">
                                        <input type="email" class="form-control" id="" placeholder="Email">
                                    </div>
                                </div> -->

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Jenis Simpanan</label>
                                    <div class="col-sm-4">
                                        <select class="form-control select2 select2-info" data-dropdown-css-class="select2-info">
                                            <option value="">--Jenis Simpanan--</option>
                                            <?php foreach ($jenis_transaksi_detail as $jtd) { ?>
                                                <option value=" <?= $jtd->code; ?>"><?= $jtd->name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                            </form>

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
    $(function() {
        //Initialize Select2 Elements
        $('.select2').select2()

    });
</script>