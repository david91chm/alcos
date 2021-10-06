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


<div class="productoprecio-table">

    <table>


        <thead><tr> <th> id </th> <th> producto_id </th> <th> type_user_idtp </th> <th> precio </th> <th> tipo_moneda </th> <th> fecha_reg </th> <th> orden </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['producto_id']; ?> </td> 
<td><?php echo $val['type_user_idtp']; ?> </td> 
<td><?php echo $val['precio']; ?> </td> 
<td><?php echo $val['tipo_moneda']; ?> </td> 
<td><?php echo $val['fecha_reg']; ?> </td> 
<td><?php echo $val['orden']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

