<div class="content">
    <div id="map" style="width: 100%; height: 800px; color:black;"></div>
</div>




<script>   
//peta dasar//
var admin = new L.LayerGroup();
var jalan = new L.LayerGroup();
var sungai = new L.LayerGroup();
var irigasi = new L.LayerGroup();
//tematik//
var pipa = new L.LayerGroup();
// var sr = new L.LayerGroup();
//raster dan FU//
var raster = new L.LayerGroup();
//street view//
// var g_roadmap   = new L.Google('ROADMAP');
var g_satellite = new L.Google('SATELLITE');
// var g_terrain   = new L.Google('TERRAIN'); 
//geotag//
var geotag = new L.LayerGroup();
//plgn//
var plgn = new L.LayerGroup();
//pelayanan//
var pelayanan = new L.LayerGroup();

//Template//
    var map = L.map('map', {
        center: [-6.116876598057204, 106.51829504423436],
        zoom: 14,
        zoomControl: false,
        layers:[]
    });
    var Esri_NatGeoWorldMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/{z}/{y}/{x}', {
	                attribution: 'Tiles &copy; Esri &mdash; National Geographic, Esri, DeLorme, NAVTEQ, UNEP-WCMC, USGS, NASA, ESA, METI, NRCAN, GEBCO, NOAA, iPC',
	                maxZoom: 22
    });
    var GoogleRoads = new L.TileLayer('https://mt1.google.com/vt/lyrs=h&x={x}&y={y}&z={z}',{
                 opacity: 1.0,
                 maxZoom: 22,
                 attribution: 'Google Roads'
                });
    var GoogleMaps = new L.TileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            opacity: 1.0,
            maxZoom: 22,
            attribution: 'Google Maps'
            });    
    var GoogleSatelliteHybrid= L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
        maxZoom: 22,
        attribution: 'WebGIS PDAM Rajeg'
    }).addTo(map);
    L.control.scale().addTo(map);
    // search data //
var controlSearch = new L.Control.Search({
    position:'topright',
    padding: '100px',
    textPlaceholder: 'Mencari Posisi Pelanggan Berdasarkan ID Pelanggan',		
		layer: plgn,
    propertyName: 'idpel',
    expanded: true,
		initial: false,
		zoom: 25,
    hideMarkerOnCollapse: true,
		marker: {
			icon: new L.Icon({iconUrl:'data/custom-icon.png', iconSize: [20,20]}),
			circle: {
				radius: 20,
				color: 'red',
				opacity: 0.6
			}
    }
	});

	controlSearch.addTo(map);
    var baseLayers = {
    '<i>Google Maps</i>': GoogleMaps,
    '<i>Google Roads</i>': GoogleRoads,
    '<i>Google Satellite Hybrid</i>': GoogleSatelliteHybrid,
    // 'Esri National Geography': Esri_NatGeoWorldMap,
    // 'Foto Udara' :raster,
    "<i>Google Satellite</i>" :  g_satellite,
    // "Road Map"  :  g_roadmap,
    // "Terreno"   :  g_terrain 

    
};
var groupedOverlays = {
    
  "<b><u>Peta Dasar</u></b>":{
        'Batas Admin <img src="assets/legend/admin.png" style="width:10%" >'  :admin,
        'Jalan <img src="assets/legend/road2.png" style="width:10%" >' :jalan,
        'Sungai <img src="assets/legend/sungai.png" style="width:20%">' :sungai,
        'Irigasi <img src="assets/legend/irigasi.png" style="width:20%">' :irigasi,
        
    
    },
    "<b><u>Peta Tematik</u></b>":{
      'Rencana Pipa <img src="assets/legend/jds1.png" style="width:70%" >' :pipa,
      'Data Pelanggan <img src="assets/legend/sr1.png" style="width:40%" >' :plgn,
      'Area Pelayanan <img src="assets/legend/pelayanan.png" style="width:40%" >' :pelayanan,
      'Geotaging' :geotag,
    
    }
};
L.control.groupedLayers(baseLayers, groupedOverlays, {collapsed: true}).addTo(map);
var osmUrl='https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}';
var osmAttrib='Map data &copy; OpenStreetMap contributors';
var osm2 = new L.TileLayer(osmUrl, {minZoom: 0, maxZoom: 22, attribution: osmAttrib });
var rect1 = {color: "#ff1100", weight: 3};
var rect2 = {color: "#0000AA", weight: 1, opacity:0, fillOpacity:0};
var miniMap = new L.Control.MiniMap(osm2, {toggleDisplay: true, position : "bottomright", aimingRectOptions
 : rect1, shadowRectOptions: rect2}).addTo(map);
 L.Control.geocoder({position :"topleft", collapsed:true}).addTo(map);
 var north = L.control({position: "bottomleft"});
                north.onAdd = function(map) {
                    var div = L.DomUtil.create("div", "info legend");
                    div.innerHTML = '<img src="<?=base_url()?>assets/mataangin3.png">';
                    return div; } 
 
                north.addTo(map);
    /* GPS enabled geolocation control set to follow the user's location */
    var locateControl = L.control.locate({
    position: "topleft",
    drawCircle: true,
    follow: true,
    setView: true,
    keepCurrentZoomLevel: true,
    markerStyle: {
    weight: 1,
    opacity: 0.8,
    fillOpacity: 0.8
    },
    circleStyle: {
    weight: 1,
    clickable: false
    },
    icon: "fa fa-location-arrow",
    metric: true,
    strings: {
    title: "My location",
    popup: "You are within {distance} {unit} from this point",
    outsideMapBoundsMsg: "You seem located outside the boundaries of the map"
    },
    locateOptions: {
    maxZoom: 10,
    watch: true,
    enableHighAccuracy: true,
    maximumAge: 10000,
    timeout: 10000
    }
    }).addTo(map);
    var zoom_bar = new L.Control.ZoomBar({position: 'topleft'}).addTo(map);
    L.control.coordinates({
    position:"topleft",
    decimals:2,
    decimalSeperator:",",
    labelTemplateLat:"Latitude: {y}",
    labelTemplateLng:"Longitude: {x}"
    }).addTo(map);
// measure//
map.addControl(new L.Control.LinearMeasurement({
        unitSystem: 'meter',
        color: '#FF0080',
        type: 'line'
    }));
//street view//
L.streetView({position: 'topleft'}).addTo(map);

  
  

//peta dasar//
var myStyle = {
        opacity: 1,
        color: 'rgba(35,35,35,1.0)',
        dashArray: '3',
        lineCap: 'butt',
        lineJoin: 'miter',
        weight: 2.0, 
        fill: true,
        fillOpacity: 1,
        fillColor: 'rgba(166,97,26,0.0)',
    };
var myStyle1 = {
        opacity: 1,
        color: 'rgba(35,35,35,1.0)',
        dashArray: '1',
        lineCap: 'butt',
        lineJoin: 'miter',
        weight: 1.0, 
        fill: true,
        fillOpacity: 0.6,
        fillColor: '#eca1a6',
    };
    var myStyle2 = {
        opacity: 1,
        color: 'blue',
    };
$.getJSON("<?=base_url()?>/assets/desa.geojson",function(kode){
    L.geoJson( kode, {
      style: myStyle, 
      onEachFeature: function( feature, layer ){
        layer.bindPopup(feature.properties.NAMOBJ)
      }
    }).addTo(admin);
  });
$.getJSON("<?=base_url()?>/assets/jalan.geojson",function(REMARK){
    L.geoJson( REMARK, {
      style: function(feature) {
        return {
        	color: "RED",
            weight: 0.5,
            fillOpacity:.6
        };
      },
      onEachFeature: function( feature, layer ){
        layer.bindPopup
        (feature.properties.REMARK)
      }
    }).addTo(jalan);
  }); 
  $.getJSON("<?=base_url()?>/assets/sungai.geojson",function(REMARK){
    L.geoJson( REMARK, {
      style: function(feature) {
        return {
        	color: 'rgb(30, 144, 255)',
            weight: 1,
            fillOpacity:.6
        };
      },
      onEachFeature: function( feature, layer ){
        layer.bindPopup
        (feature.properties.REMARK)
      }
    }).addTo(sungai);
  });
$.getJSON("<?=base_url()?>/assets/irigasi.geojson",function(REMARK){
    L.geoJson( REMARK, {
      style: function(feature) {
        return {
        	color: "blue",
            weight: 1,
            fillOpacity:.6
        };
      },
      onEachFeature: function( feature, layer ){
        layer.bindPopup
        (feature.properties.REMARK)
      }
    }).addTo(irigasi);
  });

var mytile =L.tileLayer('<?=base_url()?>assets/rajegasri/{z}/{x}/{y}.png', {
        maxZoom: 28,
        tms: false,
        attribution: 'Rajeg Asri'
}).addTo(raster);

//tematik//

$.getJSON("<?=base_url()?>assets/src/pipa.php",function(data){ 
    
    L.geoJson(data,{
      style: function(feature) {
        var color,
        color = feature.properties.color;
        
        
        return { color: "#999", weight: 2, color: color, fillOpacity: .8 };
      },

      onEachFeature: function( feature, layer ){
        layer.bindPopup("<table class='table table-striped table-bordered table-condensed'>" +
        "<tr><th>Nomor Pipa</th><td>" + feature.properties.nomor + "</td></tr>" +
        "<tr><th>Diameter Pipa </th><td>" + feature.properties.d + "</td></tr>" +
        "<tr><th>Jenis Pipa </th><td>" + feature.properties.jenis + "</td></tr>" + 
        "<tr><th>Panjang Pipa </th><td>" + feature.properties.panjang + "</td></tr>" + 
        
        "<table>"),that = this; 
                    layer.on('mouseover', function (e) {
                        this.style({
                        weight: 2,
                        color: 'cyan',
                        dashArray: '',
                        fillOpacity: 0.8
                        });
                    // if (!L.Browser.ie && !L.Browser.opera) {
                    //     layer.bringToFront();
                    // }
                    //     info.update(layer.feature.properties);
                    });
                    layer.on('mouseout', function (e) {
                        this.style({
                        weight: 2,
                        color: feature.properties.dia,
                        dashArray: '',
                        fillOpacity: 0.8
                        });
                    });
            }

    }).addTo(pipa);
  });
  //geotaging//
  <?php foreach ($geotag as $key => $value) { ?>



        L.marker([<?= $value->latitude ?>, <?= $value->longitude ?>], {
          color: 'rgb(30, 144, 255)',
            weight: .1,
            fillOpacity:1
          // icon: L.icon({
          //       iconUrl: '<?= base_url('assets/' . $value->marker )  ?>',
          //       iconSize: [9,6], // size of the icon
          //   })
        }).addTo(geotag).bindPopup("<table class='table table-striped table-bordered table-condensed'>" +
        "<tr><th>ID Pelanggan</th><td>" + "<?= $value->idpel?>" + "</td></tr>" +
        "<tr><th>Nama</th><td>" + "<?= $value->nama?>" + "</td></tr>" +
        "<tr><th>Status</th><td>" + "<?= $value->status?>" + "</td></tr>" +
        "<tr><th>Jenis</th><td>" + "<?= $value->jenis?>" + "</td></tr>" +
        "<tr><th>Nama Perumahan</th><td>" + "<?= $value->perumahan?>" + "</td></tr>" +
        "<tr><th>Longitude</th><td>" + "<?= $value->longitude?>" + "</td></tr>" +
        "<tr><th>Latitude</th><td>" + "<?= $value->latitude?>" + "</td></tr>" +
        "<tr><th>Foto</th><td>" + "<img src='<?= base_url('assets/gambar/' . $value->gambar) ?>'width='180px'" + "</td></tr>" +
        "<table>");
        <?php } ?>

  //Pelanggan//
  $.getJSON("<?=base_url()?>assets/src/plgn.php",function(data){ 
    
    L.geoJson(data,{
      style: function(feature) {
        var color,
        color = feature.properties.color;
        
        
        return { color: "#999", weight: 1, color: color, fillOpacity: .8 };
      },

      onEachFeature: function( feature, layer ){
        layer.bindPopup("<table class='table table-striped table-bordered table-condensed'>" +
        "<tr><th>ID Pelanggan</th><td>" + feature.properties.idpel + "</td></tr>" +
        "<tr><th>Nama</th><td>" + feature.properties.nama + "</td></tr>" +
        "<tr><th>Status</th><td>" + feature.properties.status + "</td></tr>" +
        "<tr><th>Jenis</th><td>" + feature.properties.jenis + "</td></tr>" +
        "<tr><th>Nama Perumahan</th><td>" + feature.properties.perumahan + "</td></tr>" +
        "<tr><th>foto </th><td><img src='<?= base_url('assets/gambar/')?>" + feature.properties.gambar+"'width='180px'></td></tr>" +
        "<table>");
            }

    }).addTo(plgn);
  });
  //Pelayanan//
  $.getJSON("<?=base_url()?>assets/src/pelayanan.php",function(data){ 
      
      L.geoJson(data,{
        style: function(feature) {
          var color,
          color = feature.properties.color;
          
          
          return { color: "#999", weight: 1, color: color, fillOpacity: .4 };
        },

        onEachFeature: function( feature, layer ){
          layer.bindPopup("<table class='table table-striped table-bordered table-condensed'>" +
          "<tr><th>Nama Perumahan</th><td>" + feature.properties.name + "</td></tr>" +
          "<tr><th>Jumlah SL</th><td>" + feature.properties.sl + "</td></tr>" +
          "<tr><th>Kelurahan</th><td>" + feature.properties.kelurahan + "</td></tr>" +
          "<tr><th>Area Pelayanan</th><td>" + feature.properties.pelayanan + "</td></tr>" +
          "<table>");
              }

      }).addTo(pelayanan);
    });


  


</script> 