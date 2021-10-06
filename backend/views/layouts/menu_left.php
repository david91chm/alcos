<?php
use yii\helpers\Url;
?>
<div class="navbar-default sidebar" role="navigation" style="background-color:#F9E6BD;">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        <li class="sidebar-search">
                            <div class="input-group custom-search-form">
                                <input type="text" class="form-control" placeholder="Search...">
                                <span class="input-group-btn">
                                <button class="btn btn-default" type="button">
                                    <i class="fa fa-search"></i>
                                </button>
                            </span>
                            </div>
                            <!-- /input-group -->
                        </li>
                        <li>
                            <a href="<?= Url::to(['clase/']); ?>"><i class="fa fa-dashboard fa-fw"></i> Clases</a>
                        </li>
                        <!--<li>
                            <a href="<?= Url::to(['clase/subindex/']); ?>"><i class="fa fa-dashboard fa-fw"></i>Sub Clases</a>
                        </li>-->
                        <li>
                            <a href="<?= Url::to(['producto/index/']); ?>"><i class="fa fa-dashboard fa-fw"></i>Productos</a>
                        </li>
                        <!--<li>
                            <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> Productos<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="<?= Url::to(['producto/']); ?>">Todos</a>
                                </li>
                                <li>
                                    <a href="<?= Url::to(['producto', '#'=>'sf']); ?>">Precios</a>
                                </li>
                            </ul>
                            
                        </li>-->
                        <li>
                            <a href="<?= Url::to(['sintomas/']); ?>"><i class="fa fa-table fa-fw"></i> Síntomas</a>
                            <a href="<?= Url::to(['pedido/']); ?>"><i class="fa fa-table fa-fw"></i> Pedidos</a>
                            <a href="<?= Url::to(['comentarios/']); ?>"><i class="fa fa-table fa-fw"></i> Comentarios</a>
                            <a href="<?= Url::to("#"); ?>"><i class="fa fa-table fa-fw"></i> Promociones</a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-files-o fa-fw"></i>Usuarios<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?= Url::to(['user/usuario/']); ?>">Cuenta de Usuarios</a></li>
                                <li><a href="<?= Url::to(['user/typeuser/']); ?>">Tipo de Usuarios</a></li>
                                <li><a href="<?= Url::to(['user/personas/']); ?>">Personas</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-files-o fa-fw"></i>Contenido Páginas<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?= Url::to(['cms/page/']); ?>">Páginas</a></li>
                                <li><a href="<?= Url::to(['cms/menu/']); ?>">Menú</a></li>
                            </ul>
                        </li>
						<li>
                            <a href="<?= Url::to(['site/soap/']); ?>"><i class="fa fa-dashboard fa-fw"></i>Productos</a>
                        </li>
                    </ul>
                </div>
                <!-- /.sidebar-collapse -->
            </div>
            <!-- /.navbar-static-side -->