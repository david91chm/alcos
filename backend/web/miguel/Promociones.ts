declare var $: any;
declare var _: any;
declare var Promise: any;

const LINEAS = ['ALCOS', 'NATURALCOS', 'LABOFARMA', 'NIÑOS'];

class Promociones {
    public tabsElement: any;
    public dataproductos: Array<any>;
    public dataproductosadicionar: Array<any>;
    public dataproductosaux: Array<any>;
    public dataproductosadicionados: Array<any>;
    public resultadoFinal: Array<any>;
    public path: string = $("#productosPath").data("ref");
    public img: string = $("#productosPathImg").data("ref");

    public constructor() {
        this.dataproductosadicionados = [];
        this.dataproductosadicionar = [];
        this.dataproductos = [];
        this.dataproductosaux = [];
        this.resultadoFinal = [];

        this.tabsElement = $("#tabs");
        $(".ui-dialog-buttonset").hide()
        this.tabs();
        this.eventos();
        this.calendarios();
        $("#siguiente2").hide();
        $("#alertadeerror").hide('fade');
        $(".buscarProducto1").keyup(() => {
            this.dataproductos = [];
            let valfiltro = $(".buscarProducto1").val();
            for (let val of this.dataproductosaux) {
                if (val.nombre.indexOf(valfiltro.toUpperCase()) == 0) {
                    this.dataproductos.push(val);
                }
            }
            this.listaview();
        })


    }


    public tabs() {
        this.tabsElement.tabs();
        $("#siguiente1").click(() => {
            this.addAtributos();
        });

        $("#siguiente2").click(() => {
            console.log("Registrar");
            let form = $("#promociones-form").serialize();
            this.registrar(form).then(data => {
                let g = $.isNumeric(data);
                if (g == true) {
                    $("#alertadeerror").hide('fade');
                    setTimeout(() => {
                        location.reload()
                    }, 1000)
                } else {
                    for (let property in data) {
                        $("#textoerror").text(data[property][0])
                    }
                    $("#alertadeerror").show('fade');
                }
            })
        });
    }

    public registrar(datos) {
        return new Promise((resolve, reject) => {
            fetch(this.path + 'productos', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: datos
            }).then((response) => {
                return response.json();
            }).then((data) => {
                resolve(data);
            }).catch((err) => {
                reject(err);
            });
        })
    }

    public listaview() {
        let template = ``;
        for (let val of this.dataproductos) {
            let inf = JSON.stringify(val);
            template += `<div class="media">
                                  <div class="media-left media-middle">
                                    <a href="#">
                                      <img class="media-object" src="${this.img + val.foto}" style="width: 80px">
                                    </a>
                                  </div>
                                  <div class="media-body">
                                    <h4 class="media-heading">${val.nombre}</h4> 
                                    <p>${val.descripcion}</p>
                                    <p>${val.precios}</p>   
                                     <p class="text-center"><span 
                                     class="badge seleccionarproducto"  
                                     style="cursor: pointer"      
                                     data-info='${inf}'>Adicionar</span></p> 
                                  </div>
                            </div>
                            <br/>`;
        }
        $(".productos-list").html(template);
        let self: any = this;
        $(".seleccionarproducto").click(function () {
            let tipopublicacion = $("#promociones-tipodepromoid").val();
            switch (parseInt(tipopublicacion)) {
                case(1):
                    self.adicionarProducto($(this).data("info"));
                    break;
                case(2):
                    self.dibujaroption2($(this).data("info"));
                    break;
                case(4):
                    self.opciocuatro($(this).data("info"))
                    break;
                case(5):
                    console.log("Opcion 5");
                    break;
                case(6):
                    console.log("Opcion 6");
                    break;
            }

        })
    }

    public opciocuatro(producto) {
        let self = this;
        $("#puntospremio").dialog({
            title: "Agragar puntos",
            show: "fadeIn",
            hide: "fadeOut",
            modal: true,
            buttons: {
                "OK": function () {
                    let puntospremio = $("#puntosPremio").val();
                    producto.puntos = puntospremio;
                    $("#puntospremio").dialog('close');
                    self.dibujaroption2(producto)
                }

            }
        });
    }

    public eliminaduplex(data, elemento) {
        return new Promise((resolve, reject) => {
            let dataaux = [];
            for (let i of data) {
                if (dataaux.length === 0) {
                    dataaux.push(i);
                } else {
                    let y = 0;
                    for (let j of dataaux) {
                        if (j[elemento] === i[elemento]) {
                            y++;
                        }
                    }
                    if (y === 0) {
                        dataaux.push(i);
                    }
                }
            }
            resolve(dataaux);
        })
    }

    async dibujaroption2(producto: any) {
        this.dataproductosadicionados.push(producto);
        $("#siguiente2").show();
        $("#productosPremioDetalle").val(JSON.stringify(this.dataproductosadicionados));
        let itmes = await this.eliminaduplex(this.dataproductosadicionados, 'id');
        let template = ``;
        for (let val of itmes) {
            let inf = JSON.stringify(val);
            template += `<div class="media">
                                      <div class="media-left media-middle">
                                        <a href="#">
                                          <img class="media-object" src="${this.img + val.foto}" style="width: 80px">
                                        </a>
                                      </div>
                                      <div class="media-body">
                                        <h4>${val.nombre}</h4>
                                        <p>${val.precios}</p>

                                      </div>
                                </div>
                                <br/>`;
        }
        $(".productos-selecionados").html(template);
    }

    async dibujar(producto: any) {
        if (this.dataproductosadicionados.length == 1) {
            alert("Solo puede serleccionar un premio.")
        } else {
            this.dataproductosadicionados.push(producto);
            $("#siguiente2").show();
            $("#productosPremioDetalle").val(JSON.stringify(this.dataproductosadicionados));
            let itmes = await this.eliminaduplex(this.dataproductosadicionados, 'id');
            let template = ``;
            for (let val of itmes) {
                let inf = JSON.stringify(val);
                template += `<div class="media">
                                      <div class="media-left media-middle">
                                        <a href="#">
                                          <img class="media-object" src="${this.img + val.foto}" style="width: 80px">
                                        </a>
                                      </div>
                                      <div class="media-body">
                                        <p>Por la compra de <span class="badge"> ${val.cantidad} </span>  ${val.nombre}</p>
                                        <p>Alcos te premia <span class="badge"> ${val.cantidadpremio} </span>  ${val.premio}</p>
                                      </div>
                                </div>
                                <br/>`;
            }
            $(".productos-selecionados").html(template);
        }
    }

    public adicionarProducto(producto) {
        let self = this;
        $("#dialogCantidad").dialog({
            title: "Agragar cantidad",
            show: "fadeIn",
            hide: "fadeOut",
            width: 800,
            height: 600,
            modal: true,
        });
        this.listaAddicionar(producto);
    }

    public listaAddicionar(producto) {
        let self = this;
        let template = ``;
        for (let val of this.dataproductosadicionar) {
            let inf = JSON.stringify(val);
            template += `<div class="media">
                                  <div class="media-left media-middle">
                                    <a href="#">
                                      <img class="media-object" src="${this.img + val.foto}" style="width: 80px">
                                    </a>
                                  </div>
                                  <div class="media-body">
                                    <h4 class="media-heading">${val.nombre}</h4> 
                                    <p>${val.descripcion}</p>
                                     <p class="text-center"><span class="badge seleccionarproductoAdicionar"  style="cursor: pointer" data-info='${inf}'>Seleccionar</span></p> 
                                  </div>
                            </div>
                            <br/>`;
        }
        $(".productos-list-adicionar").html(template);
        $(".seleccionarproductoAdicionar").click(function () {
            let premio = $(this).data("info");
            $("#cantidadpremio").dialog({
                modal: true,
                title: "Introduce la cantidad.",
                buttons: {
                    "OK": function () {
                        let canti = parseInt($("#cantidadInput").val());
                        let cantipremio = parseInt($("#cantidadPremio").val());
                        if (canti > 0) {
                            producto.cantidad = canti;
                            producto.cantidadpremio = cantipremio;
                            producto.premio = premio.nombre;
                            producto.idpremio = premio.id;
                            self.dibujar(producto);
                            $("#cantidadPremio").val('1');
                            $("#cantidadInput").val('1');
                            $("#dialogCantidad").dialog('close');
                            $("#cantidadpremio").dialog('close');
                        } else {
                            alert("Ingrese un valor")
                        }
                    }
                }
            })
        })
    }

    public listaproductos() {
        $("#alertadeerror").hide('fade');
        fetch(this.path + 'productos').then((response) => {
            return response.json();
        }).then((myJson) => {
            this.dataproductos = myJson;
            this.dataproductosaux = myJson;
            this.dataproductosadicionar = myJson;
            this.listaview();
        }).catch((err) => {
            console.log(err)
        })
    }

    public listaporlineadeprodcuto() {
        let self = this;
        let template = `<ul class="list-group">`;
        for (let v in LINEAS) {
            template += `<li class="list-group-item selectlinea" style="cursor: pointer" data-linea="${LINEAS[v]}">${LINEAS[v]}</li>`;
        }
        template += `</ul>`;
        $(".productos-list").html(template);
        $('.selectlinea').click(function () {
            self.listaseleccionadoslinea($(this).data('linea'));
        });
    }

    public listaseleccionadoslinea(linea: string) {
        this.dataproductos = [];
        this.dataproductosadicionar = [];
        this.dataproductosaux = [];
        this.dataproductosadicionados = [];
        fetch(this.path + 'productos').then((response) => {
            return response.json();
        }).then((myJson) => {
            for (let val of myJson) {
                if (val.linea == linea) {
                    /* this.dataproductos.push(val);
                     this.dataproductosaux.push(val);
                     this.dataproductosadicionar.push(val);*/
                    this.dibujaroption2(val);
                }
            }
            this.dibujarlineaproductos();
        }).catch((err) => {
            console.log(err)
        })
    }

    public dibujarlineaproductos() {

    }

    public setPromocion() {
        $(this).dialog("close");
    }


    public addAtributos() {
        this.tabsElement.tabs({active: 1});
        let datos = $("#promociones-form").serialize();

    }

    public calendarios() {
        let dateFormat = "yy-mm-dd",
            from = $("#promociones-inicio").datepicker({
                defaultDate: "+1w",
                changeMonth: true,
                numberOfMonths: 3,
                dateFormat: 'yy-mm-dd'
            }).on("change", function () {
                to.datepicker("option", "minDate", getDate(this));
            }),
            to = $("#promociones-final").datepicker({
                defaultDate: "+1w",
                changeMonth: true,
                numberOfMonths: 3,
                dateFormat: 'yy-mm-dd'
            }).on("change", function () {
                from.datepicker("option", "maxDate", getDate(this));
            });

        function getDate(element) {
            let date;
            try {
                date = $.datepicker.parseDate(dateFormat, element.value);
            } catch (error) {
                date = null;
            }
            return date;
        }
    }

    public eventos() {
        let self = this;
        $("#promociones-tipodepromoid").change(function () {
            $(".name2, .name3, .name4, .name5, .name6, .name7, .name8, .name9").hide();
            var id = parseInt($(this).val());
            switch (id) {
                case(1):
                    self.listaproductos();
                    $(".name2, .name3, .name4, .name5, .name8, .name9").show();
                    break;
                case(2):
                    self.listaproductos();
                    $(".name2, .name3, .name4, .name5, .name6, .name7, .name8, .name9").show();
                    break;
                case(3):
                    self.listaporlineadeprodcuto();
                    $(".name2, .name3, .name4, .name5, .name6, .name7, .name8, .name9").show();
                    break;
                case(4):
                    self.listaproductos();
                    $(".name2, .name3, .name4, .name5, .name8, .name9").show();
                    break;
                case(5):

                    break;
                case(6):

                    break;
            }
        })
    }
}

class cerrar {
    public cerrardialog() {

    }
}

$(function () {
    new cerrar();
    new Promociones();
})
