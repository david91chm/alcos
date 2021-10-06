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


<div class="pedido-table">

    <table>


        <thead><tr> <th> id </th> <th> usuario_id </th> <th> pedido_id </th> <th> codigo </th> <th> fecha_pedido </th> <th> para_fecha </th> <th> fecha_entrega </th> <th> estado </th> <th> zona_id </th> <th> ciudad_id </th> <th> direccion </th> <th> direccion2 </th> <th> orden </th> <th> medio </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['usuario_id']; ?> </td> 
<td><?php echo $val['pedido_id']; ?> </td> 
<td><?php echo $val['codigo']; ?> </td> 
<td><?php echo $val['fecha_pedido']; ?> </td> 
<td><?php echo $val['para_fecha']; ?> </td> 
<td><?php echo $val['fecha_entrega']; ?> </td> 
<td><?php echo $val['estado']; ?> </td> 
<td><?php echo $val['zona_id']; ?> </td> 
<td><?php echo $val['ciudad_id']; ?> </td> 
<td><?php echo $val['direccion']; ?> </td> 
<td><?php echo $val['direccion2']; ?> </td> 
<td><?php echo $val['orden']; ?> </td> 
<td><?php echo $val['medio']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

