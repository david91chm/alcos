<style>
    table tbody tr td{
        border:1px solid #000 ;
        padding: 5px;
        font-size: 12px

    }
    table  thead  tr  th{
        border: 1px solid #000;
        background-color: #000;
        color: #FFF;
        padding: 5px
    }
</style>


<div class="promocion-table">

    <table>


        <thead><tr> <th> id </th> <th> titulo </th> <th> descripcion </th> <th> estado </th> <th> fIni </th> <th> fFin </th> <th> tipoCondicion </th> <th> aplicativo </th> <th> tipoValor </th> <th> valorMin </th> <th> valorMax </th> <th> productosPromo </th> <th> tipoPremio </th> <th> ptjDnto </th> <th> nombreProducto </th> <th> banner </th> <th> productoRegalo </th> <th> cantidad </th> <th> productoSeleccionados </th> <th> orden </th> <th> unidadNegocioId </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['titulo']; ?> </td> 
<td><?php echo $val['descripcion']; ?> </td> 
<td><?php echo $val['estado']; ?> </td> 
<td><?php echo $val['fIni']; ?> </td> 
<td><?php echo $val['fFin']; ?> </td> 
<td><?php echo $val['tipoCondicion']; ?> </td> 
<td><?php echo $val['aplicativo']; ?> </td> 
<td><?php echo $val['tipoValor']; ?> </td> 
<td><?php echo $val['valorMin']; ?> </td> 
<td><?php echo $val['valorMax']; ?> </td> 
<td><?php echo $val['productosPromo']; ?> </td> 
<td><?php echo $val['tipoPremio']; ?> </td> 
<td><?php echo $val['ptjDnto']; ?> </td> 
<td><?php echo $val['nombreProducto']; ?> </td> 
<td><?php echo $val['banner']; ?> </td> 
<td><?php echo $val['productoRegalo']; ?> </td> 
<td><?php echo $val['cantidad']; ?> </td> 
<td><?php echo $val['productoSeleccionados']; ?> </td> 
<td><?php echo $val['orden']; ?> </td> 
<td><?php echo $val['unidadNegocioId']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

