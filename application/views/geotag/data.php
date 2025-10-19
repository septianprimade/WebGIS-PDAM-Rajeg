<div class="card-body">    
<table class="table table-bordered text-sm" id="example1">
    <thead class="text-center"> 
        <tr>
            <th>No</th>
            <th>ID</th>
            <th>Nama</th>
            <th>Status</th>
            <th>Jenis</th>
            <th>Nama Perumahan</th>
            <th>Longitude</th>
            <th>Latitude</th>
            <th>Gambar</th>
            <th>Action</th>
        </tr>
        
        </thead>
        <?php 
		$jenis="";
        if (isset($_POST['search'])) {
            $jenis = $_POST['jenis'];
        }
	    ?>
        <!-- <form method="POST" action="">
        <div class="row mb-3">
		    <div class="col-sm-10"><h4>Cari</h4></div>
		    <div class="col-sm-3">
		        <div class="form-group">
		            <select name="jenis" id="jenis" class="form-control">
		                <option value="">Jenis Pelanggan</option>
		                <option value="komersial" <?php if ($jenis=="komersial"){ echo "selected"; } ?>>Komersial</option>
		                <option value="nonkomersial" <?php if ($jenis=="nonkomersial"){ echo "selected"; } ?>>Non Komersial</option>
		            </select>
		        </div>
		    </div>
            <div class="col-sm-4" >
		        <button id="search" name="search" class="btn btn-warning">Cari</button>
		    </div>
		</div>
	</form> -->
    <!-- <script>
        $(document).ready(function(){
            geotag();
            $("#jenis").change(function(){
                geotag():
            });
        });

        function geotag () {
            var jenis = $("jenis").val();
            $.ajax({
                url : "<?= base_url ('Mgeotag/load') ?>",
                data : "jenis=" + jenis,
                succes : function(data) {
                    $("#geotag tbody").html(data);
                }
            });
        }
    </script> -->
    
    <tbody>
    <a href="<?= base_url('geotag/add') ?>" class="btn btn-outline-success" style="topleft"><i class="fas fa-plus"></i> <h8>Tambah Data</h8></a>
        <?php $no = 1;
        // include 'database.php';
        // $search_jenis = '%'. $jenis .'%';
        
        // $query = "SELECT * FROM geotag WHERE jenis LIKE ?  AND (jenis LIKE ?) ORDER BY id desc";
        // $value = $db->prepare($query);
        // $value->bind_param('ssssss', $search_jenis);
        // $value->execute();
        // $res1 = $value->get_result();

        // if ($res1->num_rows > 0) {
        //     while ($row = $res1->fetch_assoc()) {
        //         $id = $row['id'];
        //         $jenis = $row['jenis'];
        //         } }
            
        foreach ($geotag as $key => $value) { ?>
                
            <tr>
                
                <td><?= $no++ ?></td>
                <td><?= $value->idpel?></td>
                <td><?= $value->nama?></td>
                <td><?= $value->status?></td>
                <td><?= $value->jenis?></td>
                <td><?= $value->perumahan?></td>
                <td><?= $value->longitude?></td>
                <td><?= $value->latitude?></td>                 
                <td><img src="<?= base_url('assets/gambar/' . $value->gambar)  ?>"Width="100px"></td>
                <td class="text-center">                                                    
                    <a href="<?= base_url('geotag/edit/' . $value->id_geotag) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>

                    <a href="<?= base_url('geotag/delete/' . $value->id_geotag) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda Yakin Ingin Hapus Data ini..?')"><i class="fas fa-trash"></i></a>

                    <!-- <a href="<?= base_url('geotag/add') ?>" class="btn btn-sm btn-success"><i class="fas fa-plus"></i> Add Data</a> -->

                    </td>
            </tr>
        <?php } ?>
    </tbody>
    
</table>
</div>


      
<script>
    $(function() {
        $("#example1").DataTable({
            "responsive": true,
            "autoWidth": false,
        });
        $('#example2').DataTable({ 
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "filter": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
        });
    });
</script>