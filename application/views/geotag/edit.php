<div class="card-body">
            <div class="row">
                <div class="col-sm-7">
                    <!-- peta -->
                    <div id="map" style="width: 100%; height: 600px;"></div>
                    <!-- end peta -->
                </div>

                <div class="col-sm-5">
                <?php
                    echo validation_errors('<div class="alert alert-warning alertdismissible"><button
                    type="button"
                    class="close"
                    data-dismiss="alert"
                    ariahidden="true">&times;</button>',
                    '</div>');
                    
                    if (isset($error_upload)) { echo '<div class="alert alert-danger alertdismissible">
                        <button
                        type="button"
                        class="close"
                        data-dismiss="alert"
                        ariahidden="true">&times;</button>'
                        .
                        $error_upload
                        .
                        '</div>';
        
        
                       }
                       echo form_open_multipart('geotag/edit/' . $geotag->id_geotag);
                       ?>
                            <div class="form-group">
                                <label>ID Pelanggan</label>
                                <input name="idpel" value="<?= $geotag->idpel ?>"  type="text" class="form-control">
                            </div>        
                            <div class="form-group">
                                <label>Nama Pelanggan</label>
                                <input name="nama" value="<?= $geotag->nama ?>"  type="text" class="form-control">
                            </div>          
                            <div class="form-group">
                                <label>Status</label>
                                <input name="status" value="<?= $geotag->status ?>"  type="text" class="form-control">
                            </div> 
                            <div class="form-group">
                                <label>Jenis</label>
                                <input name="jenis" value="<?= $geotag->jenis ?>"  type="text" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Nama Perumahan</label>
                                <input name="perumahan" value="<?= $geotag->perumahan ?>"  type="text" class="form-control">
                            </div>  
                            <div class="form-group">
                                <label>Latitude</label>
                                <input id="Latitude" value="<?= $geotag->latitude ?>" name="latitude"  type="text" class="form-control">
                                </div>
                    
                    <div class="form-group">
                        <label>Longitude</label>
                        <input name="longitude" id="Longitude"  value="<?= $geotag->longitude ?>" class="form-control">
                    </div>
                
                    <div class="form-group">
                        <label>Gambar</label>
                        <img src="<?= base_url('assets/gambar/'.$geotag->gambar) ?>" width="120px">
                    </div>
                    <div class="form-group">
                        <label>Ganti Gambar</label>
                        <input type="file" name="gambar" class="form-control" required>
                    </div>

                    <div class="form-group">
                            <label>Kategori</maker>
                            <select name="marker" class="form-control">
                            <option value="<?= $geotag->marker ?>"><?= $geotag->marker ?></option>
                            <option value="p2.png">Kategori 1</option>
                            <option value="p3.png">Kategori 2</option>
                            <option value="p4.png">Kategori 3</option>
                            </select>
                            </div>

                <div>
                    <button type="submit" class="btn btn-info">Simpan</button>
                    <button type="reset" class="btn btn-success">Reset</button>
                </div>

                <?php 
                echo form_close(); ?>
                </div>
                </div>
                </div>

                <script>
                var peta1 = L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
                attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
                '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
                'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
                id: 'mapbox/streets-v11'
                });

                var peta2 = L.tileLayer('http://www.google.cn/maps/vt?lyrs=s@189&gl=cn&x={x}&y={y}&z={z}', {
                attribution: 'google'
                });

                var peta3 = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                });

                var map = L.map('map', {
                center: [<?= $geotag->latitude ?>, <?= $geotag->longitude ?>], 
                zoom: 16,
                layers: [peta2]
                });

                var baseLayers = {
                "Grayscale": peta1,
                "Satelite": peta2,
                "Streets": peta3
                };
                var overlays = {};

                L.control.layers(baseLayers).addTo(map);

                var curLocation=[0,0];
                if (curLocation[0]==0 && curLocation[1]==0) {
                curLocation = [<?= $geotag->latitude ?>, <?= $geotag->longitude ?>];  
                }

                map.attributionControl.setPrefix(false);
                var marker = new L.marker(curLocation, {
                draggable:'true'
                });

                marker.on('dragend', function(event) {
                var position = marker.getLatLng();
                marker.setLatLng(position,{
                draggable : 'true'
                }).bindPopup(position).update();
                $("#Latitude").val(position.lat);
                $("#Longitude").val(position.lng).keyup();
                });

                $("#Latitude, #Longitude").change(function(){
                var position =[parseInt($("#Latitude").val()), parseInt($("#Longitude").val())];
                marker.setLatLng(position, {
                draggable : 'true'
                }).bindPopup(position).update();
                map.panTo(position);
                });
                map.addLayer(marker);

</script> 