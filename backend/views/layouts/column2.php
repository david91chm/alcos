<?php
use yii\helpers\Url;
$this->beginContent('@app/views/layouts/main_dmc.php'); ?>
<div class="row">
	<div class="col-md-2" style="margin-left:-15px;">
		<div class="navbar-default sidebar" role="navigation" style="background-color:#F9E6BD;">
			<div class="sidebar-nav navbar-collapse">
			
				<ul class="nav" id="side-menu">
					<!--<li class="sidebar-search">
						<div class="input-group custom-search-form">
							<input type="text" class="form-control" placeholder="Search...">
							<span class="input-group-btn">
							<button class="btn btn-default" type="button">
								<i class="fa fa-search"></i>
							</button>
						</span>
						</div>
					</li>-->
					<li>
						<a href="#" id="dropdownMenu0" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
							<span class="glyphicon glyphicon-th-large"></span> Catálogo <span class="caret"></span>
						</a>
						<ul class="nav nav-second-level dropdown-menu" aria-labelledby="dropdownMenu0" style="margin:-0px; padding:0; left:5px;">
							<li>
								<a href="<?= Url::to(['/producto']) ?>"><i class="fa fa-th"></i> Productos</a>
							</li>
							<li>
								<a href="<?= Url::to(['/clase']) ?>"><i class="fa fa-list"></i> Clasificación</a>
							</li>
							<li>
								<a href="<?= Url::to(['/atributos']); ?>"><i class="fa fa-dashboard fa-fw"></i>Atributos de Productos</a>
							</li>
							<li>
								<a href="<?= Url::to(['/sintomas']) ?>"><i class="fa fa-table fa-fw"></i> Síntomas</a>
							</li>
						</ul>
					</li>
					<li>
						<a href="<?= Url::to(['/pedido']); ?>"><i class="glyphicon glyphicon-shopping-cart"></i> Pedidos</a>
					</li>
					<li>
						<a href="<?= Url::to(['/cobros']); ?>"><i class="glyphicon glyphicon-credit-card"></i> Cobranzas</a>
					</li>
					<!--<li>
						<a href="<?= Url::to(['/comentarios']); ?>"><i class="fa fa-table fa-fw"></i> Comentarios</a>
					</li>-->
					<li>
						<a href="<?= Url::to(['/promocion']); ?>"><i class="glyphicon glyphicon-briefcase"></i> Promociones</a>
					</li>
					<li>
						<a href="<?= Url::to(['/unidadnegocio/']); ?>"><i class="glyphicon glyphicon-map-marker"></i> Unidades de Negocio</a>
					</li>
					<li>
						<a href="#" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
							<i class="fa fa-users"></i> Usuarios <span class="caret"></span>
						</a>
						<ul class="nav nav-second-level dropdown-menu" aria-labelledby="dropdownMenu1">
							<li><a href="<?= Url::to(['/user/usuario']); ?>">Cuenta de Usuarios</a></li>
							<li><a href="<?= Url::to(['/user/typeuser']); ?>">Perfil de Usuarios</a></li>
							<!--<li><a href="<?= Url::to(['/user/personas']); ?>">Personas</a></li>-->
						</ul>
					</li>
					<li><a href="<?= Url::to(['/cms/page']); ?>"><i class="glyphicon glyphicon-edit"></i> Páginas</a></li>
					<li><a href="<?= Url::to(['/banner']); ?>"><i class="fa fa-image"></i> Banner</a></li>
					<li><a href="<?= Url::to(['/files']); ?>"><i class="fa fa-file-pdf-o"></i> Catálogo y Vademecúm</a></li>
					<!--<li>
						<a href="#" id="dropdownMenu3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><i class="fa fa-files-o fa-fw"></i>Lugares <span class="caret"></span></a>
						<ul class="nav nav-second-level dropdown-menu" aria-labelledby="dropdownMenu23">
							<li><a href="<?= Url::to(['/lugar']); ?>">Lugares</a></li>
							<li><a href="<?= Url::to(['/tipolugar']); ?>">Tipo de Clasificación</a></li>
						</ul>
					</li>-->
					<!--<li>
						<a href="<?= Url::to(['site/soap/']); ?>"><i class="fa fa-dashboard fa-fw"></i>WebService</a>
					</li>-->
				</ul>
			</div>
			<!-- /.sidebar-collapse -->
		</div>
		<!-- /.navbar-static-side -->
	</div>
	<div class="col-md-10">
		<?= $content ?>
	</div>
</div>
<?php $this->endContent(); ?>
