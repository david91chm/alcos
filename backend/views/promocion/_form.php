<?php
/* @var $model backend\models\Promocion */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$ah = new \yii\helpers\ArrayHelper ();

$un = \backend\models\Unidadnegocio::find()->all();
$unOptionList = $ah->map($un, "id", "unidadnegocio");

$pd = \backend\models\Producto::find()->andWhere([
    "!=",
    "clase_id",
    9
])->andWhere([
    "publicar" => 1
])->all();
$productList = $ah->map($pd, 'id', 'nombre');

if ($model->isNewRecord) {
    $model->productosPromo = "[]";
    $model->productoRegalo = "[]";
}

$list = json_decode($model->productosPromo, true);
if (!is_array($list))
    $list = [];
$selecteList = [];
foreach ($list as $l) {
    $selecteList [$l] = [
        'selected' => true
    ];
}

$selectedListProdReg = [];
$listReg = json_decode($model->productoRegalo, true);
if (!is_array($listReg))
    $listReg = [];
foreach ($listReg as $key => $v) {
    $selectedListProdReg [$v] = [
        'selected' => true
    ];
}
// print_r($productList); exit();
/* @var $this yii\web\View */
/* @var $model backend\models\Promocion */
/* @var $form yii\widgets\ActiveForm */
$d1 = new \DateTime ($model->fIni);
$model->fIni = $d1->format("Y-m-d");
$d2 = new \DateTime ($model->fFin);
$model->fFin = $d2->format("Y-m-d");
$this->registerCss("
.timePicker{
	position: relative;
	top: 0;
	width: 85px;
	float: right;
	margin-top: -34px;
}
");
?>
<div style="display: none">
    <?= yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>
<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/jquery.ui.timepicker.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?>
<?= $this->registerCssFile(Yii::getAlias('@web') . '/type/jquery.ui.timepicker.css', ['depends' => [\yii\bootstrap\BootstrapAsset::className()]]) ?>
<?= $this->registerJs('
var d = new Date();
//$("input[name=\'timeIni\']").timepicker({minTime:{hour:d.getHours(), minute:d.getMinutes()}});
$(".timePicker").timepicker();
var dateFormat = "yy-mm-dd", from = $("#promocion-fini").datepicker({
	defaultDate: "+1w",
	changeMonth: true,
	numberOfMonths: 2,
	dateFormat: "yy-mm-dd",
	//minDate: "+0d"
}).on("change", function () {
	to.datepicker("option", "minDate", getDate(this));
}), to = $("#promocion-ffin").datepicker({
	defaultDate: "+1w",
	changeMonth: true,
	numberOfMonths: 2,
	dateFormat: "yy-mm-dd",
	minDate: "+0d"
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
$("#collapseExample").on("hidden.bs.collapse", function () {
	//alert("hidden");
});
$("#collapseExample").on("show.bs.collapse", function () {
	//alert("Show");
});
	$(document).on("change", ".checkboxreg", function(){
		var count = $(".checkboxreg:checked").length;
		//alert(count);
		$("#promocion-cantidad").val(count);
	});
	$(document).on("change", "#promocion-tipocondicion", function(){
		var tp = $(this).val();
		validateShow(tp);
		/*if(tp==1){
			$("#promocion-aplicativo option[value=\'4\']").attr(\'disabled\', false);
		}
		else
			$("#promocion-aplicativo option[value=\'4\']").attr(\'disabled\', true);*/
	});

	$(document).on("change", ".checkAll", function(){
		if($(this).find("input").is(":checked")){
			$(this).parent().siblings().find(".checkbox > input").prop("checked", true);
		}
		else{
			$(this).parent().siblings().find(".checkbox > input").prop("checked", false);
		}
	});

	$(document).on("change", "#promocion-aplicativo", function(){
		var h = ["ptjdnto", "nombreproducto", "imagefile", "productoregalo", "productospromo", "cantidad"];
		var s = [];
		if($(this).val()==3){
			$("#promocion-tipovalor").val("");
			$("#promocion-tipovalor").prop("disabled", true);
			s.push("tipovalor", "valormin");
			$("#promocion-tipocondicion option[value=\'1\']").attr(\'disabled\', false);			
			$("#promocion-tipocondicion option[value=\'3\']").attr(\'disabled\', false);			
			$("#promocion-tipocondicion option[value=\'4\']").attr(\'disabled\', false);
		}
		else if($(this).val()==4){
			//s = ["productospromo"];
			h.push("tipovalor", "valormin");
			$("#promocion-tipovalor").prop("disabled", false);
			$("#promocion-tipovalor").val(1);
			
			
			$("#promocion-tipocondicion option[value=\'1\']").attr(\'disabled\', false);			
			$("#promocion-tipocondicion option[value=\'3\']").attr(\'disabled\', true);			
			$("#promocion-tipocondicion option[value=\'4\']").attr(\'disabled\', true);
		}
		else{
			s.push("tipovalor", "valormin");
			$("#promocion-tipovalor").prop("disabled", false);
			$("#promocion-tipovalor").val(1);
			$("#promocion-tipocondicion option[value=\'1\']").attr(\'disabled\', false);			
			$("#promocion-tipocondicion option[value=\'3\']").attr(\'disabled\', false);			
			$("#promocion-tipocondicion option[value=\'4\']").attr(\'disabled\', false);
		}
		shows(s);
		hiddens(h);
		$("#promocion-tipocondicion").val("");
	});

	validateShow(' . $model->tipoCondicion . ');
	function validateShow(tp){
		if(' . $model->aplicativo . '==3)
			$("#promocion-tipovalor").prop("disabled", true);
		var h = [];
		var s = [];
		if(tp==1 && $("#promocion-aplicativo").val()!=4){ //Volumen
			h = ["nombreproducto", "banner", "productoregalo", "cantidad", "imagefile", "productospromo"];
			hiddens(h);
			s = ["ptjdnto"];
			shows(s);
			//alert($("#promocion-aplicativo").val());
		}
		if(tp==1 && $("#promocion-aplicativo").val()==4){ //Por monto de compra
			h = ["tipovalor", "valormin", "ptjdnto", "nombreproducto", "imagefile", "productoregalo", "cantidad"];
			hiddens(h);
			s = ["productospromo"];
			shows(s);
		}
		else if(tp==3){ //Por monto de compra
			h = ["ptjdnto", "productoregalo", "cantidad", "productospromo"];
			hiddens(h);
			s = ["nombreproducto", "banner", "imagefile"];
			shows(s);
		}
		else if(tp==4){
			h = ["ptjdnto", "nombreproducto", "banner", "imagefile", "productospromo"];
			hiddens(h);
			s = ["productoregalo", "cantidad"];
			shows(s);
		}
		else {
			h = ["prmnombreproducto", "prmproductoslist", "productospromo"];
			hiddens(h);
			s = ["prmdescuento"];
			shows(s);
		}
		/**/
	}

	function hiddens(elements){
		elements.forEach(function (element, index, array) {
			$(".field-promocion-"+element).hide("slow");
		});
	}
	function shows(elements){
		elements.forEach(function (element, index, array) {
			$(".field-promocion-"+element).show("slow");
		});
	}
	$(document).on("change", ".unnegList", function(){
		$("#dropdownMenu1 > span > span").text($(".unnegList:checked").length);
	});
	$(document).on("change", ".checkboxreg", function(){
		$("#dropdownMenu5 > span > i").text($(".checkboxreg:checked").length);
	});
	$(document).on("change", ".itemProdList", function(){
		$("#countProds").text($(".itemProdList:checked").length);
		$("#dropdownMenu2 > span > b").text($(".itemProdList:checked").length);
		if($(".itemProdList:checked").length)
			$("#contItems tr > td > input").prop("disabled", false);
		else
			$("#contItems tr > td > input").prop("disabled", true);
		
	});

	$(document).on("change", "#promocion-tipovalor", function(){
		var label1;
		if($(this).val()==1){
			label1 = "Monto mínimo";
			$(".field-promocion-valormin input").attr("placeholder", "0.00");
		}			
		else{
			label1 = "Cant. mínimo";
			$(".field-promocion-valormin input").attr("placeholder", "0");
		}
		$(".field-promocion-valormin input").val("");
		$(".field-promocion-valormin label").text(label1);
	});

	$("#btnAddCond").click(function(){
		var html = \'\';
		var cc = $("#contItems tr").length;
		html += \'<tr>\';
		html += \'<td>\';
		html += \'<input name="ItemDscto[\'+cc+\'][min]" type="number" min="1" class="form-control cantMin" required style="width: 100px;"/>\';
		html += \'</td>\';
		html += \'<td>\';
		html += \'<input name="ItemDscto[\'+cc+\'][desc]" type="number" min="1" max="100" class="form-control dscto" required style="width: 100px;"/>\';
		html += \'</td>\';
		html += \'<td>\';
		html += \'<i class="fa fa-minus-circle deleteItem"></i>\';
		html += \'</td>\';
		html += \'</tr>\';
		$("#contItems").append(html);
	});
	var elm = null;
	$(document).on("click", ".deleteItem", function(){
		elm=$(this).parent().parent();
		$("#modalDelete").dialog({
			title:"Eliminar Elemento",
			modal:true,
			width:250,
			height:160,
			buttons:[
	{
      text: "Si",
      click: function() {
		elm.remove();
        $( this ).dialog( "close" );
      }
    },
    {
      text: "No",
      click: function() {
        $( this ).dialog( "close" );
      }
    }
  ]
		});
	});
var busqueda1 = $("#searchProdReg");
var titulo1 = $("ul.searchListReg li label");
$(titulo1).each(function() {
	var li = $(this);
	// si presionamos la tecla
	$(busqueda1).keyup(function() {
		this.value = this.value.toLowerCase();
		$(li).parent().hide();
		var txt = $(this).val();
		if ($(li).text().toLowerCase().indexOf(txt) > -1) {
			$(li).parent().show();
		}
	});
});

var busqueda2 = $("#searchProd");
var titulo2 = $("ul.searchListPromo li label");
$(titulo2).each(function() {
	var li = $(this);
	// si presionamos la tecla
	$(busqueda2).keyup(function() {
		this.value = this.value.toLowerCase();
		$(li).parent().hide();
		var txt = $(this).val();
		if ($(li).text().toLowerCase().indexOf(txt) > -1) {
			$(li).parent().show();
		}
	});
});

$(".dropdown-menu").click(function(e) {
	e.stopPropagation();
});
');
$sql1 = "SELECT * FROM alcos_promdescuentos pun WHERE promocion_id = :pdId";
$listDscAnt = Yii::$app->db->createCommand($sql1, [
    ":pdId" => $model->id
])->queryAll();
?>
<div class="promocion-form row">
    <?php
    $form = ActiveForm::begin([
        'id' => 'promocion-form',
        'options' => [
            'enctype' => 'multipart/form-data'
        ]
    ]);
    ?>
    <div class="row">
        <?= $form->field($model, 'titulo', ['options' => ['class' => 'form-group col-md-4']])->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'fIni', ['template' => '{label}{input}<input name="timeIni" class="timePicker form-control" type="text" value="' . $d1->format("H:i") . '">{error}', 'options' => ['class' => 'form-group col-md-3']])->textInput() ?>
        <?= $form->field($model, 'fFin', ['template' => '{label}{input}<input name="timeEnd" class="timePicker form-control" type="text" value="23:59">{error}', 'options' => ['class' => 'form-group col-md-3']])->textInput() ?>
        <?= $form->field($model, 'estado', ['options' => ['class' => 'form-group col-md-2']])->checkbox(['class' => 'btn_checkbox', 'label' => '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'])->label('Estado&nbsp;&nbsp;&nbsp;') ?>
    </div>
    <div class="row">
        <?= $form->field($model, 'descripcion', ['options' => ['class' => 'form-group col-md-6']])->textarea(['rows' => 1]) ?>
        <div class="form-group col-md-3 field-promocion-unidadnegocio">
            <div class="dropdown">
                <?php
                $btn = '<button class="dropdown-toggle form-control" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
				    <span style="float:left;">Unidades de Negocio (<span id="countCheck">' . count($listInUN) . '</span>)</span>
				    <span class="caret" style="float:right; margin-top:8px;"></span>
				  </button>';
                echo $form->field($model, 'unidadNegocio', [
                    'template' => '{label}<br/>' . $btn . '{input}{error}',
                    'options' => [
                        'tag' => null
                    ]
                ])->checkboxList($unOptionList, [
                    'item' => function ($index, $label, $name, $checked, $value) use ($listInUN) {
                        //print $value."-";
                        $checked = in_array($value, $listInUN) ? 'checked' : '';
                        // return "<label class='checkbox col-md-4' style='font-weight: normal;'><input type='checkbox' {$checked} name='{$name}' value='{$value}'>{$label}</label>";
                        return "<li style='width:270px;'><label style='font-weight: normal; margin-right: 0px;'><input type='checkbox' {$checked} name='unnegList[{$value}]' value='{$value}' class='unnegList'> {$label} </label></li>";
                    },
                    'tag' => 'ul',
                    'class' => 'dropdown-menu',
                    'aria-labelledby' => 'dropdownMenu1',
                    'style' => 'height:300px; overflow-y: auto; padding-left:10px; padding-right:20px;'
                ]) ?>
            </div>
        </div>
    </div>
    <div class="row">
        <?= $form->field($model, 'mensaje', ['options' => ['class' => 'form-group col-md-5']])->textInput() ?>
        <?= $form->field($model, 'bannerimg', ['options' => ['class' => 'form-group col-md-4']])->fileInput(['accept' => 'image/png, image/jpeg']) ?>
        <?= $form->field($model, 'bannermovilx', ['options' => ['class' => 'form-group col-md-4']])->fileInput(['accept' => 'image/png, image/jpeg']) ?>
    </div>
    <h3>Condiciones de Promoción <i class="fa fa-cog"></i></h3>
    <div class="row">
        <?= $form->field($model, 'aplicativo', ['options' => ['class' => 'form-group col-md-4']])->dropDownList($model->getAplicar(), ['prompt' => '...']) ?>
        <?= $form->field($model, 'tipoValor', ['options' => ['class' => 'form-group col-md-4']])->dropDownList($model->getTipoValor(), ['prompt' => '...']) ?>
        <?= $form->field($model, 'valorMin', ['options' => ['class' => 'form-group col-md-2']])->textInput()->label($model->tipoValor == 1 ? 'Monto mínimo.' : 'Cant. mínimo') ?>
        <?php //$form->field($model, 'valorMax', ['options'=>['class'=>'form-group col-md-2']])->textInput(['type'=>'number', 'min'=>1]) ?>
        <?php //print $form->field($model, 'productoRegalo', ['options'=>['class'=>'form-group col-md-6']])->dropDownList($productList, ['prompt' => 'Productos', 'multiple'=>true, 'options'=>$selectedListProdReg]) ?>
    </div>
    <div class="row">
        <?= $form->field($model, 'tipoCondicion', ['options' => ['class' => 'form-group col-md-3']])->dropDownList($model->getTipoCondicion(), ['prompt' => '...']) ?>
        <?= $form->field($model, 'ptjDnto', ['options' => ['class' => 'form-group col-md-3']])->textInput() ?>
        <div class="col-md-5">
            <?= $form->field($model, 'nombreProducto', ['options' => ['class' => 'form-group col-md-12']])->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'imageFile', ['template' => '{label}' . ($model->banner ? '<img src="' . Yii::$app->request->baseUrl . "/upload/promo/" . $model->banner . '" width="180">' : '') . '{input}{error}', 'options' => ['class' => 'form-group col-md-9']])->fileInput(['accept' => 'image/png, image/jpeg']) ?>
        </div>
        <?php //$form->field($model, 'imageFile')->fileInput(['accept' => 'image/png, image/jpeg']) ?>
        <div class="col-md-5 field-promocion-productoregalo">
            <div class="dropdown">
                <?php
                $btn = '<button class="dropdown-toggle form-control" type="button" id="dropdownMenu5" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
				    <span style="float: left">Productos (<i>' . count($selectedListProdReg) . '</i>)</span>
				    <span class="caret" style="float: right; margin-top: 8px;"></span>
					</button>';
                echo $form->field($model, 'productoRegalo', [
                    'template' => '{label}<br/>' . $btn . '{input}{error}',
                    'options' => [
                        'tag' => null
                    ]
                ])->checkboxList($productList, [
                    'item' => function ($index, $label, $name, $checked, $value) use ($selectedListProdReg, $model, $pd) {
                        $checked = isset ($selectedListProdReg [$value]) ? 'checked' : '';
                        // return "<label class='checkbox col-md-4' style='font-weight: normal;'><input type='checkbox' {$checked} name='{$name}' value='{$value}'>{$label}</label>";
                        $li = '';
                        $liAll = "<li style='text-align: right; margin-bottom: 8px;'><input type=\"text\" class=\"form-control\" id=\"searchProdReg\" placeholder=\"Buscar producto\" /></li>";
                        $prod = \backend\models\Producto::findOne($value);
                        if ($index == 0)
                            $li = $liAll;
                        return $li . "<li style='width:430px;'><label style='font-weight: normal; margin-right: 0px;'><input type='checkbox' {$checked} name='productoRegalo[{$value}]' value='{$value}' class='checkboxreg'> &nbsp;<span>" . $prod->codigo . " - {$label}</span></label></li>";
                    },
                    'tag' => 'ul',
                    'class' => 'dropdown-menu searchListReg',
                    'aria-labelledby' => 'dropdownMenu5',
                    'style' => 'height:280px; overflow-y: auto; padding-left:10px; padding-right:20px;'
                ]); ?>
            </div>
        </div>
        <?= $form->field($model, 'cantidad', ['options' => ['class' => 'form-group col-md-3']])->textInput() ?>
        <?php //$form->field($model, 'productosPromo', ['options'=>['class'=>'form-group col-md-4']])->dropDownList($productList, ['prompt'=>'Seleccione...', 'options'=>$selecteList]) ?>
    </div>
    <div class="row">
        <div class="col-md-4 field-promocion-productospromo">
            <div class="dropdown" id="listProdDsto">
                <?php
                $btn = '<button class="dropdown-toggle form-control" type="button" id="dropdownMenu2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" style="width: 70%; display: inline-block;">
			    <span style="float: left">Seleccionar productos (<b>' . count($selecteList) . '</b>)</span>
			    <span class="caret" style="float: right; margin-top: 8px;"></span>
			  	</button>';
                echo $form->field($model, 'productosPromo', [
                    'template' => '{label}<br/>' . $btn . '{input}{error}',
                    'options' => [
                        'tag' => null
                    ]
                ])->checkboxList($productList, [
                    'item' => function ($index, $label, $name, $checked, $value) use ($selecteList, $model, $pd) {
                        $checked = isset ($selecteList [$value]) ? 'checked' : '';
                        // return "<label class='checkbox col-md-4' style='font-weight: normal;'><input type='checkbox' {$checked} name='{$name}' value='{$value}'>{$label}</label>";
                        $li = '';
                        $liAll = "<li style='text-align: right;'><input type=\"text\" class=\"form-control\" id=\"searchProd\" placeholder=\"Buscar producto\"/></li>";
                        $prod = \backend\models\Producto::findOne($value);
                        if ($index == 0)
                            $li = $liAll;
                        return $li . "<li style='width:430px;'><label class='checkbox' style='font-weight: normal; padding-left: 20px; margin-right: 0px;'><input type='checkbox' {$checked} name='productosList[{$value}]' value='{$value}' class='itemProdList'> <span>" . $prod->codigo . " - {$label}</span></label></li>";
                    },
                    'tag' => 'ul',
                    'class' => 'dropdown-menu searchListPromo',
                    'aria-labelledby' => 'dropdownMenu2',
                    'style' => 'height:280px; overflow-y: auto; padding-left:10px; padding-right:20px;'
                ]);
                ?>
            </div>
        </div>
        <div class="col-md-6 field-promocion-productospromo" id="contentPromoItem">
            <h3>Productos seleccionados (<span id="countProds"><?= count($selecteList) ?></span>)<i id="btnAddCond"
                                                                                                    class="fa fa-plus-circle"
                                                                                                    style="float: right;"></i>
            </h3>
            <table class="table table-responsive" id="listProductoRegalo1" style="width: 100%;">
                <thead>
                <tr>
                    <th>Cant. Min.</th>
                    <th>Dsto(%)</th>
                    <th></th>
                </tr>
                </thead>
                <tbody id="contItems">
                <?php if (count($listDscAnt) > 0) {
                    foreach ($listDscAnt as $key => $v1) { ?>
                        <tr>
                            <td>
                                <input name="ItemDscto[<?= $key ?>][min]" type="number" min="1"
                                       class="form-control cantMin"
                                       required <?= count($selecteList) > 0 ? '' : 'disabled' ?>
                                       value="<?= $v1["min"] ?>" style="width: 100px;"/>
                            </td>
                            <td>
                                <input name="ItemDscto[<?= $key ?>][desc]" type="number" min="1" max="100"
                                       class="form-control dscto"
                                       required <?= count($selecteList) > 0 ? '' : 'disabled' ?>
                                       value="<?= $v1["dscto"] ?>" style="width: 100px;"/>
                                <input name="ItemDscto[<?= $key ?>][id]" type="hidden" value="<?= $v1["id"] ?>"
                                       style="width: 100px;"/>
                            </td>
                            <td>
                                <i class="fa fa-minus-circle deleteItem"></i>
                            </td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td>
                            <input name="ItemDscto[0][min]" type="number" min="1" class="form-control cantMin" required
                                   disabled style="width: 100px;"/>
                        </td>
                        <td>
                            <input name="ItemDscto[0][desc]" type="number" min="1" max="100" class="form-control dscto"
                                   required disabled style="width: 100px;"/>
                        </td>
                        <td>
                            <i class="fa fa-minus-circle deleteItem"></i>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php //$form->field($model, 'productosPromo')->textarea(['rows' => 1]) ?>

    <?php //$form->field($model, 'tipoPremio')->textInput() ?>


    <?php //$form->field($model, 'productoSeleccionados')->textarea(['rows' => 1]) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<div id="modalDelete" style="display: none">
    <p>¿Estás seguro de eliminar?</p>
</div>