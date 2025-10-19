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
                       echo form_open_multipart('plgn/edit/' . $plgn->id_plgn);
                       ?>
                            <div class="form-group">
                                <label>ID Pelanggan</label>
                                <input name="idpel" value="<?= $plgn->idpel ?>"  type="text" class="form-control">
                            </div>        
                            <div class="form-group">
                                <label>Nama Pelanggan</label>
                                <input name="nama" value="<?= $plgn->nama ?>"  type="text" class="form-control">
                            </div>          
                            <div class="form-group">
                                <label>Status</label>
                                <input name="status" value="<?= $plgn->status ?>"  type="text" class="form-control">
                            </div> 
                            <div class="form-group">
                                <label>Jenis</label>
                                <input name="jenis" value="<?= $plgn->jenis ?>"  type="text" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Nama Perumahan</label>
                                <input name="perumahan" value="<?= $plgn->perumahan ?>"  type="text" class="form-control">
                            </div>
                <div class="form-group">
                        <label>GeoJSON</label>
                        <input name="geojson" value="<?= $plgn->geojson ?>" rows="4" class="form-control"></input>
                </div>
            
                <div class="form-group">
                        <label>Gambar</label>
                        <img src="<?= base_url('assets/gambar/'.$plgn->gambar) ?>" width="120px">
                    </div>
                    <div class="form-group">
                        <label>Ganti Gambar</label>
                        <input type="file" name="gambar" class="form-control" required>
                    </div>

                <!-- <div class="form-group">
                    <label>Warna </label>
                    <div class="input-group my-colorpicker2">
                        <input type="text" name="warna" class="form-control">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-square"></i></span>
                        </div>
                    </div>
                </div> -->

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
                center: [-6.116876598057204, 106.51829504423436], 
                zoom: 18,
                layers: [peta2]
                });

                var baseLayers = {
                "Grayscale": peta1,
                "Satelite": peta2,
                "Streets": peta3
                };
        var overlays = {};

        L.control.layers(baseLayers).addTo(map);

        var drawnItems = new L.geoJSON(<?= $plgn->geojson ?>);
    map.addLayer(drawnItems);
    // var drawControl = new L.Control.Draw({

    //         draw: {
    //             polygon: true,
    //             marker: false,
    //             circle: true,
    //             circlemarker: false,
    //             rectangle: true,
    //             polyline: false,
    //         },
    //         edit: {
    //             featureGroup: drawnItems
    //         }
    //     });
    //     map.addControl(drawControl);

            //membuat draw
        map.on('draw:created', function(event) {
            var layer = event.layer;
            var feature = layer.feature = layer.feature || {};
            feature.type = feature.type || "Feature";
            var props = feature.properties = feature.properties || {};
            drawnItems.addLayer(layer);
            $("[name=geojson]").html(JSON.stringify(drawnItems.toGeoJSON()));
        });

        //edit draw
        map.on('draw:edited', function(e) {
            $("[name=geojson]").html(JSON.stringify(drawnItems.toGeoJSON()));
        });

        //delete draw
        map.on('draw:deleted', function(e) {
            $("[name=geojson]").html(JSON.stringify(drawnItems.toGeoJSON()));
        });

        map.fitBounds(drawnItems.getBounds());
    </script>
    <script>
        $(function() {

            //color picker with addon
            $('.my-colorpicker2').colorpicker()

            $('.my-colorpicker2').on('colorpickerChange', function(event) {
                $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
            });

        })
    </script> 