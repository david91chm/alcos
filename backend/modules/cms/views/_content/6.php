<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script><script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script><script async="" defer="" type="text/javascript" src="https://maps.googleapis.com/maps/api/js?sensor=false&callback=initializeMap"></script><script async="" defer="" type="text/javascript">

//Initialize google map for contact setion with your location.

function initializeMap() {

    var lat = '44.8164056'; //Set your latitude.
    var lon = '20.46090424'; //Set your longitude.

    var centerLon = lon - 0.0105;

    var myOptions = {
        scrollwheel: false,
        draggable: false,
        disableDefaultUI: true,
        center: new google.maps.LatLng(lat, centerLon),
        zoom: 15,
        mapTypeId: google.maps.MapTypeId.ROADMAP
    };

    //Bind map to elemet with id map-canvas
    var map = new google.maps.Map(document.getElementById('map-canvas'), myOptions);
    var marker = new google.maps.Marker({
        map: map,
        position: new google.maps.LatLng(lat, lon),

    });

    var infowindow = new google.maps.InfoWindow({
        content: "Your content goes here!"
    });

    google.maps.event.addListener(marker, 'click', function () {
        infowindow.open(map, marker);
    });

    infowindow.open(map, marker);
}
</script>
<style type="text/css">.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
  color: #555;
  cursor: default;
  background-color: #ccc !important;
  border: 1px solid #ddd;
  border-bottom-color: transparent;
}
</style>
<div class="section primary-section" id="contact">
<div class="container">
<div class="row text-center" style=" border-bottom: 1px solid #ddd; margin-bottom:20px;">
<h1>Cont&aacute;ctenos</h1>

<p>Estamos siempre disponibles para atender sus propuestas, preguntas y preocupaciones, adem&aacute;s de sus reservas.</p>
</div>

<div class="col-md-12">
<h3><b>DISTRIBUCI&Oacute;N Y COMERCIALIZACI&Oacute;N</b></h3>
</div>

<div class="row-fluid">
<div class="col-md-1">&nbsp;</div>

<div class="col-md-11">
<ul class="nav nav-tabs" style="border-bottom: 0px solid #fff;">
	<li><a data-toggle="tab" href="#home">Beni</a></li>
	<li><a data-toggle="tab" href="#menu1" title="">Chuquisaca</a></li>
	<li><a data-toggle="tab" href="#menu2">Cochabamba</a></li>
	<li class="active"><a data-toggle="tab" href="#menu3">La Paz</a></li>
	<li><a data-toggle="tab" href="#menu4">Oruro</a></li>
	<li><a data-toggle="tab" href="#menu5">Pando</a></li>
	<li><a data-toggle="tab" href="#menu6">Potos&iacute;</a></li>
	<li><a data-toggle="tab" href="#menu7">Santa Cruz</a></li>
	<li><a data-toggle="tab" href="#menu8">Tarija</a></li>
	<li><a data-toggle="tab" href="#menu9">Plantas y F&aacute;bricas</a></li>
</ul>
</div>
</div>

<div class="tab-content" style="padding-bottom:20px;">
<div class="tab-pane fade " id="home">
<div class="row">
<div class="col-md-6">
<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Ciudad de Trinidad</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Calle Crisanto Valverde N&deg; 7<br />
Tel&eacute;fono/Fax: (591-3) 4620377<br />
E-mail:trinidad@grupoalcos.com</p>
</div>
</div>

<div class="col-md-6"><iframe allowfullscreen="" frameborder="0" height="150" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3857.0338875571138!2d-64.90676218536821!3d-14.823356103768434!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93dd6e284a118f4f%3A0x273db2ed97fde2b4!2sCalle+Crisanto+Valverde%2C+Trinidad!5e0!3m2!1ses!2sbo!4v1529422481630" style="border:0" width="100%"></iframe></div>
</div>
</div>

<div class="tab-pane fade" id="menu1">
<div class="row">
<div class="col-md-6">
<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Ciudad de Sucre</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Calle Arenales N&ordm; 222<br />
Tel&eacute;fono: (591-4) 6460796<br />
Fax: 6441479<br />
E-mail:sucre@grupoalcos.com</p>
</div>
</div>

<div class="col-md-6"><iframe allowfullscreen="" frameborder="0" height="150" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.4273924796507!2d-65.26451888529012!3d-19.04493751631379!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93fbcf4a795872f9%3A0x8755f407c57f04a5!2sArenales+222%2C+Sucre!5e0!3m2!1ses!2sbo!4v1526307511994" style="border:0" width="100%"></iframe></div>
</div>
</div>

<div class="tab-pane fade" id="menu2">
<div class="row">
<div class="col-md-6">
<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Ciudad de Cochabamba</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Calle Bartolom&eacute; de las Casas #590<br />
Telefonos: (591-4) 4414315 - 4-4414316 - 4-4414317<br />
E-mail:cochabamba@grupoalcos.com</p>
</div>

<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Municipio de Ivirgarzama</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Calle Montero / Av. S. Cruz y Chuquisaca<br />
Tel&eacute;fono/Fax: (591-4) 44773077<br />
E-mail:chapare@grupoalcos.com</p>
</div>
</div>

<div class="col-md-6"><iframe allowfullscreen="" frameborder="0" height="120" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3807.4694607009205!2d-66.17072050646256!3d-17.389243914095573!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93e374745861be07%3A0xb29a5624b0f4a591!2sGuaman+Poma%2C+Cochabamba!5e0!3m2!1ses-419!2sbo!4v1522077871726" style="border:0" width="100%"></iframe><br />
<br />
<iframe allowfullscreen="" frameborder="0" height="120" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1907.3803985472591!2d-64.86146469950664!3d-17.03539929896501!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93e5a5cd72b41703%3A0xad510db82034c058!2sGrupo+Alcos+Ivirigarzama!5e0!3m2!1ses!2sbo!4v1530740485136" style="border:0" width="100%"></iframe></div>
</div>
</div>

<div class="tab-pane fade in active" id="menu3">
<div class="row">
<div class="col-md-6">
<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Ciudad de La Paz</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Av. Los Leones N&deg; 2473<br />
Tel&eacute;fonos: (591-2) 2244337 - 2244330 - 2244335 - 2226877<br />
E-mail:lapaz@grupoalcos.com</p>
</div>

<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Ciudad de El Alto</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Av. Arturo Ballivi&aacute;n N&ordm; 3095<br />
Tel&eacute;fonos: (591-2) 2814991 - 2818305<br />
E-mail:elalto@grupoalcos.com</p>
</div>
</div>

<div class="col-md-6"><iframe allowfullscreen="" frameborder="0" height="120" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3825.2475598278497!2d-68.11935778533878!3d-16.513595045453048!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915f20f5119a043b%3A0xd9b72f727f289072!2sAv.+Los+Leones+2473%2C+La+Paz!5e0!3m2!1ses!2sbo!4v1526079678544" style="border:0" width="100%"></iframe><br />
<br />
<iframe allowfullscreen="" frameborder="0" height="120" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3824.9890887572165!2d-68.1550151851354!3d-16.52664848859981!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTbCsDMxJzM1LjkiUyA2OMKwMDknMTAuMiJX!5e0!3m2!1ses!2sbo!4v1522765969760" style="border:0" width="100%"></iframe></div>
</div>
</div>

<div class="tab-pane fade" id="menu4">
<div class="row">
<div class="col-md-6">
<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Ciudad de Oruro</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Calle Oblitas N&deg; 200<br />
Tel&eacute;fono: 5252520 - 5252334<br />
E-mail:oruro@grupoalcos.com</p>
</div>
</div>

<div class="col-md-6"><iframe allowfullscreen="" frameborder="0" height="150" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3795.422835420629!2d-67.10862048557097!3d-17.95905428773838!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93e2b0a606d54863%3A0xb61c0f9818a86ca0!2sOblitas+%26+Velasco+Galvarro%2C+Oruro!5e0!3m2!1ses!2sbo!4v1511991575823" style="border:0" width="100%"></iframe></div>
</div>
</div>

<div class="tab-pane fade" id="menu5">
<div class="row">
<div class="col-md-6">
<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Municipio de Cobija</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">C. Manuripi N&deg; 106 / B. Madre Nazaria<br />
Tel&eacute;fono: 73171773 -(591-3) 38421435<br />
E-mail:cobija@grupoalcos.com</p>
</div>
</div>

<div class="col-md-6"><iframe allowfullscreen="" frameborder="0" height="150" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3916.003123852051!2d-68.77429938519684!3d-11.038391992144117!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTHCsDAyJzE4LjIiUyA2OMKwNDYnMTkuNiJX!5e0!3m2!1ses!2sbo!4v1522766097560" style="border:0" width="100%"></iframe></div>
</div>
</div>

<div class="tab-pane fade" id="menu6">
<div class="row">
<div class="col-md-6">
<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Ciudad de Potos&iacute;</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Calle Cobija Nro. 63 - Zona Central<br />
Tel&eacute;fono: (591-2) 6225590 - 6228866<br />
E-mail:potosi@grupoalcos.com</p>
</div>
</div>

<div class="col-md-6"><iframe allowfullscreen="" frameborder="0" height="150" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2458.666631795753!2d-65.76474563715048!3d-19.577900161500395!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93f94de05ef42b39%3A0xdc512a441fd5bf22!2sEnrique+Finot%2C+Villa+Imperial+de+Potos%C3%AD!5e0!3m2!1ses!2sbo!4v1511992023498" style="border:0" width="100%"></iframe></div>
</div>
</div>

<div class="tab-pane fade" id="menu7">
<div class="row">
<div class="col-md-6">
<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Ciudad de Santa Cruz</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Calle Bah&iacute;a N&deg;246 entre 1&deg; y 2&deg; anillo<br />
Tel&eacute;fonos: (591-3) 3341484 - 3326222 - 3341485<br />
E-mail:santacruz@grupoalcos.com</p>
</div>

<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Municipio de Montero</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Calle Amador Parada # 241<br />
Telefonos: (591-3) 9227997 - 9227998<br />
E-mail:montero@grupoalcos.com</p>
</div>
</div>

<div class="col-md-6"><iframe allowfullscreen="" frameborder="0" height="130" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3384.743617282966!2d-63.16837135932412!3d-17.780125033904916!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93f1e87a8dc3d369%3A0xd431a78698c5829e!2sLa+Bah%C3%ADa%2C+Santa+Cruz+de+la+Sierra!5e0!3m2!1ses-419!2sbo!4v1522088474656" style="border:0" width="100%"></iframe><br />
<iframe allowfullscreen="" frameborder="0" height="130" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3808.3781655888065!2d-63.25330268556191!3d-17.345526788103687!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93ee3e80bb1e735b%3A0x1ba2e76de68cfd00!2sCalle+Amador+Parada%2C+Montero!5e0!3m2!1ses-419!2sbo!4v1522088925098" style="border:0" width="100%"></iframe></div>
</div>
</div>

<div class="tab-pane fade" id="menu8">
<div class="row">
<div class="col-md-6">
<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Ciudad de Tarija</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Avenida Circunvalaci&oacute;n esq. 29 de Junio<br />
Tel&eacute;fono: (591-4) 6644796<br />
E-mail: tarija@grupoalcos.com</p>
</div>

<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Municipio de Yacuiba</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Calle Yatebute entre Avaroa 1 y Ballivi&aacute;n<br />
Tel&eacute;fono/Fax: 72944463 - (591-4) 46826538<br />
E-mail:yacuiba@grupoalcos.com</p>
</div>
</div>

<div class="col-md-6"><iframe allowfullscreen="" frameborder="0" height="130" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3711.503272062977!2d-64.72926223312332!3d-21.527168049820826!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x940638071ff61eb1%3A0xaabb4c59eca3b8de!2sAv.+Circunvalaci%C3%B3n%2C+Tarija!5e0!3m2!1ses-419!2sbo!4v1522089825459" style="border:0" width="100%"></iframe><br />
<iframe allowfullscreen="" frameborder="0" height="130" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d59373.69994162951!2d-64.73782666532475!3d-21.552475601113052!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x940647fbd177da07%3A0x6f08473d27d91d3e!2sFederico+Avila+%26+Delf%C3%ADn+Pino%2C+Tarija!5e0!3m2!1ses!2sbo!4v1511990219922" style="border:0" width="100%"></iframe></div>
</div>
</div>

<div class="tab-pane fade" id="menu9">
<div class="row">
<div class="col-md-6">
<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Planta Miraflores</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Zona Miraflores entre Calles Hugo Estrada y Carrasco N&deg; 30.<br />
Departamento de La Paz.</p>
</div>

<div style="    padding-top: 20px;   border-bottom: 1px solid #c1c1c1;"><label><b style="color:#FDB913; font-size:20px;">Planta El Alto</b></label>

<p style="padding: 10px; font-weight: 100; font-size:14px;">Zona Rio Seco Avenida Panamericana N&deg;5000 Carretera Copacabana.<br />
Departamento de La Paz.</p>
</div>
</div>

<div class="col-md-6"><iframe allowfullscreen="" frameborder="0" height="110" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d956.3795428765335!2d-68.12240917081294!3d-16.499917713410078!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTbCsDI5JzU5LjciUyA2OMKwMDcnMTguNyJX!5e0!3m2!1ses!2sbo!4v1529960744231" style="border:0" width="100%"></iframe><br />
<iframe allowfullscreen="" frameborder="0" height="110" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1912.8693759352386!2d-68.21895250897707!3d-16.488760918834235!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915ede19c4185d03%3A0x9055a48da9842fd8!2sLabofarma+(+Alcos+)!5e0!3m2!1ses-419!2sbo!4v1529954340802" style="border:0" width="100%"></iframe></div>
</div>
</div>
</div>

<div class="row text-center" style="padding-bottom:30px;">
<div class="col-md-12" style="padding-bottom:30px;">
<h3><b>OFICINA CENTRAL</b></h3>

<p style="font-size:15px;"><b>LA PAZ</b><br />
DIRECCI&Oacute;N: Calle 7 de Obrajes N&deg; 235<br />
TEF&Eacute;FONOS: (591-2) 2784493&nbsp; | (591-2) 2785318&nbsp;<br />
FAX: (591-2) 2750075&nbsp;<br />
CORREO ELECTR&Oacute;NICO: lapaz@grupoalcos.com</p>
<a class="btn button-sp" href="/site/atencion" title="Atención al cliente" type="btn">Atenci&oacute;n al Cliente</a></div>

<div class="col-md-12"><iframe allowfullscreen="" frameborder="0" height="300" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d956.2453319235153!2d-68.10963679849519!3d-16.527040286937268!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x400fe15ab4689cf0!2sNATURALCOS+S.A.!5e0!3m2!1sen!2sus!4v1527115274095" style="border:0" width="100%"></iframe></div>
</div>
</div>
</div>
