var __awaiter = (this && this.__awaiter) || function (thisArg, _arguments, P, generator) {
    return new (P || (P = Promise))(function (resolve, reject) {
        function fulfilled(value) { try { step(generator.next(value)); } catch (e) { reject(e); } }
        function rejected(value) { try { step(generator["throw"](value)); } catch (e) { reject(e); } }
        function step(result) { result.done ? resolve(result.value) : new P(function (resolve) { resolve(result.value); }).then(fulfilled, rejected); }
        step((generator = generator.apply(thisArg, _arguments || [])).next());
    });
};
var __generator = (this && this.__generator) || function (thisArg, body) {
    var _ = { label: 0, sent: function() { if (t[0] & 1) throw t[1]; return t[1]; }, trys: [], ops: [] }, f, y, t, g;
    return g = { next: verb(0), "throw": verb(1), "return": verb(2) }, typeof Symbol === "function" && (g[Symbol.iterator] = function() { return this; }), g;
    function verb(n) { return function (v) { return step([n, v]); }; }
    function step(op) {
        if (f) throw new TypeError("Generator is already executing.");
        while (_) try {
            if (f = 1, y && (t = y[op[0] & 2 ? "return" : op[0] ? "throw" : "next"]) && !(t = t.call(y, op[1])).done) return t;
            if (y = 0, t) op = [0, t.value];
            switch (op[0]) {
                case 0: case 1: t = op; break;
                case 4: _.label++; return { value: op[1], done: false };
                case 5: _.label++; y = op[1]; op = [0]; continue;
                case 7: op = _.ops.pop(); _.trys.pop(); continue;
                default:
                    if (!(t = _.trys, t = t.length > 0 && t[t.length - 1]) && (op[0] === 6 || op[0] === 2)) { _ = 0; continue; }
                    if (op[0] === 3 && (!t || (op[1] > t[0] && op[1] < t[3]))) { _.label = op[1]; break; }
                    if (op[0] === 6 && _.label < t[1]) { _.label = t[1]; t = op; break; }
                    if (t && _.label < t[2]) { _.label = t[2]; _.ops.push(op); break; }
                    if (t[2]) _.ops.pop();
                    _.trys.pop(); continue;
            }
            op = body.call(thisArg, _);
        } catch (e) { op = [6, e]; y = 0; } finally { f = t = 0; }
        if (op[0] & 5) throw op[1]; return { value: op[0] ? op[1] : void 0, done: true };
    }
};
var LINEAS = ['ALCOS', 'NATURALCOS', 'LABOFARMA', 'NIÑOS'];
var Promociones = /** @class */ (function () {
    function Promociones() {
        var _this = this;
        this.path = $("#productosPath").data("ref");
        this.img = $("#productosPathImg").data("ref");
        this.dataproductosadicionados = [];
        this.dataproductosadicionar = [];
        this.dataproductos = [];
        this.dataproductosaux = [];
        this.resultadoFinal = [];
        this.tabsElement = $("#tabs");
        $(".ui-dialog-buttonset").hide();
        this.tabs();
        this.eventos();
        this.calendarios();
        $("#siguiente2").hide();
        $("#alertadeerror").hide('fade');
        $(".buscarProducto1").keyup(function () {
            _this.dataproductos = [];
            var valfiltro = $(".buscarProducto1").val();
            for (var _i = 0, _a = _this.dataproductosaux; _i < _a.length; _i++) {
                var val = _a[_i];
                if (val.nombre.indexOf(valfiltro.toUpperCase()) == 0) {
                    _this.dataproductos.push(val);
                }
            }
            _this.listaview();
        });
    }
    Promociones.prototype.tabs = function () {
        var _this = this;
        this.tabsElement.tabs();
        $("#siguiente1").click(function () {
            _this.addAtributos();
        });
        $("#siguiente2").click(function () {
            console.log("Registrar");
            var form = $("#promociones-form").serialize();
            _this.registrar(form).then(function (data) {
                var g = $.isNumeric(data);
                if (g == true) {
                    $("#alertadeerror").hide('fade');
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                }
                else {
                    for (var property in data) {
                        $("#textoerror").text(data[property][0]);
                    }
                    $("#alertadeerror").show('fade');
                }
            });
        });
    };
    Promociones.prototype.registrar = function (datos) {
        var _this = this;
        return new Promise(function (resolve, reject) {
            fetch(_this.path + 'productos', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: datos
            }).then(function (response) {
                return response.json();
            }).then(function (data) {
                resolve(data);
            }).catch(function (err) {
                reject(err);
            });
        });
    };
    Promociones.prototype.listaview = function () {
        var template = "";
        for (var _i = 0, _a = this.dataproductos; _i < _a.length; _i++) {
            var val = _a[_i];
            var inf = JSON.stringify(val);
            template += "<div class=\"media\">\n                                  <div class=\"media-left media-middle\">\n                                    <a href=\"#\">\n                                      <img class=\"media-object\" src=\"" + (this.img + val.foto) + "\" style=\"width: 80px\">\n                                    </a>\n                                  </div>\n                                  <div class=\"media-body\">\n                                    <h4 class=\"media-heading\">" + val.nombre + "</h4> \n                                    <p>" + val.descripcion + "</p>\n                                    <p>" + val.precios + "</p>   \n                                     <p class=\"text-center\"><span \n                                     class=\"badge seleccionarproducto\"  \n                                     style=\"cursor: pointer\"      \n                                     data-info='" + inf + "'>Adicionar</span></p> \n                                  </div>\n                            </div>\n                            <br/>";
        }
        $(".productos-list").html(template);
        var self = this;
        $(".seleccionarproducto").click(function () {
            var tipopublicacion = $("#promociones-tipodepromoid").val();
            switch (parseInt(tipopublicacion)) {
                case (1):
                    self.adicionarProducto($(this).data("info"));
                    break;
                case (2):
                    self.dibujaroption2($(this).data("info"));
                    break;
                case (4):
                    self.opciocuatro($(this).data("info"));
                    break;
                case (5):
                    console.log("Opcion 5");
                    break;
                case (6):
                    console.log("Opcion 6");
                    break;
            }
        });
    };
    Promociones.prototype.opciocuatro = function (producto) {
        var self = this;
        $("#puntospremio").dialog({
            title: "Agragar puntos",
            show: "fadeIn",
            hide: "fadeOut",
            modal: true,
            buttons: {
                "OK": function () {
                    var puntospremio = $("#puntosPremio").val();
                    producto.puntos = puntospremio;
                    $("#puntospremio").dialog('close');
                    self.dibujaroption2(producto);
                }
            }
        });
    };
    Promociones.prototype.eliminaduplex = function (data, elemento) {
        return new Promise(function (resolve, reject) {
            var dataaux = [];
            for (var _i = 0, data_1 = data; _i < data_1.length; _i++) {
                var i = data_1[_i];
                if (dataaux.length === 0) {
                    dataaux.push(i);
                }
                else {
                    var y = 0;
                    for (var _a = 0, dataaux_1 = dataaux; _a < dataaux_1.length; _a++) {
                        var j = dataaux_1[_a];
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
        });
    };
    Promociones.prototype.dibujaroption2 = function (producto) {
        return __awaiter(this, void 0, void 0, function () {
            var itmes, template, _i, itmes_1, val, inf;
            return __generator(this, function (_a) {
                switch (_a.label) {
                    case 0:
                        this.dataproductosadicionados.push(producto);
                        $("#siguiente2").show();
                        $("#productosPremioDetalle").val(JSON.stringify(this.dataproductosadicionados));
                        return [4 /*yield*/, this.eliminaduplex(this.dataproductosadicionados, 'id')];
                    case 1:
                        itmes = _a.sent();
                        template = "";
                        for (_i = 0, itmes_1 = itmes; _i < itmes_1.length; _i++) {
                            val = itmes_1[_i];
                            inf = JSON.stringify(val);
                            template += "<div class=\"media\">\n                                      <div class=\"media-left media-middle\">\n                                        <a href=\"#\">\n                                          <img class=\"media-object\" src=\"" + (this.img + val.foto) + "\" style=\"width: 80px\">\n                                        </a>\n                                      </div>\n                                      <div class=\"media-body\">\n                                        <h4>" + val.nombre + "</h4>\n                                        <p>" + val.precios + "</p>\n\n                                      </div>\n                                </div>\n                                <br/>";
                        }
                        $(".productos-selecionados").html(template);
                        return [2 /*return*/];
                }
            });
        });
    };
    Promociones.prototype.dibujar = function (producto) {
        return __awaiter(this, void 0, void 0, function () {
            var itmes, template, _i, itmes_2, val, inf;
            return __generator(this, function (_a) {
                switch (_a.label) {
                    case 0:
                        if (!(this.dataproductosadicionados.length == 1)) return [3 /*break*/, 1];
                        alert("Solo puede serleccionar un premio.");
                        return [3 /*break*/, 3];
                    case 1:
                        this.dataproductosadicionados.push(producto);
                        $("#siguiente2").show();
                        $("#productosPremioDetalle").val(JSON.stringify(this.dataproductosadicionados));
                        return [4 /*yield*/, this.eliminaduplex(this.dataproductosadicionados, 'id')];
                    case 2:
                        itmes = _a.sent();
                        template = "";
                        for (_i = 0, itmes_2 = itmes; _i < itmes_2.length; _i++) {
                            val = itmes_2[_i];
                            inf = JSON.stringify(val);
                            template += "<div class=\"media\">\n                                      <div class=\"media-left media-middle\">\n                                        <a href=\"#\">\n                                          <img class=\"media-object\" src=\"" + (this.img + val.foto) + "\" style=\"width: 80px\">\n                                        </a>\n                                      </div>\n                                      <div class=\"media-body\">\n                                        <p>Por la compra de <span class=\"badge\"> " + val.cantidad + " </span>  " + val.nombre + "</p>\n                                        <p>Alcos te premia <span class=\"badge\"> " + val.cantidadpremio + " </span>  " + val.premio + "</p>\n                                      </div>\n                                </div>\n                                <br/>";
                        }
                        $(".productos-selecionados").html(template);
                        _a.label = 3;
                    case 3: return [2 /*return*/];
                }
            });
        });
    };
    Promociones.prototype.adicionarProducto = function (producto) {
        var self = this;
        $("#dialogCantidad").dialog({
            title: "Agragar cantidad",
            show: "fadeIn",
            hide: "fadeOut",
            width: 800,
            height: 600,
            modal: true,
        });
        this.listaAddicionar(producto);
    };
    Promociones.prototype.listaAddicionar = function (producto) {
        var self = this;
        var template = "";
        for (var _i = 0, _a = this.dataproductosadicionar; _i < _a.length; _i++) {
            var val = _a[_i];
            var inf = JSON.stringify(val);
            template += "<div class=\"media\">\n                                  <div class=\"media-left media-middle\">\n                                    <a href=\"#\">\n                                      <img class=\"media-object\" src=\"" + (this.img + val.foto) + "\" style=\"width: 80px\">\n                                    </a>\n                                  </div>\n                                  <div class=\"media-body\">\n                                    <h4 class=\"media-heading\">" + val.nombre + "</h4> \n                                    <p>" + val.descripcion + "</p>\n                                     <p class=\"text-center\"><span class=\"badge seleccionarproductoAdicionar\"  style=\"cursor: pointer\" data-info='" + inf + "'>Seleccionar</span></p> \n                                  </div>\n                            </div>\n                            <br/>";
        }
        $(".productos-list-adicionar").html(template);
        $(".seleccionarproductoAdicionar").click(function () {
            var premio = $(this).data("info");
            $("#cantidadpremio").dialog({
                modal: true,
                title: "Introduce la cantidad.",
                buttons: {
                    "OK": function () {
                        var canti = parseInt($("#cantidadInput").val());
                        var cantipremio = parseInt($("#cantidadPremio").val());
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
                        }
                        else {
                            alert("Ingrese un valor");
                        }
                    }
                }
            });
        });
    };
    Promociones.prototype.listaproductos = function () {
        var _this = this;
        $("#alertadeerror").hide('fade');
        fetch(this.path + 'productos').then(function (response) {
            return response.json();
        }).then(function (myJson) {
            _this.dataproductos = myJson;
            _this.dataproductosaux = myJson;
            _this.dataproductosadicionar = myJson;
            _this.listaview();
        }).catch(function (err) {
            console.log(err);
        });
    };
    Promociones.prototype.listaporlineadeprodcuto = function () {
        var self = this;
        var template = "<ul class=\"list-group\">";
        for (var v in LINEAS) {
            template += "<li class=\"list-group-item selectlinea\" style=\"cursor: pointer\" data-linea=\"" + LINEAS[v] + "\">" + LINEAS[v] + "</li>";
        }
        template += "</ul>";
        $(".productos-list").html(template);
        $('.selectlinea').click(function () {
            self.listaseleccionadoslinea($(this).data('linea'));
        });
    };
    Promociones.prototype.listaseleccionadoslinea = function (linea) {
        var _this = this;
        this.dataproductos = [];
        this.dataproductosadicionar = [];
        this.dataproductosaux = [];
        this.dataproductosadicionados = [];
        fetch(this.path + 'productos').then(function (response) {
            return response.json();
        }).then(function (myJson) {
            for (var _i = 0, myJson_1 = myJson; _i < myJson_1.length; _i++) {
                var val = myJson_1[_i];
                if (val.linea == linea) {
                    /* this.dataproductos.push(val);
                     this.dataproductosaux.push(val);
                     this.dataproductosadicionar.push(val);*/
                    _this.dibujaroption2(val);
                }
            }
            _this.dibujarlineaproductos();
        }).catch(function (err) {
            console.log(err);
        });
    };
    Promociones.prototype.dibujarlineaproductos = function () {
    };
    Promociones.prototype.setPromocion = function () {
        $(this).dialog("close");
    };
    Promociones.prototype.addAtributos = function () {
        this.tabsElement.tabs({ active: 1 });
        var datos = $("#promociones-form").serialize();
    };
    Promociones.prototype.calendarios = function () {
        var dateFormat = "yy-mm-dd", from = $("#promociones-inicio").datepicker({
            defaultDate: "+1w",
            changeMonth: true,
            numberOfMonths: 3,
            dateFormat: 'yy-mm-dd'
        }).on("change", function () {
            to.datepicker("option", "minDate", getDate(this));
        }), to = $("#promociones-final").datepicker({
            defaultDate: "+1w",
            changeMonth: true,
            numberOfMonths: 3,
            dateFormat: 'yy-mm-dd'
        }).on("change", function () {
            from.datepicker("option", "maxDate", getDate(this));
        });
        function getDate(element) {
            var date;
            try {
                date = $.datepicker.parseDate(dateFormat, element.value);
            }
            catch (error) {
                date = null;
            }
            return date;
        }
    };
    Promociones.prototype.eventos = function () {
        var self = this;
        $("#promociones-tipodepromoid").change(function () {
            $(".name2, .name3, .name4, .name5, .name6, .name7, .name8, .name9").hide();
            var id = parseInt($(this).val());
            switch (id) {
                case (1):
                    self.listaproductos();
                    $(".name2, .name3, .name4, .name5, .name8, .name9").show();
                    break;
                case (2):
                    self.listaproductos();
                    $(".name2, .name3, .name4, .name5, .name6, .name7, .name8, .name9").show();
                    break;
                case (3):
                    self.listaporlineadeprodcuto();
                    $(".name2, .name3, .name4, .name5, .name6, .name7, .name8, .name9").show();
                    break;
                case (4):
                    self.listaproductos();
                    $(".name2, .name3, .name4, .name5, .name8, .name9").show();
                    break;
                case (5):
                    break;
                case (6):
                    break;
            }
        });
    };
    return Promociones;
}());
var cerrar = /** @class */ (function () {
    function cerrar() {
    }
    cerrar.prototype.cerrardialog = function () {
    };
    return cerrar;
}());
$(function () {
    new cerrar();
    new Promociones();
});
