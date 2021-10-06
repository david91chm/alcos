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


<div class="comentarios-table">

    <table>


        <thead><tr> <th> id </th> <th> pregunta </th> <th> respuesta </th> <th> fecharegistro </th> <th> user_idu </th> <th> orden </th> <th> comentarios_id </th> <th> token </th> <th> pushid </th> <th> producto_id </th> <th> medio </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['pregunta']; ?> </td> 
<td><?php echo $val['respuesta']; ?> </td> 
<td><?php echo $val['fecharegistro']; ?> </td> 
<td><?php echo $val['user_idu']; ?> </td> 
<td><?php echo $val['orden']; ?> </td> 
<td><?php echo $val['comentarios_id']; ?> </td> 
<td><?php echo $val['token']; ?> </td> 
<td><?php echo $val['pushid']; ?> </td> 
<td><?php echo $val['producto_id']; ?> </td> 
<td><?php echo $val['medio']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

